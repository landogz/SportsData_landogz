// ================================================================
// DATA (from Laravel / database via __MLB2MINS_TEST__)
// ================================================================
const runtimeMlbData = window.__MLB2MINS_TEST__ || {};
const TEAMS = runtimeMlbData.teams || {};
const DIVISIONS_ORDER = runtimeMlbData.divisionsOrder || ['AL East','AL Central','AL West','NL East','NL Central','NL West'];
let MAIN_BOARD = runtimeMlbData.mainBoard || { nl: [], al: [] };
let DIVISION_STANDINGS = runtimeMlbData.divisionStandings || {};
let GAMES = Array.isArray(runtimeMlbData.games) ? runtimeMlbData.games : [];
let currentViewDate = runtimeMlbData.viewDate || '';
const calendarToday = runtimeMlbData.calendarToday || '';
const calendarYesterday = runtimeMlbData.calendarYesterday || '';
const snapshotUrl = '/api/mlb/matrix-snapshot';
const snapshotMs = 45000;
const MATCHUP_EMPTY={
  inside:'No Inside the Park Home Run Matchups Qualify Today',
  singles:'No Solid Single Team Play Qualifiers Today',
  swing:'No Swing N Miss Clash Qualifiers Today',
  conflict:'No Swing N Miss Clash Qualifiers Today',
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

function isMlDisqualified(ml){
  if(ml===null||ml===undefined||ml==='')return false;
  const n=Number(ml);
  return!Number.isNaN(n)&&n<=-ML_DISQUALIFIER;
}

function matchupSideMl(g,side){
  return side==='away'?g.awayML:g.homeML;
}

function matchupSideMlDisqualified(g,side){
  return isMlDisqualified(matchupSideMl(g,side));
}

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
    return [g.awayDayWeek,g.awaySiteDay,g.awayGameNum||formatGameNumLabel(g),g.awaySeriesSite];
  }
  return [g.homeDayWeek,g.homeSiteDay,g.homeGameNum||formatGameNumLabel(g),g.homeSeriesSite];
}

function matchupSidePositive(g,side,mode){
  if(matchupSideMlDisqualified(g,side))return false;
  return matchupSideValues(g,side,mode).some(v=>qualPositive(v,mode));
}

function matchupSideNegative(g,side,mode){
  if(matchupSideMlDisqualified(g,side))return false;
  return matchupSideValues(g,side,mode).some(v=>qualNegative(v,mode));
}

