<?php
/*
 * Theme «c1v2» (care1) — Mahmoud's new one-page design (afnan_care1_website_v2.zip, 19 Dec 2026), replacing the earlier care1 theme.
 * Rep-site rules: the rep's number and code come from reps.json, every WhatsApp text ends with the site code, noindex,
 * the rep's pixels, FAQ from data.json; no centre-wide numbers, handle or main-site link. Vision 2030 logo kept at Mahmoud's request.
 */
if (!isset($rep, $data, $I)) { http_response_code(404); exit; }
if ($page !== 'home') { header('Location: ' . $u('/'), true, 302); exit; }
?><!doctype html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="robots" content="noindex, nofollow">
<link rel="icon" href="/img/mark.png">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="color-scheme" content="light">
<meta name="description" content="مركز أفنان الفائقة للخدمات الطبية — رعاية طبية وتمريضية منزلية بخطة مكتوبة وتقرير يومي، في جميع مناطق المملكة، على مدار الساعة.">
<link rel="icon" href="/img/n1/logo.png">
<title><?= e(BRAND) ?> | رعاية طبية منزلية في جميع مناطق المملكة</title>
<style>
@font-face{font-family:Thmanyah;src:url(/fonts/thmanyah/thmanyah-sans-Regular.woff2) format("woff2");font-weight:400;font-display:swap}
@font-face{font-family:Thmanyah;src:url(/fonts/thmanyah/thmanyah-sans-Medium.woff2) format("woff2");font-weight:500;font-display:swap}
@font-face{font-family:Thmanyah;src:url(/fonts/thmanyah/thmanyah-sans-Bold.woff2) format("woff2");font-weight:700;font-display:swap}
@font-face{font-family:Thmanyah;src:url(/fonts/thmanyah/thmanyah-sans-Black.woff2) format("woff2");font-weight:900;font-display:swap}
:root{--navy:#01246F;--deep:#011A55;--green:#028E40;--green2:#06a84c;--ink:#0a1f45;--mut:#5a6b8c;--paper:#f2f5f0;--card:#ffffff;--line:#d8e0d4;--mint:#e3f0e4;--gold:#c69a4a;--radius:20px}
*{box-sizing:border-box;margin:0;padding:0}
html{scroll-behavior:smooth}
body{font-family:Thmanyah,system-ui,sans-serif;color:var(--ink);background:var(--paper);line-height:1.75;overflow-x:hidden;
background-image:linear-gradient(rgba(1,36,111,.045) 1px,transparent 1px),linear-gradient(90deg,rgba(1,36,111,.045) 1px,transparent 1px);background-size:44px 44px}
img{display:block;max-width:100%}
a{color:inherit;text-decoration:none}
button{font-family:inherit;cursor:pointer}
.wrap{width:min(1180px,92%);margin-inline:auto}
.num{direction:ltr;unicode-bidi:embed;font-variant-numeric:tabular-nums}
/* header */
header{position:sticky;top:0;z-index:60;background:rgba(255,255,255,.92);backdrop-filter:blur(14px);border-bottom:1px solid var(--line)}
.hbar{display:flex;align-items:center;gap:14px;padding:10px 0}
.brand{display:flex;align-items:center;gap:10px;margin-inline-end:auto}
.brand img{height:46px;width:auto}
.brand b{font-weight:900;color:var(--navy);line-height:1.25;font-size:1rem;display:block}
.brand small{color:var(--mut);font-size:.72rem;line-height:1.2;display:block}
nav{display:none;gap:22px;font-weight:700;font-size:.92rem;color:var(--navy)}
nav a{padding:8px 2px}
nav a:hover{color:var(--green)}
.vision-h{height:34px;width:auto}
.btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;border:0;border-radius:999px;padding:13px 24px;font-weight:900;font-size:1rem;min-height:50px;transition:transform .2s,box-shadow .2s}
.btn:active{transform:scale(.98)}
.btn-g{background:linear-gradient(135deg,var(--green2),var(--green));color:#fff;box-shadow:0 10px 24px rgba(2,142,64,.28)}
.btn-g:hover{transform:translateY(-2px)}
.btn-o{background:#fff;color:var(--navy);border:2px solid var(--navy)}
.btn-sm{padding:9px 18px;min-height:42px;font-size:.92rem}
.wa-ic{width:20px;height:20px;flex:none}
/* hero */
.hero{padding:44px 0 0;position:relative}
.file-tag{display:inline-flex;align-items:center;gap:10px;background:var(--navy);color:#fff;border-radius:8px 8px 0 0;padding:7px 18px;font-weight:700;font-size:.85rem}
.file-tag i{width:8px;height:8px;border-radius:50%;background:#3ee08a;animation:pulse 1.8s infinite}
@keyframes pulse{0%,100%{box-shadow:0 0 0 0 rgba(62,224,138,.55)}50%{box-shadow:0 0 0 7px rgba(62,224,138,0)}}
.hero-card{background:#fff;border:1px solid var(--line);border-radius:0 var(--radius) var(--radius) var(--radius);padding:clamp(22px,4.5vw,52px);box-shadow:0 24px 60px rgba(1,26,85,.09);position:relative}
h1{font-weight:900;color:var(--navy);font-size:clamp(1.85rem,6.4vw,3.7rem);line-height:1.45;letter-spacing:-.01em}
h1 .g{color:var(--green);position:relative;white-space:nowrap}
h1 .g svg{position:absolute;right:0;left:0;bottom:-.12em;width:100%;height:.22em}
.hero-sub{margin-top:16px;font-size:clamp(1rem,2.6vw,1.18rem);color:#33476e;max-width:46rem}
.hero-cta{display:flex;flex-wrap:wrap;gap:12px;margin-top:26px;align-items:center}
.hero-phone{display:flex;flex-direction:column;line-height:1.3}
.hero-phone small{color:var(--mut);font-size:.78rem;font-weight:700}
.hero-phone a{font-weight:900;color:var(--navy);font-size:1.25rem;padding:4px 0}
.stamp{position:absolute;top:26px;left:26px;width:104px;height:104px;border:2.5px solid var(--green);color:var(--green);border-radius:50%;display:none;place-items:center;text-align:center;font-weight:900;font-size:.72rem;line-height:1.5;transform:rotate(-12deg);padding:10px;opacity:.9}
.stamp::after{content:"";position:absolute;inset:5px;border:1.5px dashed var(--green);border-radius:50%}
.hero-photo{margin-top:26px;border-radius:var(--radius);overflow:hidden;position:relative;box-shadow:0 30px 70px rgba(1,26,85,.18)}
.hero-photo img{width:100%;height:clamp(280px,58vw,560px);object-fit:cover;object-position:center 30%}
.hero-photo figcaption{position:absolute;bottom:14px;right:14px;background:rgba(1,26,85,.82);color:#fff;backdrop-filter:blur(8px);border-radius:12px;padding:8px 16px;font-size:.85rem;font-weight:700;display:flex;gap:8px;align-items:center}
.hero-photo figcaption i{width:8px;height:8px;border-radius:50%;background:#3ee08a;flex:none}
.ecg{position:absolute;bottom:14px;left:14px;background:rgba(255,255,255,.92);border-radius:12px;padding:6px 12px;display:flex;align-items:center;gap:8px;font-weight:900;color:var(--navy);font-size:.85rem}
.ecg svg{width:74px;height:26px}
.ecg polyline{fill:none;stroke:var(--green);stroke-width:2.5;stroke-linejoin:round;stroke-linecap:round;stroke-dasharray:220;stroke-dashoffset:220;animation:ecg 2.6s linear infinite}
@keyframes ecg{to{stroke-dashoffset:-220}}
.stats{display:grid;grid-template-columns:repeat(4,1fr);background:#fff;border:1px solid var(--line);border-radius:var(--radius);margin-top:18px;overflow:hidden}
.stats div{padding:18px 10px;text-align:center;border-inline-start:1px solid var(--line)}
.stats div:first-child{border-inline-start:0}
.stats b{display:block;font-size:clamp(1.3rem,4.5vw,2rem);font-weight:900;color:var(--navy);line-height:1.2}
.stats b em{font-style:normal;color:var(--green)}
.stats span{font-size:.8rem;color:var(--mut);font-weight:700}
/* sections */
section{padding:70px 0 6px}
.sec-head{max-width:46rem;margin-bottom:30px}
.kicker{display:inline-block;background:var(--mint);color:var(--green);font-weight:900;font-size:.82rem;border-radius:999px;padding:5px 16px;margin-bottom:14px}
h2{font-weight:900;color:var(--navy);font-size:clamp(1.55rem,5vw,2.5rem);line-height:1.5}
h2 .g{color:var(--green)}
.sec-head p{color:#41557c;margin-top:10px;font-size:1.05rem}
.reveal{transition:opacity .7s ease,transform .7s ease}
.reveal.in{opacity:1;transform:none}
/* day report */
.report{background:var(--deep);border-radius:26px;color:#fff;padding:clamp(22px,4vw,44px);position:relative;overflow:hidden}
.report::before{content:"";position:absolute;inset:0;background-image:linear-gradient(rgba(255,255,255,.05) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.05) 1px,transparent 1px);background-size:38px 38px;pointer-events:none}
.report>*{position:relative}
.report h2{color:#fff}
.report .kicker{background:rgba(62,224,138,.16);color:#3ee08a}
.report .sec-head p{color:#b9c8e6}
.tabs{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:22px}
.tab{border:1.5px solid rgba(255,255,255,.28);background:transparent;color:#dbe5f7;border-radius:999px;padding:10px 20px;font-weight:900;min-height:46px;font-size:.95rem}
.tab.on{background:var(--green);border-color:var(--green);color:#fff}
.report-grid{display:grid;gap:16px}
.r-card{background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.14);border-radius:18px;padding:22px}
.r-card h3{font-weight:900;font-size:1.1rem;margin-bottom:14px;display:flex;justify-content:space-between;align-items:center;gap:10px}
.r-card h3 small{color:#3ee08a;font-size:.78rem;background:rgba(62,224,138,.14);padding:3px 12px;border-radius:999px}
.check{list-style:none;display:grid;gap:10px}
.check li{display:flex;gap:12px;align-items:flex-start;background:rgba(255,255,255,.06);border-radius:12px;padding:11px 14px;font-weight:500}
.check .ok{flex:none;width:24px;height:24px;border-radius:50%;background:var(--green);display:grid;place-items:center;margin-top:3px}
.check .ok svg{width:13px;height:13px}
.check time{margin-inline-start:auto;color:#9fb2d8;font-size:.82rem;font-weight:700;flex:none}
.vitals{display:grid;grid-template-columns:1fr 1fr;gap:12px}
.vital{background:rgba(255,255,255,.06);border-radius:14px;padding:16px}
.vital span{color:#9fb2d8;font-size:.82rem;font-weight:700;display:block}
.vital b{font-size:1.55rem;font-weight:900;line-height:1.3}
.vital small{color:#3ee08a;font-weight:700;font-size:.8rem}
.report-note{margin-top:16px;color:#8fa3cc;font-size:.83rem}
/* services index */
.chips{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:20px}
.chip{border:1.5px solid var(--line);background:#fff;color:var(--navy);border-radius:999px;padding:9px 18px;font-weight:900;min-height:44px;font-size:.92rem}
.chip.on{background:var(--navy);color:#fff;border-color:var(--navy)}
.index{background:#fff;border:1px solid var(--line);border-radius:var(--radius);overflow:hidden}
.row{border-bottom:1px solid var(--line)}
.row:last-child{border-bottom:0}
.row-btn{width:100%;background:none;border:0;display:flex;align-items:center;gap:14px;padding:17px 20px;text-align:right;min-height:64px}
.row-btn .no{font-weight:900;color:var(--green);font-size:.9rem;width:34px;flex:none}
.row-btn .t{font-weight:900;color:var(--navy);font-size:1.05rem;line-height:1.5}
.row-btn .c{margin-inline-start:auto;flex:none;font-size:.75rem;font-weight:700;color:var(--mut);background:var(--paper);border-radius:999px;padding:3px 12px;display:none}
.row-btn .plus{flex:none;width:34px;height:34px;border-radius:50%;border:2px solid var(--line);display:grid;place-items:center;font-weight:900;color:var(--green);transition:.3s;font-size:1.1rem;line-height:1}
.row.open .plus{transform:rotate(45deg);background:var(--green);color:#fff;border-color:var(--green)}
.row.open .row-btn .t{color:var(--green)}
.row-body{display:grid;grid-template-rows:0fr;transition:grid-template-rows .38s ease}
.row.open .row-body{grid-template-rows:1fr}
.row-body>div{overflow:hidden}
.row-inner{padding:2px 20px 22px 20px;display:flex;flex-wrap:wrap;gap:16px;align-items:center}
.row-inner p{color:#41557c;max-width:38rem;flex:1 1 260px}
.pick{border:0;background:var(--mint);color:var(--green);font-weight:900;border-radius:999px;padding:11px 20px;min-height:46px}
.pick:hover{background:var(--green);color:#fff}
/* photo split */
.split{display:grid;gap:18px}
.ph{border-radius:var(--radius);overflow:hidden;position:relative;min-height:340px}
.ph img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover}
.ph .cap{position:absolute;right:0;left:0;bottom:0;padding:60px 24px 22px;background:linear-gradient(transparent,rgba(1,18,60,.88));color:#fff}
.ph .cap b{font-size:1.3rem;font-weight:900;display:block;line-height:1.5}
.ph .cap p{color:#c9d6f0;font-size:.95rem}
/* programs */
.progs{display:grid;gap:16px}
.prog{background:#fff;border:2px solid var(--line);border-radius:var(--radius);padding:28px 24px;position:relative;text-align:right;width:100%}
.prog.on{border-color:var(--green);box-shadow:0 18px 44px rgba(2,142,64,.16)}
.prog .badge{position:absolute;top:-14px;right:22px;background:var(--gold);color:#fff;font-weight:900;font-size:.78rem;border-radius:999px;padding:4px 16px}
.prog h3{color:var(--navy);font-weight:900;font-size:1.35rem}
.prog .per{color:var(--green);font-weight:900;font-size:2rem;line-height:1.4}
.prog .per small{font-size:.9rem;color:var(--mut)}
.prog ul{list-style:none;margin-top:14px;display:grid;gap:9px;color:#41557c;font-weight:500}
.prog li{display:flex;gap:10px}
.prog li::before{content:"✓";color:var(--green);font-weight:900;flex:none}
.prog .sel{margin-top:20px;display:block;text-align:center;border-radius:999px;padding:12px;font-weight:900;background:var(--paper);color:var(--navy)}
.prog.on .sel{background:var(--green);color:#fff}
/* banner */
.banner{border-radius:26px;overflow:hidden;position:relative;margin-top:70px}
.banner img{width:100%;height:clamp(320px,60vw,480px);object-fit:cover;object-position:center 35%}
.banner .over{position:absolute;inset:0;background:linear-gradient(270deg,rgba(1,18,60,.9) 8%,rgba(1,18,60,.45) 55%,transparent 85%);display:flex;flex-direction:column;justify-content:center;padding:clamp(24px,5vw,56px);color:#fff}
.banner h2{color:#fff;max-width:24rem}
.banner p{color:#c9d6f0;max-width:26rem;margin:12px 0 22px}
.banner .btn{align-self:flex-start}
/* areas */
.areas{display:flex;flex-wrap:wrap;gap:10px}
.area{border:1.5px solid var(--line);background:#fff;border-radius:14px;padding:13px 20px;font-weight:900;color:var(--navy);min-height:52px;display:inline-flex;gap:9px;align-items:center;font-size:1rem}
.area svg{width:16px;height:16px;color:var(--green)}
.area.on{background:var(--navy);color:#fff;border-color:var(--navy)}
.area.on svg{color:#3ee08a}
/* steps */
.steps{display:grid;gap:14px;counter-reset:s}
.step{background:#fff;border:1px solid var(--line);border-radius:var(--radius);padding:24px;display:flex;gap:18px}
.step .n{flex:none;width:52px;height:52px;border-radius:16px;background:linear-gradient(140deg,var(--navy),#0a3d9e);color:#fff;display:grid;place-items:center;font-weight:900;font-size:1.2rem}
.step h3{color:var(--navy);font-weight:900}
.step p{color:#41557c;font-size:.97rem}
/* faq */
.faq{background:#fff;border:1px solid var(--line);border-radius:var(--radius);overflow:hidden}
.faq details{border-bottom:1px solid var(--line)}
.faq details:last-child{border-bottom:0}
.faq summary{cursor:pointer;font-weight:900;color:var(--navy);padding:19px 22px;list-style:none;display:flex;justify-content:space-between;gap:14px;align-items:center;min-height:60px}
.faq summary::-webkit-details-marker{display:none}
.faq summary::after{content:"+";color:var(--green);font-size:1.4rem;font-weight:900;flex:none}
.faq details[open] summary::after{content:"−"}
.faq details p{padding:0 22px 20px;color:#41557c}
/* booking */
.book{background:#fff;border:1px solid var(--line);border-radius:26px;overflow:hidden;display:grid;box-shadow:0 24px 60px rgba(1,26,85,.1)}
.book-side{background:linear-gradient(160deg,var(--navy),var(--deep));color:#fff;padding:clamp(26px,4vw,42px)}
.book-side h2{color:#fff}
.book-side p{color:#b9c8e6;margin-top:12px}
.book-side .big-phone{margin-top:26px;background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.16);border-radius:16px;padding:18px}
.book-side .big-phone small{color:#9fb2d8;font-weight:700}
.book-side .big-phone a{display:block;font-weight:900;font-size:1.7rem;color:#fff;line-height:1.4}
.book-side ul{list-style:none;margin-top:22px;display:grid;gap:10px;color:#dbe5f7;font-weight:500}
.book-side li{display:flex;gap:10px}
.book-side li::before{content:"✓";color:#3ee08a;font-weight:900}
form{padding:clamp(24px,4vw,42px);display:grid;gap:16px}
.f2{display:grid;gap:16px}
label{font-weight:900;color:var(--navy);font-size:.92rem;display:block}
input,select,textarea{width:100%;margin-top:7px;border:1.5px solid var(--line);border-radius:13px;padding:13px 16px;font-family:inherit;font-size:1rem;background:var(--paper);color:var(--ink);min-height:52px}
input:focus,select:focus,textarea:focus{outline:2px solid var(--green);background:#fff}
textarea{min-height:88px;resize:vertical}
.summary{background:var(--mint);border-radius:14px;padding:15px 18px;color:#065c2c;font-weight:700;font-size:.95rem;display:none}
.summary.show{display:block}
/* footer */
footer{margin-top:80px;background:var(--deep);color:#c9d6f0;padding:56px 0 130px}
.f-grid{display:grid;gap:34px}
footer .flogo{height:76px;width:auto}
footer .fvision{height:52px;width:auto;margin-top:18px}
footer h4{color:#fff;font-weight:900;margin-bottom:14px}
footer a{padding:5px 0;display:inline-block}
footer a:hover{color:#3ee08a}
.f-links{display:grid;justify-items:start}
.f-phone{font-weight:900;font-size:1.5rem;color:#fff!important}
.f-bottom{border-top:1px solid rgba(255,255,255,.14);margin-top:40px;padding-top:22px;font-size:.88rem;color:#8fa3cc;display:flex;flex-wrap:wrap;gap:8px 24px;justify-content:space-between}
/* sticky mobile */
.sticky{position:fixed;right:12px;left:12px;bottom:calc(12px + max(env(safe-area-inset-bottom,0px),var(--bottom-padding,0px)));z-index:70;display:grid;grid-template-columns:1fr 1.4fr;gap:10px;background:rgba(255,255,255,.94);backdrop-filter:blur(14px);border:1px solid var(--line);border-radius:20px;padding:10px;box-shadow:0 18px 44px rgba(1,26,85,.22)}
.sticky .btn{padding:12px 10px}
.toast{position:fixed;bottom:110px;right:50%;transform:translate(50%,20px);background:var(--navy);color:#fff;font-weight:700;border-radius:999px;padding:12px 24px;z-index:90;opacity:0;pointer-events:none;transition:.35s;max-width:90%;text-align:center}
.toast.show{opacity:1;transform:translate(50%,0)}
@media(min-width:760px){
 .report-grid{grid-template-columns:1.25fr 1fr}
 .split{grid-template-columns:1fr 1fr}
 .ph{min-height:460px}
 .progs{grid-template-columns:repeat(3,1fr)}
 .steps{grid-template-columns:1fr 1fr}
 .f2{grid-template-columns:1fr 1fr}
 .row-btn .c{display:block}
 .row-inner{padding-inline-start:68px}
 .stamp{display:grid}
 .f-grid{grid-template-columns:1.4fr 1fr 1fr}
}
@media(min-width:1020px){
 nav{display:flex}
 .book{grid-template-columns:.85fr 1.15fr}
 .steps{grid-template-columns:repeat(4,1fr)}
 .step{flex-direction:column}
 .sticky{display:none}
 footer{padding-bottom:40px}
}
@media(prefers-reduced-motion:reduce){*{animation:none!important;transition:none!important}.reveal{opacity:1;transform:none}html{scroll-behavior:auto}}


/* mobile spacing fixes */
@media(max-width:759px){
 .hero-cta{flex-direction:column;align-items:stretch;gap:12px}
 .hero-cta .btn{width:100%;align-self:stretch}
 .hero-phone{align-items:center;text-align:center;margin-top:4px}
 .r-card h3{flex-direction:column;align-items:flex-start;gap:8px;line-height:1.5}
 .check li{padding:12px 12px;gap:10px;line-height:1.7}
 .check li{display:grid;grid-template-columns:24px 1fr;column-gap:10px;row-gap:2px}
 .check li .ok{grid-row:1 / span 2;margin-top:2px}
 .check li time{grid-column:2;grid-row:1;margin:0;font-size:.76rem;color:#9fb2d8}
 .check li > span:not(.ok){grid-column:2;grid-row:2}
 .banner .over{background:linear-gradient(0deg,rgba(1,18,60,.94) 0%,rgba(1,18,60,.78) 55%,rgba(1,18,60,.35) 100%);justify-content:flex-end}
 .banner img{height:clamp(420px,120vw,520px)}
 .sec-head h2{line-height:1.5}
}
/* motion layer */
.btn{transition:box-shadow .25s,background-color .25s,color .25s}
.btn-g:hover{transform:none;box-shadow:0 16px 34px rgba(2,142,64,.38)}
.am-w{display:inline-block;overflow:hidden;vertical-align:top;padding:.18em 0 .28em;margin:-.18em 0 -.28em}
.am-wi{display:inline-block;will-change:transform}
.am-progress{position:fixed;top:0;right:0;left:0;height:3px;background:linear-gradient(90deg,var(--green),var(--green2));transform:scaleX(0);transform-origin:right center;z-index:999;pointer-events:none}
.am-tilt{transform-style:preserve-3d;background-image:radial-gradient(circle at var(--mx,50%) var(--my,50%),rgba(2,142,64,.10),transparent 50%)}
.f-wa{display:inline-flex;align-items:center;gap:8px}
.f-wa .wa-ic{width:18px;height:18px;color:#3ee08a}
.hero-photo img{will-change:transform}
</style>
<?= $px ?>
</head>
<body>
<header>
 <div class="wrap hbar">
  <a class="brand" href="#top" aria-label="مركز أفنان الفائقة">
   <img src="/img/n1/logo.png" alt="شعار مركز أفنان الفائقة للخدمات الطبية">
   <span><b>أفنان الفائقة</b><small>للخدمات الطبية المنزلية</small></span>
  </a>
  <nav>
   <a href="#report">تقرير اليوم</a><a href="#services">الخدمات</a><a href="#programs">برامج الرعاية</a><a href="#areas">التغطية</a><a href="#faq">الأسئلة</a>
  </nav>
  <img class="vision-h" src="/img/n1/vision.png" alt="رؤية السعودية 2030">
  <a class="btn btn-g btn-sm" href="#book">اطلب الرعاية</a>
 </div>
</header>

<main id="top" class="wrap">
 <!-- HERO -->
 <div class="hero">
  <span class="file-tag"><i></i> ملف رعاية مفتوح · منشأة مرخّصة من وزارة الصحة</span>
  <div class="hero-card">
   <div class="stamp">رعاية<br>منزلية<br>24 / 7</div>
   <h1>رعاية طبية منزلية<br>بخطة مكتوبة، <span class="g">وتقرير يصلك كل يوم<svg viewBox="0 0 200 12" preserveAspectRatio="none"><path d="M2 9 Q 100 1 198 7" fill="none" stroke="#c69a4a" stroke-width="4" stroke-linecap="round"/></svg></span></h1>
   <p class="hero-sub">مركز أفنان الفائقة للخدمات الطبية يرسل أطباء وممرضين وممرضات مرخّصين إلى بيت أهلك في جميع مناطق المملكة — باشتراك شهري أو سنوي، وفريق ثابت يعرف الحالة بالاسم، وتقرير متابعة يطمّنك عليها وأنت في شغلك أو بعيد عنها.</p>
   <div class="hero-cta">
    <a class="btn btn-g" id="heroWa" target="_blank" rel="noopener"><svg class="wa-ic" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm0 18.2c-1.5 0-3-.4-4.3-1.2l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.2zm4.6-6.1c-.3-.1-1.5-.7-1.7-.8-.2-.1-.4-.1-.6.1l-.8 1c-.1.2-.3.2-.5.1a6.7 6.7 0 0 1-3.3-2.9c-.3-.4 0-.5.2-.7l.5-.6c.1-.2.1-.4 0-.5l-.8-1.9c-.2-.5-.4-.4-.6-.4h-.5c-.2 0-.5.1-.7.3-.9.9-1.1 2.2-.2 3.9a11.4 11.4 0 0 0 4.5 4c1.7.8 2 .9 2.7.7.4-.1 1.5-.6 1.7-1.2.2-.6.2-1.1.1-1.2 0-.1-.2-.2-.5-.3z"/></svg> احجز عبر واتساب</a>
    <a class="btn btn-o" href="#services">شوف الخدمات الـ17</a>
    <div class="hero-phone"><small>أو اتصل مباشرة بمندوبك</small><a class="num" href="<?= e($tel) ?>"><?= e($shown) ?></a></div>
   </div>
  </div>
  <figure class="hero-photo">
   <img src="/img/n1/hero.webp" alt="ممرضة أفنان بالسكراب الكحلي وشعار المركز مطرز على صدرها تقيس ضغط مسن سعودي في مجلس بيته وابنته بجواره">
   <figcaption><i></i> زيارة صباحية في بيت الحالة — قياس المؤشرات وتسجيلها في الملف</figcaption>
   <div class="ecg" aria-hidden="true"><svg viewBox="0 0 74 26"><polyline points="0,13 14,13 19,6 24,20 28,13 42,13 47,4 52,22 56,13 74,13"/></svg> الحالة مستقرة</div>
  </figure>
  <div class="stats">
   <div><b><span class="count" data-n="17">0</span></b><span>خدمة طبية منزلية</span></div>
   <div><b><span class="count" data-n="13">0</span></b><span>منطقة نغطّيها</span></div>
   <div><b><em>+</em><span class="count" data-n="250">0</span></b><span>كادر صحي مرخّص</span></div>
   <div><b>24<em>/</em>7</b><span>متابعة على مدار الساعة</span></div>
  </div>
 </div>

 <!-- DAY REPORT -->
 <section id="report">
  <div class="report reveal">
   <div class="sec-head" style="margin-bottom:24px">
    <span class="kicker">قلب الخدمة عندنا</span>
    <h2>تقرير اليوم: تعرف حالة أهلك<br>من غير ما تتصل وتسأل</h2>
    <p>كل زيارة تتسجل في ملف الحالة لحظة بلحظة — الأدوية، القياسات، الوجبات، وأي تغيّر يطرأ. جرّب بنفسك وشوف يوم رعاية كامل يمشي إزاي:</p>
   </div>
   <div class="tabs" id="tabs" role="tablist"></div>
   <div class="report-grid">
    <div class="r-card">
     <h3><span id="rTitle"></span><small id="rBy"></small></h3>
     <ul class="check" id="rCheck"></ul>
    </div>
    <div class="r-card">
     <h3>المؤشرات الحيوية <small>مسجّلة في الملف</small></h3>
     <div class="vitals" id="rVitals"></div>
     <p class="report-note">نموذج توضيحي لشكل التقرير اللي يوصل الأسرة — القيم الفعلية تُقاس وتُسجَّل لكل حالة على حدة، وأي قراءة خارج المعتاد تُبلَّغ للطبيب المتابع فورًا.</p>
    </div>
   </div>
  </div>
 </section>

 <!-- SERVICES -->
 <section id="services">
  <div class="sec-head reveal">
   <span class="kicker">فهرس الخدمات</span>
   <h2>17 خدمة تصل لين البيت، <span class="g">كلها ضمن خطة واحدة</span></h2>
   <p>ما في زيارات منفردة متقطعة — كل خدمة تدخل في اشتراكك بخطة رعاية مكتوبة وفريق ثابت. افتح أي خدمة واخترها، وهتلاقيها جاهزة في نموذج الحجز تحت.</p>
  </div>
  <div class="chips" id="chips"></div>
  <div class="index reveal" id="index"></div>
 </section>

 <!-- PHOTOS -->
 <section>
  <div class="split">
   <figure class="ph reveal">
    <img src="/img/n1/elder.webp" alt="ممرضة أفنان بأكمام بيضاء طويلة وشعار المركز مطرز على سكرابها تساند مسنة سعودية في مشيها الصباحي بحديقة بيتها">
    <div class="cap"><b>كبارنا في بيتهم، وبكرامتهم</b><p>مرافقة يومية ومساعدة في الحركة والأنشطة اليومية بهدوء كامل، من غير ما يحس المسن إنه عبء على أحد.</p></div>
   </figure>
   <figure class="ph reveal">
    <img src="/img/n1/mother.webp" alt="ممرضة أفنان تفحص مولودًا جديدًا بالسماعة وهو في حضن أمه السعودية في بيتهما">
    <div class="cap"><b>الأم والمولود في أسابيعهم الأولى</b><p>عناية متخصصة بالمولود ودعم للأم في الرضاعة والنوم والتعافي، في أريح مكان لها: بيتها.</p></div>
   </figure>
  </div>
 </section>

 <!-- PROGRAMS -->
 <section id="programs">
  <div class="sec-head reveal">
   <span class="kicker">برامج الرعاية</span>
   <h2>اشتراك يبدأ من شهر، <span class="g">ويمتد لسنة كاملة</span></h2>
   <p>اختر المدة المناسبة لحالة أهلك — السعر النهائي يتحدد بعد تقييم الحالة والخدمات المطلوبة، ومندوبك يأكّده لك قبل أي التزام.</p>
  </div>
  <div class="progs" id="progs"></div>
 </section>

 <div class="banner reveal">
  <img src="/img/n1/physio.webp" alt="أخصائي علاج طبيعي من أفنان بشعار المركز مطرز على سكرابه يدرّب مريضًا سعوديًا على المشي بين القضبان داخل بيته">
  <div class="over">
   <h2>خطوته الجاية تبدأ من ممر بيته</h2>
   <p>علاج طبيعي وتأهيل بعد العمليات والإصابات، بأجهزة وتمارين مصممة على قوة الحالة في كل يوم — وتقدّمها مسجّل في الملف خطوة بخطوة.</p>
   <a class="btn btn-g" href="#book">اطلب تقييم الحالة</a>
  </div>
 </div>

 <!-- AREAS -->
 <section id="areas">
  <div class="sec-head reveal">
   <span class="kicker">التغطية</span>
   <h2>نوصل أهلك <span class="g">وين ما كانوا في المملكة</span></h2>
   <p>13 منطقة نرسل لها كوادرنا الصحية. اختر منطقة الحالة وهتتعبّى في نموذج الحجز تلقائيًا:</p>
  </div>
  <div class="areas reveal" id="areasList"></div>
 </section>

 <!-- STEPS -->
 <section>
  <div class="sec-head reveal">
   <span class="kicker">كيف تبدأ؟</span>
   <h2>أربع خطوات، <span class="g">والملف يُفتح</span></h2>
  </div>
  <div class="steps">
   <div class="step reveal"><div class="n">1</div><div><h3>كلّم مندوبك</h3><p>اتصال أو واتساب على <span class="num"><?= e($shown) ?></span>، وقول لنا عن الحالة والمنطقة واللي تحتاجه بالضبط.</p></div></div>
   <div class="step reveal"><div class="n">2</div><div><h3>تقييم وخطة مكتوبة</h3><p>نقيّم الحالة ونكتب خطة رعاية واضحة: الخدمات، المواعيد، والفريق الثابت المسؤول عنها.</p></div></div>
   <div class="step reveal"><div class="n">3</div><div><h3>الفريق يوصل البيت</h3><p>ممرض أو ممرضة حسب تفضيلكم، بزيارات مجدولة أو رعاية مقيمة طوال اليوم حسب الحالة.</p></div></div>
   <div class="step reveal"><div class="n">4</div><div><h3>تقرير يطمّنك كل يوم</h3><p>القياسات والأدوية والملاحظات تصلك بانتظام، وأي تغيّر في الحالة نبلّغك به قبل ما تسأل.</p></div></div>
  </div>
 </section>

 <!-- FAQ -->
 <section id="faq">
  <div class="sec-head reveal">
   <span class="kicker">الأسئلة الشائعة</span>
   <h2>اللي تسأل عنه الأسر <span class="g">قبل ما تبدأ</span></h2>
  </div>
  <div class="faq reveal" id="faqList"></div>
 </section>

 <!-- BOOKING -->
 <section id="book">
  <div class="book reveal">
   <div class="book-side">
    <span class="kicker" style="background:rgba(62,224,138,.16);color:#3ee08a">افتح ملف الرعاية</span>
    <h2>قول لنا عن الحالة، واحنا نرتّب الباقي</h2>
    <p>عبّي النموذج وبيوصل مندوبك على واتساب جاهز بكل التفاصيل، أو كلّمه مباشرة في أي وقت.</p>
    <div class="big-phone"><small>مندوبك المباشر — اتصال وواتساب</small><a class="num" href="<?= e($tel) ?>"><?= e($shown) ?></a></div>
    <ul>
     <li>كوادر مرخّصة وفريق ثابت للحالة</li>
     <li>خطة رعاية مكتوبة قبل ما تبدأ الخدمة</li>
     <li>تقرير متابعة دوري يوصل الأسرة</li>
     <li>السداد خلال 24 ساعة من تقديم الخدمة</li>
    </ul>
   </div>
   <form id="form">
    <div class="f2">
     <div><label for="fName">اسمك</label><input id="fName" type="text" placeholder="مثال: أبو فهد" autocomplete="name"></div>
     <div><label for="fFor">الرعاية لمين؟</label>
      <select id="fFor"><option>والدي</option><option>والدتي</option><option>زوجي / زوجتي</option><option>أنا شخصيًا</option><option>قريب آخر</option><option>الأم والمولود</option></select></div>
    </div>
    <div class="f2">
     <div><label for="fService">الخدمة الأساسية</label><select id="fService"></select></div>
     <div><label for="fArea">المنطقة</label><select id="fArea"></select></div>
    </div>
    <div class="f2">
     <div><label for="fProg">مدة الاشتراك</label><select id="fProg"><option>شهر واحد</option><option selected>ثلاثة أشهر</option><option>ستة أشهر</option><option>سنة كاملة</option><option>لسه ما قررت — أحتاج استشارة</option></select></div>
     <div><label for="fPref">تفضيل مقدّم الرعاية</label><select id="fPref"><option>لا يوجد تفضيل</option><option>ممرضة</option><option>ممرض</option><option>رعاية مقيمة طوال اليوم</option></select></div>
    </div>
    <div><label for="fNotes">شيء نعرفه عن الحالة؟ <span style="color:var(--mut);font-weight:500">(اختياري)</span></label>
    <textarea id="fNotes" placeholder="مثال: سكري وضغط، يحتاج متابعة أدوية وقياسات يومية ومرافقة في المشي…"></textarea></div>
    <div class="summary" id="summary"></div>
    <button class="btn btn-g" type="submit" style="width:100%"><svg class="wa-ic" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm0 18.2c-1.5 0-3-.4-4.3-1.2l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.2zm4.6-6.1c-.3-.1-1.5-.7-1.7-.8-.2-.1-.4-.1-.6.1l-.8 1c-.1.2-.3.2-.5.1a6.7 6.7 0 0 1-3.3-2.9c-.3-.4 0-.5.2-.7l.5-.6c.1-.2.1-.4 0-.5l-.8-1.9c-.2-.5-.4-.4-.6-.4h-.5c-.2 0-.5.1-.7.3-.9.9-1.1 2.2-.2 3.9a11.4 11.4 0 0 0 4.5 4c1.7.8 2 .9 2.7.7.4-.1 1.5-.6 1.7-1.2.2-.6.2-1.1.1-1.2 0-.1-.2-.2-.5-.3z"/></svg> أرسل الطلب واتساب إلى مندوبك</button>
    <p style="color:var(--mut);font-size:.85rem;text-align:center">الزر يفتح واتساب برسالة جاهزة — ما يُرسل شيء إلا لما تضغط إرسال بنفسك.</p>
   </form>
  </div>
 </section>
</main>

<footer>
 <div class="wrap">
  <div class="f-grid">
   <div>
    <img class="flogo" src="/img/n1/logo-white.png" alt="شعار مركز أفنان الفائقة للخدمات الطبية">
    <p style="margin-top:16px;max-width:22rem">مركز أفنان الفائقة للخدمات الطبية — رعاية طبية وتمريضية منزلية مرخّصة، بخطة مكتوبة وتقرير يومي، في جميع مناطق المملكة العربية السعودية.</p>
    <img class="fvision" src="/img/n1/vision-white.png" alt="رؤية السعودية 2030">
   </div>
   <div>
    <h4>تصفّح الموقع</h4>
    <div class="f-links">
     <a href="#report">تقرير اليوم</a><a href="#services">الخدمات الـ17</a><a href="#programs">برامج الرعاية</a><a href="#areas">مناطق التغطية</a><a href="#book">اطلب الرعاية</a>
    </div>
   </div>
   <div>
    <h4>تواصل مع مندوبك</h4>
    <a class="f-phone num" href="<?= e($tel) ?>"><?= e($shown) ?></a>
    <div class="f-links">
     <a id="footWa" class="f-wa" target="_blank" rel="noopener"><svg class="wa-ic" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm0 18.2c-1.5 0-3-.4-4.3-1.2l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.2zm4.6-6.1c-.3-.1-1.5-.7-1.7-.8-.2-.1-.4-.1-.6.1l-.8 1c-.1.2-.3.2-.5.1a6.7 6.7 0 0 1-3.3-2.9c-.3-.4 0-.5.2-.7l.5-.6c.1-.2.1-.4 0-.5l-.8-1.9c-.2-.5-.4-.4-.6-.4h-.5c-.2 0-.5.1-.7.3-.9.9-1.1 2.2-.2 3.9a11.4 11.4 0 0 0 4.5 4c1.7.8 2 .9 2.7.7.4-.1 1.5-.6 1.7-1.2.2-.6.2-1.1.1-1.2 0-.1-.2-.2-.5-.3z"/></svg> واتساب — رد على مدار الساعة</a>
    </div>
   </div>
  </div>
  <div class="f-bottom">
   <span>© مركز أفنان الفائقة للخدمات الطبية — منشأة مرخّصة من وزارة الصحة</span>
   <span>رعايتهم في راحة بيتهم، وتقريرهم عندك كل يوم</span>
  </div>
 </div>
</footer>

<div class="sticky">
 <a class="btn btn-o" href="<?= e($tel) ?>">اتصال</a>
 <a class="btn btn-g" id="stickyWa" target="_blank" rel="noopener"><svg class="wa-ic" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm0 18.2c-1.5 0-3-.4-4.3-1.2l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.2zm4.6-6.1c-.3-.1-1.5-.7-1.7-.8-.2-.1-.4-.1-.6.1l-.8 1c-.1.2-.3.2-.5.1a6.7 6.7 0 0 1-3.3-2.9c-.3-.4 0-.5.2-.7l.5-.6c.1-.2.1-.4 0-.5l-.8-1.9c-.2-.5-.4-.4-.6-.4h-.5c-.2 0-.5.1-.7.3-.9.9-1.1 2.2-.2 3.9a11.4 11.4 0 0 0 4.5 4c1.7.8 2 .9 2.7.7.4-.1 1.5-.6 1.7-1.2.2-.6.2-1.1.1-1.2 0-.1-.2-.2-.5-.3z"/></svg> احجز واتساب</a>
</div>
<div class="toast" id="toast"></div>

<script>
var WA="<?= e($rep['phone']) ?>";
function waLink(msg){return "https://wa.me/"+WA+"?text="+encodeURIComponent(msg+"\n(<?= e($rep['code']) ?>)")}
var GREET="السلام عليكم، أرغب في الاستفسار عن خدمات الرعاية الطبية المنزلية من مركز أفنان الفائقة.";
["heroWa","footWa","stickyWa"].forEach(function(id){document.getElementById(id).href=waLink(GREET)});

var SERVICES=[
["الخدمات الطبية","الطبيب المنزلي","زيارات طبية مجدولة في البيت للكشف والتشخيص وتعديل الأدوية، من غير ما يتحرك المريض لأي عيادة أو ينتظر في زحمة."],
["الخدمات الطبية","الاستشارات والمتابعة الطبية","مراجعة دورية للحالة ونتائج التحاليل مع الطبيب المتابع، وتوصيات مكتوبة واضحة للعائلة بعد كل متابعة."],
["التمريض المنزلي","التمريض المنزلي","حقن ومحاليل وغيارات وقياس مؤشرات حيوية بأيدي ممرضين مرخّصين، في مواعيد ثابتة تعرفونها مسبقًا."],
["التمريض المنزلي","الرعاية التمريضية المستمرة","للحالات اللي تحتاج عينًا طبية عليها طول اليوم، مع تسجيل مستمر للمؤشرات والأدوية وأي تغيّر يطرأ."],
["التمريض المنزلي","الرعاية المنزلية المقيمة","ممرض أو ممرضة يقيمون داخل البيت بعقد شهري أو سنوي، فيصيرون جزءًا من روتين الحالة اليومي وليلها."],
["كبار السن","رعاية كبار السن","عناية شاملة تراعي كرامة المسن واستقلاليته، من الأدوية والوجبات إلى النوم والحركة والمزاج."],
["كبار السن","المساعدة في الأنشطة اليومية","دعم عملي في الاستحمام والملبس والتنقل داخل البيت، بهدوء كامل ومن غير أي إحراج."],
["كبار السن","المتابعة والرعاية المنزلية","زيارات دورية لقياس الضغط والسكر ومراجعة الأدوية، عشان نكتشف أي تغيّر في الحالة بدري."],
["كبار السن","المرافقة والرعاية اليومية","مرافق صحي يقضي اليوم مع المسن، يرافقه في مشاويره وينتبه له في البيت وبين أهله."],
["الأم والمولود","رعاية الأم والمولود","عناية متخصصة بالمولود في أسابيعه الأولى، ودعم للأم في الرضاعة والنوم والتعافي بعد الولادة."],
["العلاج الطبيعي والتأهيل","العلاج الطبيعي المنزلي","جلسات بأجهزة وتمارين مصممة على حالة المريض وقوته في كل يوم، داخل بيته وبين أهله."],
["العلاج الطبيعي والتأهيل","التأهيل بعد العمليات","برنامج حركي آمن ومتدرج بعد التدخلات الجراحية، مع متابعة لالتئام الجرح واستعادة القوة خطوة خطوة."],
["العلاج الطبيعي والتأهيل","التأهيل بعد الإصابات","عودة محسوبة للحركة بعد الإصابات الرياضية أو الحوادث، بلا استعجال وبلا جلسات أقسى مما يحتمله الجسم."],
["العلاج الطبيعي والتأهيل","برامج تحسين الحركة","تمارين توازن ومشي وتقوية لكبار السن، تقلل خطر السقوط وتزيد اعتمادهم على أنفسهم."],
["التحاليل والأشعة","التحاليل والفحوصات المنزلية","إجراء التحاليل المخبرية في البيت، وتوصيل النتائج للعائلة وللطبيب المتابع للحالة."],
["التحاليل والأشعة","سحب العينات","سحب عينات الدم والعينات المخبرية في المجلس أو غرفة المريض، بتعقيم كامل ويد خفيفة."],
["التحاليل والأشعة","الأشعة المنزلية","تصوير أشعة بأجهزة متنقلة داخل البيت، خصوصًا للحالات اللي يصعب أو يخطر نقلها للمستشفى."]];
var CATS=["الكل","الخدمات الطبية","التمريض المنزلي","كبار السن","الأم والمولود","العلاج الطبيعي والتأهيل","التحاليل والأشعة"];
var AREAS=["الرياض","مكة المكرمة","المدينة المنورة","المنطقة الشرقية","القصيم","حائل","تبوك","الحدود الشمالية","جازان","نجران","الباحة","الجوف","عسير"];
var DAY=[
{tab:"الصباح",title:"زيارة الصباح — بداية اليوم على قياس",by:"الممرضة المسؤولة عن الحالة",
 items:[["قياس الضغط والسكر قبل الفطور وتسجيلهما","7:30 ص"],["أدوية الصباح في موعدها، بالجرعة المكتوبة في الخطة","8:00 ص"],["مساعدة في الاستحمام والملبس بهدوء وخصوصية","8:40 ص"],["فطور مناسب للحالة ومتابعة السوائل","9:15 ص"]],
 vitals:[["ضغط الدم","128/82","ضمن المعتاد للحالة"],["سكر صائم","118","مستقر من أسبوع"],["النبض","74","منتظم"],["الأكسجين","98%","طبيعي"]]},
{tab:"منتصف اليوم",title:"منتصف اليوم — حركة ومتابعة",by:"أخصائي العلاج الطبيعي + الممرضة",
 items:[["جلسة علاج طبيعي: مشي وتوازن حسب قوة اليوم","11:00 ص"],["غيار على الجرح بأدوات معقّمة وتصوير التقدم للملف","12:15 م"],["وجبة الغداء وأدوية منتصف اليوم","1:30 م"],["قيلولة آمنة مع ضبط وضعية النوم","2:30 م"]],
 vitals:[["خطوات اليوم","1,240","أكثر من أمس بـ180"],["الجرح","يتحسّن","التئام واضح في الصور"],["الحرارة","36.7","طبيعية"],["الشهية","جيدة","أنهى وجبته كاملة"]]},
{tab:"المساء",title:"المساء — ونس العائلة وقياس أخير",by:"الممرضة المسؤولة عن الحالة",
 items:[["مشي خفيف في حديقة البيت مع مرافقة","5:00 م"],["قياس مسائي للضغط والسكر بعد العشاء","7:45 م"],["أدوية المساء ومراجعة جدول بكرة","8:30 م"],["تقرير اليوم يُرسل للأسرة على واتساب","9:00 م"]],
 vitals:[["ضغط الدم","126/80","مستقر طول اليوم"],["سكر بعد الأكل","152","ضمن الهدف"],["النبض","72","منتظم"],["المزاج","هادئ","جلس مع العائلة ساعة"]]},
{tab:"الليل",title:"الليل — عين صاحية والبيت نايم",by:"الرعاية المقيمة",
 items:[["تجهيز السرير وضبط الإضاءة الليلية الآمنة","10:00 م"],["جولة اطمئنان دون إيقاظ الحالة","1:00 ص"],["مساعدة فورية عند أي استيقاظ أو احتياج","طوال الليل"],["تسليم الملف لفريق الصباح بملاحظات الليل","6:30 ص"]],
 vitals:[["النوم","متواصل","استيقاظ واحد قصير"],["الأكسجين","97%","طبيعي"],["الوضعية","تُقلَّب بانتظام","حماية من قرح الفراش"],["الليل كامل","بلا طارئ","والحمد لله"]]}];
var PROGS=[
{name:"البداية الآمنة",per:"شهر واحد",badge:"",items:["تقييم كامل للحالة وخطة رعاية مكتوبة","زيارات مجدولة أو رعاية مقيمة حسب الحالة","تقرير متابعة دوري للأسرة","مثالي بعد عملية أو خروج من المستشفى"]},
{name:"الاستقرار",per:"ثلاثة أشهر",badge:"اختيار أغلب الأسر",items:["كل ما في الشهر الأول، بفريق ثابت يعرف الحالة","مراجعة شهرية للخطة مع الطبيب المتابع","تحاليل وفحوصات منزلية ضمن الجدول","أولوية في المواعيد والطوارئ"]},
{name:"رعاية العمر",per:"سنة كاملة",badge:"",items:["رعاية مستمرة أو مقيمة طوال العام","ملف صحي متكامل يتابع الحالة موسمًا بموسم","برامج حركة وتأهيل متدرجة لكبار السن","مندوب واحد يعرف أهلك بالاسم طول السنة"]}];
var FAQ=<?= json_encode(array_map(fn($f) => [$f['q'], $f['a']], array_slice($data['faq'], 0, 6)), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
function esc(t){return String(t).replace(/[&<>"']/g,function(c){return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]})}

function $(id){return document.getElementById(id)}
var toastT;
function toast(m){var t=$("toast");t.textContent=m;t.classList.add("show");clearTimeout(toastT);toastT=setTimeout(function(){t.classList.remove("show")},2800)}
var CHECK='<span class="ok"><svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="3.5" stroke-linecap="round"><path d="M4 12.5l5 5L20 6.5"/></svg></span>';

/* day report */
function renderDay(i){
 document.querySelectorAll(".tab").forEach(function(b,j){b.classList.toggle("on",i===j)});
 var d=DAY[i];$("rTitle").textContent=d.title;$("rBy").textContent=d.by;
 $("rCheck").innerHTML=d.items.map(function(it){return "<li>"+CHECK+"<span>"+it[0]+"</span><time>"+it[1]+"</time></li>"}).join("");
 $("rVitals").innerHTML=d.vitals.map(function(v){return '<div class="vital"><span>'+v[0]+'</span><b class="num">'+v[1]+'</b><br><small>'+v[2]+"</small></div>"}).join("");
}
$("tabs").innerHTML=DAY.map(function(d,i){return '<button class="tab" role="tab" data-i="'+i+'">'+d.tab+"</button>"}).join("");
$("tabs").addEventListener("click",function(e){var b=e.target.closest(".tab");if(b)renderDay(+b.dataset.i)});
renderDay(0);

/* services */
var curCat="الكل";
function renderServices(){
 $("chips").innerHTML=CATS.map(function(c){return '<button class="chip'+(c===curCat?" on":"")+'" data-c="'+c+'">'+c+"</button>"}).join("");
 $("index").innerHTML=SERVICES.map(function(s,i){
  if(curCat!=="الكل"&&s[0]!==curCat)return "";
  return '<div class="row"><button class="row-btn" aria-expanded="false"><span class="no num">'+String(i+1).padStart(2,"0")+'</span><span class="t">'+s[1]+'</span><span class="c">'+s[0]+'</span><span class="plus">+</span></button>'+
  '<div class="row-body"><div><div class="row-inner"><p>'+s[2]+'</p><button class="pick" data-s="'+s[1]+'">اختر هذه الخدمة للحجز</button></div></div></div></div>';
 }).join("");
}
$("chips").addEventListener("click",function(e){var b=e.target.closest(".chip");if(b){curCat=b.dataset.c;renderServices()}});
$("index").addEventListener("click",function(e){
 var p=e.target.closest(".pick");
 if(p){$("fService").value=p.dataset.s;updateSummary();toast("تم اختيار: "+p.dataset.s);document.getElementById("book").scrollIntoView({behavior:"smooth"});return}
 var b=e.target.closest(".row-btn");if(!b)return;
 var row=b.parentElement,was=row.classList.contains("open");
 document.querySelectorAll(".row.open").forEach(function(r){r.classList.remove("open");r.querySelector(".row-btn").setAttribute("aria-expanded","false")});
 if(!was){row.classList.add("open");b.setAttribute("aria-expanded","true")}
});
renderServices();

/* programs */
function renderProgs(sel){
 $("progs").innerHTML=PROGS.map(function(p,i){
  return '<button type="button" class="prog'+(p.per===sel?" on":"")+'" data-p="'+p.per+'">'+(p.badge?'<span class="badge">'+p.badge+"</span>":"")+
  "<h3>"+p.name+'</h3><div class="per">'+p.per+" <small>اشتراك</small></div><ul>"+
  p.items.map(function(x){return "<li>"+x+"</li>"}).join("")+'</ul><span class="sel">'+(p.per===sel?"✓ مختار في نموذج الحجز":"اختر هذه المدة")+"</span></button>";
 }).join("");
}
$("progs").addEventListener("click",function(e){var b=e.target.closest(".prog");if(!b)return;$("fProg").value=b.dataset.p;renderProgs(b.dataset.p);updateSummary();toast("مدة الاشتراك: "+b.dataset.p)});

/* areas */
var PIN='<svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a7 7 0 0 0-7 7c0 5.2 7 13 7 13s7-7.8 7-13a7 7 0 0 0-7-7zm0 9.5A2.5 2.5 0 1 1 12 6.5a2.5 2.5 0 0 1 0 5z"/></svg>';
function renderAreas(sel){
 $("areasList").innerHTML=AREAS.map(function(a){return '<button type="button" class="area'+(a===sel?" on":"")+'" data-a="'+a+'">'+PIN+a+"</button>"}).join("");
}
$("areasList").addEventListener("click",function(e){var b=e.target.closest(".area");if(!b)return;$("fArea").value=b.dataset.a;renderAreas(b.dataset.a);updateSummary();toast("المنطقة: "+b.dataset.a+" — نغطّيها")});

/* faq */
$("faqList").innerHTML=FAQ.map(function(f,i){return "<details"+(i===0?" open":"")+'><summary>'+esc(f[0])+"</summary><p>"+esc(f[1])+"</p></details>"}).join("");

/* form */
$("fService").innerHTML=SERVICES.map(function(s){return "<option>"+s[1]+"</option>"}).join("");
$("fArea").innerHTML=AREAS.map(function(a){return "<option>"+a+"</option>"}).join("");
$("fService").value="رعاية كبار السن";
renderProgs($("fProg").value);renderAreas($("fArea").value);
function updateSummary(){
 var s=$("summary");
 s.textContent="طلبك حتى الآن: "+$("fService").value+" · "+$("fArea").value+" · اشتراك "+$("fProg").value+" · الرعاية لـ"+$("fFor").value.replace(/^أنا شخصيًا$/,"نفسي");
 s.classList.add("show");
}
["fService","fArea","fProg","fFor"].forEach(function(id){$(id).addEventListener("change",function(){renderProgs($("fProg").value);renderAreas($("fArea").value);updateSummary()})});
updateSummary();
$("form").addEventListener("submit",function(e){
 e.preventDefault();
 var lines=["السلام عليكم، أرغب في فتح ملف رعاية منزلية مع مركز أفنان الفائقة."];
 if($("fName").value.trim())lines.push("الاسم: "+$("fName").value.trim());
 lines.push("الرعاية لـ: "+$("fFor").value);
 lines.push("الخدمة الأساسية: "+$("fService").value);
 lines.push("المنطقة: "+$("fArea").value);
 lines.push("مدة الاشتراك: "+$("fProg").value);
 lines.push("تفضيل مقدّم الرعاية: "+$("fPref").value);
 if($("fNotes").value.trim())lines.push("عن الحالة: "+$("fNotes").value.trim());
 lines.push("بانتظار تواصلكم لتقييم الحالة وتأكيد التفاصيل، شكرًا لكم.");
 window.open(waLink(lines.join("\n")),"_blank");
});

/* motion */
var reduced=window.matchMedia("(prefers-reduced-motion: reduce)").matches;
window.__fallbackMotion=function(){
var io=new IntersectionObserver(function(es){es.forEach(function(en){if(en.isIntersecting){en.target.classList.add("in");io.unobserve(en.target)}})},{threshold:.12});
document.querySelectorAll(".reveal").forEach(function(el){io.observe(el)});
document.querySelectorAll(".count").forEach(function(el){
 var n=+el.dataset.n;if(reduced){el.textContent=n;return}
 var t0=null;
 function step(t){if(!t0)t0=t;var p=Math.min((t-t0)/1300,1);el.textContent=Math.round(n*(1-Math.pow(1-p,3)));if(p<1)requestAnimationFrame(step)}
 requestAnimationFrame(step);
});
};
document.addEventListener("DOMContentLoaded",function(){if(!(window.AfnanMotion&&AfnanMotion.ok))__fallbackMotion()});
</script>
<script src="/js/gsap.min.js" defer></script>
<script src="/js/ScrollTrigger.min.js" defer></script>
<script src="/js/afnan-motion.js?v=<?= @filemtime(__DIR__ . '/../js/afnan-motion.js') ?>" defer></script>
<script src="/js/m-c1v2.js?v=<?= @filemtime(__DIR__ . '/../js/m-c1v2.js') ?>" defer></script>
<?= $track ?>
</body>
</html>
