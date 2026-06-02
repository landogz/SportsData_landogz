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

/** Color when |margin sum| beats foe by at least 2:1 and |sum| > 2 */
function convictionActiveVsFoe(mySum,foeSum){
  const a=Math.abs(mySum);
  const b=Math.abs(foeSum);
  if(a<=2)return false;
  if(b===0)return a>2;
  return a/b>=2;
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
  const ring=conv>0?'conv-ring':conv<0?'conv-ring neg':'conv-ring';
  const txt=conv>0?`+${conv}`:conv<0?`${conv}`:'0';
  return `<span class="${ring}">${txt}</span>`;
}

function metricBox(val,isPos){
  const cls=isPos?'metric-box-pos':'metric-box-neg';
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

/** League view: orange/red text only (no boxes) per spec 2c */
function formatLeagueStatText(val){
  const s=String(val??'-');
  if(s==='-'||s==='\u2014')return s;
  if(statQualPositive(s))return `<span class="lcv-pos-text">${escapeHtml(s)}</span>`;
  if(statQualNegative(s))return `<span class="lcv-neg-text">${escapeHtml(s)}</span>`;
  return escapeHtml(s);
}

let leagueSortCol='team';
let leagueSortDir=1;

function updateLeagueScopeLabels(){
  const confBtn=document.getElementById('leagueScopeConfBtn');
  if(confBtn)confBtn.textContent=leagueConf+' Only';
}

function sortDivisionNames(byDiv){
  let order=DIVISIONS_ORDER.slice();
  if(divisionConvictionSort){
    order=order.slice().sort((a,b)=>{
      const max=(div)=>{
        const list=byDiv[div]||[];
        if(!list.length)return -999;
        return Math.max(...list.map(r=>Number(r.conviction_score??0)));
      };
      return max(b)-max(a);
    });
  }
  return order;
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

let divisionExpandMode='collapse';
let divisionConvictionSort=false;
let leagueConf='AL';
let leagueScope='conf';
let foeHoverEnabled=false;

function setDivisionExpand(mode,btn){
  divisionExpandMode=mode;
  document.querySelectorAll('#divisionToolbar button').forEach(b=>{if(b.id!=='convSortBtn')b.classList.remove('active');});
  if(btn)btn.classList.add('active');
  buildDivisionBoard();
}

function toggleDivisionConvictionSort(btn){
  divisionConvictionSort=!divisionConvictionSort;
  if(btn)btn.classList.toggle('active',divisionConvictionSort);
  buildDivisionBoard();
}

function setLeagueConf(conf,btn){
  leagueConf=conf;
  document.querySelectorAll('#leagueConfTabs button').forEach(b=>b.classList.remove('active'));
  if(btn)btn.classList.add('active');
  updateLeagueScopeLabels();
  leagueViewBuilt=false;
  buildLeagueColView();
  leagueViewBuilt=true;
}

function setLeagueScope(scope,btn){
  leagueScope=scope;
  document.querySelectorAll('#leagueScopeTabs button').forEach(b=>b.classList.remove('active'));
  if(btn)btn.classList.add('active');
  leagueViewBuilt=false;
  buildLeagueColView();
  leagueViewBuilt=true;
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

function setViewDateStatus(text,isLive){
  const statusBar=document.getElementById('viewDateStatus');
  if(!statusBar)return;
  statusBar.textContent=text;
  statusBar.classList.toggle('view-date-live',!!isLive);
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
    if(viewingToday){
      dateEl.innerHTML='<span class="hero-today-badge">TODAY   LIVE</span><br>'+escapeHtml(cfg.dateLabel||todayLabel);
    }else{
      dateEl.textContent=cfg.dateLabel||ydayLabel;
    }
  }
  const ydayLabelEl=document.getElementById('heroYdayLabel');
  if(ydayLabelEl)ydayLabelEl.textContent=viewingToday?"Y'Day":'Today';
  const ydayDateEl=document.getElementById('heroYday');
  if(ydayDateEl)ydayDateEl.textContent=viewingToday?ydayLabel:(cfg.dateLabel||ydayLabel);
  const toggleLink=document.getElementById('ydayToggleLink');
  if(toggleLink)toggleLink.textContent=viewingToday?'\u2190 Y\'Day Results':'\u2190 Back to Today';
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
  if(currentPage==='matchup')buildMatchupPage(currentMatchupMode);
  if(currentPage==='qualifications')buildQualPage(currentQualMode);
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
    if(isViewingToday()){
      setViewDateStatus('Live - today\'s board   synced '+new Date().toLocaleTimeString(),true);
    }else{
      setViewDateStatus('Showing '+(data.date_label||currentViewDate)+' (snapshot)',false);
    }
  }catch(err){
    console.error('[mlb2mins-test] snapshot error:',err);
    if(isViewingToday())setViewDateStatus('Reconnecting to today\'s board...',true);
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
  sortDivisionNames(byDiv).forEach(div=>{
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
    siteSer:r.series_site_record||'-',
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
    {id:'team',label:'Team'},
    {id:'day',label:'Day Week'},
    {id:'site',label:'Site Day'},
    {id:'gameNum',label:'Game Num'},
    {id:'mrt',label:'Series MRT'},
    {id:'siteSer',label:'Series Site'},
    {id:'conv',label:'Conviction'},
  ];
  let html=`<thead><tr>
    ${headers.map(h=>`<th class="lcv-sortable" onclick="setLeagueSort('${h.id}')">${h.label}${leagueSortCol===h.id?(leagueSortDir>0?' \u25B2':' \u25BC'):''}</th>`).join('')}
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
        <td><div class="lcv-team-cell">${teamLogo(c.teamId)}<span class="team-name">${escapeHtml(c.team)}</span></div></td>
        <td class="lcv-wl">${formatLeagueStatText(c.day)}</td>
        <td class="lcv-wl">${formatLeagueStatText(c.site)}</td>
        <td class="lcv-wl">${formatLeagueStatText(c.gameNum)}</td>
        <td class="lcv-wl">${formatLeagueStatText(c.mrt)}</td>
        <td class="lcv-wl">${formatLeagueStatText(c.siteSer)}</td>
        <td class="lcv-wl">${convBadge(c.conv)}</td>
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
function buildMatchupPage(mode){
  const content=document.getElementById('matchupContent');
  let html='';

  const inside=[];
  const singles=[];
  const swing=[];
  const conflict=[];

  GAMES.forEach(g=>{
    if(matchupSideConflict(g,'away',mode)||matchupSideConflict(g,'home',mode)){
      conflict.push(g);
      return;
    }
    const ap=matchupSidePositive(g,'away',mode);
    const hp=matchupSidePositive(g,'home',mode);
    const an=matchupSideNegative(g,'away',mode);
    const hn=matchupSideNegative(g,'home',mode);
    if((ap&&hn)||(an&&hp))inside.push(g);
    else if((ap&&!hp&&!hn)||(hp&&!ap&&!an))singles.push(g);
    else if((an&&!hn&&!ap)||(hn&&!an&&!hp))swing.push(g);
  });

  [inside,singles,swing,conflict].forEach(arr=>arr.sort((a,b)=>(a.rot||0)-(b.rot||0)));

  html+=groupSection('\u26BE Inside the Park Home Run Qualifiers [ Congruence ]','qgh-brown','inside',inside,mode);
  html+=groupSection('Solid Single Team Play On Qualifiers [ Clean ]','qgh-green','singles',singles,mode);
  html+=groupSection('Swing N Miss Single Team Play Against Qualifiers [ Clean ]','qgh-red','swing',swing,mode);
  html+=groupSection('Conflict Qualifiers [ Mixed Core / MRT ]','qgh-orange','conflict',conflict,mode);

  content.innerHTML=html;
}

function groupSection(title,cls,id,games,mode){
  let html=`<div class="qual-section">
    <div class="qual-group-head ${cls}">
      <span>${title}</span>
      <div class="qgh-core-streaks">
        <button class="qs-btn ${mode==='core'?'active':''}" onclick="setMatchupView('core')">CORE</button>
        <button class="qs-btn ${mode==='streaks'?'active':''}" onclick="setMatchupView('streaks')">Streaks</button>
      </div>
    </div>`;

  if(!games.length){
    html+=`<div class="no-qual">${MATCHUP_EMPTY[id]||'No matchups qualify today'}</div>`;
  } else {
    const gridCls=games.length===1?'matchup-cards-grid matchup-cards-grid--single':'matchup-cards-grid';
    html+=`<div class="${gridCls}">`;
    games.forEach(g=>{
      html+=buildMatchupCard(g,mode,id);
    });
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

function mrtCircleHtml(label,val,sideCls){
  const token=coreToken(val);
  const{w,l}=parseWL(token);
  const cls=w>l?'mc-mrt-circle--pos':w<l?'mc-mrt-circle--neg':'';
  return`<div class="mc-mrt-circle ${sideCls} ${cls}" title="${escapeHtml(label)}"><span class="mc-mrt-circle-lbl">${escapeHtml(label)}</span><span class="mc-mrt-circle-val">${escapeHtml(token)}</span></div>`;
}

function mrtSidecarCircles(g,side){
  const mrt=side==='away'?g.awayMRTs:g.homeMRTs;
  const short=['L','R'];
  if(!mrt)return'';
  return MATCHUP_CATS.map((cat,i)=>{
    const panel=mrtPanelVal(mrt[cat],'0-0');
    return`<div class="mc-mrt-dual" title="${MATCHUP_CAT_LABELS[i]}">
      ${mrtCircleHtml(short[0]+' '+MATCHUP_CAT_LABELS[i].split('/')[0],panel.left,'mc-mrt-circle--window')}
      ${mrtCircleHtml(short[1],panel.right,'mc-mrt-circle--refined')}
    </div>`;
  }).join('');
}

function buildMatchupCard(g,mode,groupType){
  const awayTeam=TEAMS[g.away];
  const homeTeam=TEAMS[g.home];
  const borderCls=groupType==='inside'?'qc-brown':groupType==='singles'?'qc-green':groupType==='conflict'?'qc-orange':'qc-red';
  const awayVals=matchupSideValues(g,'away',mode);
  const homeVals=matchupSideValues(g,'home',mode);

  let coreRows='';
  MATCHUP_CATS.forEach((cat,i)=>{
    const aVal=awayVals[i];
    const hVal=homeVals[i];
    const aCls=matchupCellClass(aVal,mode);
    const hCls=matchupCellClass(hVal,mode);
    coreRows+=`<div class="mc-row">
      <div class="mc-val ${aCls}">${escapeHtml(aVal)}</div>
      <div class="mc-cat">${MATCHUP_CAT_LABELS[i]}</div>
      <div class="mc-val ${hCls}">${escapeHtml(hVal)}</div>
    </div>`;
  });

  const cardId=`mc-${g.rot}`;
  const convLabel=g.awayResult||g.homeResult?'Result':'Conviction';

  return`<div class="matchup-card qual-card ${borderCls}" id="${cardId}">
    <div class="mc-header-shell">
      <button type="button" class="mc-sidecar-tri mc-sidecar-tri--left" id="tri-left-${cardId}" onclick="toggleMcSidecar('${cardId}','left')" title="${escapeHtml(awayTeam?.name||g.away)} MRT" aria-label="Away MRT sidecar">\u25B6</button>
      <div class="mc-header">
        <div class="mc-header-team mc-header-away">
          ${teamLogo(g.away)}
          <span>${escapeHtml(awayTeam?.name||g.away)}</span>
        </div>
        <div class="mc-header-center">
          <span class="mc-at">@</span>
          <span class="mc-header-ml">${formatML(g.awayML)}</span>
          <span class="mc-header-ml-sep">/</span>
          <span class="mc-header-ml">${formatML(g.homeML)}</span>
        </div>
        <div class="mc-header-team mc-header-home">
          <span>${escapeHtml(homeTeam?.name||g.home)}</span>
          ${teamLogo(g.home)}
        </div>
      </div>
      <button type="button" class="mc-sidecar-tri mc-sidecar-tri--right" id="tri-right-${cardId}" onclick="toggleMcSidecar('${cardId}','right')" title="${escapeHtml(homeTeam?.name||g.home)} MRT" aria-label="Home MRT sidecar">\u25C0</button>
      <div class="mc-sidecar mc-sidecar--left" id="sc-left-${cardId}" aria-hidden="true">
        <div class="mc-sidecar-title">${escapeHtml(awayTeam?.name||g.away)} MRT</div>
        <div class="mc-sidecar-circles">${mrtSidecarCircles(g,'away')}</div>
      </div>
      <div class="mc-sidecar mc-sidecar--right" id="sc-right-${cardId}" aria-hidden="true">
        <div class="mc-sidecar-title">${escapeHtml(homeTeam?.name||g.home)} MRT</div>
        <div class="mc-sidecar-circles">${mrtSidecarCircles(g,'home')}</div>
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
  </div>`;
}

function toggleMcSidecar(cardId,side){
  const panel=document.getElementById(`sc-${side}-${cardId}`);
  const tri=document.getElementById(`tri-${side}-${cardId}`);
  if(!panel||!tri)return;
  const willOpen=!panel.classList.contains('open');
  const other=side==='left'?'right':'left';
  const otherPanel=document.getElementById(`sc-${other}-${cardId}`);
  const otherTri=document.getElementById(`tri-${other}-${cardId}`);
  if(otherPanel){otherPanel.classList.remove('open');otherPanel.setAttribute('aria-hidden','true');}
  if(otherTri){
    otherTri.classList.remove('open');
    otherTri.textContent=other==='left'?'\u25B6':'\u25C0';
  }
  panel.classList.toggle('open',willOpen);
  panel.setAttribute('aria-hidden',willOpen?'false':'true');
  tri.classList.toggle('open',willOpen);
  if(side==='left')tri.textContent=willOpen?'\u25C0':'\u25B6';
  else tri.textContent=willOpen?'\u25B6':'\u25C0';
}

// ================================================================
// QUALIFICATIONS PAGE
// ================================================================
const qualState={core:{daily:{w:0,l:0},weekly:{w:0,l:0},ytd:{w:0,l:0},pl1:{w:0,l:0}}};

function initQualStateFromDom(){
  const read=(id)=>{const el=document.getElementById(id);return el?parseInt(el.textContent,10)||0:0;};
  qualState.core.daily.w=read('dailyW');
  qualState.core.daily.l=read('dailyL');
  qualState.core.weekly.w=read('weeklyW');
  qualState.core.weekly.l=read('weeklyL');
  qualState.core.ytd.w=read('ytdW');
  qualState.core.ytd.l=read('ytdL');
  qualState.core.pl1.w=read('aq-pl1-w');
  qualState.core.pl1.l=read('aq-pl1-l');
  refreshPnlDisplays();
}

function syncWlUi(){
  const set=(id,v)=>{const el=document.getElementById(id);if(el)el.textContent=v;};
  set('dailyW',qualState.core.daily.w);
  set('dailyL',qualState.core.daily.l);
  set('weeklyW',qualState.core.weekly.w);
  set('weeklyL',qualState.core.weekly.l);
  set('ytdW',qualState.core.ytd.w);
  set('ytdL',qualState.core.ytd.l);
  set('aq-daily-w',qualState.core.daily.w);
  set('aq-daily-l',qualState.core.daily.l);
  set('aq-weekly-w',qualState.core.weekly.w);
  set('aq-weekly-l',qualState.core.weekly.l);
  set('aq-ytd-w',qualState.core.ytd.w);
  set('aq-ytd-l',qualState.core.ytd.l);
  set('aq-pl1-w',qualState.core.pl1.w);
  set('aq-pl1-l',qualState.core.pl1.l);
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

function adjustQual(period,wl){
  if(!qualState.core[period])return;
  qualState.core[period][wl]++;
  syncWlUi();
}

function renderQualRow(entry,mode,rowClass){
  const {team,ml,dayWk,siteDy,serMRT,serSite,conv}=entry;
  const vals=[dayWk,siteDy,serMRT,serSite];
  const ctx=rowStatCtx(vals,mode);
  return `<div class="team-row grid-main ${rowClass}">
    ${teamLogoCell(team,TEAMS[team]?.name)}
    <div class="team-cell">${formatML(ml)}</div>
    <div class="team-cell">${formatStatCell(dayWk,ctx,0)}</div>
    <div class="team-cell stat-val">${formatStatCell(siteDy,ctx,1)}</div>
    <div class="game-desc qual-good-col">${qualGoodColumn(entry)}</div>
    <div class="team-cell">${formatStatCell(serMRT,ctx,2)}</div>
    <div class="team-cell stat-val">${formatStatCell(serSite,ctx,3)}</div>
    <div class="team-cell">${formatML(ml)}</div>
    <div>${resultColHtml(entry.gameResult,conv)}</div>
  </div>`;
}

function buildQualPage(mode){
  const content=document.getElementById('qualContent');
  let html='';

  const qualDb=runtimeMlbData.qualifications||{};
  const goodTeams=(qualDb.good||[]).slice().sort((a,b)=>b.conv-a.conv);
  const badTeams=(qualDb.bad||[]).slice().sort((a,b)=>a.conv-b.conv);
  const dwbTeams=qualDb.misc||[];
  const uglyTeams=(qualDb.ugly||[]).slice().sort((a,b)=>Math.abs(b.conv)-Math.abs(a.conv));
  const dateLabel=runtimeMlbData.dateLabel||'this date';

  // THE GOOD
  html+=`<div class="qual-section">
    <div class="wd-head"><span class="wd-dove" aria-hidden="true">\uD83D\uDD4A</span><div class="wd-title">White Doves - The Good</div></div>
    <div style="height:10px"></div>
    <div class="div-header grid-main" style="border-radius:6px 6px 0 0">
      <span></span>
      <span class="col-label">Line</span>
      <span class="col-label">Day Week</span>
      <span class="col-label">Site Day</span>
      <span class="col-label">${mode==='streaks'?'The Good (MRT)':'The Good'}</span>
      <span class="col-label">Series MRT</span>
      <span class="col-label">Series Site</span>
      <span class="col-label">Line</span>
      <span class="col-label">+/-</span>
    </div>`;

  if(!goodTeams.length){
    html+=`<div class="no-qual">No qualifying teams in The Good for ${dateLabel}</div>`;
  } else {
    goodTeams.forEach(entry=>{html+=renderQualRow(entry,mode,'row-green');});
  }
  html+=`</div>`;

  // THE BAD
  html+=`<div class="qual-section">
    <div class="wd-head"><span class="wd-dove" aria-hidden="true">\uD83D\uDD4A</span><div class="wd-title">White Doves - The Bad</div></div>
    <div style="height:10px"></div>
    <div class="div-header grid-main" style="border-radius:6px 6px 0 0;background:var(--red)">
      <span></span>
      <span class="col-label">Line</span>
      <span class="col-label">Day Week</span>
      <span class="col-label">Site Day</span>
      <span class="col-label">${mode==='streaks'?'The Bad (MRT)':'The Bad'}</span>
      <span class="col-label">Series MRT</span>
      <span class="col-label">Series Site</span>
      <span class="col-label">Line</span>
      <span class="col-label">+/-</span>
    </div>`;

  if(!badTeams.length){
    html+=`<div class="no-qual">No qualifying teams in The Bad for ${dateLabel}</div>`;
  } else {
    badTeams.forEach(entry=>{html+=renderQualRow(entry,mode,'row-red');});
  }
  html+=`</div>`;

  // DIRTY WHITE BALLS
  html+=`<div class="dwb-section">
    <div class="dwb-head">\u26BE Dirty White Balls - Misc (1 Good + 1 Bad)</div>
    <div class="dwb-grid">`;

  if(!dwbTeams.length){
    html+=`<div style="color:#888;font-style:italic;padding:8px">No Dirty White Ball qualifiers for ${dateLabel}</div>`;
  } else {
    dwbTeams.forEach(({team,ml,dayWk,siteDy,serMRT,serSite,conv,gameResult})=>{
      const t=TEAMS[team];
      html+=`<div class="dwb-card">
        <div class="dwb-team">
          <div style="width:22px;height:22px;border-radius:50%;background:${t?.color||'#888'};display:flex;align-items:center;justify-content:center;font-size:9px;color:#fff;font-weight:700">${t?.logo||team}</div>
          <span class="dwb-name">${t?.name||team}</span>
          <span style="color:#888;font-size:11px;margin-left:auto">${ml>0?'+'+ml:ml}</span>
        </div>
        <div class="dwb-stat"><span class="dwb-stat-label">Day/Week</span><span class="dwb-stat-val ${parseWL(dayWk).w>parseWL(dayWk).l?'dwb-pos':'dwb-neg'}">${dayWk}</span></div>
        <div class="dwb-stat"><span class="dwb-stat-label">Site Day</span><span class="dwb-stat-val ${parseWL(siteDy.replace(/\s.*/,'')).w>parseWL(siteDy.replace(/\s.*/,'')).l?'dwb-pos':'dwb-neg'}">${siteDy}</span></div>
        <div class="dwb-stat"><span class="dwb-stat-label">Series MRT</span><span class="dwb-stat-val">${serMRT}</span></div>
        <div class="dwb-stat"><span class="dwb-stat-label">Conviction</span><span class="dwb-stat-val ${conv>0?'dwb-pos':'dwb-neg'}">${conv>0?'+'+conv:conv}</span></div>
        <span class="dwb-ico">${conv>0?'\uD83D\uDCB0':'\uD83D\uDDD1'}</span>
      </div>`;
    });
  }
  html+=`</div></div>`;

  html+=`<div class="qual-section">
    <div class="wd-head" style="background:var(--matrix-cherry);color:#fff"><span class="wd-dove" aria-hidden="true">\u26BE</span><div class="wd-title">The Ugly</div></div>
    <div style="height:10px"></div>`;
  if(!uglyTeams.length){
    html+=`<div class="no-qual">No Ugly qualifiers for ${dateLabel}</div>`;
  }else{
    uglyTeams.forEach(entry=>{html+=renderQualRow(entry,mode,'row-cream');});
  }
  html+=`</div>`;

  content.innerHTML=html;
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
    buildMatchupPage(currentMatchupMode);
    matchupBuilt=true;
  }
  if(page==='qualifications'){
    buildQualPage(currentQualMode);
    qualBuilt=true;
  }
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
    if(!leagueViewBuilt){
      buildLeagueColView();
      leagueViewBuilt=true;
    }
  }
}

function setMatchupView(mode){
  currentMatchupMode=mode;
  document.getElementById('matchup-core-btn').classList.toggle('active',mode==='core');
  document.getElementById('matchup-streaks-btn').classList.toggle('active',mode==='streaks');
  buildMatchupPage(mode);
}

function setQualView(mode){
  currentQualMode=mode;
  document.getElementById('qual-core-btn').classList.toggle('active',mode==='core');
  document.getElementById('qual-streaks-btn').classList.toggle('active',mode==='streaks');
  buildQualPage(mode);
}

function applyScoreboard(sb){
  const pnl=runtimeMlbData.pnl||{};
  const daily=pnl.daily||{};
  const weekly=pnl.weekly||{};
  const ratioDaily=pnl.ratioBelowDaily||{};
  const dir=pnl.directional||{};

  qualState.core.daily.w=Number(daily.w??0);
  qualState.core.daily.l=Number(daily.l??0);
  qualState.core.weekly.w=Number(weekly.w??0);
  qualState.core.weekly.l=Number(weekly.l??0);
  qualState.core.ytd.w=Number(dir.w??sb?.season_w??0);
  qualState.core.ytd.l=Number(dir.l??sb?.season_l??0);
  qualState.core.pl1.w=Number(ratioDaily.w??0);
  qualState.core.pl1.l=Number(ratioDaily.l??0);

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

  if(isViewingToday()){
    setViewDateStatus('Live - today\'s board   loading...',true);
  }else{
    setViewDateStatus(`Showing ${cfg.dateLabel||'yesterday'} results (snapshot)`,false);
  }

  updateLeagueScopeLabels();
  buildDivisionBoard();
  startLiveBoardSync();
  initMobileBoardTouch();
});

document.getElementById('foeHoverToggle')?.addEventListener('change',function(){
  foeHoverEnabled=!!this.checked;
  buildDivisionBoard();
  if(!document.getElementById('view-col-league')?.classList.contains('hidden')){
    buildLeagueColView();
  }
});

function initMobileBoardTouch(){
  if(!window.matchMedia('(hover: none) and (pointer: coarse)').matches)return;
  document.addEventListener('click',e=>{
    const row=e.target.closest('.team-row');
    document.querySelectorAll('.team-row.tooltip-open').forEach(r=>{
      if(!row||r!==row)r.classList.remove('tooltip-open');
    });
    if(row)row.classList.toggle('tooltip-open');
  });
}
