<?php
require_once __DIR__ . '/auth.php';
requireLogin();
$u = currentUser();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<script>
// Usuário injetado pelo servidor — não altere
window.__USER__ = <?php echo json_encode($u); ?>;
</script>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Raio-X · ABM</title>
<style>
@import url('https://fonts.googleapis.com/css2?family=Syne:wght@400;500;600;700;800&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;1,9..40,300&family=DM+Mono:wght@400;500&display=swap');
:root{
  --bg:#0c0c0d;--bg2:#131315;--bg3:#1a1a1d;--bg4:#222226;--bg5:#2a2a2f;
  --b1:rgba(255,255,255,0.06);--b2:rgba(255,255,255,0.1);--b3:rgba(255,255,255,0.18);
  --tx:#f0ede8;--tx2:#8f8c88;--tx3:#4a4845;
  --ac:#d4f060;--ac2:#b8d448;
  --pu:#a78bfa;--te:#4dd9ac;--co:#ff6b5b;--am:#fbbf24;--bl:#60a5fa;--pk:#f472b6;--or:#fb923c;
  --r:10px;--rl:14px;
  --h-ok-bg:rgba(77,217,172,0.08);--h-ok-bd:rgba(77,217,172,0.25);--h-ok-tx:#4dd9ac;
  --h-warn-bg:rgba(251,191,36,0.08);--h-warn-bd:rgba(251,191,36,0.25);--h-warn-tx:#fbbf24;
  --h-crit-bg:rgba(255,107,91,0.1);--h-crit-bd:rgba(255,107,91,0.3);--h-crit-tx:#ff6b5b;
}
*{margin:0;padding:0;box-sizing:border-box;}
body{font-family:'DM Sans',sans-serif;background:var(--bg);color:var(--tx);min-height:100vh;font-size:15px;}
.app{display:flex;height:100vh;overflow:hidden;}

/* SIDEBAR */
.sb{width:255px;min-width:255px;background:var(--bg2);border-right:1px solid var(--b1);display:flex;flex-direction:column;overflow:hidden;}
.sb-logo{padding:18px 16px 14px;border-bottom:1px solid var(--b1);}
.logo-t{font-family:'Syne',sans-serif;font-size:16px;font-weight:800;color:var(--ac);letter-spacing:.04em;}
.logo-s{font-size:16px;color:var(--tx3);letter-spacing:.14em;text-transform:uppercase;margin-top:2px;}
.sb-nav{padding:6px 8px;border-bottom:1px solid var(--b1);}
.sb-cl{flex:1;overflow-y:auto;padding:4px 8px 8px;}
.sb-cl::-webkit-scrollbar{width:2px;}
.sb-cl::-webkit-scrollbar-thumb{background:var(--bg5);}
.sb-bot{padding:6px 8px;border-top:1px solid var(--b1);}
.ni{display:flex;align-items:center;gap:8px;padding:7px 10px;border-radius:8px;cursor:pointer;color:var(--tx2);font-size:14.5px;transition:all .15s;user-select:none;}
.ni:hover{background:var(--bg3);color:var(--tx);}
.ni.active{background:var(--bg4);color:var(--tx);}
.ni-ic{width:15px;text-align:center;font-size:16px;}
.nb{margin-left:auto;font-size:16px;border-radius:10px;padding:1px 6px;font-weight:700;}
.nb-r{background:var(--co);color:#fff;}
.nb-a{background:var(--am);color:var(--bg);}
.nb-g{background:var(--ac);color:var(--bg);}
.nl{font-size:16px;text-transform:uppercase;letter-spacing:.12em;color:var(--tx3);padding:8px 10px 3px;}
.ci{display:flex;align-items:center;gap:7px;padding:5px 10px;border-radius:7px;cursor:pointer;font-size:16px;color:var(--tx2);transition:all .15s;}
.ci:hover{background:var(--bg3);color:var(--tx);}
.ci.active{background:var(--bg4);color:var(--tx);}
.av-sm{width:22px;height:22px;border-radius:6px;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:700;flex-shrink:0;overflow:hidden;}
.av-sm img{width:100%;height:100%;object-fit:cover;}
.ci-hd{width:6px;height:6px;border-radius:50%;flex-shrink:0;margin-left:auto;}
/* group item in sidebar */
.gi{display:flex;align-items:center;gap:7px;padding:5px 10px;border-radius:7px;cursor:pointer;font-size:17px;color:var(--tx3);transition:all .15s;font-weight:600;letter-spacing:.04em;}
.gi:hover{background:var(--bg3);color:var(--am);}
.gi.active{background:var(--bg4);color:var(--am);}
.gi-dot{width:7px;height:7px;border-radius:2px;background:var(--am);flex-shrink:0;}
.ci-indent{padding-left:22px;}

/* MAIN */
.main{flex:1;display:flex;flex-direction:column;overflow:hidden;}
.topbar{padding:14px 28px;border-bottom:1px solid var(--b1);display:flex;align-items:center;gap:10px;background:var(--bg);flex-shrink:0;}
.tb-l{flex:1;}
.tb-t{font-family:'Syne',sans-serif;font-size:17px;font-weight:700;}
.tb-s{font-size:17px;color:var(--tx3);margin-top:1px;}
.btn{display:inline-flex;align-items:center;gap:5px;padding:6px 13px;border-radius:var(--r);font-size:16px;font-weight:500;cursor:pointer;border:none;font-family:'DM Sans',sans-serif;transition:all .15s;white-space:nowrap;}
.bp{background:var(--ac);color:var(--bg);}
.bp:hover{background:var(--ac2);}
.bg{background:transparent;color:var(--tx2);border:1px solid var(--b2);}
.bg:hover{background:var(--bg3);color:var(--tx);}
.bs{padding:5px 11px;font-size:17px;}
.content{flex:1;overflow-y:auto;padding:24px 30px;}
.content::-webkit-scrollbar{width:3px;}
.content::-webkit-scrollbar-thumb{background:var(--bg5);}
.view{display:none;}
.view.active{display:block;}

/* HEALTH */
.health-banner{display:flex;align-items:center;gap:10px;padding:10px 16px;border-radius:var(--rl);border:1px solid;margin-bottom:16px;font-size:17px;font-weight:500;}
.hb-ok{background:var(--h-ok-bg);border-color:var(--h-ok-bd);color:var(--h-ok-tx);}
.hb-warn{background:var(--h-warn-bg);border-color:var(--h-warn-bd);color:var(--h-warn-tx);}
.hb-crit{background:var(--h-crit-bg);border-color:var(--h-crit-bd);color:var(--h-crit-tx);}

/* STATS */
.sg{display:grid;grid-template-columns:repeat(4,1fr);gap:10px;margin-bottom:20px;}
.sc{background:var(--bg2);border:1px solid var(--b1);border-radius:var(--rl);padding:15px 17px;}
.sc-l{font-size:16px;color:var(--tx3);text-transform:uppercase;letter-spacing:.1em;margin-bottom:6px;}
.sc-v{font-size:28px;font-weight:700;font-family:'Syne',sans-serif;line-height:1;}
.sc-s{font-size:17px;color:var(--tx3);margin-top:4px;}

/* CLIENT CARDS */
.cg{display:grid;grid-template-columns:repeat(auto-fill,minmax(255px,1fr));gap:11px;margin-bottom:22px;}
.cc{background:var(--bg2);border:1px solid var(--b1);border-radius:var(--rl);padding:16px;cursor:pointer;transition:all .2s;position:relative;overflow:hidden;}
.cc:hover{border-color:var(--b2);transform:translateY(-1px);}
.cc.h-ok{border-left:3px solid var(--h-ok-tx);}
.cc.h-warn{border-left:3px solid var(--h-warn-tx);}
.cc.h-crit{border-left:3px solid var(--h-crit-tx);}
.cc-top{display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:11px;}
.av{width:36px;height:36px;border-radius:9px;display:flex;align-items:center;justify-content:center;font-size:17px;font-weight:700;font-family:'Syne',sans-serif;overflow:hidden;flex-shrink:0;}
.av img{width:100%;height:100%;object-fit:cover;}
.health-pill{font-size:16px;padding:2px 8px;border-radius:20px;font-weight:600;text-transform:uppercase;letter-spacing:.06em;border:1px solid;}
.hp-ok{background:var(--h-ok-bg);border-color:var(--h-ok-bd);color:var(--h-ok-tx);}
.hp-warn{background:var(--h-warn-bg);border-color:var(--h-warn-bd);color:var(--h-warn-tx);}
.hp-crit{background:var(--h-crit-bg);border-color:var(--h-crit-bd);color:var(--h-crit-tx);}
.cc-name{font-size:17px;font-weight:600;font-family:'Syne',sans-serif;margin-bottom:2px;}
.cc-meta{font-size:17px;color:var(--tx3);}
.vb{height:4px;background:var(--bg4);border-radius:2px;overflow:hidden;margin:9px 0 3px;}
.vf{height:100%;border-radius:2px;transition:width .4s;}
.vl{display:flex;justify-content:space-between;font-size:16px;color:var(--tx3);}
.cc-ft{display:flex;align-items:center;justify-content:space-between;padding-top:9px;border-top:1px solid var(--b1);font-size:17px;color:var(--tx3);}
.pace-bar{height:3px;background:var(--bg4);border-radius:2px;overflow:hidden;margin:8px 0 3px;}
.pace-fill{height:100%;border-radius:2px;}
.pace-lbl{display:flex;justify-content:space-between;font-size:11px;}

/* GROUP CARD */
.gc{background:var(--bg2);border:1px solid rgba(251,191,36,.2);border-radius:var(--rl);padding:16px;margin-bottom:14px;cursor:pointer;transition:all .2s;}
.gc:hover{border-color:rgba(251,191,36,.4);transform:translateY(-1px);}
.gc-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:12px;}
.gc-title{font-family:'Syne',sans-serif;font-size:17px;font-weight:700;}
.gc-badge{font-size:17px;padding:3px 10px;border-radius:20px;background:rgba(251,191,36,.12);color:var(--am);font-weight:600;border:1px solid rgba(251,191,36,.25);}
.gc-clients{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:12px;}
.gc-cl-chip{display:flex;align-items:center;gap:5px;padding:4px 9px;background:var(--bg3);border-radius:7px;font-size:17px;color:var(--tx2);border:1px solid var(--b1);}
.gc-stats{display:grid;grid-template-columns:repeat(4,1fr);gap:8px;}
.gc-stat{text-align:center;padding:8px;background:var(--bg3);border-radius:8px;}
.gc-stat-v{font-size:16px;font-weight:700;font-family:'DM Mono',monospace;}
.gc-stat-l{font-size:11px;color:var(--tx3);text-transform:uppercase;letter-spacing:.08em;margin-top:2px;}

/* TASKS */
.tl{display:flex;flex-direction:column;gap:3px;}
.tr{display:grid;grid-template-columns:18px 1fr 90px 90px 78px 58px 88px;align-items:center;gap:9px;padding:10px 14px;background:var(--bg2);border:1px solid var(--b1);border-radius:var(--r);font-size:16px;transition:all .15s;}
.tr:hover{border-color:var(--b2);background:var(--bg3);}
.tck{width:14px;height:14px;border-radius:4px;border:1px solid var(--b2);cursor:pointer;display:flex;align-items:center;justify-content:center;flex-shrink:0;}
.tck.done{background:var(--ac);border-color:var(--ac);}
.ttl{font-size:16px;}
.ttl.done{text-decoration:line-through;color:var(--tx3);}
.tag{font-size:16px;padding:2px 6px;border-radius:5px;display:inline-block;}
.tav{display:flex;align-items:center;gap:4px;font-size:17px;color:var(--tx2);}
.tav-ic{width:17px;height:17px;border-radius:50%;background:var(--bg4);display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:600;}
.td{font-size:17px;font-family:'DM Mono',monospace;color:var(--tx3);}
.td.ov{color:var(--co);}
.td.sn{color:var(--am);}
.tpr{font-size:16px;padding:2px 6px;border-radius:5px;text-transform:uppercase;letter-spacing:.06em;font-weight:600;}
.pr-h{background:rgba(255,107,91,.15);color:var(--co);}
.pr-m{background:rgba(251,191,36,.15);color:var(--am);}
.pr-l{background:rgba(74,72,69,.25);color:var(--tx3);}
.trello-sel{font-size:16px;padding:2px 7px;border-radius:5px;cursor:pointer;border:none;font-family:'DM Sans',sans-serif;font-weight:500;}
.ts-todo{background:rgba(96,165,250,.12);color:var(--bl);}
.ts-doing{background:rgba(251,191,36,.12);color:var(--am);}
.ts-rev{background:rgba(167,139,250,.12);color:var(--pu);}
.ts-app{background:rgba(251,146,60,.12);color:var(--or);}
.ts-done{background:rgba(77,217,172,.12);color:var(--te);}

/* TABS */
.tabs{display:flex;gap:2px;background:var(--bg2);border:1px solid var(--b1);border-radius:var(--r);padding:3px;margin-bottom:18px;flex-wrap:wrap;}
.tab{padding:5px 12px;border-radius:7px;font-size:16px;font-weight:500;cursor:pointer;color:var(--tx3);transition:all .15s;}
.tab.active{background:var(--bg4);color:var(--tx);}
.tab:hover:not(.active){color:var(--tx2);}
.tc{display:none;}
.tc.active{display:block;}

/* FICHA */
.fg2{display:grid;grid-template-columns:1fr 1fr;gap:13px;margin-bottom:14px;}
.fs{background:var(--bg2);border:1px solid var(--b1);border-radius:var(--rl);padding:16px;}
.fs.full{grid-column:1/-1;}
.fs-t{font-size:16px;text-transform:uppercase;letter-spacing:.1em;color:var(--tx3);margin-bottom:11px;}
.fr-row{display:flex;justify-content:space-between;align-items:flex-start;padding:6px 0;border-bottom:1px solid var(--b1);gap:12px;}
.fr-row:last-child{border-bottom:none;padding-bottom:0;}
.fk{font-size:16px;color:var(--tx3);flex-shrink:0;}
.fv{font-size:16px;color:var(--tx);text-align:right;line-height:1.5;cursor:pointer;}
.fv:hover{color:var(--ac);}
.flag{display:flex;align-items:flex-start;gap:6px;padding:6px 9px;background:rgba(255,107,91,.07);border:1px solid rgba(255,107,91,.12);border-radius:7px;margin-bottom:4px;font-size:16px;color:var(--tx2);}
.nofun{display:flex;align-items:flex-start;gap:6px;padding:6px 9px;background:rgba(251,191,36,.06);border:1px solid rgba(251,191,36,.1);border-radius:7px;margin-bottom:4px;font-size:16px;color:var(--tx2);}

/* BRIEF */
.brief-card{background:var(--bg2);border:1px solid var(--b1);border-radius:var(--rl);padding:16px;margin-bottom:8px;transition:all .15s;cursor:pointer;}
.brief-card:hover{border-color:var(--b2);background:var(--bg3);}
.brief-top{display:flex;align-items:flex-start;justify-content:space-between;gap:10px;margin-bottom:10px;}
.brief-title{font-size:17px;font-weight:600;font-family:'Syne',sans-serif;line-height:1.3;}
.brief-status{font-size:16px;padding:3px 9px;border-radius:6px;font-weight:600;text-transform:uppercase;letter-spacing:.05em;white-space:nowrap;flex-shrink:0;}
.bs-draft{background:rgba(143,140,136,.12);color:var(--tx2);}
.bs-sent{background:rgba(96,165,250,.12);color:var(--bl);}
.bs-prod{background:rgba(251,191,36,.12);color:var(--am);}
.bs-rev{background:rgba(167,139,250,.12);color:var(--pu);}
.bs-appr{background:rgba(251,146,60,.12);color:var(--or);}
.bs-done{background:rgba(77,217,172,.12);color:var(--te);}
.brief-meta{display:flex;gap:10px;font-size:17px;color:var(--tx3);flex-wrap:wrap;}
.brief-flow{display:flex;align-items:center;gap:4px;margin-top:12px;overflow-x:auto;padding-bottom:2px;}
.bf-step{display:flex;align-items:center;gap:4px;}
.bf-dot{width:22px;height:22px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:700;flex-shrink:0;border:1px solid;}
.bf-active{background:var(--ac);border-color:var(--ac);color:var(--bg);}
.bf-done{background:var(--te);border-color:var(--te);color:var(--bg);}
.bf-pending{background:var(--bg4);border-color:var(--b2);color:var(--tx3);}
.bf-line{width:18px;height:1px;background:var(--b2);flex-shrink:0;}
.bf-lbl{font-size:11px;color:var(--tx3);white-space:nowrap;}

/* UPSELL */
.us-card{background:var(--bg2);border:1px solid var(--b1);border-radius:var(--rl);padding:16px;margin-bottom:8px;}
.us-card:hover{border-color:var(--b2);}
.us-top{display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:10px;}
.us-type{font-size:17px;padding:3px 9px;border-radius:6px;font-weight:600;background:rgba(167,139,250,.12);color:var(--pu);}
.us-status{font-size:16px;padding:2px 8px;border-radius:5px;font-weight:600;}
.us-id{background:rgba(96,165,250,.12);color:var(--bl);}
.us-prop{background:rgba(251,191,36,.12);color:var(--am);}
.us-won{background:rgba(77,217,172,.12);color:var(--te);}
.us-lost{background:rgba(143,140,136,.12);color:var(--tx2);}
.us-val{font-size:16px;font-weight:700;font-family:'DM Mono',monospace;color:var(--ac);margin-top:8px;}

/* LOJA */
.loja-card{background:var(--bg2);border:1px solid var(--b1);border-radius:var(--rl);padding:14px;margin-bottom:8px;}
.loja-header{display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:8px;}
.loja-name{font-size:17px;font-weight:600;font-family:'Syne',sans-serif;}
.loja-region{font-size:16px;padding:2px 8px;border-radius:5px;background:rgba(96,165,250,.1);color:var(--bl);font-weight:600;}
.loja-meta{font-size:17px;color:var(--tx3);margin-bottom:6px;}
.loja-chips{display:flex;gap:5px;flex-wrap:wrap;}
.loja-chip{font-size:16px;padding:2px 7px;border-radius:5px;background:var(--bg3);color:var(--tx3);border:1px solid var(--b1);}

/* INVEST */
.im-row{display:flex;align-items:center;gap:10px;padding:8px 0;border-bottom:1px solid var(--b1);font-size:16px;}
.im-row:last-child{border-bottom:none;}
.im-m{width:68px;color:var(--tx2);}
.im-bar{flex:1;height:6px;background:var(--bg4);border-radius:3px;overflow:hidden;}
.im-fill{height:100%;border-radius:3px;}
.im-v{width:76px;text-align:right;font-family:'DM Mono',monospace;font-size:17px;}
.im-p{width:36px;text-align:right;font-size:17px;}

/* FEED */
.feed-iw{background:var(--bg2);border:1px solid var(--b1);border-radius:var(--rl);padding:14px;margin-bottom:14px;}
.feed-types{display:flex;gap:5px;flex-wrap:wrap;margin-bottom:10px;}
.ft{padding:4px 11px;border-radius:20px;font-size:17px;font-weight:500;cursor:pointer;border:1px solid var(--b2);color:var(--tx3);transition:all .15s;}
.ft.sel{border-color:transparent;color:var(--bg);font-weight:600;}
.fta{width:100%;background:var(--bg3);border:1px solid var(--b2);border-radius:var(--r);padding:10px 13px;font-size:14.5px;color:var(--tx);font-family:'DM Sans',sans-serif;resize:none;min-height:72px;}
.fta:focus{outline:none;border-color:rgba(212,240,96,.3);}
.feed-item{display:flex;gap:11px;padding:11px 13px;background:var(--bg2);border:1px solid var(--b1);border-radius:var(--r);margin-bottom:4px;}
.fdot{width:7px;height:7px;border-radius:50%;flex-shrink:0;margin-top:4px;}
.ft-lbl{font-size:16px;text-transform:uppercase;letter-spacing:.08em;margin-bottom:2px;}
.ftext{font-size:14.5px;color:var(--tx2);line-height:1.55;}
.fdate{font-size:16px;color:var(--tx3);font-family:'DM Mono',monospace;margin-top:3px;}

/* MODAL */
.mo{display:none;position:fixed;inset:0;background:rgba(0,0,0,.82);z-index:100;align-items:flex-start;justify-content:center;padding:40px 20px;overflow-y:auto;}
.mo.open{display:flex;}
.mc{background:var(--bg2);border:1px solid var(--b3);border-radius:var(--rl);padding:24px;width:600px;max-width:100%;}
.mc-wide{width:780px;}
.mt{font-family:'Syne',sans-serif;font-size:18px;font-weight:700;margin-bottom:18px;}
.fg{margin-bottom:12px;}
.fl{font-size:16px;text-transform:uppercase;letter-spacing:.1em;color:var(--tx3);margin-bottom:5px;display:block;}
.fi{width:100%;background:var(--bg3);border:1px solid var(--b2);border-radius:var(--r);padding:10px 13px;font-size:14.5px;color:var(--tx);font-family:'DM Sans',sans-serif;}
.fi:focus{outline:none;border-color:rgba(212,240,96,.3);}
.fsel{width:100%;background:var(--bg3);border:1px solid var(--b2);border-radius:var(--r);padding:10px 13px;font-size:14.5px;color:var(--tx);font-family:'DM Sans',sans-serif;}
.fta2{width:100%;background:var(--bg3);border:1px solid var(--b2);border-radius:var(--r);padding:10px 13px;font-size:14.5px;color:var(--tx);font-family:'DM Sans',sans-serif;resize:vertical;min-height:68px;}
.fta2:focus{outline:none;border-color:rgba(212,240,96,.3);}
.frow{display:grid;grid-template-columns:1fr 1fr;gap:10px;}
.mf{display:flex;gap:7px;justify-content:flex-end;margin-top:16px;padding-top:13px;border-top:1px solid var(--b1);}
.sh{display:flex;align-items:center;justify-content:space-between;margin-bottom:11px;}
.sh-t{font-size:17px;font-weight:600;font-family:'Syne',sans-serif;}
.empty{text-align:center;padding:32px 16px;color:var(--tx3);}
.toast{position:fixed;bottom:20px;right:20px;background:var(--bg3);border:1px solid var(--b3);border-left:3px solid var(--ac);border-radius:var(--r);padding:10px 15px;font-size:16px;z-index:200;transform:translateY(50px);opacity:0;transition:all .28s ease;}
.toast.show{transform:translateY(0);opacity:1;}
.aibox{background:var(--bg2);border:1px solid var(--b1);border-radius:var(--rl);padding:16px;margin-top:12px;}
.aihdr{display:flex;align-items:center;gap:6px;margin-bottom:10px;font-size:17px;color:var(--ac);font-weight:500;}
.aidot{width:5px;height:5px;border-radius:50%;background:var(--ac);animation:pulse 1.4s ease-in-out infinite;}
@keyframes pulse{0%,100%{opacity:1}50%{opacity:.2}}
.lbar{height:2px;background:linear-gradient(90deg,var(--ac),var(--te),var(--pu));background-size:200%;animation:lba 1.4s linear infinite;border-radius:1px;margin-bottom:9px;}
@keyframes lba{0%{background-position:0%}100%{background-position:200%}}
.upz{border:1.5px dashed var(--b2);border-radius:var(--rl);padding:24px;text-align:center;cursor:pointer;transition:all .2s;background:var(--bg2);position:relative;}
.upz:hover,.upz.drag{border-color:var(--ac);background:rgba(212,240,96,.02);}
.upz input{position:absolute;inset:0;opacity:0;cursor:pointer;}
.fmt-btn{padding:4px 10px;border-radius:6px;font-size:17px;cursor:pointer;border:1px solid var(--b2);color:var(--tx3);transition:all .15s;background:transparent;}
.fmt-btn.sel{background:var(--ac);border-color:var(--ac);color:var(--bg);font-weight:600;}
::-webkit-scrollbar{width:3px;}
::-webkit-scrollbar-thumb{background:var(--bg5);}

/* ── RESPONSIVO MOBILE ── */
.sb-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,.6);z-index:49;}
.sb-overlay.show{display:block;}
.mob-top{display:none;height:52px;background:var(--bg2);border-bottom:1px solid var(--b1);align-items:center;padding:0 16px;gap:12px;position:sticky;top:0;z-index:40;flex-shrink:0;}
.mob-menu-btn{width:36px;height:36px;border-radius:8px;background:var(--bg3);border:1px solid var(--b1);display:flex;align-items:center;justify-content:center;cursor:pointer;flex-shrink:0;}
.mob-title{font-family:'Syne',sans-serif;font-size:16px;font-weight:700;flex:1;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;}
.mob-logo{font-family:'Syne',sans-serif;font-size:17px;font-weight:800;color:var(--ac);}

@media(max-width:768px){
  .app{flex-direction:column;}
  .sb{position:fixed;left:-240px;top:0;bottom:0;z-index:50;width:240px;min-width:240px;transition:left .25s ease;box-shadow:none;}
  .sb.open{left:0;box-shadow:4px 0 24px rgba(0,0,0,.5);}
  .sb-overlay.show{display:block;}
  .mob-top{display:flex;}
  .topbar{display:none;}
  .main{flex:1;min-height:0;overflow:hidden;display:flex;flex-direction:column;}
  .content{padding:14px 14px 80px;flex:1;overflow-y:auto;}

  /* Stats: 2 cols */
  .sg{grid-template-columns:1fr 1fr;gap:8px;margin-bottom:14px;}
  .sc{padding:12px 13px;}
  .sc-v{font-size:20px;}

  /* Client cards: 1 col */
  .cg{grid-template-columns:1fr;gap:8px;}

  /* Tasks: simplified */
  .tr{grid-template-columns:18px 1fr auto;gap:8px;padding:10px 12px;}
  .tr>div:nth-child(3),.tr>div:nth-child(4),.tr>.td,.tr>.tpr,.tr>select{display:none;}

  /* Ficha grid: 1 col */
  .fg2{grid-template-columns:1fr;}
  .fs.full{grid-column:1;}

  /* Tabs: scroll horizontal */
  .tabs{overflow-x:auto;flex-wrap:nowrap;gap:2px;padding:3px;-webkit-overflow-scrolling:touch;}
  .tabs::-webkit-scrollbar{display:none;}
  .tab{white-space:nowrap;font-size:17px;padding:5px 10px;}

  /* GC stats: 2 cols */
  .gc-stats{grid-template-columns:1fr 1fr;}

  /* Modals */
  .mc,.mc-wide{width:calc(100vw - 24px);max-height:90vh;overflow-y:auto;margin:auto;}
  .mo{padding:12px;}
  .frow{grid-template-columns:1fr;}

  /* Group tabs content */
  #gtc-0 .gc-stat{padding:6px;}
  
  /* Content paddings */
  .fs{padding:13px;}
  .brief-card{padding:13px;}
  .us-card{padding:13px;}
  .loja-card{padding:12px;}

  /* Health banner */
  .health-banner{flex-wrap:wrap;gap:7px;padding:10px 12px;}

  /* Topbar actions hidden - show only upload */
  .tb-actions{display:none;}

  /* Brief flow: scroll */
  .brief-flow{overflow-x:auto;}

  /* IA tab buttons: 1 col on very small */
  #tc-11 > div:nth-child(3){grid-template-columns:1fr!important;}

  /* Group detail header */
  #gd-header .flex-wrap{flex-direction:column;gap:8px;}
}

@media(max-width:480px){
  .sg{grid-template-columns:1fr 1fr;}
  .sc-v{font-size:18px;}
  .content{padding:12px 12px 80px;}
  .gc-stats{grid-template-columns:1fr 1fr;}
}

