<?php
require_once __DIR__ . '/auth.php';
requireAnalyticsPage(); /* GA4 アクセス解析ダッシュボード */ ?>
<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>アクセス解析ダッシュボード | デザネコ</title>
<!-- GA4トラッキング除外: ダッシュボード自身のPVをデータに混入させないため計測しない -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
<style>
* { box-sizing: border-box; margin: 0; padding: 0; }
body {
  font-family: -apple-system, BlinkMacSystemFont, "Hiragino Sans", "Yu Gothic", "Meiryo", sans-serif;
  background: #f1f5f9; color: #0f172a; line-height: 1.6; padding: 24px;
}
.container { max-width: 1400px; margin: 0 auto; }

/* ── Header ── */
.dashboard-header {
  background: #192942;
  color: #fff; padding: 14px 20px; border-radius: 12px;
  display: grid; gap: 4px;
}
.dashboard-topbar {
  display: flex; justify-content: space-between; align-items: center;
  margin-bottom: 12px; padding: 0 4px;
}
.header-logo img { height: 36px; width: auto; display: block; }
.top-btn {
  padding: 7px 18px; border-radius: 999px; background: #fff;
  color: #4f46e5; text-decoration: none; font-size: 13px; font-weight: 700;
  border: 2px solid #4f46e5; white-space: nowrap; transition: background .2s, color .2s;
}
.top-btn:hover { background: #4f46e5; color: #fff; }
.dashboard-header h1 { font-size: 19px; font-weight: 700; }
.header-meta { display: flex; gap: 20px; flex-wrap: wrap; font-size: 13px; opacity: .9; }
.header-actions { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
.refresh-btn {
  padding: 6px 16px; border-radius: 999px; background: rgba(255,255,255,.15);
  color: #fff; border: 1px solid rgba(255,255,255,.3); font-size: 13px; cursor: pointer;
}
.refresh-btn:hover { background: rgba(255,255,255,.25); }

/* ── KPI Cards ── */
.kpi-grid { display: grid; grid-template-columns: repeat(4,1fr); gap: 16px; margin-bottom: 16px; }
.kpi-card {
  background: #fff; padding: 14px 16px; border-radius: 12px;
  box-shadow: 0 1px 3px rgba(0,0,0,.06); border-top: 3px solid transparent;
}
.kpi-card.pv     { border-top-color: #4f46e5; }
.kpi-card.users  { border-top-color: #06b6d4; }
.kpi-card.cvr    { border-top-color: #10b981; }
.kpi-card.time   { border-top-color: #f59e0b; }
.kpi-label { font-size: 11px; color: #64748b; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; }
.kpi-value { font-size: 28px; font-weight: 700; margin: 2px 0; line-height: 1.3; }
.kpi-change { font-size: 12px; font-weight: 600; }
.kpi-change.up   { color: #10b981; }
.kpi-change.down { color: #ef4444; }

/* ── Grid layouts ── */
.grid-2       { display: grid; grid-template-columns: 3fr 2fr; gap: 16px; margin-bottom: 16px; }
.grid-2-equal { display: grid; grid-template-columns: 1fr 1fr;  gap: 16px; margin-bottom: 16px; }
.grid-3       { display: grid; grid-template-columns: repeat(3,1fr); gap: 16px; margin-bottom: 16px; }
.grid-4       { display: grid; grid-template-columns: repeat(4,1fr); gap: 16px; margin-bottom: 16px; }
.mb16 { margin-bottom: 16px; }

/* ── Panel ── */
.panel {
  background: #fff; padding: 14px 16px; border-radius: 12px;
  box-shadow: 0 1px 3px rgba(0,0,0,.06);
}
.panel-head {
  display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px;
}
.panel h2 {
  font-size: 14px; font-weight: 700; color: #0f172a;
  display: flex; align-items: center; gap: 8px; margin-bottom: 0;
}
.panel h2::before {
  content: ""; width: 3px; height: 14px; background: #4f46e5; border-radius: 2px; flex-shrink: 0;
}
.chart-wrap { position: relative; height: 210px; }
.chart-wrap.sm { height: 164px; }
.demographic-status {
  position: absolute; inset: 0; display: none; align-items: center; justify-content: center;
  padding: 18px; text-align: center; color: #64748b; font-size: 12px; line-height: 1.7;
  background: #f8fafc; border-radius: 8px;
}
.demographic-status strong { display: block; color: #334155; font-size: 13px; margin-bottom: 4px; }

/* ── Period tabs ── */
.tab-group { display: flex; gap: 4px; }
.tab-btn {
  padding: 4px 12px; border-radius: 999px; background: #f1f5f9;
  color: #64748b; border: none; font-size: 12px; cursor: pointer; font-weight: 500;
}
.tab-btn.active { background: #4f46e5; color: #fff; }

/* ── Source list ── */
.source-list { margin-top: 12px; display: flex; flex-direction: column; gap: 7px; }
.source-item { display: flex; justify-content: space-between; align-items: center; font-size: 13px; }
.source-label { display: flex; align-items: center; gap: 7px; color: #334155; }
.source-dot { width: 9px; height: 9px; border-radius: 50%; flex-shrink: 0; }
.source-val { font-weight: 600; color: #0f172a; }
.source-pct { color: #94a3b8; font-weight: 400; font-size: 12px; }
.referral-details { margin-top: 16px; padding-top: 14px; border-top: 1px solid #e2e8f0; }
.referral-details summary {
  display: flex; align-items: center; gap: 8px; cursor: pointer;
  color: #334155; font-size: 13px; font-weight: 700; list-style: none;
}
.referral-details summary::-webkit-details-marker { display: none; }
.referral-details summary::after { content: '＋'; margin-left: auto; color: #64748b; font-size: 16px; }
.referral-details[open] summary::after { content: '−'; }
.referral-count {
  display: inline-flex; align-items: center; justify-content: center; min-width: 32px;
  padding: 2px 7px; border-radius: 999px; background: #eef2ff; color: #4f46e5;
  font-size: 11px; font-weight: 700;
}
.referral-note { margin: 10px 0 8px; color: #64748b; font-size: 11px; line-height: 1.6; }
.referral-table-wrap { max-height: 320px; overflow: auto; border: 1px solid #e2e8f0; border-radius: 8px; }
.referral-table-wrap th { position: sticky; top: 0; background: #f8fafc; z-index: 1; }
.referral-domain { color: #334155; font-family: "SF Mono", Menlo, monospace; font-size: 11px; overflow-wrap: anywhere; }

/* ── Tables ── */
table { width: 100%; border-collapse: collapse; font-size: 13px; }
th, td { text-align: left; padding: 9px 8px; border-bottom: 1px solid #e2e8f0; }
th { font-size: 11px; color: #64748b; font-weight: 700; letter-spacing: .05em; white-space: nowrap; }
td.num { text-align: right; font-variant-numeric: tabular-nums; font-weight: 500; }
td.rank { width: 28px; color: #94a3b8; font-weight: 700; }
tr:hover td { background: #f8fafc; }
.path { color: #475569; font-family: "SF Mono", Menlo, monospace; font-size: 11px; }
.page-title { font-weight: 500; color: #0f172a; font-size: 13px; }

/* ── Engagement bar (inline) ── */
.bar-cell { min-width: 80px; }
.inline-bar { display: flex; align-items: center; gap: 6px; }
.inline-bar-bg { flex: 1; background: #e2e8f0; height: 6px; border-radius: 3px; overflow: hidden; min-width: 40px; }
.inline-bar-fill { height: 100%; border-radius: 3px; }
.bar-val { font-size: 12px; font-weight: 600; min-width: 36px; text-align: right; }

/* ── Region bars ── */
.region-list { display: flex; flex-direction: column; gap: 5px; }
.region-item { display: grid; grid-template-columns: minmax(0, 32%) 1fr 44px; overflow-wrap:anywhere; align-items: center; gap: 10px; font-size: 13px; }
.region-bar-bg { background: #e2e8f0; height: 8px; border-radius: 4px; overflow: hidden; }
.region-bar { background: linear-gradient(90deg, #4f46e5, #7c3aed); height: 100%; border-radius: 4px; }
.region-count { text-align: right; color: #64748b; font-variant-numeric: tabular-nums; }

/* ── Event list ── */
.event-list { display: flex; flex-direction: column; gap: 8px; }
.event-item { display: grid; grid-template-columns: 1fr 120px 56px; align-items: center; gap: 8px; font-size: 13px; }
.event-name { color: #334155; font-family: "SF Mono", Menlo, monospace; font-size: 12px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
.event-bar-bg { background: #e2e8f0; height: 6px; border-radius: 3px; overflow: hidden; }
.event-bar-fill { background: #7c3aed; height: 100%; border-radius: 3px; }
.event-count { text-align: right; font-weight: 600; font-variant-numeric: tabular-nums; color: #0f172a; }

/* ── Funnel ── */
.funnel-wrap { padding: 4px 0; }
.funnel-row { display: flex; align-items: center; gap: 14px; margin-bottom: 4px; }
.funnel-num { width: 30px; height: 30px; border-radius: 50%; color: #fff; font-size: 13px; font-weight: 700; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
.funnel-content { flex: 1; min-width: 0; }
.funnel-label { font-size: 13px; color: #334155; font-weight: 600; margin-bottom: 5px; }
.funnel-bar-outer { background: #f1f5f9; border-radius: 6px; height: 28px; overflow: hidden; }
.funnel-bar-inner { height: 100%; border-radius: 6px; display: flex; align-items: center; padding: 0 10px; min-width: 4px; transition: width .7s ease; }
.funnel-bar-lbl { color: rgba(255,255,255,.9); font-size: 11px; font-weight: 600; white-space: nowrap; }
.funnel-meta { flex-shrink: 0; text-align: right; min-width: 80px; }
.funnel-users { font-size: 18px; font-weight: 700; color: #0f172a; }
.funnel-rate { font-size: 12px; color: #64748b; margin-top: 1px; }
.funnel-drop-row { display: flex; align-items: center; gap: 14px; margin-bottom: 4px; height: 22px; }
.funnel-drop-vline { width: 30px; display: flex; justify-content: center; flex-shrink: 0; }
.funnel-drop-vline::after { content: ""; width: 2px; height: 100%; background: #e2e8f0; display: block; margin: 0 auto; }
.funnel-drop-info { flex: 1; display: flex; justify-content: space-between; font-size: 11px; }
.funnel-drop-text { color: #ef4444; }
.funnel-next-text { color: #10b981; font-weight: 600; }

/* ── Heat Score ── */
.heat-summary { display: flex; align-items: center; gap: 24px; margin-bottom: 18px; flex-wrap: wrap; }
.heat-total { font-size: 13px; color: #64748b; }
.heat-total strong { font-size: 22px; font-weight: 700; color: #0f172a; margin-right: 2px; }
.heat-avg { font-size: 13px; color: #64748b; }
.heat-avg strong { font-size: 22px; font-weight: 700; color: #4f46e5; margin-right: 2px; }

.heat-dist { display: grid; grid-template-columns: repeat(4,1fr); gap: 12px; margin-bottom: 18px; }
.heat-tier-card { border-radius: 10px; padding: 14px 16px; text-align: center; }
.heat-tier-card .tier-label { font-size: 14px; font-weight: 700; margin-bottom: 4px; }
.heat-tier-card .tier-count { font-size: 26px; font-weight: 800; }
.heat-tier-card .tier-unit  { font-size: 12px; opacity: .7; }

.hot-list  { display: flex; flex-direction: column; gap: 6px; }
.hot-item  { display: grid; grid-template-columns: 32px 1fr auto auto; align-items: center;
             gap: 10px; padding: 8px 10px; border-radius: 8px; background: #f8fafc; font-size: 13px; }
.hot-rank  { color: #94a3b8; font-weight: 700; font-size: 12px; text-align: center; }
.hot-id    { color: #475569; font-family: "SF Mono", Menlo, monospace; font-size: 11px;
             overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
.hot-sessions { font-size: 11px; color: #94a3b8; white-space: nowrap; }
.hot-score { font-weight: 700; font-size: 14px; }
.tier-badge { display: inline-block; font-size: 10px; font-weight: 700; padding: 2px 7px;
              border-radius: 999px; white-space: nowrap; margin-left: 4px; }
.hot-item  { align-items: start; }
.hot-rank, .hot-sessions, .hot-score { padding-top: 2px; }
.hot-chips { display: flex; flex-wrap: wrap; gap: 4px; margin-top: 4px; }
.hot-chip  { display: inline-block; font-size: 10px; font-weight: 600; line-height: 1.4;
             padding: 1px 7px; border-radius: 999px; background: #e2e8f0; color: #475569; white-space: nowrap; }
.hot-chip.src  { background: #eef2ff; color: #4f46e5; }
.hot-chip.geo  { background: #ecfeff; color: #0891b2; }
.hot-chip.act  { background: #f0fdf4; color: #15803d; }
.hot-chip.time { background: #fff7ed; color: #c2410c; }
.hot-pages { font-size: 11px; color: #94a3b8; margin-top: 3px;
             overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }

/* ── キーワード機会分析 ── */
.kw-subhead { font-size: 13px; font-weight: 700; color: #334155; margin: 18px 0 8px; }
.kw-block:first-of-type .kw-subhead { margin-top: 4px; }
.kw-potential { font-weight: 700; color: #10b981; }
.kw-new-badge { display: inline-block; font-size: 9px; font-weight: 700; padding: 1px 6px;
                border-radius: 999px; background: #eef2ff; color: #4f46e5; margin-left: 6px; vertical-align: 1px; }
.kw-page-mini { font-size: 11px; color: #64748b; overflow: hidden; text-overflow: ellipsis;
                white-space: nowrap; max-width: 260px; }

/* ── 目標キーワード追跡 ── */
.kwt-addbar { display: flex; gap: 8px; margin-bottom: 14px; flex-wrap: wrap; }
.kwt-input { flex: 1 1 260px; min-width: 0; padding: 9px 13px; border: 1px solid #cbd5e1;
             border-radius: 8px; font-size: 13px; font-family: inherit; color: #0f172a; }
.kwt-input:focus { outline: none; border-color: #4f46e5; box-shadow: 0 0 0 3px rgba(79,70,229,.12); }
.kwt-add-btn { padding: 9px 20px; border: 0; border-radius: 8px; background: #4f46e5; color: #fff;
               font-size: 13px; font-weight: 700; cursor: pointer; white-space: nowrap; }
.kwt-add-btn:hover { background: #4338ca; }
.kwt-status { display: inline-block; font-size: 11px; font-weight: 700; padding: 3px 9px;
              border-radius: 999px; white-space: nowrap; }
.kwt-kw { font-weight: 600; font-size: 13px; }
.kwt-src { display: inline-block; font-size: 9px; font-weight: 700; padding: 1px 6px; border-radius: 999px;
           background: #f1f5f9; color: #94a3b8; margin-left: 6px; vertical-align: 1px; }
.kwt-advice { font-size: 12px; color: #334155; line-height: 1.65; }
.kwt-evidence { font-size: 11px; color: #94a3b8; margin-top: 3px; }
.kwt-del { border: 0; background: none; color: #cbd5e1; cursor: pointer; font-size: 15px; line-height: 1; padding: 4px; }
.kwt-del:hover { color: #ef4444; }

/* ── Core Web Vitals ── */
#cwvRetry:disabled { cursor:wait; opacity:.55 }
.cwv-grid { display: grid; grid-template-columns: repeat(2,minmax(0,1fr)); gap: 12px; }
.cwv-card { min-width:0; border: 1px solid #e2e8f0; border-radius: 10px; padding: 16px; }
.cwv-page-label { font-size: 13px; font-weight: 700; color: #0f172a; margin-bottom: 2px; }
.cwv-page-path { font-size: 11px; color: #94a3b8; font-family: "SF Mono", Menlo, monospace;
                 overflow: hidden; text-overflow: ellipsis; white-space: nowrap; margin-bottom: 12px; }
.cwv-score-row { display: flex; align-items: center; gap: 14px; margin-bottom: 12px; }
.cwv-score-circle { width: 58px; height: 58px; border-radius: 50%; display: flex; align-items: center;
                    justify-content: center; font-size: 19px; font-weight: 800; flex-shrink: 0; border: 4px solid; }
.cwv-score-label { font-size: 12px; color: #64748b; line-height: 1.5; }
.cwv-metrics { display: flex; flex-direction: column; gap: 6px; }
.cwv-metric { display: flex; justify-content: space-between; align-items: center; font-size: 12px; }
.cwv-metric-name { color: #64748b; }
.cwv-metric-val { font-weight: 700; font-variant-numeric: tabular-nums; }
@media (max-width: 960px) { .cwv-grid { grid-template-columns: 1fr; } }

/* ── Notes ── */
.note { font-size: 11px; color: #94a3b8; margin-top: 10px; line-height: 1.6; }
.no-data { color: #94a3b8; font-size: 13px; padding: 16px 0; text-align: center; }

/* ── Footer ── */
.dashboard-footer { text-align: center; color: #94a3b8; font-size: 12px; margin-top: 24px; padding: 16px; }

/* ── Grid children overflow fix ── */
.kpi-grid > *, .grid-2 > *, .grid-2-equal > *, .grid-3 > *, .grid-4 > * { min-width: 0; }

/* ── Responsive ── */
@media (max-width: 1100px) {
  .grid-4 { grid-template-columns: repeat(2,1fr); }
}
@media (max-width: 960px) {
  .kpi-grid { grid-template-columns: repeat(2,1fr); }
  .grid-2, .grid-2-equal, .grid-3 { grid-template-columns: 1fr; }
}
@media (max-width: 560px) {
  html, body { overflow-x: hidden; }
  body { padding: 12px; }
  .kpi-grid, .grid-4 { grid-template-columns: 1fr; }
  .dashboard-header { padding: 16px 16px 20px; }
  .dashboard-header h1 { font-size: 17px; }
  .header-logo img { height: 26px; }
  .top-btn { font-size: 12px; padding: 5px 12px; }
  .panel { padding: 16px; }
  .panel-head { flex-wrap: wrap; gap: 8px; }
  .tab-group { flex-wrap: wrap; }
  /* テーブル横スクロール */
  .table-scroll { overflow-x: auto; -webkit-overflow-scrolling: touch; }
  th, td { padding: 8px 6px; font-size: 12px; }
  /* イベントリスト */
  .event-item { grid-template-columns: 1fr 48px; }
  .event-bar-bg { display: none; }
  /* ファネル */
  .funnel-meta { min-width: 60px; }
  .funnel-users { font-size: 14px; }
  .funnel-drop-info { flex-direction: column; gap: 2px; }
}

.top-btn { cursor:pointer; border:1px solid #cbd5e1; color:#364765 }
.reports { display:grid; grid-template-columns:repeat(7,1fr); margin:12px 0 16px; padding:4px; gap:4px; background:#e0e7f0; border-radius:10px }
.reports button { cursor:pointer; color:#475569; background:transparent; border:none; font:inherit; font-size:14px; font-weight:600; padding:8px 0; border-radius:7px }
.reports button:hover { background:#eef2ff }
.reports button[aria-pressed=true] { background:white; color:#4338ca; box-shadow:0 1px 4px #17254120 }
.panel { min-width:0 }
.panel-head { flex-wrap:wrap; gap:6px; font-size:12px; color:#52627a }
.table-scroll { overflow:auto }
.paired .table-scroll, .hot-list { max-height:390px; overflow:auto }
.paired th { position:sticky; top:0; background:white; z-index:1 }
.paired td { overflow-wrap:anywhere }
.paired .panel:only-child, .paired .panel:has(+ .panel[hidden]), .paired .panel[hidden] + .panel { grid-column:1/-1 }
.source-breakdown { display:grid; grid-template-columns: 35% 1fr; align-items:center; gap:16px }
.source-list { margin:0 }
.source-pct { color:#64748b }
#search:has(.panel:not([hidden])) .empty-report { display:none }
@media (min-width:961px) {
  body { padding:16px 24px }
  .region-list { gap:3px }
  .header-actions { grid-column:2; grid-row:1/3; justify-self:end }
  .grid-4 { grid-template-columns:repeat(auto-fit,minmax(215px,1fr)) }
  th,td { padding:7px 8px }
}
@media (max-width:960px) {
  .header-meta { gap:4px 12px }
  .header-actions { margin-top:6px }
}
@media (max-width:700px) {
  .reports { grid-template-columns:repeat(3,1fr) }
  .reports button { font-size:13px }
  .reports button:last-child { grid-column:1/-1 }
  .source-breakdown { grid-template-columns:1fr }
  .heat-dist { grid-template-columns:repeat(2,1fr) }
  .kpi-grid { grid-template-columns:repeat(2,minmax(0,1fr)); gap:8px }
  .kpi-card { padding:10px }
  .kpi-value { font-size:21px }
}
#advisor { font-size:13px; color:#334155; overflow-wrap:anywhere }
.target-fields,.ad-grid { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:12px }
.target-fields label { font-weight:600; font-size:12px }
.target-fields input,.target-fields select { display:block; width:100%; height:38px; border:1px solid #cbd5e1; border-radius:6px; background:white; color:#16263e; padding:6px; font:inherit; font-size:14px; margin-top:4px }
.ad-actions { display:flex; gap:12px; align-items:center; margin-top:14px }
#advisor button { padding:7px 14px; font:inherit; font-weight:600; border-radius:7px; background:#eef2ff; color:#3730a3; border:1px solid #c7d2fe; cursor:pointer }
#advisor .ad-actions button { background:#4338ca; color:white; flex-shrink:0 }
#advisor button:hover { filter:brightness(.94) }
#advisor button:disabled { opacity:.65; cursor:default }
.ad-grid { grid-template-columns:repeat(2,minmax(0,1fr)); margin-bottom:16px }
.ad-grid article { display:flex; flex-direction:column; gap:9px; align-items:start }
.ad-grid h3 { font-size:15px; color:#14243b }
.ad-grid small { font-size:12px; color:#53647a; background:#f1f5f9; width:100%; padding:8px; border-radius:5px }
.ad-grid button { margin-top:auto }
#advisor summary { cursor:pointer; font-weight:600; color:#4338ca }
#advisor li { margin:5px 0 0 20px }
#advisor p { line-height:1.8 }
#adText { white-space:pre-wrap }
#adHistory article { padding:12px 0; border-top:1px solid #e2e8f0 }
@media(max-width:960px) { .target-fields { grid-template-columns:repeat(2,minmax(0,1fr)) } .ad-grid { grid-template-columns:1fr } }
@media(max-width:560px) { .target-fields input,.target-fields select { font-size:16px } }
</style>
</head>
<body>
<div class="container">

<!-- ── Top bar (header外) ── -->
<div class="dashboard-topbar">
  <a href="../" class="header-logo">
    <img src="../images/logo.png" alt="デザネコ">
  </a>
  <form method="post"><button name="logout" class="top-btn">ログアウト</button></form>
</div>

<!-- ── Header ── -->
<div class="dashboard-header">
  <h1>アクセス解析ダッシュボード</h1>
  <div class="header-meta">
    <span>対象サイト: デザネコ (d-neko.com)</span>
    <span id="lastUpdated">最終更新: 取得中…</span>
    <span>データソース: Google Analytics 4</span>
  </div>
  <div class="header-actions">
    <button class="refresh-btn" onclick="forceRefresh()">↺ 最新データを取得</button>
  </div>
</div>

<nav class="reports" aria-label="レポート切り替え">
  <button type="button" aria-controls="overview" aria-pressed="true">概要</button>
  <button type="button" aria-controls="audience" aria-pressed="false">地域・属性</button>
  <button type="button" aria-controls="behavior" aria-pressed="false">閲覧行動</button>
  <button type="button" aria-controls="search" aria-pressed="false">検索流入</button>
  <button type="button" aria-controls="keywords" aria-pressed="false">キーワード</button>
  <button type="button" aria-controls="speed" aria-pressed="false">表示速度</button>
  <button type="button" aria-controls="advisor" aria-pressed="false">AI改善提案</button>
</nav>
<section id="overview" aria-label="概要">
<!-- ── KPI Cards ── -->
<div class="kpi-grid">
  <div class="kpi-card pv">
    <div class="kpi-label">ページビュー (PV)</div>
    <div class="kpi-value" id="kpiPv">–</div>
    <div class="kpi-change" id="kpiPvChange"></div>
  </div>
  <div class="kpi-card users">
    <div class="kpi-label">ユーザー数 (UU)</div>
    <div class="kpi-value" id="kpiUsers">–</div>
    <div class="kpi-change" id="kpiUsersChange"></div>
  </div>
  <div class="kpi-card cvr">
    <div class="kpi-label">コンバージョン率</div>
    <div class="kpi-value" id="kpiCvr">–</div>
    <div class="kpi-change" id="kpiCvrChange"></div>
  </div>
  <div class="kpi-card time">
    <div class="kpi-label">平均エンゲージメント時間</div>
    <div class="kpi-value" id="kpiEng">–</div>
    <div class="kpi-change" id="kpiEngChange"></div>
  </div>
</div>

<!-- ── PV推移 + 流入元 ── -->
<div class="grid-2">
  <div class="panel">
    <div class="panel-head">
      <h2>ページビュー推移</h2>
      <div class="tab-group">
        <button class="tab-btn active" data-period="daily"   onclick="switchPeriod(this)">日別</button>
        <button class="tab-btn"        data-period="weekly"  onclick="switchPeriod(this)">週別</button>
        <button class="tab-btn"        data-period="monthly" onclick="switchPeriod(this)">月別</button>
      </div>
    </div>
    <div class="chart-wrap"><canvas id="pvTrendChart"></canvas></div>
  </div>
  <div class="panel">
    <div class="panel-head"><h2>流入元</h2></div>
    <div class="source-breakdown"><div class="chart-wrap sm"><canvas id="sourceChart"></canvas></div>
    <div class="source-list" id="sourceList"></div></div>
    <details class="referral-details" id="referralDetails" hidden>
      <summary>参照サイトの詳細（ドメイン）<span class="referral-count" id="referralCount"></span></summary>
      <p class="referral-note">「参照サイト」に分類された訪問を、リンク元ドメイン別に表示しています。</p>
      <div class="referral-table-wrap">
        <table>
          <thead>
            <tr><th>参照元ドメイン</th><th>セッション</th><th>ユーザー</th><th>CV</th><th>CVR</th></tr>
          </thead>
          <tbody id="referralDomainBody"></tbody>
        </table>
      </div>
    </details>
  </div>
</div>

<!-- ── ページ別パフォーマンス ── -->
<div class="panel mb16">
  <div class="panel-head"><h2>ページ別パフォーマンス（過去30日 TOP10）</h2></div>
  <div class="table-scroll">
  <table>
    <thead>
      <tr>
        <th style="width:28px"></th>
        <th>ページ</th>
        <th style="text-align:right;width:60px">PV</th>
        <th style="width:140px">エンゲージメント率</th>
        <th style="width:120px">直帰率</th>
        <th style="text-align:right;width:110px">平均エンゲージ時間</th>
      </tr>
    </thead>
    <tbody id="pageMetricsBody"></tbody>
  </table>
  </div>
  <p class="note">※ GA4の直帰率 = エンゲージメントセッション以外の割合（10秒未満 / CV無し / 1ページのみ閲覧）。UAの直帰率とは定義が異なります。<br>※ 平均エンゲージ時間 = そのページでのユーザーエンゲージメント時間 ÷ PV数</p>
</div>

</section>

<section id="audience" aria-label="地域・属性" hidden>
<!-- ── 男女比 / 年齢 / デバイス / 新規vsリピーター ── -->
<div class="grid-4">
  <div class="panel">
    <div class="panel-head"><h2>男女比</h2></div>
    <div class="chart-wrap sm">
      <canvas id="genderChart"></canvas>
      <div class="demographic-status" id="genderStatus"></div>
    </div>
    <p class="note" id="genderPeriod">集計期間: 過去365日間</p>
  </div>
  <div class="panel">
    <div class="panel-head"><h2>年齢層</h2></div>
    <div class="chart-wrap sm">
      <canvas id="ageChart"></canvas>
      <div class="demographic-status" id="ageStatus"></div>
    </div>
    <p class="note" id="agePeriod">集計期間: 過去365日間</p>
  </div>
  <div class="panel">
    <div class="panel-head"><h2>デバイス比率</h2></div>
    <div class="chart-wrap sm"><canvas id="deviceChart"></canvas></div>
  </div>
  <div class="panel">
    <div class="panel-head"><h2>新規 vs リピーター</h2></div>
    <div class="chart-wrap sm"><canvas id="nvrChart"></canvas></div>
  </div>
</div>

<div class="grid-2-equal paired">
<!-- ── 地域別アクセス ── -->
<div class="panel">
  <div class="panel-head"><h2>都道府県別 TOP10（人）</h2><span>過去30日間</span></div>
  <div class="region-list" id="regionList"></div>
</div>

<!-- ── 沖縄県内 市区町村別 ── -->
<div class="panel">
  <div class="panel-head">
    <h2>沖縄県内の市区町村別（人）</h2>
    <span>過去180日間</span>
  </div>
  <div class="region-list" id="okinawaCityList"></div>
  <p class="note">※ GoogleのIPジオロケーションに基づくため、実際の地域と多少誤差が生じる場合があります。</p>
</div>

</div>
</section>

<section id="behavior" aria-label="閲覧行動" hidden>
  <div class="panel mb16">
    <div class="panel-head"><h2>制作実績・料金・相談へのクリック</h2><span>昨日までの30日間とその前の30日間</span></div>
    <div class="table-scroll"><table>
      <thead><tr><th>リンク</th><th>直近30日</th><th>前の30日</th><th>増減</th></tr></thead>
      <tbody id="linkClicks"></tbody>
    </table></div>
    <p class="note">クリック回数です。計測開始前の期間は含まれません。相談の送信件数とは異なります。</p>
  </div>
<!-- ── 流入元×コンバージョン + イベント別集計 ── -->
<div class="grid-2-equal">
  <div class="panel">
    <div class="panel-head"><h2>流入元 × コンバージョン</h2></div>
    <div class="table-scroll">
    <table>
      <thead>
        <tr>
          <th>流入元</th>
          <th style="text-align:right">セッション</th>
          <th style="text-align:right">CV数</th>
          <th style="text-align:right">CVR</th>
        </tr>
      </thead>
      <tbody id="sourceConvBody"></tbody>
    </table>
    </div>
    <p class="note">※ コンバージョン = 送信完了ページまで進んだフォーム送信・LINE相談クリックの合計件数（実際の申込み導線）。CVR = CV ÷ セッション数。</p>
  </div>
  <div class="panel">
    <div class="panel-head"><h2>イベント別集計（TOP15）</h2></div>
    <div class="event-list" id="eventList"></div>
  </div>
</div>

<!-- ── ユーザー熱量ファネル ── -->
<div class="panel mb16">
  <div class="panel-head">
    <h2>ユーザー熱量ファネル（過去30日）</h2>
    <span style="font-size:11px;color:#94a3b8">認知 → 興味 → 検討 → 意向 → 転換</span>
  </div>
  <div id="funnelWrap" class="funnel-wrap"></div>
  <p class="note">※ 各ステージは個別ユーザー数（ページ単体の訪問者）です。Stage5はお問い合わせページ到達、またはLINE相談ボタンのgtag計測が有効なセッション以降に反映されます。</p>
</div>

<!-- ── 個別熱量スコア ── -->
<div class="grid-2-equal mb16">
  <div class="panel">
    <div class="panel-head">
      <h2>個別熱量スコア — ティア分布</h2>
      <span id="heatUpdated" style="font-size:11px;color:#94a3b8">読み込み中…</span>
    </div>
    <div id="heatSummary" class="heat-summary">
      <div class="heat-total">訪問者数 <strong id="heatTotal">—</strong>人</div>
      <div class="heat-avg">平均スコア <strong id="heatAvg">—</strong>点</div>
    </div>
    <div id="heatDist" class="heat-dist">
      <div class="heat-tier-card" style="background:#fef2f2"><div class="tier-label" style="color:#ef4444">🔥 Hot</div><div class="tier-count" style="color:#ef4444" id="heatHot">—</div><div class="tier-unit">人 (80点〜)</div></div>
      <div class="heat-tier-card" style="background:#fffbeb"><div class="tier-label" style="color:#f59e0b">☀️ Warm</div><div class="tier-count" style="color:#f59e0b" id="heatWarm">—</div><div class="tier-unit">人 (50〜79点)</div></div>
      <div class="heat-tier-card" style="background:#eff6ff"><div class="tier-label" style="color:#3b82f6">🌡️ Cool</div><div class="tier-count" style="color:#3b82f6" id="heatCool">—</div><div class="tier-unit">人 (20〜49点)</div></div>
      <div class="heat-tier-card" style="background:#f8fafc"><div class="tier-label" style="color:#94a3b8">❄️ Cold</div><div class="tier-count" style="color:#94a3b8" id="heatCold">—</div><div class="tier-unit">人 (〜19点)</div></div>
    </div>
    <p class="note">※ スコアはCookie IDで識別した個別訪問者の行動から自動集計（ページ閲覧・滞在時間・スクロール・CTAクリック等）</p>
  </div>
  <div class="panel">
    <div class="panel-head"><h2>ホットユーザー TOP15</h2></div>
    <div id="hotList" class="hot-list"><p class="no-data">読み込み中…</p></div>
  </div>
</div>

</section>

<section id="search" aria-label="検索流入" hidden>
<p class="empty-report no-data">検索流入のデータがありません。</p>
<div class="grid-2-equal paired">
<!-- ── Search Console 検索キーワード ── -->
<div class="panel">
  <div class="panel-head">
    <h2>検索キーワード（過去28日）</h2>
    <span style="font-size:11px;color:#94a3b8">データ反映は1〜2日遅れ</span>
  </div>
  <div class="table-scroll">
  <table>
    <thead>
      <tr>
        <th style="width:28px"></th>
        <th>検索クエリ</th>
        <th style="text-align:right;width:80px">クリック</th>
        <th style="text-align:right;width:90px">表示回数</th>
        <th style="width:100px">CTR</th>
        <th style="text-align:right;width:80px">平均順位</th>
      </tr>
    </thead>
    <tbody id="scKeywordsBody"></tbody>
  </table>
  </div>
  <p class="note" id="scErrorNote" style="display:none;color:#ef4444"></p>
</div>

<!-- ── オーガニックランディング ── -->
<div class="panel">
  <div class="panel-head"><h2>検索流入のランディングページ TOP10</h2></div>
  <div class="table-scroll">
  <table>
    <thead><tr><th></th><th>ページ</th><th style="text-align:right">セッション</th></tr></thead>
    <tbody id="organicLandingBody"></tbody>
  </table>
  </div>
  <p class="note">※ オーガニック検索から最初に訪れたページ一覧。</p>
</div>

</div>
<!-- ── Search Console ページ別検索パフォーマンス ── -->
<div class="panel mb16">
  <div class="panel-head">
    <h2>ページ別 検索パフォーマンス（過去28日 TOP10）</h2>
  </div>
  <div class="table-scroll">
  <table>
    <thead>
      <tr>
        <th style="width:28px"></th>
        <th>ページ</th>
        <th>主要クエリ</th>
        <th style="text-align:right;width:70px">クリック</th>
        <th style="text-align:right;width:80px">表示回数</th>
        <th style="width:70px">CTR</th>
        <th style="text-align:right;width:80px">平均順位</th>
      </tr>
    </thead>
    <tbody id="scPagesBody"></tbody>
  </table>
  </div>
  <p class="note">※ 主要クエリ = そのページがGoogle検索で最も表示されたキーワード。順位が11位以下のページはタイトル・コンテンツ改善で1ページ目入りを狙えます。</p>
</div>

</section>

<section id="keywords" aria-label="キーワード" hidden>
<!-- ── 目標キーワード追跡 ── -->
<div class="panel mb16" id="kwTargetPanel">
  <div class="panel-head">
    <h2>目標キーワード追跡 — 今何位？次に何をする？</h2>
    <span id="kwTargetPeriod" style="font-size:11px;color:#94a3b8"></span>
  </div>

  <div class="kwt-addbar">
    <input type="text" id="kwTargetInput" class="kwt-input" maxlength="60"
           placeholder="例: 沖縄 ホームページ制作　／　狙いたいキーワードを入力">
    <button type="button" class="kwt-add-btn" onclick="addTargetKeyword()">＋ 追加</button>
  </div>

  <div class="table-scroll">
  <table>
    <thead>
      <tr>
        <th style="width:190px">キーワード</th>
        <th style="width:110px">状態</th>
        <th style="text-align:right;width:70px">順位</th>
        <th style="text-align:right;width:80px">表示回数</th>
        <th>次にやること／根拠</th>
        <th style="width:34px"></th>
      </tr>
    </thead>
    <tbody id="kwTargetBody"></tbody>
  </table>
  </div>
  <p class="note">
    ※ 順位は Google Search Console の実測値（過去90日の平均掲載順位）です。<br>
    ※ <strong>「圏外」= まだ検索結果に表示されていない</strong>という意味です。Search Console は自サイトが表示された検索語しか記録しないため、圏外キーワードの正確な順位（例: 87位）は取得できません。順位取得APIを設定すると数値化できます。<br>
    ※ 画面から追加したキーワードは、このブラウザにのみ保存されます。全員に表示する既定キーワードは <code>analytics/target_keywords.php</code> を編集してください。
  </p>
</div>

<!-- ── キーワード選定（SEO機会分析） ── -->
<div class="panel mb16">
  <div class="panel-head">
    <h2>キーワード選定 — 数値でわかるSEO機会（過去28日）</h2>
    <span id="kwPotential" style="font-size:11px;color:#94a3b8"></span>
  </div>

  <div class="kw-block" id="kwBlockOpp">
    <h3 class="kw-subhead">🎯 あと一歩で1ページ目（現在11〜20位）</h3>
    <div class="table-scroll">
    <table>
      <thead>
        <tr>
          <th style="width:28px"></th>
          <th>キーワード</th>
          <th>対象ページ</th>
          <th style="text-align:right;width:60px">順位</th>
          <th style="text-align:right;width:80px">表示回数</th>
          <th style="text-align:right;width:70px">クリック</th>
          <th style="text-align:right;width:110px">1P到達で見込み</th>
        </tr>
      </thead>
      <tbody id="kwOppBody"></tbody>
    </table>
    </div>
    <p class="note">※ 見込み = このキーワードが1ページ目中位（7位前後）に入った場合の追加クリック数の概算（28日あたり）。数値が大きい順＝優先的に対策すべきキーワードです。対策: 対象ページ本文へのキーワード追記・見出し化・関連記事からの内部リンク。</p>
  </div>

  <div class="kw-block" id="kwBlockCtr">
    <h3 class="kw-subhead">✍️ クリックの取りこぼし（1ページ目なのにCTRが期待の半分以下）</h3>
    <div class="table-scroll">
    <table>
      <thead>
        <tr>
          <th style="width:28px"></th>
          <th>キーワード</th>
          <th>対象ページ</th>
          <th style="text-align:right;width:60px">順位</th>
          <th style="text-align:right;width:80px">表示回数</th>
          <th style="width:130px">CTR 実績/期待</th>
          <th style="text-align:right;width:110px">取りこぼし</th>
        </tr>
      </thead>
      <tbody id="kwCtrBody"></tbody>
    </table>
    </div>
    <p class="note">※ 期待CTR = その順位で平均的に得られるクリック率（業界平均カーブ）。実績が大きく下回る場合、検索結果でタイトル・説明文が魅力不足の可能性大。対策: 対象ページの&lt;title&gt;・meta descriptionにこのキーワードと具体的なベネフィットを入れる。</p>
  </div>

  <div class="grid-2-equal">
    <div class="kw-block" id="kwBlockRising">
      <h3 class="kw-subhead">📈 伸びているキーワード（前28日比）</h3>
      <div class="table-scroll">
      <table>
        <thead>
          <tr><th>キーワード</th><th style="text-align:right">クリック</th><th style="text-align:right">表示</th><th style="text-align:right">順位変動</th></tr>
        </thead>
        <tbody id="kwRisingBody"></tbody>
      </table>
      </div>
    </div>
    <div class="kw-block" id="kwBlockFalling">
      <h3 class="kw-subhead">📉 下がっているキーワード（前28日比）</h3>
      <div class="table-scroll">
      <table>
        <thead>
          <tr><th>キーワード</th><th style="text-align:right">クリック</th><th style="text-align:right">表示</th><th style="text-align:right">順位変動</th></tr>
        </thead>
        <tbody id="kwFallingBody"></tbody>
      </table>
      </div>
    </div>
  </div>
  <p class="note">※ 伸びているキーワードは「勝ちテーマ」＝同じ切り口の記事・実績を増やすと効果的。下がっているキーワードは競合に抜かれている可能性があるため、該当ページの情報更新（リライト）を検討してください。NEW = 前期に検索表示が無かった新規キーワード。</p>
</div>

</section>

<section id="speed" aria-label="表示速度" hidden>
<!-- ── Core Web Vitals ── -->
<div class="panel mb16">
  <div class="panel-head">
    <h2>サイト表示速度（モバイル）</h2>
    <button class="top-btn" id="cwvRetry" type="button">再計測</button>
  </div>
  <p id="cwvUpdated" role="status" style="font-size:13px;color:#475569;margin-bottom:12px">保存済みの計測値を確認しています…</p>
  <div class="cwv-grid" id="cwvGrid">
    <p class="no-data">読み込み中…</p>
  </div>
  <p class="note">Lighthouseでモバイル環境を再現した計測値です。90点以上は良好、50〜89点は要改善、49点以下は不良です。計測環境によって結果は変わります。</p>
</div>

</section>

<section id="advisor" aria-label="AI改善提案" hidden>
  <form class="panel mb16" id="targetForm">
    <div class="panel-head"><h2>ターゲット設定</h2><span>設定と実施履歴はこのブラウザに保存されます</span></div>
    <div class="target-fields">
      <label>顧客層<input name="customer" value="中小企業" maxlength="60" required></label>
      <label>職種・役割<input name="role" value="経営者・店舗オーナー" maxlength="60"></label>
      <label>対象地域<select name="area"><option>全国</option></select></label>
      <label>性別<select name="gender"><option>指定なし</option><option>男性</option><option>女性</option></select></label>
      <label>年齢の下限<input type="number" name="low" min="18" max="99" required value="30"></label>
      <label>年齢の上限<input type="number" name="high" min="18" max="99" required value="69"></label>
      <label>サービス<input name="service" value="ホームページ制作" maxlength="60" required></label>
      <label>目標<select name="goal"><option>お問い合わせ・LINE相談</option><option>検索からの流入</option><option>ページ閲覧数</option></select></label>
    </div>
    <div class="ad-actions"><button>保存して分析</button><span id="adStatus" role="status"></span></div>
  </form>
  <div id="adReport" aria-live="polite">アクセスデータを取得中です…</div>
  <div class="panel mb16" id="adModel" hidden>
    <div class="panel-head"><h2>端末内の生成AIで具体化</h2><button type="button" id="adGenerate">改善案を深掘り</button></div>
    <p id="adText" role="status"></p>
  </div>
  <div class="panel" id="adHistory" hidden></div>
</section>
<!-- ── Footer ── -->
<div class="dashboard-footer">
  <span id="footerNote">Google Analytics 4 Data API から取得した実データを表示しています（過去30日間）。</span>
</div>

</div><!-- /container -->

<script>
const reportButtons = document.querySelectorAll('.reports button');
reportButtons.forEach(button => button.addEventListener('click', () => {
  reportButtons.forEach(item => {
    item.setAttribute('aria-pressed', String(item === button));
    document.getElementById(item.getAttribute('aria-controls')).hidden = item !== button;
  });
}));

async function readReport(response) {
  if (response.status === 401) {
    location.reload();
    throw new Error('ログインの有効期限が切れました');
  }
  return response.json();
}

/* ===== Chart.js グローバル設定 ===== */
Chart.defaults.font.family = '-apple-system, BlinkMacSystemFont, "Hiragino Sans", "Yu Gothic", sans-serif';
Chart.defaults.font.size   = 12;
Chart.defaults.color       = '#475569';

const PALETTE = ['#4f46e5','#06b6d4','#10b981','#f59e0b','#ef4444','#a78bfa','#ec4899','#84cc16'];
const charts  = {};
let trendCache = {};

/* 流入元チャンネル名 日本語マップ（APIが英語で返した場合のフォールバック） */
const CHANNEL_MAP = {
  'Direct':            'ダイレクト',
  'Organic Search':    'オーガニック検索',
  'Referral':          '参照サイト',
  'Organic Social':    'SNS（自然流入）',
  'Paid Search':       '有料検索',
  'Email':             'メール',
  'Affiliates':        'アフィリエイト',
  'Display':           'ディスプレイ広告',
  'Paid Social':       'SNS（有料）',
  'Paid Video':        '動画広告',
  'Paid Shopping':     'ショッピング広告',
  'Organic Video':     '動画（自然流入）',
  'Organic Shopping':  'ショッピング（自然流入）',
  'Unassigned':        '未割り当て',
  '(other)':           'その他',
};
function jaChannel(label) { return CHANNEL_MAP[label] || label; }

/* ===== ユーティリティ ===== */
function fmtInt(n) { return Number(n || 0).toLocaleString(); }
function fmtDuration(sec) {
  sec = Math.round(Number(sec) || 0);
  const m = Math.floor(sec / 60), s = sec % 60;
  return m > 0 ? m + '分' + s + '秒' : s + '秒';
}
function setChange(el, change, unit, isPoint) {
  if (change === null || change === undefined || isNaN(change)) {
    el.textContent = '前月データなし'; el.className = 'kpi-change'; return;
  }
  const up = change >= 0;
  el.textContent = (up ? '▲ ' : '▼ ') + Math.abs(change) + (isPoint ? 'pt' : (unit || '%')) + '（前月比）';
  el.className = 'kpi-change ' + (up ? 'up' : 'down');
}
function escapeHtml(s) {
  return String(s).replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
}

/* ===== 期間切り替え ===== */
function switchPeriod(btn) {
  document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
  btn.classList.add('active');
  const period = btn.dataset.period;
  const d = trendCache[period];
  if (d) drawLine('pvTrendChart', d.labels, d.data);
}

/* ===== データ反映 ===== */
function render(d) {
  advisor.update({report:d});
  /* KPI */
  document.getElementById('kpiPv').textContent    = fmtInt(d.kpi.pv.value);
  setChange(document.getElementById('kpiPvChange'), d.kpi.pv.change);
  document.getElementById('kpiUsers').textContent = fmtInt(d.kpi.users.value);
  setChange(document.getElementById('kpiUsersChange'), d.kpi.users.change);
  const cvCount = d.kpi.cv ? ` <span style="font-size:14px;font-weight:600;color:#64748b">(${fmtInt(d.kpi.cv.value)}件)</span>` : '';
  document.getElementById('kpiCvr').innerHTML     = (d.kpi.cvr.value ?? 0) + '%' + cvCount;
  setChange(document.getElementById('kpiCvrChange'), d.kpi.cvr.change, null, true);
  document.getElementById('kpiEng').textContent   = fmtDuration(d.kpi.engagement.seconds);
  setChange(document.getElementById('kpiEngChange'), d.kpi.engagement.change);

  /* 最終更新日時 */
  if (d.generated_at) {
    const dt = new Date(d.generated_at);
    document.getElementById('lastUpdated').textContent =
      '最終更新: ' + dt.toLocaleString('ja-JP', {year:'numeric',month:'long',day:'numeric',hour:'2-digit',minute:'2-digit'});
  }
  if (d.stale) {
    document.getElementById('footerNote').textContent = '※ 最新の取得に失敗したため、前回取得データを表示しています。';
  }

  /* PV推移 (日別/週別/月別) */
  trendCache = {
    daily:   d.trend   || {labels:[],data:[]},
    weekly:  d.weekly  || {labels:[],data:[]},
    monthly: d.monthly || {labels:[],data:[]},
  };
  drawLine('pvTrendChart', trendCache.daily.labels, trendCache.daily.data);

  /* 流入元（ラベルを日本語に変換） */
  const srcLabels = (d.source.labels || []).map(jaChannel);
  drawDonut('sourceChart', srcLabels, d.source.data, PALETTE, '55%');
  drawSourceList({ labels: srcLabels, data: d.source.data });
  drawReferralDomains(d.referral_domains || []);

  /* 男女比・年齢層（Googleシグナル／プライバシーしきい値対象） */
  const demographicPeriod = d.demographics?.period || '過去365日間';
  document.getElementById('genderPeriod').textContent = '集計期間: ' + demographicPeriod;
  document.getElementById('agePeriod').textContent = '集計期間: ' + demographicPeriod;

  const genderLabels = d.gender?.labels || [];
  const genderData = d.gender?.data || [];
  const genderAvailable = genderData.some(v => Number(v) > 0);
  setDemographicStatus('genderChart', 'genderStatus', genderAvailable, d.demographics?.gender);
  if (genderAvailable) {
    const gColors = genderLabels.map(l => l === '女性' ? '#ec4899' : '#3b82f6');
    drawDonut('genderChart', genderLabels, genderData, gColors, '65%');
  }

  const ageLabels = d.age?.labels || [];
  const ageData = d.age?.data || [];
  const ageAvailable = ageData.some(v => Number(v) > 0);
  setDemographicStatus('ageChart', 'ageStatus', ageAvailable, d.demographics?.age);
  if (ageAvailable) drawBar('ageChart', ageLabels, ageData, '#7c3aed');

  /* デバイス */
  drawDonut('deviceChart', d.device.labels, d.device.data, PALETTE, '65%');

  /* 新規vsリピーター */
  drawDonut('nvrChart', (d.new_vs_returning||{}).labels||[], (d.new_vs_returning||{}).data||[],
    ['#4f46e5','#06b6d4'], '65%');

  /* ユーザー熱量ファネル */
  drawFunnel(d.funnel_stages || []);

  /* ページ別パフォーマンス */
  drawPageMetrics(d.page_metrics || []);

  /* 流入元×コンバージョン */
  drawSourceConv(d.source_conv || []);

  /* イベント */
  drawEvents(d.events || []);
  const linkLabels = {
    column_work_click: 'コラム → 制作実績', column_contact_click: 'コラム → 相談', service_case_click: 'サービス → 制作実績',
    work_service_click: '制作実績 → 料金・相談', web_price_click: 'ホームページ制作 → 料金',
    print_price_click: 'よくある質問 → 印刷料金', free_diagnosis_click: '無料診断の相談',
  };
  document.getElementById('linkClicks').innerHTML = d.link_clicks == null
    ? '<tr><td colspan="4">集計を取得できませんでした。最新データを取得してください。</td></tr>'
    : Object.entries(linkLabels).map(([key,label]) => {
      const {current=0, previous=0} = d.link_clicks[key] || {};
      const diff = current - previous;
      return `<tr><td>${label}</td><td>${fmtInt(current)}</td><td>${fmtInt(previous)}</td><td>${diff>0?'+':''}${fmtInt(diff)}</td></tr>`;
    }).join('');

  /* Search Console キーワード */
  drawScKeywords(d.sc_keywords || [], d.sc_error || '');

  /* Search Console ページ別 */
  drawScPages(d.sc_pages || []);

  /* キーワード機会分析 */
  drawKwAnalysis(d.sc_kw || null);

  /* 目標キーワード追跡 */
  drawTargetKeywords(d);

  /* オーガニックランディング */
  drawOrganicLanding(d.organic_landing || []);

  /* 地域 */
  drawRegions(d.region || []);
  const okinawaTotal = (d.region || []).find(r => r.name === 'Okinawa' || r.name === '沖縄');
  drawOkinawaCities(d.okinawa_cities || [], okinawaTotal ? okinawaTotal.count : 0);

  /* ── データが無い/計測できていないセクションは自動で非表示 ──
     （データが入れば次回更新時に自動で再表示される） */
  togglePanel('funnelWrap',         (d.funnel_stages || []).length > 0);
  togglePanel('pageMetricsBody',    (d.page_metrics  || []).length > 0);
  togglePanel('sourceConvBody',     (d.source_conv   || []).length > 0);
  togglePanel('eventList',          (d.events        || []).length > 0);
  togglePanel('scKeywordsBody',     (d.sc_keywords   || []).length > 0);
  togglePanel('scPagesBody',        (d.sc_pages      || []).length > 0);
  togglePanel('organicLandingBody', (d.organic_landing || []).length > 0);
  togglePanel('regionList',         (d.region        || []).length > 0);
}

/* 指定要素を含む .panel を表示/非表示（データ無しセクションを隠す） */
function togglePanel(childId, show) {
  const child = document.getElementById(childId);
  if (!child) return;
  const panel = child.closest('.panel');
  if (panel) panel.hidden = !show;
}

/* ===== グラフ描画 ===== */
function setDemographicStatus(chartId, statusId, available, meta) {
  const canvas = document.getElementById(chartId);
  const status = document.getElementById(statusId);
  if (available) {
    canvas.style.display = 'block';
    status.style.display = 'none';
    return;
  }
  if (charts[chartId]) {
    charts[chartId].destroy();
    delete charts[chartId];
  }
  canvas.style.display = 'none';
  status.style.display = 'flex';
  status.innerHTML = '<div><strong>集計データがありません</strong>' +
    (meta?.thresholded ? 'プライバシー保護のため、対象者が少ない場合は表示されません。' :
      'GA4のGoogle シグナル設定と同意設定をご確認ください。') + '</div>';
}

function drawLine(id, labels, data) {
  if (charts[id]) charts[id].destroy();
  charts[id] = new Chart(document.getElementById(id), {
    type: 'line',
    data: { labels, datasets: [{
      label: 'PV', data,
      borderColor: '#4f46e5', backgroundColor: 'rgba(79,70,229,.1)',
      fill: true, tension: 0.35, pointRadius: 2, pointHoverRadius: 5, borderWidth: 2.5,
    }]},
    options: {
      responsive: true, maintainAspectRatio: false,
      plugins: { legend: { display: false } },
      scales: {
        y: { beginAtZero: true, grid: { color: '#e2e8f0' } },
        x: { grid: { display: false }, ticks: { maxTicksLimit: 12 } },
      },
    },
  });
}

function drawDonut(id, labels, data, colors, cutout) {
  if (charts[id]) charts[id].destroy();
  if (!labels || !labels.length) {
    const ctx = document.getElementById(id);
    if (ctx) { const c = ctx.getContext('2d'); c.clearRect(0,0,ctx.width,ctx.height); }
    return;
  }
  charts[id] = new Chart(document.getElementById(id), {
    type: 'doughnut',
    data: { labels, datasets: [{ data, backgroundColor: colors, borderWidth: 0 }] },
    options: {
      responsive: true, maintainAspectRatio: false, cutout,
      plugins: { legend: { display: id !== 'sourceChart', position: 'bottom', labels: { boxWidth: 11, padding: 8 } } },
    },
  });
}

function drawBar(id, labels, data, color) {
  if (charts[id]) charts[id].destroy();
  charts[id] = new Chart(document.getElementById(id), {
    type: 'bar',
    data: { labels, datasets: [{ data, backgroundColor: color || '#4f46e5', borderRadius: 5 }] },
    options: {
      responsive: true, maintainAspectRatio: false,
      plugins: { legend: { display: false } },
      scales: {
        y: { beginAtZero: true, grid: { color: '#e2e8f0' } },
        x: { grid: { display: false } },
      },
    },
  });
}

function drawSourceList(source) {
  const el = document.getElementById('sourceList');
  if (!el) return;
  el.innerHTML = '';
  const total = (source.data || []).reduce((a,b) => a+b, 0) || 1;
  (source.labels || []).forEach((label, i) => {
    const count = source.data[i] || 0;
    const pct = (count / total * 100).toFixed(1);
    const item = document.createElement('div');
    item.className = 'source-item';
    item.innerHTML = `
      <span class="source-label">
        <span class="source-dot" style="background:${PALETTE[i % PALETTE.length]}"></span>
        ${escapeHtml(label)}
      </span>
      <span class="source-val">${fmtInt(count)} <span class="source-pct">(${pct}%)</span></span>`;
    el.appendChild(item);
  });
}

function drawReferralDomains(items) {
  const details = document.getElementById('referralDetails');
  const tbody   = document.getElementById('referralDomainBody');
  const count   = document.getElementById('referralCount');
  if (!details || !tbody || !count) return;

  tbody.innerHTML = '';
  if (!items.length) {
    details.hidden = true;
    details.open = false;
    return;
  }

  details.hidden = false;
  count.textContent = items.length + '件';
  items.forEach(item => {
    const tr = document.createElement('tr');
    tr.innerHTML = `
      <td class="referral-domain">${escapeHtml(item.source || '参照元不明')}</td>
      <td class="num">${fmtInt(item.sessions)}</td>
      <td class="num">${fmtInt(item.users)}</td>
      <td class="num">${fmtInt(item.conversions)}</td>
      <td class="num">${Number(item.cvr || 0).toFixed(2)}%</td>`;
    tbody.appendChild(tr);
  });
}

function drawPageMetrics(items) {
  const tbody = document.getElementById('pageMetricsBody');
  if (!tbody) return;
  tbody.innerHTML = '';
  if (!items.length) {
    tbody.innerHTML = '<tr><td colspan="6" class="no-data">データがありません</td></tr>'; return;
  }
  items.forEach((p, i) => {
    const engColor  = p.engagement >= 70 ? '#10b981' : p.engagement >= 40 ? '#f59e0b' : '#ef4444';
    const bounceColor = p.bounce <= 30 ? '#10b981' : p.bounce <= 60 ? '#f59e0b' : '#ef4444';
    const tr = document.createElement('tr');
    tr.innerHTML = `
      <td class="rank">${i + 1}</td>
      <td>
        <div class="page-title">${escapeHtml(p.title)}</div>
        <div class="path">${escapeHtml(p.path)}</div>
      </td>
      <td class="num">${fmtInt(p.pv)}</td>
      <td class="bar-cell">
        <div class="inline-bar">
          <div class="inline-bar-bg">
            <div class="inline-bar-fill" style="width:${Math.min(p.engagement,100)}%;background:${engColor}"></div>
          </div>
          <span class="bar-val" style="color:${engColor}">${p.engagement}%</span>
        </div>
      </td>
      <td class="bar-cell">
        <div class="inline-bar">
          <div class="inline-bar-bg">
            <div class="inline-bar-fill" style="width:${Math.min(p.bounce,100)}%;background:${bounceColor}"></div>
          </div>
          <span class="bar-val" style="color:${bounceColor}">${p.bounce}%</span>
        </div>
      </td>
      <td class="num">${fmtDuration(p.avg_time)}</td>`;
    tbody.appendChild(tr);
  });
}

function drawSourceConv(items) {
  const tbody = document.getElementById('sourceConvBody');
  if (!tbody) return;
  tbody.innerHTML = '';
  if (!items.length) {
    tbody.innerHTML = '<tr><td colspan="4" class="no-data">データがありません</td></tr>'; return;
  }
  items.forEach(item => {
    const tr = document.createElement('tr');
    tr.innerHTML = `
      <td>${escapeHtml(jaChannel(item.channel))}</td>
      <td class="num">${fmtInt(item.sessions)}</td>
      <td class="num">${fmtInt(item.conversions)}</td>
      <td class="num">${item.cvr}%</td>`;
    tbody.appendChild(tr);
  });
}

function drawEvents(items) {
  const el = document.getElementById('eventList');
  if (!el) return;
  el.innerHTML = '';
  if (!items.length) { el.innerHTML = '<p class="no-data">イベントデータがありません</p>'; return; }
  const max = Math.max(...items.map(e => e.count), 1);
  items.forEach(item => {
    const pct = (item.count / max * 100).toFixed(1);
    const div = document.createElement('div');
    div.className = 'event-item';
    div.innerHTML = `
      <span class="event-name" title="${escapeHtml(item.name)}">${escapeHtml(item.name)}</span>
      <div class="event-bar-bg">
        <div class="event-bar-fill" style="width:${pct}%"></div>
      </div>
      <span class="event-count">${fmtInt(item.count)}</span>`;
    el.appendChild(div);
  });
}

function drawScKeywords(keywords, errorMsg) {
  const tbody = document.getElementById('scKeywordsBody');
  const errEl = document.getElementById('scErrorNote');
  if (!tbody) return;
  tbody.innerHTML = '';

  if (errorMsg) {
    errEl.textContent = '⚠️ Search Console取得エラー: ' + errorMsg;
    errEl.style.display = 'block';
  }
  if (!keywords || !keywords.length) {
    tbody.innerHTML = '<tr><td colspan="6" class="no-data">検索データがありません（Search Consoleにデータが蓄積されるまでお待ちください）</td></tr>';
    return;
  }
  const maxClicks = Math.max(...keywords.map(k => k.clicks), 1);
  keywords.forEach((k, i) => {
    const ctrColor = k.ctr >= 5 ? '#10b981' : k.ctr >= 2 ? '#f59e0b' : '#94a3b8';
    const posColor = k.position <= 3 ? '#10b981' : k.position <= 10 ? '#f59e0b' : '#ef4444';
    const tr = document.createElement('tr');
    tr.innerHTML = `
      <td class="rank">${i + 1}</td>
      <td style="font-weight:500">${escapeHtml(k.query)}</td>
      <td class="num">
        <div class="inline-bar">
          <div class="inline-bar-bg">
            <div class="inline-bar-fill" style="width:${(k.clicks/maxClicks*100).toFixed(1)}%;background:#4f46e5"></div>
          </div>
          <span style="min-width:32px;text-align:right;font-weight:600">${fmtInt(k.clicks)}</span>
        </div>
      </td>
      <td class="num">${fmtInt(k.impressions)}</td>
      <td>
        <span style="font-weight:600;color:${ctrColor}">${k.ctr}%</span>
      </td>
      <td class="num" style="font-weight:600;color:${posColor}">${k.position}位</td>`;
    tbody.appendChild(tr);
  });
}

function drawScPages(items) {
  const tbody = document.getElementById('scPagesBody');
  if (!tbody) return;
  tbody.innerHTML = '';
  if (!items || !items.length) {
    tbody.innerHTML = '<tr><td colspan="7" class="no-data">ページ別の検索データがありません</td></tr>';
    return;
  }
  items.forEach((p, i) => {
    const posColor = p.position <= 3 ? '#10b981' : p.position <= 10 ? '#f59e0b' : '#ef4444';
    const ctrColor = p.ctr >= 5 ? '#10b981' : p.ctr >= 2 ? '#f59e0b' : '#94a3b8';
    const pageCell = p.title
      ? `<div class="page-title">${escapeHtml(p.title)}</div><div class="path">${escapeHtml(p.path)}</div>`
      : `<div class="path">${escapeHtml(p.path)}</div>`;
    const tr = document.createElement('tr');
    tr.innerHTML = `
      <td class="rank">${i + 1}</td>
      <td>${pageCell}</td>
      <td style="font-size:12px;color:#334155">${escapeHtml(p.top_query || '—')}</td>
      <td class="num">${fmtInt(p.clicks)}</td>
      <td class="num">${fmtInt(p.impressions)}</td>
      <td><span style="font-weight:600;color:${ctrColor}">${p.ctr}%</span></td>
      <td class="num" style="font-weight:600;color:${posColor}">${p.position}位</td>`;
    tbody.appendChild(tr);
  });
}

/* ===== キーワード機会分析 ===== */
function kwPageCell(item) {
  const t = item.page_title || '';
  const p = item.page_path || '';
  if (!t && !p) return '<span style="color:#94a3b8">—</span>';
  return `<div class="kw-page-mini" title="${escapeHtml(p)}">${escapeHtml(t || p)}</div>`;
}
function kwPosDelta(item) {
  if (item.is_new) return '<span style="color:#94a3b8">—</span>';   // NEWバッジはクエリ名の横に表示
  const d = item.pos_delta;
  if (d === null || d === undefined) return '<span style="color:#94a3b8">—</span>';
  if (d > 0)  return `<span style="color:#10b981;font-weight:600">▲${d}</span>`;   // 順位改善
  if (d < 0)  return `<span style="color:#ef4444;font-weight:600">▼${Math.abs(d)}</span>`;
  return '<span style="color:#94a3b8">→</span>';
}

function drawKwAnalysis(kw) {
  const oppBody = document.getElementById('kwOppBody');
  if (!oppBody) return;

  const opp     = (kw && kw.opportunities) || [];
  const ctrGap  = (kw && kw.ctr_gap)       || [];
  const rising  = (kw && kw.rising)        || [];
  const falling = (kw && kw.falling)       || [];

  /* 全カテゴリ空ならパネルごと非表示（データが入れば自動再表示） */
  const hasAny = opp.length + ctrGap.length + rising.length + falling.length > 0;
  togglePanel('kwOppBody', hasAny);
  if (!hasAny) return;

  /* 見込みクリック合計（ヘッダー右） */
  const total = (kw && kw.potential_total) || 0;
  document.getElementById('kwPotential').innerHTML = total > 0
    ? `改善で見込める追加クリック <span class="kw-potential">約${fmtInt(total)}回/月</span>`
    : '';

  /* サブブロックごとに空なら非表示 */
  document.getElementById('kwBlockOpp').style.display     = opp.length     ? '' : 'none';
  document.getElementById('kwBlockCtr').style.display     = ctrGap.length  ? '' : 'none';
  document.getElementById('kwBlockRising').style.display  = rising.length  ? '' : 'none';
  document.getElementById('kwBlockFalling').style.display = falling.length ? '' : 'none';

  /* 🎯 あと一歩で1ページ目 */
  oppBody.innerHTML = opp.map((k, i) => `
    <tr>
      <td class="rank">${i + 1}</td>
      <td style="font-weight:500">${escapeHtml(k.query)}</td>
      <td>${kwPageCell(k)}</td>
      <td class="num" style="font-weight:600;color:#f59e0b">${k.position}位</td>
      <td class="num">${fmtInt(k.impressions)}</td>
      <td class="num">${fmtInt(k.clicks)}</td>
      <td class="num"><span class="kw-potential">${k.potential > 0 ? '+' + fmtInt(k.potential) + '回/月' : '+1回未満'}</span></td>
    </tr>`).join('');

  /* ✍️ CTR取りこぼし */
  document.getElementById('kwCtrBody').innerHTML = ctrGap.map((k, i) => `
    <tr>
      <td class="rank">${i + 1}</td>
      <td style="font-weight:500">${escapeHtml(k.query)}</td>
      <td>${kwPageCell(k)}</td>
      <td class="num" style="font-weight:600;color:#10b981">${k.position}位</td>
      <td class="num">${fmtInt(k.impressions)}</td>
      <td><span style="color:#ef4444;font-weight:600">${k.ctr}%</span>
          <span style="color:#94a3b8;font-size:11px"> / 期待${k.expected_ctr}%</span></td>
      <td class="num"><span class="kw-potential">+${fmtInt(k.potential)}回/月</span></td>
    </tr>`).join('');

  /* 📈📉 トレンド */
  const trendRow = (k) => `
    <tr>
      <td style="font-weight:500">${escapeHtml(k.query)}${k.is_new ? '<span class="kw-new-badge">NEW</span>' : ''}</td>
      <td class="num">${fmtInt(k.clicks)} <span style="font-size:11px">(${k.click_delta >= 0 ? '+' : ''}${k.click_delta})</span></td>
      <td class="num">${fmtInt(k.impressions)} <span style="font-size:11px">(${k.imp_delta >= 0 ? '+' : ''}${k.imp_delta})</span></td>
      <td class="num">${kwPosDelta(k)}</td>
    </tr>`;
  document.getElementById('kwRisingBody').innerHTML  = rising.map(trendRow).join('');
  document.getElementById('kwFallingBody').innerHTML = falling.map(trendRow).join('');
}

/* ===== 目標キーワード追跡 ===== */
const KWT_STORE = 'dneko_target_keywords';
let kwtIndex = { days: 90, queries: [] };   // Search Console のクエリ索引
let kwtConfig = [];                          // target_keywords.php の既定リスト

function kwtLoadUser() {
  try { return JSON.parse(localStorage.getItem(KWT_STORE) || '[]'); } catch (e) { return []; }
}
function kwtSaveUser(list) {
  try { localStorage.setItem(KWT_STORE, JSON.stringify(list)); } catch (e) {}
}

function addTargetKeyword() {
  const input = document.getElementById('kwTargetInput');
  const kw = (input.value || '').trim().replace(/\s+/g, ' ');
  if (!kw) return;
  const list = kwtLoadUser();
  const exists = list.includes(kw) || kwtConfig.includes(kw);
  if (!exists) { list.push(kw); kwtSaveUser(list); }
  input.value = '';
  renderTargetKeywords();
}
function removeTargetKeyword(kw) {
  kwtSaveUser(kwtLoadUser().filter(k => k !== kw));
  renderTargetKeywords();
}

/* 目標キーワードを Search Console 索引と照合 */
function kwtMatch(kw) {
  const norm = (s) => s.toLowerCase().replace(/[\s　]+/g, ' ').trim();
  const target = norm(kw);
  const exact = kwtIndex.queries.find(q => norm(q.q) === target);
  if (exact) return { hit: exact, related: [] };

  /* 完全一致なし → 関連クエリを拾う。
     日本語は「チラシデザイン」のように語が繋がるため、単語一致だけだと
     「レンタカー チラシ」を取りこぼす。文字2gramの重なりでも評価する。 */
  const bigrams = (s) => {
    const t = s.replace(/ /g, '');
    const set = new Set();
    for (let i = 0; i < t.length - 1; i++) set.add(t.slice(i, i + 2));
    return set;
  };
  const words    = target.split(' ').filter(w => w.length >= 2);
  const targetBg = bigrams(target);
  const bgTotal  = Math.max(1, targetBg.size);

  const related = kwtIndex.queries
    .map(q => {
      const nq = norm(q.q);
      if (nq.length > 40) return null;                       // 異常に長いクエリはノイズ
      let bgHit = 0;
      bigrams(nq).forEach(b => { if (targetBg.has(b)) bgHit++; });
      const wordHit = words.filter(w => nq.includes(w)).length;
      if (bgHit < 2 && wordHit < 1) return null;             // かすっただけの語は除外
      // 「沖縄」のような汎用語1つに引っ張られないよう、一致率を主軸にする
      return { q, score: bgHit / bgTotal + wordHit * 0.1 };
    })
    .filter(Boolean)
    .sort((a, b) => (b.score - a.score) || (a.q.pos - b.q.pos) || (b.q.imp - a.q.imp))
    .slice(0, 3)
    .map(r => r.q);
  return { hit: null, related };
}

/* 順位から「状態」と「次の一手」を決める */
function kwtAdvice(hit, related) {
  if (!hit) {
    const base = related.length
      ? `このキーワード専用のページがまだ弱い状態です。まず「${escapeHtml(related[0].q)}」で拾えている実績ページを足がかりに、狙うキーワードをタイトル・見出し・本文に入れた専用ページ（サービス紹介／料金／地域名入り）を用意してください。`
      : 'このキーワードで検索結果に一度も表示されていません。まずキーワードをタイトル・H1・本文に含む専用ページを新規作成するのが第一歩です。';
    return { status: '圏外', color: '#94a3b8', bg: '#f1f5f9', advice: base };
  }
  const p = hit.pos;
  if (p <= 3)  return { status: '🏆 上位表示', color: '#10b981', bg: '#ecfdf5',
    advice: '獲得済み。この順位を維持しつつ、関連キーワード（地域名・サービス名の組み合わせ）へ横展開すると流入が増えます。' };
  if (p <= 10) return { status: '✅ 1ページ目', color: '#10b981', bg: '#ecfdf5',
    advice: '1ページ目に入っています。次はクリック率の改善が効きます。対象ページの&lt;title&gt;と説明文に、このキーワードと具体的な強み（実績数・地域・料金）を入れてください。' };
  if (p <= 20) return { status: '🎯 あと一歩', color: '#f59e0b', bg: '#fffbeb',
    advice: '1ページ目まであと少しです。対象ページの内容を厚くし（事例・料金・よくある質問を追加）、関連記事からこのページへ内部リンクを張ると押し上げられます。' };
  if (p <= 50) return { status: '⚠️ 2〜5ページ目', color: '#f59e0b', bg: '#fffbeb',
    advice: 'ページは認識されていますが評価が不足しています。このキーワードを見出しに使い、実績・写真・具体的な地域情報を追加して情報量を増やしてください。' };
  return { status: '🔻 圏外に近い', color: '#ef4444', bg: '#fef2f2',
    advice: '表示はされていますが、ほぼ見られない位置です。このキーワード専用のページを作るか、既存ページを大幅にリライトする判断が必要です。' };
}

function renderTargetKeywords() {
  const tbody = document.getElementById('kwTargetBody');
  if (!tbody) return;

  const userList = kwtLoadUser();
  const all = kwtConfig.map(k => ({ kw: k, own: false }))
    .concat(userList.map(k => ({ kw: k, own: true })));

  if (!all.length) {
    tbody.innerHTML = '<tr><td colspan="6" class="no-data">上の入力欄から、狙いたいキーワードを追加してください</td></tr>';
    return;
  }

  /* 順位が良い順 → 圏外は最後 */
  const rows = all.map(t => {
    const m = kwtMatch(t.kw);
    return { ...t, hit: m.hit, related: m.related };
  }).sort((a, b) => (a.hit ? a.hit.pos : 999) - (b.hit ? b.hit.pos : 999));

  tbody.innerHTML = rows.map(r => {
    const a = kwtAdvice(r.hit, r.related);
    const posCell = r.hit
      ? `<span style="font-weight:700;color:${a.color}">${r.hit.pos}位</span>`
      : '<span style="color:#cbd5e1">—</span>';
    const impCell = r.hit ? fmtInt(r.hit.imp) : '<span style="color:#cbd5e1">0</span>';

    let evidence = '';
    if (r.hit) {
      const page = r.hit.title || r.hit.path;
      evidence = `<div class="kwt-evidence">対象ページ: ${escapeHtml(page)}${r.hit.clicks ? ` ／ クリック${r.hit.clicks}回` : ' ／ クリック0回'}</div>`;
    } else if (r.related.length) {
      const rel = r.related.map(q => `${escapeHtml(q.q)}(${q.pos}位)`).join('、 ');
      evidence = `<div class="kwt-evidence">近いキーワードでの実績: ${rel}</div>`;
    }

    return `<tr>
      <td><span class="kwt-kw">${escapeHtml(r.kw)}</span>${r.own ? '' : '<span class="kwt-src">既定</span>'}</td>
      <td><span class="kwt-status" style="background:${a.bg};color:${a.color}">${a.status}</span></td>
      <td class="num">${posCell}</td>
      <td class="num">${impCell}</td>
      <td><div class="kwt-advice">${a.advice}</div>${evidence}</td>
      <td>${r.own ? `<button class="kwt-del" title="削除" data-kw="${escapeHtml(r.kw)}">✕</button>` : ''}</td>
    </tr>`;
  }).join('');
}

/* Enterキーでの追加と、削除ボタン（イベント委譲） */
document.addEventListener('DOMContentLoaded', function () {
  const input = document.getElementById('kwTargetInput');
  if (input) {
    input.addEventListener('keydown', function (e) {
      if (e.key === 'Enter') { e.preventDefault(); addTargetKeyword(); }
    });
  }
  const tbody = document.getElementById('kwTargetBody');
  if (tbody) {
    tbody.addEventListener('click', function (e) {
      const btn = e.target.closest('.kwt-del');
      if (btn) removeTargetKeyword(btn.dataset.kw);
    });
  }
});

function drawTargetKeywords(d) {
  kwtConfig = d.sc_targets || [];
  kwtIndex  = d.sc_query_index || { days: 90, queries: [] };
  const label = document.getElementById('kwTargetPeriod');
  if (label) {
    label.textContent = `過去${kwtIndex.days || 90}日の実測 / 検索表示された全${fmtInt(kwtIndex.total || 0)}キーワードと照合`
      + (d.rank_api_on ? ' / 順位取得API有効' : '');
  }
  renderTargetKeywords();
}

/* ===== Core Web Vitals ===== */
function cwvScoreColor(score) {
  return score >= 90 ? '#10b981' : score >= 50 ? '#f59e0b' : '#ef4444';
}
function cwvMetricColor(val, good, poor) {
  return val <= good ? '#10b981' : val <= poor ? '#f59e0b' : '#ef4444';
}
function cwvTime(seconds) {
  return new Date(seconds * 1000).toLocaleString('ja-JP', {
    year:'numeric',month:'short',day:'numeric',hour:'2-digit',minute:'2-digit',timeZone:'Asia/Tokyo'
  });
}
function renderCwv(data) {
  const grid = document.getElementById('cwvGrid');
  const results = data.results;
  // 古い参考値は現在の改善提案には使わない。
  advisor.update({speed:results.filter(r=>r.measured_at * 1000 > Date.now()-7*86400000)});
  grid.innerHTML = results.map(r => {
    if (r.error) {
      return `<div class="cwv-card">
        <div class="cwv-page-label">${escapeHtml(r.label)}</div>
        <div class="cwv-page-path">${escapeHtml(r.url)}</div>
        <p class="no-data">${escapeHtml(r.error)}</p>
      </div>`;
    }
    const sc = cwvScoreColor(r.score);
    const scoreText = r.score >= 90 ? '良好' : r.score >= 50 ? '要改善' : '不良';
    const lcpSec = (r.lcp / 1000).toFixed(1);
    const lcpColor = cwvMetricColor(r.lcp, 2500, 4000);
    const clsColor = cwvMetricColor(r.cls, 0.1, 0.25);
    const tbtColor = cwvMetricColor(r.tbt, 200, 600);
    return `<div class="cwv-card">
      <div class="cwv-page-label">${escapeHtml(r.label)}</div>
      <div class="cwv-page-path">${escapeHtml(r.url)}</div>
      <p style="font-size:12px;margin-bottom:10px;color:#475569">${escapeHtml(r.source)} ／ ${cwvTime(r.measured_at)} 計測</p>
      <div class="cwv-score-row">
        <div class="cwv-score-circle" style="color:${sc};border-color:${sc}">${r.score}</div>
        <div class="cwv-score-label">パフォーマンス<br><strong style="color:${sc}">${scoreText}</strong></div>
      </div>
      <div class="cwv-metrics">
        <div class="cwv-metric"><span class="cwv-metric-name">LCP（最大コンテンツ描画）</span><span class="cwv-metric-val" style="color:${lcpColor}">${lcpSec}秒</span></div>
        <div class="cwv-metric"><span class="cwv-metric-name">CLS（レイアウトのずれ）</span><span class="cwv-metric-val" style="color:${clsColor}">${r.cls}</span></div>
        <div class="cwv-metric"><span class="cwv-metric-name">TBT（操作ブロック時間）</span><span class="cwv-metric-val" style="color:${tbtColor}">${Math.round(r.tbt)}ms</span></div>
      </div>
    </div>`;
  }).join('');
}

function drawOrganicLanding(items) {
  const tbody = document.getElementById('organicLandingBody');
  if (!tbody) return;
  tbody.innerHTML = '';
  if (!items.length) {
    tbody.innerHTML = '<tr><td colspan="3" class="no-data">データがありません</td></tr>'; return;
  }
  items.forEach((p, i) => {
    const tr = document.createElement('tr');
    tr.innerHTML = `
      <td class="rank">${i+1}</td>
      <td><div class="path">${escapeHtml(p.path)}</div></td>
      <td class="num">${fmtInt(p.sessions)}</td>`;
    tbody.appendChild(tr);
  });
}

const prefectureNames = new Map(Object.entries({
  Hokkaido:'北海道', Aomori:'青森県', Iwate:'岩手県', Miyagi:'宮城県', Akita:'秋田県', Yamagata:'山形県', Fukushima:'福島県',
  Ibaraki:'茨城県', Tochigi:'栃木県', Gunma:'群馬県', Saitama:'埼玉県', Chiba:'千葉県', Tokyo:'東京都', Kanagawa:'神奈川県',
  Niigata:'新潟県', Toyama:'富山県', Ishikawa:'石川県', Fukui:'福井県', Yamanashi:'山梨県', Nagano:'長野県',
  Gifu:'岐阜県', Shizuoka:'静岡県', Aichi:'愛知県', Mie:'三重県', Shiga:'滋賀県', Kyoto:'京都府', Osaka:'大阪府',
  Hyogo:'兵庫県', Nara:'奈良県', Wakayama:'和歌山県', Tottori:'鳥取県', Shimane:'島根県', Okayama:'岡山県',
  Hiroshima:'広島県', Yamaguchi:'山口県', Tokushima:'徳島県', Kagawa:'香川県', Ehime:'愛媛県', Kochi:'高知県',
  Fukuoka:'福岡県', Saga:'佐賀県', Nagasaki:'長崎県', Kumamoto:'熊本県', Oita:'大分県', Miyazaki:'宮崎県',
  Kagoshima:'鹿児島県', Okinawa:'沖縄県', '(not set)':'不明'
}));

function drawRegions(regions) {
  const list = document.getElementById('regionList');
  list.innerHTML = '';
  if (!regions.length) { list.innerHTML = '<div class="no-data">データがありません</div>'; return; }
  const max = Math.max(...regions.map(r => r.count), 1);
  regions.forEach(r => {
    const el = document.createElement('div');
    el.className = 'region-item';
    el.innerHTML = `
      <span style="color:#334155;font-weight:500">${escapeHtml(prefectureNames.get(r.name) || r.name)}</span>
      <div class="region-bar-bg">
        <div class="region-bar" style="width:${(r.count/max*100).toFixed(1)}%"></div>
      </div>
      <span class="region-count">${fmtInt(r.count)}</span>`;
    list.appendChild(el);
  });
}

function drawFunnel(stages) {
  const el = document.getElementById('funnelWrap');
  if (!el) return;
  if (!stages || !stages.length) {
    el.innerHTML = '<p class="no-data">ファネルデータがありません</p>'; return;
  }
  const colors = ['#4f46e5','#6366f1','#818cf8','#a5b4fc','#10b981'];
  const maxUsers = stages[0]?.users || 1;
  let html = '';
  stages.forEach((s, i) => {
    const barW = maxUsers > 0 ? (s.users / maxUsers * 100).toFixed(1) : 0;
    const col  = colors[i] || '#4f46e5';
    html += `
      <div class="funnel-row">
        <div class="funnel-num" style="background:${col}">${s.stage}</div>
        <div class="funnel-content">
          <div class="funnel-label">${escapeHtml(s.label)}</div>
          <div class="funnel-bar-outer">
            <div class="funnel-bar-inner" style="width:${barW}%;background:${col}">
              ${s.users > 0 ? `<span class="funnel-bar-lbl">${fmtInt(s.users)}人</span>` : ''}
            </div>
          </div>
        </div>
        <div class="funnel-meta">
          <div class="funnel-users">${fmtInt(s.users)}<span style="font-size:12px;font-weight:400;margin-left:2px">人</span></div>
          <div class="funnel-rate">全体の ${s.rate_total}%</div>
        </div>
      </div>`;
    if (i < stages.length - 1) {
      const next = stages[i + 1];
      // 各ステージは独立したページ訪問者数のため、後段が前段を上回ることがある。
      // その場合は離脱0%・通過100%として表示する（マイナス％を出さない）。
      // ※ drop は「前段→当該段」の離脱数のため、この行では next.drop を使う
      const dropPct = Math.max(0, 100 - next.rate_prev).toFixed(1);
      const passPct = Math.min(next.rate_prev, 100);
      html += `
      <div class="funnel-drop-row">
        <div class="funnel-drop-vline"></div>
        <div class="funnel-drop-info">
          <span class="funnel-drop-text">▼ 離脱 ${fmtInt(next.drop)}人 (${dropPct}%)</span>
          <span class="funnel-next-text">次へ ${fmtInt(next.users)}人 (${passPct}%)</span>
        </div>
      </div>`;
    }
  });
  el.innerHTML = html;
}

function drawOkinawaCities(cities, okinawaTotal) {
  const list = document.getElementById('okinawaCityList');
  if (!list) return;
  list.innerHTML = '';
  if (!cities || !cities.length) {
    const totalMsg = okinawaTotal
      ? `沖縄県からのアクセスは過去30日で <strong>${okinawaTotal}人</strong> です。<br>市区町村別の内訳は、ユーザー数が少ないためGoogleのプライバシー保護により表示できません（過去180日のデータを集計中）。`
      : '沖縄県内のデータがありません（ユーザー数が少ない場合、Googleのプライバシー保護により非表示になることがあります）';
    list.innerHTML = `<div class="no-data" style="line-height:1.7">${totalMsg}</div>`;
    return;
  }
  const max = Math.max(...cities.map(c => c.count), 1);
  cities.forEach(c => {
    const el = document.createElement('div');
    el.className = 'region-item';
    el.innerHTML = `
      <span style="color:#334155;font-weight:500">${escapeHtml(c.name)}</span>
      <div class="region-bar-bg">
        <div class="region-bar" style="width:${(c.count/max*100).toFixed(1)}%;background:linear-gradient(90deg,#10b981,#06b6d4)"></div>
      </div>
      <span class="region-count">${fmtInt(c.count)}</span>`;
    list.appendChild(el);
  });
}

function showError(msg) {
  advisor.failed();
  document.getElementById('lastUpdated').textContent = '最終更新: 取得失敗';
  document.getElementById('footerNote').innerHTML =
    '⚠️ データの取得に失敗しました。サービスアカウント鍵の配置・権限設定をご確認ください。<br><span style="font-size:11px">' + escapeHtml(msg || '') + '</span>';
}

function forceRefresh() {
  fetch('ga4_api.php?refresh=1')
    .then(readReport)
    .then(d => { if (d.error && !d.kpi) { showError(d.error); return; } render(d); })
    .catch(e => showError(e.message));
}

</script>
<script src="advisor.js?v=1"></script>
<script>
/* ===== 初回データ取得 ===== */
fetch('ga4_api.php')
  .then(readReport)
  .then(d => { if (d.error && !d.kpi) { showError(d.error); return; } render(d); })
  .catch(e => showError(e.message));

/* 保存値を先に描画し、期限の切れたページだけを1件ずつ更新する。 */
const retryCwv = document.getElementById('cwvRetry');
const cwvStatus = document.getElementById('cwvUpdated');
async function loadCwv(force = false) {
  if (retryCwv.disabled) return;
  retryCwv.disabled = true;
  let data;
  try {
    data = await fetch('cwv_api.php?cached=1').then(readReport);
    renderCwv(data);
    for (const [i, page] of data.results.entries()) {
      if (data.quota_until) break;
      if (!page.pending && !force) continue;
      cwvStatus.textContent = page.label + 'を再計測中です。完了まで保存済みの結果を表示します。';
      data = await fetch('cwv_api.php?page=' + i + (force ? '&refresh=1' : '')).then(readReport);
      renderCwv(data);
    }
    if (data.quota_until) {
      cwvStatus.textContent = 'Googleの計測上限に達したため、保存済みの結果を表示しています。' +
        cwvTime(data.quota_until) + '以降に再試行できます。';
    } else if (data.results.some(r=>r.error || r.retry_at*1000>Date.now())) {
      cwvStatus.textContent = '一部の計測を更新できませんでした。保存済みの結果があるページは前回の値を表示しています。';
    } else {
      cwvStatus.textContent = '各ページの最終計測日時は日本時間です。計測から24時間を過ぎると、次のアクセス時に再計測を試みます。';
    }
  } catch {
    cwvStatus.textContent = '計測結果を更新できませんでした。時間をおいて再計測してください。';
    if (!data) document.getElementById('cwvGrid').replaceChildren();
  } finally {
    const wait = (data?.quota_until || 0) * 1000 - Date.now();
    if (wait > 0) {
      retryCwv.textContent = '再計測待ち';
      setTimeout(() => {
        retryCwv.disabled = false;
        retryCwv.textContent = '再計測';
      }, wait);
    } else {
      retryCwv.disabled = false;
    }
  }
}
retryCwv.addEventListener('click',()=>loadCwv(true));
loadCwv();

/* ===== 個別熱量スコア取得 ===== */
const TIER_META = {
  hot:  { label: '🔥 Hot',  color: '#ef4444', bg: '#fef2f2' },
  warm: { label: '☀️ Warm', color: '#f59e0b', bg: '#fffbeb' },
  cool: { label: '🌡️ Cool', color: '#3b82f6', bg: '#eff6ff' },
  cold: { label: '❄️ Cold', color: '#94a3b8', bg: '#f8fafc' },
};

function renderHeatScore(h) {
  advisor.update({heat:h});
  document.getElementById('heatTotal').textContent = fmtInt(h.total);
  document.getElementById('heatAvg').textContent   = h.avg_score;
  document.getElementById('heatHot').textContent   = fmtInt(h.dist.hot  || 0);
  document.getElementById('heatWarm').textContent  = fmtInt(h.dist.warm || 0);
  document.getElementById('heatCool').textContent  = fmtInt(h.dist.cool || 0);
  document.getElementById('heatCold').textContent  = fmtInt(h.dist.cold || 0);
  document.getElementById('heatUpdated').textContent = '自サイト計測データ';

  const listEl = document.getElementById('hotList');
  if (!h.hot_list || h.hot_list.length === 0) {
    listEl.innerHTML = '<p class="no-data">まだデータが蓄積されていません（訪問者が増えると表示されます）</p>';
    return;
  }
  listEl.innerHTML = h.hot_list.map((v, i) => {
    const tm = TIER_META[v.tier] || TIER_META.cold;
    const badge = `<span class="tier-badge" style="background:${tm.bg};color:${tm.color}">${tm.label}</span>`;
    const pages = (v.top_pages || []).map(p => p.p).join(' / ') || '—';

    /* ── 行動属性チップ（匿名のまま「どんな見込み客か」を表示）── */
    const chips = [];
    if (v.source && v.source !== '不明')      chips.push(`<span class="hot-chip src">${escapeHtml(v.source)}</span>`);
    if (v.device && v.device !== '不明')      chips.push(`<span class="hot-chip">${escapeHtml(v.device)}</span>`);
    if (v.region && v.region !== '地域不明')  chips.push(`<span class="hot-chip geo">📍${escapeHtml(v.region)}</span>`);
    const first = v.first_seen ? relDays(v.first_seen) : '';
    if (first)                                chips.push(`<span class="hot-chip time">${escapeHtml(first)}</span>`);
    if (v.label)                              chips.push(`<span class="hot-chip act">${escapeHtml(v.label)}</span>`);

    return `<div class="hot-item">
      <div class="hot-rank">${i + 1}</div>
      <div>
        <div class="hot-id">${escapeHtml(v.id)}</div>
        <div class="hot-chips">${chips.join('')}</div>
        <div class="hot-pages" title="${escapeHtml(pages)}">${escapeHtml(pages)}</div>
      </div>
      <div class="hot-sessions" title="訪問回数">${v.sessions}回訪問</div>
      <div>
        <span class="hot-score" style="color:${tm.color}">${v.score}pt</span>
        ${badge}
      </div>
    </div>`;
  }).join('');
}

/* 初回訪問日 → 相対表記 */
function relDays(iso) {
  const d = new Date(iso);
  if (isNaN(d.getTime())) return '';
  const days = Math.floor((Date.now() - d.getTime()) / 86400000);
  if (days <= 0)    return '初回 今日';
  if (days < 30)    return `初回 ${days}日前`;
  if (days < 365)   return `初回 ${Math.floor(days / 30)}ヶ月前`;
  return `初回 ${Math.floor(days / 365)}年前`;
}

fetch('../visitor_tracker.php?action=stats')
  .then(readReport)
  .then(h => renderHeatScore(h))
  .catch(() => {
    document.getElementById('heatUpdated').textContent = '取得失敗';
    document.getElementById('hotList').innerHTML = '<p class="no-data">データ取得に失敗しました</p>';
  });
</script>
</body>
</html>
