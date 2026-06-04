// ================================================================
// DATA (from Laravel / database via __MLB2MINS_TEST__)
// ================================================================
const runtimeMlbData = window.__MLB2MINS_TEST__ || {};
const TEAMS = runtimeMlbData.teams || {};
const DIVISIONS_ORDER = runtimeMlbData.divisionsOrder || ['AL East','AL Central','AL West','NL East','NL Central','NL West'];
let MAIN_BOARD = runtimeMlbData.mainBoard || { nl: [], al: [] };
let GAMES = Array.isArray(runtimeMlbData.games) ? runtimeMlbData.games : [];
let currentViewDate = runtimeMlbData.viewDate || '';
const calendarToday = runtimeMlbData.calendarToday || '';
const calendarYesterday = runtimeMlbData.calendarYesterday || '';
const snapshotUrl = '/api/mlb/matrix-snapshot';
const snapshotMs = 45000;
const MATCHUP_EMPTY={
  inside:'No Inside the Park Home Run Matchups Qualify Today',
  singles:'No Solid Singles Qualifiers Today',
  swing:'No Swing N Miss Qualifiers Today',
  conflict:'No Conflict Matchups Qualify Today',
};
const MATCHUP_CATS=['dayWeek','siteDay','gameNum','seriesSite'];
const MATCHUP_CAT_LABELS=['Day/Week','Site Day','Game Num','Series Site'];

// Conviction logic: color row by group type
function getConvColor(conv){
  if(Math.abs(conv)>2)return conv>0?'green':'red';
  if(conv>0)return 'green';
  if(conv<0)return 'red';
  return 'neutral';
}

function getRowClass(game,side){
  const conv=side==='away'?game.awayConv:game.homeConv;
  const col=getConvColor(conv);
  if(col==='green')return 'row-green';
  if(col==='red')return 'row-red';
  return '';
}

function parseWL(str){
  if(!str)return{w:0,l:0};
  const p=str.split('-');
  return{w:parseInt(p[0]||0),l:parseInt(p[1]||0)};
}

const CORE_RATIO_MIN=2.5;
const CORE_MIN_GAMES=5;
const ML_DISQUALIFIER=225;

function isQualifyingCore(wlStr){
  const{w,l}=parseWL(wlStr);
  const total=w+l;
  if(total<CORE_MIN_GAMES)return false;
  if(l===0&&w>=CORE_MIN_GAMES)return true;
  if(w===0&&l>=CORE_MIN_GAMES)return false;
  return l>0&&w/l>=CORE_RATIO_MIN;
}

function isQualifyingCoreNegative(wlStr){
  const{w,l}=parseWL(wlStr);
  const total=w+l;
  if(total<CORE_MIN_GAMES)return false;
  if(w===0&&l>=CORE_MIN_GAMES)return true;
  return l>0&&w>0&&w/l<=(1/CORE_RATIO_MIN);
}

function isQualifyingMRT(wlStr){
  const core=String(wlStr||'').split(/\s/)[0];
  const{w,l}=parseWL(core);
  if(w>=5&&l===0)return true;
  if(w>=5&&l>=1&&w-l>=4)return true;
  return false;
}

function isQualifyingMRTNegative(wlStr){
  const core=String(wlStr||'').split(/\s/)[0];
  const{w,l}=parseWL(core);
  if(l>=5&&w===0)return true;
  if(l>=5&&w>=1&&l-w>=4)return true;
  return false;
}

function coreToken(val){
  return String(val??'').split(/\s/)[0];
}

function categoryMargin(val){
  const{w,l}=parseWL(coreToken(val));
  return w-l;
}

function qualPositive(val,mode){
  return mode==='streaks'?isQualifyingMRT(val):statQualPositive(val);
}

function qualNegative(val,mode){
  return mode==='streaks'?isQualifyingMRTNegative(val):statQualNegative(val);
}

function matchupSideValues(g,side,mode){
  if(mode==='streaks'){
    const m=side==='away'?g.awayMRTs:g.homeMRTs;
    return MATCHUP_CATS.map(c=>{
      const panel=mrtPanelVal(m?.[c],'0-0');
      return panel.display;
    });
  }
  if(side==='away'){
    return [g.awayDayWeek,g.awaySiteDay,g.awaySeriesMRT,g.awaySeriesSite];
  }
  return [g.homeDayWeek,g.homeSiteDay,g.homeSeriesMRT,g.homeSeriesSite];
}

function matchupSidePositive(g,side,mode){
  return matchupSideValues(g,side,mode).some(v=>qualPositive(v,mode));
}

function matchupSideNegative(g,side,mode){
  return matchupSideValues(g,side,mode).some(v=>qualNegative(v,mode));
}

function matchupSideConflict(g,side,mode){
  return matchupSidePositive(g,side,mode)&&matchupSideNegative(g,side,mode);
}

function matchupConvictionSum(g,side,mode){
  return matchupSideValues(g,side,mode).reduce((s,v)=>s+categoryMargin(v),0);
}

/** Color when |margin sum| beats foe by at least 2.5:1 and |sum| > 2 */
function convictionActiveVsFoe(mySum,foeSum){
  const a=Math.abs(mySum);
  const b=Math.abs(foeSum);
  if(a<=2)return false;
  if(b===0)return a>2;
  return a/b>=CORE_RATIO_MIN;
}

function matchupCellClass(val,mode){
  const pos=qualPositive(val,mode);
  const neg=qualNegative(val,mode);
  if(pos&&neg)return'mixed';
  if(pos)return'pos';
  if(neg)return'neg';
  const{w,l}=parseWL(coreToken(val));
  if(w>l)return'pos-soft';
  if(w<l)return'neg-soft';
  return'neu';
}

function matchupConvHtml(g,side,mode){
  const res=side==='away'?g.awayResult:g.homeResult;
  const opp=side==='away'?'home':'away';
  if(res)return resultColHtml(res,side==='away'?g.awayConv:g.homeConv);
  const sum=matchupConvictionSum(g,side,mode);
  const foeSum=matchupConvictionSum(g,opp,mode);
  const conflict=matchupSideConflict(g,side,mode);
  const active=convictionActiveVsFoe(sum,foeSum);
  const txt=sum>0?`+${sum}`:String(sum);
  let cls='conv-ring';
  if(conflict)cls+=' conv-ring--mixed';
  else if(active&&sum>0)cls+=' conv-ring--hot';
  else if(active&&sum<0)cls+=' neg conv-ring--hot';
  else if(sum<0)cls+=' neg';
  return`<span class="${cls}" title="Conviction margin sum">${txt}</span>`;
}