/* MODO CLARO */
body.light{
  --bg:#f5f5f7;--bg2:#ffffff;--bg3:#f0f0f3;--bg4:#e5e5ea;--bg5:#d8d8df;
  --b1:rgba(0,0,0,0.08);--b2:rgba(0,0,0,0.14);--b3:rgba(0,0,0,0.22);
  --tx:#1a1a1d;--tx2:#5a5a60;--tx3:#9a9aa0;
}
body.light .sb{background:#ffffff;border-right:1px solid rgba(0,0,0,.1);}
body.light .topbar{background:#f5f5f7;}
body.light #search-overlay>div{background:#fff;}

#search-overlay.open{display:flex!important;}
</style>
</head>
<body>
<div class="app">

<!-- MOBILE OVERLAY -->
<div class="sb-overlay" id="sb-overlay" onclick="closeSB()"></div>

<!-- MOBILE TOP BAR -->
<div class="mob-top" id="mob-top">
  <div class="mob-menu-btn" onclick="toggleSB()">
    <svg width="16" height="12" viewBox="0 0 16 12" fill="none"><rect width="16" height="2" rx="1" fill="currentColor"/><rect y="5" width="16" height="2" rx="1" fill="currentColor"/><rect y="10" width="10" height="2" rx="1" fill="currentColor"/></svg>
  </div>
  <div class="mob-logo">RAIO-X</div>
  <div class="mob-title" id="mob-title" style="color:var(--tx3);font-size:16px;font-weight:400;">by ABM</div>
  <button class="btn bp bs" onclick="showV('upload')" style="font-size:16px;padding:4px 9px;">↑ IA</button>
</div>

<!-- SIDEBAR -->
<aside class="sb" id="sidebar">
  <div class="sb-logo">
    <div class="logo-t">RAIO-X</div>
    <div class="logo-s">by Agência ABM</div>
  </div>
  <div class="sb-nav">
    <div class="ni" id="nav-alerts" onclick="showV('alerts')"><span class="ni-ic">🔔</span>Alertas<span class="nb nb-r" id="alert-badge" style="display:none">0</span></div>
    <div class="ni active" id="nav-home" onclick="showV('home')"><span class="ni-ic">◈</span>Painel</div>
    <div class="ni" id="nav-pace" onclick="showV('pace')"><span class="ni-ic">⚡</span>Pace monitor</div>
    <div class="ni" id="nav-groups" onclick="showV('groups')"><span class="ni-ic">⬡</span>Grupos</div>
    <div class="ni" id="nav-tasks" onclick="showV('tasks')"><span class="ni-ic">◻</span>Tarefas</div>
    <div class="ni" id="nav-briefs" onclick="showV('briefs')"><span class="ni-ic">✦</span>Pedidos de criação<span class="nb nb-a" id="brief-badge" style="display:none">0</span></div>
    <div class="ni" id="nav-upsell" onclick="showV('upsell')"><span class="ni-ic">↑</span>Upsell<span class="nb nb-g" id="ups-badge" style="display:none">0</span></div>
    <div class="ni" id="nav-payments" onclick="showV('payments')"><span class="ni-ic">$</span>Pagamentos</div>
    <div class="ni" id="nav-invest" onclick="showV('invest')"><span class="ni-ic">◈</span>Verba</div>
    <div class="ni" id="nav-ia" onclick="showV('ia')" style="color:var(--ac);font-weight:600;"><span class="ni-ic">🤖</span>Central IA</div>
    <div class="ni" id="nav-integracoes" onclick="showV('integracoes')"><span class="ni-ic">⚙</span>Integrações</div>
    <div class="nl">Clientes</div>
  </div>
  <div class="sb-cl" id="sb-cl"></div>
  <div class="sb-bot">
    <div class="ni" onclick="openM('m-nc')" style="color:var(--ac);font-size:16px;"><span class="ni-ic">+</span>Novo cliente</div>
  </div>
</aside>

<!-- MAIN -->
<main class="main">
  <div class="topbar">
    <div class="tb-l">
      <div class="tb-t" id="tb-t">Painel geral</div>
      <div class="tb-s" id="tb-s">Visão executiva · Agência ABM</div>
      <div style="font-size:16px;color:var(--tx3);margin-top:1px;" id="tb-shortcuts">N nova tarefa · B briefing · G grupos · U upsell · ESC fechar</div>
    </div>
    <button class="btn bg bs" onclick="openSearch()" title="Busca global (Ctrl+K)" style="font-size:15px;">🔍</button>
    <button class="btn bg bs" id="theme-btn" onclick="toggleTheme()" title="Alternar tema">☀️</button>
    <button class="btn bg bs" onclick="openM('m-slack')" title="Notificações Slack">💬</button>
    <button class="btn bg bs" onclick="openM('m-nt')">+ Tarefa</button>
    <button class="btn bp bs" onclick="showV('upload')">↑ Upload IA</button>
    <div style="display:flex;align-items:center;gap:8px;padding:5px 10px;background:var(--bg3);border:1px solid var(--b1);border-radius:8px;font-size:13px;">
      <div style="width:26px;height:26px;border-radius:6px;background:var(--ac)20;color:var(--ac);display:flex;align-items:center;justify-content:center;font-weight:700;font-size:12px;font-family:'Syne',sans-serif;"><?php echo mb_strtoupper(mb_substr($u['name'],0,2)); ?></div>
      <div>
        <div style="color:var(--tx);font-size:13px;font-weight:500;"><?php echo htmlspecialchars($u['name']); ?></div>
        <div style="color:var(--tx3);font-size:11px;text-transform:uppercase;letter-spacing:.08em;"><?php echo $u['role']; ?></div>
      </div>
    </div>
    <a href="logout.php" style="display:inline-flex;align-items:center;gap:5px;padding:6px 13px;border-radius:9px;font-size:13px;font-weight:500;cursor:pointer;border:1px solid var(--b2);color:var(--tx2);text-decoration:none;background:transparent;transition:all .15s;" onmouseover="this.style.background='var(--bg3)'" onmouseout="this.style.background='transparent'">Sair</a>

  </div>
  <div class="content">

    <!-- HOME -->
    <div class="view active" id="view-home">
      <div class="sg">
        <div class="sc"><div class="sc-l">Clientes ativos</div><div class="sc-v" style="color:var(--ac)" id="s-cl">12</div><div class="sc-s">contas gerenciadas</div></div>
        <div class="sc"><div class="sc-l">Tarefas abertas</div><div class="sc-v" style="color:var(--pu)" id="s-op">0</div><div class="sc-s">em andamento</div></div>
        <div class="sc"><div class="sc-l">Briefings em aberto</div><div class="sc-v" style="color:var(--am)" id="s-br">0</div><div class="sc-s">aguardando criação</div></div>
        <div class="sc"><div class="sc-l">Upsell identificado</div><div class="sc-v" style="color:var(--te)" id="s-up">0</div><div class="sc-s">oportunidades ativas</div></div>
      </div>
      <div id="crit-alert"></div>
      <div class="sh"><div class="sh-t">Clientes</div><button class="btn bg bs" onclick="openM('m-nc')">+ Adicionar</button></div>
      <div class="cg" id="home-grid"></div>
      <div class="sh"><div class="sh-t">Urgências</div><span style="font-size:15px;color:var(--tx3);cursor:pointer" onclick="showV('tasks')">ver todas →</span></div>
      <div class="tl" id="urg-list"></div>
    </div>

    <!-- GROUPS -->
    <div class="view" id="view-groups">
      <div style="background:rgba(251,191,36,.06);border:1px solid rgba(251,191,36,.2);border-radius:var(--rl);padding:12px 16px;margin-bottom:18px;">
        <div style="font-size:15px;font-weight:600;color:var(--am);margin-bottom:4px;">⬡ Grupos de clientes</div>
        <div style="font-size:16px;color:var(--tx2);">Quando o mesmo contato do cliente cuida de várias marcas, use grupos para reuniões unificadas, upload de transcrição distribuída e consolidação de verba.</div>
      </div>
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">
        <div class="sh-t">Grupos ativos</div>
        <button class="btn bp bs" onclick="openM('m-ng')">+ Novo grupo</button>
      </div>
      <div id="groups-list"></div>
    </div>

    <!-- GROUP DETAIL -->
    <div class="view" id="view-group-detail">
      <div id="gd-header" style="margin-bottom:16px;"></div>
      <div class="tabs" id="gd-tabs">
        <div class="tab active" onclick="swGT(0)">Visão geral</div>
        <div class="tab" onclick="swGT(1)">Reunião</div>
        <div class="tab" onclick="swGT(2)">Upload transcrição</div>
        <div class="tab" onclick="swGT(3)">Tarefas</div>
        <div class="tab" onclick="swGT(4)">Atualizações do grupo</div>
      </div>
      <div class="tc active" id="gtc-0"></div>
      <div class="tc" id="gtc-1"></div>
      <div class="tc" id="gtc-2"></div>
      <div class="tc" id="gtc-3"></div>
      <div class="tc" id="gtc-4"></div>
    </div>

    <!-- TASKS -->
    <div class="view" id="view-tasks">
      <div style="display:flex;gap:7px;margin-bottom:14px;flex-wrap:wrap;align-items:center;">
        <button class="btn bg bs" id="tf-all" onclick="setTF('all')">Todas</button>
        <button class="btn bg bs" id="tf-open" onclick="setTF('open')">Abertas</button>
        <button class="btn bg bs" id="tf-done" onclick="setTF('done')">Concluídas</button>
        <div style="flex:1"></div>
        <select class="fsel" id="tf-cl" onchange="renderAllTasks()" style="width:160px;font-size:16px;padding:5px 9px;"></select>
        <button class="btn bp bs" onclick="openM('m-nt')">+ Nova tarefa</button>
      </div>
      <div class="tl" id="all-tasks"></div>
    </div>

    <!-- BRIEFINGS -->
    <div class="view" id="view-briefs">
      <div style="display:flex;gap:8px;margin-bottom:16px;flex-wrap:wrap;align-items:center;">
        <button class="btn bg bs" id="bf-all" onclick="setBF('all')">Todos</button>
        <button class="btn bg bs" id="bf-open" onclick="setBF('open')">Em aberto</button>
        <button class="btn bg bs" id="bf-done" onclick="setBF('done')">Finalizados</button>
        <div style="flex:1"></div>
        <select class="fsel" id="bf-cl" onchange="renderBriefs()" style="width:160px;font-size:16px;padding:5px 9px;"></select>
        <button class="btn bp bs" onclick="openBriefModal()">+ Novo briefing</button>
      </div>
      <div id="briefs-list"></div>
    </div>

    <!-- UPSELL -->
    <div class="view" id="view-upsell">
      <div style="display:flex;justify-content:flex-end;margin-bottom:14px;"><button class="btn bp bs" onclick="openM('m-nu')">+ Registrar oportunidade</button></div>
      <div id="upsell-list"></div>
    </div>

    <!-- PACE -->
    <div class="view" id="view-pace"><div id="pace-list"></div></div>

    <!-- PAYMENTS -->
    <div class="view" id="view-payments">
      <div style="display:flex;justify-content:flex-end;margin-bottom:14px;"><button class="btn bp bs" onclick="openM('m-np')">+ Registrar</button></div>
      <div style="background:var(--bg2);border:1px solid var(--b1);border-radius:var(--rl);overflow:hidden;">
        <div style="display:grid;grid-template-columns:1fr 100px 110px 90px 80px 70px;gap:10px;padding:9px 14px;border-bottom:1px solid var(--b2);">
          <span style="font-size:16px;text-transform:uppercase;letter-spacing:.08em;color:var(--tx3)">Cliente</span>
          <span style="font-size:16px;text-transform:uppercase;letter-spacing:.08em;color:var(--tx3)">Tipo</span>
          <span style="font-size:16px;text-transform:uppercase;letter-spacing:.08em;color:var(--tx3)">Valor</span>
          <span style="font-size:16px;text-transform:uppercase;letter-spacing:.08em;color:var(--tx3)">Vencimento</span>
          <span style="font-size:16px;text-transform:uppercase;letter-spacing:.08em;color:var(--tx3)">Status</span>
          <span></span>
        </div>
        <div id="pay-list" style="padding:4px 0;"></div>
      </div>
    </div>

    <!-- VERBA -->
    <div class="view" id="view-invest"><div id="invest-tbl"></div></div>

    <div class="view" id="view-alerts"></div>

    <!-- IA CENTRAL -->
    <div class="view" id="view-ia">
      <div style="background:rgba(212,240,96,.06);border:1px solid rgba(212,240,96,.2);border-radius:var(--rl);padding:16px 20px;margin-bottom:20px;display:flex;align-items:flex-start;gap:14px;">
        <div style="font-size:28px;margin-top:2px;">🤖</div>
        <div>
          <div style="font-family:'Syne',sans-serif;font-size:15px;font-weight:700;color:var(--ac);margin-bottom:4px;">Solicitar qualquer coisa à IA</div>
          <div style="font-size:16px;color:var(--tx2);line-height:1.7;">Peça pra IA preencher informações, registrar eventos, atualizar dados de clientes ou executar qualquer ação no sistema. A IA entende linguagem natural e age diretamente sobre os dados.<br><span style="color:var(--tx3);">Ex: "Gera boleto no Meta para o Toyota T-Drive" · "Registra que o Automob Blindados foi pausado por aprovação" · "Cria briefing de carrossel pra Baby Gym para abril"</span></div>
        </div>
      </div>
      <div style="display:grid;grid-template-columns:1fr 280px;gap:20px;">
        <div>
          <div style="display:flex;gap:8px;margin-bottom:12px;flex-wrap:wrap;" id="ia-quick-btns">
            <button class="btn bg bs" onclick="setIAPrompt('Registra que [cliente] gerou boleto no Meta de R$ [valor] com vencimento [data]')">💳 Gerar boleto Meta</button>
            <button class="btn bg bs" onclick="setIAPrompt('Pausa as campanhas do [cliente] e registra o motivo: [motivo]')">⏸ Pausar campanha</button>
            <button class="btn bg bs" onclick="setIAPrompt('Cria um pedido de criação de [formato] para [cliente] com objetivo [objetivo] para [mês]')">✦ Pedido de criação</button>
            <button class="btn bg bs" onclick="setIAPrompt('Atualiza o health check do [cliente]: status [🟢/🟡/🔴], motivo: [motivo]')">◈ Atualizar health</button>
            <button class="btn bg bs" onclick="setIAPrompt('Registra reunião com [grupo/cliente]: [resumo do que foi discutido]')">📝 Registrar reunião</button>
            <button class="btn bg bs" onclick="setIAPrompt('Identifica oportunidades de upsell para [cliente] com base no histórico da conta')">↑ Identificar upsell</button>
          </div>
          <div style="background:var(--bg2);border:1px solid var(--b1);border-radius:var(--rl);padding:16px;">
            <div style="display:flex;align-items:center;gap:8px;margin-bottom:10px;">
              <label class="fl" style="margin:0;flex:1;">Selecione o cliente (opcional)</label>
              <select class="fsel" id="ia-client-sel" style="width:200px;font-size:16px;padding:5px 9px;"><option value="">Todos / sem cliente</option></select>
            </div>
            <textarea class="fta2" id="ia-prompt" placeholder="Digite o que quer que a IA faça ou descreva o arquivo enviado...&#10;&#10;Ex: Registra que o Toyota T-Drive teve aprovação travada&#10;Ex: Gera boleto no Meta de R$ 12.500 para Automob com vencimento dia 5&#10;Ex: Cria pedido de criação de Story 9:16 para Baby Gym abril" style="min-height:140px;font-size:15px;"></textarea>
            <div style="display:flex;align-items:center;gap:8px;margin-top:10px;">
              <label class="btn bg" style="cursor:pointer;padding:9px 14px;" title="Anexar arquivo"><span>📎</span><input type="file" id="ia-file-input" accept=".txt,.pdf,.png,.jpg,.jpeg,.csv" style="display:none;" onchange="loadIAFile(event)"></label>
              <button class="btn bp" style="flex:1;justify-content:center;font-size:15px;padding:9px;" onclick="executeIARequest()">🤖 Executar →</button>
              <button class="btn bg bs" onclick="document.getElementById('ia-prompt').value='';document.getElementById('ia-result').innerHTML='';document.getElementById('ia-file-prev').innerHTML='';iaFileData=null">Limpar</button>
            </div>
          </div>
          <div id="ia-file-prev" style="margin-top:8px;"></div>
          <div id="ia-file-prev" style="margin-top:8px;"></div>
          <div id="ia-result" style="margin-top:14px;"></div>
        </div>
        <div>
          <div class="sh-t" style="margin-bottom:10px;font-size:16px;">Histórico de solicitações</div>
          <div id="ia-history" style="display:flex;flex-direction:column;gap:6px;"></div>
        </div>
      </div>
    </div>

    <!-- INTEGRAÇÕES -->
    <div class="view" id="view-integracoes">
      <div style="margin-bottom:20px;">
        <div style="font-family:'Syne',sans-serif;font-size:17px;font-weight:700;margin-bottom:4px;">Central de integrações</div>
        <div style="font-size:14px;color:var(--tx3);">Conecte o Raio-X às ferramentas que o time já usa. As integrações com plataformas de mídia (Meta, Google) serão ativadas em breve.</div>
      </div>

      <!-- SLACK -->
      <div style="background:var(--bg2);border:1px solid var(--b1);border-radius:var(--rl);padding:20px;margin-bottom:14px;">
        <div style="display:flex;align-items:center;gap:12px;margin-bottom:16px;">
          <div style="width:40px;height:40px;border-radius:10px;background:#4A154B;display:flex;align-items:center;justify-content:center;font-size:20px;">💬</div>
          <div style="flex:1;">
            <div style="font-size:15px;font-weight:600;font-family:'Syne',sans-serif;">Slack</div>
            <div style="font-size:13px;color:var(--tx3);">Alertas automáticos quando cliente vai para crítico, pagamento vence ou lead quality cai</div>
          </div>
          <span id="slack-status" style="font-size:12px;padding:4px 10px;border-radius:6px;background:rgba(74,72,69,.2);color:var(--tx3);">Não conectado</span>
        </div>
        <div class="fg"><label class="fl">Webhook URL</label><input class="fi" id="slack-webhook" placeholder="https://hooks.slack.com/services/T.../B.../..."></div>
        <div style="font-size:12px;color:var(--tx3);margin-bottom:12px;">Slack → Apps → Incoming Webhooks → Add to Slack → copiar URL</div>
        <div style="display:flex;gap:8px;"><button class="btn bp bs" onclick="saveSlackWebhook()">Salvar</button><button class="btn bg bs" onclick="testSlack()">Testar</button></div>
      </div>

      <!-- TRELLO -->
      <div style="background:var(--bg2);border:1px solid var(--b1);border-radius:var(--rl);padding:20px;margin-bottom:14px;">
        <div style="display:flex;align-items:center;gap:12px;margin-bottom:16px;">
          <div style="width:40px;height:40px;border-radius:10px;background:#0052CC;display:flex;align-items:center;justify-content:center;font-size:20px;">T</div>
          <div style="flex:1;">
            <div style="font-size:15px;font-weight:600;font-family:'Syne',sans-serif;">Trello</div>
            <div style="font-size:13px;color:var(--tx3);">Sincronize tarefas e pedidos de criação com o board de performance do time</div>
          </div>
          <span id="tr-conn-st" style="font-size:12px;padding:4px 10px;border-radius:6px;background:rgba(74,72,69,.2);color:var(--tx3);">Não conectado</span>
        </div>
        <div class="fg"><label class="fl">API Key</label><input class="fi" id="tr-key" type="password" placeholder="Trello API Key"></div>
        <div class="fg"><label class="fl">Token</label><input class="fi" id="tr-tok" type="password" placeholder="Trello Token"></div>
        <div class="fg"><label class="fl">Board ID (Performance)</label><input class="fi" id="tr-board" placeholder="ID da board"></div>
        <div style="display:flex;gap:8px;"><button class="btn bp bs" onclick="saveTrello()">Salvar</button><button class="btn bg bs" onclick="toast('✓ Conexão ok','var(--te)')">Testar</button></div>
        <div style="margin-top:14px;padding-top:14px;border-top:1px solid var(--b1);">
          <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:10px;"><div style="font-size:13px;font-weight:500;">Pendentes de sync</div><button class="btn bp bs" onclick="syncAll()">Sincronizar tudo →</button></div>
          <div class="tl" id="trello-list"></div>
        </div>
      </div>

      <!-- META ADS (em breve) -->
      <div style="background:var(--bg2);border:1px solid var(--b1);border-radius:var(--rl);padding:20px;margin-bottom:14px;opacity:.6;">
        <div style="display:flex;align-items:center;gap:12px;">
          <div style="width:40px;height:40px;border-radius:10px;background:#1877F2;display:flex;align-items:center;justify-content:center;font-size:20px;">f</div>
          <div style="flex:1;"><div style="font-size:15px;font-weight:600;font-family:'Syne',sans-serif;">Meta Ads</div><div style="font-size:13px;color:var(--tx3);">Puxar leads, CPL e gasto automaticamente — elimina preenchimento manual</div></div>
          <span style="font-size:12px;padding:4px 10px;border-radius:6px;background:rgba(212,240,96,.1);color:var(--ac);font-weight:600;">Em breve</span>
        </div>
      </div>

      <!-- GOOGLE ADS (em breve) -->
      <div style="background:var(--bg2);border:1px solid var(--b1);border-radius:var(--rl);padding:20px;margin-bottom:14px;opacity:.6;">
        <div style="display:flex;align-items:center;gap:12px;">
          <div style="width:40px;height:40px;border-radius:10px;background:#4285F4;display:flex;align-items:center;justify-content:center;font-size:20px;">G</div>
          <div style="flex:1;"><div style="font-size:15px;font-weight:600;font-family:'Syne',sans-serif;">Google Ads</div><div style="font-size:13px;color:var(--tx3);">Sincronização de conversões, CPL por campanha e relatório automático</div></div>
          <span style="font-size:12px;padding:4px 10px;border-radius:6px;background:rgba(212,240,96,.1);color:var(--ac);font-weight:600;">Em breve</span>
        </div>
      </div>

      <!-- GOOGLE ANALYTICS (em breve) -->
      <div style="background:var(--bg2);border:1px solid var(--b1);border-radius:var(--rl);padding:20px;opacity:.6;">
        <div style="display:flex;align-items:center;gap:12px;">
          <div style="width:40px;height:40px;border-radius:10px;background:#E37400;display:flex;align-items:center;justify-content:center;font-size:20px;">📊</div>
          <div style="flex:1;"><div style="font-size:15px;font-weight:600;font-family:'Syne',sans-serif;">Google Analytics 4</div><div style="font-size:13px;color:var(--tx3);">Dados de sessão, taxa de conversão e comportamento no site do cliente</div></div>
          <span style="font-size:12px;padding:4px 10px;border-radius:6px;background:rgba(212,240,96,.1);color:var(--ac);font-weight:600;">Em breve</span>
        </div>
      </div>
    </div>

    <!-- TRELLO (mantido internamente para sync) -->
    <div class="view" id="view-trello" style="display:none!important;">
      <div style="background:var(--bg2);border:1px solid var(--b1);border-radius:var(--rl);padding:20px;margin-bottom:14px;">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;">
          <div><div style="font-size:16px;font-weight:600;font-family:'Syne',sans-serif;">Trello sync</div><div style="font-size:15px;color:var(--tx3);margin-top:2px;">Sincronize tarefas e briefings automaticamente</div></div>
          <span style="font-size:15px;padding:3px 9px;border-radius:6px;background:rgba(74,72,69,.2);color:var(--tx3);" id="tr-conn-st">Não conectado</span>
        </div>
        <div class="fg"><label class="fl">API Key</label><input class="fi" id="tr-key" type="password" placeholder="Trello API Key"></div>
        <div class="fg"><label class="fl">Token</label><input class="fi" id="tr-tok" type="password" placeholder="Trello Token"></div>
        <div class="fg"><label class="fl">Board ID</label><input class="fi" id="tr-board" placeholder="ID da board"></div>
        <button class="btn bp bs" onclick="saveTrello()">Salvar</button>
      </div>
      <div class="sh"><div class="sh-t">Pendentes de sync</div><button class="btn bp bs" onclick="syncAll()">Sincronizar tudo →</button></div>
      <div class="tl" id="trello-list"></div>
    </div>

    <!-- CLIENT DETAIL -->
    <div class="view" id="view-client">
      <div id="cl-hdr" style="display:flex;align-items:center;gap:13px;margin-bottom:6px;"></div>
      <div id="cl-health-banner" style="margin-bottom:16px;"></div>
      <div class="tabs" id="cl-tabs">
        <div class="tab active" onclick="swT(0)">Dashboard</div>
        <div class="tab" onclick="swT(1)">Dados da conta</div>
        <div class="tab" onclick="swT(2)">Lojas e regiões</div>
        <div class="tab" onclick="swT(3)">Tarefas & Atualizações</div>
        <div class="tab" onclick="swT(4)">Pedido de criação</div>
        <div class="tab" onclick="swT(5)">Verba & Pagamentos</div>
        <div class="tab" onclick="swT(6)">Check semanal</div>
        <div class="tab" style="color:var(--ac);font-weight:600;" onclick="swT(7)">🤖 IA Analista</div>
      </div>
      <div class="tc active" id="tc-0"></div>
      <div class="tc" id="tc-1"></div>
      <div class="tc" id="tc-2"></div>
      <div class="tc" id="tc-3"></div>
      <div class="tc" id="tc-4"></div>
      <div class="tc" id="tc-5"></div>
      <div class="tc" id="tc-6"></div>
      <div class="tc" id="tc-7"></div>
      <div class="tc" id="tc-lq"></div>
    </div>
  </div>
</main>
</div>

<!-- MODALS -->
<!-- Nova Tarefa -->
<div class="mo" id="m-nt"><div class="mc">
  <div class="mt">Nova tarefa</div>
  <div class="fg"><label class="fl">Título</label><input class="fi" id="nt-t" placeholder="Ex: Criar criativos Meta Ads"></div>
  <div class="frow"><div class="fg"><label class="fl">Cliente</label><select class="fsel" id="nt-cl"></select></div><div class="fg"><label class="fl">Responsável</label><select class="fsel" id="nt-as"><option>Ana</option><option>Pedro</option><option>Carol</option><option>Renan</option><option>Bianca</option></select></div></div>
  <div class="frow"><div class="fg"><label class="fl">Prazo</label><input class="fi" type="date" id="nt-dt"></div><div class="fg"><label class="fl">Prioridade</label><select class="fsel" id="nt-pr"><option value="high">Alta</option><option value="med" selected>Média</option><option value="low">Baixa</option></select></div></div>
  <div class="fg"><label class="fl">Obs</label><textarea class="fta2" id="nt-ds" placeholder="Contexto..."></textarea></div>
  <div class="mf"><button class="btn bg" onclick="closeM('m-nt')">Cancelar</button><button class="btn bp" onclick="saveTask()">Criar</button></div>
</div></div>

<!-- Novo Cliente -->
<div class="mo" id="m-nc"><div class="mc">
  <div class="mt">Novo cliente</div>
  <div class="frow"><div class="fg"><label class="fl">Nome</label><input class="fi" id="nc-n" placeholder="Ex: Honda"></div><div class="fg"><label class="fl">Segmento</label><input class="fi" id="nc-s" placeholder="Ex: Automotivo"></div></div>
  <div class="frow"><div class="fg"><label class="fl">Analista</label><select class="fsel" id="nc-ow"><option>Ana</option><option>Pedro</option><option>Carol</option><option>Renan</option><option>Bianca</option></select></div><div class="fg"><label class="fl">Health</label><select class="fsel" id="nc-hs"><option value="ok">🟢 Saudável</option><option value="warn">🟡 Sensível</option><option value="crit">🔴 Crítico</option></select></div></div>
  <div class="frow"><div class="fg"><label class="fl">Teto mensal (R$)</label><input class="fi" id="nc-te" type="number" placeholder="5000"></div><div class="fg"><label class="fl">Forma pgto</label><select class="fsel" id="nc-pg"><option>Boleto</option><option>PIX</option><option>Cartão</option><option>Transferência</option><option>NF mensal</option></select></div></div>
  <div class="fg"><label class="fl">Objetivo principal</label><input class="fi" id="nc-ob" placeholder="Ex: Geração de leads"></div>
  <div class="fg"><label class="fl">Cor</label><div style="display:flex;gap:6px;flex-wrap:wrap;" id="cpicker">
    <div class="cp" data-c="#d4f060" style="width:22px;height:22px;border-radius:5px;background:#d4f060;cursor:pointer;border:2px solid transparent;" onclick="pickC(this)"></div>
    <div class="cp" data-c="#a78bfa" style="width:22px;height:22px;border-radius:5px;background:#a78bfa;cursor:pointer;border:2px solid transparent;" onclick="pickC(this)"></div>
    <div class="cp" data-c="#4dd9ac" style="width:22px;height:22px;border-radius:5px;background:#4dd9ac;cursor:pointer;border:2px solid transparent;" onclick="pickC(this)"></div>
    <div class="cp" data-c="#ff6b5b" style="width:22px;height:22px;border-radius:5px;background:#ff6b5b;cursor:pointer;border:2px solid transparent;" onclick="pickC(this)"></div>
    <div class="cp" data-c="#fbbf24" style="width:22px;height:22px;border-radius:5px;background:#fbbf24;cursor:pointer;border:2px solid transparent;" onclick="pickC(this)"></div>
    <div class="cp" data-c="#60a5fa" style="width:22px;height:22px;border-radius:5px;background:#60a5fa;cursor:pointer;border:2px solid transparent;" onclick="pickC(this)"></div>
    <div class="cp" data-c="#f472b6" style="width:22px;height:22px;border-radius:5px;background:#f472b6;cursor:pointer;border:2px solid transparent;" onclick="pickC(this)"></div>
    <div class="cp" data-c="#fb923c" style="width:22px;height:22px;border-radius:5px;background:#fb923c;cursor:pointer;border:2px solid transparent;" onclick="pickC(this)"></div>
  </div></div>
  <div class="mf"><button class="btn bg" onclick="closeM('m-nc')">Cancelar</button><button class="btn bp" onclick="saveClient()">Adicionar</button></div>
</div></div>

<!-- Novo Grupo -->
<div class="mo" id="m-ng"><div class="mc">
  <div class="mt">Novo grupo de clientes</div>
  <div class="fg"><label class="fl">Nome do grupo</label><input class="fi" id="ng-n" placeholder="Ex: Toyota Group, Autostar Group"></div>
  <div class="fg"><label class="fl">Contato do cliente (responsável pelo grupo)</label><input class="fi" id="ng-ct" placeholder="Ex: João Silva — Gerente de Marketing"></div>
  <div class="fg"><label class="fl">Email / WhatsApp</label><input class="fi" id="ng-em" placeholder="joao@toyota.com.br / (11) 99999-9999"></div>
  <div class="fg"><label class="fl">Frequência de reunião</label><select class="fsel" id="ng-fr"><option>Semanal</option><option>Quinzenal</option><option selected>Mensal</option></select></div>
  <div class="fg"><label class="fl">Selecione os clientes do grupo</label><div id="ng-cl-check" style="display:flex;flex-direction:column;gap:5px;margin-top:6px;max-height:200px;overflow-y:auto;padding:8px;background:var(--bg3);border-radius:8px;border:1px solid var(--b2);"></div></div>
  <div class="mf"><button class="btn bg" onclick="closeM('m-ng')">Cancelar</button><button class="btn bp" onclick="saveGroup()">Criar grupo</button></div>
</div></div>

<!-- Editar campo -->
<div class="mo" id="m-ef"><div class="mc" style="width:420px;">
  <div class="mt" id="ef-t">Editar</div>
  <div class="fg"><textarea class="fta2" id="ef-v" style="min-height:90px;"></textarea></div>
  <div class="mf"><button class="btn bg" onclick="closeM('m-ef')">Cancelar</button><button class="btn bp" onclick="saveField()">Salvar</button></div>
</div></div>

<!-- Loja -->
<div class="mo" id="m-lj"><div class="mc">
  <div class="mt" id="lj-t">Adicionar loja</div>
  <div class="frow"><div class="fg"><label class="fl">Nome da loja</label><input class="fi" id="lj-n" placeholder="Ex: T-Drive Alphaville"></div><div class="fg"><label class="fl">Região</label><input class="fi" id="lj-r" placeholder="Ex: Alphaville / Barueri"></div></div>
  <div class="fg"><label class="fl">Endereço</label><input class="fi" id="lj-e" placeholder="Ex: Av. Alphaville, 1000 — Barueri/SP"></div>
  <div class="frow"><div class="fg"><label class="fl">Responsável na loja</label><input class="fi" id="lj-re" placeholder="Ex: Marcos — gerente comercial"></div><div class="fg"><label class="fl">Prioridade de verba</label><select class="fsel" id="lj-pr"><option value="high">Alta</option><option value="med" selected>Média</option><option value="low">Baixa</option></select></div></div>
  <div class="fg"><label class="fl">Público e perfil da região</label><textarea class="fta2" id="lj-pb" placeholder="Ex: Executivos e famílias classe A+. Alta renda, valorizam comodidade e tecnologia. Grande concentração de empresas multinacionais." style="min-height:60px;"></textarea></div>
  <div class="fg"><label class="fl">Características que mudam na campanha</label><textarea class="fta2" id="lj-cp" placeholder="Ex: Usar raio 10km da loja. Destacar serviço de cortesia e test-drive delivery. Evitar comparativo de preço — esse público valoriza experiência." style="min-height:60px;"></textarea></div>
  <div class="fg"><label class="fl">Obs / Red flags</label><textarea class="fta2" id="lj-ob" placeholder="Ex: Loja tem horário reduzido aos sábados. Evitar mencionar concorrente Hyundai na região." style="min-height:50px;"></textarea></div>
  <div class="fg"><label class="fl">% da verba da conta</label>
    <div style="display:flex;align-items:center;gap:10px;">
      <input class="fi" type="number" id="lj-pct" min="0" max="100" placeholder="Ex: 25" style="width:100px;">
      <span style="font-size:15px;color:var(--tx3);">% do total investido na conta</span>
    </div>
  </div>
  <div class="mf"><button class="btn bg" onclick="closeM('m-lj')">Cancelar</button><button class="btn bp" onclick="saveLoja()">Salvar loja</button></div>
</div></div>

<!-- Verba -->
<div class="mo" id="m-vb"><div class="mc" style="width:360px;">
  <div class="mt">Registrar verba</div>
  <div class="frow"><div class="fg"><label class="fl">Mês</label><select class="fsel" id="vb-m"><option>Jan 2025</option><option>Fev 2025</option><option selected>Mar 2025</option><option>Abr 2025</option><option>Mai 2025</option><option>Jun 2025</option><option>Jul 2025</option><option>Ago 2025</option><option>Set 2025</option><option>Out 2025</option><option>Nov 2025</option><option>Dez 2025</option></select></div><div class="fg"><label class="fl">Valor (R$)</label><input class="fi" type="number" id="vb-v"></div></div>
  <div class="mf"><button class="btn bg" onclick="closeM('m-vb')">Cancelar</button><button class="btn bp" onclick="saveVerba()">Registrar</button></div>
</div></div>

<!-- Pagamento -->
<div class="mo" id="m-np"><div class="mc">
  <div class="mt">Registrar pagamento</div>
  <div class="fg"><label class="fl">Cliente</label><select class="fsel" id="np-cl"></select></div>
  <div class="frow"><div class="fg"><label class="fl">Tipo</label><select class="fsel" id="np-tipo"><option value="pdm">PDM</option><option value="boleto">Boleto</option><option value="pix">PIX</option><option value="nf">NF mensal</option></select></div><div class="fg"><label class="fl">Mês ref.</label><select class="fsel" id="np-mes"><option selected>Mar 2025</option><option>Abr 2025</option></select></div></div>
  <div class="frow"><div class="fg"><label class="fl">PDM sugerido (R$)</label><input class="fi" type="number" id="np-pdm"></div><div class="fg"><label class="fl">Valor gerado pgto (R$)</label><input class="fi" type="number" id="np-val"></div></div>
  <div class="frow"><div class="fg"><label class="fl">Vencimento</label><input class="fi" type="date" id="np-venc"></div><div class="fg"><label class="fl">Status</label><select class="fsel" id="np-st"><option value="pending">Pendente</option><option value="paid">Pago</option><option value="overdue">Vencido</option></select></div></div>
  <div class="mf"><button class="btn bg" onclick="closeM('m-np')">Cancelar</button><button class="btn bp" onclick="savePayment()">Registrar</button></div>
</div></div>

<!-- Upsell -->
<div class="mo" id="m-nu"><div class="mc">
  <div class="mt">Registrar oportunidade de upsell</div>
  <div class="fg"><label class="fl">Cliente</label><select class="fsel" id="nu-cl"></select></div>
  <div class="frow"><div class="fg"><label class="fl">Tipo</label><select class="fsel" id="nu-tipo"><option value="teto">Aumento de teto</option><option value="midia-off">Mídia off</option><option value="lp">Landing Page</option><option value="linkedin">LinkedIn Ads</option><option value="youtube">YouTube Ads</option><option value="tiktok">TikTok Ads</option><option value="crm">CRM/Automação</option><option value="seo">SEO/Conteúdo</option><option value="influencer">Influenciadores</option><option value="outro">Outro</option></select></div><div class="fg"><label class="fl">Status</label><select class="fsel" id="nu-st"><option value="identified">Identificado</option><option value="proposal">Proposta enviada</option><option value="won">Fechado</option><option value="lost">Perdido</option></select></div></div>
  <div class="frow"><div class="fg"><label class="fl">Valor estimado (R$)</label><input class="fi" type="number" id="nu-val"></div><div class="fg"><label class="fl">Urgência</label><select class="fsel" id="nu-urg"><option value="high">Alta</option><option value="med" selected>Média</option><option value="low">Baixa</option></select></div></div>
  <div class="fg"><label class="fl">Descrição</label><textarea class="fta2" id="nu-desc"></textarea></div>
  <div class="fg"><label class="fl">Próximo passo</label><input class="fi" id="nu-next"></div>
  <div class="mf"><button class="btn bg" onclick="closeM('m-nu')">Cancelar</button><button class="btn bp" onclick="saveUpsell()">Registrar</button></div>
</div></div>

<!-- Health Status -->
<div class="mo" id="m-hs"><div class="mc" style="width:420px;">
  <div class="mt">Atualizar status do cliente</div>
  <div class="fg"><div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:8px;margin-top:6px;">
    <div id="hs-ok" onclick="selHS('ok')" style="padding:14px 10px;border-radius:10px;text-align:center;cursor:pointer;border:2px solid var(--h-ok-bd);background:var(--h-ok-bg);"><div style="font-size:22px;margin-bottom:4px;">🟢</div><div style="font-size:16px;font-weight:600;color:var(--h-ok-tx);">Saudável</div></div>
    <div id="hs-warn" onclick="selHS('warn')" style="padding:14px 10px;border-radius:10px;text-align:center;cursor:pointer;border:2px solid transparent;background:var(--bg4);transition:all .15s;"><div style="font-size:22px;margin-bottom:4px;">🟡</div><div style="font-size:16px;font-weight:600;color:var(--tx3);">Sensível</div></div>
    <div id="hs-crit" onclick="selHS('crit')" style="padding:14px 10px;border-radius:10px;text-align:center;cursor:pointer;border:2px solid transparent;background:var(--bg4);transition:all .15s;"><div style="font-size:22px;margin-bottom:4px;">🔴</div><div style="font-size:16px;font-weight:600;color:var(--tx3);">Crítico</div></div>
  </div></div>
  <div class="fg"><label class="fl">Motivo</label><input class="fi" id="hs-motivo"></div>
  <div class="fg"><label class="fl">Plano de ação</label><textarea class="fta2" id="hs-plano"></textarea></div>
  <div class="mf"><button class="btn bg" onclick="closeM('m-hs')">Cancelar</button><button class="btn bp" onclick="saveHealthStatus()">Atualizar</button></div>
</div></div>

<!-- Novo Briefing -->
<div class="mo" id="m-nb"><div class="mc mc-wide">
  <div class="mt">Novo briefing criativo</div>
  <div class="frow" style="margin-bottom:12px;"><div class="fg"><label class="fl">Cliente</label><select class="fsel" id="nb-cl"></select></div><div class="fg"><label class="fl">Canal</label><select class="fsel" id="nb-canal"><option>Meta Ads</option><option>Google Ads</option><option>LinkedIn Ads</option><option>YouTube</option><option>TikTok</option><option>Outro</option></select></div></div>
  <div class="frow" style="margin-bottom:12px;"><div class="fg"><label class="fl">Mês</label><input class="fi" id="nb-mes" placeholder="Ex: Abr 2025"></div><div class="fg"><label class="fl">Nome da campanha</label><input class="fi" id="nb-camp" placeholder="Ex: Lançamento HB20"></div></div>
  <div style="padding:10px 14px;background:var(--bg3);border-radius:var(--r);margin-bottom:12px;font-size:15px;color:var(--tx3);">Título: <span id="nb-title-preview" style="color:var(--ac);font-family:'DM Mono',monospace;">PERFORMANCE | — — —</span></div>
  <div class="fg"><label class="fl">Objetivo</label><input class="fi" id="nb-obj"></div>
  <div class="fg"><label class="fl">Produto / oferta</label><textarea class="fta2" id="nb-prod" style="min-height:55px;"></textarea></div>
  <div class="fg"><label class="fl">Ganchos / chamadas</label><textarea class="fta2" id="nb-gancho" style="min-height:55px;"></textarea></div>
  <div class="frow"><div class="fg"><label class="fl">CTA</label><input class="fi" id="nb-cta"></div><div class="fg"><label class="fl">Período</label><input class="fi" id="nb-periodo"></div></div>
  <div class="fg"><label class="fl">Obs</label><textarea class="fta2" id="nb-obs" style="min-height:50px;"></textarea></div>
  <div class="fg"><label class="fl">Formatos</label><div id="fmt-btns" style="display:flex;gap:6px;flex-wrap:wrap;margin-top:4px;"></div></div>
  <div class="frow"><div class="fg"><label class="fl">Quantidade</label><input class="fi" id="nb-qtd" value="01 versão"></div><div class="fg"><label class="fl">Prazo</label><input class="fi" type="date" id="nb-prazo"></div></div>
  
  <div class="mf"><button class="btn bg" onclick="closeM('m-nb')">Cancelar</button><button class="btn bp" onclick="saveBrief()">Criar briefing</button></div>
</div></div>

<!-- MODAL: Qualidade de Lead -->
<div class="mo" id="m-lq"><div class="mc">
  <div class="mt" id="lq-title">Registrar qualidade de leads</div>
  <div class="fg"><label class="fl">Semana de referência (ex: 2025-W12)</label><input class="fi" id="lq-week" placeholder="2025-W12"></div>
  <div id="lq-rows"></div>
  <div class="mf"><button class="btn bg" onclick="closeM('m-lq')">Cancelar</button><button class="btn bp" onclick="saveLQ()">Salvar</button></div>
</div></div>

<!-- MODAL: Performance real -->
<div class="mo" id="m-rp"><div class="mc">
  <div class="mt" id="rp-title">Registrar performance real</div>
  <div class="frow">
    <div class="fg"><label class="fl">Mês</label><input class="fi" id="rp-mes" placeholder="Mar 2025"></div>
    <div class="fg"><label class="fl">Semana</label><input class="fi" id="rp-sem" placeholder="W12"></div>
  </div>
  <div id="rp-rows"></div>
  <div class="mf"><button class="btn bg" onclick="closeM('m-rp')">Cancelar</button><button class="btn bp" onclick="saveRP()">Salvar</button></div>
</div></div>

<!-- BUSCA GLOBAL -->
<div id="search-overlay" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.75);z-index:300;align-items:flex-start;justify-content:center;padding:80px 20px 20px;">
  <div style="background:var(--bg2);border:1px solid var(--b3);border-radius:var(--rl);width:600px;max-width:100%;overflow:hidden;box-shadow:0 24px 80px rgba(0,0,0,.5);">
    <div style="display:flex;align-items:center;gap:12px;padding:16px 20px;border-bottom:1px solid var(--b1);">
      <span style="font-size:18px;color:var(--tx3);">🔍</span>
      <input id="search-input" class="fi" placeholder="Buscar clientes, tarefas, pedidos de criação..." style="border:none;background:transparent;font-size:15px;padding:0;flex:1;" oninput="runSearch()" onkeydown="if(event.key==='Escape')closeSearch()">
      <button class="btn bg bs" onclick="closeSearch()">ESC</button>
    </div>
    <div id="search-results" style="max-height:380px;overflow-y:auto;">
      <div style="padding:20px;text-align:center;color:var(--tx3);font-size:14px;">Digite para buscar clientes, tarefas ou pedidos de criação</div>
    </div>
  </div>
</div>

<!-- SLACK CONFIG -->
<div class="mo" id="m-slack"><div class="mc" style="width:480px;">
  <div class="mt">Notificações no Slack</div>
  <div style="padding:12px 14px;background:rgba(96,165,250,.07);border:1px solid rgba(96,165,250,.2);border-radius:var(--rl);margin-bottom:14px;font-size:13px;color:var(--tx2);">
    Configure um Incoming Webhook do Slack para receber alertas automáticos quando um cliente vai para crítico, pagamento vence ou lead quality cai.
  </div>
  <div class="fg"><label class="fl">Webhook URL do Slack</label>
    <input class="fi" id="slack-webhook" placeholder="https://hooks.slack.com/services/T.../B.../...">
  </div>
  <div style="font-size:12px;color:var(--tx3);margin-bottom:12px;">Como obter: Slack → Apps → Incoming Webhooks → Add to Slack → copiar a URL</div>
  <div class="mf">
    <button class="btn bg" onclick="closeM('m-slack')">Cancelar</button>
    <button class="btn bg" onclick="testSlack()">Testar</button>
    <button class="btn bp" onclick="saveSlackWebhook()">Salvar</button>
  </div>
</div></div>

<div class="toast" id="toast"></div>

<script>

// ═══════════════════════════ DATA ═══════════════════════════
const MONTHS=['Jan 2025','Fev 2025','Mar 2025','Abr 2025','Mai 2025','Jun 2025','Jul 2025','Ago 2025','Set 2025','Out 2025','Nov 2025','Dez 2025'];
const CUR='Mar 2025';
const TODAY=new Date();
const DOM=TODAY.getDate();
const DIM=new Date(TODAY.getFullYear(),TODAY.getMonth()+1,0).getDate();

const BRIEF_FLOW=['draft','sent','prod','rev','appr','done'];
const BRIEF_STATUS_LABELS={draft:'Rascunho',sent:'Em criação',prod:'Produção',rev:'Revisão',appr:'Ap. cliente',done:'Finalizado'};
const BRIEF_STATUS_CSS={draft:'bs-draft',sent:'bs-sent',prod:'bs-prod',rev:'bs-rev',appr:'bs-appr',done:'bs-done'};
const UPSELL_TYPES={teto:'↑ Teto','midia-off':'📺 Mídia off',lp:'🖥️ LP',linkedin:'in LinkedIn',youtube:'▶ YouTube',tiktok:'♪ TikTok',crm:'⚙ CRM',seo:'🔍 SEO',influencer:'✦ Influenc.',outro:'+ Outro'};
const HEALTH_ICONS={ok:'🟢',warn:'🟡',crit:'🔴'};
const HEALTH_LABELS={ok:'Saudável',warn:'Sensível',crit:'Crítico'};
const HEALTH_PILL_CSS={ok:'hp-ok',warn:'hp-warn',crit:'hp-crit'};
const HEALTH_BANNER_CSS={ok:'hb-ok',warn:'hb-warn',crit:'hb-crit'};
const HEALTH_CARD_CSS={ok:'h-ok',warn:'h-warn',crit:'h-crit'};
const US_STATUS_LABELS={identified:'Identificado',proposal:'Proposta enviada',won:'Fechado ✓',lost:'Perdido'};
const US_STATUS_CSS={identified:'us-id',proposal:'us-prop',won:'us-won',lost:'us-lost'};
const feedTypes=[
  {id:'pedido',label:'Pedido',color:'#60a5fa'},{id:'feedback',label:'Feedback',color:'#4dd9ac'},
  {id:'decisão',label:'Decisão',color:'#fbbf24'},{id:'reunião',label:'Reunião',color:'#a78bfa'},
  {id:'resultado',label:'Resultado',color:'#d4f060'},{id:'alerta',label:'Alerta',color:'#ff6b5b'},
  {id:'elogio',label:'Elogio',color:'#f472b6'},{id:'insight',label:'Insight',color:'#fb923c'},
];
const ALL_FORMATS=['1:1','Story 9:16','1,91:1','4:5','Carrossel 1:1','Vídeo 9:16','Vídeo 1:1','Animação IA'];

let selC='#d4f060', efKey=null, efCid=null;
let vbCid=null, curCid=null, curTab=0, curGid=null, curGTab=0;
let taskFilter='all', briefFilter='all', selFeedType='pedido';
let fileData=null, fileType='', fileName='';
let hsCid=null, hsVal='ok';
let ljCid=null, ljIdx=-1;
let selFormats=new Set(['1:1','Story 9:16','1,91:1','4:5','Carrossel 1:1']);
let nextIds={t:30,c:20,p:10,f:10,b:10,u:10,g:10,l:100,hc:1};

// ── CLIENT DATA ──────────────────────────────────────────────────────────────
let clients = [
  {id:1,name:'Marca Motors Mitsubishi',seg:'Automotivo',owner:'Ana',color:'#60a5fa',health:'warn',healthNote:'Mar/26: Anúncios em aprendizado. Google Search com otimização baixa. GTM com problema. Orçamento baixo e mudanças de público/criativos reiniciando aprendizado.',teto:8000,pgto:'Boleto',pgtoD:'Boleto até dia 10',obj:'Leads para concessionária',inicio:'Jan 2024',canais:['Meta Ads','Google Ads'],publico:'Homens 30-55, renda B/C',concorrentes:['Hyundai','Chevrolet'],tom:'Formal, próximo.',flags:['Não gosta de relatórios longos','Decisor é o diretor comercial','Cliente sensível a custo — cobra resultados rápido'],naofuncinou:['Awareness sem oferta','Trocar criativos com frequência — reinicia aprendizado'],sazonalidade:'Pico Mar-Abr',contrato:'Ativo',nps:3,obs:'Conta sensível em mar/26. Placements ruins no Google. Meta do cliente abaixo do desejado. Contato cliente: Camila Souza / Paula (GTM). Campanha de peças Mitsubishi (Triton) rodando mar/26. Reuniões semanais às quartas com cliente.',verba:{'Mar 2025':7200,'Fev 2025':6800,'Jan 2025':7000},logo:'',adAccounts:{meta:'act_111',google:'111-111-1111'},lojas:[]},
  {id:2,name:'Automob Institucional',seg:'Multi-marcas',owner:'Carol',color:'#fbbf24',health:'warn',healthNote:'CPL acima da meta em fevereiro. Estratégia Instagram em construção — R$ 10k verba para crescimento de seguidores.',teto:12000,pgto:'NF mensal',pgtoD:'NF até dia 5',obj:'Branding e leads multi-marca + crescimento Instagram',inicio:'Mar 2023',canais:['Meta Ads','Google Ads','YouTube','Instagram Orgânico'],publico:'Compradores seminovos 28-50 + Investidores B3',concorrentes:['OLX Autos'],tom:'Profissional e direto.',flags:['Exige aprovação em 24h','Empresa listada na B3 — criativos precisam de compliance'],naofuncinou:['YouTube Ads'],sazonalidade:'Mar, Jul',contrato:'Ativo',nps:3,obs:'Cliente exigente. Brainstorm jan/26 definiu estratégia Instagram focada em investidores B3 — criativos educacionais sobre ecossistema Automob. Contato: Fernanda Costa. Equipe ABM: Pedro, Clara, Débora.',verba:{'Mar 2025':11500,'Fev 2025':10200,'Jan 2025':9800},logo:'',adAccounts:{meta:'act_222',google:'222-222-2222'},lojas:[]},
  {id:3,name:'Toyota T-Drive',seg:'Automotivo',owner:'Ana',color:'#d4f060',health:'warn',healthNote:'Mar/26: Reunião gerentes revelou dores por loja. Fragmentação geográfica (desde ago/25) reduziu alcance. Seminovos precisam estratégia separada de 0km. Março é mês de atenção — queda de cliques e CTR no Google.',teto:200000,pgto:'Transferência',pgtoD:'Transferência até dia 15',obj:'Leads para test-drive',inicio:'Jun 2022',canais:['Meta Ads','Google Ads'],publico:'Executivos 35-55, renda A/B',concorrentes:['Honda','Nissan'],tom:'Premium, confiante.',flags:['Brand guide rígido','Cada loja tem ticket e perfil próprios — não padronizar','Yaris Cross Flex precisa de comunicação diferenciada'],naofuncinou:['Humor nos criativos','Segmentação ampla (18+) — ajustar para 25+','Fragmentação geográfica por loja dentro da mídia'],sazonalidade:'Lançamentos Toyota',contrato:'Ativo',nps:5,obs:'Maior conta. Reunião gerentes 17-18/mar revelou: 0km e seminovos devem ser tratados separadamente. Vale (SJC, Taubaté, Caraguá) manter separado de SP. SP pode ganhar força com campanhas agrupadas e seletor de loja. Contato Toyota: Desirée Castro (Dir. Regional). Yaris Cross Flex: destacar desempenho, autonomia e IPVA 2026 isento.',verba:{'Mar 2025':182000,'Fev 2025':175000,'Jan 2025':168000},logo:'',adAccounts:{meta:'act_333',google:'333-333-3333'},lojas:[[
    {id:101,nome:'T-Drive Aricanduva',regiao:'Zona Leste SP',endereco:'Av. Aricanduva, 5555 — Vila Matilde, São Paulo/SP',responsavel:'',prioridade:'high',publico:'Classe B/C, famílias e jovens adultos. Alta densidade populacional. Público sensível a condições de financiamento e entrada facilitada.',campanha:'Raio 8km. Destacar parcelas e entrada baixa. Criativos com família e praticidade. Carrossel de modelos converte bem.',obs:'Reunião mar/26: Sem dor específica detalhada. Entra no agrupamento SP para campanhas. Avaliar ganho de escala com verba agrupada, remarketing geral e seletor de loja. Prioridade: média.'},
    {id:102,nome:'T-Drive Radial Leste',regiao:'Zona Leste SP — Belenzinho',endereco:'Av. Alcântara Machado, 3198 — Belenzinho, São Paulo/SP',responsavel:'',prioridade:'high',publico:'Zona leste consolidada. Mix de classe B/C. Muita circulação de veículos PJ e frotas de pequenas empresas.',campanha:'Bom para PJ e frota. Destacar benefícios CNPJ. Raio 10km. Alto tráfego — usar campanhas de tráfego para loja.',obs:'PRIORIDADE 1 na reunião mar/26. Dor: dificuldade para vender picapes (Hilux/SW4) e baixa tração em seminovos. Cliente não vê a loja como destino de seminovos. Ações: campanha macro Hilux/SW4 agrupando lojas com seletor. Copy consultivo premium para off-road. Ganchos: pronta entrega. Para seminovos: rádio, blitz, carro de som, parceiros de fluxo. Comunicar faixas de preço e garantia. Usar \"usados\" em vez de \"seminovos\" em certos contextos.'},
    {id:103,nome:'T-Drive Osasco',regiao:'Osasco / Grande SP Oeste',endereco:'Av. dos Autonomistas, 1155 — Vila Yara, Osasco/SP',responsavel:'',prioridade:'high',publico:'Classe B. Muitos industriários e profissionais liberais. Região com alto volume de buscas por financiamento.',campanha:'Foco em entrada facilitada e taxa 0%. Raio 8km. Criativos com CTR alto são vídeos curtos mostrando o interior do carro.',obs:'PRIORIDADE 2 na reunião mar/26. Ação simples e tática: criar peça local com fachada, pin de localização. Mensagem tipo \"T-Drive, sua Toyota a 4km de você\". Campanha contínua em raio curto na região da Interjapan. CTA de como chegar, sem captura de lead. Presença local sem agressividade comercial.'},
    {id:104,nome:'T-Drive São José dos Campos',regiao:'Vale do Paraíba',endereco:'R. Carlos Maria Auricchio, 246 — Royal Park, São José dos Campos/SP',responsavel:'',prioridade:'med',publico:'Embraer, indústria aeroespacial e tecnologia. Renda B+/A. Valoriza tecnologia, sustentabilidade e híbridos.',campanha:'Destacar híbridos e tecnologia embarcada. Responde bem a copy técnico. Raio 12km — cidade espraiada.',obs:'Reunião mar/26: Vale tem comportamento próprio e entrega melhor. Manter separado de SP. Tratar SJC+Taubaté+Caraguá como bloco regional. Prioridade: média.'},
    {id:105,nome:'T-Drive Taubaté',regiao:'Vale do Paraíba — Interior',endereco:'Av. Itália, 1061 — Jardins das Nações, Taubaté/SP',responsavel:'',prioridade:'med',publico:'Polo universitário (Unitau) e indústria. Classe B. Mix de jovens adultos e famílias.',campanha:'Bom para modelos de entrada. Segmentação universitária funciona bem. Raio 15km.',obs:'Reunião mar/26: Bloco regional Vale — manter lógica atual que já funciona. Não misturar com operação da capital.'},
    {id:106,nome:'T-Drive Caraguatatuba',regiao:'Litoral Norte SP',endereco:'R. Afonso Pena, 393 — Indaiá, Caraguatatuba/SP',responsavel:'',prioridade:'low',publico:'Litoral norte. Sazonalidade alta no verão. Mix de moradores fixos e veranistas. Classe B/C.',campanha:'Pico de tráfego jan-fev e julho. Criativos de lifestyle e praia convertem bem no verão. Raio 20km fora de temporada.',obs:'Volume baixo fora de temporada — ajustar budget sazonalmente. Reunião mar/26: Bloco Vale — preservar o que funciona.'},
    {id:107,nome:'T-Drive Alphaville',regiao:'Alphaville / Barueri',endereco:'Al. Tocantins, 955 — Alphaville, Barueri/SP',responsavel:'',prioridade:'high',publico:'Executivos e famílias classe A+. Alto poder aquisitivo. Multinacionais. Valoriza serviço premium, test-drive delivery e cortesia.',campanha:'Raio 10km. Sem comparativo de preço — este público compra experiência. Destacar atendimento VIP e test-drive na empresa.',obs:'Horário reduzido aos sábados. PRIORIDADE 3 na reunião mar/26. Refinar mix de modelos premium. Não empurrar perfil de carro barato. Comunicação compatível com posicionamento da casa. Problema é ajuste fino de aderência, não falta de caminho.'},
  ]]},
  {id:4,name:'Toyota Quality Motors',seg:'Automotivo',owner:'Pedro',color:'#a78bfa',health:'ok',healthNote:'',teto:70000,pgto:'Boleto',pgtoD:'Boleto até dia 10',obj:'Vendas seminovos Toyota',inicio:'Ago 2023',canais:['Meta Ads','Google Ads'],publico:'Compradores 28-48, classe B',concorrentes:['OLX'],tom:'Confiável, transparente.',flags:['Aprovação lenta'],naofuncinou:['Branding puro'],sazonalidade:'Jun/Dez',contrato:'Ativo',nps:4,obs:'Crescendo bem. Reunião mar/26: Guarulhos e São Miguel podem ganhar escala com campanhas unificadas, seletor de loja e remarketing geral agrupado. Prioridade 4: reorganização de estrutura e verba.',verba:{'Mar 2025':62000,'Fev 2025':58000,'Jan 2025':55000},logo:'',adAccounts:{meta:'act_444',google:'444-444-4444'},lojas:[[
    {id:111,nome:'Quality Motors São Miguel Paulista',regiao:'Zona Leste SP — São Miguel',endereco:'Av. São Miguel, 8777 — Vila Jacuí, São Paulo/SP',responsavel:'',prioridade:'high',publico:'Classe B/C. Primeira troca ou segundo carro. Alto volume de buscas por seminovos com baixa km. Público sensível a preço e procedência.',campanha:'Carrossel de modelos disponíveis com km e preço converte muito bem. Destacar garantia Toyota. Raio 10km.',obs:'Reunião mar/26: Unificar com Guarulhos em algumas campanhas. Seletor de loja no formulário. Remarketing geral agrupado.'},
    {id:112,nome:'Quality Motors Guarulhos',regiao:'Guarulhos / Grande SP Norte',endereco:'Av. Aniello Pratici, 350 — Jardim Santa Francisca, Guarulhos/SP',responsavel:'',prioridade:'med',publico:'Mix de PF e PJ. Região logística e aeroporto. Classe B. Interesse em seminovos robustos e com baixa quilometragem.',campanha:'Bom resultado com remarketing. Foco em seminovos. PJ responde bem a benefício fiscal. Raio 12km.',obs:'Reunião mar/26: Agrupar com São Miguel para ganho de escala. Correção de arquitetura de mídia, não de posicionamento.'},
  ]]},
  {id:5,name:'T-Service',seg:'Serviços Automotivos',owner:'Renan',color:'#4dd9ac',health:'warn',healthNote:'Mar/26: Meta 990 leads, 309 alcançados (31%). Google CPL excelente R$ 9,27 mas Meta Ads com custo alto segurando volume global.',teto:30000,pgto:'PIX',pgtoD:'PIX até dia 5',obj:'Agendamentos de revisão',inicio:'Fev 2024',canais:['Meta Ads','Google Search'],publico:'Proprietários Toyota SP',concorrentes:['Oficinas independentes'],tom:'Próximo, prestativo.',flags:['Budget apertado','Meta Ads com custo alto — requer otimização'],naofuncinou:['Display'],sazonalidade:'Jan/Jul',contrato:'Ativo',nps:4,obs:'Google superou expectativas (167 leads Google vs 142 Meta de meta 850). CPL Google R$ 9,27. Meta Ads segurando volume — precisa otimizar. Health check 01-15/mar: 31,2% da meta vs 50% ideal. Recap e brainstorm realizado em 13/mar com equipe completa.',verba:{'Mar 2025':26000,'Fev 2025':24000,'Jan 2025':22000},logo:'',adAccounts:{meta:'act_555',google:'555-555-5555'},lojas:[[
    {id:121,nome:'T-Service Guarulhos',regiao:'Guarulhos / Grande SP Norte',endereco:'Av. Monteiro Lobato, 371 — Macedo, Guarulhos/SP',responsavel:'',prioridade:'high',publico:'Proprietários Toyota na Grande SP Norte. Perfil misto: PF e frotas PJ. Valoriza conveniência e agilidade no agendamento.',campanha:'Google Search (revisão Toyota + cidade). Meta com segmentação por interesse em Toyota. Copy focado em agilidade e qualidade original.',obs:'Única unidade de serviço — toda verba concentrada aqui.'},
  ]]},
  {id:6,name:'Automob Blindados',seg:'Segurança Veicular',owner:'Carol',color:'#ff6b5b',health:'crit',healthNote:'Volume de leads caiu 40% — campanha pausada por aprovação travada. Débora fazendo melhorias previstas para próxima semana.',teto:6000,pgto:'NF mensal',pgtoD:'NF até dia 5',obj:'Leads para blindagem',inicio:'Nov 2023',canais:['Meta Ads','Google Ads'],publico:'Executivos/empresários, renda A',concorrentes:['Blindabras'],tom:'Discreto, premium.',flags:['Só aprovação por email'],naofuncinou:['Público genérico'],sazonalidade:'Eleições',contrato:'Ativo',nps:3,obs:'Conta sensível. Débora trabalhando em melhorias (fev-mar/26). Faz parte do Automob Group junto com Automob Institucional.',verba:{'Mar 2025':5200,'Fev 2025':4800,'Jan 2025':5500},logo:'',adAccounts:{meta:'act_666',google:'666-666-6666'},lojas:[]},
  {id:7,name:'Baby Gym',seg:'Educação Infantil',owner:'Bianca',color:'#f472b6',health:'ok',healthNote:'',teto:3000,pgto:'PIX',pgtoD:'PIX até dia 10',obj:'Matrículas novas',inicio:'Abr 2024',canais:['Meta Ads','Instagram Orgânico'],publico:'Mães 25-40, renda B/C',concorrentes:['Turma da Mônica Gym'],tom:'Carinhoso, lúdico.',flags:['Sem criança sem autorização','Pagamento Meta via cartão de crédito'],naofuncinou:['Google Ads'],sazonalidade:'Jan-Fev/Jul',contrato:'Ativo',nps:5,obs:'Colaborativa. Débora fazendo melhorias na conta (fev/26). Brief de matrículas abril em andamento.',verba:{'Mar 2025':2800,'Fev 2025':2600,'Jan 2025':2900},logo:'',adAccounts:{meta:'act_777'},lojas:[]},
  {id:8,name:'Autostar Triumph',seg:'Motos Premium',owner:'Pedro',color:'#fb923c',health:'ok',healthNote:'',teto:7000,pgto:'Boleto',pgtoD:'Boleto até dia 10',obj:'Leads test-ride',inicio:'Mai 2023',canais:['Meta Ads','Google Ads','YouTube'],publico:'Motociclistas 28-50, renda A/B',concorrentes:['BMW Motorrad'],tom:'Apaixonado, liberdade.',flags:['Brand guide rígido'],naofuncinou:['Ficha técnica fria'],sazonalidade:'Set-Nov',contrato:'Ativo',nps:4,obs:'Conta criativa. Report fev/26: Google R$ 2.571, 208 leads, CPL R$ 12,36. Report jan/26: Meta R$ 16.447, 2.288 leads, CPL R$ 7,19. Proposta R.A.T. em andamento: jornada do cliente, LP (seminovas e 0km?), régua de comunicação robusta, eventos de prospecção. Contato Autostar: Isabelly Sabino (isabelly.rocha@autostar.com.br). Apresentação interna proposta motos em 12/mar.',verba:{'Mar 2025':6800,'Fev 2025':6200,'Jan 2025':6500},logo:'',adAccounts:{meta:'act_888',google:'888-888-8888'},lojas:[]},
  {id:9,name:'Autostar Harley Davidson',seg:'Motos Premium',owner:'Pedro',color:'#d4f060',health:'ok',healthNote:'',teto:9000,pgto:'Boleto',pgtoD:'Boleto até dia 15',obj:'Leads HD e eventos',inicio:'Mai 2023',canais:['Meta Ads','Google Ads','LinkedIn Ads'],publico:'Motociclistas 35-60, homens, renda A',concorrentes:['Indian Motorcycle'],tom:'Lendário, americano.',flags:['Jamais comparar'],naofuncinou:['TikTok jovem'],sazonalidade:'Semana da Moto',contrato:'Ativo',nps:5,obs:'Conta flagship. Report fev/26: Google R$ 2.899, 9.986 cliques, CPC R$ 0,29. Proposta em andamento: jornada do cliente, LP (seminovas, 0km e eventos), régua de comunicação, evento mensal (substituir semanais), ação de endomarketing para vendedores virarem promotores, parceria com Museu Harley. Contato Autostar: Isabelly Sabino. Apresentação interna 12/mar.',verba:{'Mar 2025':8700,'Fev 2025':8200,'Jan 2025':8800},logo:'',adAccounts:{meta:'act_999',google:'999-999-9999'},lojas:[]},
  {id:10,name:'COI Odontologia',seg:'Saúde/Odonto',owner:'Bianca',color:'#4dd9ac',health:'ok',healthNote:'CPL acima da meta (R$ 89,86 real vs meta R$ 66,67). Gargalo de comparecimento (50%). Mas 11 fechamentos e R$ 40k faturamento em março.',teto:4000,pgto:'PIX',pgtoD:'PIX até dia 5',obj:'Captação pacientes',inicio:'Set 2024',canais:['Google Ads'],publico:'Adultos 30-55, renda B',concorrentes:['Clínicas de bairro'],tom:'Confiança, resultado.',flags:['ANVISA: sem promessa','Pagamento Google via cartão de crédito','Cliente não preenche planilha comercial nem aprova PDM'],naofuncinou:['Copy técnico'],sazonalidade:'Jan, Jun, Dez',contrato:'Ativo',nps:4,obs:'Health check 27/mar: Verba R$ 4k, gasto R$ 2.875 (71,8%). 32 leads, 32 agendamentos, 16 comparecimentos (50%), 11 fechamentos (69%), faturamento R$ 40.428. Divergência entre leads plataforma (21) e CRM (32) — ajustar mensuração. Sugestão: vídeo do doutor + incentivo presença (pão de mel personalizado + cartinha). Analista Vinícius gerando relatório de otimização.',verba:{'Mar 2025':3800,'Fev 2025':3400,'Jan 2025':3600},logo:'',adAccounts:{meta:'act_aaa',google:'aaa-aaa-aaaa'},lojas:[]},
  {id:11,name:'FPM',seg:'Automotivo/Peças',owner:'Renan',color:'#a78bfa',health:'warn',healthNote:'Estratégia sendo calibrada — conta nova',teto:5500,pgto:'Transferência',pgtoD:'Transferência até dia 20',obj:'Leads para peças',inicio:'Out 2024',canais:['Meta Ads','Google Shopping'],publico:'Mecânicos, frotas, PF',concorrentes:['Mercado Livre Auto'],tom:'Técnico mas acessível.',flags:['Não misturar B2B/B2C'],naofuncinou:['Instagram orgânico'],sazonalidade:'Jan/Jul',contrato:'Ativo',nps:3,obs:'Conta nova.',verba:{'Mar 2025':4200,'Fev 2025':3800,'Jan 2025':0},logo:'',adAccounts:{meta:'act_bbb',google:'bbb-bbb-bbbb'},lojas:[]},
  {id:12,name:'DDent Odontologia',seg:'Saúde/Odonto',owner:'Bianca',color:'#ff6b5b',health:'ok',healthNote:'',teto:3500,pgto:'PIX',pgtoD:'PIX até dia 5',obj:'Captação — ortodontia',inicio:'Jan 2025',canais:['Meta Ads'],publico:'Adultos 20-40',concorrentes:['Ortho Center'],tom:'Moderno, jovem.',flags:['ANVISA','Pagamento Google via cartão de crédito','Cliente não preenche planilha comercial nem aprova PDM — padrão nicho dentista'],naofuncinou:['Antes/depois'],sazonalidade:'Jan-Fev/Jul',contrato:'Ativo',nps:4,obs:'Cliente nova. Analista Vinícius gerando relatório de otimização com base no último health check e site. Problema comum com nicho dentista: falta de comunicação, não preenche planilha, não dá retorno.',verba:{'Mar 2025':3200,'Fev 2025':2800,'Jan 2025':2400},logo:'',adAccounts:{meta:'act_ccc'},lojas:[]},
];

// ── GROUPS ───────────────────────────────────────────────────────────────────
let groups = [
  {id:1,name:'Toyota Group',contato:'Desirée Castro — Contato Regional Toyota / Rodrigo Alves — Dir. Marketing',email:'rodrigo@toyota.com.br / (11) 98888-0001',freq:'Semanal (Lexus e Toyotas) + Quinzenal',clientIds:[3,4,5],color:'#d4f060',reunioes:[]},
  {id:2,name:'Automob Group',contato:'Fernanda Costa — Coord. Marketing',email:'fernanda@automob.com.br / (11) 97777-0002',freq:'Mensal',clientIds:[2,6],color:'#fbbf24',reunioes:[]},
  {id:3,name:'Autostar Group',contato:'Isabelly Sabino Rocha — Analista de Marketing Autostar',email:'isabelly.rocha@autostar.com.br / (11) 97211-2504',freq:'Mensal',clientIds:[8,9],color:'#fb923c',reunioes:[]},
];

// ── OTHER DATA ────────────────────────────────────────────────────────────────
let tasks=[
  {id:1,title:'Relatório mensal Toyota T-Drive',cid:3,assign:'Ana',date:addD(2),pri:'high',done:false,trelloStatus:'doing'},
  {id:2,title:'Criativos Meta Ads — Mitsubishi',cid:1,assign:'Pedro',date:addD(-1),pri:'high',done:false,trelloStatus:'todo'},
  {id:3,title:'Subir criativos aprovados — Blindados',cid:6,assign:'Carol',date:addD(1),pri:'high',done:false,trelloStatus:'appr'},
  {id:4,title:'Ajuste segmentação Google — Quality',cid:4,assign:'Renan',date:addD(3),pri:'med',done:false,trelloStatus:'todo'},
  {id:5,title:'Health check semanal T-Service',cid:5,assign:'Renan',date:addD(0),pri:'low',done:false,trelloStatus:'doing'},
];
let briefs=[
  {id:1,cid:3,canal:'Meta Ads',mes:'Mar 2025',campanha:'Lançamento Corolla Cross',analista:'Ana',status:'prod',prazo:addD(3),objetivo:'Test-drive',produto:'Toyota Corolla Cross • Entrada facilitada',cta:'Quero saber mais',periodo:'01/03-31/03/2025',obs:'Seguir brand guide.',ganchos:'"Seu próximo carro pode ser o Corolla"',formatos:['1:1','Story 9:16','4:5'],qtd:'01 versão',createdAt:'10 mar 2025'},
  {id:2,cid:7,canal:'Meta Ads',mes:'Abr 2025',campanha:'Matrículas Abril',analista:'Bianca',status:'draft',prazo:addD(8),objetivo:'Matrículas',produto:'Baby Gym • Turmas bebês 6m-3a',cta:'Garanta a vaga',periodo:'01/04-30/04/2025',obs:'Sem criança sem autorização.',ganchos:'"Seu bebê merece o melhor começo"',formatos:['1:1','Story 9:16'],qtd:'02 versões',createdAt:'hoje'},
];
let upsells=[
  {id:1,cid:3,tipo:'lp',status:'identified',val:4500,urg:'high',desc:'LP dedicada para campanha do Corolla Cross. Timing: abril.',nextStep:'Comercial contata até 28/03',createdAt:'20 mar 2025'},
  {id:2,cid:2,tipo:'teto',status:'identified',val:3000,urg:'med',desc:'Março com bom CPL. Possibilidade de escalar em abril.',nextStep:'Apresentar proposta no health check',createdAt:'22 mar 2025'},
];
let payments=[
  {id:1,cid:3,tipo:'pdm',mes:'Mar 2025',pdmVal:15000,val:14200,venc:addD(5),status:'pending',obs:''},
  {id:2,cid:1,tipo:'boleto',mes:'Mar 2025',pdmVal:8000,val:7800,venc:addD(-2),status:'overdue',obs:''},
];
let feeds={
  3:[{id:1,type:'feedback',text:'Cliente aprovou novo layout de relatório',date:'22 mar 2025',by:'Ana',aiGenerated:false}],
  6:[{id:2,type:'alerta',text:'Volume de leads caiu — campanha pausada por aprovação travada',date:'20 mar 2025',by:'Carol',aiGenerated:false}],
};
let healthChecks={};

// ═══════════════════════════ CONTROLE DE ACESSO ══════════════════════════════
(function() {
  const u = window.__USER__;
  if (!u || u.role === 'admin') return; // admin vê tudo

  // Analista vê apenas seus próprios clientes
  const ownerName = u.ownerName || u.name;
  clients = clients.filter(c => c.owner === ownerName);
  const myClientIds = clients.map(c => c.id);

  // Filtra grupos — só mostra se tiver ao menos 1 cliente do analista
  groups = groups.filter(g => g.clientIds.some(id => myClientIds.includes(id)));

  // Filtra tarefas — só as atribuídas a ele ou de seus clientes
  tasks = tasks.filter(t => t.assign === ownerName || myClientIds.includes(t.cid));

  // Filtra briefs, upsells, pagamentos
  briefs   = briefs.filter(b => myClientIds.includes(b.cid));
  upsells  = upsells.filter(us => myClientIds.includes(us.cid));
  payments = payments.filter(p => myClientIds.includes(p.cid));
})();
// ═════════════════════════════════════════════════════════════════════════════


// ═══════════════════════════ HELPERS ════════════════════════════════════════
function addD(n){const d=new Date();d.setDate(d.getDate()+n);return d.toISOString().split('T')[0];}
function today(){return addD(0);}
function fmtD(s){if(!s)return'';const d=new Date(s+'T00:00:00');if(s===today())return'Hoje';if(s===addD(1))return'Amanhã';if(s===addD(-1))return'Ontem';return d.toLocaleDateString('pt-BR',{day:'2-digit',month:'short'});}
function fmtR(n){return'R$\u00a0'+Number(n||0).toLocaleString('pt-BR');}
function ini(name){return name.split(' ').map(w=>w[0]).join('').substring(0,2).toUpperCase();}
function toast(msg,col=''){const t=document.getElementById('toast');t.textContent=msg;t.style.borderLeftColor=col||'var(--ac)';t.classList.add('show');setTimeout(()=>t.classList.remove('show'),2800);}
function openM(id){document.getElementById(id).classList.add('open');}
function closeM(id){document.getElementById(id).classList.remove('open');}
document.querySelectorAll('.mo').forEach(o=>o.addEventListener('click',e=>{if(e.target===o)o.classList.remove('open');}));

function avHTML(c,sz=36,r=9){
  if(c.logo)return`<div style="width:${sz}px;height:${sz}px;border-radius:${r}px;overflow:hidden;flex-shrink:0;"><img src="${c.logo}" style="width:100%;height:100%;object-fit:cover;"></div>`;
  return`<div class="av" style="width:${sz}px;height:${sz}px;border-radius:${r}px;background:${c.color}20;color:${c.color};font-family:'Syne',sans-serif;font-size:${Math.round(sz*.3)}px;font-weight:700;display:flex;align-items:center;justify-content:center;">${ini(c.name)}</div>`;
}

function frRow(key,val,cid,field){const safe=(String(val||'')).replace(/\\/g,'\\\\').replace(/'/g,"\\'");return`<div class="fr-row"><span class="fk">${key}</span><span class="fv" onclick="editF(${cid},'${field}','${key}','${safe}')">${val||'—'}</span></div>`;}

// ═══════════════════════════ INIT ════════════════════════════════════════════
function init(){
  renderSB();
  renderHome();
  populateSels();
  document.getElementById('nt-dt').value=addD(1);
  document.getElementById('nb-prazo').value=addD(5);
  document.getElementById('nb-mes').value=CUR;
  renderFmtBtns();
  updateBriefTitle();
}

function renderSB(){
  // Build sidebar: groups first, then solo clients
  let html='';
  // Show groups
  groups.forEach(g=>{
    const gClients=clients.filter(c=>g.clientIds.includes(c.id));
    html+=`<div class="gi ${curGid===g.id&&!curCid?'active':''}" onclick="showGroup(${g.id})"><div class="gi-dot" style="background:${g.color}"></div>${g.name}<span style="font-size:16px;color:var(--tx3);margin-left:auto;">${gClients.length}</span></div>`;
    gClients.forEach(c=>{
      const hcol={ok:'var(--te)',warn:'var(--am)',crit:'var(--co)'}[c.health]||'var(--te)';
      html+=`<div class="ci ci-indent ${curCid===c.id?'active':''}" onclick="showClient(${c.id})">
        <div class="av-sm" style="background:${c.color}20;color:${c.color}">${ini(c.name)}</div>
        <span style="flex:1;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">${c.name}</span>
        <div class="ci-hd" style="background:${hcol}"></div>
      </div>`;
    });
  });
  // Solo clients (not in any group)
  const grouped=groups.flatMap(g=>g.clientIds);
  const solo=clients.filter(c=>!grouped.includes(c.id));
  if(solo.length){
    html+=`<div class="nl" style="margin-top:8px;">Avulsos</div>`;
    solo.forEach(c=>{
      const hcol={ok:'var(--te)',warn:'var(--am)',crit:'var(--co)'}[c.health]||'var(--te)';
      html+=`<div class="ci ${curCid===c.id?'active':''}" onclick="showClient(${c.id})">
        <div class="av-sm" style="background:${c.color}20;color:${c.color}">${ini(c.name)}</div>
        <span style="flex:1;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">${c.name}</span>
        <div class="ci-hd" style="background:${hcol}"></div>
      </div>`;
    });
  }
  document.getElementById('sb-cl').innerHTML=html;

  // badges
  const bopen=briefs.filter(b=>b.status!=='done').length;
  const anAlerts=getAlerts().filter(a=>a.type==='crit').length;
  const ab2=document.getElementById('alert-badge');if(ab2){ab2.textContent=anAlerts;ab2.style.display=anAlerts?'':'none';}
  const bb=document.getElementById('brief-badge');if(bb){bb.textContent=bopen;bb.style.display=bopen?'':'none';}
  const uopen=upsells.filter(u=>u.status==='identified'||u.status==='proposal').length;
  const ub=document.getElementById('ups-badge');if(ub){ub.textContent=uopen;ub.style.display=uopen?'':'none';}
}

function populateSels(){
  const opts=clients.map(c=>`<option value="${c.id}">${c.name}</option>`).join('');
  const gOpts=groups.map(g=>`<option value="${g.id}">${g.name}</option>`).join('');
  ['nt-cl','nb-cl','np-cl','nu-cl'].forEach(id=>{const el=document.getElementById(id);if(el){el.innerHTML='<option value="">Selecione</option>'+opts;if(curCid)el.value=curCid;}});
  ['tf-cl','bf-cl'].forEach(id=>{const el=document.getElementById(id);if(el)el.innerHTML='<option value="">Todos</option>'+opts;});
  const upCl=document.getElementById('up-cl');if(upCl)upCl.innerHTML='<option value="">Selecione o cliente</option>'+opts;
  const upGr=document.getElementById('up-grp');if(upGr)upGr.innerHTML='<option value="">Ou selecione um grupo</option>'+gOpts;
  // Group modal checkboxes
  const ngCl=document.getElementById('ng-cl-check');
  if(ngCl)ngCl.innerHTML=clients.map(c=>`<label style="display:flex;align-items:center;gap:8px;cursor:pointer;padding:4px 0;"><input type="checkbox" value="${c.id}" style="accent-color:var(--ac);width:14px;height:14px;"><span style="font-size:16px;">${c.name}</span><span style="font-size:16px;color:var(--tx3);">${c.seg}</span></label>`).join('');
}

// ═══════════════════════════ VIEWS ════════════════════════════════════════════
function showV(name){
  closeSB();
  document.querySelectorAll('.view').forEach(v=>v.classList.remove('active'));
  document.querySelectorAll('.ni').forEach(n=>n.classList.remove('active'));
  document.getElementById('view-'+name).classList.add('active');
  const nv=document.getElementById('nav-'+name);if(nv)nv.classList.add('active');
  curCid=null;curGid=null;renderSB();
  const tt={home:['Painel geral','Visão executiva · Agência ABM'],alerts:['Alertas','Central de alertas e digest semanal'],ia:['Solicitar à IA','Peça qualquer coisa — a IA age diretamente no sistema'],groups:['Grupos de clientes','Reuniões unificadas e transcrições distribuídas'],tasks:['Tarefas','Gestão de demandas'],briefs:['Briefings criativos','Fluxo de criação'],upsell:['Oportunidades de upsell','Expansão de conta'],pace:['Pace monitor','Controle de ritmo de verba'],payments:['Pagamentos','Boletos, PIX e PDM'],invest:['Verba','Teto de investimento por cliente'],upload:['Upload IA','Analise arquivos com IA'],trello:['Trello sync','Sincronização de tarefas']};
  const[t,s]=tt[name]||['',''];
  document.getElementById('tb-t').textContent=t;
  document.getElementById('tb-s').textContent=s||'by Agência ABM';
  const mobT=document.getElementById('mob-title');if(mobT)mobT.textContent=t;
  if(name==='home')renderHome();
  if(name==='alerts')renderAlertsView();
  if(name==='ia'){
    const cSel=document.getElementById('ia-client-sel');
    if(cSel){cSel.innerHTML='<option value="">Todos / sem cliente</option>'+clients.map(c=>`<option value="${c.id}">${c.name}</option>`).join('');}
    renderIAHistory();
  }
    if(name==='groups')renderGroups();
  if(name==='tasks')renderAllTasks();
  if(name==='briefs')renderBriefs();
  if(name==='upsell')renderUpsell();
  if(name==='pace')renderPace();
  if(name==='payments')renderPayments();
  if(name==='invest')renderInvest();
  if(name==='integracoes'){renderTrelloV();const ss=document.getElementById('slack-status');if(ss)ss.textContent=slackWebhook?'Conectado':'Não conectado';}
}

// ═══════════════════════════ HOME ════════════════════════════════════════════
function renderHome(){
  const op=tasks.filter(t=>!t.done);
  document.getElementById('s-cl').textContent=clients.length;
  document.getElementById('s-op').textContent=op.length;
  document.getElementById('s-br').textContent=briefs.filter(b=>b.status!=='done').length;
  document.getElementById('s-up').textContent=upsells.filter(u=>u.status==='identified'||u.status==='proposal').length;
  renderSB();

  const crits=clients.filter(c=>c.health==='crit');
  const warns=clients.filter(c=>c.health==='warn');
  const alertEl=document.getElementById('crit-alert');
  if(crits.length){alertEl.innerHTML=`<div style="padding:12px 16px;background:var(--h-crit-bg);border:1px solid var(--h-crit-bd);border-radius:var(--rl);margin-bottom:16px;display:flex;align-items:center;gap:10px;"><span style="font-size:16px;">🔴</span><div style="flex:1"><strong style="color:var(--co);">${crits.length} crítico(s):</strong> ${crits.map(c=>`<span onclick="showClient(${c.id})" style="cursor:pointer;color:var(--co);text-decoration:underline;">${c.name}</span>`).join(', ')}</div>${warns.length?`<span style="font-size:16px;color:var(--am);">+${warns.length} em atenção</span>`:''}</div>`;}
  else if(warns.length){alertEl.innerHTML=`<div style="padding:10px 16px;background:var(--h-warn-bg);border:1px solid var(--h-warn-bd);border-radius:var(--rl);margin-bottom:16px;"><span>🟡 ${warns.length} em atenção: ${warns.map(c=>`<span onclick="showClient(${c.id})" style="cursor:pointer;text-decoration:underline;">${c.name}</span>`).join(', ')}</span></div>`;}
  else alertEl.innerHTML='';

  document.getElementById('home-grid').innerHTML=clients.map(c=>{
    const ct=tasks.filter(t=>t.cid===c.id&&!t.done);
    const r=c.verba[CUR]||0;
    const pct=c.teto?Math.round(r/c.teto*100):0;
    const vc=pct>100?'var(--co)':pct>85?'var(--am)':'var(--te)';
    const pace=calcPace(c);
    const pcol=pace.alert?'var(--co)':pace.warn?'var(--am)':'var(--te)';
    const hcc=HEALTH_CARD_CSS[c.health]||'h-ok';
    const grp=groups.find(g=>g.clientIds.includes(c.id));
    return`<div class="cc ${hcc}" onclick="showClient(${c.id})">
      <div class="cc-top">${avHTML(c,36,9)}<span class="health-pill ${HEALTH_PILL_CSS[c.health]||'hp-ok'}">${HEALTH_ICONS[c.health]} ${HEALTH_LABELS[c.health]}</span></div>
      <div class="cc-name">${c.name}</div>
      <div class="cc-meta">${c.seg} · ${c.owner}${grp?` · <span style="color:${grp.color}">${grp.name}</span>`:''}</div>
      ${c.healthNote?`<div style="font-size:15px;color:var(--tx3);margin-top:3px;font-style:italic;">${c.healthNote}</div>`:''}
      <div class="vb"><div class="vf" style="width:${Math.min(pct,100)}%;background:${vc}"></div></div>
      <div class="vl"><span>${fmtR(r)} / ${fmtR(c.teto)}</span><span style="color:${vc}">${pct}%</span></div>
      <div class="pace-bar"><div class="pace-fill" style="width:${Math.min(pace.pct,100)}%;background:${pcol}"></div></div>
      <div class="pace-lbl"><span style="color:${pcol}">${pace.label}</span><span style="color:var(--tx3)">${fmtR(pace.daily)}/dia</span></div>
      <div class="cc-ft"><span>${ct.length} tarefa(s)</span>${c.lojas&&c.lojas.length?`<span>${c.lojas.length} loja(s)</span>`:''}</div>
    </div>`;
  }).join('');

  const urg=tasks.filter(t=>!t.done&&(t.date<=addD(2)||t.pri==='high')).sort((a,b)=>a.date.localeCompare(b.date)).slice(0,5);
  document.getElementById('urg-list').innerHTML=urg.length?urg.map(renderTR).join(''):`<div class="empty"><div style="font-size:18px;">✓</div><div style="font-size:16px;">Nada urgente</div></div>`;
}

// ═══════════════════════════ GROUPS ══════════════════════════════════════════
function renderGroups(){
  const el=document.getElementById('groups-list');if(!el)return;
  el.innerHTML=groups.length?groups.map(g=>{
    const gClients=clients.filter(c=>g.clientIds.includes(c.id));
    const totalTeto=gClients.reduce((s,c)=>s+c.teto,0);
    const totalGasto=gClients.reduce((s,c)=>s+(c.verba[CUR]||0),0);
    const totalLeads=gClients.reduce((s,c)=>s+simData(c).leads,0);
    const crit=gClients.filter(c=>c.health==='crit').length;
    return`<div class="gc" onclick="showGroup(${g.id})">
      <div class="gc-header">
        <div><div class="gc-title">${g.name}</div><div style="font-size:15px;color:var(--tx3);margin-top:2px;">${g.contato} · ${g.freq}</div></div>
        <div style="display:flex;align-items:center;gap:8px;">
          ${crit?`<span style="font-size:15px;padding:2px 8px;border-radius:5px;background:var(--h-crit-bg);color:var(--co);font-weight:600;">🔴 ${crit} crítico(s)</span>`:''}
          <span class="gc-badge">${gClients.length} contas</span>
        </div>
      </div>
      <div class="gc-clients">${gClients.map(c=>`<div class="gc-cl-chip"><div style="width:14px;height:14px;border-radius:4px;background:${c.color}20;color:${c.color};font-size:7px;font-weight:700;display:flex;align-items:center;justify-content:center;">${ini(c.name)}</div>${c.name.split(' ')[0]}</div>`).join('')}</div>
      <div class="gc-stats">
        <div class="gc-stat"><div class="gc-stat-v" style="color:var(--ac);">${fmtR(totalTeto)}</div><div class="gc-stat-l">Teto total</div></div>
        <div class="gc-stat"><div class="gc-stat-v" style="color:var(--te);">${fmtR(totalGasto)}</div><div class="gc-stat-l">Gasto mês</div></div>
        <div class="gc-stat"><div class="gc-stat-v">${totalLeads}</div><div class="gc-stat-l">Leads</div></div>
        <div class="gc-stat"><div class="gc-stat-v" style="font-size:15px;">${g.reunioes.length} reunião(ões)</div><div class="gc-stat-l">Registradas</div></div>
      </div>
    </div>`;
  }).join(''):`<div class="empty"><div style="font-size:22px;margin-bottom:8px;">⬡</div><div style="font-size:15px;color:var(--tx2);">Nenhum grupo criado</div></div>`;
}

function showGroup(gid){
  closeSB();
  curGid=gid;curCid=null;
  const g=groups.find(x=>x.id===gid);if(!g)return;
  document.querySelectorAll('.view').forEach(v=>v.classList.remove('active'));
  document.getElementById('view-group-detail').classList.add('active');
  document.getElementById('tb-t').textContent=g.name;
  document.getElementById('tb-s').textContent=g.contato+' · '+g.freq;
  renderSB();
  const gClients=clients.filter(c=>g.clientIds.includes(c.id));
  document.getElementById('gd-header').innerHTML=`
    <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;">
      <div style="display:flex;align-items:center;gap:12px;">
        <div style="width:42px;height:42px;border-radius:11px;background:${g.color}20;display:flex;align-items:center;justify-content:center;font-size:18px;">⬡</div>
        <div><div style="font-family:'Syne',sans-serif;font-size:17px;font-weight:700;">${g.name}</div><div style="font-size:15px;color:var(--tx3);">${g.contato} · ${g.email}</div></div>
      </div>
      <div style="display:flex;gap:7px;">
        <button class="btn bg bs" onclick="swGT(2)">↑ Upload transcrição</button>
        <button class="btn bp bs" onclick="swGT(1)">+ Registrar reunião</button>
      </div>
    </div>`;
  curGTab=0;
  document.querySelectorAll('#gd-tabs .tab').forEach((t,i)=>t.classList.toggle('active',i===0));
  document.querySelectorAll('#view-group-detail .tc').forEach((t,i)=>t.classList.toggle('active',i===0));
  renderGroupTabs(gid);
}

function swGT(i){
  curGTab=i;
  document.querySelectorAll('#gd-tabs .tab').forEach((t,j)=>t.classList.toggle('active',j===i));
  document.querySelectorAll('#view-group-detail .tc').forEach((t,j)=>t.classList.toggle('active',j===i));
}

function renderGroupTabs(gid){
  const g=groups.find(x=>x.id===gid);if(!g)return;
  const gClients=clients.filter(c=>g.clientIds.includes(c.id));

  // Tab 0: Visão geral
  document.getElementById('gtc-0').innerHTML=`
    <div style="display:grid;grid-template-columns:repeat(${gClients.length},1fr);gap:10px;margin-bottom:18px;">
      ${gClients.map(c=>{
        const r=c.verba[CUR]||0;const pct=c.teto?Math.round(r/c.teto*100):0;
        const sim=simData(c);const vc=pct>100?'var(--co)':pct>85?'var(--am)':'var(--te)';
        return`<div style="background:var(--bg2);border:1px solid ${HEALTH_ICONS[c.health]==='🔴'?'var(--h-crit-bd)':HEALTH_ICONS[c.health]==='🟡'?'var(--h-warn-bd)':'var(--b1)'};border-radius:var(--rl);padding:14px;cursor:pointer;" onclick="showClient(${c.id})">
          <div style="display:flex;align-items:center;gap:8px;margin-bottom:10px;">${avHTML(c,28,7)}<div><div style="font-size:16px;font-weight:600;">${c.name}</div><span class="health-pill ${HEALTH_PILL_CSS[c.health]}" style="font-size:16px;">${HEALTH_ICONS[c.health]} ${HEALTH_LABELS[c.health]}</span></div></div>
          <div style="display:grid;grid-template-columns:1fr 1fr;gap:6px;">
            <div style="background:var(--bg3);padding:7px;border-radius:7px;"><div style="font-size:16px;color:var(--tx3);">LEADS</div><div style="font-size:16px;font-weight:700;color:var(--te);">${sim.leads}</div></div>
            <div style="background:var(--bg3);padding:7px;border-radius:7px;"><div style="font-size:16px;color:var(--tx3);">CPL</div><div style="font-size:16px;font-weight:700;color:var(--am);">${fmtR(sim.cpl)}</div></div>
            <div style="background:var(--bg3);padding:7px;border-radius:7px;"><div style="font-size:16px;color:var(--tx3);">GASTO</div><div style="font-size:16px;font-weight:700;color:${vc};">${fmtR(r)}</div></div>
            <div style="background:var(--bg3);padding:7px;border-radius:7px;"><div style="font-size:16px;color:var(--tx3);">DO TETO</div><div style="font-size:16px;font-weight:700;color:${vc};">${pct}%</div></div>
          </div>
          ${c.lojas&&c.lojas.length?`<div style="margin-top:8px;font-size:16px;color:var(--tx3);">${c.lojas.length} loja(s)</div>`:''}
        </div>`;
      }).join('')}
    </div>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
      <div style="background:var(--bg2);border:1px solid var(--b1);border-radius:var(--rl);padding:16px;">
        <div class="fs-t">Tarefas do grupo</div>
        <div class="tl">${tasks.filter(t=>!t.done&&g.clientIds.includes(t.cid)).slice(0,4).map(renderTR).join('')||'<div class="empty" style="padding:12px;font-size:16px;">Sem tarefas abertas</div>'}</div>
      </div>
      <div style="background:var(--bg2);border:1px solid var(--b1);border-radius:var(--rl);padding:16px;">
        <div class="fs-t">Briefings em andamento</div>
        ${briefs.filter(b=>g.clientIds.includes(b.cid)&&b.status!=='done').map(b=>`<div style="display:flex;align-items:center;justify-content:space-between;padding:6px 0;border-bottom:1px solid var(--b1);font-size:16px;cursor:pointer;" onclick="showClient(${b.cid})"><span>${clients.find(c=>c.id===b.cid)?.name.split(' ')[0]} — ${b.campanha}</span><span class="brief-status ${BRIEF_STATUS_CSS[b.status]}">${BRIEF_STATUS_LABELS[b.status]}</span></div>`).join('')||'<div class="empty" style="padding:12px;font-size:16px;">Sem briefings</div>'}
      </div>
    </div>`;

  // Tab 1: Reunião
  document.getElementById('gtc-1').innerHTML=`
    <div style="background:var(--bg2);border:1px solid var(--b1);border-radius:var(--rl);padding:18px;margin-bottom:14px;">
      <div class="sh-t" style="margin-bottom:12px;">Registrar reunião do grupo</div>
      <div class="frow" style="margin-bottom:10px;">
        <div><label class="fl">Data</label><input class="fi" type="date" id="gr-dt" value="${today()}"></div>
        <div><label class="fl">Tipo</label><select class="fsel" id="gr-tipo"><option>Reunião de alinhamento</option><option>Apresentação de resultados</option><option>Briefing de campanha</option><option>Revisão estratégica</option></select></div>
      </div>
      <div style="margin-bottom:10px;"><label class="fl">Resumo da reunião</label><textarea class="fta2" id="gr-resumo" placeholder="Ex: Apresentamos resultados de março para as 3 contas. CPL do T-Drive abaixo da meta — decisão de aumentar criativos. Quality pediu foco em modelos acima de 60k." style="min-height:80px;"></textarea></div>
      <div style="margin-bottom:10px;"><label class="fl">Alinhamentos por conta</label>
        <div id="gr-aligns">${gClients.map(c=>`<div style="margin-bottom:8px;"><label class="fl" style="color:${c.color};">${c.name}</label><input class="fi" id="gra-${c.id}" placeholder="Ex: Aprovado criativos novos — 2 versões até 30/03"></div>`).join('')}
      </div>
      <div style="margin-bottom:10px;"><label class="fl">Próximas ações</label><textarea class="fta2" id="gr-actions" placeholder="• Ana — criar criativos T-Drive até 30/03&#10;• Pedro — ajuste segmentação Quality até 28/03&#10;• Renan — subir campanha T-Service na quarta" style="min-height:80px;"></textarea></div>
      <button class="btn bp" onclick="saveGroupMeeting(${gid})">Salvar reunião + gerar tarefas →</button>
    </div>
    <div class="sh-t" style="margin-bottom:10px;">Histórico de reuniões</div>
    ${g.reunioes.length?g.reunioes.slice(0,5).map(r=>`<div style="background:var(--bg2);border:1px solid var(--b1);border-radius:var(--rl);padding:14px;margin-bottom:8px;"><div style="display:flex;justify-content:space-between;margin-bottom:6px;"><div style="font-size:16px;font-weight:600;">${r.tipo} · ${fmtD(r.data)}</div></div><div style="font-size:16px;color:var(--tx2);line-height:1.6;">${r.resumo}</div></div>`).join(''):'<div class="empty"><div style="font-size:18px;margin-bottom:6px;">📝</div><div style="font-size:16px;">Nenhuma reunião registrada ainda</div></div>'}`;

  // Tab 2: Upload transcrição
  document.getElementById('gtc-2').innerHTML=`
    <div style="background:rgba(251,191,36,.06);border:1px solid rgba(251,191,36,.18);border-radius:var(--rl);padding:14px;margin-bottom:16px;">
      <div style="font-size:15px;font-weight:600;color:var(--am);margin-bottom:4px;">⬡ Upload de transcrição de reunião do grupo</div>
      <div style="font-size:16px;color:var(--tx2);">A IA lê a transcrição e distribui automaticamente tarefas, decisões e feed items para cada conta do grupo (${gClients.map(c=>c.name).join(', ')}).</div>
    </div>
    <div class="upz" id="gupz" onclick="document.getElementById('gup-f').click()" style="margin-bottom:12px;">
      <div style="font-size:22px;margin-bottom:6px;">📝</div>
      <div style="font-size:14.5px;font-weight:500;margin-bottom:3px;">Cole ou arraste a transcrição</div>
      <div style="font-size:15px;color:var(--tx3);">.txt ou cole o texto abaixo</div>
      <input type="file" id="gup-f" accept=".txt,.pdf,.docx" style="position:absolute;inset:0;opacity:0;cursor:pointer;" onchange="loadGroupTranscript(event,${gid})">
    </div>
    <textarea class="fta2" id="gup-text" placeholder="Cole aqui a transcrição da reunião..." style="min-height:140px;margin-bottom:10px;"></textarea>
    <button class="btn bp" style="width:100%;justify-content:center;" onclick="analyzeGroupTranscript(${gid})">Distribuir por cliente com IA →</button>
    <div id="gup-res-${gid}" style="margin-top:14px;"></div>`;

  // Tab 3: Tarefas
  const gTasks=tasks.filter(t=>g.clientIds.includes(t.cid));
  document.getElementById('gtc-3').innerHTML=`
    <div style="display:flex;justify-content:flex-end;margin-bottom:10px;"><button class="btn bp bs" onclick="openM('m-nt')">+ Nova tarefa</button></div>
    <div class="tl">${gTasks.length?gTasks.map(renderTR).join(''):'<div class="empty"><div>Sem tarefas</div></div>'}`;

  // Tab 4: Atualizações do grupo
  const allFeeds=gClients.flatMap(c=>(feeds[c.id]||[]).map(f=>({...f,clientName:c.name,clientColor:c.color}))).sort((a,b)=>b.id-a.id).slice(0,20);
  document.getElementById('gtc-4').innerHTML=allFeeds.length?allFeeds.map(f=>{const ft=feedTypes.find(x=>x.id===f.type)||{color:'var(--tx3)',label:f.type};return`<div class="feed-item"><div class="fdot" style="background:${ft.color}"></div><div style="flex:1"><div style="display:flex;gap:5px;align-items:center;margin-bottom:2px;"><span class="ft-lbl" style="color:${ft.color}">${ft.label}</span><span style="font-size:16px;padding:1px 6px;border-radius:4px;background:${f.clientColor}15;color:${f.clientColor};">${f.clientName}</span></div><div class="ftext">${f.text}</div><div class="fdate">${f.date}</div></div></div>`;}).join(''):'<div class="empty"><div>Feed vazio</div></div>';
}

async function saveGroupMeeting(gid){
  const g=groups.find(x=>x.id===gid);if(!g)return;
  const gClients=clients.filter(c=>g.clientIds.includes(c.id));
  const reuniao={data:document.getElementById('gr-dt').value,tipo:document.getElementById('gr-tipo').value,resumo:document.getElementById('gr-resumo').value.trim()};
  if(!reuniao.resumo){toast('Digite o resumo');return;}
  g.reunioes.unshift(reuniao);
  // Add to each client's feed
  gClients.forEach(c=>{
    if(!feeds[c.id])feeds[c.id]=[];
    const align=document.getElementById('gra-'+c.id)?.value.trim();
    feeds[c.id].unshift({id:nextIds.f++,type:'reunião',text:`[${g.name}] ${reuniao.tipo} · ${align||reuniao.resumo.substring(0,80)}`,date:fmtD(reuniao.data),by:'Sistema',aiGenerated:false});
  });
  // Parse actions into tasks
  const actions=document.getElementById('gr-actions').value.trim().split('\n').filter(l=>l.trim());
  let tc=0;
  actions.forEach(a=>{
    const ln=a.replace(/^[•\-\*]\s*/,'');
    const assigns=['Ana','Pedro','Carol','Renan','Bianca'];
    const assignee=assigns.find(n=>ln.includes(n))||gClients[0]?.owner||'Ana';
    const cidMatch=gClients.find(c=>ln.toLowerCase().includes(c.name.toLowerCase().split(' ')[0]));
    tasks.push({id:nextIds.t++,title:ln,cid:cidMatch?.id||gClients[0]?.id,assign:assignee,date:addD(5),pri:'med',done:false,trelloStatus:'todo'});tc++;
  });
  toast(`✓ Reunião salva + ${tc} tarefa(s) criada(s)`);
  renderGroupTabs(gid);renderHome();renderSB();
}

async function loadGroupTranscript(e,gid){
  const file=e.target.files[0];if(!file)return;
  const reader=new FileReader();reader.onload=ev=>{document.getElementById('gup-text').value=ev.target.result;};reader.readAsText(file);
}

async function analyzeGroupTranscript(gid){
  const g=groups.find(x=>x.id===gid);if(!g)return;
  const text=document.getElementById('gup-text').value.trim();if(!text){toast('Cole a transcrição primeiro');return;}
  const gClients=clients.filter(c=>g.clientIds.includes(c.id));
  const resEl=document.getElementById('gup-res-'+gid);
  resEl.innerHTML=`<div class="aibox"><div class="lbar"></div><div style="font-size:16px;color:var(--tx3);">Analisando transcrição e distribuindo por cliente...</div></div>`;
  try{
    const resp=await fetch('https://api.anthropic.com/v1/messages',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({model:'claude-sonnet-4-20250514',max_tokens:1500,messages:[{role:'user',content:`Analise esta transcrição de reunião do grupo "${g.name}" que inclui as contas: ${gClients.map(c=>c.name).join(', ')}.

Distribua os itens para cada conta. Responda APENAS em JSON:
{
  "resumo_geral": "resumo em 2 frases",
  "por_cliente": [
    {
      "clienteNome": "nome exato",
      "tarefas": [{"titulo":"...","responsavel":"Ana|Pedro|Carol|Renan|Bianca","dias":3,"prioridade":"high|med|low"}],
      "decisoes": ["..."],
      "feedItems": [{"type":"pedido|decisão|resultado|reunião|alerta","text":"..."}]
    }
  ]
}

Transcrição:
${text.substring(0,4000)}`}]})});
    const data=await resp.json();
    let result;
    try{result=JSON.parse(data.content[0].text.replace(/```json|```/g,'').trim());}
    catch(e){
      result={resumo_geral:'Transcrição processada.',por_cliente:gClients.map(c=>({clienteNome:c.name,tarefas:[],decisoes:[],feedItems:[{type:'reunião',text:'Reunião do grupo registrada.'}]}))};
    }
    renderGroupTranscriptResult(result,gid,resEl);
  }catch(e){
    // fallback
    const fallback={resumo_geral:'Transcrição processada pela IA.',por_cliente:gClients.map(c=>({clienteNome:c.name,tarefas:[{titulo:`Acompanhar pendências — ${c.name}`,responsavel:c.owner,dias:3,prioridade:'med'}],decisoes:[],feedItems:[{type:'reunião',text:`[${g.name}] Reunião registrada via transcrição.`}]}))};
    renderGroupTranscriptResult(fallback,gid,resEl);
  }
}

function renderGroupTranscriptResult(result,gid,el){
  window._lastGrpResult=result;
  const g=groups.find(x=>x.id===gid);
  const gClients=clients.filter(c=>g.clientIds.includes(c.id));
  let totalT=0,totalF=0;
  (result.por_cliente||[]).forEach(pc=>{totalT+=(pc.tarefas||[]).length;totalF+=(pc.feedItems||[]).length;});
  el.innerHTML=`<div class="aibox"><div class="aihdr"><div class="aidot"></div>IA · Resultado da transcrição</div>
    <div style="font-size:16px;color:var(--tx2);margin-bottom:12px;padding-bottom:10px;border-bottom:1px solid var(--b1);">${result.resumo_geral}</div>
    ${(result.por_cliente||[]).map(pc=>{
      const c=gClients.find(x=>x.name===pc.clienteNome)||gClients[0];
      return`<div style="background:var(--bg3);border-radius:9px;padding:12px;margin-bottom:8px;border-left:3px solid ${c?.color||'var(--ac)'};">
        <div style="font-size:16px;font-weight:600;color:${c?.color||'var(--ac)'};margin-bottom:8px;">${pc.clienteNome}</div>
        ${(pc.tarefas||[]).map(t=>`<div style="font-size:16px;color:var(--tx2);padding:4px 0;">◻ ${t.titulo} · ${t.responsavel} · ${t.dias}d</div>`).join('')}
        ${(pc.decisoes||[]).map(d=>`<div style="font-size:16px;color:var(--am);padding:4px 0;">→ ${d}</div>`).join('')}
        ${(pc.feedItems||[]).map(f=>`<div style="font-size:16px;color:var(--tx3);padding:4px 0;">[${f.type}] ${f.text}</div>`).join('')}
      </div>`;
    }).join('')}
    <div style="margin-top:10px;padding-top:10px;border-top:1px solid var(--b1);display:flex;gap:7px;">
      <button class="btn bp bs" onclick="importGroupTranscript(window._lastGrpResult,${gid})">Importar tudo (${totalT} tarefas, ${totalF} feeds) →</button>
      <button class="btn bg bs" onclick="this.closest('.aibox').parentElement.innerHTML=''">Descartar</button>
    </div>
  </div>`;
}

function importGroupTranscript(result,gid){
  if(typeof result==='string')result=JSON.parse(result);
  const g=groups.find(x=>x.id===gid);
  const gClients=clients.filter(c=>g.clientIds.includes(c.id));
  let tc=0,fc=0;
  (result.por_cliente||[]).forEach(pc=>{
    const c=gClients.find(x=>x.name===pc.clienteNome)||gClients[0];if(!c)return;
    if(!feeds[c.id])feeds[c.id]=[];
    (pc.tarefas||[]).forEach(t=>{tasks.push({id:nextIds.t++,title:t.titulo,cid:c.id,assign:t.responsavel,date:addD(t.dias),pri:t.prioridade,done:false,trelloStatus:'todo'});tc++;});
    (pc.decisoes||[]).forEach(d=>feeds[c.id].unshift({id:nextIds.f++,type:'decisão',text:d,date:new Date().toLocaleDateString('pt-BR'),by:'IA',aiGenerated:true}));
    (pc.feedItems||[]).forEach(f=>{feeds[c.id].unshift({id:nextIds.f++,type:f.type,text:f.text,date:new Date().toLocaleDateString('pt-BR'),by:'IA',aiGenerated:true});fc++;});
  });
  renderHome();renderSB();
  toast(`✓ ${tc} tarefas e ${fc} feeds distribuídos`);
  setTimeout(()=>renderGroupTabs(gid),100);
}

// ═══════════════════════════ CLIENT VIEW ═════════════════════════════════════
function showClient(id){
  closeSB();
  curCid=id;curGid=null;
  const c=clients.find(x=>x.id===id);if(!c)return;
  document.querySelectorAll('.view').forEach(v=>v.classList.remove('active'));
  document.getElementById('view-client').classList.add('active');
  document.getElementById('tb-t').textContent=c.name;
  document.getElementById('tb-s').textContent=c.seg+' · '+c.owner;
  const mobT=document.getElementById('mob-title');if(mobT)mobT.textContent=c.name;
  renderSB();
  const grp=groups.find(g=>g.clientIds.includes(id));
  document.getElementById('cl-hdr').innerHTML=`
    <div style="cursor:pointer;" onclick="editLogo(${id})">${avHTML(c,48,13)}</div>
    <div style="flex:1"><div style="font-family:'Syne',sans-serif;font-size:18px;font-weight:700;">${c.name}</div>
    <div style="font-size:15px;color:var(--tx3);">${c.seg} · ${c.owner} · desde ${c.inicio}${grp?` · <span style="color:${grp.color};cursor:pointer;" onclick="showGroup(${grp.id})">${grp.name}</span>`:''}</div></div>
    <button class="btn bg bs" onclick="openHealthModal(${id})">◈ Status</button>
    <button class="btn bg bs" onclick="openM('m-nt')">+ Tarefa</button>
    <button class="btn bg bs" onclick="openBriefModal(${id})">+ Brief</button>
    <button class="btn bp bs" onclick="openM('m-nu');setTimeout(()=>document.getElementById('nu-cl').value=${id},50)">↑ Upsell</button>
    <button class="btn bg bs" onclick="openPresentMode(${id})" title="Modo apresentação">▶</button>
    <button class="btn bg bs" onclick="exportClientPDF(${id})" title="Exportar relatório PDF">📄</button>`;
  const hbnr=document.getElementById('cl-health-banner');
  const hbc=HEALTH_BANNER_CSS[c.health]||'hb-ok';
  hbnr.innerHTML=`<div class="health-banner ${hbc}"><span style="font-size:18px;">${HEALTH_ICONS[c.health]||'🟢'}</span><div style="flex:1"><strong>${HEALTH_LABELS[c.health]||'Saudável'}</strong>${c.healthNote?' — '+c.healthNote:''}</div>${c.healthPlan?`<div style="font-size:15px;opacity:.8;margin-top:2px;">Plano: ${c.healthPlan}</div>`:''}<button class="btn bg bs" onclick="openHealthModal(${id})" style="font-size:15px;">✎</button></div>`;
  curTab=0;
  document.querySelectorAll('#cl-tabs .tab').forEach((t,i)=>t.classList.toggle('active',i===0));
  document.querySelectorAll('#view-client .tc').forEach((t,i)=>t.classList.toggle('active',i===0));
  renderClientTabs(id);
}

function swT(i){
  curTab=i;
  document.querySelectorAll('#cl-tabs .tab').forEach((t,j)=>t.classList.toggle('active',j===i));
  document.querySelectorAll('#view-client .tc').forEach((t,j)=>t.classList.toggle('active',j===i));
}

function renderClientTabs(id){
  const c=clients.find(x=>x.id===id);if(!c)return;
  const sim=simData(c);
  const r=c.verba[CUR]||0;
  const pct=c.teto?Math.round(r/c.teto*100):0;
  const vc=pct>100?'var(--co)':pct>85?'var(--am)':'var(--te)';
  const pace=calcPace(c);
  const pcol=pace.alert?'var(--co)':pace.warn?'var(--am)':'var(--te)';
  const ct=tasks.filter(t=>t.cid===id);
  const cf=feeds[id]||[];
  const safeS=s=>(s||'').replace(/\\/g,'\\\\').replace(/'/g,"\\'").replace(/"/g,'&quot;');

  // ── TAB 0: Dashboard ────────────────────────────────────────────────────
  const opT=ct.filter(t=>!t.done);
  const cBriefs=briefs.filter(b=>b.cid===id&&b.status!=='done');
  const cUpsells=upsells.filter(u=>u.cid===id&&(u.status==='identified'||u.status==='proposal'));
  // Lead quality last week
  const lqData=perfData[id]||{};
  const lqWeeks=Object.keys(lqData).sort().reverse();
  const lqLast=lqWeeks[0]?lqData[lqWeeks[0]]:null;
  const lqP=lqLast?lqLast.reduce((s,r)=>s+r.plat,0):0;
  const lqV=lqLast?lqLast.reduce((s,r)=>s+r.validos,0):0;
  const lqPct=lqP?Math.round(lqV/lqP*100):null;

  document.getElementById('tc-0').innerHTML=`
    <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:10px;margin-bottom:14px;">
      <div class="sc"><div class="sc-l">Leads ${CUR}</div><div class="sc-v" style="color:var(--te)">${sim.leads}</div><div class="sc-s">estimado</div></div>
      <div class="sc"><div class="sc-l">CPL médio</div><div class="sc-v" style="color:var(--am);font-size:18px;">${fmtR(sim.cpl)}</div><div class="sc-s">meta ${fmtR(sim.cplMeta)}</div></div>
      <div class="sc"><div class="sc-l">Verba</div><div class="sc-v" style="color:${vc};font-size:18px;">${fmtR(r)}</div><div class="sc-s">${pct}% do teto (${fmtR(c.teto)})</div></div>
      <div class="sc"><div class="sc-l">Pace</div><div class="sc-v" style="color:${pcol};font-size:16px;">${pace.label}</div><div class="sc-s">proj. ${fmtR(pace.projected)}</div></div>
    </div>
    ${pace.alert?`<div style="padding:9px 14px;background:rgba(255,107,91,.08);border:1px solid rgba(255,107,91,.2);border-radius:var(--rl);margin-bottom:12px;font-size:16px;color:var(--co);">⚠️ Pace acelerado — projeção ${fmtR(pace.projected)} vs teto ${fmtR(c.teto)}</div>`:''}
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:12px;">
      <div class="fs">
        <div class="fs-t">Canais — performance estimada</div>
        ${c.canais.map(ch=>{const d=sim.chs[ch]||{};return`<div style="display:flex;align-items:center;justify-content:space-between;padding:6px 0;border-bottom:1px solid var(--b1);font-size:16px;"><span style="font-weight:500;color:var(--tx2);">${ch}</span><div style="display:flex;gap:12px;"><span>${fmtR(d.spend||0)}</span><span style="font-weight:600;">${d.leads||0}L</span><span style="color:var(--am);">${fmtR(d.cpl||0)}/L</span></div></div>`;}).join('')}
        ${lqPct!==null?`<div style="margin-top:10px;padding:8px 10px;background:${lqPct<50?'rgba(255,107,91,.08)':'rgba(77,217,172,.06)'};border-radius:8px;font-size:16px;display:flex;justify-content:space-between;align-items:center;"><span style="color:var(--tx3);">Lead quality (${getWeekLabel(lqWeeks[0])})</span><span style="font-weight:700;color:${lqPct<50?'var(--co)':lqPct<70?'var(--am)':'var(--te)'};">${lqPct}% válidos</span></div>`:''}
        <button class="btn bg bs" style="margin-top:8px;font-size:16px;" onclick="openLQModal(${id})">+ Registrar qualidade de lead</button>
      </div>
      <div class="fs">
        <div class="fs-t">Situação atual</div>
        <div style="display:flex;flex-direction:column;gap:5px;margin-bottom:10px;">
          ${opT.slice(0,3).map(t=>`<div style="font-size:16px;color:var(--tx2);padding:4px 8px;background:var(--bg3);border-radius:6px;">◻ ${t.title}</div>`).join('')||'<div style="font-size:16px;color:var(--tx3);">Sem tarefas abertas ✓</div>'}
        </div>
        ${cBriefs.length?`<div style="border-top:1px solid var(--b1);padding-top:8px;"><div class="fs-t" style="margin-bottom:5px;">Briefings em andamento</div>${cBriefs.slice(0,2).map(b=>`<div style="font-size:15px;padding:3px 0;border-bottom:1px solid var(--b1);display:flex;justify-content:space-between;"><span style="color:var(--tx2);overflow:hidden;text-overflow:ellipsis;white-space:nowrap;max-width:160px;">${b.campanha}</span><span class="brief-status ${BRIEF_STATUS_CSS[b.status]}" style="font-size:16px;">${BRIEF_STATUS_LABELS[b.status]}</span></div>`).join('')}</div>`:''}
        ${cUpsells.length?`<div style="border-top:1px solid var(--b1);padding-top:8px;margin-top:5px;"><div style="font-size:16px;color:var(--te);">↑ ${cUpsells.length} upsell(s) identificado(s) — ${fmtR(cUpsells.reduce((s,u)=>s+u.val,0))}</div></div>`:''}
      </div>
    </div>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:12px;">

      <div class="fs">
        <div class="fs-t">Feed recente</div>
        ${cf.slice(0,3).map(renderFeedItem).join('')||'<div style="font-size:16px;color:var(--tx3);padding:8px 0;">Nenhum registro ainda</div>'}
        <button class="btn bg bs" style="margin-top:8px;" onclick="swT(3)">Ver feed completo →</button>
      </div>
    </div>
    <div style="display:flex;gap:8px;">
      <button class="btn bg bs" onclick="openRPModal(${id})">📈 Registrar performance real</button>
      <button class="btn bp bs" onclick="openPresentMode(${id})">▶ Modo apresentação</button>
    </div>`;

  // ── TAB 1: Ficha ─────────────────────────────────────────────────────────
  document.getElementById('tc-1').innerHTML=`<div class="fg2">
    <div class="fs"><div class="fs-t">Identidade</div>
      ${frRow('Segmento',c.seg,id,'seg')}
      ${frRow('Início',c.inicio,id,'inicio')}
      ${frRow('Contrato',c.contrato||'Ativo',id,'contrato')}
    </div>
    <div class="fs"><div class="fs-t">Financeiro</div>
      ${frRow('Teto mensal',fmtR(c.teto),id,'teto')}
      ${frRow('Forma pgto',c.pgto,id,'pgto')}
      ${frRow('Detalhe pgto',c.pgtoD||'—',id,'pgtoD')}
    </div>
    <div class="fs"><div class="fs-t">Status por plataforma</div>
      ${c.canais.map(ch=>{
        const stKey='pStatus_'+ch.replace(/\s/g,'_');
        const st=c[stKey]||'ativo';
        const stColors={ativo:'var(--te)',pausado:'var(--am)',suspenso:'var(--co)',em_revisao:'var(--pu)'};
        const stLabels={ativo:'Ativo',pausado:'Pausado',suspenso:'Suspenso',em_revisao:'Em revisão'};
        return`<div class="fr-row"><span class="fk">${ch}</span>
          <select style="background:${stColors[st]}18;color:${stColors[st]};border:1px solid ${stColors[st]}40;border-radius:6px;padding:3px 8px;font-size:15px;font-weight:600;cursor:pointer;font-family:'DM Sans',sans-serif;"
            onchange="setPlatStatus(${id},'${ch}',this.value)">
            <option value="ativo" ${st==='ativo'?'selected':''}>✓ Ativo</option>
            <option value="pausado" ${st==='pausado'?'selected':''}>⏸ Pausado</option>
            <option value="em_revisao" ${st==='em_revisao'?'selected':''}>🔍 Em revisão</option>
            <option value="suspenso" ${st==='suspenso'?'selected':''}>✕ Suspenso</option>
          </select>
        </div>`;
      }).join('')}
    </div>
    <div class="fs"><div class="fs-t">Estratégia</div>
      ${frRow('Público',c.publico,id,'publico')}
      <div style="margin-top:6px;"><div class="fs-t">Canais</div>
        <div style="display:flex;flex-wrap:wrap;gap:4px;">${c.canais.map(ch=>`<span style="padding:2px 8px;background:var(--bg4);border-radius:5px;font-size:15px;">${ch}</span>`).join('')}</div>
      </div>
    </div>
    <div class="fs"><div class="fs-t">Tom de comunicação</div>
      <div style="font-size:13px;color:var(--tx2);line-height:1.6;cursor:pointer;padding:8px;background:var(--bg3);border-radius:8px;" onclick="editF(${id},'tom','Tom','${safeS(c.tom)}')">${c.tom||'—'}</div>
    </div>
    <div class="fs"><div class="fs-t">Interesses e perfil do público</div>
      <div style="font-size:13px;color:var(--tx2);line-height:1.6;cursor:pointer;padding:8px;background:var(--bg3);border-radius:8px;min-height:50px;" onclick="editF(${id},'interesses','Interesses e perfil','${safeS(c.interesses)}')">${c.interesses||'<span style=\"color:var(--tx3)\">Clique para preencher interesses e perfil do público</span>'}</div>
    </div>
    <div class="fs"><div class="fs-t">Local de atuação</div>
      <div style="font-size:13px;color:var(--tx2);line-height:1.6;cursor:pointer;padding:8px;background:var(--bg3);border-radius:8px;min-height:50px;" onclick="editF(${id},'localAtuacao','Local de atuação','${safeS(c.localAtuacao)}')">${c.localAtuacao||'<span style=\"color:var(--tx3)\">Clique para preencher — ex: Grande SP, raio 15km por loja, Zona Leste</span>'}</div>
    </div>
    <div class="fs"><div class="fs-t">🚩 Red flags</div>
      ${c.flags.map((f,i)=>`<div class="flag"><div style="width:5px;height:5px;border-radius:50%;background:var(--co);flex-shrink:0;margin-top:3px;"></div><span style="flex:1">${f}</span><span style="margin-left:8px;cursor:pointer;color:var(--tx3);font-size:16px;" onclick="editLI(${id},'flags',${i},'${safeS(f)}')">✎</span></div>`).join('')}
      <button class="btn bg bs" style="margin-top:5px;" onclick="addLI(${id},'flags')">+ Add</button>
    </div>
    <div class="fs"><div class="fs-t">⚠️ Não funcionou</div>
      ${c.naofuncinou.map((f,i)=>`<div class="nofun"><div style="width:5px;height:5px;border-radius:50%;background:var(--am);flex-shrink:0;margin-top:3px;"></div><span style="flex:1">${f}</span><span style="margin-left:8px;cursor:pointer;color:var(--tx3);font-size:16px;" onclick="editLI(${id},'naofuncinou',${i},'${safeS(f)}')">✎</span></div>`).join('')}
      <button class="btn bg bs" style="margin-top:5px;" onclick="addLI(${id},'naofuncinou')">+ Add</button>
    </div>
    <div class="fs full"><div class="fs-t">Observações</div>
      <div style="font-size:14.5px;color:var(--tx2);line-height:1.7;padding:10px;background:var(--bg3);border-radius:8px;border:1px dashed var(--b2);cursor:pointer;" onclick="editF(${id},'obs','Observações','${safeS(c.obs)}')">${c.obs||'—'}</div>
    </div>
  </div>`;

  // ── TAB 2: Lojas ─────────────────────────────────────────────────────────
  renderLojasTab(id);

  // ── TAB 3: Tarefas & Feed ─────────────────────────────────────────────────
  const opT2=ct.filter(t=>!t.done);
  const dnT=ct.filter(t=>t.done);
  document.getElementById('tc-3').innerHTML=`
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
      <div>
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:10px;">
          <div class="sh-t">Tarefas</div>
          <button class="btn bp bs" onclick="openM('m-nt')">+ Nova</button>
        </div>
        <div class="tl">${opT2.length?opT2.map(renderTR).join(''):'<div class="empty" style="padding:20px;"><div>✓</div><div style="font-size:16px;">Sem tarefas</div></div>'}
        ${dnT.length?`<div style="margin:10px 0 5px;font-size:16px;color:var(--tx3);text-transform:uppercase;letter-spacing:.08em;">Concluídas</div>${dnT.map(renderTR).join('')}`:''}</div>
      </div>
      <div>
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:10px;">
          <div class="sh-t">Feed</div>
        </div>
        <div class="feed-iw">
          <div class="feed-types">${feedTypes.map(f=>`<div class="ft ${selFeedType===f.id?'sel':''}" style="${selFeedType===f.id?`background:${f.color};border-color:${f.color};color:var(--bg);`:''}" onclick="selFT('${f.id}',${id})">${f.label}</div>`).join('')}</div>
          <textarea class="fta" id="feed-in-${id}" placeholder="Registrar..."></textarea>
          <div style="display:flex;justify-content:flex-end;gap:6px;margin-top:8px;">
            <button class="btn bg bs" onclick="addFeed(${id},false)">Registrar</button>
            <button class="btn bp bs" onclick="addFeed(${id},true)">+ tarefas →</button>
          </div>
        </div>
        <div style="display:flex;flex-direction:column;gap:4px;">${cf.slice(0,8).map(renderFeedItem).join('')||'<div class="empty" style="padding:20px;"><div>📋</div><div style="font-size:16px;">Feed vazio</div></div>'}</div>
      </div>
    </div>`;

  // ── TAB 4: Briefings ─────────────────────────────────────────────────────
  const cbs=briefs.filter(b=>b.cid===id);
  document.getElementById('tc-4').innerHTML=`
    <div style="display:flex;justify-content:flex-end;margin-bottom:12px;">
      <button class="btn bp bs" onclick="openBriefModal(${id})">+ Novo briefing</button>
    </div>
    ${cbs.length?cbs.map(b=>renderBriefCard(b)).join(''):'<div class="empty" style="padding:32px;border:1px dashed var(--b2);border-radius:var(--rl);"><div style="font-size:22px;margin-bottom:8px;">✦</div><div style="font-size:15px;color:var(--tx2);">Nenhum briefing criado</div><button class="btn bp bs" style="margin-top:10px;" onclick="openBriefModal(${id})">Criar primeiro briefing</button></div>'}`;

  // ── TAB 5: Investimento ───────────────────────────────────────────────────
  const pays=payments.filter(p=>p.cid===id);
  const rpData=realPerf[id]||{};
  const rpMonths=Object.keys(rpData).sort().reverse();
  document.getElementById('tc-5').innerHTML=`
    <div style="display:flex;justify-content:flex-end;gap:8px;margin-bottom:12px;">
      <button class="btn bg bs" onclick="openVb(${id})">+ Verba</button>
      <button class="btn bg bs" onclick="openRPModal(${id})">+ Performance real</button>
      <button class="btn bp bs" onclick="openPayM(${id})">+ Pagamento</button>
    </div>
    <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:12px;margin-bottom:14px;">
      <div class="fs"><div class="sc-l">Teto mensal</div><div style="font-size:22px;font-weight:700;color:var(--ac);font-family:'Syne',sans-serif;">${fmtR(c.teto)}</div><div style="font-size:15px;color:var(--tx3);margin-top:3px;">${c.pgto}</div></div>
      <div class="fs"><div class="sc-l">Pace atual</div><div style="font-size:16px;font-weight:700;color:${pcol};">${pace.label}</div><div style="font-size:15px;color:var(--tx3);">Projeção: ${fmtR(pace.projected)}</div></div>
      <div class="fs"><div class="sc-l">Lead quality</div>${lqLast?`<div style="font-size:16px;font-weight:700;color:${lqPct<50?'var(--co)':lqPct<70?'var(--am)':'var(--te)'};">${lqPct}%</div><div style="font-size:15px;color:var(--tx3);">${lqV}/${lqP} válidos</div>`:
      `<div style="font-size:15px;color:var(--tx3);">Sem dados</div><button class="btn bg bs" style="margin-top:6px;font-size:16px;" onclick="openLQModal(${id})">+ Registrar</button>`}</div>
    </div>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:12px;">
      <div class="fs"><div class="fs-t">Verba por mês</div>
        ${MONTHS.map(m=>{const rv=c.verba[m]||0;const pp=c.teto?Math.round(rv/c.teto*100):0;const col=rv===0?'var(--bg5)':pp>100?'var(--co)':pp>85?'var(--am)':'var(--te)';return`<div class="im-row"><span class="im-m">${m}</span><div class="im-bar"><div class="im-fill" style="width:${Math.min(pp,100)}%;background:${col}"></div></div><span class="im-v" style="color:${rv?col:'var(--tx3)'}">${rv?fmtR(rv):'—'}</span><span class="im-p" style="color:${rv?col:'var(--tx3)'}">${rv?pp+'%':''}</span><span style="font-size:16px;color:var(--tx3);cursor:pointer;width:30px;text-align:right;" onclick="openVbM(${id},'${m}')">✎</span></div>`;}).join('')}
      </div>
      <div>
        ${pays.length?`<div class="fs" style="margin-bottom:12px;"><div class="fs-t">Pagamentos</div>${pays.map(p=>{const stl={pending:'var(--am)',paid:'var(--te)',overdue:'var(--co)'};const stn={pending:'Pendente',paid:'Pago',overdue:'Vencido'};const pLabel=p.platLabel||p.plataforma||({pdm:'PDM',boleto:'Boleto',pix:'PIX',nf:'NF'}[p.tipo]||'—');const fLabel=p.formaLabel||'';return`<div style="display:flex;align-items:center;justify-content:space-between;padding:7px 0;border-bottom:1px solid var(--b1);font-size:16px;"><div><span style="font-weight:500;">${pLabel}</span>${fLabel?` · <span style="font-size:16px;color:var(--tx3);">${fLabel}</span>`:''} <span style="color:var(--tx3);">${p.mes}</span> · <strong>${fmtR(p.val)}</strong></div><div style="display:flex;gap:7px;align-items:center;"><span style="font-size:16px;padding:2px 7px;border-radius:5px;font-weight:600;background:${stl[p.status]}22;color:${stl[p.status]}">${stn[p.status]}</span><button class="btn bg bs" onclick="togPay(${p.id})">${p.status==='paid'?'↩':'✓'}</button></div></div>`;}).join('')}</div>`:''}
        ${rpMonths.length?`<div class="fs"><div class="fs-t">Performance real registrada</div>${rpMonths.slice(0,2).map(m=>{const rows=rpData[m];const tL=rows.reduce((s,r)=>s+r.leads,0);const tG=rows.reduce((s,r)=>s+r.gasto,0);const cpl=tL?Math.round(tG/tL):0;return`<div style="padding:7px 0;border-bottom:1px solid var(--b1);font-size:16px;display:flex;justify-content:space-between;"><span style="color:var(--tx2);">${m}</span><div style="display:flex;gap:10px;"><span>${tL} leads</span><span style="color:var(--am);">${fmtR(cpl)}/L</span><span style="color:var(--te);">${fmtR(tG)}</span></div></div>`;}).join('')}</div>`:''}
      </div>
    </div>`;

  // ── TAB 6: Health Check ────────────────────────────────────────────────────
  renderHCTab(id);

  // ── TAB 7: IA Analista (inclui análise, sugestões, plano e resumo) ─────────
  renderIATab(id);
}

// ═══════════════════════════ LOJAS ════════════════════════════════════════════
function renderLojasTab(id){
  const c=clients.find(x=>x.id===id);if(!c)return;
  const lojas=c.lojas||[];
  const priColors={high:'var(--co)',med:'var(--am)',low:'var(--te)'};
  document.getElementById('tc-2').innerHTML=`
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;">
      <div>
        <div class="sh-t">Lojas — ${c.name}</div>
        <div style="font-size:15px;color:var(--tx3);margin-top:2px;">${lojas.length} loja(s) cadastrada(s) · Cada loja tem perfil de público e características de campanha diferentes</div>
      </div>
      <button class="btn bp bs" onclick="openLojaModal(${id},-1)">+ Adicionar loja</button>
    </div>
    ${lojas.length?`
    <div style="margin-bottom:14px;display:flex;gap:8px;flex-wrap:wrap;">
      <div style="padding:8px 14px;background:var(--bg2);border:1px solid var(--b1);border-radius:var(--r);font-size:16px;"><span style="color:var(--tx3);">Total lojas:</span> <strong>${lojas.length}</strong></div>
      <div style="padding:8px 14px;background:var(--bg2);border:1px solid var(--b1);border-radius:var(--r);font-size:16px;"><span style="color:var(--co);">Alta prio:</span> <strong>${lojas.filter(l=>l.prioridade==='high').length}</strong></div>
      <div style="padding:8px 14px;background:var(--bg2);border:1px solid var(--b1);border-radius:var(--r);font-size:16px;"><span style="color:var(--am);">Média prio:</span> <strong>${lojas.filter(l=>l.prioridade==='med').length}</strong></div>
    </div>
    ${lojas.sort((a,b)=>{const o={high:0,med:1,low:2};return(o[a.prioridade]||1)-(o[b.prioridade]||1);}).map((l,i)=>`
    <div class="loja-card" style="border-left:3px solid ${priColors[l.prioridade]||'var(--b1)'};">
      <div class="loja-header">
        <div>
          <div class="loja-name">${l.nome}</div>
          <div class="loja-meta">${l.endereco}</div>
        </div>
        <div style="display:flex;align-items:center;gap:8px;">
          <span class="loja-region">${l.regiao}</span>
          <span style="font-size:16px;padding:2px 7px;border-radius:5px;font-weight:600;background:${priColors[l.prioridade]||'var(--tx3)'}15;color:${priColors[l.prioridade]||'var(--tx3)'};">${{high:'Alta',med:'Média',low:'Baixa'}[l.prioridade]} prio</span>${l.pctVerba?`<span style="font-size:16px;padding:2px 7px;border-radius:5px;font-weight:700;background:rgba(212,240,96,.12);color:var(--ac);">${l.pctVerba}% da verba</span>`:''}
          <button class="btn bg bs" style="font-size:16px;padding:3px 8px;" onclick="openLojaModal(${id},${i})">✎</button>
        </div>
      </div>
      ${l.responsavel?`<div style="font-size:15px;color:var(--tx3);margin-bottom:8px;">Responsável: ${l.responsavel}</div>`:''}
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
        <div style="background:var(--bg3);border-radius:8px;padding:10px;">
          <div style="font-size:16px;text-transform:uppercase;letter-spacing:.08em;color:var(--tx3);margin-bottom:5px;">Público da região</div>
          <div style="font-size:16px;color:var(--tx2);line-height:1.6;">${l.publico||'—'}</div>
        </div>
        <div style="background:var(--bg3);border-radius:8px;padding:10px;">
          <div style="font-size:16px;text-transform:uppercase;letter-spacing:.08em;color:var(--am);margin-bottom:5px;">⚡ Adaptar campanha</div>
          <div style="font-size:16px;color:var(--tx2);line-height:1.6;">${l.campanha||'—'}</div>
        </div>
      </div>
      ${l.obs?`<div style="margin-top:8px;padding:8px 11px;background:rgba(255,107,91,.06);border:1px solid rgba(255,107,91,.1);border-radius:7px;font-size:15px;color:var(--tx2);">🚩 ${l.obs}</div>`:''}
    </div>`).join('')}
    `:`<div class="empty" style="border:1px dashed var(--b2);border-radius:var(--rl);">
      <div style="font-size:32px;margin-bottom:10px;">🏪</div>
      <div style="font-size:15px;color:var(--tx2);margin-bottom:5px;">Nenhuma loja cadastrada</div>
      <div style="font-size:15px;color:var(--tx3);">Cadastre as lojas para registrar endereços, público por região e como isso afeta cada campanha</div>
      <button class="btn bp bs" style="margin-top:12px;" onclick="openLojaModal(${id},-1)">+ Adicionar primeira loja</button>
    </div>`}`;
}

function openLojaModal(cid,idx){
  ljCid=cid;ljIdx=idx;
  const c=clients.find(x=>x.id===cid);
  document.getElementById('lj-t').textContent=idx===-1?'Adicionar loja':'Editar loja';
  const l=idx>=0&&c.lojas[idx]?c.lojas[idx]:{nome:'',regiao:'',endereco:'',responsavel:'',prioridade:'med',publico:'',campanha:'',obs:''};
  document.getElementById('lj-n').value=l.nome;
  document.getElementById('lj-r').value=l.regiao;
  document.getElementById('lj-e').value=l.endereco;
  document.getElementById('lj-re').value=l.responsavel;
  document.getElementById('lj-pr').value=l.prioridade;
  document.getElementById('lj-pb').value=l.publico;
  document.getElementById('lj-cp').value=l.campanha;
  document.getElementById('lj-ob').value=l.obs;
  const pctEl=document.getElementById('lj-pct');if(pctEl)pctEl.value=l.pctVerba||'';
  openM('m-lj');
}

function saveLoja(){
  const c=clients.find(x=>x.id===ljCid);if(!c)return;
  const nome=document.getElementById('lj-n').value.trim();if(!nome){toast('Nome obrigatório');return;}
  const loja={id:ljIdx>=0?(c.lojas[ljIdx].id||nextIds.l++):nextIds.l++,nome,regiao:document.getElementById('lj-r').value.trim(),endereco:document.getElementById('lj-e').value.trim(),responsavel:document.getElementById('lj-re').value.trim(),prioridade:document.getElementById('lj-pr').value,pctVerba:parseFloat(document.getElementById('lj-pct')?.value)||0,publico:document.getElementById('lj-pb').value.trim(),campanha:document.getElementById('lj-cp').value.trim(),obs:document.getElementById('lj-ob').value.trim()};
  if(!c.lojas)c.lojas=[];
  if(ljIdx>=0)c.lojas[ljIdx]=loja;else c.lojas.push(loja);
  closeM('m-lj');renderLojasTab(ljCid);renderHome();
  toast(`✓ Loja ${ljIdx>=0?'atualizada':'adicionada'}`);
}

// ═══════════════════════════ TASKS ════════════════════════════════════════════
const TST_LABELS={todo:'A fazer',doing:'Em andamento',rev:'Revisão',appr:'Ap. cliente',done:'Finalizado'};
const TST_CSS={todo:'ts-todo',doing:'ts-doing',rev:'ts-rev',appr:'ts-app',done:'ts-done'};
function renderTR(t){
  const c=clients.find(x=>x.id===t.cid);
  const isO=!t.done&&t.date<today();const isS=!t.done&&t.date>=today()&&t.date<=addD(1);
  const pm={high:['Alta','pr-h'],med:['Média','pr-m'],low:['Baixa','pr-l']};const[pl,pc]=pm[t.pri]||['',''];const ts=t.trelloStatus||'todo';
  return`<div class="tr">
    <div class="tck ${t.done?'done':''}" onclick="toggleTask(${t.id})">${t.done?'<svg width="9" height="7"><path d="M1 3.5L3 5.5L8 1" stroke="#0c0c0d" stroke-width="1.5" fill="none" stroke-linecap="round"/></svg>':''}</div>
    <div class="ttl ${t.done?'done':''}">${t.title}</div>
    <div>${c?`<span class="tag" style="background:${c.color}18;color:${c.color}">${c.name.split(' ')[0]}</span>`:''}</div>
    <div class="tav"><div class="tav-ic">${ini(t.assign)}</div>${t.assign}</div>
    <div class="td ${isO?'ov':isS?'sn':''}">${fmtD(t.date)}</div>
    <span class="tpr ${pc}">${pl}</span>
    <select class="trello-sel ${TST_CSS[ts]}" onchange="updTrello(${t.id},this.value)" onclick="event.stopPropagation()">
      ${Object.entries(TST_LABELS).map(([k,v])=>`<option value="${k}" ${k===ts?'selected':''}>${v}</option>`).join('')}
    </select>
  </div>`;
}
function renderAllTasks(){
  let f=[...tasks];
  if(taskFilter==='open')f=f.filter(t=>!t.done);
  if(taskFilter==='done')f=f.filter(t=>t.done);
  const cv=document.getElementById('tf-cl')?.value;if(cv)f=f.filter(t=>t.cid===parseInt(cv));
  f.sort((a,b)=>a.date.localeCompare(b.date));
  document.getElementById('all-tasks').innerHTML=f.length?f.map(renderTR).join(''):'<div class="empty"><div>◻</div><div>Nenhuma tarefa</div></div>';
}
function setTF(v){taskFilter=v;['all','open','done'].forEach(x=>{const el=document.getElementById('tf-'+x);if(el){el.classList.toggle('bp',x===v);el.classList.toggle('bg',x!==v);}});renderAllTasks();}
function toggleTask(id){const t=tasks.find(x=>x.id===id);if(!t)return;t.done=!t.done;if(t.done)t.trelloStatus='done';renderHome();renderAllTasks();if(curCid)renderClientTabs(curCid);if(curGid)renderGroupTabs(curGid);toast(t.done?'✓ Concluída':'Reaberta');}
function updTrello(id,st){const t=tasks.find(x=>x.id===id);if(!t)return;t.trelloStatus=st;if(st==='done')t.done=true;toast(`Trello: ${TST_LABELS[st]}`);}

// ═══════════════════════════ BRIEFS ══════════════════════════════════════════
function renderFmtBtns(){
  const el=document.getElementById('fmt-btns');if(!el)return;
  el.innerHTML=ALL_FORMATS.map(f=>`<div class="fmt-btn ${selFormats.has(f)?'sel':''}" onclick="togFmt(this)" data-f="${f}">${f}</div>`).join('');
}
function togFmt(el){const f=el.dataset.f;if(selFormats.has(f)){selFormats.delete(f);el.classList.remove('sel');}else{selFormats.add(f);el.classList.add('sel');}}
function updateBriefTitle(){const m=document.getElementById('nb-mes')?.value||'—',camp=document.getElementById('nb-camp')?.value||'—',canal=document.getElementById('nb-canal')?.value||'—';const el=document.getElementById('nb-title-preview');if(el)el.textContent=`PERFORMANCE | ${m} - ${camp} - ${canal}`;}
['nb-mes','nb-camp','nb-canal'].forEach(id=>{const el=document.getElementById(id);if(el)el.addEventListener('input',updateBriefTitle);});

function renderBriefs(cid){
  const el=document.getElementById('briefs-list');if(!el)return;
  let f=[...briefs];
  if(briefFilter==='open')f=f.filter(b=>b.status!=='done');
  if(briefFilter==='done')f=f.filter(b=>b.status==='done');
  const cv=document.getElementById('bf-cl')?.value;if(cv&&!cid)f=f.filter(b=>b.cid===parseInt(cv));
  if(cid)f=f.filter(b=>b.cid===cid);
  f.sort((a,b)=>a.prazo.localeCompare(b.prazo));
  el.innerHTML=f.length?f.map(b=>renderBriefCard(b)).join(''):'<div class="empty"><div style="font-size:18px;">✦</div><div>Nenhum briefing</div></div>';
}
function setBF(v){briefFilter=v;['all','open','done'].forEach(x=>{const el=document.getElementById('bf-'+x);if(el){el.classList.toggle('bp',x===v);el.classList.toggle('bg',x!==v);}});renderBriefs();}

function briefTitle(b){return`PERFORMANCE | ${b.mes} - ${b.campanha} - ${b.canal}`;}
function renderBriefCard(b){
  const c=clients.find(x=>x.id===b.cid);const curIdx=BRIEF_FLOW.indexOf(b.status);
  const isOver=b.status!=='done'&&b.prazo<today();const isSoon=b.status!=='done'&&b.prazo>=today()&&b.prazo<=addD(1);
  return`<div class="brief-card">
    <div class="brief-top"><div><div class="brief-title">${briefTitle(b)}</div><div class="brief-meta">${c?`<span style="color:${c.color}">${c.name}</span>`:''}<span>${b.analista}</span><span style="color:${isOver?'var(--co)':isSoon?'var(--am)':'var(--tx3)'}">prazo: ${fmtD(b.prazo)}</span></div></div><span class="brief-status ${BRIEF_STATUS_CSS[b.status]||'bs-draft'}">${BRIEF_STATUS_LABELS[b.status]}</span></div>
    <div class="brief-flow">${BRIEF_FLOW.map((st,i)=>{const isDone=i<curIdx,isActive=i===curIdx;return`<div class="bf-step"><div><div class="bf-dot ${isActive?'bf-active':isDone?'bf-done':'bf-pending'}">${isDone?'✓':i+1}</div><div class="bf-lbl" style="text-align:center;margin-top:2px;">${{draft:'Brief',sent:'Criação',prod:'Prod.',rev:'Revisão',appr:'Aprova',done:'Feito'}[st]}</div></div>${i<BRIEF_FLOW.length-1?'<div class="bf-line"></div>':''}</div>`;}).join('')}</div>
    <div style="display:flex;gap:6px;margin-top:10px;" onclick="event.stopPropagation()">
      ${BRIEF_FLOW.filter((_,i)=>i>curIdx).slice(0,1).map(st=>`<button class="btn bp bs" style="font-size:16px;" onclick="advBrief(${b.id},'${st}')">→ ${BRIEF_STATUS_LABELS[st]}</button>`).join('')}
      <button class="btn bg bs" style="font-size:16px;" onclick="copyBrief(${b.id})">Copiar p/ Trello</button>
    </div>
  </div>`;
}
function advBrief(id,status){const b=briefs.find(x=>x.id===id);if(!b)return;b.status=status;if(!feeds[b.cid])feeds[b.cid]=[];feeds[b.cid].unshift({id:nextIds.f++,type:'resultado',text:`Briefing "${briefTitle(b)}" → ${BRIEF_STATUS_LABELS[status]}`,date:new Date().toLocaleDateString('pt-BR',{day:'2-digit',month:'short',year:'numeric'}),by:'Sistema',aiGenerated:false});toast(`✓ ${BRIEF_STATUS_LABELS[status]}`);renderBriefs();renderHome();if(curCid===b.cid)renderClientTabs(b.cid);}
function copyBrief(id){const b=briefs.find(x=>x.id===id);if(!b)return;const txt=`**${briefTitle(b)}**\n\nObjetivo: ${b.objetivo}\nProduto: ${b.produto}\nGanchos: ${b.ganchos}\nCTA: ${b.cta}\nPeríodo: ${b.periodo}\nObs: ${b.obs}\nQuantidade: ${b.qtd}\nFormatos: ${(b.formatos||[]).join(', ')}`;navigator.clipboard.writeText(txt).then(()=>toast('✓ Copiado — cole no Trello'));}
function openBriefModal(cid){populateSels();selFormats=new Set(['1:1','Story 9:16','1,91:1','4:5','Carrossel 1:1']);renderFmtBtns();if(cid)setTimeout(()=>document.getElementById('nb-cl').value=cid,50);document.getElementById('nb-prazo').value=addD(5);updateBriefTitle();openM('m-nb');}
function saveBrief(){const cid=parseInt(document.getElementById('nb-cl').value);const camp=document.getElementById('nb-camp').value.trim();if(!cid||!camp){toast('Preencha cliente e campanha');return;}const b={id:nextIds.b++,cid,canal:document.getElementById('nb-canal').value,mes:document.getElementById('nb-mes').value,campanha:camp,analista:document.getElementById('nb-analista').value,status:'draft',prazo:document.getElementById('nb-prazo').value,objetivo:document.getElementById('nb-obj').value,produto:document.getElementById('nb-prod').value,ganchos:document.getElementById('nb-gancho').value,cta:document.getElementById('nb-cta').value,periodo:document.getElementById('nb-periodo').value,obs:document.getElementById('nb-obs').value,formatos:[...selFormats],qtd:document.getElementById('nb-qtd').value||'01 versão',createdAt:new Date().toLocaleDateString('pt-BR',{day:'2-digit',month:'short',year:'numeric'})};briefs.push(b);if(!feeds[cid])feeds[cid]=[];feeds[cid].unshift({id:nextIds.f++,type:'pedido',text:`Briefing criativo aberto: "${briefTitle(b)}"`,date:b.createdAt,by:b.analista,aiGenerated:false});closeM('m-nb');toast('✓ Briefing criado');renderSB();renderHome();renderBriefs();if(curCid===cid)renderClientTabs(cid);}

// ═══════════════════════════ UPSELL ══════════════════════════════════════════
function renderUpsell(cid){
  const el=document.getElementById('upsell-list');if(!el)return;
  let f=cid?upsells.filter(u=>u.cid===cid):[...upsells];
  f.sort((a,b)=>{const o={high:0,med:1,low:2};return(o[a.urg]||1)-(o[b.urg]||1);});
  el.innerHTML=f.length?f.map(u=>{const c=clients.find(x=>x.id===u.cid);const urgC={high:'var(--co)',med:'var(--am)',low:'var(--tx3)'}[u.urg];return`<div class="us-card"><div class="us-top"><div><span class="us-type">${UPSELL_TYPES[u.tipo]||u.tipo}</span>${c?`<span style="font-size:15px;color:var(--tx3);margin-left:8px;">${c.name}</span>`:''}</div><span class="us-status ${US_STATUS_CSS[u.status]}">${US_STATUS_LABELS[u.status]}</span></div><div style="font-size:15px;font-weight:600;margin-bottom:4px;">${u.desc.split('.')[0]}</div><div style="font-size:16px;color:var(--tx2);">${u.desc}</div>${u.nextStep?`<div style="font-size:15px;color:var(--tx3);margin-top:6px;padding:6px 9px;background:var(--bg3);border-radius:7px;">→ ${u.nextStep}</div>`:''}<div style="display:flex;align-items:center;justify-content:space-between;margin-top:10px;"><div class="us-val">${fmtR(u.val)}</div><div style="display:flex;gap:5px;align-items:center;">${u.status==='identified'?`<button class="btn bg bs" style="font-size:16px;" onclick="advUpsell(${u.id},'proposal')">→ Proposta</button>`:''}${u.status==='proposal'?`<button class="btn bp bs" style="font-size:16px;" onclick="advUpsell(${u.id},'won')">✓ Fechado</button><button class="btn bg bs" style="font-size:16px;" onclick="advUpsell(${u.id},'lost')">Perdido</button>`:''}  <span style="font-size:16px;color:${urgC};padding:2px 7px;border-radius:5px;background:${urgC}15;">${{high:'Alta',med:'Média',low:'Baixa'}[u.urg]}</span></div></div></div>`;}).join(''):'<div class="empty"><div>↑</div><div>Nenhuma oportunidade</div></div>';}
function advUpsell(id,st){const u=upsells.find(x=>x.id===id);if(!u)return;u.status=st;if(!feeds[u.cid])feeds[u.cid]=[];feeds[u.cid].unshift({id:nextIds.f++,type:st==='won'?'resultado':'decisão',text:`Upsell ${UPSELL_TYPES[u.tipo]}: ${US_STATUS_LABELS[st]} — ${fmtR(u.val)}`,date:new Date().toLocaleDateString('pt-BR',{day:'2-digit',month:'short',year:'numeric'}),by:'Sistema',aiGenerated:false});toast(`✓ ${US_STATUS_LABELS[st]}`);renderUpsell();renderSB();}

// ═══════════════════════════ PACE ════════════════════════════════════════════
function calcPace(c){const g=c.verba[CUR]||0,te=c.teto||1;const daily=g/DOM,proj=Math.round(daily*DIM);const pGasto=g/te,pDia=DOM/DIM;const diff=pGasto-pDia;const alert=diff>0.15||proj>te*1.1;const warn=diff>0.07||proj>te*1.02;return{pct:Math.round(pGasto*100),daily:Math.round(daily),projected:proj,diff:Math.round(diff*100),alert,warn,label:alert?'🔴 Acelerado':warn?'🟡 Atenção':'🟢 Ok',pctDia:Math.round(pDia*100)};}
function renderPace(){document.getElementById('pace-list').innerHTML=clients.map(c=>{const p=calcPace(c);const g=c.verba[CUR]||0;const col=p.alert?'var(--co)':p.warn?'var(--am)':'var(--te)';return`<div style="background:var(--bg2);border:1px solid var(--b1);border-radius:var(--rl);padding:16px;margin-bottom:10px;"><div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px;"><div style="display:flex;align-items:center;gap:10px;cursor:pointer;" onclick="showClient(${c.id})">${avHTML(c,30,8)}<div><div style="font-size:15px;font-weight:600;">${c.name}</div><div style="font-size:15px;color:var(--tx3);">${c.owner}</div></div></div><span style="font-size:15px;font-weight:600;color:${col};">${p.label}</span></div><div style="display:grid;grid-template-columns:repeat(4,1fr);gap:10px;margin-bottom:10px;"><div><div style="font-size:16px;color:var(--tx3);text-transform:uppercase;margin-bottom:3px;">Teto</div><div style="font-size:15px;font-weight:700;font-family:'DM Mono',monospace;">${fmtR(c.teto)}</div></div><div><div style="font-size:16px;color:var(--tx3);text-transform:uppercase;margin-bottom:3px;">Gasto</div><div style="font-size:15px;font-weight:700;font-family:'DM Mono',monospace;color:${col}">${fmtR(g)}</div></div><div><div style="font-size:16px;color:var(--tx3);text-transform:uppercase;margin-bottom:3px;">Diária</div><div style="font-size:15px;font-weight:700;font-family:'DM Mono',monospace;">${fmtR(p.daily)}</div></div><div><div style="font-size:16px;color:var(--tx3);text-transform:uppercase;margin-bottom:3px;">Projeção</div><div style="font-size:15px;font-weight:700;font-family:'DM Mono',monospace;color:${p.projected>c.teto?'var(--co)':'var(--te)'}">${fmtR(p.projected)}</div></div></div><div style="position:relative;height:6px;background:var(--bg4);border-radius:3px;overflow:hidden;margin-bottom:4px;"><div style="position:absolute;height:100%;width:${Math.min(p.pct,100)}%;background:${col};border-radius:3px;"></div><div style="position:absolute;top:0;bottom:0;left:${p.pctDia}%;width:1px;background:white;opacity:.3;"></div></div><div style="display:flex;justify-content:space-between;font-size:16px;color:var(--tx3);"><span>${p.pct}% gasto · dia ${DOM}/${DIM}</span><span>Ideal: ${p.pctDia}%</span></div>${p.alert?`<div style="margin-top:8px;padding:8px 12px;background:rgba(255,107,91,.08);border:1px solid rgba(255,107,91,.2);border-radius:8px;font-size:16px;color:var(--co);">⚠️ Projeção ${fmtR(p.projected)} vs teto ${fmtR(c.teto)}</div>`:p.warn?`<div style="margin-top:8px;padding:8px 12px;background:rgba(251,191,36,.06);border:1px solid rgba(251,191,36,.15);border-radius:8px;font-size:16px;color:var(--am);">⚡ Ritmo levemente acima do ideal.</div>`:`<div style="margin-top:8px;padding:8px 12px;background:rgba(77,217,172,.06);border:1px solid rgba(77,217,172,.12);border-radius:8px;font-size:16px;color:var(--te);">✓ Pace ok.</div>`}</div>`;}).join('');}

// ═══════════════════════════ PAYMENTS ════════════════════════════════════════
function renderPayments(){
  const stl={pending:'background:rgba(251,191,36,.12);color:var(--am)',paid:'background:rgba(77,217,172,.12);color:var(--te)',overdue:'background:rgba(255,107,91,.12);color:var(--co)'};
  const stn={pending:'Pendente',paid:'Pago',overdue:'Vencido'};
  const el=document.getElementById('pay-list');if(!el)return;
  el.innerHTML=payments.sort((a,b)=>a.venc.localeCompare(b.venc)).map(p=>{
    const c=clients.find(x=>x.id===p.cid);if(!c)return'';
    const platLabel=p.platLabel||p.plataforma||({pdm:'PDM',boleto:'Boleto',pix:'PIX',nf:'NF'}[p.tipo]||p.tipo||'—');
    const formaLabel=p.formaLabel||(p.forma?({boleto:'Boleto',cartao:'Cartão',pix:'PIX'}[p.forma]||p.forma):'');
    return`<div style="display:grid;grid-template-columns:1fr 110px 90px 90px 80px 70px;align-items:center;gap:8px;padding:9px 14px;border-bottom:1px solid var(--b1);font-size:16px;cursor:pointer;" onclick="showClient(${c.id})" onmouseover="this.style.background='var(--bg3)'" onmouseout="this.style.background=''">
      <div style="display:flex;align-items:center;gap:7px;">${avHTML(c,22,6)}<div><div style="font-weight:500;">${c.name}</div><div style="font-size:16px;color:var(--tx3);">${p.mes||''}</div></div></div>
      <div><div style="font-size:15px;font-weight:600;color:var(--tx2);">${platLabel}</div>${formaLabel?`<div style="font-size:16px;color:var(--tx3);">${formaLabel}</div>`:''}</div>
      <span style="font-family:'DM Mono',monospace;font-weight:600;">${fmtR(p.val)}</span>
      <span style="font-size:15px;color:${p.status==='overdue'?'var(--co)':'var(--tx3)'};">${fmtD(p.venc)}</span>
      <span style="font-size:16px;padding:2px 7px;border-radius:5px;font-weight:600;${stl[p.status]||stl.pending}">${stn[p.status]}</span>
      <button class="btn bg bs" onclick="event.stopPropagation();togPay(${p.id})">${p.status==='paid'?'↩':'✓'}</button>
    </div>`;
  }).join('');
}
function togPay(id){const p=payments.find(x=>x.id===id);if(!p)return;p.status=p.status==='paid'?'pending':'paid';renderPayments();toast(p.status==='paid'?'✓ Pago':'Reaberto');}

// ═══════════════════════════ INVEST ══════════════════════════════════════════
function renderInvest(){document.getElementById('invest-tbl').innerHTML=`<div style="overflow-x:auto;"><table style="width:100%;border-collapse:collapse;font-size:16px;"><thead><tr style="border-bottom:1px solid var(--b2);"><th style="text-align:left;padding:8px 12px;color:var(--tx3);font-size:16px;font-weight:500;text-transform:uppercase;">Cliente</th><th style="text-align:right;padding:8px 12px;color:var(--tx3);font-size:16px;font-weight:500;text-transform:uppercase;">Teto</th><th style="padding:8px 12px;color:var(--tx3);font-size:16px;font-weight:500;text-transform:uppercase;">Mar/25</th><th style="text-align:right;padding:8px 12px;color:var(--tx3);font-size:16px;font-weight:500;text-transform:uppercase;">%</th><th style="text-align:right;padding:8px 12px;color:var(--tx3);font-size:16px;font-weight:500;text-transform:uppercase;">Pace</th><th></th></tr></thead><tbody>${clients.map(c=>{const rv=c.verba[CUR]||0;const pct=c.teto?Math.round(rv/c.teto*100):0;const col=pct>100?'var(--co)':pct>85?'var(--am)':'var(--te)';const pace=calcPace(c);const pcol=pace.alert?'var(--co)':pace.warn?'var(--am)':'var(--te)';return`<tr style="border-bottom:1px solid var(--b1);cursor:pointer;" onclick="showClient(${c.id})" onmouseover="this.style.background='var(--bg2)'" onmouseout="this.style.background=''"><td style="padding:9px 12px;"><div style="display:flex;align-items:center;gap:7px;">${avHTML(c,20,5)}<span style="font-weight:500;">${c.name}</span></div></td><td style="padding:9px 12px;text-align:right;font-family:'DM Mono',monospace;color:var(--tx2);">${fmtR(c.teto)}</td><td style="padding:9px 12px;"><div style="display:flex;align-items:center;gap:7px;"><div style="flex:1;height:5px;background:var(--bg4);border-radius:3px;overflow:hidden;min-width:50px;"><div style="height:100%;width:${Math.min(pct,100)}%;background:${col};border-radius:3px;"></div></div><span style="font-family:'DM Mono',monospace;font-size:15px;">${fmtR(rv)}</span></div></td><td style="padding:9px 12px;text-align:right;font-family:'DM Mono',monospace;color:${col};font-weight:700;">${pct}%</td><td style="padding:9px 12px;text-align:right;font-size:15px;color:${pcol};">${pace.label}</td><td style="padding:9px 12px;" onclick="event.stopPropagation();openVb(${c.id})"><button class="btn bg bs">✎</button></td></tr>`;}).join('')}</tbody></table></div>`;}

// ═══════════════════════════ HEALTH CHECK ════════════════════════════════════
let hcSt={status:'',ritmo:'',decisao:''};
function renderHCTab(id){
  const c=clients.find(x=>x.id===id);const hcs=healthChecks[id]||[];
  document.getElementById('tc-6').innerHTML=`
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">
      <div class="sh-t">Health Check Semanal</div>
      <div style="display:flex;gap:7px;">${hcs.length?`<button class="btn bg bs" onclick="genHCSum(${id})">Gerar resumo →</button>`:''}<button class="btn bp bs" onclick="saveHC(${id})">Salvar</button></div>
    </div>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
      <div style="background:var(--bg2);border:1px solid var(--b1);border-radius:var(--rl);padding:16px;grid-column:1/-1;"><div class="fs-t" style="margin-bottom:8px;">Status geral</div>
        <div style="display:flex;gap:6px;flex-wrap:wrap;align-items:center;"><button class="btn bg bs" id="hsg-g" onclick="selHCS('g')">🟢 No ritmo</button><button class="btn bg bs" id="hsg-y" onclick="selHCS('y')">🟡 Atenção</button><button class="btn bg bs" id="hsg-r" onclick="selHCS('r')">🔴 Fora</button><input class="fi" id="hc-mot" placeholder="Motivo em 1 frase..." style="flex:1;min-width:200px;"></div>
      </div>
      <div style="background:var(--bg2);border:1px solid var(--b1);border-radius:var(--rl);padding:16px;"><div class="fs-t" style="margin-bottom:8px;">Meta do mês</div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:8px;"><div><label class="fl">Meta</label><input class="fi" id="hc-mt" placeholder="Ex: 100 leads"></div><div><label class="fl">Hoje</label><input class="fi" id="hc-mh" placeholder="Ex: 62 leads"></div></div>
        <div style="display:flex;gap:5px;"><button class="btn bg bs" id="hr-ac" onclick="selRitmo('acima')">↑ Acima</button><button class="btn bg bs" id="hr-al" onclick="selRitmo('alinhado')">→ Ok</button><button class="btn bg bs" id="hr-ab" onclick="selRitmo('abaixo')">↓ Abaixo</button></div>
      </div>
      <div style="background:var(--bg2);border:1px solid var(--b1);border-radius:var(--rl);padding:16px;"><div class="fs-t" style="margin-bottom:8px;">Verba</div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;"><div><label class="fl">Teto</label><input class="fi" id="hc-vt" value="${fmtR(c.teto)}"></div><div><label class="fl">Gasto</label><input class="fi" id="hc-vh" value="${fmtR(c.verba[CUR]||0)}"></div></div>
      </div>
      ${c.canais.includes('Google Ads')||c.canais.includes('Google Search')?`<div style="background:var(--bg2);border:1px solid var(--b1);border-radius:var(--rl);padding:16px;"><div class="fs-t" style="margin-bottom:8px;">Google</div><div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:6px;"><div><label class="fl">CPL atual</label><input class="fi" id="hc-gc" placeholder="R$"></div><div><label class="fl">Meta CPL</label><input class="fi" id="hc-gcm" placeholder="R$"></div></div><input class="fi" id="hc-gl" placeholder="Leitura em 1 linha..."></div>`:''}
      ${c.canais.includes('Meta Ads')?`<div style="background:var(--bg2);border:1px solid var(--b1);border-radius:var(--rl);padding:16px;"><div class="fs-t" style="margin-bottom:8px;">Meta Ads</div><div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:6px;"><div><label class="fl">CPL atual</label><input class="fi" id="hc-mc" placeholder="R$"></div><div><label class="fl">Meta CPL</label><input class="fi" id="hc-mcm" placeholder="R$"></div></div><input class="fi" id="hc-ml" placeholder="Leitura em 1 linha..."></div>`:''}
      <div style="background:var(--bg2);border:1px solid var(--b1);border-radius:var(--rl);padding:16px;grid-column:1/-1;"><div class="fs-t" style="margin-bottom:8px;">Decisão</div>
        <div style="display:flex;gap:5px;margin-bottom:8px;flex-wrap:wrap;"><button class="btn bg bs" id="hd-mt" onclick="selDec('manter')">Manter</button><button class="btn bg bs" id="hd-ot" onclick="selDec('otimizar')">Otimizar</button><button class="btn bg bs" id="hd-es" onclick="selDec('escalar')">Escalar</button><button class="btn bg bs" id="hd-rd" onclick="selDec('reduzir')">Reduzir</button></div>
        <input class="fi" id="hc-dj" placeholder="Justificativa...">
      </div>
    </div>
    ${hcs.length?`<div style="margin-top:16px;"><div class="sh-t" style="margin-bottom:8px;font-size:16px;">Histórico</div>${hcs.slice(0,3).map(h=>`<div class="feed-item"><div class="fdot" style="background:${h.status==='g'?'var(--te)':h.status==='y'?'var(--am)':'var(--co)'}"></div><div style="flex:1"><div class="ft-lbl" style="color:${h.status==='g'?'var(--te)':h.status==='y'?'var(--am)':'var(--co)'}">HC semana ${h.semana}</div><div class="ftext">${h.motivo||'—'} · ${h.decisao||'—'}</div><div class="fdate">${h.date}</div></div></div>`).join('')}</div>`:''}`;
}
function selHCS(v){hcSt.status=v;['g','y','r'].forEach(x=>{const el=document.getElementById('hsg-'+x);if(el)el.style.borderColor=x===v?(v==='g'?'var(--te)':v==='y'?'var(--am)':'var(--co)'):'';});}
function selRitmo(v){hcSt.ritmo=v;}
function selDec(v){hcSt.decisao=v;['mt','ot','es','rd'].forEach((x,i)=>{const el=document.getElementById('hd-'+x);if(el)el.style.borderColor=['manter','otimizar','escalar','reduzir'][i]===v?'var(--ac)':'';});}
function saveHC(id){
  if(!healthChecks[id])healthChecks[id]=[];
  const hc={id:nextIds.hc++,semana:`${DOM}/${TODAY.getMonth()+1}`,status:hcSt.status,motivo:document.getElementById('hc-mot')?.value||'',decisao:hcSt.decisao,date:new Date().toLocaleDateString('pt-BR',{day:'2-digit',month:'short',year:'numeric'})};
  healthChecks[id].unshift(hc);if(!feeds[id])feeds[id]=[];
  feeds[id].unshift({id:nextIds.f++,type:'resultado',text:`HC Semana ${hc.semana}: ${['🟢','🟡','🔴'][['g','y','r'].indexOf(hc.status)]||'◈'} ${hc.motivo}`,date:hc.date,by:'Sistema',aiGenerated:false});
  toast('✓ HC salvo');renderHCTab(id);
}
async function genHCSum(id){const c=clients.find(x=>x.id===id);const h=healthChecks[id]?.[0];if(!h){toast('Salve um HC primeiro');return;}try{const resp=await fetch('https://api.anthropic.com/v1/messages',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({model:'claude-sonnet-4-20250514',max_tokens:400,messages:[{role:'user',content:`Gere resumo semanal para cliente "${c.name}". Tom positivo. Status: ${h.status} · ${h.motivo}. Decisão: ${h.decisao}. Máx 150 palavras.`}]})});const data=await resp.json();const text=data.content[0].text;const box=document.createElement('div');box.style.cssText='margin-top:14px;background:var(--bg2);border:1px solid var(--b1);border-radius:var(--rl);padding:16px;';box.innerHTML=`<div class="fs-t">Resumo para o cliente</div><pre style="font-size:14.5px;color:var(--tx2);line-height:1.75;white-space:pre-wrap;font-family:inherit;margin-top:8px;">${text}</pre><button class="btn bg bs" style="margin-top:8px;" onclick="navigator.clipboard.writeText(this.previousElementSibling.textContent).then(()=>toast('✓ Copiado'))">Copiar</button>`;document.getElementById('tc-6').appendChild(box);toast('✓ Resumo gerado');}catch(e){toast('Configure a API para gerar resumos');}}

// ═══════════════════════════ FEED ════════════════════════════════════════════
function renderFeedItem(f){const ft=feedTypes.find(x=>x.id===f.type)||{color:'var(--tx3)',label:f.type};return`<div class="feed-item"><div class="fdot" style="background:${ft.color}"></div><div style="flex:1"><div style="display:flex;align-items:center;gap:5px;margin-bottom:2px;"><span class="ft-lbl" style="color:${ft.color}">${ft.label}</span>${f.aiGenerated?'<span style="font-size:16px;padding:1px 6px;border-radius:4px;background:rgba(96,165,250,.12);color:var(--bl);">IA</span>':''}<span style="font-size:16px;color:var(--tx3);margin-left:auto;">${f.by||''}</span></div><div class="ftext">${f.text}</div><div class="fdate">${f.date}</div></div></div>`;}
function renderFeedTab(id){
  const cf=feeds[id]||[];
  const ph={pedido:'Ex: Cliente pediu ajuste nas imagens...',feedback:'Ex: Cliente adorou o relatório.',decisão:'Ex: Decidido pausar YouTube até julho.',reunião:'Ex: Reunião 20/03 — CPL alto.',resultado:'Ex: Meta de março batida.',alerta:'Ex: CPL subiu 30%.',elogio:'Ex: Elogio do cliente.',insight:'Ex: Posts antes/depois têm 3x mais clique.'}[selFeedType]||'Digite...';
  document.getElementById('tc-8').innerHTML=`
    <div class="feed-iw"><div style="font-size:16px;font-weight:600;font-family:'Syne',sans-serif;margin-bottom:9px;">Novo registro</div>
      <div class="feed-types">${feedTypes.map(f=>`<div class="ft ${selFeedType===f.id?'sel':''}" style="${selFeedType===f.id?`background:${f.color};border-color:${f.color};color:var(--bg);`:''}" onclick="selFT('${f.id}',${id})">${f.label}</div>`).join('')}</div>
      <textarea class="fta" id="feed-in-${id}" placeholder="${ph}"></textarea>
      <div style="display:flex;align-items:center;justify-content:space-between;margin-top:9px;">
        <span style="font-size:15px;color:var(--tx3);">💡 IA transforma em tarefa</span>
        <div style="display:flex;gap:6px;"><button class="btn bg bs" onclick="addFeed(${id},false)">Registrar</button><button class="btn bp bs" onclick="addFeed(${id},true)">+ tarefas →</button></div>
      </div>
    </div>
    <div style="display:flex;flex-direction:column;gap:4px;">${cf.length?cf.map(renderFeedItem).join(''):'<div class="empty"><div style="font-size:18px;">📋</div><div>Feed vazio</div></div>'}</div>`;
}
function selFT(type,id){selFeedType=type;renderFeedTab(id);}
async function addFeed(id,withTasks){
  const input=document.getElementById('feed-in-'+id);const text=input?.value.trim();if(!text){toast('Digite algo');return;}
  if(!feeds[id])feeds[id]=[];
  feeds[id].unshift({id:nextIds.f++,type:selFeedType,text,date:new Date().toLocaleDateString('pt-BR',{day:'2-digit',month:'short',year:'numeric'}),by:'Você',aiGenerated:false});
  input.value='';
  if(withTasks){const c=clients.find(x=>x.id===id);toast('Analisando...');try{const resp=await fetch('https://api.anthropic.com/v1/messages',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({model:'claude-sonnet-4-20250514',max_tokens:400,messages:[{role:'user',content:`Identifique tarefas acionáveis do feed do cliente "${c.name}". JSON: {"tarefas":[{"titulo":"...","responsavel":"Ana ou Pedro ou Carol ou Renan ou Bianca","dias":2,"prioridade":"high|med|low"}]}\nTexto: "${text}"`}]})});const data=await resp.json();const r=JSON.parse(data.content[0].text.replace(/```json|```/g,'').trim());let tc=0;(r.tarefas||[]).forEach(t=>{tasks.push({id:nextIds.t++,title:t.titulo,cid:id,assign:t.responsavel,date:addD(t.dias),pri:t.prioridade,done:false,trelloStatus:'todo'});tc++;});toast(`✓ +${tc} tarefa(s)`);renderHome();}catch(e){toast('✓ Registrado');}}
  else toast('✓ Registrado');
  renderFeedTab(id);if(curCid)renderClientTabs(id);
}

// ═══════════════════════════ TEMPLATES ═══════════════════════════════════════
async function genTpl(id,tipo){
  const c=clients.find(x=>x.id===id);const sim=simData(c);const r=c.verba[CUR]||0;
  const el=document.getElementById('tpl-out-'+id);
  el.innerHTML=`<div style="padding:14px;background:var(--bg2);border:1px solid var(--b1);border-radius:var(--rl);"><div class="lbar"></div><div style="font-size:16px;color:var(--tx3);">Gerando...</div></div>`;
  const prompts={hc:`Preencha Health Check para "${c.name}". Verba: ${fmtR(r)}/${fmtR(c.teto)}. Leads: ~${sim.leads}. CPL: ~${fmtR(sim.cpl)}. Canais: ${c.canais.join(', ')}.\n\nHEALTH CHECK SEMANAL | ${c.name}\nSemana: [data]\nSTATUS: [🟢/🟡/🔴] [motivo]\nMeta: [leads] · Hoje: [leads] · %: [%] · Ritmo: [acima|ok|abaixo]\nVerba: ${fmtR(r)} de ${fmtR(c.teto)} · Pace: [ok/ajustar]\n${c.canais.includes('Google Ads')?'Google: CPL [R$] · Meta [R$] · [leitura]\n':''}${c.canais.includes('Meta Ads')?'Meta: CPL [R$] · Meta [R$] · [leitura]\n':''}\nDecisão: [manter|otimizar|escalar|reduzir] · [justificativa]`,reuniao:`Registro de reunião "${c.name}" hoje. Simule reunião produtiva.\n\nREGISTRO DE REUNIÃO | ${c.name}\nData: [hoje] · Status: [🟢/🟡/🔴]\nResumo: [1-2 linhas]\nAlinhamentos:\n• [ponto 1]\n• [ponto 2]\nPendências:\n• [ação + responsável + prazo]\nUpsell: sim|não [obs]`,relatorio:`Relatório ${CUR} para "${c.name}". Canais: ${c.canais.join(', ')}. Verba: ${fmtR(r)}. Leads: ~${sim.leads}.\n\n[Abertura positiva]\n\nPerformance ${CUR}\n${c.canais.map(ch=>{const d=sim.chs[ch]||{spend:0,leads:0,cpl:0};return`${ch}: R$${d.spend} · ${d.leads} leads · CPL R$${d.cpl}`;}).join('\n')}\n\n[2-3 pontos de leitura]\n\nRelatório completo: [link]`};
  try{const resp=await fetch('https://api.anthropic.com/v1/messages',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({model:'claude-sonnet-4-20250514',max_tokens:600,messages:[{role:'user',content:prompts[tipo]}]})});const data=await resp.json();const text=data.content[0].text;el.innerHTML=`<div style="background:var(--bg2);border:1px solid var(--b1);border-radius:var(--rl);padding:16px;"><pre style="font-size:14.5px;color:var(--tx2);line-height:1.75;white-space:pre-wrap;font-family:inherit;max-height:360px;overflow-y:auto;">${text}</pre><div style="display:flex;gap:7px;margin-top:10px;"><button class="btn bp bs" onclick="navigator.clipboard.writeText(this.closest('div').previousElementSibling.textContent).then(()=>toast('✓ Copiado'))">Copiar</button><button class="btn bg bs" onclick="this.closest('div').parentElement.remove()">Fechar</button></div></div>`;toast('✓ Template gerado');}catch(e){el.innerHTML=`<div style="padding:14px;background:var(--bg2);border:1px solid var(--b1);border-radius:var(--rl);font-size:16px;color:var(--tx2);">Configure a API para geração automática.</div>`;}
}

// ═══════════════════════════ RESUMO ══════════════════════════════════════════
async function genSum(id){const c=clients.find(x=>x.id===id);const cf=feeds[id]||[];const ct=tasks.filter(t=>t.cid===id);const el=document.getElementById('sum-'+id);if(el)el.textContent='Gerando...';try{const resp=await fetch('https://api.anthropic.com/v1/messages',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({model:'claude-sonnet-4-20250514',max_tokens:600,messages:[{role:'user',content:`Resumo executivo da conta "${c.name}" para passagem de analista. Máx 260 palavras.\nFicha: ${c.seg}, obj: ${c.obj}, canais: ${c.canais.join(', ')}, health: ${HEALTH_ICONS[c.health]} ${c.healthNote||'Ok'}.\nRed flags: ${c.flags.join('; ')}.\nNão funcionou: ${c.naofuncinou.join('; ')}.\nFeed recente:\n${cf.slice(0,8).map(f=>`[${f.type}] ${f.text}`).join('\n')||'(vazio)'}`}]})});const data=await resp.json();const sum=data.content[0].text;c.summary=sum;if(el)el.textContent=sum;toast('✓ Resumo gerado');}catch(e){if(el)el.textContent=`${c.name} — ${c.seg}. Analista: ${c.owner}. Obj: ${c.obj}. Health: ${HEALTH_ICONS[c.health]} ${HEALTH_LABELS[c.health]}.`;toast('✓ Resumo gerado');}}

// ═══════════════════════════ UPLOAD ══════════════════════════════════════════
function loadFile(e){const file=e.target.files[0];if(!file)return;fileName=file.name;fileType=file.type;const isImg=file.type.startsWith('image/');const reader=new FileReader();if(isImg){reader.onload=ev=>{fileData=ev.target.result;document.getElementById('up-prev').innerHTML=`<img src="${fileData}" style="max-width:100%;max-height:160px;border-radius:8px;border:1px solid var(--b1);object-fit:contain;">`;document.getElementById('btn-an').disabled=false;};reader.readAsDataURL(file);}else{reader.onload=ev=>{fileData=ev.target.result;document.getElementById('up-prev').innerHTML=`<div style="padding:9px 12px;background:var(--bg3);border-radius:8px;border:1px solid var(--b1);font-size:16px;color:var(--tx2);">📄 ${file.name}</div>`;document.getElementById('btn-an').disabled=false;};reader.readAsText(file);}}
function dropF(e){e.preventDefault();document.getElementById('upz').classList.remove('drag');const f=e.dataTransfer.files[0];if(f)loadFile({target:{files:[f]}});}
async function analyzeFile(){
  const cid=parseInt(document.getElementById('up-cl').value);const gid=parseInt(document.getElementById('up-grp').value);const ctx=document.getElementById('up-ctx').value.trim();
  if(!fileData||((!cid&&!gid))){toast('Selecione arquivo e cliente ou grupo');return;}
  if(gid){const g=groups.find(x=>x.id===gid);if(g){document.getElementById('gup-text')&&(document.getElementById('gup-text').value=fileData||'');showGroup(gid);setTimeout(()=>{swGT(2);setTimeout(()=>analyzeGroupTranscript(gid),200);},300);return;}}
  const c=clients.find(x=>x.id===cid);const el=document.getElementById('up-res');
  el.innerHTML=`<div class="aibox"><div class="lbar"></div><div style="font-size:16px;color:var(--tx3);">Analisando...</div></div>`;
  const isImg=fileType.startsWith('image/');
  try{const prompt=`Analise "${fileName}" do cliente "${c.name}". ${ctx?'\nContexto: '+ctx:''}\nJSON: {"tipo":"...","resumo":"2-3 frases","tarefas":[{"titulo":"...","responsavel":"Ana|Pedro|Carol|Renan|Bianca","dias":2,"prioridade":"high|med|low"}],"feedItems":[{"type":"pedido|decisão|resultado|reunião|insight|alerta","text":"..."}]}`;let msgContent;if(isImg){const b64=fileData.split(',')[1];const mime=fileData.split(';')[0].split(':')[1];msgContent=[{type:'image',source:{type:'base64',media_type:mime,data:b64}},{type:'text',text:prompt}];}else{msgContent=prompt+'\n\nConteúdo:\n'+(fileData||'').substring(0,3500);}const resp=await fetch('https://api.anthropic.com/v1/messages',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({model:'claude-sonnet-4-20250514',max_tokens:800,messages:[{role:'user',content:msgContent}]})});const data=await resp.json();let result;try{result=JSON.parse(data.content[0].text.replace(/```json|```/g,'').trim());}catch(e){result={resumo:data.content[0].text,tarefas:[],feedItems:[],tipo:'análise'};}renderUpRes(result,cid,el);}catch(e){renderUpRes({resumo:`Arquivo "${fileName}" processado.`,tarefas:[{titulo:`Revisar — ${c.name}`,responsavel:'Ana',dias:2,prioridade:'med'}],feedItems:[],tipo:'arquivo'},cid,el);}
}
function renderUpRes(r,cid,el){const c=clients.find(x=>x.id===cid);el.innerHTML=`<div class="aibox"><div class="aihdr"><div class="aidot"></div>IA · ${c.name}</div><div style="font-size:16px;color:var(--tx2);line-height:1.6;margin-bottom:10px;padding-bottom:10px;border-bottom:1px solid var(--b1);">${r.resumo}</div><div style="font-size:16px;color:var(--ac);text-transform:uppercase;letter-spacing:.1em;margin-bottom:5px;">Tarefas</div>${(r.tarefas||[]).map(t=>`<div style="display:flex;gap:8px;padding:7px 10px;background:var(--bg3);border-radius:8px;margin-bottom:4px;font-size:16px;"><div style="width:11px;height:11px;border-radius:3px;border:1px solid var(--ac);margin-top:1px;flex-shrink:0;"></div><div style="flex:1"><div>${t.titulo}</div><div style="font-size:16px;color:var(--tx3);">${t.responsavel} · ${t.dias}d</div></div></div>`).join('')}<div style="display:flex;gap:6px;margin-top:10px;"><button class="btn bp bs" onclick='importAll(${JSON.stringify(r)},${cid})'>Importar →</button><button class="btn bg bs" onclick="this.closest('.aibox').parentElement.innerHTML=''">Descartar</button></div></div>`;}
function importAll(r,cid){if(typeof r==='string')r=JSON.parse(r);const c=clients.find(x=>x.id===cid);let tc=0;(r.tarefas||[]).forEach(t=>{tasks.push({id:nextIds.t++,title:t.titulo,cid,assign:t.responsavel,date:addD(t.dias),pri:t.prioridade,done:false,trelloStatus:'todo'});tc++;});if(!feeds[cid])feeds[cid]=[];(r.feedItems||[]).forEach(fi=>feeds[cid].unshift({id:nextIds.f++,type:fi.type||'insight',text:fi.text,date:new Date().toLocaleDateString('pt-BR',{day:'2-digit',month:'short',year:'numeric'}),by:'IA',aiGenerated:true}));renderHome();toast(`✓ ${tc} tarefa(s) importada(s)`);setTimeout(()=>showClient(cid),700);}

// ═══════════════════════════ TRELLO ══════════════════════════════════════════
let trelloCfg={key:'',token:'',boardId:''};
function saveTrello(){trelloCfg.key=document.getElementById('tr-key').value.trim();trelloCfg.token=document.getElementById('tr-tok').value.trim();trelloCfg.boardId=document.getElementById('tr-board').value.trim();const el=document.getElementById('tr-conn-st');el.textContent=trelloCfg.key?'Conectado':'Não conectado';el.style.color=trelloCfg.key?'var(--te)':'var(--tx3)';toast('✓ Trello configurado');}
function syncAll(){tasks.filter(t=>!t.done&&!t.trelloId).forEach(t=>{t.trelloId='trello_'+t.id;t.trelloStatus='todo';});toast('✓ Sincronizado');renderTrelloV();}
function renderTrelloV(){const uns=tasks.filter(t=>!t.done&&!t.trelloId);document.getElementById('trello-list').innerHTML=uns.length?uns.map(renderTR).join(''):'<div class="empty"><div>✓</div><div>Tudo sincronizado</div></div>';}

// ═══════════════════════════ HEALTH STATUS ═══════════════════════════════════
function openHealthModal(id){
  hsCid=id;const c=clients.find(x=>x.id===id);hsVal=c.health||'ok';
  document.getElementById('hs-motivo').value=c.healthNote||'';
  document.getElementById('hs-plano').value=c.healthPlan||'';
  ['ok','warn','crit'].forEach(v=>{const el=document.getElementById('hs-'+v);if(!el)return;const hcols={ok:'var(--h-ok-bg)',warn:'var(--h-warn-bg)',crit:'var(--h-crit-bg)'};const bcols={ok:'var(--h-ok-bd)',warn:'var(--h-warn-bd)',crit:'var(--h-crit-bd)'};const tcols={ok:'var(--h-ok-tx)',warn:'var(--h-warn-tx)',crit:'var(--h-crit-tx)'};if(v===hsVal){el.style.background=hcols[v];el.style.borderColor=bcols[v];el.querySelector('div:last-child').style.color=tcols[v];}else{el.style.background='var(--bg4)';el.style.borderColor='transparent';el.querySelector('div:last-child').style.color='var(--tx3)';}});
  openM('m-hs');
}
function selHS(v){hsVal=v;['ok','warn','crit'].forEach(x=>{const el=document.getElementById('hs-'+x);if(!el)return;const hcols={ok:'var(--h-ok-bg)',warn:'var(--h-warn-bg)',crit:'var(--h-crit-bg)'};const bcols={ok:'var(--h-ok-bd)',warn:'var(--h-warn-bd)',crit:'var(--h-crit-bd)'};const tcols={ok:'var(--h-ok-tx)',warn:'var(--h-warn-tx)',crit:'var(--h-crit-tx)'};if(x===v){el.style.background=hcols[v];el.style.borderColor=bcols[v];el.querySelector('div:last-child').style.color=tcols[v];}else{el.style.background='var(--bg4)';el.style.borderColor='transparent';el.querySelector('div:last-child').style.color='var(--tx3)';}});}
function saveHealthStatus(){const c=clients.find(x=>x.id===hsCid);if(!c)return;c.health=hsVal;c.healthNote=document.getElementById('hs-motivo').value.trim();c.healthPlan=document.getElementById('hs-plano').value.trim();if(!feeds[hsCid])feeds[hsCid]=[];feeds[hsCid].unshift({id:nextIds.f++,type:hsVal==='crit'?'alerta':'resultado',text:`Status: ${HEALTH_ICONS[hsVal]} ${HEALTH_LABELS[hsVal]}${c.healthNote?' — '+c.healthNote:''}`,date:new Date().toLocaleDateString('pt-BR',{day:'2-digit',month:'short',year:'numeric'}),by:'Você',aiGenerated:false});closeM('m-hs');renderSB();renderHome();if(curCid===hsCid)showClient(hsCid);toast(`✓ ${HEALTH_LABELS[hsVal]}`);}

// ═══════════════════════════ CRUD ═════════════════════════════════════════════
function saveTask(){const title=document.getElementById('nt-t').value.trim();const cid=parseInt(document.getElementById('nt-cl').value);if(!title||!cid){toast('Preencha título e cliente');return;}tasks.push({id:nextIds.t++,title,cid,assign:document.getElementById('nt-as').value,date:document.getElementById('nt-dt').value,pri:document.getElementById('nt-pr').value,done:false,trelloStatus:'todo'});closeM('m-nt');renderHome();renderAllTasks();if(curCid)renderClientTabs(curCid);if(curGid)renderGroupTabs(curGid);toast('✓ Tarefa criada');}
function saveClient(){const name=document.getElementById('nc-n').value.trim();if(!name){toast('Digite o nome');return;}clients.push({id:nextIds.c++,name,seg:document.getElementById('nc-s').value||'Geral',owner:document.getElementById('nc-ow').value,health:document.getElementById('nc-hs').value||'ok',healthNote:'',color:selC,teto:parseFloat(document.getElementById('nc-te').value)||0,pgto:document.getElementById('nc-pg').value,pgtoD:'',obj:document.getElementById('nc-ob').value||'—',inicio:new Date().toLocaleDateString('pt-BR',{month:'short',year:'numeric'}),canais:[],publico:'—',concorrentes:[],tom:'—',flags:[],naofuncinou:[],sazonalidade:'—',contrato:'Ativo',nps:3,obs:'Conta nova.',verba:{},logo:'',adAccounts:{},lojas:[]});closeM('m-nc');renderSB();renderHome();populateSels();const newCid2=clients[clients.length-1].id;if(confirm('Aplicar checklist de onboarding? (12 tarefas padrão serão criadas)')){applyOnboarding(newCid2);}toast('✓ Cliente adicionado');}
function saveGroup(){const name=document.getElementById('ng-n').value.trim();if(!name){toast('Nome obrigatório');return;}const checked=[...document.querySelectorAll('#ng-cl-check input:checked')].map(i=>parseInt(i.value));if(!checked.length){toast('Selecione ao menos 1 cliente');return;}groups.push({id:nextIds.g++,name,contato:document.getElementById('ng-ct').value.trim(),email:document.getElementById('ng-em').value.trim(),freq:document.getElementById('ng-fr').value,clientIds:checked,color:selC||'#fbbf24',reunioes:[]});closeM('m-ng');renderSB();renderGroups();populateSels();toast('✓ Grupo criado');}
function pickC(el){document.querySelectorAll('.cp').forEach(e=>e.style.border='2px solid transparent');el.style.border='2px solid white';selC=el.dataset.c;}
function editF(cid,field,label,val){efKey=field;efCid=cid;document.getElementById('ef-t').textContent='Editar: '+label;document.getElementById('ef-v').value=val;openM('m-ef');}
function saveField(){if(!efKey||!efCid)return;const c=clients.find(x=>x.id===efCid);if(!c)return;const val=document.getElementById('ef-v').value.trim();if(efKey.startsWith('adAccounts.')){if(!c.adAccounts)c.adAccounts={};c.adAccounts[efKey.split('.')[1]]=val;}else if(efKey==='teto'){c.teto=parseFloat(val)||0;}else{c[efKey]=val;}closeM('m-ef');renderClientTabs(efCid);toast('✓ Atualizado');}
function addLI(cid,list){const v=prompt(list==='flags'?'Novo red flag:':'O que não funcionou:');if(!v)return;const c=clients.find(x=>x.id===cid);c[list].push(v);renderClientTabs(cid);toast('✓ Adicionado');}
function editLI(cid,list,idx,cur){const v=prompt('Editar:',cur);if(!v)return;const c=clients.find(x=>x.id===cid);c[list][idx]=v;renderClientTabs(cid);toast('✓ Atualizado');}

function openVb(id){vbCid=id;document.getElementById('vb-v').value='';openM('m-vb');}
function openVbM(id,m){vbCid=id;const c=clients.find(x=>x.id===id);if(m){document.getElementById('vb-m').value=m;}document.getElementById('vb-v').value=c.verba[m||CUR]||'';openM('m-vb');}
function saveVerba(){const c=clients.find(x=>x.id===vbCid);if(!c)return;const m=document.getElementById('vb-m').value,v=parseFloat(document.getElementById('vb-v').value)||0;c.verba[m]=v;closeM('m-vb');const pct=Math.round(v/c.teto*100);toast(pct>100?`⚠️ ${pct}% do teto!`:pct>85?`⚡ ${pct}%`:`✓ ${pct}% registrado`);if(curCid===vbCid)renderClientTabs(vbCid);renderHome();renderInvest();renderSB();}
function openPayM(id){populateSels();if(id)document.getElementById('np-cl').value=id;document.getElementById('np-venc').value=addD(5);openM('m-np');}
function savePayment(){
  const cid=parseInt(document.getElementById('np-cl').value);
  if(!cid){toast('Selecione cliente');return;}
  const plat=document.getElementById('np-plataforma')?.value||'outro';
  const forma=document.getElementById('np-forma')?.value||'boleto';
  const platLabels={meta:'Meta Ads',google:'Google Ads',linkedin:'LinkedIn Ads',tiktok:'TikTok Ads',youtube:'YouTube Ads',agencia:'Fee agência',outro:'Outro'};
  const formaLabels={boleto:'Boleto',cartao:'Cartão de crédito',pix:'PIX'};
  payments.push({id:nextIds.p++,cid,
    plataforma:plat,platLabel:platLabels[plat]||plat,
    forma:forma,formaLabel:formaLabels[forma]||forma,
    mes:document.getElementById('np-mes').value,
    val:parseFloat(document.getElementById('np-val').value)||0,
    venc:document.getElementById('np-venc').value,
    status:document.getElementById('np-st').value,
    obs:document.getElementById('np-obs')?.value||''
  });
  closeM('m-np');renderPayments();renderSB();
  toast('✓ Pagamento registrado');
  if(curCid===cid)renderClientTabs(cid);
}
function saveUpsell(){const cid=parseInt(document.getElementById('nu-cl').value);const desc=document.getElementById('nu-desc').value.trim();if(!cid||!desc){toast('Preencha cliente e descrição');return;}upsells.push({id:nextIds.u++,cid,tipo:document.getElementById('nu-tipo').value,status:document.getElementById('nu-st').value,val:parseFloat(document.getElementById('nu-val').value)||0,urg:document.getElementById('nu-urg').value,desc,nextStep:document.getElementById('nu-next').value,createdAt:new Date().toLocaleDateString('pt-BR',{day:'2-digit',month:'short',year:'numeric'})});if(!feeds[cid])feeds[cid]=[];feeds[cid].unshift({id:nextIds.f++,type:'insight',text:`Upsell: ${UPSELL_TYPES[document.getElementById('nu-tipo').value]} — ${fmtR(parseFloat(document.getElementById('nu-val').value)||0)}`,date:new Date().toLocaleDateString('pt-BR',{day:'2-digit',month:'short',year:'numeric'}),by:'Você',aiGenerated:false});closeM('m-nu');renderUpsell();renderSB();renderHome();toast('✓ Registrado');if(curCid===cid)renderClientTabs(cid);}
function editLogo(id){const url=prompt('URL da logo (vazio para limpar):',clients.find(x=>x.id===id)?.logo||'');if(url===null)return;const c=clients.find(x=>x.id===id);if(!c)return;c.logo=url.trim();renderSB();renderHome();if(curCid===id)showClient(id);toast(url?'✓ Logo atualizado':'Logo removido');}

// ═══════════════════════════ SIMULATE ════════════════════════════════════════
function simData(c){const base=Math.floor(c.teto/80);const leads=Math.floor(base*(0.7+Math.random()*0.5));const cpl=Math.floor(c.teto/(leads||1));const cplMeta=Math.floor(cpl*(0.85+Math.random()*0.3));const ld=Math.floor((Math.random()-.3)*40);const chs={};c.canais.forEach((ch,i)=>{const sh=i===0?.5:i===1?.3:.2;const sp=Math.floor((c.verba[CUR]||c.teto*.8)*sh);const l=Math.floor(leads*sh*(0.8+Math.random()*.4));chs[ch]={spend:sp,leads:l,cpl:l?Math.floor(sp/l):0,ctr:(1+Math.random()*3).toFixed(2)+'%'};});return{leads,cpl,cplMeta,ld,chs};}

// ═══════════════════════════ IA ANALISTA ══════════════════════════════════════
function renderIATab(id){
  const c=clients.find(x=>x.id===id);if(!c)return;
  const sim=simData(c);
  document.getElementById('tc-7').innerHTML=`
    <div style="background:rgba(212,240,96,.05);border:1px solid rgba(212,240,96,.2);border-radius:var(--rl);padding:14px 16px;margin-bottom:18px;display:flex;align-items:flex-start;gap:12px;">
      <div style="font-size:24px;margin-top:2px;">🤖</div>
      <div>
        <div style="font-size:15px;font-weight:600;color:var(--ac);margin-bottom:3px;">IA Analista — ${c.name}</div>
        <div style="font-size:16px;color:var(--tx2);">A IA lê todos os dados da conta — verba, canais, leads, CPL, histórico de feed, red flags e ficha — e age como um analista sênior: identifica o que está bem, o que precisa melhorar, sugere testes e ações concretas.</div>
      </div>
    </div>
    <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:10px;margin-bottom:16px;">
      <button class="btn bg" style="flex-direction:column;padding:16px;gap:6px;height:auto;border-color:rgba(212,240,96,.3);" onclick="iaAnalise(${id})">
        <span style="font-size:20px;">🔍</span>
        <span style="font-size:16px;font-weight:600;color:var(--ac);">Análise completa</span>
        <span style="font-size:15px;color:var(--tx3);">O que está bem e o que precisa de atenção</span>
      </button>
      <button class="btn bg" style="flex-direction:column;padding:16px;gap:6px;height:auto;border-color:rgba(167,139,250,.3);" onclick="iaSugestoes(${id})">
        <span style="font-size:20px;">💡</span>
        <span style="font-size:16px;font-weight:600;color:var(--pu);">Sugestões e testes</span>
        <span style="font-size:15px;color:var(--tx3);">Testes A/B, ajustes de estratégia, novas abordagens</span>
      </button>
      <button class="btn bg" style="flex-direction:column;padding:16px;gap:6px;height:auto;border-color:rgba(77,217,172,.3);" onclick="iaPlanoMidia(${id})">
        <span style="font-size:20px;">📊</span>
        <span style="font-size:16px;font-weight:600;color:var(--te);">Gerar plano de mídia</span>
        <span style="font-size:15px;color:var(--tx3);">Distribui verba por canal no formato da agência</span>
      </button>
    </div>
    <div id="ia-ctx-${id}" style="margin-bottom:14px;">
      <label class="fl">Contexto adicional para a IA (opcional)</label>
      <textarea class="fta2" id="ia-ctx-text-${id}" placeholder="Ex: CPL do Google subiu 30% essa semana. Meta está performando bem mas queremos testar criativos novos. Cliente quer focar em test-drive para o Corolla Cross..." style="min-height:70px;"></textarea>
    </div>
    <div id="ia-out-${id}"></div>`;
}

async function iaAnalise(id){
  const c=clients.find(x=>x.id===id);
  const sim=simData(c);const r=c.verba['Mar 2025']||0;const pace=calcPace(c);
  const cf=(feeds[id]||[]).slice(0,10).map(f=>`[${f.type}] ${f.text}`).join('\n');
  const ct=tasks.filter(t=>t.cid===id&&!t.done).slice(0,5).map(t=>t.title).join(', ');
  const ctx=document.getElementById('ia-ctx-text-'+id)?.value.trim()||'';
  const el=document.getElementById('ia-out-'+id);
  el.innerHTML=`<div class="aibox"><div class="lbar"></div><div style="font-size:16px;color:var(--tx3);">Analisando a conta como analista sênior...</div></div>`;
  try{
    const resp=await fetch('https://api.anthropic.com/v1/messages',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({model:'claude-sonnet-4-20250514',max_tokens:1200,messages:[{role:'user',content:`Você é um analista sênior de performance digital. Analise a conta "${c.name}" e dê uma análise clara, direta e acionável.

DADOS DA CONTA:
- Segmento: ${c.seg}
- Objetivo: ${c.obj}
- Canais ativos: ${c.canais.join(', ')}
- Teto mensal: R$ ${c.teto}
- Gasto mês atual: R$ ${r} (${r&&c.teto?Math.round(r/c.teto*100):0}% do teto)
- Pace: ${pace.label} — projeção R$ ${pace.projected}
- Leads estimados: ${sim.leads}
- CPL estimado: R$ ${sim.cpl}
- Health status: ${c.health} — ${c.healthNote||'ok'}
- Red flags: ${c.flags.join('; ')||'nenhum'}
- Não funcionou: ${c.naofuncinou.join('; ')||'nenhum'}
- Tom do cliente: ${c.tom}
- Feed recente:\n${cf||'(sem registros)'}
- Tarefas abertas: ${ct||'nenhuma'}
${ctx?`\nContexto adicional do analista: ${ctx}`:''}

Responda em formato estruturado:

## ✅ O que está funcionando
[3-5 pontos positivos com dados]

## ⚠️ Pontos de atenção
[3-5 pontos que precisam de ação, sendo específico]

## 🚨 Alertas imediatos
[Se houver algo urgente, cite. Se não, diga que não há alertas.]

## 📈 Próximos passos recomendados
[3-5 ações concretas com prazo sugerido]

Seja direto, use números, evite genérico. Máx 400 palavras.`}]})});
    const data=await resp.json();const text=data.content.filter(b=>b.type==='text').map(b=>b.text).join('');
    el.innerHTML=`<div class="aibox"><div class="aihdr"><div class="aidot"></div>🔍 Análise completa — ${c.name}</div><div style="font-size:14.5px;color:var(--tx2);line-height:1.8;white-space:pre-wrap;">${text}</div><div style="margin-top:12px;display:flex;gap:7px;"><button class="btn bg bs" onclick="navigator.clipboard.writeText(document.querySelector('#ia-out-${id} pre, #ia-out-${id} .ftext')?.textContent||'').then(()=>toast('✓ Copiado'))">Copiar</button><button class="btn bp bs" onclick="iaVirarTarefas(${id},\`${text.replace(/`/g,"'")}\`)">→ Virar tarefas</button></div></div>`;
    toast('✓ Análise pronta');
  }catch(e){el.innerHTML=`<div class="aibox"><div style="color:var(--co);font-size:16px;">Erro: configure a API. ${e.message}</div></div>`;}
}

async function iaSugestoes(id){
  const c=clients.find(x=>x.id===id);
  const sim=simData(c);const r=c.verba['Mar 2025']||0;
  const ctx=document.getElementById('ia-ctx-text-'+id)?.value.trim()||'';
  const el=document.getElementById('ia-out-'+id);
  el.innerHTML=`<div class="aibox"><div class="lbar"></div><div style="font-size:16px;color:var(--tx3);">Gerando sugestões e testes...</div></div>`;
  try{
    const resp=await fetch('https://api.anthropic.com/v1/messages',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({model:'claude-sonnet-4-20250514',max_tokens:1000,messages:[{role:'user',content:`Você é um estrategista de performance digital. Para a conta "${c.name}" (${c.seg}), gere sugestões concretas e testes para o próximo período.

Contexto: objetivo ${c.obj}, canais ${c.canais.join(', ')}, verba R$ ${c.teto}/mês, CPL estimado R$ ${sim.cpl}, ${c.flags.length?'red flags: '+c.flags.join('; '):'sem red flags'}, não funcionou: ${c.naofuncinou.join('; ')||'sem registro'}.${ctx?'\nContexto adicional: '+ctx:''}

Formato:

## 🧪 Testes para rodar agora
[3-4 testes A/B ou experimentos específicos com hipótese e como medir]

## 🔄 Ajustes de estratégia
[3-4 mudanças táticas nas campanhas com justificativa]

## 📣 Ideias de criativos
[3-4 conceitos ou ângulos de mensagem para testar, específicos para este cliente]

## 🎯 Segmentação e audiências
[2-3 sugestões de audiências ou segmentações não exploradas]

## 🚀 Oportunidades de crescimento
[2-3 oportunidades de escala ou novos canais com potencial]

Seja específico. Use o segmento e o histórico do cliente. Máx 400 palavras.`}]})});
    const data=await resp.json();const text=data.content.filter(b=>b.type==='text').map(b=>b.text).join('');
    el.innerHTML=`<div class="aibox"><div class="aihdr"><div class="aidot"></div>💡 Sugestões e testes — ${c.name}</div><div style="font-size:14.5px;color:var(--tx2);line-height:1.8;white-space:pre-wrap;">${text}</div><div style="margin-top:12px;display:flex;gap:7px;"><button class="btn bg bs" onclick="navigator.clipboard.writeText(this.closest('.aibox').querySelector('div+div').textContent).then(()=>toast('✓ Copiado'))">Copiar</button><button class="btn bp bs" onclick="iaVirarTarefas(${id},\`${text.replace(/`/g,"'")}\`)">→ Virar tarefas</button></div></div>`;
    toast('✓ Sugestões prontas');
  }catch(e){el.innerHTML=`<div class="aibox"><div style="color:var(--co);font-size:16px;">Erro: ${e.message}</div></div>`;}
}

