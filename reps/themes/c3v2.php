<?php
/*
 * Theme «c3v2» (care3) — Mahmoud's new one-page design (afnan_care3_website.zip, 19 Dec 2026), replacing the earlier care3 theme.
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
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e(BRAND) ?> | رعاية طبية منزلية في جميع مناطق المملكة</title>
<meta name="description" content="مركز أفنان الفائقة للخدمات الطبية — تمريض ورعاية كبار سن وعلاج طبيعي وتحاليل داخل البيت، 17 خدمة في 13 منطقة بالمملكة، على مدار الساعة.">
<style>
@font-face{font-family:Thmanyah;src:url(/fonts/thmanyah/thmanyah-sans-Regular.woff2) format('woff2');font-weight:400;font-display:swap}
@font-face{font-family:Thmanyah;src:url(/fonts/thmanyah/thmanyah-sans-Medium.woff2) format('woff2');font-weight:500;font-display:swap}
@font-face{font-family:Thmanyah;src:url(/fonts/thmanyah/thmanyah-sans-Bold.woff2) format('woff2');font-weight:700;font-display:swap}
@font-face{font-family:Thmanyah;src:url(/fonts/thmanyah/thmanyah-sans-Black.woff2) format('woff2');font-weight:900;font-display:swap}
*{box-sizing:border-box;margin:0}
:root{color-scheme:dark;--bg:#04102e;--bg2:#071a45;--card:#0a2154;--line:rgba(255,255,255,.13);--ink:#f4f7ff;--mut:#b9c6e4;--grn:#0bb457;--grn2:#028E40;--gold:#d9b26a;--rad:22px}
html{scroll-behavior:smooth}
body{font-family:Thmanyah,system-ui,sans-serif;background:var(--bg);color:var(--ink);line-height:1.75;overflow-x:hidden}
img{max-width:100%;display:block}
a{color:inherit;text-decoration:none}
button{font:inherit;cursor:pointer}
.wrap{width:min(1180px,92%);margin-inline:auto}
.num{direction:ltr;unicode-bidi:isolate;font-variant-numeric:tabular-nums}
header{position:fixed;inset:10px 12px auto;z-index:50;display:flex;align-items:center;gap:14px;padding:8px 16px;border:1px solid var(--line);border-radius:999px;background:rgba(4,16,46,.72);backdrop-filter:blur(16px) saturate(1.4)}
header .lg{height:44px;width:auto}
header .nm{line-height:1.25;font-weight:900;font-size:15px}
header .nm small{display:block;font-weight:500;color:var(--mut);font-size:11px}
header nav{display:none;gap:22px;margin-inline-start:auto;font-weight:700;font-size:14.5px}
header nav a{padding:8px 2px}
header .vis{height:34px;margin-inline-start:auto;opacity:.95}
header .cta{background:var(--grn2);color:#fff;font-weight:900;padding:10px 20px;border-radius:999px;font-size:14.5px;white-space:nowrap}
@media(min-width:900px){header{inset:14px 4% auto}header nav{display:flex}header .vis{margin-inline-start:0}}
.hero{position:relative;padding:118px 0 0;background:radial-gradient(900px 500px at 85% -5%,rgba(2,142,64,.28),transparent 60%),radial-gradient(800px 600px at 5% 10%,rgba(1,36,111,.9),transparent),var(--bg)}
.pill{display:inline-flex;align-items:center;gap:8px;border:1px solid var(--line);background:rgba(255,255,255,.06);padding:6px 14px;border-radius:999px;font-size:13px;font-weight:700}
.pill i{width:8px;height:8px;border-radius:50%;background:var(--grn);box-shadow:0 0 0 0 rgba(11,180,87,.6);animation:ping 1.8s infinite}
@keyframes ping{70%{box-shadow:0 0 0 9px transparent}100%{box-shadow:0 0 0 0 transparent}}
h1{font-size:clamp(33px,7.4vw,68px);font-weight:900;line-height:1.32;margin:18px 0 10px;letter-spacing:-.5px}
h1 .g{color:var(--grn)}h1 .au{color:var(--gold)}
.lead{color:var(--mut);font-size:clamp(16px,2.4vw,19px);max-width:640px}
.ecgbox{margin:22px 0 4px;border:1px solid var(--line);border-radius:16px;background:rgba(2,8,28,.55);padding:10px 14px;display:flex;align-items:center;gap:14px;max-width:640px}
.ecgbox canvas{flex:1;height:46px;min-width:0}
.ecgbox .bpm{text-align:center;line-height:1.15}
.ecgbox .bpm b{font-size:24px;color:var(--grn);font-weight:900}
.ecgbox .bpm small{display:block;color:var(--mut);font-size:11px}
.btns{display:flex;flex-wrap:wrap;gap:12px;margin:22px 0 30px}
.btn{display:inline-flex;align-items:center;gap:9px;font-weight:900;padding:15px 26px;border-radius:999px;font-size:16px;border:1px solid transparent}
.btn.wa{background:var(--grn2);color:#fff;box-shadow:0 14px 34px -12px rgba(2,142,64,.8)}
.btn.gh{border-color:var(--line);background:rgba(255,255,255,.05)}
.btn svg{width:20px;height:20px;flex:none}
.heroimg{position:relative;border-radius:28px 28px 0 0;overflow:hidden;border:1px solid var(--line);border-bottom:0}
.heroimg img{width:100%;height:min(62vw,560px);object-fit:cover;object-position:center 30%}
.heroimg::after{content:"";position:absolute;inset:0;background:linear-gradient(180deg,transparent 55%,rgba(4,16,46,.88))}
.stats{position:relative;z-index:2;display:grid;grid-template-columns:repeat(2,1fr);gap:1px;background:var(--line);border:1px solid var(--line);border-radius:0 0 28px 28px;overflow:hidden;margin-top:-1px}
.stats div{background:var(--bg2);padding:18px 14px;text-align:center}
.stats b{font-size:30px;font-weight:900;color:#fff;display:block;line-height:1.2}
.stats b em{color:var(--grn);font-style:normal}
.stats span{color:var(--mut);font-size:13.5px;font-weight:700}
@media(min-width:760px){.stats{grid-template-columns:repeat(4,1fr)}}
section{padding:74px 0 10px}
.kick{color:var(--grn);font-weight:900;font-size:14px;display:flex;align-items:center;gap:10px}
.kick::before{content:"";width:34px;height:2px;background:var(--grn)}
h2{font-size:clamp(26px,5vw,42px);font-weight:900;line-height:1.4;margin:10px 0 8px}
h2 .g{color:var(--grn)}h2 .au{color:var(--gold)}
.sub{color:var(--mut);max-width:660px;margin-bottom:30px}
.need{display:grid;grid-template-columns:1fr 1fr;gap:12px}
.need button{text-align:start;background:var(--card);border:1px solid var(--line);color:var(--ink);border-radius:var(--rad);padding:18px;min-height:104px;transition:.25s}
.need button:hover{transform:translateY(-3px);border-color:rgba(11,180,87,.55)}
.need button.on{border-color:var(--grn);background:linear-gradient(160deg,#0a2f5e,#06331d)}
.need .ic{display:block;margin-bottom:8px}
.need .ic svg{width:30px;height:30px;stroke:var(--grn)}
.need b{display:block;font-size:16.5px;line-height:1.5}
.need small{color:var(--mut);font-size:13px;line-height:1.6;display:block}
@media(min-width:900px){.need{grid-template-columns:repeat(3,1fr)}}
.answer{margin-top:16px;border:1px solid rgba(11,180,87,.5);background:linear-gradient(150deg,rgba(2,142,64,.16),rgba(10,33,84,.7));border-radius:var(--rad);padding:24px;display:none}
.answer.show{display:block;animation:up .45s ease}
@keyframes up{from{opacity:0;transform:translateY(14px)}}
.answer h3{font-size:21px;font-weight:900}
.answer p{color:var(--mut);margin:6px 0 16px;max-width:720px}
.tags{display:flex;flex-wrap:wrap;gap:8px;margin-bottom:18px}
.tags span{background:rgba(255,255,255,.08);border:1px solid var(--line);padding:5px 13px;border-radius:999px;font-size:13.5px;font-weight:700}
.duo{display:grid;gap:16px}
.ph{position:relative;border-radius:26px;overflow:hidden;border:1px solid var(--line)}
.ph img{width:100%;height:400px;object-fit:cover}
.ph figcaption{position:absolute;inset:auto 0 0;padding:56px 22px 20px;background:linear-gradient(180deg,transparent,rgba(3,10,32,.94))}
.ph b{font-size:20px;font-weight:900;display:block}
.ph span{color:var(--mut);font-size:14.5px}
@media(min-width:860px){.duo{grid-template-columns:1fr 1.35fr}.ph img{height:480px}.duo .ph:last-child{margin-top:52px}}
.chips{display:flex;flex-wrap:wrap;gap:8px;margin-bottom:20px}
.chips button{border:1px solid var(--line);background:transparent;color:var(--mut);padding:9px 17px;border-radius:999px;font-weight:700;font-size:14px;min-height:40px}
.chips button.on{background:#fff;color:#04102e;border-color:#fff}
.sgrid{display:grid;gap:12px}
.svc{background:var(--card);border:1px solid var(--line);border-radius:20px;padding:20px;display:flex;flex-direction:column;gap:6px}
.svc .top{display:flex;justify-content:space-between;align-items:center}
.svc .no{color:var(--gold);font-weight:900;font-size:14px}
.svc .cat{font-size:11.5px;font-weight:700;color:var(--grn);border:1px solid rgba(11,180,87,.45);padding:2px 10px;border-radius:999px}
.svc h3{font-size:18.5px;font-weight:900;line-height:1.5}
.svc p{color:var(--mut);font-size:14.5px;flex:1}
.svc button{align-self:flex-start;background:none;border:0;color:var(--grn);font-weight:900;padding:10px 0 2px;font-size:15px;min-height:40px}
@media(min-width:760px){.sgrid{grid-template-columns:1fr 1fr}}
@media(min-width:1080px){.sgrid{grid-template-columns:repeat(3,1fr)}}
.steps{display:grid;gap:12px}
.step{display:flex;gap:18px;background:var(--bg2);border:1px solid var(--line);border-radius:var(--rad);padding:22px}
.step .n{flex:none;width:52px;height:52px;border-radius:16px;display:grid;place-items:center;font-weight:900;font-size:20px;background:linear-gradient(150deg,var(--grn2),#01246F);border:1px solid rgba(255,255,255,.2)}
.step h3{font-size:18px;font-weight:900}
.step p{color:var(--mut);font-size:14.5px}
@media(min-width:900px){.steps{grid-template-columns:1fr 1fr}}
.areas{display:flex;flex-wrap:wrap;gap:10px}
.areas button{display:inline-flex;align-items:center;gap:7px;border:1px solid var(--line);background:var(--card);color:var(--ink);padding:12px 19px;border-radius:999px;font-weight:700;min-height:46px}
.areas button svg{width:15px;height:15px;color:var(--grn)}
.areas button.on{background:var(--grn2);border-color:var(--grn2);color:#fff}
.areas button.on svg{color:#fff}
.book{margin:74px 0 0;background:linear-gradient(165deg,#0a2a6b,#04102e 65%);border-top:1px solid var(--line);padding:70px 0 80px}
.bgrid{display:grid;gap:26px}
@media(min-width:960px){.bgrid{grid-template-columns:1fr 1.1fr;align-items:start}}
form{background:rgba(255,255,255,.05);border:1px solid var(--line);border-radius:26px;padding:24px;display:grid;gap:14px}
label{font-weight:700;font-size:14px;display:grid;gap:6px}
input,select,textarea{font:inherit;background:#071a45;border:1px solid var(--line);color:var(--ink);border-radius:14px;padding:13px 15px;width:100%;min-height:50px}
.f2{display:grid;grid-template-columns:1fr 1fr;gap:12px}
form .btn{justify-content:center;border:0;width:100%}
.note{font-size:13px;color:var(--mut);text-align:center}
.repcard{border:1px solid rgba(217,178,106,.45);background:rgba(217,178,106,.07);border-radius:var(--rad);padding:24px;margin-top:20px}
.repcard .big{font-size:32px;font-weight:900;letter-spacing:.5px}
details{border-bottom:1px solid var(--line);padding:6px 0}
summary{font-weight:900;font-size:16.5px;padding:14px 0;cursor:pointer;list-style:none;display:flex;justify-content:space-between;gap:14px}
summary::after{content:"+";color:var(--grn);font-size:22px;line-height:1}
details[open] summary::after{content:"–"}
details p{color:var(--mut);padding-bottom:16px;max-width:760px}
footer{padding:56px 0 130px;border-top:1px solid var(--line);color:var(--mut);font-size:14.5px}
footer .row{display:flex;flex-wrap:wrap;gap:26px;align-items:center;justify-content:space-between}
footer .lg{height:74px}footer .vis{height:52px}
.sticky{position:fixed;inset:auto 12px 0;z-index:60;display:grid;grid-template-columns:1.4fr 1fr;gap:10px;padding:10px 0 calc(10px + max(env(safe-area-inset-bottom,0px),var(--bottom-padding,0px)))}
.sticky a{display:flex;align-items:center;justify-content:center;gap:8px;font-weight:900;padding:15px;border-radius:999px;font-size:15.5px;box-shadow:0 16px 36px -10px rgba(0,0,0,.7)}
.sticky .w{background:var(--grn2);color:#fff}
.sticky .c{background:#fff;color:#04102e}
.sticky svg{width:19px;height:19px}
@media(min-width:900px){.sticky{display:none}footer{padding-bottom:56px}}
.rv{transition:opacity .7s ease,transform .7s ease}
@media(prefers-reduced-motion:reduce){.rv{opacity:1;transform:none;transition:none}html{scroll-behavior:auto}.pill i{animation:none}}
#toast{position:fixed;top:84px;left:50%;transform:translate(-50%,-16px);z-index:90;background:#fff;color:#04102e;font-weight:900;padding:12px 22px;border-radius:999px;opacity:0;pointer-events:none;transition:.35s;max-width:92%;text-align:center;font-size:14.5px}
#toast.show{opacity:1;transform:translate(-50%,0)}
</style>
<?= $px ?>
</head>
<body>
<header>
  <img class="lg" src="/img/n3/img0.png" alt="شعار مركز أفنان الفائقة">
  <div class="nm">أفنان الفائقة<small>للخدمات الطبية المنزلية</small></div>
  <nav><a href="#finder">وش تحتاجون؟</a><a href="#services">الخدمات</a><a href="#how">كيف نبدأ</a><a href="#areas">التغطية</a><a href="#faq">الأسئلة</a></nav>
  <img class="vis" src="/img/n3/img1.png" alt="رؤية السعودية 2030">
  <a class="cta" href="#book">اطلب الرعاية</a>
</header>

<div class="hero"><div class="wrap">
  <span class="pill"><i></i> منشأة مرخّصة من وزارة الصحة · خدمة على مدار الساعة</span>
  <h1>رعاية طبية مرخّصة<br>داخل <span class="g">بيت أهلك</span>، <span class="au">في أي منطقة بالمملكة</span></h1>
  <p class="lead">مركز أفنان الفائقة للخدمات الطبية يرسل لكم أطباء وممرضين وأخصائيي علاج طبيعي إلى البيت نفسه: تمريض، رعاية كبار سن، متابعة بعد العمليات، وتحاليل — بخطة واضحة وفريق ثابت يعرف الحالة بالاسم.</p>
  <div class="ecgbox" aria-hidden="true"><canvas id="ecg"></canvas><div class="bpm"><b class="num" id="bpm">72</b><small>نبض البيت مطمئن</small></div></div>
  <div class="btns">
    <a class="btn wa" id="heroWa" target="_blank" rel="noopener"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm5.2 14.2c-.2.6-1.3 1.2-1.8 1.2-.5.1-1 .2-3.4-.7-2.9-1.2-4.7-4.1-4.9-4.3-.1-.2-1.1-1.5-1.1-2.9s.7-2 1-2.3c.2-.3.5-.3.7-.3h.5c.2 0 .4 0 .6.5l.9 2.1c.1.2.1.4 0 .6l-.4.6-.4.5c-.1.1-.3.3-.1.6.2.3.8 1.4 1.8 2.2 1.2 1.1 2.3 1.5 2.6 1.6.3.1.5.1.7-.1l1-1.2c.2-.3.4-.2.7-.1l2.1 1c.3.2.5.3.6.4 0 .1 0 .7-.2 1.3z"/></svg>كلّم مندوبك واتساب</a>
    <a class="btn gh" href="#finder">وش تحتاج الحالة؟ ↓</a>
  </div>
  <div class="heroimg"><img src="/img/n3/img2.webp" alt="ممرضة أفنان تقيس ضغط مسن سعودي في بيته وبجانبه ابنته"></div>
  <div class="stats">
    <div><b class="num">17</b><span>خدمة منزلية</span></div>
    <div><b class="num">13</b><span>منطقة نغطّيها</span></div>
    <div><b class="num">250<em>+</em></b><span>كادر طبي وتمريضي</span></div>
    <div><b class="num">24/7</b><span>رعاية لا تنام</span></div>
  </div>
</div></div>

<section id="finder"><div class="wrap">
  <div class="kick rv">ابدأ من هنا</div>
  <h2 class="rv">وش اللي <span class="g">تحتاجه الحالة</span> اليوم؟</h2>
  <p class="sub rv">اختر الأقرب لوضع أهلك، ونقول لك مباشرة أي خدمة تناسبهم ووش تشمل — من غير ما تدور في قائمة طويلة.</p>
  <div class="need" id="need"></div>
  <div class="answer" id="answer"></div>
</div></section>

<section><div class="wrap">
  <div class="duo">
    <figure class="ph rv"><img src="/img/n3/img3.webp" alt="أخصائية علاج طبيعي تساعد مسنة سعودية على المشي في بيتها"><figcaption><b>خطوة بعد خطوة، في بيتهم</b><span>علاج طبيعي وتأهيل بأجهزة وتمارين مصممة على قوة الحالة في كل يوم.</span></figcaption></figure>
    <figure class="ph rv"><img src="/img/n3/img4.webp" alt="ممرضة ترعى أمًا سعودية ومولودها في البيت"><figcaption><b>أول أيام المولود بأيدٍ خبيرة</b><span>عناية متخصصة بالمولود في أسابيعه الأولى، ودعم كامل للأم حتى تتعافى.</span></figcaption></figure>
  </div>
</div></section>

<section id="services"><div class="wrap">
  <div class="kick rv">خدماتنا</div>
  <h2 class="rv">17 خدمة، <span class="au">كلها تتمّ داخل البيت</span></h2>
  <p class="sub rv">صفِّ حسب نوع الرعاية، واختر أي خدمة لتنتقل مباشرة إلى نموذج الحجز وهي مجهزة فيه.</p>
  <div class="chips" id="chips"></div>
  <div class="sgrid" id="sgrid"></div>
</div></section>

<section id="how"><div class="wrap">
  <div class="kick rv">كيف نبدأ</div>
  <h2 class="rv">من أول رسالة <span class="g">إلى أول زيارة</span></h2>
  <p class="sub rv">أربع خطوات واضحة، ومندوبك واحد يرافقك فيها كلها على نفس الرقم.</p>
  <div class="steps">
    <div class="step rv"><div class="n num">1</div><div><h3>راسل مندوبك</h3><p>رسالة واتساب واحدة على <span class="num"><?= e($shown) ?></span> تكفي: قل لنا وش تحتاج الحالة وفي أي مدينة، ويرد عليك مندوبك نفسه لا مركز اتصال.</p></div></div>
    <div class="step rv"><div class="n num">2</div><div><h3>نقيّم الحالة</h3><p>تقييم كامل للحالة الصحية والاحتياج اليومي والليلي، قبل أي التزام من طرفك، عشان تكون الخطة على مقاسها فعلًا.</p></div></div>
    <div class="step rv"><div class="n num">3</div><div><h3>خطة وفريق ثابت</h3><p>نبني خطة رعاية واضحة ونختار الفريق المناسب — ممرض أو ممرضة حسب تفضيلك — باشتراك من شهر واحد حتى سنة كاملة.</p></div></div>
    <div class="step rv"><div class="n num">4</div><div><h3>متابعة لا تنقطع</h3><p>زيارات في مواعيد تعرفونها، قياسات وتقارير متابعة تصل الأسرة بانتظام، وتعديل للخطة كل ما تغيّرت الحالة.</p></div></div>
  </div>
  <figure class="ph rv" style="margin-top:16px"><img src="/img/n3/img5.webp" alt="ممرض يسحب عينة تحليل لرجل سعودي في مجلس بيته" style="height:380px"><figcaption><b>حتى التحاليل والأشعة.. عندكم</b><span>سحب عينات بتعقيم كامل ويد خفيفة، والنتائج تصل للعائلة وللطبيب المتابع.</span></figcaption></figure>
</div></section>

<section id="areas"><div class="wrap">
  <div class="kick rv">التغطية</div>
  <h2 class="rv">نصل إلى مناطق المملكة <span class="g">الثلاث عشرة كلها</span></h2>
  <p class="sub rv">اختر منطقتك وستنتقل معك إلى نموذج الحجز. نرسل الممرضين والممرضات والكوادر الصحية إلى أي مدينة فيها.</p>
  <div class="areas" id="areasList"></div>
</div></section>

<section id="faq"><div class="wrap">
  <div class="kick rv">قبل ما تسأل</div>
  <h2 class="rv">أسئلة <span class="au">تتكرر علينا</span></h2>
  <div id="faqList" style="margin-top:18px"></div>
</div></section>

<div class="book" id="book"><div class="wrap"><div class="bgrid">
  <div>
    <div class="kick">الحجز</div>
    <h2>جهّز طلبك هنا،<br><span class="g">ويصل مندوبك جاهزًا</span></h2>
    <p class="sub" style="margin-bottom:0">عبّي النموذج وبيفتح لك واتساب برسالة مكتوبة بالكامل — الخدمة والمنطقة ومدة الاشتراك — ما عليك إلا تضغط إرسال.</p>
    <div class="repcard">
      <span style="color:var(--gold);font-weight:900;font-size:13.5px">مندوبك المباشر · <?= e($rep['code']) ?></span>
      <div class="big num"><?= e($shown) ?></div>
      <p style="color:var(--mut);font-size:14.5px">اتصال وواتساب على نفس الرقم، على مدار الساعة. هو من يقيّم الحالة ويأكّد لك السعر النهائي بعد التقييم.</p>
    </div>
  </div>
  <form id="form">
    <div class="f2">
      <label>اسمك<input id="fName" placeholder="مثال: أبو فهد" autocomplete="name"></label>
      <label>الرعاية لمن؟<select id="fFor"><option>والدي</option><option>والدتي</option><option>أنا شخصيًا</option><option>زوجتي ومولودنا</option><option>أحد أقاربي</option></select></label>
    </div>
    <label>الخدمة المطلوبة<select id="fService"></select></label>
    <div class="f2">
      <label>المنطقة<select id="fArea"></select></label>
      <label>مدة الاشتراك<select id="fProg"><option>شهر واحد</option><option selected>ثلاثة أشهر</option><option>ستة أشهر</option><option>سنة كاملة</option></select></label>
    </div>
    <div class="f2">
      <label>تفضيل الفريق<select id="fTeam"><option>لا يوجد تفضيل</option><option>ممرضة</option><option>ممرض</option></select></label>
      <label>متى تبدأون؟<select id="fWhen"><option>في أقرب وقت</option><option>خلال أسبوع</option><option>أستفسر أولًا</option></select></label>
    </div>
    <label>نبذة عن الحالة (اختياري)<textarea id="fNote" rows="3" placeholder="مثال: والدي عمره 78، سكري وضغط، يحتاج متابعة يومية ومرافقة ليلية"></textarea></label>
    <button class="btn wa" type="submit">أرسل الطلب واتساب إلى مندوبي</button>
    <p class="note">خدماتنا باشتراك فقط، من شهر واحد حتى سنة كاملة · السداد خلال 24 ساعة من تقديم الخدمة</p>
  </form>
</div></div></div>

<footer><div class="wrap">
  <div class="row">
    <img class="lg" src="/img/n3/img0.png" alt="مركز أفنان الفائقة للخدمات الطبية">
    <div style="max-width:420px"><b style="color:#fff">مركز أفنان الفائقة للخدمات الطبية</b><br>رعاية طبية وتمريضية منزلية مرخّصة من وزارة الصحة، تصل إلى جميع مناطق المملكة العربية السعودية على مدار الساعة.</div>
    <div>مندوبك المباشر <?= e($rep['code']) ?><br><a class="num" href="<?= e($tel) ?>" style="color:#fff;font-weight:900;font-size:20px"><?= e($shown) ?></a></div>
    <img class="vis" src="/img/n3/img1.png" alt="رؤية السعودية 2030">
  </div>
  <p style="margin-top:34px;font-size:13px">© مركز أفنان الفائقة للخدمات الطبية — كل مستقبل عظيم يبدأ برؤية، ورعاية الإنسان في بيته جزء منها.</p>
</div></footer>

<div class="sticky">
  <a class="w" id="stickyWa" target="_blank" rel="noopener"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm5.2 14.2c-.2.6-1.3 1.2-1.8 1.2-.5.1-1 .2-3.4-.7-2.9-1.2-4.7-4.1-4.9-4.3-.1-.2-1.1-1.5-1.1-2.9s.7-2 1-2.3c.2-.3.5-.3.7-.3h.5c.2 0 .4 0 .6.5l.9 2.1c.1.2.1.4 0 .6l-.4.6-.4.5c-.1.1-.3.3-.1.6.2.3.8 1.4 1.8 2.2 1.2 1.1 2.3 1.5 2.6 1.6.3.1.5.1.7-.1l1-1.2c.2-.3.4-.2.7-.1l2.1 1c.3.2.5.3.6.4 0 .1 0 .7-.2 1.3z"/></svg>واتساب المندوب</a>
  <a class="c" href="<?= e($tel) ?>">اتصال مباشر</a>
</div>
<div id="toast"></div>

<script>
var WA="<?= e($rep['phone']) ?>";
function waLink(m){return "https://wa.me/"+WA+"?text="+encodeURIComponent(m+"\n(<?= e($rep['code']) ?>)")}
var GREET="السلام عليكم، أرغب في الاستفسار عن خدمات الرعاية الطبية المنزلية من مركز أفنان الفائقة.";
["heroWa","stickyWa"].forEach(function(id){document.getElementById(id).href=waLink(GREET)});
function $(id){return document.getElementById(id)}
var tT;function toast(m){var t=$("toast");t.textContent=m;t.classList.add("show");clearTimeout(tT);tT=setTimeout(function(){t.classList.remove("show")},2600)}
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
var IC={
heart:'<svg viewBox="0 0 24 24" fill="none" stroke-width="1.7" stroke-linecap="round"><path d="M12 20.5S3.5 15.4 3.5 9.6A4.6 4.6 0 0 1 12 6.4a4.6 4.6 0 0 1 8.5 3.2c0 5.8-8.5 10.9-8.5 10.9z"/><path d="M6 12h3l1.5-3 2 5L14 12h4"/></svg>',
moon:'<svg viewBox="0 0 24 24" fill="none" stroke-width="1.7" stroke-linecap="round"><path d="M20 14.5A8.5 8.5 0 1 1 9.5 4a7 7 0 0 0 10.5 10.5z"/></svg>',
band:'<svg viewBox="0 0 24 24" fill="none" stroke-width="1.7" stroke-linecap="round"><rect x="2.5" y="8" width="19" height="8" rx="4" transform="rotate(-30 12 12)"/><circle cx="12" cy="12" r="2.4"/></svg>',
walk:'<svg viewBox="0 0 24 24" fill="none" stroke-width="1.7" stroke-linecap="round"><circle cx="13" cy="4" r="1.8"/><path d="M13 7l-2.5 4L13 14l1 6M10.5 11L7 13l-1 4M13 7l3 2.5L19 11M10.5 11L7 9"/></svg>',
baby:'<svg viewBox="0 0 24 24" fill="none" stroke-width="1.7" stroke-linecap="round"><circle cx="12" cy="8" r="4"/><path d="M5 21c0-3.5 3-5.5 7-5.5s7 2 7 5.5M12 4c.5-1.5 2-2 3-1.2"/></svg>',
lab:'<svg viewBox="0 0 24 24" fill="none" stroke-width="1.7" stroke-linecap="round"><path d="M9 3h6M10 3v6l-5 9a2.4 2.4 0 0 0 2 3.6h10A2.4 2.4 0 0 0 19 18l-5-9V3"/><path d="M7.5 15h9"/></svg>'};
var NEEDS=[
["heart","أبوي أو أمي كبار بالسن","أدوية وقياسات وونس يومي","رعاية كبار السن","الأنسب لهم رعاية كبار السن ضمن خطة واحدة: أدوية في موعدها، قياس ضغط وسكر، وجبات وحركة ونوم — مع مراعاة كرامتهم واستقلاليتهم، وتقارير متابعة تصلك بانتظام.",["أدوية وقياسات","مساعدة يومية","مرافقة وونس","تقارير للأسرة"]],
["moon","نحتاج أحد جنبهم بالليل","رعاية مقيمة على مدار الساعة","الرعاية المنزلية المقيمة","الممرض أو الممرضة يقيمون داخل البيت بعقد شهري أو سنوي، فالليل له عين صاحية: جولات اطمئنان، مساعدة فورية عند أي استيقاظ، وتسليم ملف كامل لفريق الصباح.",["إقامة داخل البيت","مرافقة ليلية","فريق ثابت","من شهر لسنة"]],
["band","توّه طالع من عملية","جروح وغيارات وتأهيل آمن","التأهيل بعد العمليات","بعد الخروج من المستشفى تبدأ مرحلة التعافي الحقيقية: غيارات معقّمة ومتابعة التئام الجرح بالصور، أدوية ومحاليل، وبرنامج حركي متدرج يستعيد القوة من غير مخاطرة.",["غيارات وجروح","محاليل وحقن","تأهيل حركي","متابعة الطبيب"]],
["walk","حركته صارت أضعف","مشي وتوازن وخوف من السقوط","العلاج الطبيعي المنزلي","أخصائي علاج طبيعي يصمم الجلسات على قوة الحالة في كل يوم، بأجهزة وتمارين توازن ومشي وتقوية داخل البيت — هدفها يقل خطر السقوط ويزيد الاعتماد على النفس.",["جلسات بالبيت","توازن ومشي","تقوية تدريجية","بعد الإصابات"]],
["baby","عندنا مولود جديد","عناية بالمولود ودعم للأم","رعاية الأم والمولود","الأسابيع الأولى بأيدٍ خبيرة: عناية متخصصة بالمولود ونومه ورضاعته، ودعم كامل للأم وهي تتعافى بعد الولادة، عشان تنام الأسرة كلها مطمئنة.",["عناية بالمولود","دعم الرضاعة","تعافي الأم","نوم آمن"]],
["lab","تحاليل من غير مشوار","سحب عينات وأشعة بالبيت","التحاليل والفحوصات المنزلية","نسحب العينات في المجلس أو غرفة المريض بتعقيم كامل ويد خفيفة، ونصور الأشعة بأجهزة متنقلة للحالات اللي يصعب نقلها — والنتائج تصل للعائلة وللطبيب المتابع.",["سحب عينات","أشعة متنقلة","نتائج للطبيب","تعقيم كامل"]]];
$("need").innerHTML=NEEDS.map(function(n,i){return '<button type="button" data-i="'+i+'"><span class="ic">'+IC[n[0]]+'</span><b>'+n[1]+'</b><small>'+n[2]+'</small></button>'}).join("");
function pickService(s,go){$("fService").value=s;if(go){toast("تم اختيار: "+s);$("book").scrollIntoView({behavior:"smooth"})}}
$("need").addEventListener("click",function(e){
 var b=e.target.closest("button");if(!b)return;
 document.querySelectorAll("#need button").forEach(function(x){x.classList.toggle("on",x===b)});
 var n=NEEDS[+b.dataset.i];
 $("answer").innerHTML='<h3>الخدمة الأنسب: '+n[3]+'</h3><p>'+n[4]+'</p><div class="tags">'+n[5].map(function(t){return "<span>"+t+"</span>"}).join("")+'</div><button class="btn wa" id="ansBtn" style="border:0">احجز «'+n[3]+'» مع مندوبي</button>';
 $("answer").classList.add("show");
 $("ansBtn").addEventListener("click",function(){pickService(n[3],true)});
});
var cur="الكل";
function renderSvc(){
 $("chips").innerHTML=CATS.map(function(c){return '<button class="'+(c===cur?"on":"")+'" data-c="'+c+'">'+c+"</button>"}).join("");
 $("sgrid").innerHTML=SERVICES.map(function(s,i){
  if(cur!=="الكل"&&s[0]!==cur)return "";
  return '<article class="svc"><div class="top"><span class="no num">'+String(i+1).padStart(2,"0")+' / 17</span><span class="cat">'+s[0]+'</span></div><h3>'+s[1]+'</h3><p>'+s[2]+'</p><button data-s="'+s[1]+'">اختر هذه الخدمة للحجز ←</button></article>';
 }).join("");
}
$("chips").addEventListener("click",function(e){var b=e.target.closest("button");if(b){cur=b.dataset.c;renderSvc()}});
$("sgrid").addEventListener("click",function(e){var b=e.target.closest("button[data-s]");if(b)pickService(b.dataset.s,true)});
renderSvc();
var PIN='<svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a7 7 0 0 0-7 7c0 5.2 7 13 7 13s7-7.8 7-13a7 7 0 0 0-7-7zm0 9.5A2.5 2.5 0 1 1 12 6.5a2.5 2.5 0 0 1 0 5z"/></svg>';
function renderAreas(sel){$("areasList").innerHTML=AREAS.map(function(a){return '<button type="button" class="'+(a===sel?"on":"")+'" data-a="'+a+'">'+PIN+a+"</button>"}).join("")}
$("areasList").addEventListener("click",function(e){var b=e.target.closest("button");if(!b)return;$("fArea").value=b.dataset.a;renderAreas(b.dataset.a);toast(b.dataset.a+" — نغطّيها، اخترناها لك في الحجز")});
var FAQ=<?= json_encode(array_map(fn($f) => [$f['q'], $f['a']], array_slice($data['faq'], 0, 6)), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
function esc(t){return String(t).replace(/[&<>"']/g,function(c){return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]})}
$("faqList").innerHTML=FAQ.map(function(f,i){return "<details"+(i===0?" open":"")+"><summary>"+esc(f[0])+"</summary><p>"+esc(f[1])+"</p></details>"}).join("");
$("fService").innerHTML=SERVICES.map(function(s){return "<option>"+s[1]+"</option>"}).join("");
$("fArea").innerHTML=AREAS.map(function(a){return "<option>"+a+"</option>"}).join("");
$("fService").value="رعاية كبار السن";renderAreas($("fArea").value);
$("fArea").addEventListener("change",function(){renderAreas($("fArea").value)});
$("form").addEventListener("submit",function(e){
 e.preventDefault();
 var lines=["السلام عليكم، أرغب في حجز خدمة رعاية منزلية من مركز أفنان الفائقة."];
 if($("fName").value.trim())lines.push("الاسم: "+$("fName").value.trim());
 lines.push("الرعاية لـ: "+$("fFor").value,"الخدمة: "+$("fService").value,"المنطقة: "+$("fArea").value,"مدة الاشتراك: "+$("fProg").value,"تفضيل الفريق: "+$("fTeam").value,"البداية: "+$("fWhen").value);
 if($("fNote").value.trim())lines.push("نبذة عن الحالة: "+$("fNote").value.trim());
 window.open(waLink(lines.join("\n")),"_blank");
 toast("فتحنا لك واتساب برسالة الحجز جاهزة");
});
(function(){
 var c=$("ecg"),x=c.getContext("2d"),t=0,reduce=matchMedia("(prefers-reduced-motion: reduce)").matches;
 function size(){c.width=c.clientWidth*2;c.height=c.clientHeight*2}
 size();addEventListener("resize",size);
 function wave(p){p=p%1;
  if(p<.12)return Math.sin(p/.12*Math.PI)*.12;
  if(p<.17)return 0;
  if(p<.20)return -(p-.17)/.03*.18;
  if(p<.24)return -.18+(p-.20)/.04*1.18;
  if(p<.28)return 1-(p-.24)/.04*1.25;
  if(p<.32)return -.25+(p-.28)/.04*.25;
  if(p<.42)return 0;
  if(p<.58)return Math.sin((p-.42)/.16*Math.PI)*.22;
  return 0}
 function draw(){
  var w=c.width,h=c.height;x.clearRect(0,0,w,h);
  x.strokeStyle="rgba(255,255,255,.07)";x.lineWidth=1;
  for(var i=0;i<w;i+=36){x.beginPath();x.moveTo(i,0);x.lineTo(i,h);x.stroke()}
  x.strokeStyle="#0bb457";x.lineWidth=3.4;x.lineJoin="round";x.shadowColor="rgba(11,180,87,.8)";x.shadowBlur=12;
  x.beginPath();
  for(var px=0;px<=w;px+=3){var y=h*.62-wave(px/430+t)*h*.46;px===0?x.moveTo(px,y):x.lineTo(px,y)}
  x.stroke();x.shadowBlur=0;
  if(!reduce){t+=.006;requestAnimationFrame(draw)}
 }
 draw();
 if(!reduce)setInterval(function(){$("bpm").textContent=70+Math.round(Math.random()*5)},2400);
})();
</script>
<script src="/js/gsap.min.js" defer></script>
<script src="/js/ScrollTrigger.min.js" defer></script>
<script src="/js/afnan-motion.js?v=<?= @filemtime(__DIR__ . '/../js/afnan-motion.js') ?>" defer></script>
<script>document.addEventListener("DOMContentLoaded",function(){var A=window.AfnanMotion;if(A&&A.ok)A.auto({"cards": ".svc, .step, .repcard"})});</script>
<?= $track ?>
</body>
</html>
