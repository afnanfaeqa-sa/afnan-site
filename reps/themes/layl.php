<?php
/*
 * Theme «layl» — Mahmoud's own landing page for ads (Dec 2026): deep navy night, one page, one goal (WhatsApp / call).
 * Focus: resident home nursing and elderly care. Signature: the request card writes the WhatsApp message in front of the visitor.
 * Rep-site rules: number, code and pixels come from reps.json, every message ends with the site code, noindex, no person's name,
 * claims are the ones already used on the center's own ad pages.
 */
if (!isset($rep, $data, $I, $wa, $tel, $shown)) { http_response_code(404); exit; }
if ($page !== 'home') { header('Location: ' . $u('/'), true, 302); exit; }
$pic = fn(string $n, string $alt, string $sizes): string => '<img src="/img/nurse/' . $n . '-800.webp" srcset="/img/nurse/' . $n . '-800.webp 800w, /img/nurse/' . $n . '.webp 1536w" sizes="' . $sizes . '" width="1536" height="1024" alt="' . e($alt) . '" loading="lazy" decoding="async">';
$go = fn(string $txt, string $cls = 'btn wa'): string => '<a class="' . $cls . '" href="' . e($wa) . '" target="_blank" rel="noopener">' . $I['wa'] . '<span>' . e($txt) . '</span></a>';
$faq = [
    ['كم مدة الاشتراك؟', 'الاشتراك شهري أو سنوي، وتقدرون تبدؤون بشهر واحد وتجددون حسب الحاجة. ما عندنا زيارات منفردة.'],
    ['هل السعر يشمل راتب الممرضة؟', 'نعم، السعر شامل. راتب الممرضة على المركز، وأنتم تدفعون قيمة العقد فقط.'],
    ['هل فيه فترة تجربة؟', 'نعم، فيه تجربة 24 ساعة بعد وصول الممرضة قبل اعتماد العقد.'],
    ['أقدر أختار الممرضة؟', 'نعم، نرسل لكم السير الذاتية المناسبة لحالة مريضكم وتختارون منها، وتقدرون تحددون ممرض أو ممرضة.'],
    ['متى تبدأ الرعاية؟', 'خلال 24 ساعة من التعاقد في أغلب الحالات، داخل الرياض وخارجها.'],
    ['كيف أدفع؟', 'مدى وفيزا وآبل باي وSTC Pay، والتقسيط عبر تابي وتمارا.'],
];
$cities = ['الرياض', 'جدة', 'مكة المكرمة', 'المدينة المنورة', 'الدمام', 'الخبر', 'الأحساء', 'الطائف', 'القصيم', 'أبها', 'تبوك', 'حائل', 'جازان', 'نجران', 'مدينة أخرى'];
?><!doctype html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="robots" content="noindex, nofollow">
<meta name="theme-color" content="#071a3d">
<title>ممرضة مقيمة في المنزل باشتراك شهري أو سنوي | <?= e(BRAND) ?></title>
<meta name="description" content="تمريض منزلي ورعاية كبار السن: ممرضة أو ممرض مرخّص يقيم مع المريض، باشتراك شهري أو سنوي شامل الراتب، في جميع مناطق المملكة.">
<link rel="icon" href="/img/mark.png">
<link rel="preload" as="font" type="font/woff2" href="/fonts/thmanyah/thmanyah-sans-Bold.woff2" crossorigin>
<style>
@font-face{font-family:Thmanyah;src:url(/fonts/thmanyah/thmanyah-sans-Regular.woff2) format("woff2");font-weight:400;font-display:swap}
@font-face{font-family:Thmanyah;src:url(/fonts/thmanyah/thmanyah-sans-Medium.woff2) format("woff2");font-weight:500;font-display:swap}
@font-face{font-family:Thmanyah;src:url(/fonts/thmanyah/thmanyah-sans-Bold.woff2) format("woff2");font-weight:700;font-display:swap}
:root{--night:#071a3d;--navy:#0d2856;--blue:#1c4586;--lamp:#f3c98b;--paper:#fbf8f3;--sand:#f1ebe0;--ink:#13233f;--mut:#54627a;--line:#e3dccf;--wa:#178a4a;--wa2:#127540;
--gx:max(5vw,18px);--e:cubic-bezier(.22,1,.36,1)}
*,*::before,*::after{box-sizing:border-box;min-width:0}
html{scroll-behavior:smooth;-webkit-text-size-adjust:100%}
body{margin:0;background:var(--paper);color:var(--ink);font:400 17px/1.8 Thmanyah,Tahoma,sans-serif;overflow-x:clip}
h1,h2,h3,p,ul,ol,figure{margin:0;padding:0}ul,ol{list-style:none}
h1,h2,h3{font-weight:700;line-height:1.4;text-wrap:balance}p{text-wrap:pretty}
img{display:block;max-width:100%;height:auto}a{color:inherit;text-decoration:none}
button,select{font:inherit;color:inherit}
svg{width:22px;height:22px;flex:none}
:focus-visible{outline:3px solid var(--lamp);outline-offset:3px;border-radius:8px}
.w{max-width:1200px;margin-inline:auto;padding-inline:var(--gx)}
.btn{display:inline-flex;align-items:center;justify-content:center;gap:10px;min-height:56px;padding:0 26px;border-radius:14px;font-weight:700;font-size:17px;transition:background .18s,transform .18s var(--e)}
.btn:active{transform:scale(.98)}
.wa{background:var(--wa);color:#fff}.wa:hover{background:var(--wa2)}
.ln{border:1.5px solid rgba(255,255,255,.34);color:#fff}.ln:hover{background:rgba(255,255,255,.09)}

/* night: the hero is the lamp-lit room itself */
.hero{position:relative;background:var(--night);color:#fff;overflow:hidden}
.hero picture{position:absolute;inset:0 auto 0 0;width:66%}
.hero picture img{width:100%;height:100%;object-fit:cover;object-position:left 30%}
.hero picture::after{content:"";position:absolute;inset:0;background:linear-gradient(270deg,var(--night) 0,rgba(7,26,61,.55) 20%,rgba(7,26,61,0) 42%),linear-gradient(0deg,var(--night) 0,rgba(7,26,61,0) 30%)}
.hero>.w{position:relative;z-index:2}
.top{display:flex;align-items:center;justify-content:space-between;gap:14px;padding-block:18px}
.logo{display:flex;align-items:center;gap:12px}
.logo i{display:grid;place-items:center;width:52px;height:52px;border-radius:14px;background:#fff}.logo i img{width:40px}
.logo b{display:block;font-size:17px;line-height:1.35}.logo small{display:block;font-size:13px;line-height:1.4;color:rgba(255,255,255,.76)}
.top .t{display:inline-flex;align-items:center;gap:9px;min-height:46px;padding:0 16px;border-radius:12px;background:rgba(255,255,255,.12);font-weight:700;white-space:nowrap}
.top .t svg{width:18px;height:18px;color:var(--lamp)}
.say{max-width:500px;padding-block:clamp(48px,8vw,104px) clamp(96px,11vw,150px)}
.say h1{font-size:clamp(35px,4.7vw,60px);line-height:1.32}
.say h1 em{display:block;font-style:normal;color:var(--lamp)}
.say p{margin-top:16px;font-size:clamp(17px,1.5vw,19.5px);color:rgba(255,255,255,.88);max-width:30em}
.acts{display:flex;flex-wrap:wrap;gap:12px;margin-top:28px}
.say small{display:block;margin-top:14px;font-size:14.5px;color:rgba(255,255,255,.74)}

/* request card: choices on one side, the message being written on the other */
.ask{position:relative;z-index:3;margin-top:-72px}
.card{display:grid;grid-template-columns:1.25fr .9fr;background:#fff;border-radius:26px;overflow:hidden;box-shadow:0 26px 60px -34px rgba(7,26,61,.5)}
.pickers{padding:clamp(22px,3vw,38px)}
.card h2{font-size:clamp(23px,2.3vw,30px);color:var(--navy)}
.card .sub{color:var(--mut);font-size:16px;margin-top:4px}
fieldset{border:0;margin:22px 0 0;padding:0}legend,.lab{display:block;padding:0;margin-bottom:9px;font-weight:700;font-size:16px;color:var(--navy)}
.opts{display:flex;flex-wrap:wrap;gap:8px}
.opts button{min-height:46px;padding:0 17px;border-radius:12px;border:1.5px solid var(--line);background:#fff;font-weight:500;font-size:16px;cursor:pointer;transition:background .16s,border-color .16s,color .16s}
.opts button:hover{border-color:var(--blue)}
.opts button[aria-pressed=true]{background:var(--navy);border-color:var(--navy);color:#fff}
.two{display:grid;grid-template-columns:1.2fr 1fr;gap:18px;margin-top:22px}.two fieldset{margin:0}
select{width:100%;min-height:46px;padding:0 14px;border:1.5px solid var(--line);border-radius:12px;background:#fff;font-size:16px}
.chat{display:flex;flex-direction:column;padding:clamp(22px,3vw,34px);background:var(--sand)}
.chat .lab{margin-bottom:12px}
.bub{align-self:stretch;background:#dcf5d3;color:#12301d;border-radius:18px 4px 18px 18px;padding:14px 18px;font-size:16.5px;line-height:1.85;white-space:pre-line;min-height:182px}
.chat .btn{margin-top:auto}.chat p{margin:14px 0 18px;font-size:14.5px;color:var(--mut)}

.sec{padding-block:clamp(60px,8vw,108px)}
.sh{max-width:640px;margin-bottom:clamp(26px,3.4vw,44px)}
.sh h2{font-size:clamp(28px,3.3vw,42px);color:var(--navy)}.sh p{margin-top:8px;color:var(--mut);font-size:17.5px}
/* the terms families ask about first */
.terms{display:grid;grid-template-columns:repeat(4,1fr);margin-top:clamp(40px,5vw,64px)}
.terms li{padding:4px 24px;border-inline-start:1px solid var(--line)}.terms li:first-child{border:0;padding-inline-start:0}
.terms b{display:block;font-size:clamp(20px,1.9vw,25px);line-height:1.45;color:var(--navy)}.terms span{color:var(--mut);font-size:16px;line-height:1.65;display:block;margin-top:2px}

.svc{display:grid;grid-template-columns:1.02fr 1fr;gap:clamp(26px,5vw,76px);align-items:center}
.svc+.svc{margin-top:clamp(52px,7vw,96px)}.svc:nth-of-type(even) figure{order:2}
.svc figure{border-radius:24px;overflow:hidden}.svc img{width:100%;aspect-ratio:5/4;object-fit:cover;object-position:22% 40%}
.svc h3{font-size:clamp(25px,2.6vw,34px);color:var(--navy)}.svc p{color:var(--mut);margin-top:8px}
.svc ul{margin:20px 0 26px;display:grid;grid-template-columns:1fr 1fr;gap:0 26px}
.svc li{display:flex;gap:10px;align-items:flex-start;padding:10px 0;border-bottom:1px solid var(--line);font-weight:500;line-height:1.6}
.svc li svg{width:20px;height:20px;margin-top:4px;color:var(--wa)}
.svc .btn{background:var(--navy);color:#fff}.svc .btn:hover{background:var(--blue)}

.path{background:var(--night);color:#fff}
.path .sh h2{color:#fff}.path .sh p{color:rgba(255,255,255,.76)}
.path ol{display:grid;grid-template-columns:repeat(3,1fr);gap:clamp(24px,4vw,56px);counter-reset:n}
.path li{counter-increment:n;border-top:2px solid rgba(255,255,255,.2);padding-top:20px;position:relative}
.path li::before{content:"";position:absolute;top:-2px;inset-inline-start:0;width:64px;height:2px;background:var(--lamp)}
.path h3{font-size:22px}.path h3::before{content:counter(n) "  ";color:var(--lamp)}
.path li p{margin-top:6px;color:rgba(255,255,255,.8)}

.qa{max-width:820px}
.qa details{border-bottom:1px solid var(--line)}
.qa summary{list-style:none;cursor:pointer;display:flex;align-items:center;justify-content:space-between;gap:16px;min-height:66px;font-weight:700;font-size:18px;color:var(--navy)}
.qa summary::-webkit-details-marker{display:none}
.qa summary::after{content:"";flex:none;width:10px;height:10px;border:solid var(--blue);border-width:0 2px 2px 0;transform:rotate(45deg) translate(-3px,-3px);transition:transform .2s var(--e)}
.qa [open] summary::after{transform:rotate(225deg)}
.qa p{padding:0 0 22px;color:var(--mut);max-width:40em}

.end{background:var(--navy);color:#fff}
.end .w{display:flex;align-items:center;justify-content:space-between;gap:30px;flex-wrap:wrap;padding-block:clamp(44px,5.5vw,72px)}
.end h2{font-size:clamp(27px,3vw,40px)}.end p{color:rgba(255,255,255,.82);margin-top:4px}.end .acts{margin-top:0}
footer{padding-block:34px calc(34px + env(safe-area-inset-bottom,0px));font-size:15px;color:var(--mut)}
.f{display:flex;align-items:center;justify-content:space-between;gap:22px 34px;flex-wrap:wrap}
.f .lg{display:flex;align-items:center;gap:26px}.f .lg img:first-child{width:74px}.f .lg img:last-child{width:112px}
.pay{display:flex;flex-wrap:wrap;gap:8px}.pay li{display:grid;place-items:center;width:62px;height:40px;border:1px solid var(--line);border-radius:10px;background:#fff}.pay img{max-width:44px;max-height:22px;width:auto}
.cp{margin-top:22px;padding-top:18px;border-top:1px solid var(--line)}

.bar{display:none}
@media (max-width:860px){
  body{padding-bottom:calc(76px + env(safe-area-inset-bottom,0px))}
  .hero picture{position:relative;display:block;inset:auto;width:auto;height:min(92vw,46svh)}
  .hero picture img{object-position:44% 20%}
  .hero picture::after{content:"";position:absolute;inset:0;background:linear-gradient(180deg,rgba(7,26,61,0) 62%,var(--night) 100%)}
  .top{padding-block:calc(12px + env(safe-area-inset-top,0px)) 12px}
  .say{padding-block:4px 104px;max-width:none}.say .btn{flex:1 1 auto}
  .card,.two,.svc,.path ol{grid-template-columns:1fr}
  .svc:nth-of-type(even) figure{order:0}
  .terms{grid-template-columns:1fr 1fr;gap:26px 0}.terms li:nth-child(odd){border:0;padding-inline-start:0}.terms li{padding-inline:18px 8px}
  .bub{min-height:0}
  .pay{display:grid;grid-template-columns:repeat(6,1fr);gap:6px;width:100%}.pay li{width:auto}.pay img{max-width:80%}
  .end .acts,.end .btn{width:100%}
  .bar{position:fixed;inset:auto 0 0;z-index:50;display:flex;gap:10px;padding:10px var(--gx) calc(10px + env(safe-area-inset-bottom,0px));background:#fff;box-shadow:0 -1px 0 var(--line);transform:translateY(110%);visibility:hidden;transition:transform .32s var(--e),visibility .32s}
  .bar.on{transform:none;visibility:visible}.bar .btn{min-height:54px;flex:1}.bar .c{flex:0 0 58px;padding:0;background:var(--navy);color:#fff}
}
@media (max-width:480px){.logo small{white-space:nowrap;font-size:12px}.logo{gap:9px}.top{gap:8px}.top .t{gap:7px}.top .t bdi{letter-spacing:0}.svc ul{grid-template-columns:1fr}.opts button{flex:1 1 auto}.logo b{font-size:15.5px}.logo i{width:46px;height:46px}.top .t bdi{font-size:15px}.top .t{padding:0 12px}}
@media (prefers-reduced-motion:reduce){*{transition:none!important;scroll-behavior:auto!important}}
</style>
<?= $px ?>
</head>
<body>
<main>
<section class="hero">
  <div class="w head"><header class="top">
    <span class="logo"><i><img src="/img/mark.png" alt="" width="40" height="35"></i><span><b><?= e(BRAND) ?></b><small>للخدمات الطبية المنزلية</small></span></span>
    <a class="t" href="<?= e($tel) ?>" aria-label="اتصل بنا"><?= $I['tel'] ?><bdi dir="ltr"><?= e($shown) ?></bdi></a>
  </header></div>
  <picture><source media="(max-width:860px)" srcset="/img/nurse/night-m.webp"><img src="/img/nurse/night.webp" width="1536" height="1024" alt="ممرضة مقيمة تعتني بسيدة مسنّة في غرفتها مساءً" fetchpriority="high"></picture>
  <div class="w"><div class="say">
    <h1>ممرضة مقيمة مع أهلك <em>ليل ونهار</em></h1>
    <p>تمريض منزلي ورعاية كبار السن بكادر مرخّص يقيم مع المريض في بيته، باشتراك شهري أو سنوي شامل راتب الممرضة.</p>
    <div class="acts"><?= $go('اطلب على واتساب') ?><a class="btn ln" href="<?= e($tel) ?>"><?= $I['tel'] ?><span>اتصل الآن</span></a></div>
    <small>نرد على مدار الساعة، ونخدم جميع مناطق المملكة</small>
  </div></div>
</section>

<section class="ask" id="ask"><div class="w">
  <div class="card">
    <div class="pickers">
      <h2>قل لنا عن الحالة، ونكتب لك الرسالة</h2>
      <p class="sub">اختياراتك تنكتب مباشرة في رسالة واتساب جاهزة للإرسال</p>
      <fieldset><legend>الرعاية لمين؟</legend><div class="opts" data-k="who"><button type="button">أبوي</button><button type="button">أمي</button><button type="button">زوجي أو زوجتي</button><button type="button">لي أنا</button><button type="button">شخص ثاني</button></div></fieldset>
      <fieldset><legend>وش يحتاج؟</legend><div class="opts" data-k="need"><button type="button">رعاية كبير سن</button><button type="button">متابعة بعد عملية</button><button type="button">جروح أو قسطرة</button><button type="button">حقن ومغذيات</button><button type="button">مرافقة يومية</button></div></fieldset>
      <div class="two"><fieldset><legend>المدة</legend><div class="opts" data-k="dur"><button type="button">شهري</button><button type="button">سنوي</button><button type="button">مو متأكد</button></div></fieldset>
      <div><label class="lab" for="city">المدينة</label><select id="city"><option value="">اختر المدينة</option><?php foreach ($cities as $c) echo '<option>' . e($c) . '</option>'; ?></select></div></div>
    </div>
    <div class="chat">
      <span class="lab">رسالتك</span>
      <div class="bub" id="bub" aria-live="polite"><?= e($waBase) ?></div>
      <p>ما نطلب أي بيانات هنا، وتقدر تعدّل الرسالة قبل الإرسال.</p>
      <a class="btn wa" id="send" data-quiz-send href="<?= e($wa) ?>" target="_blank" rel="noopener"><?= $I['wa'] ?><span>أرسلها على واتساب</span></a>
    </div>
  </div>
  <ul class="terms">
    <li><b>شامل الراتب</b><span>راتب الممرضة على المركز، وتدفعون قيمة العقد فقط</span></li>
    <li><b>تجربة 24 ساعة</b><span>بعد وصول الممرضة وقبل اعتماد العقد</span></li>
    <li><b>تبدأ خلال 24 ساعة</b><span>من التعاقد في أغلب الحالات</span></li>
    <li><b>تابي وتمارا</b><span>التقسيط متاح مع مدى وفيزا وآبل باي</span></li>
  </ul>
</div></section>

<section class="sec"><div class="w">
  <div class="sh"><h2>وش تسوي الممرضة في البيت؟</h2><p>ممرض أو ممرضة حسب طلبكم، من كادر يضم أكثر من <?= $staff ?> من الكوادر الصحية المرخّصة.</p></div>
  <div class="svc">
    <figure><?= $pic('pressure', 'ممرض يقيس ضغط الدم لكبير سن في سريره بالمنزل', '(max-width:860px) 92vw, 580px') ?></figure>
    <div><h3>التمريض المنزلي</h3><p>بعد المستشفى أو العمليات، وللحالات التي تحتاج متابعة تمريضية يومية.</p>
      <ul><?php foreach (['تنظيم الأدوية ومواعيدها', 'قياس الضغط والسكر والحرارة', 'تغيير الضمادات والعناية بالجروح', 'العناية بالقسطرة عند الحاجة', 'الحقن والمغذيات حسب تعليمات الطبيب', 'تقارير للأسرة عن الحالة'] as $t) echo '<li>' . $I['check'] . '<span>' . e($t) . '</span></li>'; ?></ul>
      <a class="btn" href="#ask" data-pick="متابعة بعد عملية">اطلب ممرضة</a></div>
  </div>
  <div class="svc">
    <figure><?= $pic('walk', 'ممرضة تساعد سيدة مسنّة على المشي في منزلها', '(max-width:860px) 92vw, 580px') ?></figure>
    <div><h3>رعاية كبار السن</h3><p>لوالديك في بيتهم، مع شخص مدرّب موجود طول الوقت.</p>
      <ul><?php foreach (['المساعدة في الحركة واللبس', 'النظافة الشخصية والوجبات', 'مشي آمن والوقاية من السقوط', 'متابعة الأدوية بدون نسيان', 'قياس الضغط والسكر بشكل دوري', 'رفقة تخفف الوحدة'] as $t) echo '<li>' . $I['check'] . '<span>' . e($t) . '</span></li>'; ?></ul>
      <a class="btn" href="#ask" data-pick="رعاية كبير سن">اطلب رعاية لوالديك</a></div>
  </div>
</div></section>

<section class="sec path"><div class="w">
  <div class="sh"><h2>من الرسالة إلى وصول الممرضة</h2></div>
  <ol>
    <li><h3>راسلنا على واتساب</h3><p>اذكر حالة المريض ومدينتك، ونرد عليك مباشرة.</p></li>
    <li><h3>اختر الممرضة</h3><p>نعبّي معك ملف الحالة، ونرسل لك السير الذاتية المناسبة.</p></li>
    <li><h3>تبدأ الرعاية</h3><p>تصل الممرضة خلال 24 ساعة من التعاقد، مع تجربة 24 ساعة.</p></li>
  </ol>
</div></section>

<section class="sec"><div class="w">
  <div class="sh"><h2>قبل ما تراسلنا</h2></div>
  <div class="qa"><?php foreach ($faq as $i => [$a, $b]) echo '<details' . ($i ? '' : ' open') . '><summary>' . e($a) . '</summary><p>' . e($b) . '</p></details>'; ?></div>
</div></section>

<section class="end"><div class="w"><div><h2>رعايتهم في راحة بيتهم</h2><p>راسلنا الآن، ونرتّب لك الممرضة المناسبة.</p></div>
  <div class="acts"><?= $go('اطلب على واتساب') ?><a class="btn ln" href="<?= e($tel) ?>"><?= $I['tel'] ?><bdi dir="ltr"><?= e($shown) ?></bdi></a></div></div></section>
</main>
<footer><div class="w">
  <div class="f"><div class="lg"><img src="/img/logo.png" alt="شعار <?= e(BRAND) ?>" loading="lazy"><img src="/img/vision.png" alt="رؤية المملكة 2030" loading="lazy"></div>
  <ul class="pay" aria-label="طرق الدفع"><?php foreach (['mada' => 'مدى', 'visa' => 'Visa', 'applepay' => 'Apple Pay', 'stcpay' => 'STC Pay', 'tabby' => 'تابي', 'tamara' => 'تمارا'] as $f => $alt) echo '<li><img src="/img/pay/' . $f . '.png" alt="' . e($alt) . '" loading="lazy"></li>'; ?></ul></div>
  <p class="cp">© <?= date('Y') ?> <?= e(BRAND) ?> للخدمات الطبية المنزلية. منشأة مرخّصة من وزارة الصحة.</p>
</div></footer>
<div class="bar" id="bar"><?= $go('اطلب على واتساب') ?><a class="btn c" href="<?= e($tel) ?>" aria-label="اتصل بنا"><?= $I['tel'] ?></a></div>
<script>
(function(){
  var PHONE=<?= json_encode((string) $rep['phone']) ?>,CODE=<?= json_encode((string) $rep['code']) ?>,BASE=<?= json_encode($waBase, JSON_UNESCAPED_UNICODE) ?>;
  var a={who:"",need:"",dur:""},bub=document.getElementById("bub"),send=document.getElementById("send"),city=document.getElementById("city"),bar=document.getElementById("bar");
  function upd(){var l=[BASE];if(a.who)l.push("الرعاية لـ: "+a.who.replace(/^لي أنا$/,"أنا"));if(a.need)l.push("الاحتياج: "+a.need);if(a.dur)l.push("المدة: "+a.dur);if(city.value)l.push("المدينة: "+city.value);
    bub.textContent=l.join("\n");send.href="https://wa.me/"+PHONE+"?text="+encodeURIComponent(l.join("\n")+"\n("+CODE+")")}
  function press(b){var g=b.parentNode,on=b.getAttribute("aria-pressed")==="true";[].forEach.call(g.children,function(x){x.setAttribute("aria-pressed",x===b&&!on)});a[g.dataset.k]=on?"":b.textContent;upd()}
  document.querySelectorAll(".opts button").forEach(function(b){b.setAttribute("aria-pressed","false");b.addEventListener("click",function(){press(b)})});
  city.addEventListener("change",upd);
  document.querySelectorAll("[data-pick]").forEach(function(l){l.addEventListener("click",function(){document.querySelectorAll('[data-k="need"] button').forEach(function(b){if(b.textContent===l.dataset.pick&&b.getAttribute("aria-pressed")!=="true")press(b)})})});
  /* phone bar: shows after the first button is gone, hides while the request card has its own */
  if("IntersectionObserver" in window){var s={},io=new IntersectionObserver(function(es){es.forEach(function(e){s[e.target.id||"h"]=e.isIntersecting||(!e.target.id&&e.boundingClientRect.top>0)});bar.classList.toggle("on",!s.h&&!s.send)});io.observe(document.querySelector(".say .acts"));io.observe(send)}else bar.classList.add("on");
})();
</script>
<?= $track ?>
</body>
</html>