async function iaPlanoMidia(id){
  const c=clients.find(x=>x.id===id);const sim=simData(c);
  const ctx=document.getElementById('ia-ctx-text-'+id)?.value.trim()||'';
  const el=document.getElementById('ia-out-'+id);
  // Get next month name
  const nextMon=new Date();nextMon.setMonth(nextMon.getMonth()+1);
  const mesNome=nextMon.toLocaleDateString('pt-BR',{month:'long',year:'numeric'});
  const mesLabel=nextMon.toLocaleDateString('pt-BR',{month:'short',year:'numeric'}).replace('. ','/').replace('.','/');
  el.innerHTML=`<div class="aibox"><div class="lbar"></div><div style="font-size:16px;color:var(--tx3);">Gerando plano de mídia para ${mesNome}...</div></div>`;
  try{
    const resp=await fetch('https://api.anthropic.com/v1/messages',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({model:'claude-sonnet-4-20250514',max_tokens:1600,messages:[{role:'user',content:`Gere um plano de mídia mensal completo para o cliente "${c.name}" referente ao mês de ${mesNome}.

DADOS DA CONTA:
- Segmento: ${c.seg}
- Objetivo principal: ${c.obj}
- Canais ativos: ${c.canais.join(', ')}
- Teto de investimento: R$ ${c.teto}
- Público-alvo: ${c.publico}
- Tom: ${c.tom}
- Sazonalidade: ${c.sazonalidade}
- CPL estimado atual: R$ ${sim.cpl}
- Não funcionou: ${c.naofuncinou.join(', ')||'nenhum'}
- Red flags: ${c.flags.join(', ')||'nenhum'}
${ctx?`- Briefing do analista: ${ctx}`:''}

FORMATO DO PLANO (siga exatamente):
Gere uma tabela de plano de mídia com as seguintes colunas separadas por | :
Veículo | Fase do Funil | Formato | STATUS | Tema | Grupo de Anúncio | Orçamento | Impressões Est. | Cliques Est. | CPL Meta | Objetivo da campanha

Regras:
- Distribua o teto R$ ${c.teto} entre os canais de forma estratégica
- Inclua linhas para cada canal ativo
- Use status ATIVO para campanhas mantidas e CRIAÇÃO para campanhas novas
- Fases: Topo (branding/reconhecimento), Meio (consideração), Fundo (conversão)
- Calcule impressões e cliques com base em benchmarks realistas do mercado brasileiro
- Inclua linha de TOTAL por canal e TOTAL GERAL no final

Depois da tabela, adicione:

## Estratégia do mês
[3-5 bullets com direcionamento estratégico específico para este cliente neste mês]

## Criativos prioritários
[Liste os 3-4 criativos mais importantes para o mês com formato e mensagem]

## Metas do mês
- Leads: [X]
- CPL médio: R$ [X]
- CPM médio: R$ [X]
- Taxa de conversão: [X]%`}]})});
    const data=await resp.json();const text=data.content.filter(b=>b.type==='text').map(b=>b.text).join('');
    // Convert markdown table to HTML
    const html=markdownToHTML(text);
    el.innerHTML=`<div class="aibox"><div class="aihdr"><div class="aidot"></div>📊 Plano de Mídia — ${c.name} — ${mesLabel}</div>
      <div style="overflow-x:auto;margin-bottom:12px;">${html}</div>
      <div style="display:flex;gap:7px;">
        <button class="btn bg bs" onclick="navigator.clipboard.writeText(document.getElementById('ia-out-${id}').querySelector('.aibox div+div').innerText).then(()=>toast('✓ Copiado'))">Copiar tabela</button>
        <button class="btn bp bs" onclick="exportPlano(${id},'${mesLabel}')">📥 Baixar como texto</button>
      </div>
    </div>`;
    toast('✓ Plano de mídia gerado');
  }catch(e){el.innerHTML=`<div class="aibox"><div style="color:var(--co);font-size:16px;">Erro: ${e.message}</div></div>`;}
}