function matchupSideConflict(g,side,mode){
  if(matchupSideMlDisqualified(g,side))return false;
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

function matchupSideCellClass(g,side,val,mode){
  if(matchupSideMlDisqualified(g,side))return'neu';
  return matchupCellClass(val,mode);
}

function matchupConvHtml(g,side,mode){
  const res=side==='away'?g.awayResult:g.homeResult;
  const opp=side==='away'?'home':'away';
  if(res)return resultColHtml(res,side==='away'?g.awayConv:g.homeConv);
  const sum=matchupConvictionSum(g,side,mode);
  const foeSum=matchupConvictionSum(g,opp,mode);
  if(matchupSideMlDisqualified(g,side)){
    const txt=sum>0?`+${sum}`:String(sum);
    return`<span class="conv-ring conv-ring--neu" title="Auto-disqualified: ML \u2264 -${ML_DISQUALIFIER}">${txt}</span>`;
  }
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

/** League view: collapse HTML/line breaks so Series Site stays on one row */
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

/** Matrix v2.0 row colors: green=congruence, orange=single, red=conflict, grey=neutral */
function mainBoardRowClassFromGame(teamId){
  const game=GAMES.find(g=>g.away===teamId||g.home===teamId);
  if(!game)return '';
  const side=game.away===teamId?'away':'home';
  const mode='core';
  if(matchupSideConflict(game,side,mode))return 'row-red';
  const ap=matchupSidePositive(game,'away',mode);
  const hp=matchupSidePositive(game,'home',mode);
  const an=matchupSideNegative(game,'away',mode);
  const hn=matchupSideNegative(game,'home',mode);
  if((ap&&hn)||(an&&hp))return 'row-green';
  const myPos=side==='away'?ap:hp;
  const myNeg=side==='away'?an:hn;
  const foePos=side==='away'?hp:ap;
  const foeNeg=side==='away'?hn:an;
  if(myPos&&!myNeg&&!foeNeg)return 'row-orange';
  if(myNeg&&!foePos)return 'row-red';
  return 'row-grey';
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

function applyMatrixHoverMode(){
  document.documentElement.classList.toggle('matrix-hover-on',foeHoverEnabled);
  document.documentElement.classList.toggle('matrix-hover-off',!foeHoverEnabled);
  const state=document.getElementById('foeHoverState');
  if(state)state.textContent=foeHoverEnabled?'ON':'OFF';
  const hoverBtn=document.getElementById('foeHoverWrap');
  if(hoverBtn){
    hoverBtn.classList.toggle('is-on',foeHoverEnabled);
    hoverBtn.setAttribute('aria-pressed',foeHoverEnabled?'true':'false');
  }
}

function setDivisionExpand(mode){
  divisionExpandMode=mode;
  if(currentMainView==='division')buildDivisionBoard();
}

/** League view filter: AL, NL, or ALL (both leagues). */
function setLeagueFilter(filter,btn){
  if(filter==='all'){
    leagueScope='all';
  }else{
    leagueConf=filter;
    leagueScope='conf';
  }
  document.querySelectorAll('#leagueFilterTabs button').forEach(b=>b.classList.remove('active'));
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
  const wls=side==='away'?[g.awayDayWeek,g.awaySiteDay,g.awayGameNum,g.awaySeriesSite]:[g.homeDayWeek,g.homeSiteDay,g.homeGameNum,g.homeSeriesSite];
  return wls.some(isQualifyingCore);
}

function sideNegative(g,side){
  const my=sideMarginConv(g,side);
  const foe=sideMarginConv(g,side==='away'?'home':'away');
  if(convictionActiveVsFoe(my,foe)&&my<0)return true;
  const wls=side==='away'?[g.awayDayWeek,g.awaySiteDay,g.awayGameNum,g.awaySeriesSite]:[g.homeDayWeek,g.homeSiteDay,g.homeGameNum,g.homeSeriesSite];
  return wls.some(wl=>{
    const{w,l}=parseWL(String(wl).split(/\s/)[0]);
    const total=w+l;
    if(total<5)return false;
    return l>0&&w/l<=(1/2.5);
  });
}

function findMainBoardRow(teamId){
  const rows=[...(MAIN_BOARD.al||[]),...(MAIN_BOARD.nl||[])];
  return rows.find(r=>r.team_id===teamId);
}

function isActiveRowClass(rc){
  const s=String(rc||'');
  return s.includes('row-green')||s.includes('row-orange')||s.includes('row-red');
}

function tooltipNavHtml(teamId){
  const tid=escapeHtml(teamId);
  return `<div class="tooltip-nav">
    <button type="button" class="tooltip-nav-btn" onclick="goTeamPage('${tid}','matchup')">Matchup</button>
    <button type="button" class="tooltip-nav-btn" onclick="goTeamPage('${tid}','qualifications')">$Moves</button>
  </div>`;
}

function teamCategoryTooltipHtml(teamId){
  const r=findMainBoardRow(teamId);
  if(!r)return '<div class="tooltip-head">No data</div>';
  const name=TEAMS[teamId]?.name||r.team_name||teamId;
  return `<div class="tooltip-head">${escapeHtml(name)} — Category W-L</div>${tooltipRowsFromBoard(r)}`;
}

function divisionPeerTeamBlock(teamId,vals,isTeam){
  const abbr=TEAMS[teamId]?.abbr||teamId;
  const labels=['Day Site','Day Week','Gm Num','Ser Site'];
  let rows='';
  labels.forEach((lbl,i)=>{
    rows+=`<div class="tooltip-row tooltip-row--peer"><span class="tooltip-cat">${lbl}</span><span>${formatLeagueStatText(vals[i])}</span></div>`;
  });
  return `<div class="tooltip-peer-block ${isTeam?'tooltip-peer-block--team':'tooltip-peer-block--foe'}">
    <div class="tooltip-peer-abbr">${escapeHtml(abbr)}</div>${rows}</div>`;
}

function divisionPeerTooltipHtml(teamId){
  const div=TEAMS[teamId]?.div||'Division';
  const r=findMainBoardRow(teamId);
  let html=`<div class="tooltip-head">${escapeHtml(div)} — Team vs Foe</div>`;
  if(r){
    const c=leagueRowCells(r);
    html+=divisionPeerTeamBlock(teamId,[c.site,c.day,c.gameNum,c.siteSer],true);
  }
  const game=GAMES.find(g=>g.away===teamId||g.home===teamId);
  if(game){
    const foe=game.away===teamId?game.home:game.away;
    const fr=findMainBoardRow(foe);
    if(fr){
      const fc=leagueRowCells(fr);
      html+=`<div class="tooltip-divider"></div>${divisionPeerTeamBlock(foe,[fc.site,fc.day,fc.gameNum,fc.siteSer],false)}`;
    }
  }
  return html;
}

function divisionMasterTooltipHtml(teamId){
  const r=findMainBoardRow(teamId);
  const name=TEAMS[teamId]?.name||r?.team_name||teamId;
  const teamBlock=r
    ?`<div class="tooltip-head">${escapeHtml(name)} — Team W-L</div>${tooltipRowsFromBoard(r)}`
    :`<div class="tooltip-head">${escapeHtml(name)}</div>`;
  const foeInner=foeTooltipHtml(teamId);
  const foeBlock=foeInner.includes('tooltip-head')
    ?foeInner.replace(/<div class="tooltip-head/,'<div class="tooltip-head tooltip-head--foe')
    :foeInner;
  return `${teamBlock}<div class="tooltip-divider"></div>${foeBlock}`;
}

function divisionStandingsTooltipHtml(divName){
  const rows=DIVISION_STANDINGS[divName]||[];
  if(!rows.length)return `<div class="tooltip-head">${escapeHtml(divName)} Standings</div><div class="standings-empty">No season data yet</div>`;
  let body='<table class="standings-tip-table"><thead><tr><th>Team</th><th>W-L</th><th>PCT</th><th>GB</th></tr></thead><tbody>';
  rows.forEach((row,i)=>{
    body+=`<tr class="${i===0?'standings-leader':''}">
      <td>${escapeHtml(row.abbr||row.team_id)}</td>
      <td>${row.w}-${row.l}</td>
      <td>${escapeHtml(String(row.pct||''))}</td>
      <td>${escapeHtml(String(row.gb||'—'))}</td>
    </tr>`;
  });
  body+='</tbody></table>';
  return `<div class="tooltip-head">${escapeHtml(divName)} Standings</div>${body}`;
}

function foeTooltipHtml(teamId){
  const game=GAMES.find(g=>g.away===teamId||g.home===teamId);
  if(!game)return '<div class="tooltip-head tooltip-head--foe">No foe matchup today</div>';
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
  return `<div class="tooltip-head tooltip-head--foe" style="display:flex;align-items:center;gap:8px;margin-bottom:8px">
    ${teamLogo(foe)}<span>${escapeHtml(TEAMS[foe]?.name||foe)} = Foe Today</span><span style="color:var(--text2);font-weight:600">(${escapeHtml(foeAbbr)})</span>
  </div>${rows}`;
}

function rowHoverTooltip(r){
  if(!foeHoverEnabled)return '';
  const rc=mainBoardRowClass(r);
  const body=divisionMasterTooltipHtml(r.team_id);
  const nav=isActiveRowClass(rc)?tooltipNavHtml(r.team_id):'';
  const navCls=nav?' hover-tooltip--nav':'';
  return `<div class="hover-tooltip${navCls}">${body}${nav}</div>`;
}

function goTeamPage(teamId,page){
  const tab=document.querySelector(`.mgh-page-tab[onclick*="'${page}'"]`);
  switchPage(page,tab);
  setTimeout(()=>focusTeamOnPage(teamId,page),140);
}
window.goTeamPage=goTeamPage;

function focusTeamOnPage(teamId,page){
  if(page==='matchup'){
    const card=document.querySelector(`.matchup-card[data-away="${teamId}"],.matchup-card[data-home="${teamId}"]`);
    if(card){
      card.classList.add('matrix-focus-pulse');
      card.scrollIntoView({behavior:'smooth',block:'center'});
      setTimeout(()=>card.classList.remove('matrix-focus-pulse'),2400);
    }
    return;
  }
  if(page==='qualifications'){
    const row=document.querySelector(`#page-qualifications .team-row[data-team-id="${teamId}"]`);
    if(row){
      row.classList.add('matrix-focus-pulse');
      row.scrollIntoView({behavior:'smooth',block:'center'});
      setTimeout(()=>row.classList.remove('matrix-focus-pulse'),2400);
    }
  }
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
    bindDivisionStandingsHover();
    bindDivisionRowNav();
    return;
  }
  if(GAMES.length){
    buildDivisionBoardFromGames(board);
    bindDivisionStandingsHover();
    return;
  }
  board.innerHTML='<div style="padding:24px;text-align:center;color:var(--text2)">No MLB data for this date</div>';
}

let standingsTipEl=null;
function bindDivisionStandingsHover(){
  document.querySelectorAll('#divisionBoard .div-header').forEach(hdr=>{
    hdr.removeEventListener('mouseenter',showDivisionStandingsTip);
    hdr.removeEventListener('mouseleave',hideDivisionStandingsTip);
    hdr.addEventListener('mouseenter',showDivisionStandingsTip);
    hdr.addEventListener('mouseleave',hideDivisionStandingsTip);
  });
}

function showDivisionStandingsTip(e){
  if(foeHoverEnabled)return;
  const block=e.currentTarget.closest('.div-block');
  const divName=block?.getAttribute('data-division');
  if(!divName)return;
  hideDivisionStandingsTip();
  standingsTipEl=document.createElement('div');
  standingsTipEl.className='hover-tooltip standings-tip-portal';
  standingsTipEl.style.cssText='display:block;position:fixed;z-index:420;pointer-events:none';
  standingsTipEl.innerHTML=divisionStandingsTooltipHtml(divName);
  document.body.appendChild(standingsTipEl);
  const rect=e.currentTarget.getBoundingClientRect();
  standingsTipEl.style.left=Math.min(rect.left,window.innerWidth-280)+'px';
  standingsTipEl.style.top=(rect.bottom+6)+'px';
}

function hideDivisionStandingsTip(){
  if(standingsTipEl){standingsTipEl.remove();standingsTipEl=null;}
}

function bindDivisionRowNav(){
  document.querySelectorAll('#divisionBoard .team-row[data-team-id]').forEach(row=>{
    row.removeEventListener('click',onDivisionRowNavClick);
    row.addEventListener('click',onDivisionRowNavClick);
  });
}

function onDivisionRowNavClick(e){
  if(e.target.closest('.tooltip-nav-btn'))return;
  const teamId=e.currentTarget.getAttribute('data-team-id');
  if(!teamId||!isActiveRowClass(e.currentTarget.className))return;
  goTeamPage(teamId,'matchup');
}

function isViewingToday(){
  return currentViewDate===calendarToday;
}

function updateDayChrome(cfg){
  cfg=cfg||runtimeMlbData||{};
  const viewingToday=isViewingToday();
  const todayLabel=cfg.todayDateLabel||cfg.dateLabel||'';
  const ydayLabel=cfg.yesterdayDateLabel||'';
  const dateEl=document.getElementById('heroDateDisplay');
  if(dateEl){
    dateEl.style.display=viewingToday?'':'none';
    if(viewingToday)dateEl.textContent='Today Live';
  }
  const ydayDateEl=document.getElementById('heroYday');
  if(ydayDateEl)ydayDateEl.textContent=cfg.dateLabel||(viewingToday?todayLabel:ydayLabel);
  const routes=cfg.routes||{};
  const toggleLink=document.getElementById('ydayToggleLink');
  if(toggleLink){
    toggleLink.href=viewingToday?(routes.yesterday||'?date=yesterday'):(routes.today||window.location.pathname);
    toggleLink.textContent=viewingToday?"Y'Day":'Back to Today';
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
  if(data.divisionStandings||data.division_standings){
    DIVISION_STANDINGS=data.divisionStandings||data.division_standings;
    runtimeMlbData.divisionStandings=DIVISION_STANDINGS;
  }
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
    syncQualGradingTabForViewDate();
  }
  if(data.pnl)runtimeMlbData.pnl=data.pnl;
  if(data.gradingMetrics){
    runtimeMlbData.gradingMetrics=data.gradingMetrics;
    applyGradingMetrics(data.gradingMetrics);
  }else if(data.pnlToday||data.pnlYesterday){
    runtimeMlbData.pnlToday=data.pnlToday;
    runtimeMlbData.pnlYesterday=data.pnlYesterday;
    applyGradingMetrics({today:data.pnlToday,yesterday:data.pnlYesterday});
  }
  if(data.scoreboard)applyScoreboard(data.scoreboard);
  if(currentPage==='matchup')buildMatchupPage();
  if(currentPage==='qualifications'){
    buildMoneyMovesPage();
    renderQualGradingBoard();
  }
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
    const collapsed=foeHoverEnabled&&divisionExpandMode==='collapse'&&divIndex>0;
    const headerClick=foeHoverEnabled?' onclick="this.parentElement.classList.toggle(\'collapsed\')"':'';
    const headerCursor=foeHoverEnabled?'cursor:pointer':'cursor:default';
    divIndex++;
    html+=`<div class="div-block${collapsed?' collapsed':''}" data-division="${escapeHtml(div)}">
    <div class="div-header grid-main" style="${headerCursor}"${headerClick}>
      <span class="div-header-lead" aria-hidden="true"><span class="div-chevron">&#9660;</span></span>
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
      const statVals=[r.day_record,r.day_site_record,r.game_number_record,r.series_site_record];
      const statCtx=rowStatCtx(statVals,'core');
      html+=`<div class="team-row grid-main ${rowClass}" data-team-id="${escapeHtml(r.team_id)}">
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
      <span class="div-header-lead" aria-hidden="true"><span class="div-chevron">&#9660;</span></span>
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
    {id:'team',label:'Team',cls:'lcv-col-team'},
    {id:'day',label:'Day Week',cls:'lcv-col-stat'},
    {id:'site',label:'Site Day',cls:'lcv-col-stat'},
    {id:'gameNum',label:'Game Num',cls:'lcv-col-gamenum'},
    {id:'mrt',label:'Series MRT',cls:'lcv-col-stat'},
    {id:'siteSer',label:'Series Site',cls:'lcv-col-series-site'},
    {id:'conv',label:'Conviction',cls:'lcv-col-conv'},
  ];
  let html=`<thead><tr>
    ${headers.map(h=>`<th class="lcv-sortable ${h.cls||''}" onclick="setLeagueSort('${h.id}')">${h.label}${leagueSortCol===h.id?(leagueSortDir>0?' \u25B2':' \u25BC'):''}</th>`).join('')}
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
        <td class="lcv-wl lcv-col-stat">${formatLeagueStatText(c.day)}</td>
        <td class="lcv-wl lcv-col-stat">${formatLeagueStatText(c.site)}</td>
        <td class="lcv-wl lcv-col-gamenum">${formatLeagueStatText(c.gameNum)}</td>
        <td class="lcv-wl lcv-col-stat">${formatLeagueStatText(c.mrt)}</td>
        <td class="lcv-wl lcv-col-series-site">${formatLeagueStatText(c.siteSer)}</td>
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
    tr.removeEventListener('mouseenter',showLeagueRowTip);
    tr.removeEventListener('mouseleave',hideLeagueRowTip);
    tr.removeEventListener('click',onLeagueRowNavClick);
    tr.addEventListener('mouseenter',showLeagueRowTip);
    tr.addEventListener('mouseleave',hideLeagueRowTip);
    tr.addEventListener('click',onLeagueRowNavClick);
  });
}

let leagueTipEl=null;
function showLeagueRowTip(e){
  if(!foeHoverEnabled)return;
  const teamId=e.currentTarget.getAttribute('data-team');
  if(!teamId)return;
  hideLeagueRowTip();
  const body=foeHoverEnabled?divisionPeerTooltipHtml(teamId):teamCategoryTooltipHtml(teamId);
  const r=findMainBoardRow(teamId);
  const rc=r?mainBoardRowClass(r):'';
  const nav=isActiveRowClass(rc)?tooltipNavHtml(teamId):'';
  leagueTipEl=document.createElement('div');
  leagueTipEl.className=`hover-tooltip${nav?' hover-tooltip--nav':''}`;
  leagueTipEl.style.cssText=`display:block;position:fixed;z-index:400;pointer-events:${nav?'auto':'none'}`;
  leagueTipEl.innerHTML=body+nav;
  document.body.appendChild(leagueTipEl);
  const rect=e.currentTarget.getBoundingClientRect();
  leagueTipEl.style.left=Math.min(rect.left,window.innerWidth-280)+'px';
  leagueTipEl.style.top=(rect.bottom+6)+'px';
}
function hideLeagueRowTip(){
  if(leagueTipEl){leagueTipEl.remove();leagueTipEl=null;}
}

function onLeagueRowNavClick(e){
  if(e.target.closest('.tooltip-nav-btn'))return;
  const teamId=e.currentTarget.getAttribute('data-team');
  const r=findMainBoardRow(teamId);
  if(!teamId||!r||!isActiveRowClass(mainBoardRowClass(r)))return;
  goTeamPage(teamId,'matchup');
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

function matchupBorderGroupType(g,mode){
  // Mirrors the existing INSIDE / SINGLES / SWING classification.
  // Returns: 'inside' | 'singles' | 'swing' | null (for "none").
  if(matchupSideConflict(g,'away',mode)||matchupSideConflict(g,'home',mode)){
    return 'swing';
  }

  const ap=matchupSidePositive(g,'away',mode);
  const hp=matchupSidePositive(g,'home',mode);
  const an=matchupSideNegative(g,'away',mode);
  const hn=matchupSideNegative(g,'home',mode);

  if((ap&&hn)||(an&&hp))return 'inside';
  if((ap&&!hp&&!hn)||(hp&&!ap&&!an))return 'singles';
  if((an&&!hn&&!ap)||(hn&&!an&&!hp))return 'swing';
  return null;
}

function borderClsFromGroupType(groupType){
  if(groupType==='inside')return 'qc-congruence'; // brown
  if(groupType==='singles')return 'qc-green'; // green
  if(groupType==='swing')return 'qc-red'; // red
  return '';
}

function buildMatchupPage(){
  const content=document.getElementById('matchupContent');
  if(!content)return;
  const mode=currentMatchupMode;

  function convictionScore(teamRow){
    const v=teamRow?.conviction_score ?? teamRow?.sort_conviction ?? 0;
    const n=Number(v);
    return Number.isFinite(n)?n:0;
  }

  function sortedTeamsForLeague(leagueKey){
    const rows=(MAIN_BOARD?.[leagueKey]||[]).slice();
    rows.sort((a,b)=>{
      const av=convictionScore(a);
      const bv=convictionScore(b);
      if(bv===av)return String(a?.team_id||'').localeCompare(String(b?.team_id||''));
      return bv-av; // desc
    });
    return rows;
  }

  function leagueBadgeHtmlForTeamAbbr(teamAbbr){
    const div=TEAMS?.[teamAbbr]?.div||'';
    const isAl=String(div).startsWith('AL');
    return `<span class="mc-league-mini ${isAl?'mc-league-mini--al':'mc-league-mini--nl'}">${isAl?'AL':'NL'}</span>`;
  }

  function leagueBlockClassForLeagueKey(leagueKey){
    return leagueKey==='al'?'mc-league-block--al':'mc-league-block--nl';
  }

  function teamCardListHtml(teamAbbr){
    const teamGames=GAMES.filter(g=>g.away===teamAbbr||g.home===teamAbbr);
    if(!teamGames.length){
      return `<div class="mc-team-empty">${MATCHUP_EMPTY?.inside||'No matchups'}</div>`;
    }

    let cardsHtml='';
    teamGames.forEach(g=>{
      const perspective=g.away===teamAbbr?'away':'home';
      const groupType=matchupBorderGroupType(g,mode);
      const borderCls=borderClsFromGroupType(groupType);
      const cardId=`mc-${g.rot}-${teamAbbr}-${perspective}`;
      cardsHtml+=buildMatchupCard(g,mode,borderCls,cardId,teamAbbr,perspective);
    });

    return `<div class="${matchupGridClass(teamGames.length)}">${cardsHtml}</div>`;
  }

  const leagues=[
    {key:'al',accent:'mc-team-details--al'},
    {key:'nl',accent:'mc-team-details--nl'},
  ];

  let html='';
  leagues.forEach((lg)=>{
    const teams=sortedTeamsForLeague(lg.key);
    html+=`<div class="mc-league-block ${leagueBlockClassForLeagueKey(lg.key)}">`;
    teams.forEach((t,i)=>{
      const tid=t?.team_id||'';
      const conv=convictionScore(t);
      const openDefault=i===0;
      const name=escapeHtml(t?.team_name||tid);
      const convHtml=convBadge(conv);
      const cardsHtml=teamCardListHtml(tid);

      html+=`
        <details class="mc-team-details ${lg.accent}" ${openDefault?'open':''} data-team="${escapeHtml(tid)}">
          <summary class="mc-team-summary">
            <span class="mc-team-summary-abbr">${escapeHtml(tid)}</span>
            <span class="mc-team-summary-conv">${convHtml}</span>
            <span class="mc-team-summary-name">${name}</span>
            <span class="mc-team-summary-spacer"></span>
            <span class="mc-team-summary-badge">${leagueBadgeHtmlForTeamAbbr(tid)}</span>
          </summary>
          <div class="mc-team-cards">${cardsHtml}</div>
        </details>
      `;
    });
    html+=`</div>`;
  });

  content.innerHTML=html;
}

function groupSection(title,cls,id,games){
  const mode=currentMatchupMode;
  let html=`<div class="qual-section matchup-section">
    <div class="qual-group-head ${cls}">
      <span>${title}</span>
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
    const lCls=leftRaw!=null&&!matchupSideMlDisqualified(g,'away')?mrtBlackTextClass(leftRaw,'streaks'):'neu';
    const rCls=rightRaw!=null&&!matchupSideMlDisqualified(g,'home')?mrtBlackTextClass(rightRaw,'streaks'):'neu';
    const bbLabel=mcBlackBoxCenterLabel(cat,i,g,'away');
    rows+=`<div class="mc-bb-row">
      <span class="mc-bb-mrt ${lCls}">${leftVal}</span>
      <span class="mc-bb-cat">${escapeHtml(bbLabel)}</span>
      <span class="mc-bb-mrt ${rCls}">${rightVal}</span>
    </div>`;
  });
  const awayLogo=TEAMS?.[g.away]?.logo||g.away||'—';
  const homeLogo=TEAMS?.[g.home]?.logo||g.home||'—';

  return`<div class="mc-black-box ${open?'open':''}" id="bb-${cardId}" aria-hidden="${open?'false':'true'}">
    <div class="mc-bb-header">
      <span class="mc-bb-header-title">MRT Streaks</span>
    </div>
    <div class="mc-bb-logo-row">
      <div class="mc-bb-logo-box">${escapeHtml(String(awayLogo))}</div>
      <div class="mc-bb-logo-mid-spacer"></div>
      <div class="mc-bb-logo-box">${escapeHtml(String(homeLogo))}</div>
    </div>
    ${rows}
  </div>`;
}

