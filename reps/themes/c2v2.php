<?php
/*
 * Theme «c2v2» (care2) — Mahmoud's new one-page design (afnan_care2_website.zip, 19 Dec 2026), replacing the earlier care2 theme.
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
<meta name="description" content="مركز أفنان الفائقة للخدمات الطبية المنزلية — تمريض منزلي مرخّص يصل إليكم في أي وقت، في مناطق المملكة الثلاث عشرة.">
<link rel="icon" href="data:,">
<title><?= e(BRAND) ?> | رعاية طبية منزلية في جميع مناطق المملكة</title>
<style>
@font-face{font-family:Thmanyah;src:url(/fonts/thmanyah/thmanyah-sans-Regular.woff2) format("woff2");font-weight:400;font-display:swap}
@font-face{font-family:Thmanyah;src:url(/fonts/thmanyah/thmanyah-sans-Medium.woff2) format("woff2");font-weight:500;font-display:swap}
@font-face{font-family:Thmanyah;src:url(/fonts/thmanyah/thmanyah-sans-Bold.woff2) format("woff2");font-weight:700;font-display:swap}
@font-face{font-family:Thmanyah;src:url(/fonts/thmanyah/thmanyah-sans-Black.woff2) format("woff2");font-weight:900;font-display:swap}
:root{--navy:#01246F;--deep:#011A55;--green:#028E40;--mint:#E7F4EC;--sky:#EDF1FA;--ink:#0C1830;--mut:#5A6B8C;--line:#D9E1F0;--gold:#C99A3C}
*{box-sizing:border-box;margin:0;padding:0}
html{scroll-behavior:smooth}
body{font-family:Thmanyah,system-ui,sans-serif;color:var(--ink);background:#fff;line-height:1.75;overflow-x:hidden}
img{max-width:100%;display:block}
button{font-family:inherit;cursor:pointer;min-height:40px}
a{color:inherit;text-decoration:none}
.wrap{max-width:1180px;margin:0 auto;padding:0 20px}
.num{font-variant-numeric:tabular-nums;letter-spacing:.02em}
/* header */
header{position:sticky;top:0;z-index:50;background:rgba(1,26,85,.96);backdrop-filter:blur(10px);color:#fff}
.hbar{display:flex;align-items:center;gap:16px;padding:10px 0}
.hbar .logo{height:52px;width:auto}
.hbar .brand{line-height:1.3}
.hbar .brand b{font-weight:900;font-size:17px;display:block}
.hbar .brand span{font-size:11.5px;color:#AEC2E8}
.hbar nav{display:flex;gap:22px;margin-inline-start:auto;font-weight:500;font-size:15px}
.hbar nav a{padding:8px 2px;color:#DCE6FA}
.hbar nav a:hover{color:#fff}
.hbar .vision{height:40px;width:auto;opacity:.95}
.hcall{direction:ltr;background:var(--green);color:#fff;font-weight:700;border-radius:999px;padding:9px 20px;font-size:15px;white-space:nowrap}
/* hero */
.hero{background:radial-gradient(900px 500px at 85% -10%,#0B3D99 0%,transparent 60%),linear-gradient(160deg,var(--deep),var(--navy) 65%,#013078);color:#fff;position:relative;overflow:hidden}
.hero .pattern{position:absolute;inset:0;opacity:.07;background-image:repeating-linear-gradient(45deg,#fff 0 1px,transparent 1px 26px),repeating-linear-gradient(-45deg,#fff 0 1px,transparent 1px 26px)}
.hero-grid{position:relative;display:grid;grid-template-columns:1.05fr .95fr;gap:44px;align-items:center;padding:56px 0 64px}
.pill{display:inline-flex;align-items:center;gap:8px;border:1px solid rgba(255,255,255,.35);border-radius:999px;padding:5px 16px;font-size:13.5px;font-weight:500;color:#DCE6FA}
.pill i{width:8px;height:8px;border-radius:50%;background:#2ECC71;box-shadow:0 0 0 4px rgba(46,204,113,.25);animation:pulse 2s infinite}
@keyframes pulse{50%{box-shadow:0 0 0 7px rgba(46,204,113,.08)}}
h1{font-size:clamp(34px,5.2vw,58px);font-weight:900;line-height:1.35;margin:20px 0 14px}
h1 .g{color:#3ED97E}
.hero p.lead{font-size:18px;color:#C7D5F2;max-width:32em}
.cta-row{display:flex;gap:12px;flex-wrap:wrap;margin-top:28px}
.btn{display:inline-flex;align-items:center;gap:10px;border-radius:14px;padding:14px 26px;font-weight:700;font-size:16.5px;border:0;transition:transform .2s}
.btn:active{transform:scale(.97)}
.btn-wa{background:var(--green);color:#fff;box-shadow:0 12px 28px rgba(2,142,64,.4)}
.btn-ghost{background:rgba(255,255,255,.08);color:#fff;border:1.5px solid rgba(255,255,255,.4)}
.btn svg{width:21px;height:21px;flex:none}
.hero-photo{position:relative}
.hero-photo img{border-radius:28px 28px 28px 120px;aspect-ratio:4/4.4;object-fit:cover;object-position:62% 30%;box-shadow:0 30px 70px rgba(0,0,0,.45)}
.hero-photo::after{content:"";position:absolute;inset:-14px -14px auto auto;width:120px;height:120px;border-top:2px solid var(--gold);border-inline-end:2px solid var(--gold);border-radius:0 32px 0 0;opacity:.8}
.chip{position:absolute;background:#fff;color:var(--ink);border-radius:16px;padding:10px 16px;box-shadow:0 16px 40px rgba(1,26,85,.3);display:flex;gap:10px;align-items:center;font-size:13.5px;font-weight:700;line-height:1.4}
.chip small{display:block;font-weight:500;color:var(--mut);font-size:11.5px}
.chip .dot{width:36px;height:36px;border-radius:12px;background:var(--mint);display:grid;place-items:center;color:var(--green);flex:none}
.chip.c1{bottom:26px;inset-inline-start:-18px}
.chip.c2{top:22px;inset-inline-end:-10px}
.stats{position:relative;border-top:1px solid rgba(255,255,255,.16);display:grid;grid-template-columns:repeat(4,1fr)}
.stats div{padding:20px 10px;text-align:center;border-inline-start:1px solid rgba(255,255,255,.16)}
.stats div:first-child{border-inline-start:0}
.stats b{font-size:30px;font-weight:900;display:block;line-height:1.2}
.stats b em{font-style:normal;color:#3ED97E}
.stats span{font-size:13px;color:#AEC2E8}
/* route */
.route{position:relative;padding:20px 0 10px}
.route::before{content:"";position:absolute;top:0;bottom:0;inset-inline-start:calc(50% - 560px + 13px);width:2px;background:repeating-linear-gradient(var(--line) 0 8px,transparent 8px 16px)}
@media(max-width:1180px){.route::before{inset-inline-start:33px}}
.station{position:relative;padding:64px 0 8px;padding-inline-start:64px}
.station .node{position:absolute;inset-inline-start:0;top:66px;width:28px;height:28px;border-radius:50%;background:#fff;border:3px solid var(--green);display:grid;place-items:center;z-index:2}
.station .node::after{content:"";width:10px;height:10px;border-radius:50%;background:var(--green)}
.kick{color:var(--green);font-weight:900;font-size:14px}
h2{font-size:clamp(26px,3.6vw,40px);font-weight:900;line-height:1.4;color:var(--deep);margin:6px 0 10px}
.sub{color:var(--mut);max-width:44em;font-size:16.5px}
/* services */
.cats{display:flex;gap:8px;flex-wrap:wrap;margin:26px 0 18px}
.cats button{border:1.5px solid var(--line);background:#fff;border-radius:999px;padding:8px 18px;font-weight:700;font-size:14.5px;color:var(--mut)}
.cats button.on{background:var(--navy);border-color:var(--navy);color:#fff}
.svc-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:14px}
.svc{border:1.5px solid var(--line);border-radius:20px;padding:20px;background:#fff;text-align:start;display:flex;flex-direction:column;gap:6px;transition:border-color .2s,box-shadow .2s}
.svc:hover{border-color:var(--green);box-shadow:0 14px 34px rgba(1,36,111,.09)}
.svc .top{display:flex;justify-content:space-between;align-items:center}
.svc .no{font-weight:900;color:var(--sky);font-size:26px;color:#C9D6F0;line-height:1}
.svc .tag{font-size:11.5px;font-weight:700;color:var(--green);background:var(--mint);border-radius:999px;padding:3px 12px}
.svc h3{font-size:18px;font-weight:900;color:var(--deep)}
.svc p{font-size:14.5px;color:var(--mut);line-height:1.8;flex:1}
.svc .pick{font-weight:700;color:var(--green);font-size:14.5px}
/* story */
.story{display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-top:28px}
.story figure{position:relative;border-radius:24px;overflow:hidden}
.story img{width:100%;height:100%;object-fit:cover;aspect-ratio:4/3.1}
.story figcaption{position:absolute;inset-inline:0;bottom:0;padding:44px 20px 16px;color:#fff;font-weight:700;background:linear-gradient(transparent,rgba(1,20,64,.88));font-size:16px}
.story figcaption small{display:block;font-weight:500;color:#B9CBEE;font-size:13px}
.story .tall{grid-row:span 2}
.story .tall img{aspect-ratio:auto;height:100%}
/* steps */
.steps{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-top:28px}
.step{background:var(--sky);border-radius:20px;padding:22px 20px}
.step b.n{display:grid;place-items:center;width:42px;height:42px;border-radius:14px;background:var(--navy);color:#fff;font-size:19px;font-weight:900;margin-bottom:12px}
.step h3{font-size:17px;font-weight:900;color:var(--deep)}
.step p{font-size:14.5px;color:var(--mut)}
/* areas */
.areas{display:flex;flex-wrap:wrap;gap:10px;margin-top:26px}
.areas button{border:1.5px solid var(--line);background:#fff;border-radius:14px;padding:10px 20px;font-weight:700;font-size:15.5px;color:var(--deep)}
.areas button.on{background:var(--green);border-color:var(--green);color:#fff}
/* booking */
.book{background:linear-gradient(150deg,var(--deep),var(--navy));border-radius:32px;color:#fff;padding:38px;margin-top:28px;position:relative;overflow:hidden}
.book h3{font-size:24px;font-weight:900;margin-bottom:4px}
.book .hint{color:#AEC2E8;font-size:14.5px;margin-bottom:24px}
.fgrid{display:grid;grid-template-columns:1fr 1fr;gap:14px}
.fgrid label{font-size:13.5px;font-weight:700;color:#C7D5F2;display:block}
.fgrid select,.fgrid input{width:100%;margin-top:6px;border:1.5px solid rgba(255,255,255,.25);background:rgba(255,255,255,.08);color:#fff;border-radius:14px;padding:13px 16px;font-family:inherit;font-size:15.5px;min-height:50px}
.fgrid select option{color:var(--ink)}
.fgrid input::placeholder{color:#8FA5CE}
.seg{display:flex;gap:8px;flex-wrap:wrap;margin-top:6px}
.seg button{border:1.5px solid rgba(255,255,255,.3);background:transparent;color:#DCE6FA;border-radius:999px;padding:8px 18px;font-weight:700;font-size:14.5px}
.seg button.on{background:#fff;color:var(--navy);border-color:#fff}
.preview{margin-top:20px;background:rgba(255,255,255,.07);border:1px dashed rgba(255,255,255,.3);border-radius:16px;padding:16px 18px;font-size:14.5px;color:#DCE6FA;white-space:pre-line}
.book .btn-wa{margin-top:20px;width:100%;justify-content:center;font-size:18px;padding:16px}
/* faq */
.faq{margin-top:24px;border-top:1.5px solid var(--line)}
.faq details{border-bottom:1.5px solid var(--line)}
.faq summary{cursor:pointer;font-weight:900;color:var(--deep);padding:18px 4px;font-size:17px;list-style:none;display:flex;justify-content:space-between;gap:12px;align-items:center}
.faq summary::-webkit-details-marker{display:none}
.faq summary::after{content:"+";color:var(--green);font-size:24px;font-weight:400;flex:none}
.faq details[open] summary::after{content:"–"}
.faq p{color:var(--mut);padding:0 4px 20px;max-width:46em}
/* footer */
footer{background:var(--deep);color:#C7D5F2;margin-top:80px;padding:52px 0 110px}
.f-cols{display:flex;gap:36px;flex-wrap:wrap;align-items:flex-start}
footer .logo{height:76px}
footer .vision{height:56px}
footer b{color:#fff}
footer .big{font-size:30px;font-weight:900;color:#fff;direction:ltr;display:inline-block}
.f-note{border-top:1px solid rgba(255,255,255,.15);margin-top:34px;padding-top:18px;font-size:13px;color:#8FA5CE;display:flex;justify-content:space-between;gap:14px;flex-wrap:wrap}
/* mobile bar */
.mbar{display:none;position:fixed;inset-inline:12px;bottom:calc(12px + max(env(safe-area-inset-bottom,0px),var(--bottom-padding,0px)));z-index:60;gap:10px}
.mbar a{flex:1;display:flex;align-items:center;justify-content:center;gap:9px;border-radius:16px;padding:15px;font-weight:900;font-size:16px;box-shadow:0 16px 40px rgba(1,26,85,.35)}
.mbar .wa{background:var(--green);color:#fff;flex:1.4}
.mbar .cl{background:#fff;color:var(--navy)}
.mbar svg{width:20px;height:20px}
.reveal{transform:translateY(14px);transition:transform .7s}
.reveal.in{transform:none}
@media(max-width:900px){
 .hbar nav{display:none}
 .hero-grid{grid-template-columns:1fr;gap:34px;padding:38px 0 46px}
 .hero-photo img{aspect-ratio:4/3.4;border-radius:26px 26px 26px 90px}
 .chip.c1{inset-inline-start:10px}.chip.c2{inset-inline-end:10px}
 .stats{grid-template-columns:repeat(2,1fr)}
 .stats div{border-top:1px solid rgba(255,255,255,.16)}
 .svc-grid{grid-template-columns:1fr 1fr}
 .steps{grid-template-columns:1fr 1fr}
 .story{grid-template-columns:1fr}
 .story .tall img{aspect-ratio:4/3.4}
 .fgrid{grid-template-columns:1fr}
 .book{padding:26px 20px;border-radius:26px}
 .station{padding-inline-start:44px;padding-top:52px}
 .station .node{top:54px;width:24px;height:24px}
 .route::before{inset-inline-start:31px}
 .mbar{display:flex}
 footer{padding-bottom:130px}
}
@media(max-width:540px){.svc-grid{grid-template-columns:1fr}.steps{grid-template-columns:1fr}.hbar .vision{display:none}.hcall{margin-inline-start:auto}}
@media(prefers-reduced-motion:reduce){*{animation:none!important;transition:none!important}.reveal{opacity:1;transform:none}html{scroll-behavior:auto}}
</style>
<?= $px ?>
</head>
<body>
<header><div class="wrap hbar">
<img class="logo" src="/img/n2/logo-white.png" alt="شعار مركز أفنان الفائقة">
<div class="brand"><b>أفنان الفائقة</b><span>للخدمات الطبية المنزلية</span></div>
<nav><a href="#services">الخدمات</a><a href="#story">يوم معنا</a><a href="#areas">التغطية</a><a href="#faq">الأسئلة</a></nav>
<img class="vision" src="/img/n2/vision-white.png" alt="رؤية السعودية 2030">
<a class="hcall num" href="<?= e($tel) ?>"><?= e($shown) ?></a>
</div></header>

<section class="hero"><div class="pattern"></div><div class="wrap">
<div class="hero-grid">
<div>
<span class="pill"><i></i> منشأة مرخّصة من وزارة الصحة · متاحون الآن</span>
<h1>تمريض منزلي مرخّص<br><span class="g">يصل إليكم في أي وقت</span></h1>
<p class="lead">مركز أفنان الفائقة يرسل لبيتكم فريقًا طبيًا وتمريضيًا يعرف أهلكم بالاسم — خطة رعاية ثابتة، وزيارات في مواعيدها، ومتابعة لا تنقطع في مناطق المملكة كلها.</p>
<div class="cta-row">
<a class="btn btn-wa" id="heroWa" href="#" target="_blank" rel="noopener"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm0 18.2c-1.5 0-3-.4-4.3-1.2l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.2zm4.6-6.1c-.3-.1-1.5-.7-1.7-.8-.2-.1-.4-.1-.6.1l-.8 1c-.1.2-.3.2-.5.1a6.7 6.7 0 0 1-3.3-2.9c-.3-.4 0-.5.2-.7l.5-.6c.1-.2.1-.4 0-.5l-.8-1.9c-.2-.5-.4-.4-.6-.4h-.5c-.2 0-.5.1-.7.3-.9.9-1.1 2.2-.2 3.9a11.6 11.6 0 0 0 4.5 4c1.7.8 2.4.9 3.2.7.5-.1 1.5-.6 1.7-1.2.2-.6.2-1.1.1-1.2l-.5-.3z"/></svg> احجزوا عبر واتساب</a>
<a class="btn btn-ghost" href="#services">شوفوا الخدمات ↓</a>
</div>
</div>
<div class="hero-photo">
<img src="/img/n2/hero.webp" alt="ممرضة أفنان تقيس ضغط مسنّ سعودي في بيته وبجانبه ابنته">
<div class="chip c2"><span class="dot">✚</span><span>فريق مرخّص<small>كوادر صحية معتمدة</small></span></div>
<div class="chip c1"><span class="dot">◷</span><span class="num">24/7<small>ليلًا ونهارًا، حتى في الإجازات</small></span></div>
</div>
</div>
<div class="stats">
<div><b class="num">17</b><span>خدمة داخل البيت</span></div>
<div><b class="num">13</b><span>منطقة نغطّيها</span></div>
<div><b class="num">250<em>+</em></b><span>من الكوادر الصحية</span></div>
<div><b class="num">24/7</b><span>رعاية لا تنقطع</span></div>
</div>
</div></section>

<main class="wrap route">
<section class="station" id="services"><span class="node"></span>
<div class="kick">المحطة الأولى · اختاروا الرعاية</div>
<h2>سبع عشرة خدمة، كلها تتمّ داخل بيتكم</h2>
<p class="sub">من الطبيب المنزلي إلى الأشعة المتنقلة — اضغطوا أي خدمة وستنتقل مباشرة إلى نموذج الحجز في آخر الصفحة.</p>
<div class="cats" id="cats"></div>
<div class="svc-grid" id="svcGrid"></div>
</section>

<section class="station" id="story"><span class="node"></span>
<div class="kick">المحطة الثانية · يوم معنا</div>
<h2>الرعاية عندنا وجوه تعرفونها، لا زيارات عابرة</h2>
<p class="sub">نفس الممرضة، نفس الموعد، ونفس الاهتمام بالتفاصيل الصغيرة — من أول خطوة بعد العملية إلى أول ليلة للمولود.</p>
<div class="story">
<figure class="tall reveal"><img src="/img/n2/mother.webp" alt="ممرضة تحمل مولودًا بجانب أمه في البيت"><figcaption>الأم والمولود<small>عناية بالمولود في أسابيعه الأولى ودعم كامل للأم</small></figcaption></figure>
<figure class="reveal"><img src="/img/n2/physio.webp" alt="مسنّة سعودية تمشي بمشّاية تساندها الممرضة"><figcaption>خطوة بعد خطوة<small>علاج طبيعي وتأهيل داخل البيت وبين الأهل</small></figcaption></figure>
<figure class="reveal"><img src="/img/n2/lab.webp" alt="ممرض يراجع خطة المتابعة مع العميل في المجلس"><figcaption>متابعة وتحاليل في المجلس<small>سحب عينات ومراجعة نتائج من غير مشوار</small></figcaption></figure>
</div>
<div class="steps">
<div class="step reveal"><b class="n num">1</b><h3>رسالة واحدة</h3><p>راسلونا على واتساب بالخدمة والمنطقة، ويرد عليكم مسؤول الرعاية مباشرة.</p></div>
<div class="step reveal"><b class="n num">2</b><h3>تقييم الحالة</h3><p>نفهم احتياج المريض وجدول أدويته، ونبني خطة رعاية تناسب بيته وأهله.</p></div>
<div class="step reveal"><b class="n num">3</b><h3>فريق ثابت</h3><p>نرشّح الممرض أو الممرضة المناسبة، ويبقى الوجه نفسه في كل زيارة.</p></div>
<div class="step reveal"><b class="n num">4</b><h3>متابعة مستمرة</h3><p>تقارير دورية للعائلة وتعديل الخطة كلما تغيّرت الحالة، طوال الاشتراك.</p></div>
</div>
</section>

<section class="station" id="areas"><span class="node"></span>
<div class="kick">المحطة الثالثة · أينما كنتم</div>
<h2>نصل إلى مناطق المملكة الثلاث عشرة</h2>
<p class="sub">اختاروا منطقتكم وستُكتب تلقائيًا في رسالة الحجز.</p>
<div class="areas" id="areaGrid"></div>
</section>

<section class="station" id="book"><span class="node"></span>
<div class="kick">المحطة الأخيرة · الحجز</div>
<h2>جهّزوا طلبكم، والباقي علينا</h2>
<div class="book">
<h3>طلب رعاية منزلية</h3>
<p class="hint">عبّوا الحقول وستتجهّز رسالة واتساب كاملة لمسؤول الرعاية — راجعوها قبل الإرسال.</p>
<div class="fgrid">
<label>الخدمة المطلوبة<select id="fSvc"></select></label>
<label>المنطقة<select id="fArea"></select></label>
<label>الاسم<input id="fName" type="text" placeholder="اسمكم الكريم" autocomplete="name"></label>
<label>مدة الاشتراك<div class="seg" id="fDur"></div></label>
<label>تفضيل الفريق<div class="seg" id="fPref"></div></label>
<label>ملاحظة عن الحالة (اختياري)<input id="fNote" type="text" placeholder="مثال: والدي يحتاج متابعة سكري يومية"></label>
</div>
<div class="preview" id="preview"></div>
<a class="btn btn-wa" id="sendWa" href="#" target="_blank" rel="noopener"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm0 18.2c-1.5 0-3-.4-4.3-1.2l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.2zm4.6-6.1c-.3-.1-1.5-.7-1.7-.8-.2-.1-.4-.1-.6.1l-.8 1c-.1.2-.3.2-.5.1a6.7 6.7 0 0 1-3.3-2.9c-.3-.4 0-.5.2-.7l.5-.6c.1-.2.1-.4 0-.5l-.8-1.9c-.2-.5-.4-.4-.6-.4h-.5c-.2 0-.5.1-.7.3-.9.9-1.1 2.2-.2 3.9a11.6 11.6 0 0 0 4.5 4c1.7.8 2.4.9 3.2.7.5-.1 1.5-.6 1.7-1.2.2-.6.2-1.1.1-1.2l-.5-.3z"/></svg> إرسال الطلب عبر واتساب</a>
</div>
</section>

<section class="station" id="faq"><span class="node"></span>
<div class="kick">قبل ما تراسلونا</div>
<h2>أسئلة تتكرر علينا</h2>
<div class="faq" id="faqList"></div>
</section>
</main>

<footer><div class="wrap">
<div class="f-cols">
<img class="logo" src="/img/n2/logo-white.png" alt="شعار مركز أفنان الفائقة">
<div style="max-width:340px"><b>مركز أفنان الفائقة للخدمات الطبية</b><br>رعاية طبية وتمريضية منزلية مرخّصة، بفريق ثابت يعرف أهلكم بالاسم في كل مناطق المملكة.</div>
<div><span style="font-size:13.5px">مسؤول الرعاية — اتصال وواتساب</span><br><a class="big num" href="<?= e($tel) ?>"><?= e($shown) ?></a><br><span style="font-size:13.5px">على مدار الساعة، طوال أيام الأسبوع</span></div>
<img class="vision" src="/img/n2/vision-white.png" alt="رؤية السعودية 2030" style="margin-inline-start:auto">
</div>
<div class="f-note"><span>© مركز أفنان الفائقة للخدمات الطبية</span><span>منشأة مرخّصة من وزارة الصحة</span></div>
</div></footer>

<div class="mbar">
<a class="cl" href="<?= e($tel) ?>">اتصال</a>
<a class="wa" id="barWa" href="#" target="_blank" rel="noopener"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm0 18.2c-1.5 0-3-.4-4.3-1.2l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.2zm4.6-6.1c-.3-.1-1.5-.7-1.7-.8-.2-.1-.4-.1-.6.1l-.8 1c-.1.2-.3.2-.5.1a6.7 6.7 0 0 1-3.3-2.9c-.3-.4 0-.5.2-.7l.5-.6c.1-.2.1-.4 0-.5l-.8-1.9c-.2-.5-.4-.4-.6-.4h-.5c-.2 0-.5.1-.7.3-.9.9-1.1 2.2-.2 3.9a11.6 11.6 0 0 0 4.5 4c1.7.8 2.4.9 3.2.7.5-.1 1.5-.6 1.7-1.2.2-.6.2-1.1.1-1.2l-.5-.3z"/></svg> احجزوا واتساب</a>
</div>

<script>
var PHONE="<?= e($rep['phone']) ?>", CODE="(<?= e($rep['code']) ?>)";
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
var FAQ=<?= json_encode(array_map(fn($f) => [$f['q'], $f['a']], array_slice($data['faq'], 0, 6)), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
function esc(t){return String(t).replace(/[&<>"']/g,function(c){return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]})}
function $(id){return document.getElementById(id)}
function wa(msg){return "https://wa.me/"+PHONE+"?text="+encodeURIComponent(msg)}
var curCat="الكل", dur="شهر واحد", pref="لا يوجد تفضيل";
function renderCats(){$("cats").innerHTML=CATS.map(function(c){return '<button type="button" data-c="'+c+'" class="'+(c===curCat?"on":"")+'">'+c+'</button>'}).join("")}
function renderServices(){
 $("svcGrid").innerHTML=SERVICES.map(function(s,i){
  if(curCat!=="الكل"&&s[0]!==curCat)return "";
  return '<button type="button" class="svc" data-s="'+s[1]+'"><span class="top"><span class="tag">'+s[0]+'</span><span class="no num">'+(i+1<10?"0":"")+(i+1)+'</span></span><h3>'+s[1]+'</h3><p>'+s[2]+'</p><span class="pick">اطلبوا هذه الخدمة ←</span></button>';
 }).join("");
}
$("cats").addEventListener("click",function(e){var b=e.target.closest("[data-c]");if(!b)return;curCat=b.dataset.c;renderCats();renderServices()});
$("svcGrid").addEventListener("click",function(e){var b=e.target.closest("[data-s]");if(!b)return;$("fSvc").value=b.dataset.s;update();document.getElementById("book").scrollIntoView({behavior:"smooth"})});
function renderAreas(){$("areaGrid").innerHTML=AREAS.map(function(a){return '<button type="button" data-a="'+a+'" class="'+(a===$("fArea").value?"on":"")+'">'+a+'</button>'}).join("")}
$("areaGrid").addEventListener("click",function(e){var b=e.target.closest("[data-a]");if(!b)return;$("fArea").value=b.dataset.a;renderAreas();update()});
function seg(id,opts,get,set){
 $(id).innerHTML=opts.map(function(o){return '<button type="button" data-o="'+o+'" class="'+(o===get()?"on":"")+'">'+o+'</button>'}).join("");
 $(id).onclick=function(e){var b=e.target.closest("[data-o]");if(!b)return;set(b.dataset.o);seg(id,opts,get,set);update()};
}
function update(){
 var lines=["السلام عليكم، أرغب في حجز رعاية منزلية من مركز أفنان الفائقة."];
 if($("fName").value.trim())lines.push("الاسم: "+$("fName").value.trim());
 lines.push("الخدمة: "+$("fSvc").value);
 lines.push("المنطقة: "+$("fArea").value);
 lines.push("مدة الاشتراك: "+dur);
 lines.push("تفضيل الفريق: "+pref);
 if($("fNote").value.trim())lines.push("عن الحالة: "+$("fNote").value.trim());
 lines.push(CODE);
 var msg=lines.join("\n");
 $("preview").textContent=msg;
 $("sendWa").href=wa(msg);
}
$("fSvc").innerHTML=SERVICES.map(function(s){return '<option>'+s[1]+'</option>'}).join("");
$("fArea").innerHTML=AREAS.map(function(a){return '<option>'+a+'</option>'}).join("");
["fSvc","fArea","fName","fNote"].forEach(function(id){$(id).addEventListener("input",function(){if(id==="fArea")renderAreas();update()})});
seg("fDur",["شهر واحد","3 أشهر","6 أشهر","سنة كاملة"],function(){return dur},function(v){dur=v});
seg("fPref",["ممرضة","ممرض","لا يوجد تفضيل"],function(){return pref},function(v){pref=v});
$("faqList").innerHTML=FAQ.map(function(f){return '<details><summary>'+esc(f[0])+'</summary><p>'+esc(f[1])+'</p></details>'}).join("");
var quick="السلام عليكم، أرغب في الاستفسار عن الرعاية المنزلية في مركز أفنان الفائقة.\n"+CODE;
$("heroWa").href=wa(quick);$("barWa").href=wa(quick);
renderCats();renderServices();renderAreas();update();
var io=new IntersectionObserver(function(es){es.forEach(function(e){if(e.isIntersecting){e.target.classList.add("in");io.unobserve(e.target)}})},{threshold:.12});
document.querySelectorAll(".reveal").forEach(function(el){io.observe(el)});
</script>
<script src="/js/gsap.min.js" defer></script>
<script src="/js/ScrollTrigger.min.js" defer></script>
<script src="/js/afnan-motion.js?v=<?= @filemtime(__DIR__ . '/../js/afnan-motion.js') ?>" defer></script>
<script>document.addEventListener("DOMContentLoaded",function(){var A=window.AfnanMotion;if(A&&A.ok)A.auto({"cards": ".svc, .step"})});</script>
<?= $track ?>
</body>
</html>