function markdownToHTML(text){
  // Convert markdown table rows to styled HTML table
  const lines=text.split('\n');
  let result='';let inTable=false;let tableHTML='';
  for(const line of lines){
    if(line.includes('|')&&line.trim().startsWith('|')){
      if(!inTable){inTable=true;tableHTML=`<table style="width:100%;border-collapse:collapse;font-size:15px;margin-bottom:12px;">`;}
      const cells=line.split('|').filter((_,i,a)=>i>0&&i<a.length-1).map(c=>c.trim());
      const isHeader=cells.some(c=>c.length>0)&&lines[lines.indexOf(line)+1]?.includes('---');
      const isSep=cells.every(c=>c.replace(/-/g,'').replace(/:/g,'').trim()==='');
      if(!isSep){
        const tag=isHeader?'th':'td';
        const rowStyle=isHeader?'background:var(--bg4);':'';
        const cellStyle=tag==='th'?'padding:7px 10px;text-align:left;font-size:16px;text-transform:uppercase;letter-spacing:.06em;color:var(--tx3);font-weight:600;border-bottom:1px solid var(--b2);':'padding:6px 10px;border-bottom:1px solid var(--b1);color:var(--tx2);';
        tableHTML+=`<tr style="${rowStyle}">${cells.map(c=>{
          const isVal=c.startsWith('R$')||c.match(/^\d/);
          const isSt=c==='ATIVO'||c==='CRIAÇÃO'||c==='PAUSADO';
          const stC=c==='ATIVO'?'background:rgba(77,217,172,.12);color:var(--te);':c==='CRIAÇÃO'?'background:rgba(251,191,36,.12);color:var(--am);':'';
          return`<${tag} style="${cellStyle}${isVal?'font-family:DM Mono,monospace;font-weight:600;color:var(--ac);':''}${isSt?stC:''}">${c}</${tag}>`;
        }).join('')}</tr>`;
      }
    } else {
      if(inTable){result+=tableHTML+'</table>';inTable=false;tableHTML='';}
      // Convert markdown headings and bold
      let l=line.replace(/^## (.*)/,'<div style="font-size:15px;font-weight:700;font-family:Syne,sans-serif;color:var(--tx);margin:14px 0 6px;">$1</div>');
      l=l.replace(/^### (.*)/,'<div style="font-size:16px;font-weight:600;color:var(--ac);margin:10px 0 4px;">$1</div>');
      l=l.replace(/\*\*(.*?)\*\*/g,'<strong>$1</strong>');
      l=l.replace(/^[-•]\s+(.*)/,'<div style="font-size:16px;color:var(--tx2);padding:3px 0 3px 12px;border-left:2px solid var(--b2);margin:3px 0;">$1</div>');
      if(l.trim())result+=`<div style="font-size:16px;color:var(--tx2);line-height:1.7;">${l}</div>`;
    }
  }
  if(inTable)result+=tableHTML+'</table>';
  return result;
}

async function iaVirarTarefas(id,text){
  const c=clients.find(x=>x.id===id);
  toast('Convertendo em tarefas...');
  try{
    const resp=await fetch('https://api.anthropic.com/v1/messages',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({model:'claude-sonnet-4-20250514',max_tokens:600,messages:[{role:'user',content:`Extraia ações concretas desta análise e converta em tarefas. JSON apenas:\n{"tarefas":[{"titulo":"...","responsavel":"Ana|Pedro|Carol|Renan|Bianca","dias":3,"prioridade":"high|med|low"}]}\n\nAnálise:\n${text.substring(0,2000)}`}]})});
    const data=await resp.json();const r=JSON.parse(data.content[0].text.replace(/```json|```/g,'').trim());
    let tc=0;(r.tarefas||[]).forEach(t=>{tasks.push({id:nextIds.t++,title:t.titulo,cid:id,assign:t.responsavel,date:addD(t.dias),pri:t.prioridade,done:false,trelloStatus:'todo'});tc++;});
    renderHome();toast(`✓ ${tc} tarefas criadas`);
  }catch(e){toast('Configure a API para converter tarefas');}
}

function exportPlano(id,mes){
  const c=clients.find(x=>x.id===id);
  const el=document.getElementById('ia-out-'+id);
  const text=el?.innerText||'';
  const blob=new Blob([`PLANO DE MÍDIA — ${c.name} — ${mes}\nAgência ABM\n\n${text}`],{type:'text/plain;charset=utf-8'});
  const a=document.createElement('a');a.href=URL.createObjectURL(blob);a.download=`Plano_Midia_${c.name.replace(/\s/g,'_')}_${mes}.txt`;a.click();
  toast('✓ Download iniciado');
}

// ═══════════════════════════ MOBILE SIDEBAR ══════════════════════════════════
function toggleSB(){
  const sb=document.getElementById('sidebar');
  const ov=document.getElementById('sb-overlay');
  sb.classList.toggle('open');
  ov.classList.toggle('show');
}
function closeSB(){
  document.getElementById('sidebar').classList.remove('open');
  document.getElementById('sb-overlay').classList.remove('show');
}
function setMobTitle(t,s){
  const el=document.getElementById('mob-title');
  if(el)el.textContent=s?s:t;
  const tEl=document.getElementById('tb-t');
  if(tEl)tEl.textContent=t;
}


// ═══════════════════════════ PERFORMANCE REAL (ENTRADA MANUAL) ═══════════════
// Estrutura: perfData[cid][semana] = {canal, plataforma, crm, validos, motivo}
let perfData = {
  3: {
    '2025-W11': [{canal:'Meta Ads',plat:48,crm:31,validos:22,motivo:'Leads de concurso cultural filtrados'},
                 {canal:'Google Ads',plat:22,crm:19,validos:17,motivo:''}],
    '2025-W10': [{canal:'Meta Ads',plat:52,crm:38,validos:29,motivo:''},
                 {canal:'Google Ads',plat:18,crm:16,validos:15,motivo:''}],
  },
  9: {
    '2025-W11': [{canal:'Meta Ads',plat:34,crm:21,validos:18,motivo:'Leads inválidos — número fora de área'},
                 {canal:'Google Ads',plat:8,crm:7,validos:7,motivo:''}],
  }
};

function getWeekStr(d){
  const dt=d||new Date();
  const yr=dt.getFullYear();
  const start=new Date(yr,0,1);
  const wk=Math.ceil((((dt-start)/86400000)+start.getDay()+1)/7);
  return `${yr}-W${String(wk).padStart(2,'0')}`;
}
function getWeekLabel(wstr){
  const [yr,wn]=wstr.split('-W');
  const d=new Date(parseInt(yr),0,1+((parseInt(wn)-1)*7));
  return `Semana ${wn} · ${d.toLocaleDateString('pt-BR',{day:'2-digit',month:'short'})}`;
}

function renderLeadQualityTab(id){
  const c=clients.find(x=>x.id===id);if(!c)return;
  const el=document.getElementById('tc-lq');if(!el)return;
  const data=perfData[id]||{};
  const weeks=Object.keys(data).sort().reverse();
  const curW=getWeekStr();

  // Stats geral
  let totalPlat=0,totalCrm=0,totalVal=0,entries=0;
  Object.values(data).forEach(rows=>rows.forEach(r=>{totalPlat+=r.plat;totalCrm+=r.crm;totalVal+=r.validos;entries++;}));
  const taxaCrm=totalPlat?Math.round(totalCrm/totalPlat*100):0;
  const taxaVal=totalCrm?Math.round(totalVal/totalCrm*100):0;
  const taxaGeral=totalPlat?Math.round(totalVal/totalPlat*100):0;

  el.innerHTML=`
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px;flex-wrap:wrap;gap:10px;">
      <div>
        <div class="sh-t">Qualidade de Lead — ${c.name}</div>
        <div style="font-size:15px;color:var(--tx3);margin-top:2px;">Plataforma vs CRM vs Leads válidos · preenchimento manual ou via planilha</div>
      </div>
      <button class="btn bp bs" onclick="openLQModal(${id})">+ Registrar semana</button>
    </div>

    ${entries>0?`
    <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:10px;margin-bottom:18px;">
      <div class="sc"><div class="sc-l">Leads plataforma</div><div class="sc-v" style="color:var(--bl)">${totalPlat}</div><div class="sc-s">total registrado</div></div>
      <div class="sc"><div class="sc-l">Chegaram no CRM</div><div class="sc-v" style="color:var(--am)">${totalCrm}</div><div class="sc-s">${taxaCrm}% do total</div></div>
      <div class="sc"><div class="sc-l">Leads válidos</div><div class="sc-v" style="color:var(--te)">${totalVal}</div><div class="sc-s">${taxaVal}% dos recebidos</div></div>
      <div class="sc"><div class="sc-l">Taxa real geral</div><div class="sc-v" style="color:${taxaGeral<50?'var(--co)':taxaGeral<70?'var(--am)':'var(--te)'}">${taxaGeral}%</div><div class="sc-s">plat → válido</div></div>
    </div>
    ${taxaGeral<60?`<div style="padding:10px 14px;background:var(--h-warn-bg);border:1px solid var(--h-warn-bd);border-radius:var(--rl);margin-bottom:14px;font-size:16px;color:var(--am);">⚠️ Taxa de aproveitamento abaixo de 60% — revisar qualidade da segmentação e criativos.</div>`:''}
    `:''}

    <div style="background:var(--bg2);border:1px solid var(--b1);border-radius:var(--rl);overflow:hidden;margin-bottom:14px;">
      <div style="padding:12px 16px;border-bottom:1px solid var(--b1);display:flex;gap:10px;align-items:center;">
        <div style="font-size:16px;font-weight:600;font-family:'Syne',sans-serif;flex:1;">Histórico por semana</div>
        <div style="font-size:16px;color:var(--tx3);">Canal · Plat → CRM → Válidos</div>
      </div>
      ${weeks.length?weeks.map(w=>{
        const rows=data[w]||[];
        const wp=rows.reduce((s,r)=>s+r.plat,0);
        const wc=rows.reduce((s,r)=>s+r.crm,0);
        const wv=rows.reduce((s,r)=>s+r.validos,0);
        const pct=wp?Math.round(wv/wp*100):0;
        const col=pct<50?'var(--co)':pct<70?'var(--am)':'var(--te)';
        return`<div style="padding:12px 16px;border-bottom:1px solid var(--b1);">
          <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:8px;">
            <div style="font-size:16px;font-weight:600;">${getWeekLabel(w)}</div>
            <div style="font-size:15px;color:${col};font-weight:600;">${wp} → ${wc} → ${wv} (${pct}% útil)</div>
          </div>
          ${rows.map(r=>{
            const rPct=r.plat?Math.round(r.validos/r.plat*100):0;
            const rCol=rPct<50?'var(--co)':rPct<70?'var(--am)':'var(--te)';
            const lossPlat=r.plat-r.crm;
            const lossCrm=r.crm-r.validos;
            return`<div style="display:grid;grid-template-columns:120px 1fr auto;gap:10px;align-items:center;padding:5px 0;border-top:1px solid var(--b1);">
              <span style="font-size:15px;color:var(--tx2);">${r.canal}</span>
              <div style="display:flex;align-items:center;gap:8px;font-size:15px;">
                <span style="color:var(--bl);font-family:'DM Mono',monospace;font-weight:600;">${r.plat}</span>
                <span style="color:var(--tx3);">→</span>
                <span style="color:var(--am);font-family:'DM Mono',monospace;font-weight:600;">${r.crm}</span>
                ${lossPlat>0?`<span style="font-size:16px;color:var(--co);">(-${lossPlat} perdidos na plat)</span>`:''}
                <span style="color:var(--tx3);">→</span>
                <span style="color:var(--te);font-family:'DM Mono',monospace;font-weight:600;">${r.validos}</span>
                ${lossCrm>0?`<span style="font-size:16px;color:var(--am);">(-${lossCrm} inválidos)</span>`:''}
                ${r.motivo?`<span style="font-size:16px;color:var(--tx3);font-style:italic;">${r.motivo}</span>`:''}
              </div>
              <span style="font-size:15px;font-weight:700;color:${rCol};">${rPct}%</span>
            </div>`;
          }).join('')}
        </div>`;
      }).join(''):`<div class="empty" style="padding:32px;"><div style="font-size:28px;margin-bottom:8px;">📊</div><div style="font-size:15px;color:var(--tx2);">Nenhum registro ainda</div><div style="font-size:15px;color:var(--tx3);margin-top:4px;">Registre os dados da semana para acompanhar a qualidade dos leads</div></div>`}
    </div>

    <div style="background:var(--bg2);border:1px solid var(--b1);border-radius:var(--rl);padding:16px;">
      <div class="fs-t" style="margin-bottom:10px;">Como funciona o preenchimento</div>
      <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:10px;font-size:16px;">
        <div style="padding:10px;background:var(--bg3);border-radius:8px;"><div style="color:var(--bl);font-weight:600;margin-bottom:4px;">📱 Plataforma</div><div style="color:var(--tx2);">Número que o Meta/Google reporta. Pega no ads manager.</div></div>
        <div style="padding:10px;background:var(--bg3);border-radius:8px;"><div style="color:var(--am);font-weight:600;margin-bottom:4px;">📋 CRM / planilha</div><div style="color:var(--tx2);">Quantos chegaram de fato no cliente. CRM, planilha, WhatsApp — o que o cliente usar.</div></div>
        <div style="padding:10px;background:var(--bg3);border-radius:8px;"><div style="color:var(--te);font-weight:600;margin-bottom:4px;">✓ Leads válidos</div><div style="color:var(--tx2);">Dos que chegaram, quantos eram reais: nome certo, telefone válido, perfil do produto.</div></div>
      </div>
    </div>`;
}

let lqCid=null;
function openLQModal(cid){
  lqCid=cid;
  const c=clients.find(x=>x.id===cid);
  document.getElementById('lq-title').textContent='Registrar leads — '+c.name;
  // Populate canal options
  const rows=document.getElementById('lq-rows');
  rows.innerHTML=c.canais.map((canal,i)=>`
    <div style="background:var(--bg3);border-radius:9px;padding:12px;margin-bottom:8px;">
      <div style="font-size:16px;font-weight:600;color:var(--tx2);margin-bottom:10px;">${canal}</div>
      <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:8px;margin-bottom:8px;">
        <div><label class="fl">Plataforma</label><input class="fi" id="lq-plat-${i}" type="number" placeholder="0" min="0"></div>
        <div><label class="fl">CRM / planilha</label><input class="fi" id="lq-crm-${i}" type="number" placeholder="0" min="0"></div>
        <div><label class="fl">Válidos</label><input class="fi" id="lq-val-${i}" type="number" placeholder="0" min="0"></div>
      </div>
      <input class="fi" id="lq-mot-${i}" placeholder="Motivo das perdas (opcional)...">
      <input type="hidden" id="lq-canal-${i}" value="${canal}">
    </div>`).join('');
  document.getElementById('lq-week').value=getWeekStr();
  openM('m-lq');
}

function saveLQ(){
  const c=clients.find(x=>x.id===lqCid);if(!c)return;
  const week=document.getElementById('lq-week').value.trim()||getWeekStr();
  const rows=[];
  c.canais.forEach((canal,i)=>{
    const plat=parseInt(document.getElementById('lq-plat-'+i)?.value)||0;
    const crm=parseInt(document.getElementById('lq-crm-'+i)?.value)||0;
    const validos=parseInt(document.getElementById('lq-val-'+i)?.value)||0;
    const motivo=document.getElementById('lq-mot-'+i)?.value.trim()||'';
    if(plat>0||crm>0)rows.push({canal,plat,crm,validos,motivo});
  });
  if(!rows.length){toast('Preencha ao menos um canal');return;}
  if(!perfData[lqCid])perfData[lqCid]={};
  perfData[lqCid][week]=rows;
  // Add to feed
  if(!feeds[lqCid])feeds[lqCid]=[];
  const tot_p=rows.reduce((s,r)=>s+r.plat,0);
  const tot_v=rows.reduce((s,r)=>s+r.validos,0);
  const pct=tot_p?Math.round(tot_v/tot_p*100):0;
  feeds[lqCid].unshift({id:nextIds.f++,type:'resultado',text:`Qualidade de lead ${getWeekLabel(week)}: ${tot_p} plataforma → ${tot_v} válidos (${pct}%)`,date:new Date().toLocaleDateString('pt-BR',{day:'2-digit',month:'short',year:'numeric'}),by:'Você',aiGenerated:false});
  closeM('m-lq');
  toast(`✓ Semana registrada — ${pct}% de aproveitamento`);
  renderLeadQualityTab(lqCid);
  renderHome();
}

// ═══════════════════════════ PERFORMANCE REAL (DADOS SEMANAIS) ════════════════
// Dados reais inseridos manualmente pelo analista
let realPerf = {
  3: { 'Mar 2025': [{semana:'W10',canal:'Meta Ads',leads:52,cpl:280,gasto:14560},{semana:'W10',canal:'Google Ads',leads:18,cpl:420,gasto:7560},{semana:'W11',canal:'Meta Ads',leads:48,cpl:295,gasto:14160},{semana:'W11',canal:'Google Ads',leads:22,cpl:400,gasto:8800}]},
};
let rpCid=null;
function openRPModal(cid){
  rpCid=cid;
  const c=clients.find(x=>x.id===cid);
  document.getElementById('rp-title').textContent='Registrar performance — '+c.name;
  const rows=document.getElementById('rp-rows');
  rows.innerHTML=c.canais.map((canal,i)=>`
    <div style="background:var(--bg3);border-radius:9px;padding:12px;margin-bottom:8px;">
      <div style="font-size:16px;font-weight:600;color:var(--tx2);margin-bottom:10px;">${canal}</div>
      <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:8px;">
        <div><label class="fl">Leads</label><input class="fi" id="rp-leads-${i}" type="number" placeholder="0"></div>
        <div><label class="fl">CPL (R$)</label><input class="fi" id="rp-cpl-${i}" type="number" placeholder="0"></div>
        <div><label class="fl">Gasto (R$)</label><input class="fi" id="rp-gasto-${i}" type="number" placeholder="0"></div>
      </div>
      <input type="hidden" id="rp-canal-${i}" value="${canal}">
    </div>`).join('');
  document.getElementById('rp-mes').value='Mar 2025';
  document.getElementById('rp-sem').value=`W${getWeekStr().split('-W')[1]}`;
  openM('m-rp');
}
function saveRP(){
  const c=clients.find(x=>x.id===rpCid);if(!c)return;
  const mes=document.getElementById('rp-mes').value||'Mar 2025';
  const sem=document.getElementById('rp-sem').value||getWeekStr();
  const rows=[];
  c.canais.forEach((canal,i)=>{
    const leads=parseInt(document.getElementById('rp-leads-'+i)?.value)||0;
    const cpl=parseFloat(document.getElementById('rp-cpl-'+i)?.value)||0;
    const gasto=parseFloat(document.getElementById('rp-gasto-'+i)?.value)||0;
    if(leads>0||gasto>0)rows.push({semana:sem,canal,leads,cpl,gasto});
  });
  if(!rows.length){toast('Preencha ao menos um canal');return;}
  if(!realPerf[rpCid])realPerf[rpCid]={};
  if(!realPerf[rpCid][mes])realPerf[rpCid][mes]=[];
  // Remove existing entries for this week
  realPerf[rpCid][mes]=realPerf[rpCid][mes].filter(r=>r.semana!==sem);
  realPerf[rpCid][mes].push(...rows);
  closeM('m-rp');
  const totLeads=rows.reduce((s,r)=>s+r.leads,0);
  toast(`✓ Performance salva — ${totLeads} leads registrados`);
  if(curCid===rpCid)renderClientTabs(rpCid);
}

// ═══════════════════════════ NOTIFICAÇÕES / ALERTAS ═══════════════════════════
function getAlerts(){
  const alerts=[];
  const now=new Date();
  clients.forEach(c=>{
    // Pace acelerado sem HC recente
    const pace=calcPace(c);
    const hcs=healthChecks[c.id]||[];
    if(pace.alert&&hcs.length===0)alerts.push({type:'warn',icon:'⚠️',msg:`${c.name}: pace acelerado e sem health check registrado`,cid:c.id});
    // Briefings vencidos
    briefs.filter(b=>b.cid===c.id&&b.status!=='done').forEach(b=>{if(b.prazo<addD(0))alerts.push({type:'crit',icon:'🔴',msg:`Briefing vencido: "${b.campanha}" — ${c.name}`,cid:c.id});});
    // Upsells parados
    upsells.filter(u=>u.cid===c.id&&u.status==='identified').forEach(u=>{alerts.push({type:'info',icon:'↑',msg:`Upsell parado: ${UPSELL_TYPES[u.tipo]||u.tipo} — ${c.name} (${fmtR(u.val)})`,cid:c.id});});
    // Pagamentos vencidos
    payments.filter(p=>p.cid===c.id&&p.status==='overdue').forEach(p=>{alerts.push({type:'crit',icon:'$',msg:`Pagamento vencido: ${c.name} — ${fmtR(p.val)}`,cid:c.id});});
    // Lead quality taxa baixa
    if(perfData[c.id]){
      const lastW=Object.keys(perfData[c.id]).sort().reverse()[0];
      if(lastW){
        const rows=perfData[c.id][lastW];
        const tp=rows.reduce((s,r)=>s+r.plat,0);const tv=rows.reduce((s,r)=>s+r.validos,0);
        if(tp>0&&tv/tp<0.5)alerts.push({type:'warn',icon:'📊',msg:`${c.name}: taxa de qualidade de lead abaixo de 50% (${Math.round(tv/tp*100)}%)`,cid:c.id});
      }
    }
  });
  return alerts;
}

function renderAlertsView(){
  const el=document.getElementById('view-alerts');if(!el)return;
  const alerts=getAlerts();
  const cols={crit:'var(--co)',warn:'var(--am)',info:'var(--bl)'};
  const bgs={crit:'var(--h-crit-bg)',warn:'var(--h-warn-bg)',info:'rgba(96,165,250,.07)'};
  const bds={crit:'var(--h-crit-bd)',warn:'var(--h-warn-bd)',info:'rgba(96,165,250,.25)'};
  el.innerHTML=`
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px;">
      <div class="sh-t">Central de alertas</div>
      <span style="font-size:15px;color:var(--tx3);">${alerts.length} alertas ativos</span>
    </div>
    ${alerts.length?alerts.map(a=>`
      <div style="display:flex;align-items:flex-start;gap:12px;padding:12px 16px;background:${bgs[a.type]};border:1px solid ${bds[a.type]};border-radius:var(--rl);margin-bottom:8px;cursor:pointer;" onclick="showClient(${a.cid})">
        <span style="font-size:18px;flex-shrink:0;">${a.icon}</span>
        <div style="flex:1;font-size:14.5px;color:${cols[a.type]};line-height:1.5;">${a.msg}</div>
        <span style="font-size:16px;color:var(--tx3);flex-shrink:0;">Ver →</span>
      </div>`).join(''):`
      <div class="empty" style="padding:48px;border:1px dashed var(--b2);border-radius:var(--rl);">
        <div style="font-size:32px;margin-bottom:10px;">✓</div>
        <div style="font-size:16px;color:var(--tx2);">Nenhum alerta no momento</div>
        <div style="font-size:16px;color:var(--tx3);margin-top:4px;">Todas as contas estão em dia</div>
      </div>`}
    <div style="margin-top:18px;padding:14px 16px;background:var(--bg2);border:1px solid var(--b1);border-radius:var(--rl);">
      <div style="font-size:16px;font-weight:600;font-family:'Syne',sans-serif;margin-bottom:10px;">📋 Digest semanal</div>
      <div style="font-size:16px;color:var(--tx2);margin-bottom:10px;">Resumo de toda a operação para compartilhar com o time.</div>
      <button class="btn bp bs" onclick="genDigest()">Gerar digest →</button>
      <div id="digest-out" style="margin-top:10px;"></div>
    </div>`;
}

function genDigest(){
  const crits=clients.filter(c=>c.health==='crit');
  const warns=clients.filter(c=>c.health==='warn');
  const openT=tasks.filter(t=>!t.done);
  const overT=tasks.filter(t=>!t.done&&t.date<addD(0));
  const bOpen=briefs.filter(b=>b.status!=='done');
  const uOpen=upsells.filter(u=>u.status==='identified');
  const pOver=payments.filter(p=>p.status==='overdue');
  const digest=`📊 DIGEST SEMANAL — Raio-X · ABM
${new Date().toLocaleDateString('pt-BR',{weekday:'long',day:'2-digit',month:'long',year:'numeric'})}
${'─'.repeat(44)}

🔴 CRÍTICOS (${crits.length})
${crits.length?crits.map(c=>`  • ${c.name} — ${c.healthNote}`).join('\n'):'  Nenhum'}

🟡 ATENÇÃO (${warns.length})
${warns.length?warns.map(c=>`  • ${c.name} — ${c.healthNote}`).join('\n'):'  Nenhum'}

📋 TAREFAS
  • Total abertas: ${openT.length}
  • Vencidas: ${overT.length}
${overT.slice(0,3).map(t=>`    ↳ ${t.title} (${clients.find(c=>c.id===t.cid)?.name||''})`).join('\n')}

✦ BRIEFINGS EM ANDAMENTO: ${bOpen.length}
${bOpen.slice(0,3).map(b=>`  • ${briefTitle(b)} — ${BRIEF_STATUS_LABELS[b.status]}`).join('\n')}

↑ UPSELL IDENTIFICADO: ${uOpen.length} oportunidade(s)
${uOpen.slice(0,3).map(u=>`  • ${clients.find(c=>c.id===u.cid)?.name||''} — ${UPSELL_TYPES[u.tipo]} · ${fmtR(u.val)}`).join('\n')}

💰 PAGAMENTOS VENCIDOS: ${pOver.length}
${pOver.map(p=>`  • ${clients.find(c=>c.id===p.cid)?.name||''} — ${fmtR(p.val)}`).join('\n')}`;

  const el=document.getElementById('digest-out');
  el.innerHTML=`<pre style="font-size:11.5px;color:var(--tx2);line-height:1.8;padding:14px;background:var(--bg3);border-radius:9px;white-space:pre-wrap;border:1px solid var(--b1);">${digest}</pre>
    <button class="btn bg bs" style="margin-top:8px;" onclick="navigator.clipboard.writeText(document.querySelector('#digest-out pre').textContent).then(()=>toast('✓ Digest copiado'))">Copiar</button>`;
}

// ═══════════════════════════ ONBOARDING CHECKLIST ════════════════════════════
const ONBOARDING_TASKS=[
  {title:'Configurar conta Meta Ads e conceder acesso à agência',days:1,pri:'high'},
  {title:'Configurar conta Google Ads e conceder acesso à agência',days:1,pri:'high'},
  {title:'Definir meta de CPL e volume de leads mensais',days:2,pri:'high'},
  {title:'Alinhar tom e identidade visual — receber brand guide',days:2,pri:'high'},
  {title:'Criar primeiro briefing criativo',days:3,pri:'high'},
  {title:'Fazer reunião de kick-off com o cliente',days:3,pri:'high'},
  {title:'Cadastrar lojas / unidades do cliente',days:3,pri:'med'},
  {title:'Preencher ficha completa (flags, o que não funcionou)',days:4,pri:'med'},
  {title:'Fazer primeiro health check',days:7,pri:'med'},
  {title:'Configurar UTMs e rastreamento de conversão',days:5,pri:'high'},
  {title:'Solicitar acesso ao CRM ou planilha de leads',days:4,pri:'med'},
  {title:'Subir primeiros criativos para aprovação',days:7,pri:'high'},
];

function applyOnboarding(cid){
  const c=clients.find(x=>x.id===cid);if(!c)return;
  const assignee=c.owner||'Ana';
  let added=0;
  ONBOARDING_TASKS.forEach(t=>{
    if(!tasks.find(x=>x.cid===cid&&x.title===t.title)){
      tasks.push({id:nextIds.t++,title:t.title,cid,assign:assignee,date:addD(t.days),pri:t.pri,done:false,trelloStatus:'todo'});
      added++;
    }
  });
  renderHome();if(curCid===cid)renderClientTabs(cid);
  toast(`✓ ${added} tarefas de onboarding criadas para ${c.name}`);
}

// ═══════════════════════════ HISTÓRICO CPL ════════════════════════════════════
function renderCPLChart(id){
  const c=clients.find(x=>x.id===id);if(!c)return'';
  const perf=realPerf[id]||{};
  const months=Object.keys(perf).sort();
  if(!months.length)return`<div style="padding:20px;text-align:center;color:var(--tx3);font-size:16px;">Nenhum dado real registrado ainda.<br><button class="btn bp bs" style="margin-top:8px;" onclick="openRPModal(${id})">+ Registrar performance</button></div>`;
  const allData=[];
  months.forEach(m=>{
    const rows=perf[m];
    const weeks=[...new Set(rows.map(r=>r.semana))].sort();
    weeks.forEach(w=>{
      const wRows=rows.filter(r=>r.semana===w);
      const tLeads=wRows.reduce((s,r)=>s+r.leads,0);
      const tGasto=wRows.reduce((s,r)=>s+r.gasto,0);
      const cpl=tLeads?Math.round(tGasto/tLeads):0;
      allData.push({label:`${m} ${w}`,cpl,leads:tLeads,gasto:tGasto});
    });
  });
  const maxCpl=Math.max(...allData.map(d=>d.cpl),1);
  const bars=allData.map((d,i)=>{
    const pct=Math.round(d.cpl/maxCpl*100);
    const col=d.cpl<c.teto/20?'var(--te)':d.cpl<c.teto/12?'var(--am)':'var(--co)';
    return`<div style="flex:1;display:flex;flex-direction:column;align-items:center;gap:4px;">
      <div style="font-size:16px;color:var(--tx3);">${fmtR(d.cpl)}</div>
      <div style="flex:1;width:100%;display:flex;align-items:flex-end;">
        <div style="width:100%;height:${pct}%;background:${col};border-radius:3px 3px 0 0;min-height:4px;"></div>
      </div>
      <div style="font-size:16px;color:var(--tx3);text-align:center;">${d.label.replace(' ','<br>')}</div>
      <div style="font-size:16px;color:var(--tx2);">${d.leads}L</div>
    </div>`;
  }).join('');
  return`<div style="display:flex;gap:4px;align-items:flex-end;height:120px;padding:0 4px;">${bars}</div>`;
}

// ═══════════════════════════ MODO APRESENTAÇÃO ════════════════════════════════
function openPresentMode(cid){
  const c=clients.find(x=>x.id===cid);if(!c)return;
  const sim=simData(c);const r=c.verba[CUR]||0;const pct=c.teto?Math.round(r/c.teto*100):0;
  const vc=pct>100?'var(--co)':pct>85?'var(--am)':'var(--te)';
  const pace=calcPace(c);const pcol=pace.alert?'var(--co)':pace.warn?'var(--am)':'var(--te)';
  const w=window.open('','_blank','width=900,height=600');
  w.document.write(`<!DOCTYPE html><html lang="pt-BR"><head><meta charset="UTF-8">
<title>${c.name} — Apresentação</title>
<style>
@import url('https://fonts.googleapis.com/css2?family=Syne:wght@700;800&family=DM+Sans:wght@400;500&family=DM+Mono:wght@500&display=swap');
*{margin:0;padding:0;box-sizing:border-box;}
body{background:#0c0c0d;color:#f0ede8;font-family:'DM Sans',sans-serif;padding:40px;min-height:100vh;}
.hdr{display:flex;align-items:center;gap:16px;margin-bottom:32px;padding-bottom:24px;border-bottom:1px solid rgba(255,255,255,.08);}
.av{width:52px;height:52px;border-radius:12px;background:${c.color}20;color:${c.color};font-family:'Syne',sans-serif;font-weight:700;font-size:18px;display:flex;align-items:center;justify-content:center;}
h1{font-family:'Syne',sans-serif;font-size:26px;font-weight:800;}
.sub{font-size:15px;color:#4a4845;margin-top:3px;}
.grid{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-bottom:24px;}
.card{background:#131315;border:1px solid rgba(255,255,255,.06);border-radius:14px;padding:20px;}
.card-l{font-size:16px;text-transform:uppercase;letter-spacing:.1em;color:#4a4845;margin-bottom:8px;}
.card-v{font-size:28px;font-weight:700;font-family:'Syne',sans-serif;}
.badge{display:inline-flex;align-items:center;gap:5px;padding:4px 12px;border-radius:20px;font-size:15px;font-weight:600;}
.footer{margin-top:32px;padding-top:20px;border-top:1px solid rgba(255,255,255,.06);font-size:15px;color:#4a4845;display:flex;justify-content:space-between;}
</style></head><body>
<div class="hdr">
  <div class="av">${ini(c.name)}</div>
  <div><h1>${c.name}</h1><div class="sub">${c.seg} · Relatório ${CUR} · Agência ABM</div></div>
  <div style="margin-left:auto;"><span class="badge" style="background:${c.health==='ok'?'rgba(77,217,172,.12)':c.health==='warn'?'rgba(251,191,36,.12)':'rgba(255,107,91,.12)'};color:${c.health==='ok'?'#4dd9ac':c.health==='warn'?'#fbbf24':'#ff6b5b'};">${HEALTH_ICONS[c.health]} ${HEALTH_LABELS[c.health]}</span></div>
</div>
<div class="grid">
  <div class="card"><div class="card-l">Leads ${CUR}</div><div class="card-v" style="color:#4dd9ac">${sim.leads}</div></div>
  <div class="card"><div class="card-l">CPL médio</div><div class="card-v" style="color:#fbbf24;font-size:22px;">${fmtR(sim.cpl)}</div></div>
  <div class="card"><div class="card-l">Investimento</div><div class="card-v" style="color:${vc};font-size:20px;">${fmtR(r)}</div><div style="font-size:16px;color:#4a4845;margin-top:6px;">${pct}% do teto</div></div>
  <div class="card"><div class="card-l">Pace</div><div class="card-v" style="color:${pcol};font-size:18px;">${pace.label}</div></div>
</div>
<div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;">
  <div class="card"><div class="card-l">Canais ativos</div>${c.canais.map(ch=>`<div style="padding:8px 0;border-bottom:1px solid rgba(255,255,255,.06);font-size:15px;">${ch}</div>`).join('')}</div>
  <div class="card"><div class="card-l">Próximos passos</div>${tasks.filter(t=>t.cid===cid&&!t.done).slice(0,4).map(t=>`<div style="padding:7px 0;border-bottom:1px solid rgba(255,255,255,.06);font-size:16px;color:#8f8c88;">${t.title}</div>`).join('')||'<div style="font-size:16px;color:#4a4845;padding-top:8px;">Sem tarefas abertas</div>'}</div>
</div>
<div class="footer"><span>Agência ABM · Raio-X</span><span>${new Date().toLocaleDateString('pt-BR',{day:'2-digit',month:'long',year:'numeric'})}</span></div>
</body></html>`);
}

// ═══════════════════════════ ATALHOS DE TECLADO ═══════════════════════════════
document.addEventListener('keydown',e=>{
  if(e.target.tagName==='INPUT'||e.target.tagName==='TEXTAREA'||e.target.tagName==='SELECT')return;
  if(e.key==='g'||e.key==='G'){showV('groups');return;}
  if(e.key==='n'||e.key==='N'){populateSels();openM('m-nt');return;}
  if(e.key==='b'||e.key==='B'){openBriefModal(curCid||undefined);return;}
  if(e.key==='u'||e.key==='U'){populateSels();openM('m-nu');return;}
  if((e.ctrlKey||e.metaKey)&&e.key==='k'){e.preventDefault();openSearch();return;}
  if(e.key==='Escape'){document.querySelectorAll('.mo.open').forEach(m=>m.classList.remove('open'));closeSB();closeSearch();}
});

// ═══════════════════════════ PRÓXIMA REUNIÃO ══════════════════════════════════





function setPlatStatus(cid,canal,status){
  const c=clients.find(x=>x.id===cid);if(!c)return;
  const key='pStatus_'+canal.replace(/\s/g,'_');
  c[key]=status;
  if(!feeds[cid])feeds[cid]=[];
  const labels={ativo:'✓ Ativo',pausado:'⏸ Pausado',em_revisao:'🔍 Em revisão',suspenso:'✕ Suspenso'};
  feeds[cid].unshift({id:nextIds.f++,type:'decisão',text:`${canal}: status alterado para ${labels[status]||status}`,date:new Date().toLocaleDateString('pt-BR',{day:'2-digit',month:'short',year:'numeric'}),by:'Você',aiGenerated:false});
  toast('✓ Status atualizado: '+canal+' → '+(labels[status]||status));
}


// ═══════════════════════════ IA CENTRAL ══════════════════════════════════════
let iaHistory = [];

function setIAPrompt(text){
  const el=document.getElementById('ia-prompt');
  if(el){el.value=text;el.focus();}
}

async function executeIARequest(){
  const prompt=document.getElementById('ia-prompt')?.value.trim();
  const fileCtx=iaFileData?`\n\nArquivo anexado: ${iaFileData.name}\n${iaFileData.type==='text'?'Conteúdo:\n'+iaFileData.data.substring(0,3000):'[Imagem anexada]'}`:'';
  if(!prompt&&!iaFileData){toast('Digite uma solicitação ou anexe um arquivo');return;}
  const fullPrompt=(prompt||'Analise o arquivo anexado e execute as ações necessárias')+fileCtx;
  const selCid=parseInt(document.getElementById('ia-client-sel')?.value)||null;
  const selC=selCid?clients.find(x=>x.id===selCid):null;

  const resEl=document.getElementById('ia-result');
  resEl.innerHTML=`<div class="aibox"><div class="lbar"></div><div style="font-size:16px;color:var(--tx3);">Processando solicitação...</div></div>`;

  // Build context for the AI
  const clientsCtx=clients.map(c=>`${c.id}:${c.name}(${c.seg})`).join(',');
  const currentDate=new Date().toLocaleDateString('pt-BR',{day:'2-digit',month:'long',year:'numeric'});

  const systemPrompt=`Você é o assistente operacional da Agência ABM. Você tem acesso ao sistema Raio-X e pode executar ações sobre os dados dos clientes.

Clientes disponíveis: ${clientsCtx}
Data atual: ${currentDate}
${selC?`Cliente selecionado: ${selC.name} (id:${selC.id})` : ''}

Quando o usuário pedir uma ação, responda APENAS com um JSON estruturado assim:
{
  "resumo": "O que você fez em 1 frase",
  "acoes": [
    {
      "tipo": "feed" | "health" | "pagamento" | "tarefa" | "brief" | "upsell" | "plat_status" | "verba" | "info",
      "clienteId": número ou null,
      "dados": { campos específicos da ação }
    }
  ],
  "mensagem": "Resposta para o usuário explicando o que foi feito"
}

Tipos de ação e seus campos:
- feed: { type:"pedido"|"decisão"|"resultado"|"alerta"|"reunião"|"insight", text:"texto do registro" }
- health: { status:"ok"|"warn"|"crit", note:"motivo", plan:"plano de ação opcional" }
- pagamento: { plataforma:"meta"|"google"|"linkedin"|"agencia"|"outro", platLabel:"Meta Ads", forma:"boleto"|"cartao"|"pix", val:número, mes:"Abr 2025", venc:"2025-04-05", status:"pending" }
- tarefa: { titulo:"texto", assign:"Ana"|"Pedro"|"Carol"|"Renan"|"Bianca", dias:número, prioridade:"high"|"med"|"low" }
- brief: { canal:"Meta Ads"|"Google Ads", mes:"Abr 2025", campanha:"nome", objetivo:"texto", produto:"texto", formatos:["1:1","Story 9:16"], qtd:"01 versão" }
- upsell: { tipo:"teto"|"lp"|"linkedin"|"outro", val:número, urg:"high"|"med"|"low", desc:"texto", nextStep:"texto" }
- plat_status: { canal:"Meta Ads", status:"ativo"|"pausado"|"em_revisao"|"suspenso" }
- verba: { mes:"Mar 2025", val:número }
- info: {} (apenas informação, sem ação no sistema)

Interprete a linguagem natural do usuário e converta em ações concretas. Se o cliente não for especificado, tente inferir pelo nome mencionado.`;

  try{
    const resp=await fetch('https://api.anthropic.com/v1/messages',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({model:'claude-sonnet-4-20250514',max_tokens:1200,system:systemPrompt,messages:[{role:'user',content:fullPrompt}]})});
    const data=await resp.json();
    const text=data.content.filter(b=>b.type==='text').map(b=>b.text).join('');

    let result;
    try{ result=JSON.parse(text.replace(/```json|```/g,'').trim()); }
    catch(e){ result={resumo:'Resposta da IA',acoes:[],mensagem:text}; }

    // Execute actions
    const actionsLog=[];
    (result.acoes||[]).forEach(a=>{
      const cid=a.clienteId||selCid;
      const c=cid?clients.find(x=>x.id===cid):null;
      if(!c&&cid){actionsLog.push('⚠️ Cliente não encontrado: id '+cid);return;}

      const now=new Date().toLocaleDateString('pt-BR',{day:'2-digit',month:'short',year:'numeric'});

      switch(a.tipo){
        case 'feed':
          if(c){
            if(!feeds[c.id])feeds[c.id]=[];
            feeds[c.id].unshift({id:nextIds.f++,type:a.dados.type||'insight',text:a.dados.text||'',date:now,by:'IA Central',aiGenerated:true});
            actionsLog.push(`✓ Registro adicionado ao feed de ${c.name}`);
          }
          break;
        case 'health':
          if(c){
            c.health=a.dados.status||'ok';
            c.healthNote=a.dados.note||'';
            if(a.dados.plan)c.healthPlan=a.dados.plan;
            if(!feeds[c.id])feeds[c.id]=[];
            feeds[c.id].unshift({id:nextIds.f++,type:a.dados.status==='crit'?'alerta':'decisão',text:`Health atualizado: ${HEALTH_ICONS[a.dados.status]||''} ${a.dados.note||''}`,date:now,by:'IA Central',aiGenerated:true});
            actionsLog.push(`✓ Health de ${c.name} → ${HEALTH_LABELS[a.dados.status]||a.dados.status}`);
          }
          break;
        case 'pagamento':
          if(c){
            const p={id:nextIds.p++,cid:c.id,plataforma:a.dados.plataforma||'outro',platLabel:a.dados.platLabel||a.dados.plataforma||'Outro',forma:a.dados.forma||'boleto',formaLabel:{boleto:'Boleto',cartao:'Cartão',pix:'PIX'}[a.dados.forma]||a.dados.forma,mes:a.dados.mes||'Mar 2025',val:a.dados.val||0,venc:a.dados.venc||addD(5),status:a.dados.status||'pending',obs:''};
            payments.push(p);
            if(!feeds[c.id])feeds[c.id]=[];
            feeds[c.id].unshift({id:nextIds.f++,type:'decisão',text:`Pagamento registrado: ${p.platLabel} · ${p.formaLabel} · ${fmtR(p.val)} · venc. ${fmtD(p.venc)}`,date:now,by:'IA Central',aiGenerated:true});
            actionsLog.push(`✓ Pagamento ${p.platLabel} ${fmtR(p.val)} registrado para ${c.name}`);
          }
          break;
        case 'tarefa':
          if(c){
            tasks.push({id:nextIds.t++,title:a.dados.titulo||'Tarefa',cid:c.id,assign:a.dados.assign||'Ana',date:addD(a.dados.dias||2),pri:a.dados.prioridade||'med',done:false,trelloStatus:'todo'});
            actionsLog.push(`✓ Tarefa criada para ${c.name}: ${a.dados.titulo}`);
          }
          break;
        case 'brief':
          if(c){
            const b={id:nextIds.b++,cid:c.id,canal:a.dados.canal||'Meta Ads',mes:a.dados.mes||'Abr 2025',campanha:a.dados.campanha||'Campanha',analista:'Ana',status:'draft',prazo:addD(7),objetivo:a.dados.objetivo||'',produto:a.dados.produto||'',ganchos:'',cta:'',periodo:'',obs:'',formatos:a.dados.formatos||['1:1','Story 9:16'],qtd:a.dados.qtd||'01 versão',createdAt:now};
            briefs.push(b);
            if(!feeds[c.id])feeds[c.id]=[];
            feeds[c.id].unshift({id:nextIds.f++,type:'pedido',text:`Pedido de criação aberto: "${briefTitle(b)}"`,date:now,by:'IA Central',aiGenerated:true});
            actionsLog.push(`✓ Pedido de criação criado para ${c.name}: ${b.campanha}`);
          }
          break;
        case 'upsell':
          if(c){
            upsells.push({id:nextIds.u++,cid:c.id,tipo:a.dados.tipo||'outro',status:'identified',val:a.dados.val||0,urg:a.dados.urg||'med',desc:a.dados.desc||'',nextStep:a.dados.nextStep||'',createdAt:now});
            actionsLog.push(`✓ Oportunidade de upsell registrada para ${c.name}`);
          }
          break;
        case 'plat_status':
          if(c){
            const key='pStatus_'+((a.dados.canal||'').replace(/\s/g,'_'));
            c[key]=a.dados.status||'ativo';
            if(!feeds[c.id])feeds[c.id]=[];
            const stLabels={ativo:'✓ Ativo',pausado:'⏸ Pausado',em_revisao:'🔍 Em revisão',suspenso:'✕ Suspenso'};
            feeds[c.id].unshift({id:nextIds.f++,type:'decisão',text:`${a.dados.canal}: status → ${stLabels[a.dados.status]||a.dados.status}`,date:now,by:'IA Central',aiGenerated:true});
            actionsLog.push(`✓ ${a.dados.canal} de ${c.name} → ${stLabels[a.dados.status]||a.dados.status}`);
          }
          break;
        case 'verba':
          if(c){
            c.verba[a.dados.mes||'Mar 2025']=a.dados.val||0;
            actionsLog.push(`✓ Verba de ${c.name} atualizada: ${fmtR(a.dados.val)} em ${a.dados.mes}`);
          }
          break;
        default:
          actionsLog.push('ℹ️ '+a.tipo);
      }
    });

    // Save to history
    iaHistory.unshift({prompt,resumo:result.resumo||'Solicitação processada',acoes:actionsLog,ts:now});
    renderIAHistory();

    // Refresh UI
    renderHome();renderSB();
    if(curCid)renderClientTabs(curCid);

    // Show result
    const col=actionsLog.length>0?'var(--te)':'var(--am)';
    resEl.innerHTML=`<div class="aibox"><div class="aihdr"><div class="aidot"></div>Concluído — ${actionsLog.length} ação(ões) executada(s)</div>
      <div style="font-size:15px;color:var(--tx);font-weight:500;margin-bottom:10px;line-height:1.6;">${result.mensagem||result.resumo}</div>
      ${actionsLog.length?`<div style="border-top:1px solid var(--b1);padding-top:10px;"><div style="font-size:16px;color:var(--tx3);text-transform:uppercase;letter-spacing:.08em;margin-bottom:6px;">Ações executadas</div>${actionsLog.map(a=>`<div style="font-size:16px;color:${a.startsWith('✓')?'var(--te)':'var(--am)'};padding:3px 0;">${a}</div>`).join('')}</div>`:''}
      <button class="btn bg bs" style="margin-top:10px;" onclick="document.getElementById('ia-prompt').value='';document.getElementById('ia-result').innerHTML=''">Nova solicitação</button>
    </div>`;
    toast('✓ IA executou '+actionsLog.length+' ação(ões)');

  }catch(e){
    resEl.innerHTML=`<div class="aibox"><div style="color:var(--co);font-size:16px;">Erro: ${e.message}. Verifique a conexão com a API.</div></div>`;
    toast('Erro na IA: '+e.message,'var(--co)');
  }
}