function buildMatchupCard(g,mode,borderClsOrGroupType,cardIdOverride){
  const awayTeam=TEAMS[g.away];
  const homeTeam=TEAMS[g.home];
  const isKnownGroupType=borderClsOrGroupType==='inside'||borderClsOrGroupType==='singles'||borderClsOrGroupType==='swing';
  const borderCls=isKnownGroupType?borderClsFromGroupType(borderClsOrGroupType):(borderClsOrGroupType||'');
  const awayVals=matchupSideValues(g,'away',mode);
  const homeVals=matchupSideValues(g,'home',mode);
  const cardId=cardIdOverride||`mc-${g.rot}`;
  if(!mcBlackBoxState[cardId])mcBlackBoxState[cardId]={left:false,right:false};
  const bb=mcBlackBoxState[cardId];

  let coreRows='';
  MATCHUP_CATS.forEach((cat,i)=>{
    const aVal=awayVals[i];
    const hVal=homeVals[i];
    const aCls=matchupSideCellClass(g,'away',matchupValForClass(aVal,cat),mode);
    const hCls=matchupSideCellClass(g,'home',matchupValForClass(hVal,cat),mode);
    const aWl=escapeHtml(matchupSideWl(aVal,cat));
    const hWl=escapeHtml(matchupSideWl(hVal,cat));
    const center=matchupCenterCellHtml(cat,g,mode,i,aVal,hVal);
    coreRows+=`<div class="mc-row">
      <div class="mc-val ${aCls}">${aWl}</div>
      <div class="mc-cat">${center}</div>
      <div class="mc-val ${hCls}">${hWl}</div>
    </div>`;
  });

  if(mode==='streaks'){
    const aPipe=g.awaySeriesMrtPipe||g.awaySeriesMRT||'\u2014';
    const hPipe=g.homeSeriesMrtPipe||g.homeSeriesMRT||'\u2014';
    const aCls=matchupSideCellClass(g,'away',aPipe,'streaks');
    const hCls=matchupSideCellClass(g,'home',hPipe,'streaks');
    coreRows+=`<div class="mc-row mc-row--mrt-pipe">
      <div class="mc-val ${aCls}">${escapeHtml(String(aPipe))}</div>
      <div class="mc-cat"><span class="mc-cat-main">Series MRT</span></div>
      <div class="mc-val ${hCls}">${escapeHtml(String(hPipe))}</div>
    </div>`;
  }

  const convLabel=g.awayResult||g.homeResult?'Result':'Conviction';
  const triLeft=bb.left?'\u25C0':'\u25B6';
  const triRight=bb.right?'\u25B6':'\u25C0';

  const awayLeagueLabel=(TEAMS?.[g.away]?.div||'').startsWith('AL')?'AL':'NL';
  const homeLeagueLabel=(TEAMS?.[g.home]?.div||'').startsWith('AL')?'AL':'NL';

  return`<div class="matchup-card qual-card ${borderCls}" id="${cardId}" data-mc-mode="${mode}" data-rot="${escapeHtml(String(g.rot))}" data-away="${escapeHtml(g.away)}" data-home="${escapeHtml(g.home)}">
    <div class="mc-header-shell">
      <div class="mc-header">
        <div class="mc-header-team mc-header-away">
          ${teamLogo(g.away)}
          <span>${escapeHtml(awayTeam?.name||g.away)}</span>
        </div>
        <div class="mc-header-center">
          <span class="mc-hc-ou">O/U —</span>
          <span class="mc-hc-league">
            <span class="mc-league-mini ${awayLeagueLabel==='AL'?'mc-league-mini--al':'mc-league-mini--nl'}">${awayLeagueLabel}</span>
            <span class="mc-hc-league-sep">+</span>
            <span class="mc-league-mini ${homeLeagueLabel==='AL'?'mc-league-mini--al':'mc-league-mini--nl'}">${homeLeagueLabel}</span>
          </span>
          <span class="mc-hc-abbr">${escapeHtml(g.away)}</span>
          <span class="mc-at">@</span>
          <span class="mc-hc-abbr">${escapeHtml(g.home)}</span>
          <span class="mc-hc-ml">
            <span class="mc-header-ml">${formatML(g.awayML)}</span>
            <span class="mc-hc-ml-sep">|</span>
            <span class="mc-header-ml">${formatML(g.homeML)}</span>
          </span>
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
      <div class="mc-streaks-bar-mid">
        <span>Streaks</span>
      </div>
      <div class="mc-streaks-bar-team mc-streaks-bar-team--home">
        <button type="button" class="mc-streaks-tri ${bb.right?'open':''}" id="tri-right-${cardId}" onclick="toggleMcBlackBox('${cardId}','right')" aria-label="${escapeHtml(homeTeam?.name||g.home)} MRT panel" aria-expanded="${bb.right?'true':'false'}">${triRight}</button>
        ${teamLogo(g.home)}
      </div>
    </div>
    ${buildMcBlackBoxHtml(g,mode,cardId)}
  </div>`;
}