function escapeHtml(s){
  if(s===null||s===undefined)return '';
  return String(s)
    .replace(/&/g,'&amp;')
    .replace(/</g,'&lt;')
    .replace(/>/g,'&gt;')
    .replace(/"/g,'&quot;');
}

function teamNameLabel(abbr,displayName){
  const name=displayName||TEAMS[abbr]?.name||abbr;
  return `<span class="team-name team-name-custom-font-size">${escapeHtml(name)}</span>`;
}

function teamLogo(abbr){
  const t=TEAMS[abbr];
  if(t?.logoUrl){
    return `<img class="team-logo-img" src="${t.logoUrl}" alt="${abbr}" width="40" height="48" onerror="this.style.display='none';const f=this.parentElement&&this.parentElement.querySelector('.team-logo-fallback');if(f)f.style.display='flex'"><div class="team-logo team-logo-fallback" style="display:none;background:${t.color||'#888'}">${t.logo||abbr}</div>`;
  }
  if(!t)return `<div class="team-logo" style="background:#888">${abbr}</div>`;
  return `<div class="team-logo" style="background:${t.color}">${t.logo}</div>`;
}

function teamLogoCell(abbr,displayName){
  return `<div class="team-logo-cell">${teamLogo(abbr)}${teamNameLabel(abbr,displayName)}</div>`;
}

function formatML(ml){
  if(ml===null||ml===undefined||ml==='-')return '-';
  const n=Number(ml);
  if(Number.isNaN(n))return String(ml);
  return n>0?'+'+n:n;
}

function resultColHtml(result,conv,offDay){
  if(result==='W'){
    return '<img alt="Win" src="/img/adds/money.png" class="mlb-result-icon" onerror="this.style.display=\'none\'">';
  }
  if(result==='L'){
    return '<img alt="Loss" src="/img/adds/trash.png" class="mlb-result-icon" onerror="this.style.display=\'none\'">';
  }
  if(result==='P'){
    return '<img alt="Push" src="/img/adds/push.png" class="mlb-result-icon mlb-result-icon--push" onerror="this.style.display=\'none\'">';
  }
  if(offDay)return '<span style="font-size:11px;color:#888">Off</span>';
  const cs=conv;
  if(cs===null||cs===undefined||(cs===0&&!result))return '<span style="color:#888">-</span>';
  return convBadge(Number(cs));
}

function lastColHtml(row){
  return resultColHtml(row.game_result,row.conviction_score,row.off_day);
}

function convBadge(conv){
  const n=Number(conv);
  let cls='conv-ring conv-ring--neu';
  if(n>0)cls='conv-ring';
  else if(n<0)cls='conv-ring neg';
  const txt=n>0?`+${n}`:n<0?`${n}`:'0';
  return `<span class="${cls}">${txt}</span>`;
}

function metricBox(val,isPos){
  const cls=isPos?'metric-box metric-box-pos':'metric-box metric-box-neg';
  return `<span class="${cls}">${escapeHtml(val)}</span>`;
}

function statQualPositive(wlStr){
  const core=coreToken(wlStr);
  return isQualifyingCore(core);
}

function statQualNegative(wlStr){
  return isQualifyingCoreNegative(coreToken(wlStr));
}

/** §7 — other categories congruent (same sign margin) or each at least .500 */
function categoriesCongruent(wlVals){
  const margins=wlVals.map(v=>categoryMargin(v));
  if(!margins.length)return true;
  if(margins.every(m=>m>=0))return true;
  if(margins.every(m=>m<=0))return true;
  return wlVals.every(v=>{
    const{w,l}=parseWL(coreToken(v));
    const t=w+l;
    return t>=CORE_MIN_GAMES&&w/t>=0.5;
  });
}

/** §7 MRT — streak qualifies when no core qual on this cell and siblings congruent */
function displayQualifies(val,allVals,mode,idx){
  const s=String(val??'');
  if(statQualPositive(s)||statQualNegative(s))return{pos:statQualPositive(s),neg:statQualNegative(s)};
  if(mode!=='streaks'){
    return{pos:false,neg:false};
  }
  const others=allVals.filter((_,i)=>i!==idx);
  const mrtPos=isQualifyingMRT(s);
  const mrtNeg=isQualifyingMRTNegative(s);
  if(!mrtPos&&!mrtNeg)return{pos:false,neg:false};
  if(!categoriesCongruent(others))return{pos:false,neg:false};
  return{pos:mrtPos,neg:mrtNeg};
}

function formatStatCell(val,ctx,idx){
  const s=String(val??'-');
  if(s==='-'||s==='\u2014')return s;
  const allVals=ctx?.allVals;
  const mode=ctx?.mode||'core';
  if(allVals){
    const q=displayQualifies(s,allVals,mode,idx??allVals.indexOf(val));
    if(q.pos)return metricBox(s,true);
    if(q.neg)return metricBox(s,false);
    return escapeHtml(s);
  }
  if(statQualPositive(s))return metricBox(s,true);
  if(statQualNegative(s))return metricBox(s,false);
  return escapeHtml(s);
}

function rowStatCtx(vals,mode){
  return{allVals:vals,mode:mode||'core'};
}

/** Bug #1 — render Series MRT as left window | right continuous streak */
function formatMrtPipeDisplay(dual){
  const s=String(dual??'').trim();
  if(!s||s==='-'||s==='\u2014')return '\u2014';
  const parts=s.split('|').map(p=>p.trim());
  if(parts.length<2)return formatStatCell(parts[0]||s);
  return`${formatStatCell(parts[0])}<span class="mrt-pipe-sep"> | </span>${formatStatCell(parts[1])}`;
}

function qualGoodColumn(entry){
  const raw=String(entry.gameNum??'').trim();
  const desc=String(entry.gameDesc??'').trim();
  const wlMatch=raw.match(/^(\d+\s*-\s*\d+)/);
  if(wlMatch){
    const wl=wlMatch[1].replace(/\s/g,'');
    const label=raw.slice(wlMatch[0].length).trim()||desc;
    return`${formatStatCell(wl)}${label?` <span class="qual-game-lbl">${escapeHtml(label)}</span>`:''}`;
  }
  if(/^\d+-\d+/.test(raw))return`${formatStatCell(raw)}${desc?` <span class="qual-game-lbl">${escapeHtml(desc)}</span>`:''}`;
  return escapeHtml(raw||desc||'\u2014');
}

/** Collapse HTML / line breaks so league cells stay on one row */
function leagueStatOneLine(val){
  const s=String(val??'-')
    .replace(/<br\s*\/?>/gi,' ')
    .replace(/<[^>]+>/g,'')
    .replace(/\s+/g,' ')
    .trim();
  return s||'-';
}

/** League view: orange/red text only (no boxes) per spec 2c */
function formatLeagueStatText(val){
  const s=leagueStatOneLine(val);
  if(s==='-'||s==='\u2014')return s;
  if(statQualPositive(s))return `<span class="lcv-pos-text">${escapeHtml(s)}</span>`;
  if(statQualNegative(s))return `<span class="lcv-neg-text">${escapeHtml(s)}</span>`;
  return escapeHtml(s);
}

let leagueSortCol='team';
let leagueSortDir=1;

/** 0 = AL • all, 1 = NL • all, 2 = both leagues (ALL) */
let leagueCycleIndex=0;

function syncLeagueCycleNav(){
  if(leagueCycleIndex===0){
    leagueConf='AL';
    leagueScope='conf';
  }else if(leagueCycleIndex===1){
    leagueConf='NL';
    leagueScope='conf';
  }else{
    leagueScope='all';
  }
  const btn=document.getElementById('leagueCycleBtn');
  if(!btn)return;
  const label=leagueCycleIndex===0?'AL \u2022 all':leagueCycleIndex===1?'NL \u2022 all':'ALL';
  btn.textContent=label;
  btn.classList.add('active');
}

function cycleLeagueView(){
  leagueCycleIndex=(leagueCycleIndex+1)%3;
  syncLeagueCycleNav();
  leagueViewBuilt=false;
  buildLeagueColView();
  leagueViewBuilt=true;
}

function sortDivisionNames(){
  return DIVISIONS_ORDER.slice();
}

function sortTeamsInDivision(teams){
  return teams.slice().sort((a,b)=>{
    const na=(TEAMS[a.team_id]?.name||a.team_name||a.team_id||'').toLowerCase();
    const nb=(TEAMS[b.team_id]?.name||b.team_name||b.team_id||'').toLowerCase();
    return na.localeCompare(nb);
  });
}

/** Matrix v1.3 row colors: green=dual, orange=single +, pink=single -, cream=conflict, white=off */
function mainBoardRowClassFromGame(teamId){
  const game=GAMES.find(g=>g.away===teamId||g.home===teamId);
  if(!game)return '';
  const ap=sidePositive(game,'away');
  const hp=sidePositive(game,'home');
  const an=sideNegative(game,'away');
  const hn=sideNegative(game,'home');
  if(ap&&hp)return 'row-green';
  const myPos=game.away===teamId?ap:hp;
  const myNeg=game.away===teamId?an:hn;
  if(myPos&&!myNeg)return 'row-orange';
  if(myNeg)return 'row-pink';
  if((ap&&hn)||(an&&hp))return 'row-cream';
  return '';
}

function mainBoardRowClass(r){
  if(r.off_day)return 'row-off';
  const fromGame=mainBoardRowClassFromGame(r.team_id);
  if(fromGame)return fromGame;
  const lane=r.lane||'';
  if(lane==='misc')return 'row-cream';
  if(lane==='bad')return 'row-pink';
  if(lane==='good')return 'row-orange';
  return '';
}

let divisionExpandMode='expanded';
let leagueConf='AL';
let leagueScope='conf';
let foeHoverEnabled=false;

function setLeagueConf(conf,btn){
  leagueCycleIndex=conf==='NL'?1:0;
  syncLeagueCycleNav();
  leagueViewBuilt=false;
  buildLeagueColView();
  leagueViewBuilt=true;
}

function setLeagueScope(scope,btn){
  leagueCycleIndex=scope==='all'?2:leagueConf==='NL'?1:0;
  syncLeagueCycleNav();
  leagueViewBuilt=false;
  buildLeagueColView();
  leagueViewBuilt=true;
}

function setDivisionExpand(mode,btn){
  divisionExpandMode=mode;
  document.querySelectorAll('#divisionToolbar button').forEach(b=>b.classList.remove('active'));
  if(btn)btn.classList.add('active');
  buildDivisionBoard();
}

function leagueDivisions(){
  const al=['AL East','AL Central','AL West'];
  const nl=['NL East','NL Central','NL West'];
  if(leagueScope==='all')return DIVISIONS_ORDER;
  return leagueConf==='AL'?al:nl;
}

function sideMarginConv(g,side){
  return side==='away'?Number(g.awayConv||0):Number(g.homeConv||0);
}

function sidePositive(g,side){
  const my=sideMarginConv(g,side);
  const foe=sideMarginConv(g,side==='away'?'home':'away');
  if(convictionActiveVsFoe(my,foe)&&my>0)return true;
  const wls=side==='away'?[g.awayDayWeek,g.awaySiteDay,g.awaySeriesMRT,g.awaySeriesSite]:[g.homeDayWeek,g.homeSiteDay,g.homeSeriesMRT,g.homeSeriesSite];
  return wls.some(isQualifyingCore);
}

function sideNegative(g,side){
  const my=sideMarginConv(g,side);
  const foe=sideMarginConv(g,side==='away'?'home':'away');
  if(convictionActiveVsFoe(my,foe)&&my<0)return true;
  const wls=side==='away'?[g.awayDayWeek,g.awaySiteDay,g.awaySeriesMRT,g.awaySeriesSite]:[g.homeDayWeek,g.homeSiteDay,g.homeSeriesMRT,g.homeSeriesSite];
  return wls.some(wl=>{
    const{w,l}=parseWL(String(wl).split(/\s/)[0]);
    const total=w+l;
    if(total<5)return false;
    return l>0&&w/l<=(1/2.5);
  });
}

function foeTooltipHtml(teamId){
  const game=GAMES.find(g=>g.away===teamId||g.home===teamId);
  if(!game)return '<div class="tooltip-head">No foe matchup today</div>';
  const foe=game.away===teamId?game.home:game.away;
  const foeAbbr=TEAMS[foe]?.abbr||foe;
  const isAway=game.away===teamId;
  const vals=isAway?[game.homeDayWeek,game.homeSiteDay,game.homeSeriesMRT,game.homeSeriesSite]:[game.awayDayWeek,game.awaySiteDay,game.awaySeriesMRT,game.awaySeriesSite];
  const gameNum=isAway?(game.gameDesc||vals[2]):(game.gameDesc||vals[2]);
  const statVals=[vals[0],vals[1],gameNum,vals[2],vals[3]];
  const labels=['Day/Week','Site Day','Game Num','Series MRT','Series Site'];
  let rows='';
  labels.forEach((label,i)=>{
    rows+=`<div class="tooltip-row"><span class="tooltip-cat">${label}</span><span>${formatLeagueStatText(statVals[i])}</span></div>`;
  });
  return `<div class="tooltip-head" style="display:flex;align-items:center;gap:8px;margin-bottom:8px">
    ${teamLogo(foe)}<span>${escapeHtml(TEAMS[foe]?.name||foe)} = Foe Today</span><span style="color:var(--text2);font-weight:600">(${escapeHtml(foeAbbr)})</span>
  </div>${rows}`;
}

function rowHoverTooltip(r){
  if(foeHoverEnabled)return `<div class="hover-tooltip">${foeTooltipHtml(r.team_id)}</div>`;
  return `<div class="hover-tooltip tooltip--team">
    <div class="tooltip-head">${escapeHtml(TEAMS[r.team_id]?.name||r.team_name||r.team_id)} - Category W-L</div>
    ${tooltipRowsFromBoard(r)}
  </div>`;
}

// ================================================================
// MAIN BOARD - DIVISION VIEW
// ================================================================
function buildDivisionBoard(){
  const board=document.getElementById('divisionBoard');
  if(!board)return;
  const mb=MAIN_BOARD;
  if((mb.nl&&mb.nl.length)||(mb.al&&mb.al.length)){
    buildDivisionBoardFromMainBoard(board,mb);
    return;
  }
  if(GAMES.length){
    buildDivisionBoardFromGames(board);
    return;
  }
  board.innerHTML='<div style="padding:24px;text-align:center;color:var(--text2)">No MLB data for this date</div>';
}

function isViewingToday(){
  return currentViewDate===calendarToday;
}

function updateDayChrome(cfg){
  cfg=cfg||runtimeMlbData||{};
  const viewingToday=isViewingToday();
  const todayBtn=document.getElementById('daySwitchToday');
  const yesterdayBtn=document.getElementById('daySwitchYesterday');
  const todayLabel=cfg.todayDateLabel||cfg.dateLabel||'';
  const ydayLabel=cfg.yesterdayDateLabel||'';
  if(todayBtn){
    todayBtn.classList.toggle('active',viewingToday);
    todayBtn.setAttribute('aria-selected',viewingToday?'true':'false');
    todayBtn.textContent='Today   '+todayLabel;
  }
  if(yesterdayBtn){
    yesterdayBtn.classList.toggle('active',!viewingToday);
    yesterdayBtn.setAttribute('aria-selected',!viewingToday?'true':'false');
    yesterdayBtn.textContent="Y'Day   "+ydayLabel;
  }
  const heroLeft=document.querySelector('.hero-left');
  const heroRight=document.querySelector('.hero-right');
  if(heroLeft)heroLeft.classList.toggle('hero-day-active',!viewingToday);
  if(heroRight)heroRight.classList.toggle('hero-day-active',viewingToday);
  const dateEl=document.getElementById('heroDateDisplay');
  if(dateEl){
    const label=escapeHtml(cfg.dateLabel||todayLabel);
    if(viewingToday){
      dateEl.innerHTML='<span class="hero-today-badge"><span class="hero-today-badge__live">Today Live</span><span class="hero-today-badge__date">'+label+'</span></span>';
    }else{
      dateEl.innerHTML='<span style="color:#888;font-size:10px;letter-spacing:1px">'+escapeHtml(cfg.dateLabel||ydayLabel)+'</span>';
    }
  }
  const ydayLabelEl=document.getElementById('heroYdayLabel');
  if(ydayLabelEl)ydayLabelEl.textContent=viewingToday?"Y'Day":'Today';
  const ydayDateEl=document.getElementById('heroYday');
  if(ydayDateEl)ydayDateEl.textContent=viewingToday?ydayLabel:(cfg.todayDateLabel||todayLabel);
  const routes=cfg.routes||{};
  const toggleLink=document.getElementById('ydayToggleLink');
  if(toggleLink){
    toggleLink.href=viewingToday?(routes.yesterday||'?date=yesterday'):(routes.today||window.location.pathname);
    if(viewingToday){
      toggleLink.innerHTML='<span class="hero-day-toggle__arrow" aria-hidden="true">\u2190</span><span>Y\'Day Results</span>';
    }else{
      toggleLink.innerHTML='<span class="hero-day-toggle__arrow" aria-hidden="true">\u2192</span><span>Back to Today</span>';
    }
  }
  const dailyLbl=document.querySelector('.wl-section-label[data-wl-period="daily"]');
  if(dailyLbl)dailyLbl.textContent=viewingToday?'Today':'Daily';
}

function applySnapshotData(data){
  if(!data)return;
  if(data.viewDate||data.view_date)currentViewDate=data.viewDate||data.view_date;
  if(Array.isArray(data.games)){
    GAMES=data.games;
    runtimeMlbData.games=GAMES;
    matchupBuilt=false;
    qualBuilt=false;
    leagueViewBuilt=false;
  }
  if(data.qualifications){
    runtimeMlbData.qualifications=data.qualifications;
    qualBuilt=false;
  }
  if(data.teams)Object.assign(TEAMS,data.teams);
  if(data.mainBoard||data.main_board){
    MAIN_BOARD=data.mainBoard||data.main_board;
    runtimeMlbData.mainBoard=MAIN_BOARD;
    buildDivisionBoard();
  }
  if(data.dateLabel||data.date_label){
    runtimeMlbData.dateLabel=data.dateLabel||data.date_label;
    updateDayChrome(runtimeMlbData);
  }
  if(data.isViewingToday!==undefined||data.is_today!==undefined){
    runtimeMlbData.isViewingToday=!!(data.isViewingToday??data.is_today);
  }
  if(data.scoreboard)applyScoreboard(data.scoreboard);
  if(data.pnl)runtimeMlbData.pnl=data.pnl;
  if(currentPage==='matchup')buildMatchupPage();
  if(currentPage==='qualifications')buildMoneyMovesPage(currentQualMode);
  if(currentMainView==='league'&&!document.getElementById('view-col-league')?.classList.contains('hidden')){
    buildLeagueColView();
    leagueViewBuilt=true;
  }
}

async function fetchSnapshot(){
  try{
    const res=await fetch(snapshotUrl+'?date='+encodeURIComponent(currentViewDate),{
      headers:{'Accept':'application/json'},
      credentials:'same-origin'
    });
    if(!res.ok)return;
    const data=await res.json();
    applySnapshotData(data);
    updateDayChrome(runtimeMlbData);
  }catch(err){
    console.error('[mlb2mins-test] snapshot error:',err);
  }
}

function startLiveBoardSync(){
  if(!isViewingToday())return;
  fetchSnapshot();
  setInterval(fetchSnapshot,snapshotMs);
}

function buildDivisionBoardFromMainBoard(board,mb){
  let html='';
  const rows=[...(mb.nl||[]),...(mb.al||[])];
  const byDiv={};
  rows.forEach(r=>{
    const div=TEAMS[r.team_id]?.div||'Other';
    if(!byDiv[div])byDiv[div]=[];
    byDiv[div].push(r);
  });
  let divIndex=0;
  sortDivisionNames().forEach(div=>{
    let teams=sortTeamsInDivision(byDiv[div]||[]);
    const collapsed=divisionExpandMode==='collapse'&&divIndex>0;
    divIndex++;
    html+=`<div class="div-block${collapsed?' collapsed':''}" data-division="${escapeHtml(div)}">
    <div class="div-header grid-main" style="cursor:pointer" onclick="this.parentElement.classList.toggle('collapsed')">
      <span class="div-chevron" aria-hidden="true">&#9660;</span>
      <span class="col-label">Line</span>
      <span class="col-label">Day Week</span>
      <span class="col-label">Site Day</span>
      <span class="div-name">${div}</span>
      <span class="col-label">Series MRT</span>
      <span class="col-label">Series Site</span>
      <span class="col-label">Line</span>
      <span class="plus-minus-header col-label" title="Conviction">+/-</span>
    </div>`;
    if(!teams.length){
      html+=`<div style="padding:12px 20px;color:var(--text2);font-style:italic;text-align:center;background:var(--surface)">No teams in this division for this date</div>`;
    }
    teams.forEach(r=>{
      const rowClass=mainBoardRowClass(r);
      const rowHoverCls=foeHoverEnabled?' foe-hover-only':'';
      const statVals=[r.day_record,r.day_site_record,r.game_number_record,r.series_site_record];
      const statCtx=rowStatCtx(statVals,'core');
      html+=`<div class="team-row grid-main ${rowClass}${rowHoverCls}">
        ${teamLogoCell(r.team_id,r.team_name)}
        <div class="team-cell line-val">${formatML(r.moneyline)}</div>
        <div class="team-cell stat-val">${formatStatCell(r.day_record,statCtx,0)}</div>
        <div class="team-cell stat-val">${formatStatCell(r.day_site_record,statCtx,1)}</div>
        <div class="game-desc" style="font-weight:600;text-align:center">${formatStatCell(r.game_number_record,statCtx,2)}</div>
        <div class="mrt-cell"><div class="mrt-core">${formatMrtPipeDisplay(r.series_mrt_display)}</div></div>
        <div class="team-cell stat-val">${formatStatCell(r.series_site_record,statCtx,3)}</div>
        <div class="team-cell line-val">${formatML(r.moneyline)}</div>
        ${lastColHtml(r)}
        ${rowHoverTooltip(r)}
      </div>`;
    });
    html+=`</div>`;
  });
  board.innerHTML=html;
}

function buildDivisionBoardFromGames(board){
  let html='';
  const byDiv={};
  GAMES.forEach(g=>{
    const awayDiv=TEAMS[g.away]?.div||'Other';
    const homeDiv=TEAMS[g.home]?.div||'Other';
    const divKey=awayDiv; // primary div is away team's div (simplified)
    // Put in home team's div
    if(!byDiv[homeDiv])byDiv[homeDiv]=[];
    byDiv[homeDiv].push(g);
  });

  DIVISIONS_ORDER.forEach(div=>{
    const games=byDiv[div]||[];
    html+=`<div class="div-block">
    <div class="div-header grid-main">
      <span></span>
      <span class="col-label">Line</span>
      <span class="col-label">Day Week</span>
      <span class="col-label">Site Day</span>
      <span class="div-name">${div}</span>
      <span class="col-label">Series MRT</span>
      <span class="col-label">Series Site</span>
      <span class="col-label">Line</span>
      <span class="plus-minus-header col-label" title="Conviction">+/-</span>
    </div>`;

    if(games.length===0){
      html+=`<div style="padding:12px 20px;color:var(--text2);font-style:italic;text-align:center;background:var(--surface)">No games scheduled for this date</div>`;
    }

    games.forEach(g=>{
      const homeTeam=TEAMS[g.home];
      const awayTeam=TEAMS[g.away];
      const awayRowClass=mainBoardRowClassFromGame(g.away);
      const homeRowClass=mainBoardRowClassFromGame(g.home);
      const awayCtx=rowStatCtx([g.awayDayWeek,g.awaySiteDay,g.awaySeriesMRT,g.awaySeriesSite],'core');
      const homeCtx=rowStatCtx([g.homeDayWeek,g.homeSiteDay,g.homeSeriesMRT,g.homeSeriesSite],'core');

      html+=`<div class="team-row grid-main ${awayRowClass}">
        ${teamLogoCell(g.away,awayTeam?.name)}
        <div class="team-cell line-val">${g.awayML>0?'+'+g.awayML:g.awayML}</div>
        <div class="team-cell stat-val">${formatStatCell(g.awayDayWeek,awayCtx,0)}</div>
        <div class="team-cell stat-val">${formatStatCell(g.awaySiteDay,awayCtx,1)}</div>
        <div class="game-desc" style="font-weight:600;text-align:center">${g.gameDesc}
          <div style="font-size:10px;color:var(--text2);font-weight:400">${awayTeam?.name||g.away} @ ${g.away===g.home?'':g.away}</div>
        </div>
        <div class="mrt-cell">
          <div class="mrt-core">${formatMrtPipeDisplay(g.awaySeriesMRT+' | '+g.awaySeriesMRTb)}</div>
        </div>
        <div class="team-cell stat-val">${g.awaySeriesSite}</div>
        <div class="team-cell line-val">${g.awayML>0?'+'+g.awayML:g.awayML}</div>
        ${resultColHtml(g.awayResult,g.awayConv)}
        <div class="hover-tooltip">
          <div class="tooltip-head">${awayTeam?.name} - Category W-L</div>
          ${tooltipRows(g,'away')}
        </div>
      </div>`;

      // HOME ROW
      html+=`<div class="team-row grid-main ${homeRowClass}">
        ${teamLogoCell(g.home,homeTeam?.name)}
        <div class="team-cell line-val">${g.homeML>0?'+'+g.homeML:g.homeML}</div>
        <div class="team-cell stat-val">${formatStatCell(g.homeDayWeek,homeCtx,0)}</div>
        <div class="team-cell stat-val">${formatStatCell(g.homeSiteDay,homeCtx,1)}</div>
        <div class="game-desc" style="font-size:13px;color:var(--text2);text-align:center">vs ${homeTeam?.name||g.home}</div>
        <div class="mrt-cell">
          <div class="mrt-core">${formatMrtPipeDisplay(g.homeSeriesMRT+' | '+g.homeSeriesMRTb)}</div>
        </div>
        <div class="team-cell stat-val">${formatStatCell(g.homeSeriesSite,homeCtx,3)}</div>
        <div class="team-cell line-val">${g.homeML>0?'+'+g.homeML:g.homeML}</div>
        ${resultColHtml(g.homeResult,g.homeConv)}
        <div class="hover-tooltip">
          <div class="tooltip-head">${homeTeam?.name} - Category W-L</div>
          ${tooltipRows(g,'home')}
        </div>
      </div>`;

      html+=`<div style="height:8px;background:#f5f1ec"></div>`;
    });

    html+=`</div>`;
  });

  board.innerHTML=html;
}

function tooltipRows(g,side){
  const cats=[
    {label:'Day/Week',val:side==='away'?g.awayDayWeek:g.homeDayWeek},
    {label:'Site Day',val:side==='away'?g.awaySiteDay:g.homeSiteDay},
    {label:'Series MRT',val:side==='away'?g.awaySeriesMRT:g.homeSeriesMRT},
    {label:'Series Site',val:side==='away'?g.awaySeriesSite:g.homeSeriesSite},
  ];
  return tooltipRowsFromCats(cats);
}

function tooltipRowsFromBoard(r){
  const mrt=String(r.series_mrt_display||'-').split('|')[0].trim();
  return tooltipRowsFromCats([
    {label:'Day/Week',val:r.day_record||'-'},
    {label:'Site Day',val:r.day_site_record||'-'},
    {label:'Series MRT',val:mrt},
    {label:'Series Site',val:r.series_site_record||'-'},
  ]);
}

function tooltipRowsFromCats(cats){
  let html='';
  cats.forEach(c=>{
    const wl=parseWL(String(c.val).replace(/[^0-9-]/g,'').replace('--','-'));
    const cls=wl.w>wl.l?'tv-green':wl.w<wl.l?'tv-red':'tv-neu';
    html+=`<div class="tooltip-row"><span class="tooltip-cat">${c.label}</span><span class="${cls}">${c.val}</span></div>`;
  });
  return html;
}

// ================================================================
// LEAGUE COLUMN VIEW
// ================================================================
function getLeagueMainBoardRows(){
  const rows=[...(MAIN_BOARD.al||[]),...(MAIN_BOARD.nl||[])];
  return rows.filter(r=>{
    const div=TEAMS[r.team_id]?.div||'';
    const isAl=div.startsWith('AL');
    if(leagueScope==='all')return true;
    return leagueConf==='AL'?isAl:!isAl;
  });
}

function leagueRowCells(r){
  const mrt=String(r.series_mrt_display||'-').split('|')[0].trim();
  return{
    team:TEAMS[r.team_id]?.name||r.team_name||r.team_id,
    teamId:r.team_id,
    day:r.day_record||'-',
    site:r.day_site_record||'-',
    gameNum:r.game_number_record||'-',
    mrt:mrt||'-',
    siteSer:leagueStatOneLine(r.series_site_record||'-'),
    conv:Number(r.conviction_score||0),
    line:r.moneyline,
  };
}

function sortLeagueRows(rows){
  const col=leagueSortCol;
  const dir=leagueSortDir;
  return rows.slice().sort((a,b)=>{
    const ca=leagueRowCells(a);
    const cb=leagueRowCells(b);
    let va,vb;
    if(col==='team'){va=ca.team;vb=cb.team;return dir*va.localeCompare(vb);}
    if(col==='conv'){va=ca.conv;vb=cb.conv;return dir*(va-vb);}
    va=String(ca[col]??'');vb=String(cb[col]??'');
    const pa=parseWL(va.split(/\s/)[0]);
    const pb=parseWL(vb.split(/\s/)[0]);
    return dir*((pa.w/(pa.l||1))-(pb.w/(pb.l||1)));
  });
}

function setLeagueSort(col){
  if(leagueSortCol===col)leagueSortDir*=-1;
  else{leagueSortCol=col;leagueSortDir=1;}
  buildLeagueColView();
}

function buildLeagueColView(){
  const table=document.getElementById('leagueColTable');
  if(!table)return;
  const headers=[
    {id:'team',label:'Team',thCls:'lcv-col-team'},
    {id:'day',label:'Day Week',thCls:'lcv-col-day'},
    {id:'site',label:'Site Day',thCls:'lcv-col-site'},
    {id:'gameNum',label:'Game Num',thCls:'lcv-col-gamenum'},
    {id:'mrt',label:'Series MRT',thCls:'lcv-col-mrt'},
    {id:'siteSer',label:'Series Site',thCls:'lcv-col-series-site'},
    {id:'conv',label:'Conviction',thCls:'lcv-col-conv'},
  ];
  let html=`<thead><tr>
    ${headers.map(h=>`<th class="lcv-sortable ${h.thCls||''}" onclick="setLeagueSort('${h.id}')">${h.label}${leagueSortCol===h.id?(leagueSortDir>0?' \u25B2':' \u25BC'):''}</th>`).join('')}
  </tr></thead><tbody>`;

  const leagues=leagueScope==='all'?[{key:'AL',label:'American League'},{key:'NL',label:'National League'}]:[{key:leagueConf,label:leagueConf==='AL'?'American League':'National League'}];
  leagues.forEach(lg=>{
    let pool=sortLeagueRows(getLeagueMainBoardRows().filter(r=>{
      const div=TEAMS[r.team_id]?.div||'';
      return lg.key==='AL'?div.startsWith('AL'):div.startsWith('NL');
    }));
    html+=`<tr class="lcv-league-head"><td colspan="${headers.length}">${lg.label}</td></tr>`;
    pool.forEach((r,idx)=>{
      const c=leagueRowCells(r);
      const band=Math.floor(idx/5)%2===0?'lcv-row-band-a':'lcv-row-band-b';
      html+=`<tr class="${band} lcv-data-row" data-team="${escapeHtml(c.teamId)}">
        <td class="lcv-col-team"><div class="lcv-team-cell">${teamLogo(c.teamId)}<span class="team-name">${escapeHtml(c.team)}</span></div></td>
        <td class="lcv-wl lcv-col-day">${formatLeagueStatText(c.day)}</td>
        <td class="lcv-wl lcv-col-site">${formatLeagueStatText(c.site)}</td>
        <td class="lcv-wl lcv-col-gamenum">${formatLeagueStatText(c.gameNum)}</td>
        <td class="lcv-wl lcv-col-mrt">${formatLeagueStatText(c.mrt)}</td>
        <td class="lcv-wl lcv-col-series-site lcv-series-site">${formatLeagueStatText(c.siteSer)}</td>
        <td class="lcv-wl lcv-col-conv">${convBadge(c.conv)}</td>
      </tr>`;
    });
  });

  html+=`</tbody>`;
  table.innerHTML=html;
  bindLeagueRowHovers();
}

function bindLeagueRowHovers(){
  document.querySelectorAll('#leagueColTable .lcv-data-row').forEach(tr=>{
    tr.style.cursor='pointer';
    tr.addEventListener('mouseenter',showLeagueFoeTip);
    tr.addEventListener('mouseleave',hideLeagueFoeTip);
  });
}

let leagueTipEl=null;
function showLeagueFoeTip(e){
  if(!foeHoverEnabled)return;
  const teamId=e.currentTarget.getAttribute('data-team');
  if(!teamId)return;
  hideLeagueFoeTip();
  leagueTipEl=document.createElement('div');
  leagueTipEl.className='hover-tooltip';
  leagueTipEl.style.cssText='display:block;position:fixed;z-index:400;pointer-events:none';
  leagueTipEl.innerHTML=foeTooltipHtml(teamId);
  document.body.appendChild(leagueTipEl);
  const rect=e.currentTarget.getBoundingClientRect();
  leagueTipEl.style.left=Math.min(rect.left,window.innerWidth-240)+'px';
  leagueTipEl.style.top=(rect.bottom+6)+'px';
}
function hideLeagueFoeTip(){
  if(leagueTipEl){leagueTipEl.remove();leagueTipEl=null;}
}

// ================================================================
// TEAM VS FOE VIEW
// ================================================================
function buildTeamVsFoeView(){
  const board=document.getElementById('teamVsFoeBoard');
  let html='';

  DIVISIONS_ORDER.forEach(div=>{
    const divGames=GAMES.filter(g=>TEAMS[g.home]?.div===div);
    if(!divGames.length)return;

    html+=`<div style="margin-bottom:24px">
    <h3 style="font-family:'Barlow Condensed',sans-serif;font-size:16px;font-weight:700;color:var(--brown);margin-bottom:10px;padding-left:4px">${div}</h3>
    <div class="tvf-row">`;

    divGames.forEach(g=>{
      const homeTeam=TEAMS[g.home];
      const awayTeam=TEAMS[g.away];
      html+=`<div class="tvf-card">
        <div class="tvf-head">
          ${teamLogo(g.home)}
          <span>${homeTeam?.name||g.home}</span>
          <span style="color:rgba(255,255,255,.6);font-size:11px;margin-left:auto">vs ${awayTeam?.name||g.away}</span>
        </div>
        <div class="tvf-body">
          ${tvfRow(g,'home','Day/Week',g.homeDayWeek)}
          ${tvfRow(g,'home','Site Day',g.homeSiteDay)}
          ${tvfRow(g,'home','Gm Num',g.homeSeriesMRT)}
          ${tvfRow(g,'home','Ser Site',g.homeSeriesSite)}
          <div style="padding:8px 12px;background:#f9f6f2;border-top:1px solid var(--border);display:flex;justify-content:space-between;font-size:11px;font-weight:600">
            <span style="color:var(--text2)">Result</span>
            ${resultColHtml(g.homeResult,g.homeConv)}
          </div>
        </div>
      </div>`;
    });

    html+=`</div></div>`;
  });

  board.innerHTML=html;
}

function tvfRow(g,side,label,val){
  const q=isQualifyingCore(val);
  const wl=parseWL(val.replace(/\s[A-Za-z].*/,''));
  const cls=wl.w>wl.l?'pos':wl.w<wl.l?'neg':'';
  return`<div class="tvf-team-row">
    <span style="font-size:11px;color:var(--text2);font-weight:600;min-width:70px">${label}</span>
    <span class="tvf-stat ${q?'pos':cls}">${val}</span>
  </div>`;
}

// ================================================================
// MATCHUP PAGE
// ================================================================
const matchupSectionModes={inside:'core',singles:'core',swing:'core'};
const mcBlackBoxState={};
const GAME_NUM_WORDS=['','One','Two','Three','Four','Five','Six','Seven'];

const DAY_NAME_TO_ABBR={
  Sunday:'Sun',Monday:'Mon',Tuesday:'Tue',Wednesday:'Wed',Thursday:'Thu',Friday:'Fri',Saturday:'Sat',
  Sun:'Sun',Mon:'Mon',Tue:'Tue',Wed:'Wed',Thu:'Thu',Fri:'Fri',Sat:'Sat',
};

function abbreviateDayName(name){
  const n=String(name??'').trim();
  if(!n)return '';
  if(DAY_NAME_TO_ABBR[n])return DAY_NAME_TO_ABBR[n];
  if(n.length<=3)return n.charAt(0).toUpperCase()+n.slice(1).toLowerCase();
  return n.slice(0,3).charAt(0).toUpperCase()+n.slice(1,3).toLowerCase();
}

function matchupViewDayName(){
  const fromPayload=runtimeMlbData.viewDayName;
  if(fromPayload)return abbreviateDayName(fromPayload)||'—';
  if(currentViewDate){
    try{
      return new Date(currentViewDate+'T12:00:00').toLocaleDateString('en-US',{weekday:'short'});
    }catch(e){/* fall through */}
  }
  return '—';
}

function formatGameNumLabel(g){
  const n=Number(g.gameNumber)||0;
  const fromDesc=String(g.gameDesc||'').match(/Game\s+(\d+)/i);
  const num=fromDesc?parseInt(fromDesc[1],10):n;
  if(num>=1&&num<=7)return`Game ${GAME_NUM_WORDS[num]||num}`;
  const m=String(g.gameDesc||'').match(/Game\s+\S+/i);
  return m?m[0]:`Game ${num||'—'}`;
}

function matchupWlOnly(val){
  return coreToken(String(val??'').trim())||'\u2014';
}

/** Extract W-L for side columns; day/week labels stay in center only. */
function matchupSideWl(val,cat){
  const raw=String(val??'').trim();
  if(!raw)return '\u2014';
  if(cat==='dayWeek'){
    const m=raw.match(/(\d+\s*-\s*\d+)/);
    if(m)return m[1].replace(/\s/g,'');
    const tok=coreToken(raw);
    if(/^\d+-\d+$/.test(tok))return tok;
    return '\u2014';
  }
  return matchupWlOnly(val);
}

function matchupValForClass(val,cat){
  if(cat==='dayWeek'){
    const wl=matchupSideWl(val,cat);
    return wl==='\u2014'?val:wl;
  }
  return val;
}

function gameNumShortLabel(g){
  const n=Number(g.gameNumber)||0;
  const fromDesc=String(g.gameDesc||'').match(/Game\s+(\d+)/i);
  const num=fromDesc?parseInt(fromDesc[1],10):n;
  return num>=1?`G${num}`:'G\u2014';
}

/** Strip W-L and Aw/Hm prefixes from record tail (center already shows Aw/Hm tags). */
function matchupCenterExtra(val){
  return String(val||'')
    .replace(/^\d+\s*-\s*\d+\s*/,'')
    .replace(/\b(Aw|Hm)\b/gi,'')
    .replace(/\s+/g,' ')
    .trim();
}

/** Side columns: numbers only; Aw/Hm + labels live in center (static away|home columns). */
function matchupCenterCellHtml(cat,g,mode,i,aVal,hVal){
  const mid=matchupCenterCatLabel(i,mode);
  if(cat==='dayWeek'){
    return`<span class="mc-cat-main">${escapeHtml(matchupViewDayName())}</span>`;
  }
  if(cat==='siteDay'){
    return`<div class="mc-cat-row">
      <span class="mc-tag mc-tag--aw">Aw</span>
      <span class="mc-cat-main">${escapeHtml(mid)}</span>
      <span class="mc-tag mc-tag--hm">Hm</span>
    </div>`;
  }
  if(cat==='gameNum'){
    const short=gameNumShortLabel(g);
    return`<div class="mc-cat-row">
      <span class="mc-tag mc-tag--aw">Aw</span>
      <span class="mc-cat-main">${escapeHtml(short)}</span>
      <span class="mc-tag mc-tag--hm">Hm</span>
    </div>`;
  }
  if(cat==='seriesSite'){
    const aExtra=matchupCenterExtra(aVal);
    const hExtra=matchupCenterExtra(hVal);
    if(aExtra||hExtra){
      const same=aExtra&&hExtra&&aExtra.toLowerCase()===hExtra.toLowerCase();
      if(same){
        return`<div class="mc-cat-row">
          <span class="mc-tag mc-tag--aw">Aw</span>
          <span class="mc-cat-main">${escapeHtml(aExtra)}</span>
          <span class="mc-tag mc-tag--hm">Hm</span>
        </div>`;
      }
      return`<div class="mc-cat-row mc-cat-row--series">
        <span class="mc-tag mc-tag--aw">Aw</span>
        <span class="mc-cat-side-txt">${escapeHtml(aExtra||'\u2014')}</span>
        <span class="mc-cat-sep">/</span>
        <span class="mc-cat-side-txt">${escapeHtml(hExtra||'\u2014')}</span>
        <span class="mc-tag mc-tag--hm">Hm</span>
      </div>`;
    }
    return`<div class="mc-cat-row">
      <span class="mc-tag mc-tag--aw">Aw</span>
      <span class="mc-cat-main">${escapeHtml(mid)}</span>
      <span class="mc-tag mc-tag--hm">Hm</span>
    </div>`;
  }
  return`<span class="mc-cat-main">${escapeHtml(mid)}</span>`;
}

function matchupCenterCatLabel(i,mode){
  if(mode==='streaks')return['Day','Site','Game','Series'][i]||MATCHUP_CAT_LABELS[i];
  if(i===0)return matchupViewDayName();
  return['Site','Game','Series'][i-1]||MATCHUP_CAT_LABELS[i];
}

function matchupGridClass(count){
  if(count<=1)return'matchup-cards-grid matchup-cards-grid--n1';
  if(count===2)return'matchup-cards-grid matchup-cards-grid--n2';
  return'matchup-cards-grid';
}

function buildMatchupPage(){
  const content=document.getElementById('matchupContent');
  if(!content)return;
  let html='';

  const inside=[];
  const singles=[];
  const swing=[];

  GAMES.forEach(g=>{
    if(matchupSideConflict(g,'away','core')||matchupSideConflict(g,'home','core')){
      return;
    }
    const ap=matchupSidePositive(g,'away','core');
    const hp=matchupSidePositive(g,'home','core');
    const an=matchupSideNegative(g,'away','core');
    const hn=matchupSideNegative(g,'home','core');
    if((ap&&hn)||(an&&hp))inside.push(g);
    else if((ap&&!hp&&!hn)||(hp&&!ap&&!an))singles.push(g);
    else if((an&&!hn&&!ap)||(hn&&!an&&!hp))swing.push(g);
  });

  [inside,singles,swing].forEach(arr=>arr.sort((a,b)=>(a.rot||0)-(b.rot||0)));

  html+=groupSection('\u26BE Inside the Park Home Run Qualifiers [ Congruence ]','qgh-brown','inside',inside);
  html+=groupSection('Solid Single Team Play On Qualifiers [ Clean ]','qgh-green','singles',singles);
  html+=groupSection('Swing N Miss Single Team Play Against Qualifiers [ Clean ]','qgh-red','swing',swing);

  content.innerHTML=html;
}

function groupSection(title,cls,id,games){
  const mode=matchupSectionModes[id]||currentMatchupMode;
  let html=`<div class="qual-section matchup-section">
    <div class="qual-group-head ${cls}">
      <span>${title}</span>
      <div class="qgh-core-streaks">
        <button type="button" class="qs-btn ${mode==='core'?'active':''}" onclick="setMatchupSectionView('${id}','core')">CORE</button>
        <button type="button" class="qs-btn ${mode==='streaks'?'active':''}" onclick="setMatchupSectionView('${id}','streaks')">Streaks</button>
      </div>
    </div>`;

  if(!games.length){
    html+=`<div class="no-qual">${MATCHUP_EMPTY[id]||'No matchups qualify today'}</div>`;
  } else {
    html+=`<div class="${matchupGridClass(games.length)}">`;
    games.forEach(g=>{html+=buildMatchupCard(g,mode,id);});
    html+=`</div>`;
  }

  html+=`</div>`;
  return html;
}

function mrtPanelVal(panel,fallback){
  if(panel&&typeof panel==='object')return panel;
  const token=coreToken(String(panel??fallback??'0-0'));
  return{left:token,right:token,display:token};
}

function mrtBlackValue(g,side,cat){
  const mrt=side==='away'?g.awayMRTs:g.homeMRTs;
  const panel=mrtPanelVal(mrt?.[cat],'0-0');
  return panel.display||panel.left||'0-0';
}

function mrtBlackTextClass(val,mode){
  if(mode!=='streaks')return'neu';
  if(qualPositive(val,'streaks'))return'pos';
  if(qualNegative(val,'streaks'))return'neg';
  return'neu';
}

function mcBlackBoxCenterLabel(cat,i,g,side){
  if(cat==='dayWeek')return matchupViewDayName();
  if(cat==='siteDay'){
    const raw=String(side==='away'?g.awaySiteDay:g.homeSiteDay||'');
    const m=raw.match(/\b(Aw|Hm)\b/gi);
    return m&&m.length>=2?`${m[0]} ${m[1]}`:m?`${m[0]} Site`:'Site';
  }
  if(cat==='gameNum')return formatGameNumLabel(g);
  if(cat==='seriesSite'){
    const raw=String(side==='away'?g.awaySeriesSite:g.homeSeriesSite||'');
    const parts=raw.match(/\b(Aw|Hm)\b/gi);
    const gn=raw.match(/G\d+/i);
    return [parts?.[0],gn?.[0],parts?.[1]].filter(Boolean).join(' ')||'Series';
  }
  return['Day','Site','Game','Series'][i];
}

function buildMcBlackBoxHtml(g,mode,cardId){
  const st=mcBlackBoxState[cardId]||{left:false,right:false};
  const open=st.left||st.right;
  let rows='';
  MATCHUP_CATS.forEach((cat,i)=>{
    const leftRaw=st.left?mrtBlackValue(g,'away',cat):null;
    const rightRaw=st.right?mrtBlackValue(g,'home',cat):null;
    const leftVal=leftRaw!=null?escapeHtml(leftRaw):'\u2014';
    const rightVal=rightRaw!=null?escapeHtml(rightRaw):'\u2014';
    const lCls=leftRaw!=null?mrtBlackTextClass(leftRaw,'streaks'):'neu';
    const rCls=rightRaw!=null?mrtBlackTextClass(rightRaw,'streaks'):'neu';
    const bbLabel=mcBlackBoxCenterLabel(cat,i,g,'away');
    rows+=`<div class="mc-bb-row">
      <span class="mc-bb-mrt ${lCls}">${leftVal}</span>
      <span class="mc-bb-cat">${escapeHtml(bbLabel)}</span>
      <span class="mc-bb-mrt ${rCls}">${rightVal}</span>
    </div>`;
  });
  return`<div class="mc-black-box ${open?'open':''}" id="bb-${cardId}" aria-hidden="${open?'false':'true'}">${rows}</div>`;
}

function buildMatchupCard(g,mode,groupType){
  const awayTeam=TEAMS[g.away];
  const homeTeam=TEAMS[g.home];
  const borderCls=groupType==='inside'?'qc-congruence':groupType==='singles'?'qc-green':'qc-red';
  const awayVals=matchupSideValues(g,'away',mode);
  const homeVals=matchupSideValues(g,'home',mode);
  const cardId=`mc-${g.rot}`;
  if(!mcBlackBoxState[cardId])mcBlackBoxState[cardId]={left:false,right:false};
  const bb=mcBlackBoxState[cardId];

  let coreRows='';
  MATCHUP_CATS.forEach((cat,i)=>{
    const aVal=awayVals[i];
    const hVal=homeVals[i];
    const aCls=matchupCellClass(matchupValForClass(aVal,cat),mode);
    const hCls=matchupCellClass(matchupValForClass(hVal,cat),mode);
    const aWl=escapeHtml(matchupSideWl(aVal,cat));
    const hWl=escapeHtml(matchupSideWl(hVal,cat));
    const center=matchupCenterCellHtml(cat,g,mode,i,aVal,hVal);
    coreRows+=`<div class="mc-row">
      <div class="mc-val ${aCls}">${aWl}</div>
      <div class="mc-cat">${center}</div>
      <div class="mc-val ${hCls}">${hWl}</div>
    </div>`;
  });

  const convLabel=g.awayResult||g.homeResult?'Result':'Conviction';
  const triLeft=bb.left?'\u25C0':'\u25B6';
  const triRight=bb.right?'\u25B6':'\u25C0';

  return`<div class="matchup-card qual-card ${borderCls}" id="${cardId}" data-mc-mode="${mode}">
    <div class="mc-header-shell">
      <div class="mc-header">
        <div class="mc-header-team mc-header-away">
          ${teamLogo(g.away)}
          <span>${escapeHtml(awayTeam?.name||g.away)}</span>
        </div>
        <div class="mc-header-center">
          <span class="mc-at">@</span>
          <span class="mc-header-ml">${formatML(g.awayML)}</span>
          <span class="mc-header-ml">${formatML(g.homeML)}</span>
        </div>
        <div class="mc-header-team mc-header-home">
          <span>${escapeHtml(homeTeam?.name||g.home)}</span>
          ${teamLogo(g.home)}
        </div>
      </div>
    </div>
    <div class="mc-body">
      ${coreRows}
      <div class="mc-conv-row qc-conv-row">
        <div class="mc-conv">${matchupConvHtml(g,'away',mode)}</div>
        <div class="mc-cat mc-conv-label">${convLabel}</div>
        <div class="mc-conv">${matchupConvHtml(g,'home',mode)}</div>
      </div>
    </div>
    <div class="mc-streaks-bar">
      <div class="mc-streaks-bar-team mc-streaks-bar-team--away">
        ${teamLogo(g.away)}
        <button type="button" class="mc-streaks-tri ${bb.left?'open':''}" id="tri-left-${cardId}" onclick="toggleMcBlackBox('${cardId}','left')" aria-label="${escapeHtml(awayTeam?.name||g.away)} MRT panel" aria-expanded="${bb.left?'true':'false'}">${triLeft}</button>
      </div>
      <div class="mc-streaks-bar-mid">Streaks</div>
      <div class="mc-streaks-bar-team mc-streaks-bar-team--home">
        <button type="button" class="mc-streaks-tri ${bb.right?'open':''}" id="tri-right-${cardId}" onclick="toggleMcBlackBox('${cardId}','right')" aria-label="${escapeHtml(homeTeam?.name||g.home)} MRT panel" aria-expanded="${bb.right?'true':'false'}">${triRight}</button>
        ${teamLogo(g.home)}
      </div>
    </div>
    ${buildMcBlackBoxHtml(g,mode,cardId)}
  </div>`;
}

function toggleMcBlackBox(cardId,side){
  if(!mcBlackBoxState[cardId])mcBlackBoxState[cardId]={left:false,right:false};
  mcBlackBoxState[cardId][side]=!mcBlackBoxState[cardId][side];
  const st=mcBlackBoxState[cardId];
  const g=GAMES.find(x=>`mc-${x.rot}`===cardId);
  const card=document.getElementById(cardId);
  if(!g||!card)return;
  const mode=card.getAttribute('data-mc-mode')||'core';
  const bb=card.querySelector('.mc-black-box');
  if(bb){
    const tmp=document.createElement('div');
    tmp.innerHTML=buildMcBlackBoxHtml(g,mode,cardId);
    bb.replaceWith(tmp.firstElementChild);
  }
  const triL=document.getElementById(`tri-left-${cardId}`);
  const triR=document.getElementById(`tri-right-${cardId}`);
  if(triL){
    triL.classList.toggle('open',st.left);
    triL.textContent=st.left?'\u25C0':'\u25B6';
    triL.setAttribute('aria-expanded',st.left?'true':'false');
  }
  if(triR){
    triR.classList.toggle('open',st.right);
    triR.textContent=st.right?'\u25B6':'\u25C0';
    triR.setAttribute('aria-expanded',st.right?'true':'false');
  }
}

function setMatchupSectionView(sectionId,mode){
  matchupSectionModes[sectionId]=mode;
  buildMatchupPage();
}

function renderSdxpertsCapperCard(item){
  const capperId=String(item.ecapper_id||'').trim();
  const photoPath=String(item.photo_lrg||'');
  const photo=photoPath?`https://www.playbooksports.com${photoPath.replace(/"/g,'')}`:'';
  const name=escapeHtml(String(item.ecapper_name||'Capper'));
  const yday=escapeHtml(String(item.total_record||'—'));
  const l10=escapeHtml(String(item.total_record_10||'—'));
  const capperCls=escapeHtml(capperId);
  const picksUrl=capperId
    ?`https://www.picksite.com/picks?ECAPPER_ID=${encodeURIComponent(capperId)}`
    :'#';
  const imgHtml=photo
    ?`<img class="${capperCls}" src="${photo}" alt="${name}">`
    :'';
  return`<div class="single-authority-member" style="margin-top:40px">
    <div class="part-pic">
      <a href="${picksUrl}" target="_blank" rel="noopener noreferrer">${imgHtml}</a>
    </div>
    <div class="part-info" style="margin-left:auto;margin-right:auto">
      <span class="member-name">${name}</span>
      <span class="member-designation">
        <span class="winning-number">${yday}<br>${l10}</span>
      </span>
    </div>
  </div>`;
}

async function loadMatchupSdxperts(){
  const host=document.getElementById('matchupSdxpertsCappers');
  if(!host)return;
  try{
    const res=await fetch('/fetchData_yesterday',{headers:{Accept:'application/json'}});
    if(!res.ok)throw new Error('fetch failed');
    const data=await res.json();
    if(!Array.isArray(data)||!data.length){
      host.innerHTML='<p class="sdx-empty">No yesterday winners to display.</p>';
      return;
    }
    const shuffled=data.slice().sort(()=>Math.random()-0.5).slice(0,3);
    host.innerHTML=shuffled.map(renderSdxpertsCapperCard).join('');
  }catch(e){
    host.innerHTML='<p class="sdx-empty">Unable to load yesterday winners.</p>';
  }
}

// ================================================================
// TAB 3 — $MONEY MOVES (formerly Qualifications)
// ================================================================
const MONEY_MOVES_EMPTY={
  pure:'No Pure Dove Dual Qualifiers Today',
  good:'No White Dove Qualifiers Today',
  bad:'No White Dove Qualifiers Today',
  misc:'No Dirty White Boys Today — Clean Slate ✓',
};
const QUAL_CAT_KEYS=['dayWk','siteDy','gameNum','serMRT','serSite'];
const QUAL_CAT_LABELS=['Day/Week','Site Day','Game Number','Series MRT','Series Site'];
const QUAL_STAKE=100;

const emptyQualBucket=()=>({
  daily:{w:0,l:0,dollars:0},
  weekly:{w:0,l:0,dollars:0},
  ytd:{w:0,l:0,dollars:0},
  pl1:{w:0,l:0,dollars:0},
  pl2:{w:0,l:0,dollars:0},
});

const qualState={core:emptyQualBucket(),streaks:emptyQualBucket()};
let qualGoodSort={col:'good',dir:-1};
let qualBadSort={col:'bad',dir:1};
let qualPureSort={col:'good',dir:-1};

function qualSortKey(entry,col){
  if(col==='good')return entry.sortGood!=null?Number(entry.sortGood):parseWlRatioSort(entry.gameNum);
  if(col==='bad')return entry.sortBad!=null?Number(entry.sortBad):parseWlRatioSort(entry.gameNum);
  if(col==='team')return String(TEAMS[entry.team]?.name||entry.team||'');
  return 0;
}

function parseWlRatioSort(wlStr){
  const{w,l}=parseWL(coreToken(String(wlStr??'').replace(/\s.*/,'')));
  if(l===0)return w>0?99:0;
  if(w===0)return 0;
  return w/l;
}

function sortQualTeams(teams,sortState){
  const{col,dir}=sortState;
  return teams.slice().sort((a,b)=>{
    const av=qualSortKey(a,col);
    const bv=qualSortKey(b,col);
    if(typeof av==='string'&&typeof bv==='string')return dir*av.localeCompare(bv);
    return dir*((Number(av)||0)-(Number(bv)||0));
  });
}

function qualSortState(section){
  if(section==='bad')return qualBadSort;
  if(section==='pure')return qualPureSort;
  return qualGoodSort;
}

function toggleQualSort(section,col){
  const state=qualSortState(section);
  if(state.col===col)state.dir*=-1;
  else{state.col=col;state.dir=section==='bad'?1:-1;}
  buildMoneyMovesPage(currentQualMode);
}

function qualSortMark(section,col){
  const state=qualSortState(section);
  if(state.col!==col)return '';
  return state.dir>0?' \u25B2':' \u25BC';
}

function readMoneyFromDom(id){
  const el=document.getElementById(id);
  if(!el)return 0;
  const t=String(el.textContent||'').trim();
  const neg=t.startsWith('-');
  const m=t.match(/\$([\d,]+)/);
  if(!m)return 0;
  return(neg?-1:1)*parseInt(m[1].replace(/,/g,''),10);
}

function initQualStateFromDom(){
  const read=(id)=>{const el=document.getElementById(id);return el?parseInt(el.textContent,10)||0:0;};
  qualState.core.daily.w=read('dailyW');
  qualState.core.daily.l=read('dailyL');
  qualState.core.weekly.w=read('weeklyW');
  qualState.core.weekly.l=read('weeklyL');
  qualState.core.ytd.w=read('ytdW');
  qualState.core.ytd.l=read('ytdL');
  qualState.core.pl1.w=read('aq-core-pl1-w');
  qualState.core.pl1.l=read('aq-core-pl1-l');
  qualState.core.pl2.w=read('aq-core-pl2-w');
  qualState.core.pl2.l=read('aq-core-pl2-l');
  qualState.core.daily.dollars=readMoneyFromDom('aq-core-daily-m');
  qualState.core.weekly.dollars=readMoneyFromDom('aq-core-weekly-m');
  qualState.core.ytd.dollars=readMoneyFromDom('aq-core-ytd-m');
  qualState.core.pl1.dollars=readMoneyFromDom('aq-core-pl1-m');
  qualState.core.pl2.dollars=readMoneyFromDom('aq-core-pl2-m');
  ['daily','weekly','ytd','pl1','pl2'].forEach(p=>{
    qualState.streaks[p].w=read(`aq-streak-${p}-w`);
    qualState.streaks[p].l=read(`aq-streak-${p}-l`);
    qualState.streaks[p].dollars=readMoneyFromDom(`aq-streak-${p}-m`);
  });
  syncWlUi();
}

function formatQualMoney(n){
  const v=Number(n)||0;
  return(v>=0?'+':'-')+'$'+Math.abs(v).toLocaleString();
}

function syncQualGradingUi(mode){
  const st=qualState[mode]||qualState.core;
  const prefix=mode==='streaks'?'aq-streak':'aq-core';
  const set=(id,v)=>{const el=document.getElementById(id);if(el)el.textContent=v;};
  const periods=[['daily','daily'],['weekly','weekly'],['ytd','ytd'],['pl1','pl1'],['pl2','pl2']];
  periods.forEach(([key,id])=>{
    set(`${prefix}-${id}-w`,st[key].w);
    set(`${prefix}-${id}-l`,st[key].l);
    set(`${prefix}-${id}-m`,formatQualMoney(st[key].dollars));
  });
}

function syncWlUi(){
  syncQualGradingUi('core');
  syncQualGradingUi('streaks');
  const set=(id,v)=>{const el=document.getElementById(id);if(el)el.textContent=v;};
  set('dailyW',qualState.core.daily.w);
  set('dailyL',qualState.core.daily.l);
  set('weeklyW',qualState.core.weekly.w);
  set('weeklyL',qualState.core.weekly.l);
  set('ytdW',qualState.core.ytd.w);
  set('ytdL',qualState.core.ytd.l);
  set('globalWin',qualState.core.ytd.w);
  set('globalLoss',qualState.core.ytd.l);
  refreshPnlDisplays();
}

function formatPnLText(stats){
  const w=Number(stats?.w??0);
  const l=Number(stats?.l??0);
  const dollars=Number(stats?.dollars??0);
  const prefix=dollars>=0?'+':'-';
  return`${w}-${l} ${prefix}$${Math.abs(dollars).toLocaleString()}`;
}

function refreshPnlDisplays(){
  const pnl=runtimeMlbData.pnl||{};
  const dir=pnl.directional||{};
  const ratio=pnl.ratioBelow||{};
  const pnlEl=document.getElementById('pnlDisplay');
  if(pnlEl)pnlEl.textContent=formatPnLText(dir);
  const pnl2=document.getElementById('pnlDisplayLt21');
  if(pnl2)pnl2.textContent=formatPnLText(ratio);
  const aqAll=document.getElementById('aq-pnl-all');
  if(aqAll)aqAll.textContent=formatPnLText(dir);
}

function qualGradingMode(){
  return currentPage==='qualifications'?currentQualMode:'core';
}

function adjustQual(period,wl,mult){
  const mode=qualGradingMode();
  const bucket=qualState[mode];
  if(!bucket||!bucket[period])return;
  const n=Math.max(1,parseInt(mult,10)||1);
  bucket[period][wl]+=n;
  const delta=QUAL_STAKE*n;
  bucket[period].dollars+=wl==='w'?delta:-delta;
  syncWlUi();
}

function qualFoeTooltipHtml(entry,mode){
  const team=entry.team;
  const foe=entry.foe;
  if(!foe||foe==='\u2014'||foe==='—'){
    return '<div class="tooltip-head">No foe scheduled</div>';
  }
  const game=GAMES.find(g=>g.away===team||g.home===team);
  if(!game){
    return `<div class="tooltip-head">${teamLogo(foe)}<span>${escapeHtml(TEAMS[foe]?.name||foe)}</span></div>`;
  }
  const isAway=game.away===team;
  let statVals;
  if(mode==='streaks'){
    const m=isAway?game.homeMRTs:game.awayMRTs;
    statVals=MATCHUP_CATS.map(c=>mrtPanelVal(m?.[c],'0-0').display);
  }else{
    statVals=isAway
      ?[game.homeDayWeek,game.homeSiteDay,formatGameNumLabel(game),game.homeSeriesMRT,game.homeSeriesSite]
      :[game.awayDayWeek,game.awaySiteDay,formatGameNumLabel(game),game.awaySeriesMRT,game.awaySeriesSite];
  }
  const labels=['Day/Week','Site Day','Game Number','Series MRT','Series Site'];
  let rows='';
  labels.forEach((label,i)=>{
    rows+=`<div class="tooltip-row"><span class="tooltip-cat">${label}</span><span>${formatLeagueStatText(statVals[i])}</span></div>`;
  });
  const foeConv=isAway?Number(game.homeConv||0):Number(game.awayConv||0);
  const convCls=foeConv>0?'lcv-pos-text':foeConv<0?'lcv-neg-text':'';
  const convLine=`<div class="tooltip-row" style="margin-top:8px;border-top:1px solid var(--border);padding-top:6px"><span class="tooltip-cat">Foe Conviction</span><span class="${convCls}">${foeConv>0?'+'+foeConv:foeConv}</span></div>`;
  return `<div class="tooltip-head" style="display:flex;align-items:center;gap:8px;margin-bottom:8px">
    ${teamLogo(foe)}<span>${escapeHtml(TEAMS[foe]?.name||foe)}</span>
  </div>${rows}${convLine}`;
}

function formatQualFoeCell(entry,mode){
  const foe=entry.foe||'';
  if(!foe||foe==='\u2014'||foe==='—'){
    return'<div class="team-cell qual-foe-cell">\u2014</div>';
  }
  const mlTxt=entry.foeMl!=null&&entry.foeMl!==''?formatML(entry.foeMl):'';
  const mlLine=mlTxt?`<span class="qual-foe-ml">${mlTxt}</span>`:'';
  return`<div class="team-cell qual-foe-cell qual-foe-hover">
    <div class="team-logo-cell qual-foe-logo-cell">${teamLogo(foe)}${teamNameLabel(foe,TEAMS[foe]?.name)}${mlLine}</div>
    <div class="hover-tooltip">${qualFoeTooltipHtml(entry,mode)}</div>
  </div>`;
}

function firstQualCategory(entry,wantPos,mode){
  const vals={
    dayWk:entry.dayWk,
    siteDy:entry.siteDy,
    gameNum:entry.gameNum,
    serMRT:entry.serMRT,
    serSite:entry.serSite,
  };
  for(let i=0;i<QUAL_CAT_KEYS.length;i++){
    const k=QUAL_CAT_KEYS[i];
    const v=vals[k];
    const ok=wantPos?qualPositive(v,mode):qualNegative(v,mode);
    if(ok)return{key:k,label:QUAL_CAT_LABELS[i],val:v,pos:wantPos};
  }
  return null;
}

function formatQualMetricCell(entry,section,mode){
  const vals=[entry.dayWk,entry.siteDy,entry.gameNum,entry.serMRT,entry.serSite];
  const ctx=rowStatCtx(vals,mode);
  if(section==='pure'){
    const pos=firstQualCategory(entry,true,mode);
    const neg=firstQualCategory(entry,false,mode);
    const parts=[];
    if(pos)parts.push(`<div class="qual-metric-lbl">${escapeHtml(pos.label)}</div>${formatStatCell(pos.val,ctx,QUAL_CAT_KEYS.indexOf(pos.key))}`);
    if(neg)parts.push(`<div class="qual-metric-lbl qual-metric-lbl--bad">${escapeHtml(neg.label)}</div>${formatStatCell(neg.val,ctx,QUAL_CAT_KEYS.indexOf(neg.key))}`);
    if(!parts.length)return escapeHtml('\u2014');
    return`<div class="qual-metric-stack">${parts.join('')}</div>`;
  }
  const wantPos=section!=='bad';
  const hit=firstQualCategory(entry,wantPos,mode);
  if(!hit)return escapeHtml('\u2014');
  return`<div class="qual-metric-lbl">${escapeHtml(hit.label)}</div>${formatStatCell(hit.val,ctx,QUAL_CAT_KEYS.indexOf(hit.key))}`;
}

function qualGameNumCell(entry,mode){
  const ctx=rowStatCtx([entry.dayWk,entry.siteDy,entry.gameNum,entry.serMRT,entry.serSite],mode);
  return`<div class="team-cell">${formatStatCell(entry.gameNum,ctx,2)}</div>`;
}

function qualPlayCell(entry,playKind){
  if(playKind==='foe'){
    const foe=entry.foe;
    if(!foe||foe==='\u2014'||foe==='—')return'<div class="team-cell qual-play-line-cell">\u2014</div>';
    return`<div class="team-cell qual-play-line-cell">${teamLogoCell(foe,TEAMS[foe]?.name)}</div>`;
  }
  if(playKind==='shrug'){
    return'<div class="team-cell qual-play-line-cell"><span class="qual-play-shrug" title="You decide, Mr. Viewer">\uD83E\uDD37</span></div>';
  }
  return`<div class="team-cell qual-play-line-cell">${teamLogoCell(entry.team,TEAMS[entry.team]?.name)}</div>`;
}

function qualViewDayLabel(){
  const fromPayload=runtimeMlbData.viewDayName;
  if(fromPayload)return abbreviateDayName(fromPayload)||fromPayload;
  return '\u2014';
}

function renderMoneyMovesRow(entry,mode,section){
  const {team,ml,dayWk,siteDy,serMRT,serSite}=entry;
  const vals=[dayWk,siteDy,entry.gameNum,serMRT,serSite];
  const ctx=rowStatCtx(vals,mode);
  const rowClass=section==='pure'?'row-pure':section==='good'?'row-orange':section==='bad'?'row-pink':'';
  const playKind=section==='bad'?'foe':'team';
  return `<div class="team-row grid-qual ${rowClass}">
    ${teamLogoCell(team,TEAMS[team]?.name)}
    <div class="team-cell">${formatML(ml)}</div>
    <div class="team-cell">${escapeHtml(qualViewDayLabel())}</div>
    <div class="team-cell stat-val">${formatStatCell(siteDy,ctx,1)}</div>
    <div class="game-desc qual-good-col">${formatQualMetricCell(entry,section,mode)}</div>
    ${qualGameNumCell(entry,mode)}
    <div class="team-cell">${formatStatCell(serMRT,ctx,3)}</div>
    <div class="team-cell stat-val">${formatStatCell(serSite,ctx,4)}</div>
    ${formatQualFoeCell(entry,mode)}
    ${qualPlayCell(entry,playKind)}
  </div>`;
}

function qualSectionHead(title,sectionClass,iconHtml){
  return`<div class="wd-head wd-head--qual ${sectionClass}">
    <div style="display:flex;align-items:center;gap:10px">
      ${iconHtml}
      <div class="wd-title">${title}</div>
    </div>
  </div>`;
}

function qualTableHeader(section,mode){
  const catCol=section==='bad'
    ?(mode==='streaks'?'The Bad (MRT)':'The Bad')
    :section==='pure'
      ?(mode==='streaks'?'Dual Qualifiers (MRT)':'The Good / The Bad')
      :(mode==='streaks'?'The Good (MRT)':'The Good');
  const sortCol=section==='bad'?'bad':section==='pure'?'good':'good';
  const hdrStyle=section==='bad'?'background:#1a1a1a;color:#fff':section==='pure'?'background:var(--brown);color:#fff':'';
  const lblStyle=hdrStyle?'color:#fff':'';
  return`<div class="div-header grid-qual" style="border-radius:6px 6px 0 0;${hdrStyle}">
    <span class="col-label" style="${lblStyle}">Team</span>
    <span class="col-label" style="${lblStyle}">Line</span>
    <span class="col-label" style="${lblStyle}">Day Week</span>
    <span class="col-label" style="${lblStyle}">Site Day</span>
    <span class="col-label qual-sortable" style="${lblStyle}" onclick="toggleQualSort('${section}','${sortCol}')">${catCol}${qualSortMark(section,sortCol)}</span>
    <span class="col-label" style="${lblStyle}">Game Number</span>
    <span class="col-label" style="${lblStyle}">Series MRT</span>
    <span class="col-label" style="${lblStyle}">Series Site</span>
    <span class="col-label" style="${lblStyle}">Foe</span>
    <span class="col-label" style="${lblStyle}">Play</span>
  </div>`;
}

function renderDwbCard(entry,mode){
  const {team,ml,dayWk,siteDy,gameNum,serMRT,serSite,conv,gameDesc}=entry;
  const t=TEAMS[team];
  const pos=firstQualCategory(entry,true,mode);
  const neg=firstQualCategory(entry,false,mode);
  const ctx=rowStatCtx([dayWk,siteDy,gameNum,serMRT,serSite],mode);
  return`<div class="dwb-card">
    <div class="dwb-team">
      ${teamLogo(team)}
      <span class="dwb-name">${escapeHtml(t?.name||team)}</span>
      <span style="color:#888;font-size:11px;margin-left:auto">${formatML(ml)}</span>
    </div>
    <div class="dwb-stat"><span class="dwb-stat-label">Day Week</span><span class="dwb-stat-val">${escapeHtml(qualViewDayLabel())}</span></div>
    <div class="dwb-stat"><span class="dwb-stat-label">Site Day</span><span class="dwb-stat-val">${formatStatCell(siteDy,ctx,1)}</span></div>
    <div class="dwb-stat"><span class="dwb-stat-label">Game Number</span><span class="dwb-stat-val">${formatStatCell(gameNum,ctx,2)}</span></div>
    <div class="dwb-stat"><span class="dwb-stat-label">Good</span><span class="dwb-stat-val">${pos?formatStatCell(pos.val,ctx,QUAL_CAT_KEYS.indexOf(pos.key)):'\u2014'}</span></div>
    <div class="dwb-stat"><span class="dwb-stat-label">Bad</span><span class="dwb-stat-val">${neg?formatStatCell(neg.val,ctx,QUAL_CAT_KEYS.indexOf(neg.key)):'\u2014'}</span></div>
    <div class="dwb-stat"><span class="dwb-stat-label">Game</span><span class="dwb-stat-val" style="font-size:10px">${escapeHtml(gameDesc||'\u2014')}</span></div>
    <span class="qual-play-shrug dwb-ico" title="You decide, Mr. Viewer">\uD83E\uDD37</span>
  </div>`;
}

function buildMoneyMovesPage(mode){
  const content=document.getElementById('qualContent');
  if(!content)return;
  let html='';

  const qualDb=runtimeMlbData.qualifications||{};
  const pureTeams=sortQualTeams(qualDb.pure||[],qualPureSort);
  const goodTeams=sortQualTeams(qualDb.good||[],qualGoodSort);
  const badTeams=sortQualTeams(qualDb.bad||[],qualBadSort);
  const dwbTeams=qualDb.misc||[];

  const qualTableStart=`<div class="qual-scroll-outer" role="region" aria-label="$Money Moves table scroll">`;
  const qualTableEnd=`</div>`;

  const pureIcon='<span class="wd-dove wd-dove--pair" aria-hidden="true">\uD83D\uDD4A\uD83D\uDD4A</span>';
  const goodIcon='<span class="wd-dove" aria-hidden="true">\uD83D\uDD4A</span>';
  const badIcon='<span class="wd-dove wd-dove--white" aria-hidden="true">\uD83D\uDD4A</span>';

  html+=`<div class="qual-section">
    ${qualSectionHead('Pure Doves','wd-head--pure',pureIcon)}
    <p class="pure-dove-note">Dual qualifier: play ON the team listed. Grades as one play but counts twice on the scoreboard (double $Money / double loss).</p>
    ${qualTableStart}
    ${qualTableHeader('pure',mode)}`;
  if(!pureTeams.length){
    html+=`<div class="no-qual">${MONEY_MOVES_EMPTY.pure}</div>`;
  }else{
    pureTeams.forEach(entry=>{html+=renderMoneyMovesRow(entry,mode,'pure');});
  }
  html+=`${qualTableEnd}</div>`;

  html+=`<div class="qual-section">
    ${qualSectionHead('White Doves \u2014 The Good','wd-head--good',goodIcon)}
    ${qualTableStart}
    ${qualTableHeader('good',mode)}`;
  if(!goodTeams.length){
    html+=`<div class="no-qual">${MONEY_MOVES_EMPTY.good}</div>`;
  }else{
    goodTeams.forEach(entry=>{html+=renderMoneyMovesRow(entry,mode,'good');});
  }
  html+=`${qualTableEnd}</div>`;

  html+=`<div class="qual-section">
    ${qualSectionHead('White Doves \u2014 The Bad','wd-head--bad',badIcon)}
    ${qualTableStart}
    ${qualTableHeader('bad',mode)}`;
  if(!badTeams.length){
    html+=`<div class="no-qual">${MONEY_MOVES_EMPTY.bad}</div>`;
  }else{
    badTeams.forEach(entry=>{html+=renderMoneyMovesRow(entry,mode,'bad');});
  }
  html+=`${qualTableEnd}</div>`;

  html+=`<div class="dwb-section dwb-section--boys">
    <div class="dwb-head">\uD83E\uDD37 Dirty White Boys <span style="font-weight:400;font-size:12px;margin-left:8px">1 Good + 1 Bad \u2014 you decide</span></div>
    <div class="qual-dwb-grid">`;
  if(!dwbTeams.length){
    html+=`<div class="no-qual" style="grid-column:1/-1">${MONEY_MOVES_EMPTY.misc}</div>`;
  }else{
    dwbTeams.forEach(entry=>{html+=renderDwbCard(entry,mode);});
  }
  html+=`</div></div>`;

  content.innerHTML=html;
}

function buildQualPage(mode){
  buildMoneyMovesPage(mode);
}

// ================================================================
// STATE MANAGEMENT
// ================================================================
let currentPage='mainboard';
let currentMainView='division';
let currentMatchupMode='core';
let currentQualMode='core';
let leagueViewBuilt=false;
let matchupBuilt=false;
let qualBuilt=false;

function switchPage(page,el){
  document.querySelectorAll('.page-tab').forEach(t=>t.classList.remove('active'));
  document.querySelectorAll('.page-content').forEach(p=>{p.classList.add('hidden');p.classList.remove('active')});
  if(el)el.classList.add('active');
  document.getElementById('page-'+page).classList.remove('hidden');
  document.getElementById('page-'+page).classList.add('active');
  currentPage=page;
  updateNavForPage(page);
  if(page==='matchup'){
    buildMatchupPage();
    loadMatchupSdxperts();
    matchupBuilt=true;
  }
  if(page==='qualifications'){
    buildMoneyMovesPage(currentQualMode);
    qualBuilt=true;
  }
  requestAnimationFrame(updateStickyLayout);
}

function updateNavForPage(page){
  const toggle=document.getElementById('mainViewToggle');
  const foeToggle=document.querySelector('.foe-hover-toggle');
  const onMain=page==='mainboard';
  if(toggle)toggle.style.display=onMain?'flex':'none';
  if(foeToggle)foeToggle.style.display=onMain?'flex':'none';
}

function setMainView(view,btn){
  currentMainView=view;
  document.querySelectorAll('#mainViewToggle .view-btn').forEach(b=>b.classList.remove('active'));
  if(btn)btn.classList.add('active');
  const divView=document.getElementById('view-div-main');
  const leagueView=document.getElementById('view-col-league');
  const toolbar=document.getElementById('divisionToolbar');
  if(view==='division'){
    if(divView)divView.classList.remove('hidden');
    if(leagueView)leagueView.classList.add('hidden');
    if(toolbar)toolbar.style.display='flex';
    buildDivisionBoard();
  }else{
    if(divView)divView.classList.add('hidden');
    if(leagueView)leagueView.classList.remove('hidden');
    if(toolbar)toolbar.style.display='none';
    syncLeagueCycleNav();
    if(!leagueViewBuilt){
      buildLeagueColView();
      leagueViewBuilt=true;
    }
  }
}

function setMatchupView(mode){
  currentMatchupMode=mode;
  ['inside','singles','swing'].forEach(k=>{matchupSectionModes[k]=mode;});
  document.getElementById('matchup-core-btn')?.classList.toggle('active',mode==='core');
  document.getElementById('matchup-streaks-btn')?.classList.toggle('active',mode==='streaks');
  buildMatchupPage();
  requestAnimationFrame(updateStickyLayout);
}

function setQualView(mode){
  currentQualMode=mode;
  document.getElementById('qual-core-btn')?.classList.toggle('active',mode==='core');
  document.getElementById('qual-streaks-btn')?.classList.toggle('active',mode==='streaks');
  document.getElementById('gradingBoardCore')?.classList.toggle('hidden',mode!=='core');
  document.getElementById('gradingBoardStreaks')?.classList.toggle('hidden',mode!=='streaks');
  buildMoneyMovesPage(mode);
  requestAnimationFrame(updateStickyLayout);
}

function applyScoreboard(sb){
  const pnl=runtimeMlbData.pnl||{};
  const daily=pnl.daily||{};
  const weekly=pnl.weekly||{};
  const ratioDaily=pnl.ratioBelowDaily||{};
  const dir=pnl.directional||{};

  qualState.core.daily.w=Number(daily.w??0);
  qualState.core.daily.l=Number(daily.l??0);
  qualState.core.daily.dollars=Number(daily.dollars??0);
  qualState.core.weekly.w=Number(weekly.w??0);
  qualState.core.weekly.l=Number(weekly.l??0);
  qualState.core.weekly.dollars=Number(weekly.dollars??0);
  qualState.core.ytd.w=Number(dir.w??sb?.season_w??0);
  qualState.core.ytd.l=Number(dir.l??sb?.season_l??0);
  qualState.core.ytd.dollars=Number(dir.dollars??0);
  qualState.core.pl1.w=Number(ratioDaily.w??0);
  qualState.core.pl1.l=Number(ratioDaily.l??0);
  qualState.core.pl1.dollars=Number(ratioDaily.dollars??0);
  qualState.core.pl2.w=Number(dir.w??0);
  qualState.core.pl2.l=Number(dir.l??0);
  qualState.core.pl2.dollars=Number(dir.dollars??0);

  syncWlUi();
}

function toggleDayView(e){
  if(e)e.preventDefault();
  const url=new URL(window.location.origin+window.location.pathname);
  if(isViewingToday()){
    url.searchParams.set('date','yesterday');
  }else{
    url.searchParams.delete('date');
  }
  window.location.href=url.toString();
}

function showYesterday(e){
  toggleDayView(e);
}

// ================================================================
// INIT
// ================================================================
document.addEventListener('DOMContentLoaded',()=>{
  const cfg=runtimeMlbData||{};
  currentViewDate=cfg.viewDate||calendarToday;
  if(!cfg.viewDate||cfg.viewDate===calendarToday){
    currentViewDate=calendarToday;
  }
  initQualStateFromDom();
  applyScoreboard(cfg.scoreboard);
  updateDayChrome(cfg);
  syncLeagueCycleNav();
  buildDivisionBoard();
  if(isViewingToday())startLiveBoardSync();
  initResponsiveLayout();
  initMobileBoardTouch();
});

document.getElementById('foeHoverToggle')?.addEventListener('change',function(){
  foeHoverEnabled=!!this.checked;
  buildDivisionBoard();
  if(!document.getElementById('view-col-league')?.classList.contains('hidden')){
    buildLeagueColView();
  }
});

function updateStickyLayout(){
  const header=document.querySelector('.site-header');
  const pageNav=document.querySelector('.page-nav');
  const headerInner=document.querySelector('.header-inner');
  const headerH=header?header.getBoundingClientRect().height:108;
  const innerH=headerInner?headerInner.getBoundingClientRect().height:52;
  const navH=pageNav?pageNav.getBoundingClientRect().height:48;
  document.documentElement.style.setProperty('--site-header-inner-h',`${Math.round(innerH)}px`);
  document.documentElement.style.setProperty('--site-header-stack-h',`${Math.round(headerH)}px`);
  document.documentElement.style.setProperty('--page-nav-h',`${Math.round(navH)}px`);
  const activePage=document.querySelector('.page-content.active');
  const sub=activePage?.querySelector('.mlb2mins-sticky-sub');
  const subH=sub&&sub.offsetParent!==null?sub.getBoundingClientRect().height:0;
  document.documentElement.style.setProperty('--sticky-stack',`${Math.round(headerH+navH+subH)}px`);
}

function initMobileBoardTouch(){
  if(!window.matchMedia('(hover: none) and (pointer: coarse)').matches)return;
  document.addEventListener('click',e=>{
    if(e.target.closest('button,a,input,label,.mc-sidecar-tri,.division-toolbar,.wl-cell,.sub-pill,.page-tab'))return;
    const row=e.target.closest('.team-row');
    document.querySelectorAll('.team-row.tooltip-open').forEach(r=>{
      if(!row||r!==row)r.classList.remove('tooltip-open');
    });
    if(row&&row.querySelector('.hover-tooltip'))row.classList.toggle('tooltip-open');
  });
}

function initResponsiveLayout(){
  updateStickyLayout();
  let t;
  window.addEventListener('resize',()=>{
    clearTimeout(t);
    t=setTimeout(updateStickyLayout,100);
  });
  window.addEventListener('orientationchange',()=>setTimeout(updateStickyLayout,200));
  if(window.visualViewport){
    window.visualViewport.addEventListener('resize',()=>{
      clearTimeout(t);
      t=setTimeout(updateStickyLayout,100);
    });
  }
}