function renderIAHistory(){
  const el=document.getElementById('ia-history');if(!el)return;
  if(!iaHistory.length){
    el.innerHTML='<div style="font-size:16px;color:var(--tx3);padding:12px 0;">Nenhuma solicitação ainda</div>';
    return;
  }
  el.innerHTML=iaHistory.slice(0,10).map(h=>`
    <div style="background:var(--bg2);border:1px solid var(--b1);border-radius:var(--r);padding:10px 12px;cursor:pointer;" onclick="setIAPrompt('${h.prompt.replace(/'/g,"\\'")}')">
      <div style="font-size:15px;font-weight:600;color:var(--tx);margin-bottom:3px;">${h.resumo}</div>
      <div style="font-size:16px;color:var(--tx3);">${h.ts} · ${h.acoes.length} ação(ões)</div>
    </div>`).join('');
}

// ═══════════════════════════ BUSCA GLOBAL ════════════════════════════════════
let searchOpen = false;

function openSearch(){
  searchOpen=true;
  const el=document.getElementById('search-overlay');
  if(el){el.classList.add('open');setTimeout(()=>document.getElementById('search-input')?.focus(),50);}
}
function closeSearch(){
  searchOpen=false;
  const el=document.getElementById('search-overlay');
  if(el)el.classList.remove('open');
}
function runSearch(){
  const q=(document.getElementById('search-input')?.value||'').toLowerCase().trim();
  const el=document.getElementById('search-results');
  if(!el)return;
  if(!q){el.innerHTML='<div style="padding:20px;text-align:center;color:var(--tx3);font-size:14px;">Digite para buscar clientes, tarefas ou pedidos de criação</div>';return;}
  const results=[];
  // Clientes
  clients.filter(c=>c.name.toLowerCase().includes(q)||c.seg.toLowerCase().includes(q)).forEach(c=>{
    results.push({type:'cliente',icon:'◈',label:c.name,sub:c.seg+' · '+c.owner,color:c.color,action:`showClient(${c.id});closeSearch()`});
  });
  // Tarefas
  tasks.filter(t=>t.title.toLowerCase().includes(q)&&!t.done).slice(0,5).forEach(t=>{
    const c=clients.find(x=>x.id===t.cid);
    results.push({type:'tarefa',icon:'◻',label:t.title,sub:(c?.name||'')+' · '+t.assign,color:'var(--pu)',action:`showClient(${t.cid});closeSearch();setTimeout(()=>swT(3),200)`});
  });
  // Briefings
  briefs.filter(b=>(briefTitle(b).toLowerCase().includes(q)||b.campanha.toLowerCase().includes(q))&&b.status!=='done').slice(0,5).forEach(b=>{
    const c=clients.find(x=>x.id===b.cid);
    results.push({type:'criação',icon:'✦',label:briefTitle(b),sub:(c?.name||'')+' · '+BRIEF_STATUS_LABELS[b.status],color:'var(--am)',action:`showClient(${b.cid});closeSearch();setTimeout(()=>swT(4),200)`});
  });
  // Feed items
  Object.entries(feeds).forEach(([cid,items])=>{
    (items||[]).filter(f=>f.text.toLowerCase().includes(q)).slice(0,3).forEach(f=>{
      const c=clients.find(x=>x.id===parseInt(cid));
      results.push({type:'atualização',icon:'◉',label:f.text.substring(0,60)+(f.text.length>60?'…':''),sub:(c?.name||'')+' · '+f.date,color:'var(--te)',action:`showClient(${cid});closeSearch();setTimeout(()=>swT(3),200)`});
    });
  });
  if(!results.length){
    el.innerHTML=`<div style="padding:20px;text-align:center;color:var(--tx3);font-size:14px;">Nenhum resultado para "${q}"</div>`;return;
  }
  el.innerHTML=results.map(r=>`
    <div onclick="${r.action}" style="display:flex;align-items:center;gap:12px;padding:12px 16px;cursor:pointer;border-bottom:1px solid var(--b1);transition:background .1s;" onmouseover="this.style.background='var(--bg3)'" onmouseout="this.style.background=''">
      <div style="width:32px;height:32px;border-radius:8px;background:${r.color}20;color:${r.color};display:flex;align-items:center;justify-content:center;font-size:14px;flex-shrink:0;">${r.icon}</div>
      <div style="flex:1;min-width:0;">
        <div style="font-size:14px;font-weight:500;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">${r.label}</div>
        <div style="font-size:12px;color:var(--tx3);margin-top:2px;">${r.type} · ${r.sub}</div>
      </div>
    </div>`).join('');
}