function refreshMcBlackBoxUi(cardId,g,mode){
  const st=mcBlackBoxState[cardId]||{left:false,right:false};
  const card=document.getElementById(cardId);
  if(!g||!card)return;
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

function toggleMcBlackBox(cardId,side){
  if(!mcBlackBoxState[cardId])mcBlackBoxState[cardId]={left:false,right:false};
  mcBlackBoxState[cardId][side]=!mcBlackBoxState[cardId][side];
  const card=document.getElementById(cardId);
  const rot=card?.getAttribute('data-rot');
  const g=rot!=null ? GAMES.find(x=>String(x.rot)===String(rot)) : null;
  const mode=card?.getAttribute('data-mc-mode')||'core';
  refreshMcBlackBoxUi(cardId,g,mode);
}

function toggleMcBlackBoxBoth(cardId,open){
  if(!mcBlackBoxState[cardId])mcBlackBoxState[cardId]={left:false,right:false};
  mcBlackBoxState[cardId].left=!!open;
  mcBlackBoxState[cardId].right=!!open;
  const card=document.getElementById(cardId);
  const rot=card?.getAttribute('data-rot');
  const g=rot!=null ? GAMES.find(x=>String(x.rot)===String(rot)) : null;
  const mode=card?.getAttribute('data-mc-mode')||'core';
  refreshMcBlackBoxUi(cardId,g,mode);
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
// TAB 3 — $MONEY MOVES (classic dove tables)
// ================================================================
const MONEY_MOVES_EMPTY={
  pure:'No Pure Dove Dual Qualifiers Today',
  good:'No White Dove Qualifiers Today',
  bad:'No White Dove Qualifiers Today',
  misc:'No Dirty White Balls Today — Clean Slate ✓',
  pokiGood:'No Pokieman Good plays today (Matrix Bad is empty)',
  pokiBad:'No Pokieman Bad fades today (Matrix Good is empty)',
};
/** matrix = standard $Moves · pokieman = 2nd Half Reverse (white↔black) */
let moneyMovesMode='matrix';

function isMoneyMovesReverse(){
  return moneyMovesMode==='pokieman';
}

function syncMoneyMovesReverseButton(){
  const btn=document.getElementById('btn2ndHalfReverse');
  if(!btn)return;
  const reverse=isMoneyMovesReverse();
  btn.classList.toggle('is-active',reverse);
  btn.setAttribute('aria-pressed',reverse?'true':'false');
  btn.textContent=reverse?'Back to $Moves':'2nd Half Reverse';
}

function setMoneyMovesMode(mode){
  moneyMovesMode=(mode==='pokieman')?'pokieman':'matrix';
  syncMoneyMovesReverseButton();
  if(currentPage==='qualifications'){
    buildMoneyMovesPage();
    requestAnimationFrame(updateStickyLayout);
  }
}

function toggleMoneyMovesReverse(){
  setMoneyMovesMode(isMoneyMovesReverse()?'matrix':'pokieman');
}

window.setMoneyMovesMode=setMoneyMovesMode;
window.toggleMoneyMovesReverse=toggleMoneyMovesReverse;
const QUAL_CAT_KEYS=['dayWk','siteDy','gameNum','serMRT','serSite'];
const QUAL_CAT_LABELS=['Day/Week','Site Day','Game Number','Series MRT','Series Site'];
const QUAL_STAKE=100;

const emptyQualBucket=()=>({
  daily:{w:0,l:0,dollars:0},
  weekly:{w:0,l:0,dollars:0},
  last_week:{w:0,l:0,dollars:0},
  ytd:{w:0,l:0,dollars:0},
  pnl:{w:0,l:0,dollars:0},
});

const emptyQualGrading=()=>({today:emptyQualBucket(),yday:emptyQualBucket()});

const qualState={core:emptyQualGrading(),streaks:emptyQualGrading()};
let qualGradingTab='today';
let qualGoodSort={col:'good',dir:-1};
let qualBadSort={col:'bad',dir:1};
let qualPureSort={col:'good',dir:-1};

function qualSortKey(entry,col){
  const goodVal=entry.goodCatCore?.val||entry.goodCatMrt?.val||entry.gameNum;
  const badVal=entry.badCatCore?.val||entry.badCatMrt?.val||entry.gameNum;
  if(col==='good')return entry.sortGood!=null?Number(entry.sortGood):parseWlRatioSort(goodVal);
  if(col==='bad')return entry.sortBad!=null?Number(entry.sortBad):parseWlRatioSort(badVal);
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
  buildMoneyMovesPage();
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

function qualBucketFromSlice(slice){
  const daily=slice?.daily||{};
  const weekly=slice?.weekly||{};
  const lastWeek=slice?.last_week||{};
  const ytd=slice?.ytd||{};
  const pnl=slice?.pnl||{};
  return{
    daily:{w:Number(daily.w??0),l:Number(daily.l??0),dollars:Number(daily.dollars??0)},
    weekly:{w:Number(weekly.w??0),l:Number(weekly.l??0),dollars:Number(weekly.dollars??0)},
    last_week:{w:Number(lastWeek.w??0),l:Number(lastWeek.l??0),dollars:Number(lastWeek.dollars??0)},
    ytd:{w:Number(ytd.w??0),l:Number(ytd.l??0),dollars:Number(ytd.dollars??0)},
    pnl:{
      w:Number(pnl.w??ytd.w??0),
      l:Number(pnl.l??ytd.l??0),
      dollars:Number(pnl.dollars??ytd.dollars??0),
      display:pnl.display||'',
    },
  };
}

function applyGradingMetrics(metrics){
  if(!metrics){
    metrics={
      today:runtimeMlbData.pnlToday||{},
      yesterday:runtimeMlbData.pnlYesterday||{},
    };
  }
  runtimeMlbData.gradingMetrics=metrics;
  const todaySlice=metrics.today||{};
  const ydaySlice=metrics.yesterday||{};
  qualState.core.today=qualBucketFromSlice(todaySlice);
  qualState.core.yday=qualBucketFromSlice(ydaySlice);
  qualState.streaks.today=qualBucketFromSlice(todaySlice);
  qualState.streaks.yday=qualBucketFromSlice(ydaySlice);
  updateQualGradingTabLabels(todaySlice,ydaySlice);
  syncWlUi();
  renderQualGradingBoard();
}

function updateQualGradingTabLabels(todaySlice,ydaySlice){
  const todayBtn=document.querySelector('#qualGradingTabs [data-grading-tab="today"]');
  const ydayBtn=document.querySelector('#qualGradingTabs [data-grading-tab="yday"]');
  const todayLbl=todaySlice.label||runtimeMlbData.todayDateLabel||'Today';
  const ydayLbl=ydaySlice.label||runtimeMlbData.yesterdayDateLabel||"Y'Day";
  if(todayBtn)todayBtn.textContent=`Today ${todayLbl}`;
  if(ydayBtn)ydayBtn.textContent=`Y\u2019Day ${ydayLbl}`;
}

async function fetchGradingMetrics(){
  try{
    const params=new URLSearchParams({grading:'1'});
    if(!isViewingToday())params.set('date','yesterday');
    const res=await fetch(snapshotUrl+'?'+params.toString(),{
      headers:{'Accept':'application/json'},
      credentials:'same-origin',
    });
    if(!res.ok)return;
    const data=await res.json();
    if(data.gradingMetrics){
      applyGradingMetrics(data.gradingMetrics);
      return;
    }
    if(data.pnlToday||data.pnlYesterday){
      applyGradingMetrics({today:data.pnlToday,yesterday:data.pnlYesterday});
    }
  }catch(err){
    console.error('[mlb2mins-test] grading metrics fetch error:',err);
  }
}

function initQualStateFromDom(){
  applyGradingMetrics(runtimeMlbData.gradingMetrics);
  syncQualGradingTabForViewDate();
}

function formatQualMoney(n){
  const v=Number(n)||0;
  return(v>=0?'+':'-')+'$'+Math.abs(v).toLocaleString();
}

function syncWlUi(){
  const mode=qualGradingMode();
  const bucketKey=!isViewingToday()?'yday':'today';
  const bucket=qualState[mode][bucketKey]||qualState[mode].today;
  const set=(id,v)=>{const el=document.getElementById(id);if(el)el.textContent=v;};
  const season=bucket.pnl||bucket.ytd||{w:0,l:0,dollars:0};
  set('dailyW',bucket.daily.w);
  set('dailyL',bucket.daily.l);
  set('weeklyW',bucket.weekly.w);
  set('weeklyL',bucket.weekly.l);
  set('ytdW',season.w);
  set('ytdL',season.l);
  set('globalWin',season.w);
  set('globalLoss',season.l);
  refreshPnlDisplays();
  syncQualGradingUi();
}

function syncQualGradingTabForViewDate(){
  const wantYday=!isViewingToday();
  qualGradingTab=wantYday?'yday':'today';
  document.querySelectorAll('#qualGradingTabs button').forEach(b=>{
    b.classList.toggle('active',b.getAttribute('data-grading-tab')===qualGradingTab);
  });
  document.querySelectorAll('[data-grading-panel]').forEach(p=>{
    p.classList.toggle('hidden',p.getAttribute('data-grading-panel')!==qualGradingTab);
  });
}

function ensureQualGradingBoardForView(){
  syncQualGradingTabForViewDate();
  if(!isViewingToday()){
    const board=document.getElementById('qualGradingBoard');
    const state=document.getElementById('qualGradingAdminState');
    if(board){
      board.classList.remove('hidden');
      if(state)state.textContent='Close';
    }
  }
}

function formatPnLText(stats){
  const w=Number(stats?.w??0);
  const l=Number(stats?.l??0);
  const dollars=Number(stats?.dollars??0);
  const prefix=dollars>=0?'+':'-';
  return`${w}-${l} ${prefix}$${Math.abs(dollars).toLocaleString()}`;
}

function refreshPnlDisplays(){
  const mode=qualGradingMode();
  const bucketKey=!isViewingToday()?'yday':'today';
  const bucket=qualState[mode]?.[bucketKey];
  const manualPnl=bucket?.pnl;
  const pnlEl=document.getElementById('pnlDisplay');
  if(pnlEl&&manualPnl){
    pnlEl.textContent=manualPnl.display||formatQualPnLLine(manualPnl);
  }else{
    const pnl=runtimeMlbData.pnl||{};
    const dir=pnl.directional||{};
    if(pnlEl)pnlEl.textContent=formatPnLText(dir);
  }
  const pnl=runtimeMlbData.pnl||{};
  const ratio=pnl.ratioBelow||{};
  const pnl2=document.getElementById('pnlDisplayLt21');
  if(pnl2)pnl2.textContent=formatPnLText(ratio);
  const aqAll=document.getElementById('aq-pnl-all');
  if(aqAll)aqAll.textContent=formatPnLText(pnl.directional||{});
}

function qualGradingMode(){
  return 'core';
}

function setQualGradingTab(tab,btn){
  qualGradingTab=tab==='yday'?'yday':'today';
  document.querySelectorAll('#qualGradingTabs button').forEach(b=>b.classList.remove('active'));
  if(btn)btn.classList.add('active');
  document.querySelectorAll('[data-grading-panel]').forEach(p=>{
    p.classList.toggle('hidden',p.getAttribute('data-grading-panel')!==qualGradingTab);
  });
  syncQualGradingUi();
}
window.setQualGradingTab=setQualGradingTab;

function formatQualPnLLine(stat){
  const w=Number(stat?.w??0);
  const l=Number(stat?.l??0);
  const dollars=Number(stat?.dollars??0);
  const prefix=dollars>=0?'+':'-';
  return`${w}-${l} ${prefix}$${Math.abs(dollars).toLocaleString()}`;
}

function gradingMetricCells(tabKey,bucket){
  const tab=tabKey==='yday'?'yday':'today';
  const dove='<span class="grading-metric-dove grading-metric-dove--white" aria-hidden="true">\uD83D\uDD4A</span>';
  const periods=[
    {key:'daily',label:'Daily'},
    {key:'weekly',label:'Weekly'},
    {key:'last_week',label:'Last Week',static:true},
    {key:'pnl',label:'P&amp;L',gold:true},
  ];
  return periods.map(p=>{
    const stat=bucket[p.key]||{w:0,l:0,dollars:0};
    const money=formatQualMoney(stat.dollars);
    const lblClass=['ac-label',p.gold?'ac-label--gold':'',p.static?'ac-label--static':''].filter(Boolean).join(' ');
    const innerClass=['grading-metric-inner',p.static?'grading-metric-inner--static':''].filter(Boolean).join(' ');
    const pnlLine=p.key==='pnl'?`<div class="ac-pnl-line" id="qg-${tab}-pnl-line">${escapeHtml(stat.display||formatQualPnLLine(stat))}</div>`:'';
    const rightDove=p.static?dove:'';
    return`<div class="admin-cell grading-metric-cell">
      <div class="${innerClass}">
        <div class="${lblClass}">${p.label}</div>
        <div class="ac-vals">
          <span class="ac-w ac-w--ro" id="qg-${tab}-${p.key}-w">${stat.w}</span>
          <span class="ac-l ac-l--ro" id="qg-${tab}-${p.key}-l">${stat.l}</span>
        </div>
        <div class="ac-money" id="qg-${tab}-${p.key}-$">${money}</div>
        ${pnlLine}
        ${rightDove}
      </div>
    </div>`;
  }).join('');
}

function renderQualGradingBoard(){
  const todayPanel=document.querySelector('#qualGradingPanelToday .grading-panel-grid');
  const ydayPanel=document.querySelector('#qualGradingPanelYday .grading-panel-grid');
  if(!todayPanel||!ydayPanel)return;
  const mode=qualGradingMode();
  todayPanel.innerHTML=gradingMetricCells('today',qualState[mode].today);
  ydayPanel.innerHTML=gradingMetricCells('yday',qualState[mode].yday);
  syncQualGradingUi();
}

function syncQualGradingUi(){
  const mode=qualGradingMode();
  ['today','yday'].forEach(tab=>{
    const bucket=qualState[mode][tab];
    ['daily','weekly','last_week','pnl'].forEach(period=>{
      const stat=bucket[period]||{w:0,l:0,dollars:0};
      const set=(id,v)=>{const el=document.getElementById(id);if(el)el.textContent=v;};
      set(`qg-${tab}-${period}-w`,stat.w);
      set(`qg-${tab}-${period}-l`,stat.l);
      set(`qg-${tab}-${period}-$`,formatQualMoney(stat.dollars));
      if(period==='pnl'){
        const line=document.getElementById(`qg-${tab}-pnl-line`);
        if(line)line.textContent=stat.display||formatQualPnLLine(stat);
      }
    });
  });
}

function qualPlateauBadge(entry){
  if(!entry?.recertify)return '';
  return '<span class="qual-plateau-badge" title="Plateau: ratio under 2.5:1">!</span>';
}

function qualFoeTooltipHtml(entry,mode){
  const team=entry.team;
  const foe=entry.foe;
  const foeName=escapeHtml(TEAMS[foe]?.name||foe||'Foe');
  if(!foe||foe==='\u2014'||foe==='—'){
    return '<div class="tooltip-head">No foe scheduled</div>';
  }
  const game=GAMES.find(g=>g.away===team||g.home===team);
  if(!game){
    return `<div class="tooltip-head">${foeName} - Category W-L</div>`;
  }
  const isAway=game.away===team;
  let statVals;
  if(mode==='streaks'){
    const m=isAway?game.homeMRTs:game.awayMRTs;
    statVals=MATCHUP_CATS.map(c=>mrtPanelVal(m?.[c],'0-0').display);
  }else{
    statVals=isAway
      ?[game.homeDayWeek,game.homeSiteDay,game.homeGameNum||formatGameNumLabel(game),game.homeSeriesMRT,game.homeSeriesSite]
      :[game.awayDayWeek,game.awaySiteDay,game.awayGameNum||formatGameNumLabel(game),game.awaySeriesMRT,game.awaySeriesSite];
  }
  const labels=['Day/Week','Site Day','Game Number','Series MRT','Series Site'];
  let rows='';
  labels.forEach((label,i)=>{
    rows+=`<div class="tooltip-row"><span class="tooltip-cat">${label}</span><span>${formatLeagueStatText(statVals[i])}</span></div>`;
  });
  return `<div class="tooltip-head">${foeName} - Category W-L</div>${rows}`;
}

function formatQualFoeCell(entry,mode){
  const foe=entry.foe||'';
  if(!foe||foe==='\u2014'||foe==='—'){
    return'<div class="team-cell qual-foe-cell">\u2014</div>';
  }
  const mlTxt=entry.foeMl!=null&&entry.foeMl!==''?formatML(entry.foeMl):'';
  const mlLine=mlTxt?`<span class="qual-foe-ml">${mlTxt}</span>`:'';
  return`<div class="team-cell qual-foe-cell qual-foe-hover" tabindex="0" aria-label="Foe category W-L">
    <div class="team-logo-cell qual-foe-logo-cell">${teamLogo(foe)}${teamNameLabel(foe,TEAMS[foe]?.name)}${mlLine}</div>
    <div class="hover-tooltip qual-foe-tip" aria-hidden="true">${qualFoeTooltipHtml(entry,mode)}</div>
  </div>`;
}

let qualFoeTipPortal=null;
let qualFoeTipActiveCell=null;

function getQualFoeTipPortal(){
  if(!qualFoeTipPortal){
    qualFoeTipPortal=document.createElement('div');
    qualFoeTipPortal.id='qual-foe-tip-portal';
    qualFoeTipPortal.className='hover-tooltip qual-foe-tip qual-foe-tip-portal';
    qualFoeTipPortal.setAttribute('role','tooltip');
    document.body.appendChild(qualFoeTipPortal);
  }
  return qualFoeTipPortal;
}

function hideQualFoeTip(cell){
  if(cell&&qualFoeTipActiveCell===cell)qualFoeTipActiveCell=null;
  const portal=document.getElementById('qual-foe-tip-portal');
  if(!portal)return;
  if(cell&&cell.classList.contains('tooltip-open'))return;
  portal.style.display='none';
  portal.innerHTML='';
}

function hideAllQualFoeTips(except){
  document.querySelectorAll('#qualContent .qual-foe-hover').forEach(c=>{
    if(except&&c===except)return;
    if(c.classList.contains('tooltip-open'))return;
  });
  if(!except||!except.classList.contains('tooltip-open')){
    qualFoeTipActiveCell=null;
    const portal=document.getElementById('qual-foe-tip-portal');
    if(portal){
      portal.style.display='none';
      portal.innerHTML='';
    }
  }
}

function showQualFoeTip(cell){
  const source=cell?.querySelector('.hover-tooltip');
  if(!source)return;
  hideAllQualFoeTips(cell);
  qualFoeTipActiveCell=cell;
  const portal=getQualFoeTipPortal();
  portal.innerHTML=source.innerHTML;
  portal.style.display='block';
  portal.style.visibility='hidden';
  const cellRect=cell.getBoundingClientRect();
  const tipW=portal.offsetWidth||240;
  const tipH=portal.offsetHeight||160;
  const gap=8;
  const vw=window.innerWidth;
  const vh=window.innerHeight;
  let left=cellRect.right-tipW;
  if(left<8)left=Math.max(8,cellRect.left);
  if(left+tipW>vw-8)left=Math.max(8,vw-tipW-8);
  let top=cellRect.bottom+gap;
  if(top+tipH>vh-8)top=Math.max(8,cellRect.top-tipH-gap);
  portal.style.left=`${Math.round(left)}px`;
  portal.style.top=`${Math.round(top)}px`;
  portal.style.visibility='visible';
}

function bindQualFoeHoverCells(){
  const root=document.getElementById('qualContent');
  if(!root)return;
  root.querySelectorAll('.qual-foe-hover').forEach(cell=>{
    if(cell.dataset.foeHoverBound)return;
    cell.dataset.foeHoverBound='1';
    cell.addEventListener('mouseenter',()=>{
      if(currentPage!=='qualifications')return;
      showQualFoeTip(cell);
    });
    cell.addEventListener('mouseleave',()=>{
      if(!cell.classList.contains('tooltip-open'))hideQualFoeTip(cell);
    });
    cell.addEventListener('focusin',()=>{
      if(currentPage!=='qualifications')return;
      showQualFoeTip(cell);
    });
    cell.addEventListener('focusout',()=>{
      if(!cell.classList.contains('tooltip-open'))hideQualFoeTip(cell);
    });
  });
}

function bindQualFoeScrollHide(){
  document.querySelectorAll('#qualContent .qual-scroll-outer').forEach(el=>{
    if(el.dataset.foeScrollBound)return;
    el.dataset.foeScrollBound='1';
    el.addEventListener('scroll',()=>hideAllQualFoeTips(),{passive:true});
  });
}

function initQualFoeTooltips(){
  if(document.body.dataset.qualFoeGlobalInit)return;
  document.body.dataset.qualFoeGlobalInit='1';
  window.addEventListener('scroll',()=>{
    if(currentPage!=='qualifications')return;
    if(qualFoeTipActiveCell&&!qualFoeTipActiveCell.classList.contains('tooltip-open')){
      hideAllQualFoeTips();
    }
  },{passive:true});
  let rt;
  window.addEventListener('resize',()=>{
    clearTimeout(rt);
    rt=setTimeout(()=>{
      if(currentPage!=='qualifications')return;
      const root=document.getElementById('qualContent');
      const tapped=root?.querySelector('.qual-foe-hover.tooltip-open');
      const hovered=qualFoeTipActiveCell&&root?.contains(qualFoeTipActiveCell)?qualFoeTipActiveCell:null;
      const active=tapped||hovered;
      if(active)showQualFoeTip(active);
      else hideAllQualFoeTips();
    },80);
  });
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
  if(entry.goodOverride&&entry.goodLabel&&entry.goodVal!=null&&entry.goodVal!==''){
    const norm=s=>String(s).toUpperCase().replace(/[^A-Z0-9]/g,'');
    const want=norm(entry.goodLabel);
    const keyIdx=QUAL_CAT_LABELS.findIndex(l=>norm(l)===want);
    const idx=keyIdx>=0?keyIdx:1;
    return`<div class="qual-metric-lbl">${escapeHtml(entry.goodLabel)}</div>${formatStatCell(entry.goodVal,ctx,idx)}${qualPlateauBadge(entry)}`;
  }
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
  return`<div class="qual-metric-lbl">${escapeHtml(hit.label)}</div>${formatStatCell(hit.val,ctx,QUAL_CAT_KEYS.indexOf(hit.key))}${qualPlateauBadge(entry)}`;
}

function qualEntryPlayResult(entry,playKind){
  if(playKind==='foe'){
    if(entry.foeGameResult)return entry.foeGameResult;
    const foe=entry.foe;
    if(!foe||foe==='\u2014'||foe==='—')return null;
    const game=GAMES.find(g=>g.away===entry.team||g.home===entry.team);
    if(!game)return null;
    if(game.away===foe)return game.awayResult||null;
    if(game.home===foe)return game.homeResult||null;
    return null;
  }
  if(entry.gameResult)return entry.gameResult;
  const game=GAMES.find(g=>g.away===entry.team||g.home===entry.team);
  if(!game)return null;
  if(game.away===entry.team)return game.awayResult||null;
  if(game.home===entry.team)return game.homeResult||null;
  return null;
}

function qualPlayTeamCell(entry,playKind){
  if(playKind==='shrug'){
    return'<div class="team-cell qual-play-line-cell"><span class="qual-play-shrug" title="You decide, Mr. Viewer">\uD83E\uDD37</span></div>';
  }
  const playTeam=playKind==='foe'?entry.foe:entry.team;
  if(!playTeam||playTeam==='\u2014'||playTeam==='—'){
    return'<div class="team-cell qual-play-line-cell">\u2014</div>';
  }
  return`<div class="team-cell qual-play-line-cell">${teamLogoCell(playTeam,TEAMS[playTeam]?.name)}</div>`;
}

function qualPlayStatusCell(entry,playKind){
  if(playKind==='shrug'){
    return'<div class="team-cell qual-play-status-cell">\u2014</div>';
  }
  const playTeam=playKind==='foe'?entry.foe:entry.team;
  if(!playTeam||playTeam==='\u2014'||playTeam==='—'){
    return'<div class="team-cell qual-play-status-cell">\u2014</div>';
  }
  const result=qualEntryPlayResult(entry,playKind);
  return`<div class="team-cell qual-play-status-cell"><div class="qual-play-result">${resultColHtml(result,entry.conv)}</div></div>`;
}

function qualPlayTailLabel(){
  return isViewingToday()?'Line':'Grade';
}

function qualPlayTailCell(entry,playKind){
  return isViewingToday()
    ?qualPlayLineCell(entry,playKind)
    :qualPlayStatusCell(entry,playKind);
}

function qualPlayLineCell(entry,playKind){
  if(playKind==='shrug'){
    return'<div class="team-cell qual-play-ml-cell">\u2014</div>';
  }
  return`<div class="team-cell qual-play-ml-cell line-val">${formatML(entry.ml)}</div>`;
}

function qualViewDayLabel(){
  const fromPayload=runtimeMlbData.viewDayName;
  if(fromPayload)return abbreviateDayName(fromPayload)||fromPayload;
  return '\u2014';
}

function qualRowDayWeekLabel(entry){
  if(entry.dayWeek)return String(entry.dayWeek);
  return qualViewDayLabel();
}

function renderMoneyMovesRow(entry,mode,section,opts){
  opts=opts||{};
  const {team,ml,dayWk,siteDy,serMRT,serSite}=entry;
  const vals=[dayWk,siteDy,entry.gameNum,serMRT,serSite];
  const ctx=rowStatCtx(vals,mode);
  const metricSection=opts.metricSection||section;
  const playKind=opts.playKind!=null?opts.playKind:(section==='bad'?'foe':'team');
  const rowClass=opts.rowClass||(section==='pure'?'row-pure':section==='good'?'row-orange':section==='bad'?'row-pink':'');
  const adminMark=entry.adminOverride?' data-admin-override="1"':'';
  return `<div class="team-row grid-qual ${rowClass}" data-team-id="${escapeHtml(team)}"${adminMark}>
    ${teamLogoCell(team,TEAMS[team]?.name)}
    <div class="team-cell">${formatML(ml)}</div>
    <div class="team-cell">${escapeHtml(qualRowDayWeekLabel(entry))}</div>
    <div class="team-cell stat-val">${formatStatCell(siteDy,ctx,1)}</div>
    ${formatQualFoeCell(entry,mode)}
    <div class="game-desc qual-good-col">${formatQualMetricCell(entry,metricSection,mode)}</div>
    <div class="team-cell">${formatStatCell(serMRT,ctx,3)}</div>
    <div class="team-cell stat-val">${formatStatCell(serSite,ctx,4)}</div>
    ${qualPlayTeamCell(entry,playKind)}
    ${qualPlayTailCell(entry,playKind)}
  </div>`;
}

const QUAL_MRT_STREAKS_ENABLED=false;

function qualSectionHead(title,sectionClass,iconLeftHtml,iconRightHtml,sectionKey,hasTeams){
  const mode=qualSectionModes[sectionKey]||'core';
  const coreActive=mode==='core';
  const streaksActive=mode==='streaks';
  const sectionDisabled=!hasTeams;
  const streaksDisabled=sectionDisabled||!QUAL_MRT_STREAKS_ENABLED;
  const coreDisabled=sectionDisabled;
  const leftIcon=iconLeftHtml||'';
  const rightIcon=iconRightHtml||'';
  return`<div class="wd-head wd-head--qual ${sectionClass}">
    <button type="button" class="qs-btn ${coreActive?'active':''}" ${coreDisabled?'disabled':''} onclick="setQualSectionView('${sectionKey}','core')">Core</button>
    <div class="wd-head-center">
      ${leftIcon}
      <div class="wd-title">${title}</div>
      ${rightIcon}
    </div>
    <button type="button" class="qs-btn ${streaksActive?'active':''}" ${streaksDisabled?'disabled':''} ${streaksDisabled&&!QUAL_MRT_STREAKS_ENABLED?'title="MRT Streaks — coming soon"':''} onclick="setQualSectionView('${sectionKey}','streaks')">MRT Streaks</button>
  </div>`;
}

function qualTableHeader(section,mode){
  const catCol=section==='bad'
    ?(mode==='streaks'?'The Bad (MRT)':'The Bad')
    :section==='pure'
      ?(mode==='streaks'?'Dual Qualifiers (MRT)':'The Good / The Bad')
      :(mode==='streaks'?'The Good (MRT)':'The Good');
  const sortCol=section==='bad'?'bad':section==='pure'?'good':'good';
  const hdrStyle=section==='bad'
    ?'background:#1a1a1a;color:#fff'
    :section==='pure'
      ?'background:var(--brown);color:#fff'
      :'background:var(--green);color:#fff';
  const lblStyle='color:#fff';
  return`<div class="div-header grid-qual" style="border-radius:6px 6px 0 0;${hdrStyle}">
    <span class="col-label" style="${lblStyle}">Team</span>
    <span class="col-label" style="${lblStyle}">Line</span>
    <span class="col-label" style="${lblStyle}">Day Week</span>
    <span class="col-label" style="${lblStyle}">Site Day</span>
    <span class="col-label" style="${lblStyle}">Foe</span>
    <span class="col-label qual-sortable" style="${lblStyle}" onclick="toggleQualSort('${section}','${sortCol}')">${catCol}${qualSortMark(section,sortCol)}</span>
    <span class="col-label" style="${lblStyle}">Series MRT</span>
    <span class="col-label" style="${lblStyle}">Series Site</span>
    <span class="col-label" style="${lblStyle}">Play</span>
    <span class="col-label" style="${lblStyle}">${qualPlayTailLabel()}</span>
  </div>`;
}

function dwbResolvedCat(entry,wantPos,mode){
  const primary=mode==='streaks'
    ?(wantPos?entry.goodCatMrt:entry.badCatMrt)
    :(wantPos?entry.goodCatCore:entry.badCatCore);
  if(primary&&primary.val)return primary;
  const alt=mode==='streaks'
    ?(wantPos?entry.goodCatCore:entry.badCatCore)
    :(wantPos?entry.goodCatMrt:entry.badCatMrt);
  if(alt&&alt.val)return alt;
  return firstQualCategory(entry,wantPos,mode);
}

function formatDwbStatLine(cat,isGood,ctx){
  if(!cat||!cat.val)return '<span class="dwb-stat-empty">\u2014</span>';
  const idx=QUAL_CAT_KEYS.indexOf(cat.key);
  const cell=formatStatCell(cat.val,ctx,idx>=0?idx:2);
  if(String(cell).includes('metric-box')){
    return cell;
  }
  return metricBox(coreToken(cat.val),isGood);
}

function renderDwbCard(entry,mode){
  const {team,ml,dayWk,siteDy,gameNum,serMRT,serSite,gameDesc}=entry;
  const t=TEAMS[team];
  const pos=dwbResolvedCat(entry,true,mode);
  const neg=dwbResolvedCat(entry,false,mode);
  const ctx=rowStatCtx([dayWk,siteDy,gameNum,serMRT,serSite],mode);
  return`<div class="dwb-card">
    <div class="dwb-team">
      ${teamLogo(team)}
      <span class="dwb-name">${escapeHtml(t?.name||team)}</span>
      <span class="dwb-ml">${formatML(ml)}</span>
    </div>
    <div class="dwb-stat"><span class="dwb-stat-label">Day Week</span><span class="dwb-stat-val dwb-stat-val--plain">${escapeHtml(qualViewDayLabel())}</span></div>
    <div class="dwb-stat"><span class="dwb-stat-label">Site Day</span><span class="dwb-stat-val dwb-stat-val--plain">${formatStatCell(siteDy,ctx,1)||escapeHtml(siteDy||'\u2014')}</span></div>
    <div class="dwb-stat dwb-stat--good">
      <span class="dwb-stat-label">Good${pos?.label?` <span class="dwb-stat-cat">(${escapeHtml(pos.label)})</span>`:''}</span>
      <span class="dwb-stat-val dwb-stat-val--good">${formatDwbStatLine(pos,true,ctx)}</span>
    </div>
    <div class="dwb-stat dwb-stat--bad">
      <span class="dwb-stat-label">Bad${neg?.label?` <span class="dwb-stat-cat">(${escapeHtml(neg.label)})</span>`:''}</span>
      <span class="dwb-stat-val dwb-stat-val--bad">${formatDwbStatLine(neg,false,ctx)}</span>
    </div>
    <div class="dwb-stat"><span class="dwb-stat-label">Game</span><span class="dwb-stat-val dwb-stat-val--plain dwb-stat-val--sm">${escapeHtml(gameDesc||'\u2014')}</span></div>
    <span class="qual-play-shrug dwb-ico" title="You decide, Mr. Viewer">\uD83E\uDD37</span>
  </div>`;
}

function buildMoneyMovesPage(){
  const content=document.getElementById('qualContent');
  if(!content)return;
  const reverse=isMoneyMovesReverse();
  let html='';

  const qualDb=runtimeMlbData.qualifications||{};
  const pureTeams=sortQualTeams(qualDb.pure||[],qualPureSort);
  const goodTeams=sortQualTeams(qualDb.good||[],qualGoodSort);
  const badTeams=sortQualTeams(qualDb.bad||[],qualBadSort);
  const dwbTeams=qualDb.misc||[];
  const pureMode=qualSectionModes.pure||'core';
  const goodMode=qualSectionModes.good||'core';
  const badMode=qualSectionModes.bad||'core';
  const miscMode=qualSectionModes.misc||'core';

  const qualTableStart=`<div class="qual-scroll-outer" role="region" aria-label="Qualifications table scroll">`;
  const qualTableEnd=`</div>`;

  const pureIconL='<span class="wd-dove" aria-hidden="true">\uD83D\uDD4A</span>';
  const pureIconR='<span class="wd-dove" aria-hidden="true">\uD83D\uDD4A</span>';
  const goodIcon='<span class="wd-dove" aria-hidden="true">\uD83D\uDD4A</span>';
  const badIcon='<span class="wd-dove wd-dove--white" aria-hidden="true">\uD83D\uDD4A</span>';

  if(reverse){
    html+=`<div class="poki-banner">
      <div>
        <h2>\uD83C\uDFAE Pokieman</h2>
        <p>2nd Half Reverse — inverse of Matrix $Moves</p>
      </div>
      <span class="poki-banner-badge">100% Inverse</span>
    </div>
    <div class="poki-alert">Matrix Bad \u2192 Pokieman Good (play them). Matrix Good \u2192 Pokieman Bad (fade them). Same board, opposite actions.</div>`;

    // Pokieman Good = Matrix Bad teams, but play ON the team (opposite action)
    html+=`<div class="qual-section qual-section--poki-good">
      ${qualSectionHead('Pokieman Good \u2014 Inverse of Black Doves','wd-head--bad',badIcon,'','bad',badTeams.length>0)}
      <p class="pure-dove-note">Was Black / Bad on Matrix \u2192 now the play. Opposite action.</p>
      ${qualTableStart}
      ${qualTableHeader('bad',badMode)}`;
    if(!badTeams.length){
      html+=`<div class="no-qual">${MONEY_MOVES_EMPTY.pokiGood}</div>`;
    }else{
      badTeams.forEach(entry=>{
        html+=renderMoneyMovesRow(entry,badMode,'bad',{
          metricSection:'bad',
          playKind:'team',
          rowClass:'row-poki-good',
        });
      });
    }
    html+=`${qualTableEnd}</div>`;

    // Pokieman Bad = Matrix Good teams, fade them (play foe)
    html+=`<div class="qual-section qual-section--poki-bad">
      ${qualSectionHead('Pokieman Bad \u2014 Inverse of White Doves','wd-head--good',goodIcon,'','good',goodTeams.length>0)}
      <p class="pure-dove-note">Was White / Good on Matrix \u2192 Pokieman fades them. Opposite action.</p>
      ${qualTableStart}
      ${qualTableHeader('good',goodMode)}`;
    if(!goodTeams.length){
      html+=`<div class="no-qual">${MONEY_MOVES_EMPTY.pokiBad}</div>`;
    }else{
      goodTeams.forEach(entry=>{
        html+=renderMoneyMovesRow(entry,goodMode,'good',{
          metricSection:'good',
          playKind:'foe',
          rowClass:'row-poki-bad',
        });
      });
    }
    html+=`${qualTableEnd}</div>`;

    html+=`<div class="qual-section qual-section--pure">
      ${qualSectionHead('Pure Doves (unchanged duals)','wd-head--pure',pureIconL,pureIconR,'pure',pureTeams.length>0)}
      <p class="pure-dove-note">Duals stay duals on reverse — still grade both sides.</p>
      ${qualTableStart}
      ${qualTableHeader('pure',pureMode)}`;
    if(!pureTeams.length){
      html+=`<div class="no-qual">${MONEY_MOVES_EMPTY.pure}</div>`;
    }else{
      pureTeams.forEach(entry=>{html+=renderMoneyMovesRow(entry,pureMode,'pure');});
    }
    html+=`${qualTableEnd}</div>`;

    html+=`<div class="dwb-section dwb-section--boys">
      <div class="dwb-head">\uD83E\uDD37 Dirty White Balls <span style="font-weight:400;font-size:12px;margin-left:8px">Still 1 Good + 1 Bad \u2014 you decide</span></div>
      <div class="qual-dwb-grid">`;
    if(!dwbTeams.length){
      html+=`<div class="no-qual" style="grid-column:1/-1">${MONEY_MOVES_EMPTY.misc}</div>`;
    }else{
      dwbTeams.forEach(entry=>{html+=renderDwbCard(entry,miscMode);});
    }
    html+=`</div></div>`;
  }else{
    html+=`<div class="qual-section qual-section--pure">
      ${qualSectionHead('Pure Doves','wd-head--pure',pureIconL,pureIconR,'pure',pureTeams.length>0)}
      <p class="pure-dove-note">Dual qualifier: play ON the team listed. Grades as one play but counts twice on the scoreboard (double $Money / double loss).</p>
      ${qualTableStart}
      ${qualTableHeader('pure',pureMode)}`;
    if(!pureTeams.length){
      html+=`<div class="no-qual">${MONEY_MOVES_EMPTY.pure}</div>`;
    }else{
      pureTeams.forEach(entry=>{html+=renderMoneyMovesRow(entry,pureMode,'pure');});
    }
    html+=`${qualTableEnd}</div>`;

    html+=`<div class="qual-section qual-section--good">
      ${qualSectionHead('White Doves \u2014 The Good','wd-head--good',goodIcon,'','good',goodTeams.length>0)}
      ${qualTableStart}
      ${qualTableHeader('good',goodMode)}`;
    if(!goodTeams.length){
      html+=`<div class="no-qual">${MONEY_MOVES_EMPTY.good}</div>`;
    }else{
      goodTeams.forEach(entry=>{html+=renderMoneyMovesRow(entry,goodMode,'good');});
    }
    html+=`${qualTableEnd}</div>`;

    html+=`<div class="qual-section qual-section--bad">
      ${qualSectionHead('Black Doves \u2014 The Bad','wd-head--bad','',badIcon,'bad',badTeams.length>0)}
      ${qualTableStart}
      ${qualTableHeader('bad',badMode)}`;
    if(!badTeams.length){
      html+=`<div class="no-qual">${MONEY_MOVES_EMPTY.bad}</div>`;
    }else{
      badTeams.forEach(entry=>{html+=renderMoneyMovesRow(entry,badMode,'bad');});
    }
    html+=`${qualTableEnd}</div>`;

    html+=`<div class="dwb-section dwb-section--boys">
      <div class="dwb-head">\uD83E\uDD37 Dirty White Balls <span style="font-weight:400;font-size:12px;margin-left:8px">1 Good + 1 Bad \u2014 you decide</span></div>
      <div class="qual-dwb-grid">`;
    if(!dwbTeams.length){
      html+=`<div class="no-qual" style="grid-column:1/-1">${MONEY_MOVES_EMPTY.misc}</div>`;
    }else{
      dwbTeams.forEach(entry=>{html+=renderDwbCard(entry,miscMode);});
    }
    html+=`</div></div>`;
  }

  content.classList.toggle('qual-view-today',isViewingToday());
  content.classList.toggle('qual-view-yday',!isViewingToday());
  content.classList.toggle('qual-content--pokieman',reverse);
  content.innerHTML=html;
  syncMoneyMovesReverseButton();
  bindQualFoeHoverCells();
  bindQualFoeScrollHide();
  if(qualFoeTipActiveCell&&!document.getElementById('qualContent')?.contains(qualFoeTipActiveCell)){
    hideAllQualFoeTips();
  }
}

function buildQualPage(){
  buildMoneyMovesPage();
}

// ================================================================
// STATE MANAGEMENT
// ================================================================
let currentPage='mainboard';
let currentMainView='division';
let currentMatchupMode='core';
const qualSectionModes={pure:'core',good:'core',bad:'core',misc:'core'};
let leagueViewBuilt=false;
let matchupBuilt=false;
let qualBuilt=false;

function switchPage(page,el){
  document.querySelectorAll('.mgh-page-tab,.page-tab').forEach(t=>t.classList.remove('active'));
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
    fetchGradingMetrics();
    ensureQualGradingBoardForView();
    syncMoneyMovesReverseButton();
    buildMoneyMovesPage();
    qualBuilt=true;
  }
  requestAnimationFrame(updateStickyLayout);
}

function updateNavForPage(page){
  const foeWrap=document.getElementById('foeHoverWrap');
  const isDesktop=window.matchMedia('(min-width: 769px)').matches;
  const onMain=page==='mainboard';
  if(foeWrap)foeWrap.style.display=(isDesktop&&onMain)?'inline-flex':'none';
}

function setMainView(view,btn){
  currentMainView=view;
  document.querySelectorAll('#mainViewToggle .view-btn').forEach(b=>b.classList.remove('active'));
  if(btn)btn.classList.add('active');
  const divView=document.getElementById('view-div-main');
  const leagueView=document.getElementById('view-col-league');
  if(view==='division'){
    if(divView)divView.classList.remove('hidden');
    if(leagueView)leagueView.classList.add('hidden');
    buildDivisionBoard();
  }else{
    if(divView)divView.classList.add('hidden');
    if(leagueView)leagueView.classList.remove('hidden');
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

function setQualSectionView(section,mode){
  if(!qualSectionModes.hasOwnProperty(section))return;
  if(mode==='streaks'&&!QUAL_MRT_STREAKS_ENABLED)return;
  qualSectionModes[section]=mode==='streaks'?'streaks':'core';
  buildMoneyMovesPage();
  requestAnimationFrame(updateStickyLayout);
}

function toggleQualGradingAdmin(){
  const board=document.getElementById('qualGradingBoard');
  const state=document.getElementById('qualGradingAdminState');
  if(!board)return;
  const willOpen=board.classList.contains('hidden');
  board.classList.toggle('hidden');
  if(state)state.textContent=willOpen?'Close':'Open';
  if(willOpen)fetchGradingMetrics();
  requestAnimationFrame(updateStickyLayout);
}

window.setQualSectionView=setQualSectionView;
window.toggleQualGradingAdmin=toggleQualGradingAdmin;

function toggleMatrixAdmin(){
  const drawer=document.getElementById('matrixAdminDrawer');
  const btn=document.getElementById('matrixAdminToggle');
  if(!drawer)return;
  const open=drawer.classList.toggle('open');
  drawer.setAttribute('aria-hidden',open?'false':'true');
  if(btn)btn.textContent=open?'Hide Admin':'Admin W-L';
  requestAnimationFrame(updateStickyLayout);
}

function applyScoreboard(sb){
  if(sb)runtimeMlbData.scoreboard=sb;
  refreshPnlDisplays();
  if(runtimeMlbData.gradingMetrics){
    applyGradingMetrics(runtimeMlbData.gradingMetrics);
  }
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
  applyMatrixHoverMode();
  applyScoreboard(cfg.scoreboard);
  updateDayChrome(cfg);
  buildDivisionBoard();
  if(isViewingToday())startLiveBoardSync();
  initResponsiveLayout();
  initMobileBoardTouch();
  initQualFoeTooltips();
});

document.getElementById('foeHoverWrap')?.addEventListener('click',function(){
  foeHoverEnabled=!foeHoverEnabled;
  applyMatrixHoverMode();
  if(currentMainView==='division'||!document.getElementById('view-div-main')?.classList.contains('hidden')){
    buildDivisionBoard();
  }
  if(!document.getElementById('view-col-league')?.classList.contains('hidden')){
    buildLeagueColView();
  }
});

function updateStickyLayout(){
  const header=document.getElementById('matrixGlobalHeader');
  const drawer=document.getElementById('matrixAdminDrawer');
  const drawerOpen=drawer?.classList.contains('open');
  const headerH=header?Math.round(header.getBoundingClientRect().height):116;
  document.documentElement.style.setProperty('--matrix-header-stack-h',`${headerH}px`);
  const activePage=document.querySelector('.page-content.active');
  const sub=activePage?.querySelector('.mlb2mins-sticky-sub');
  const subH=sub&&sub.offsetParent!==null?Math.round(sub.getBoundingClientRect().height):0;
  document.documentElement.style.setProperty('--sticky-stack',`${headerH+subH}px`);
  if(drawerOpen)requestAnimationFrame(()=>{
    const h=header?Math.round(header.getBoundingClientRect().height):headerH;
    document.documentElement.style.setProperty('--matrix-header-stack-h',`${h}px`);
    document.documentElement.style.setProperty('--sticky-stack',`${h+subH}px`);
  });
}

function initMobileBoardTouch(){
  if(!window.matchMedia('(hover: none) and (pointer: coarse)').matches)return;
  document.addEventListener('click',e=>{
    if(e.target.closest('button,a,input,label,.mc-sidecar-tri,.mc-streaks-tri,.mc-streaks-sync,.division-toolbar,.wl-cell,.sub-pill,.page-tab,.mgh-page-tab,.qual-sortable'))return;
    const foeCell=e.target.closest('.qual-foe-hover');
    if(foeCell){
      document.querySelectorAll('.qual-foe-hover.tooltip-open').forEach(c=>{
        if(c!==foeCell){
          c.classList.remove('tooltip-open');
          hideQualFoeTip(c);
        }
      });
      foeCell.classList.toggle('tooltip-open');
      if(foeCell.classList.contains('tooltip-open'))showQualFoeTip(foeCell);
      else hideQualFoeTip(foeCell);
      return;
    }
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
  const onResize=()=>{
    clearTimeout(t);
    t=setTimeout(()=>{
      updateStickyLayout();
      updateNavForPage(currentPage);
    },100);
  };
  window.addEventListener('resize',onResize);
  window.addEventListener('orientationchange',()=>setTimeout(()=>{
    updateStickyLayout();
    updateNavForPage(currentPage);
  },200));
  if(window.visualViewport){
    window.visualViewport.addEventListener('resize',onResize);
  }
}
