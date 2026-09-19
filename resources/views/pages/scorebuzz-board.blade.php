<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Score Buzz Board</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@500;600;700&family=Barlow:wght@400;500;600;700&display=swap">
<style>
  :root{
    --bg:#f7f8fa; --surface:#fff; --surface-2:#fbfcfd;
    --ink:#141a22; --ink-2:#3c4753; --muted:#6b7683; --faint:#9aa4af;
    --line:#e6e9ee; --line-2:#eef1f4; --accent:#d7263d;
    --good:#0f7a4d; --good-bg:#e7f3ec; --bad:#b23a48; --bad-bg:#f6e9eb;
    --push:#8a6d00; --push-bg:#f4efdd;
    --shadow:0 1px 2px rgba(20,26,34,.05),0 6px 18px rgba(20,26,34,.05); --radius:14px;
  }
  *{box-sizing:border-box}
  body{margin:0;background:var(--bg);color:var(--ink);font-family:"Barlow",-apple-system,Segoe UI,Roboto,Arial,sans-serif;-webkit-font-smoothing:antialiased;}
  .wrap{max-width:1100px;margin:0 auto;padding:20px 16px 48px;}
  .board{background:var(--surface);border:1px solid var(--line);border-radius:var(--radius);box-shadow:var(--shadow);overflow:hidden;}
  .board-head{padding:16px 18px 0;border-bottom:1px solid var(--line);position:sticky;top:0;z-index:5;background:var(--surface);}
  .scope-row{display:flex;align-items:center;gap:22px;flex-wrap:wrap;}
  .scope{appearance:none;border:0;background:none;cursor:pointer;font-family:inherit;font-weight:600;font-size:19px;color:var(--ink);padding:2px 0 4px;position:relative;opacity:.55;transition:opacity .12s;}
  .scope:hover{opacity:.85}.scope.on{opacity:1}
  .scope.on::after{content:"";position:absolute;left:0;right:0;bottom:-1px;height:3px;background:var(--accent);border-radius:3px 3px 0 0;}
  .search-wrap{margin-left:auto;position:relative;}
  .search-wrap svg{position:absolute;left:11px;top:50%;transform:translateY(-50%);width:15px;height:15px;color:var(--faint);}
  .search{font-family:inherit;font-size:15px;color:var(--ink);background:var(--surface-2);border:1px solid var(--line);border-radius:9px;padding:8px 12px 8px 32px;width:220px;max-width:46vw;}
  .search:focus{outline:none;border-color:var(--accent);box-shadow:0 0 0 3px color-mix(in srgb,var(--accent) 18%,transparent);}
  .conf-row{display:flex;gap:2px;overflow-x:auto;padding:12px 0 0;scrollbar-width:thin;}
  .conf{appearance:none;border:0;background:none;cursor:pointer;white-space:nowrap;font-family:inherit;font-weight:600;font-size:14.5px;color:var(--muted);padding:6px 12px 12px;position:relative;}
  .conf:hover{color:var(--ink-2)}.conf.on{color:var(--ink)}
  .conf.on::after{content:"";position:absolute;left:12px;right:12px;bottom:0;height:2.5px;background:var(--ink);border-radius:2px 2px 0 0;}
  .summary{display:flex;align-items:center;gap:8px 16px;flex-wrap:wrap;padding:12px 18px;background:var(--surface-2);border-bottom:1px solid var(--line);font-size:13px;color:var(--muted);}
  .summary .count{font-weight:700;color:var(--ink);}
  .summary .stat b{font-family:"Barlow Condensed",sans-serif;font-weight:700;font-size:15px;color:var(--ink-2);font-variant-numeric:tabular-nums;}
  .summary .sep{color:var(--line);}
  .body{padding:16px 18px 22px;background:var(--bg);}
  .grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:12px;}
  .group-head{display:flex;align-items:center;gap:10px;margin:20px 2px 10px;}
  .group-head:first-child{margin-top:2px;}
  .group-head h3{margin:0;font-family:"Barlow Condensed",sans-serif;font-weight:700;font-size:18px;letter-spacing:.4px;text-transform:uppercase;color:var(--ink);}
  .group-head .gline{flex:1;height:1px;background:var(--line);}
  .group-head .gcount{font-size:12px;color:var(--muted);font-weight:600;}
  .game{background:var(--surface);border:1px solid var(--line);border-radius:12px;padding:11px 13px 10px;display:flex;flex-direction:column;gap:9px;box-shadow:0 1px 2px rgba(20,26,34,.04);}
  .game-top{display:flex;align-items:center;gap:6px;}
  .conf-badge{font-family:"Barlow Condensed",sans-serif;font-weight:700;font-size:11px;letter-spacing:.4px;text-transform:uppercase;padding:2px 7px;border-radius:5px;color:#fff;line-height:1.35;}
  .g-date{margin-left:auto;font-size:12px;color:var(--faint);font-weight:600;font-variant-numeric:tabular-nums;}
  .g-final{font-family:"Barlow Condensed",sans-serif;font-weight:600;font-size:11px;letter-spacing:.6px;text-transform:uppercase;color:var(--muted);}
  .teams{display:flex;flex-direction:column;gap:3px;}
  .team{display:grid;grid-template-columns:1fr auto;align-items:center;gap:8px;padding:3px 4px;border-radius:7px;}
  .team.win{background:color-mix(in srgb,var(--accent) 7%,transparent);}
  .t-name{display:flex;align-items:center;gap:7px;min-width:0;}
  .t-name .nm{font-family:"Barlow Condensed",sans-serif;font-weight:600;font-size:18px;color:var(--ink-2);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
  .team.win .nm{color:var(--ink);font-weight:700;}
  .t-fav{font-size:11px;font-weight:700;color:var(--muted);font-variant-numeric:tabular-nums;}
  .t-score{font-family:"Barlow Condensed",sans-serif;font-weight:700;font-size:22px;color:var(--ink-2);font-variant-numeric:tabular-nums;min-width:26px;text-align:right;}
  .team.win .t-score{color:var(--ink);}
  .tick{width:6px;display:inline-block;color:transparent;font-weight:700;}
  .win .tick{color:var(--accent);}
  .g-foot{display:flex;align-items:center;gap:7px;flex-wrap:wrap;padding-top:2px;border-top:1px solid var(--line-2);margin-top:1px;}
  .pill{display:inline-flex;align-items:baseline;gap:5px;font-size:12px;font-weight:600;padding:3px 8px;border-radius:6px;background:var(--surface-2);color:var(--ink-2);font-variant-numeric:tabular-nums;}
  .pill .k{color:var(--muted);font-size:10.5px;font-weight:700;letter-spacing:.4px;text-transform:uppercase;}
  .pill.good{background:var(--good-bg);color:var(--good);}
  .pill.bad{background:var(--bad-bg);color:var(--bad);}
  .pill.push{background:var(--push-bg);color:var(--push);}
  .pill.good .k,.pill.bad .k,.pill.push .k{color:inherit;opacity:.7;}
  .empty{text-align:center;padding:56px 20px;color:var(--muted);}
  .empty .big{font-family:"Barlow Condensed",sans-serif;font-size:22px;color:var(--ink-2);font-weight:700;margin-bottom:4px;}
  .foot-note{text-align:center;color:var(--faint);font-size:12px;margin-top:16px;}
  @media (max-width:520px){.scope{font-size:17px}.grid{grid-template-columns:1fr;}.search{width:150px;}}
</style>
</head>
<body>
<div class="wrap">
  <div class="board">
    <div class="board-head">
      <div class="scope-row" id="scopeRow" role="tablist" aria-label="Time range">
        <button class="scope on" role="tab" data-scope="yesterday" aria-selected="true">Yesterday</button>
        <button class="scope" role="tab" data-scope="lastweek" aria-selected="false">Last week</button>
        <button class="scope" role="tab" data-scope="byconf" aria-selected="false">By conf</button>
        <label class="search-wrap">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><circle cx="11" cy="11" r="7"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
          <input id="search" class="search" type="search" placeholder="Team or date…" autocomplete="off" aria-label="Search by team or date">
        </label>
      </div>
      <div class="conf-row" id="confRow" role="tablist" aria-label="Conference"></div>
    </div>
    <div class="summary" id="summary"></div>
    <div class="body"><div id="board"></div></div>
  </div>
  <p class="foot-note">Score Buzz — CFB 2026 season, live from score_buzz_series.@if($latestDate) Latest games {{ \Carbon\Carbon::parse($latestDate)->format('M j') }}.@endif</p>
</div>

<script>
const GAMES = @json($games);
const CONFS = [
  {code:"ALL",label:"All"},{code:"SEC",label:"SEC",color:"#8a1538"},{code:"Big Ten",label:"Big Ten",color:"#0b1f4d"},
  {code:"Big 12",label:"Big 12",color:"#c8102e"},{code:"ACC",label:"ACC",color:"#013ca6"},{code:"MWC",label:"MWC",color:"#1f7a4d"},
  {code:"AAC",label:"AAC",color:"#0088ce"},{code:"MAC",label:"MAC",color:"#b5651d"},{code:"Sun Belt",label:"Sun Belt",color:"#d2492a"},
  {code:"C-USA",label:"C-USA",color:"#3d5a80"},{code:"Pac-10",label:"Pac-10",color:"#2d6a4f"},{code:"Ind",label:"Ind",color:"#4a4a4a"},
];
const CONF_COLOR = Object.fromEntries(CONFS.filter(c=>c.color).map(c=>[c.code,c.color]));
const CONF_ORDER = CONFS.filter(c=>c.code!=="ALL").map(c=>c.code);

// Dates present, newest first.
const DATES = [...new Set(GAMES.map(g=>g.date))].sort().reverse();
const LATEST = DATES[0] || null;
function addDays(d,n){const x=new Date(d+"T00:00:00");x.setDate(x.getDate()+n);return x.toISOString().slice(0,10);}
const WEEK_LO = LATEST ? addDays(LATEST,-7) : null;

let scope="yesterday", conf="ALL", q="";
function fmtLine(n){ if(n===null||n===undefined) return ""; return (n>0?"+":"")+n; }
function fmtDate(d){ const [Y,M,D]=d.split("-"); return (+M)+"/"+(+D); }

const confRow=document.getElementById("confRow");
CONFS.forEach(c=>{const b=document.createElement("button");b.className="conf"+(c.code==="ALL"?" on":"");b.textContent=c.label;b.dataset.conf=c.code;b.setAttribute("role","tab");confRow.appendChild(b);});

function inScope(g){
  if(scope==="byconf") return true;
  if(scope==="yesterday") return g.date===LATEST;
  return g.date>=WEEK_LO && g.date<LATEST;   // last week = 7 days before the latest slate
}
function current(){
  let list=GAMES.filter(inScope);
  if(conf!=="ALL") list=list.filter(g=>g.teamConf===conf||g.foeConf===conf);
  if(q){const s=q.toLowerCase();list=list.filter(g=>g.team.toLowerCase().includes(s)||g.foe.toLowerCase().includes(s)||fmtDate(g.date).includes(s)||g.date.includes(s));}
  list.sort((a,b)=> a.date<b.date?1:a.date>b.date?-1:0);
  return list;
}
function card(g){
  const teamWin=(g.su||"").toUpperCase()==="W", foeWin=(g.su||"").toUpperCase()==="L";
  const foeLine=g.line===null?null:-g.line;
  const badgeConf=g.teamConf;
  const badge=`<span class="conf-badge" style="background:${CONF_COLOR[badgeConf]||'#4a4a4a'}">${badgeConf}</span>`+
    (g.foeConf&&g.foeConf!==g.teamConf?`<span class="conf-badge" style="background:${CONF_COLOR[g.foeConf]||'#4a4a4a'};opacity:.7">${g.foeConf}</span>`:"");
  const row=(name,score,win,line)=>`<div class="team ${win?'win':''}"><span class="t-name"><span class="tick">▸</span><span class="nm">${name}</span>${(line!==null&&line!==0)?`<span class="t-fav">${fmtLine(line)}</span>`:''}</span><span class="t-score">${score}</span></div>`;
  const a=(g.ats||"").toUpperCase();
  const atsPill = a==="W"?`<span class="pill good"><span class="k">ATS</span>${g.team} cover</span>`
                : a==="L"?`<span class="pill bad"><span class="k">ATS</span>${g.team} no cover</span>`
                : a?`<span class="pill push"><span class="k">ATS</span>Push</span>`:"";
  const o=(g.ou||"").toUpperCase();
  const ouPill = o==="O"?`<span class="pill good"><span class="k">O/U</span>${g.oul??''} Over</span>`
               : o==="U"?`<span class="pill bad"><span class="k">O/U</span>${g.oul??''} Under</span>`
               : o?`<span class="pill push"><span class="k">O/U</span>${g.oul??''} Push</span>`:"";
  return `<div class="game"><div class="game-top">${badge}<span class="g-final">Final</span><span class="g-date">${fmtDate(g.date)}</span></div>
    <div class="teams">${row(g.team,g.ts,teamWin,g.line)}${row(g.foe,g.fs,foeWin,foeLine)}</div>
    <div class="g-foot"><span class="pill"><span class="k">Total</span>${g.ts+g.fs}</span>${atsPill}${ouPill}</div></div>`;
}
function render(){
  const list=current();
  const sum=document.getElementById("summary"), board=document.getElementById("board");
  const scopeName=scope==="yesterday"?("Latest slate"+(LATEST?" · "+fmtDate(LATEST):"")):scope==="lastweek"?"Prior week":"Season by conference";
  sum.innerHTML=list.length?`<span class="count">${list.length} game${list.length!==1?'s':''}</span><span class="sep">•</span>${scopeName}${conf!=="ALL"?' <span class="sep">•</span> '+conf:''}`:`<span class="count">No games</span>`;
  if(!list.length){board.innerHTML=`<div class="empty"><div class="big">Nothing on the board</div><div>No finals match this filter. Try “All”, another view, or clear the search.</div></div>`;return;}
  if(scope==="byconf"){
    let html="";
    CONF_ORDER.forEach(code=>{
      const gs=list.filter(g=>g.teamConf===code||g.foeConf===code);
      if(!gs.length) return;
      // de-dupe within a conference section
      const seen=new Set(); const uniq=gs.filter(g=>{const k=g.date+g.team+g.foe; if(seen.has(k))return false;seen.add(k);return true;});
      html+=`<div class="group-head"><h3>${code}</h3><span class="gline"></span><span class="gcount">${uniq.length} game${uniq.length!==1?'s':''}</span></div><div class="grid">${uniq.map(card).join("")}</div>`;
    });
    board.innerHTML=html;
  } else {
    board.innerHTML=`<div class="grid">${list.map(card).join("")}</div>`;
  }
}
document.getElementById("scopeRow").addEventListener("click",e=>{const b=e.target.closest(".scope");if(!b)return;scope=b.dataset.scope;document.querySelectorAll(".scope").forEach(s=>{const on=s===b;s.classList.toggle("on",on);s.setAttribute("aria-selected",on);});render();});
confRow.addEventListener("click",e=>{const b=e.target.closest(".conf");if(!b)return;conf=b.dataset.conf;document.querySelectorAll(".conf").forEach(s=>s.classList.toggle("on",s===b));render();});
document.getElementById("search").addEventListener("input",e=>{q=e.target.value.trim();render();});
render();
</script>
</body>
</html>