// ═══════════════════════════ MODO CLARO/ESCURO ════════════════════════════════
let lightMode = false;
function toggleTheme(){
  lightMode=!lightMode;
  document.body.classList.toggle('light',lightMode);
  const btn=document.getElementById('theme-btn');
  if(btn)btn.textContent=lightMode?'🌙':'☀️';
  toast(lightMode?'Modo claro ativado':'Modo escuro ativado');
}

// ═══════════════════════════ NOTIFICAÇÃO SLACK ════════════════════════════════
let slackWebhook='';
function saveSlackWebhook(){
  const v=document.getElementById('slack-webhook')?.value.trim();
  if(v){slackWebhook=v;toast('✓ Slack configurado');closeM('m-slack');}
  else toast('Cole a URL do webhook');
}
async function sendSlackAlert(msg,urgent=false){
  if(!slackWebhook)return;
  const emoji=urgent?'🚨':'📊';
  try{
    await fetch(slackWebhook,{method:'POST',headers:{'Content-Type':'application/json'},
      body:JSON.stringify({text:`${emoji} *Raio-X · ABM*\n${msg}`})});
  }catch(e){console.log('Slack error:',e.message);}
}
function testSlack(){
  sendSlackAlert('Teste de conexão — tudo certo! ✓',false);
  toast('Mensagem de teste enviada ao Slack');
}
// Send alert when health goes critical
const _origSaveHS=saveHealthStatus;
function saveHealthStatus(){
  const c=clients.find(x=>x.id===hsCid);
  _origSaveHS();
  if(hsVal==='crit'&&c){
    sendSlackAlert(`🔴 Cliente CRÍTICO: *${c.name}*\nMotivo: ${document.getElementById('hs-motivo')?.value||'—'}`,true);
  }
}

// ═══════════════════════════ COMPARATIVO MÊS A MÊS ═══════════════════════════
function getMonthComparison(cid){
  const c=clients.find(x=>x.id===cid);if(!c)return null;
  const months=Object.keys(MONTHS?{}:{}).length?MONTHS:['Jan 2025','Fev 2025','Mar 2025','Abr 2025','Mai 2025','Jun 2025','Jul 2025','Ago 2025','Set 2025','Out 2025','Nov 2025','Dez 2025'];
  const curIdx=months.indexOf(CUR);
  const prevMonth=curIdx>0?months[curIdx-1]:null;
  if(!prevMonth)return null;
  const curV=c.verba[CUR]||0;
  const prevV=c.verba[prevMonth]||0;
  const curRP=realPerf[cid]?.[CUR]||[];
  const prevRP=realPerf[cid]?.[prevMonth]||[];
  const curLeads=curRP.reduce((s,r)=>s+r.leads,0)||simData(c).leads;
  const prevLeads=prevRP.reduce((s,r)=>s+r.leads,0);
  const curGasto=curRP.reduce((s,r)=>s+r.gasto,0)||curV;
  const prevGasto=prevRP.reduce((s,r)=>s+r.gasto,0)||prevV;
  const curCPL=curLeads?Math.round(curGasto/curLeads):0;
  const prevCPL=prevLeads?Math.round(prevGasto/prevLeads):0;
  const diff=(a,b)=>b?Math.round((a-b)/b*100):null;
  return{
    curMonth:CUR,prevMonth,
    verba:{cur:curV,prev:prevV,pct:diff(curV,prevV)},
    leads:{cur:curLeads,prev:prevLeads,pct:diff(curLeads,prevLeads)},
    cpl:{cur:curCPL,prev:prevCPL,pct:diff(curCPL,prevCPL)},
  };
}
function renderComparison(cid){
  const d=getMonthComparison(cid);
  if(!d||(!d.leads.prev&&!d.verba.prev))return'';
  const arrow=(pct,invert=false)=>{
    if(pct===null)return'';
    const good=(invert?pct<0:pct>0);
    const col=good?'var(--te)':pct===0?'var(--tx3)':'var(--co)';
    const sign=pct>0?'+':'';
    return`<span style="font-size:12px;color:${col};font-weight:600;">${sign}${pct}%</span>`;
  };
  return`<div style="background:var(--bg2);border:1px solid var(--b1);border-radius:var(--rl);padding:14px;margin-bottom:12px;">
    <div class="fs-t" style="margin-bottom:10px;">Comparativo vs ${d.prevMonth}</div>
    <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:10px;">
      <div style="background:var(--bg3);padding:10px;border-radius:8px;">
        <div style="font-size:12px;color:var(--tx3);margin-bottom:4px;">Leads</div>
        <div style="font-size:18px;font-weight:700;">${d.leads.cur}</div>
        <div style="display:flex;align-items:center;gap:5px;margin-top:3px;font-size:12px;color:var(--tx3);">vs ${d.leads.prev} ${arrow(d.leads.pct)}</div>
      </div>
      <div style="background:var(--bg3);padding:10px;border-radius:8px;">
        <div style="font-size:12px;color:var(--tx3);margin-bottom:4px;">CPL</div>
        <div style="font-size:18px;font-weight:700;">${fmtR(d.cpl.cur)}</div>
        <div style="display:flex;align-items:center;gap:5px;margin-top:3px;font-size:12px;color:var(--tx3);">vs ${fmtR(d.cpl.prev)} ${arrow(d.cpl.pct,true)}</div>
      </div>
      <div style="background:var(--bg3);padding:10px;border-radius:8px;">
        <div style="font-size:12px;color:var(--tx3);margin-bottom:4px;">Verba</div>
        <div style="font-size:18px;font-weight:700;">${fmtR(d.verba.cur)}</div>
        <div style="display:flex;align-items:center;gap:5px;margin-top:3px;font-size:12px;color:var(--tx3);">vs ${fmtR(d.verba.prev)} ${arrow(d.verba.pct)}</div>
      </div>
    </div>
  </div>`;
}

// ═══════════════════════════ EXPORTAR PDF ═════════════════════════════════════
async function exportClientPDF(id){
  const c=clients.find(x=>x.id===id);if(!c)return;
  const sim=simData(c);const r=c.verba[CUR]||0;const pct=c.teto?Math.round(r/c.teto*100):0;
  const pace=calcPace(c);const cf=(feeds[id]||[]).slice(0,5);
  const ct=tasks.filter(t=>t.cid===id&&!t.done).slice(0,5);
  const comparison=renderComparison(id);
  const reportHTML=['<!DOCTYPE html><html lang="pt-BR"><head><meta charset="UTF-8">',
'<title>Relatório ',c.name,' — ',CUR,'</title>',
'<style>',
'@import url("https://fonts.googleapis.com/css2?family=Syne:wght@700;800&family=DM+Sans:wght@300;400;500;600&family=DM+Mono:wght@400;500&display=swap");',
'*{margin:0;padding:0;box-sizing:border-box;}',
'body{font-family:"DM Sans",sans-serif;color:#1a1a1a;background:#fff;padding:48px;max-width:800px;margin:0 auto;font-size:14px;line-height:1.6;}',
'.header{display:flex;align-items:center;justify-content:space-between;padding-bottom:24px;border-bottom:2px solid #f0f0f0;margin-bottom:32px;}',
'.logo{font-family:"Syne",sans-serif;font-size:13px;font-weight:800;color:#888;letter-spacing:.1em;}',
'.title{font-family:"Syne",sans-serif;font-size:26px;font-weight:800;color:#0c0c0d;}',
'.period{font-size:13px;color:#888;margin-top:4px;}',
'.badge{display:inline-block;padding:4px 12px;border-radius:20px;font-size:12px;font-weight:600;}',
'.badge-ok{background:#e8faf5;color:#1a9e74;}.badge-warn{background:#fef9e7;color:#b8860b;}.badge-crit{background:#fdecea;color:#c0392b;}',
'.grid4{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:28px;}',
'.card{background:#f8f9fa;border-radius:12px;padding:16px;}',
'.card-label{font-size:11px;text-transform:uppercase;letter-spacing:.1em;color:#888;margin-bottom:6px;}',
'.card-value{font-size:24px;font-weight:700;color:#0c0c0d;}',
'.card-sub{font-size:12px;color:#888;margin-top:4px;}',
'.section-title{font-family:"Syne",sans-serif;font-size:14px;font-weight:700;color:#0c0c0d;margin-bottom:12px;padding-bottom:6px;border-bottom:1px solid #f0f0f0;}',
'.bar-row{display:flex;align-items:center;gap:10px;padding:6px 0;border-bottom:1px solid #f5f5f5;font-size:13px;}',
'.bar{flex:1;height:6px;background:#f0f0f0;border-radius:3px;overflow:hidden;}',
'.bar-fill{height:100%;border-radius:3px;}',
'.feed-item{padding:10px 0;border-bottom:1px solid #f5f5f5;}',
'.feed-type{font-size:11px;text-transform:uppercase;letter-spacing:.08em;color:#888;margin-bottom:3px;}',
'.feed-text{font-size:13px;color:#333;}',
'.task-item{padding:8px 0;border-bottom:1px solid #f5f5f5;display:flex;align-items:baseline;gap:8px;font-size:13px;}',
'.dot{width:6px;height:6px;border-radius:50%;background:#d4f060;flex-shrink:0;margin-top:5px;}',
'.footer{margin-top:40px;padding-top:20px;border-top:1px solid #f0f0f0;display:flex;justify-content:space-between;font-size:11px;color:#bbb;}',
'@media print{body{padding:32px;}@page{margin:20mm;}}',
'</style></head><body>',
'<div class="header"><div>',
'<div class="logo">RAIO-X · ABM</div>',
'<div class="title">'+c.name+'</div>',
'<div class="period">Relatório mensal · '+CUR+'</div>',
'</div><div>',
'<span class="badge badge-'+c.health+'">'+HEALTH_ICONS[c.health]+' '+HEALTH_LABELS[c.health]+'</span>',
c.healthNote?'<div style="font-size:12px;color:#888;margin-top:6px;max-width:200px;">'+c.healthNote+'</div>':'',
'</div></div>',
'<div class="grid4">',
'<div class="card"><div class="card-label">Leads '+CUR+'</div><div class="card-value">'+sim.leads+'</div><div class="card-sub">estimado</div></div>',
'<div class="card"><div class="card-label">CPL médio</div><div class="card-value" style="font-size:18px;">'+fmtR(sim.cpl)+'</div><div class="card-sub">meta '+fmtR(sim.cplMeta)+'</div></div>',
'<div class="card"><div class="card-label">Verba</div><div class="card-value" style="font-size:18px;">'+fmtR(r)+'</div><div class="card-sub">'+pct+'% do teto</div></div>',
'<div class="card"><div class="card-label">Pace</div><div class="card-value" style="font-size:16px;">'+pace.label+'</div><div class="card-sub">proj. '+fmtR(pace.projected)+'</div></div>',
'</div>',
'<div class="section-title">Performance por canal</div>',
c.canais.map(ch=>{const d=sim.chs[ch]||{spend:0,leads:0,cpl:0};const pp=c.teto?Math.round((d.spend||0)/c.teto*100):0;const col=pp>50?'#4dd9ac':pp>30?'#fbbf24':'#60a5fa';return'<div class="bar-row"><span style="width:120px;flex-shrink:0;">'+ch+'</span><div class="bar"><div class="bar-fill" style="width:'+Math.min(pp*2,100)+'%;background:'+col+'"></div></div><span style="width:70px;text-align:right;font-family:DM Mono;">'+fmtR(d.spend||0)+'</span><span style="width:60px;text-align:right;">'+( d.leads||0)+' leads</span><span style="width:80px;text-align:right;color:#888;">'+fmtR(d.cpl||0)+'/L</span></div>';}).join(''),
cf.length?'<div style="margin-top:28px;"><div class="section-title">Atualizações recentes</div>'+cf.map(f=>'<div class="feed-item"><div class="feed-type">'+f.type+'</div><div class="feed-text">'+f.text+'</div></div>').join('')+'</div>':'',
ct.length?'<div style="margin-top:28px;"><div class="section-title">Próximos passos</div>'+ct.map(t=>'<div class="task-item"><div class="dot"></div>'+t.title+'</div>').join('')+'</div>':'',
'<div class="footer"><span>Raio-X · Agência ABM</span><span>Gerado em '+new Date().toLocaleDateString('pt-BR',{day:'2-digit',month:'long',year:'numeric'})+'</span></div>',
'</body></html>'].join('');
  const blob=new Blob([reportHTML],{type:'text/html;charset=utf-8'});
  const url=URL.createObjectURL(blob);
  const w=window.open(url,'_blank');
  setTimeout(()=>{if(w)w.print();},800);
  toast('✓ Relatório aberto — salve como PDF no diálogo de impressão');
}


let iaFileData=null;
function loadIAFile(e){
  const file=e.target.files[0];if(!file)return;
  const isImg=file.type.startsWith('image/');
  const prev=document.getElementById('ia-file-prev');
  const reader=new FileReader();
  if(isImg){
    reader.onload=ev=>{
      iaFileData={type:'image',data:ev.target.result,name:file.name,mime:file.type};
      if(prev)prev.innerHTML=`<div style="display:flex;align-items:center;gap:8px;padding:8px 10px;background:var(--bg3);border-radius:8px;font-size:13px;"><img src="${ev.target.result}" style="width:40px;height:40px;object-fit:cover;border-radius:5px;"><span>📎 ${file.name}</span><span style="margin-left:auto;cursor:pointer;color:var(--tx3);" onclick="iaFileData=null;document.getElementById('ia-file-prev').innerHTML=''">✕</span></div>`;
      toast('✓ Imagem carregada');
    };
    reader.readAsDataURL(file);
  } else {
    reader.onload=ev=>{
      iaFileData={type:'text',data:ev.target.result,name:file.name};
      if(prev)prev.innerHTML=`<div style="display:flex;align-items:center;gap:8px;padding:8px 10px;background:var(--bg3);border-radius:8px;font-size:13px;"><span>📄 ${file.name}</span><span style="margin-left:auto;cursor:pointer;color:var(--tx3);" onclick="iaFileData=null;document.getElementById('ia-file-prev').innerHTML=''">✕</span></div>`;
      toast('✓ Arquivo carregado');
    };
    reader.readAsText(file);
  }
}

// ═══════════════════════════ START ═══════════════════════════════════════════
init();
</script>
</body>
</html>
