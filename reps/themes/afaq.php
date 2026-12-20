<?php
/*
 * Theme «آفاق» (care14) — Mahmoud's own one-page design (afnan_care14_website.zip, 19 Dec 2026), adapted to the rep-site rules:
 * the rep's number only (hero, booking box, contact, footer, float), every WhatsApp text ends with the site code, noindex, the rep's
 * pixels, no Vision 2030 logo, no centre-wide numbers, 18-number list, handle or main-site link; "book a visit" wording became
 * "request care" (subscriptions only); FAQ comes from data.json (or the rep's dashboard).
 */
if (!isset($rep, $data, $I)) { http_response_code(404); exit; }
if ($page !== 'home') { header('Location: ' . $u('/'), true, 302); exit; }
$v = (string) @filemtime(__DIR__ . '/afaq.css');
?><!doctype html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="robots" content="noindex, nofollow">
<link rel="icon" href="/img/mark.png">
<title><?= e(BRAND) ?> | رعاية طبية متكاملة في بيت أهلك</title>
<meta name="description" content="<?= e(BRAND) ?> للخدمات الطبية المنزلية: تمريض منزلي، رعاية كبار سن، علاج طبيعي، تحاليل وأشعة في البيت، باشتراك من شهر حتى سنة، في جميع مناطق المملكة.">
<link rel="preload" href="/fonts/thmanyah/thmanyah-sans-Black.woff2" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="/fonts/thmanyah/thmanyah-sans-Regular.woff2" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="/themes/afaq.css?v=<?= e($v) ?>">
<?= $px ?>
</head>
<body>
<header><div class="wrap nav">
 <a class="brand" href="#top"><img src="/img/d14/logo.png" alt="شعار مركز أفنان الفائقة"><span><b>أفنان الفائقة</b><span>للخدمات الطبية المنزلية</span></span></a>
 <nav class="links"><a class="on" href="#top">الرئيسية</a><a href="#about">من نحن</a><a href="#services">الخدمات</a><a href="#areas">التغطية</a><a href="#faq">الأسئلة</a><a href="#contact">تواصل معنا</a></nav>
 <img class="vision" src="/img/vision.png" alt="رؤية السعودية 2030"><a class="btn" href="#book">اطلب الرعاية <span class="arr">←</span></a>
</div></header>
<main id="top">
<section class="hero"><div class="wrap hero-grid">
 <div>
  <span class="badge"><svg viewBox="0 0 34 16"><polyline points="0,8 8,8 11,2 15,14 18,8 34,8"/></svg> رعاية أفضل… وغدٌ أكثر طمأنينة</span>
  <h1>رعاية طبية<br><span class="g">متكاملة<svg viewBox="0 0 200 10" preserveAspectRatio="none"><path d="M3 7 Q 60 1 105 5 T 197 4"/></svg></span> في بيت أهلك</h1>
  <p class="hero-sub">مركز <b>أفنان الفائقة للخدمات الطبية</b> — فريق طبي وتمريضي مرخّص يصل إلى منزلك أينما كنت في المملكة، على مدار الساعة، بخطة رعاية ثابتة ووجهٍ يعرف أهلك بالاسم.</p>
  <div class="hero-cta">
   <a class="btn" href="#services">استكشف خدماتنا <span class="arr">←</span></a>
   <a class="play" id="heroWa" href="<?= e($wa) ?>" target="_blank" rel="noopener"><i><svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm5.2 14.2c-.2.6-1.3 1.2-1.8 1.2-.5.1-1 .2-3.4-.7-2.9-1.2-4.7-4.1-4.9-4.3-.1-.2-1.1-1.5-1.1-2.9s.7-2 1-2.3c.2-.3.5-.3.7-.3h.5c.2 0 .4 0 .6.5l.9 2.1c.1.2.1.4 0 .6l-.4.6-.4.5c-.1.1-.3.3-.1.6.2.3.8 1.3 1.7 2.1 1.2 1.1 2.2 1.4 2.5 1.6.3.1.5.1.7-.1l1-1.2c.2-.3.4-.2.7-.1l2.1 1c.3.2.5.3.6.4 0 .1 0 .7-.2 1.2z"/></svg></i> كلّمنا واتساب</a>
  </div>
  <div class="trust"><div class="dots"><span style="background:#028E40">ط</span><span style="background:#01246F">ت</span><span style="background:#c69a4a">ع</span><span style="background:#3d7a9e">م</span></div><p><b style="color:var(--deep)">أطباء وممرضون وأخصائيون</b><br>منشأة مرخّصة من وزارة الصحة</p></div>
 </div>
 <div class="stage" id="stage">
  <div class="blob"></div><div class="ring"></div><div class="ring gold"></div><div class="ground"></div>
  <img class="nurse" src="/img/d14/nurse.webp" alt="ممرضة أفنان الفائقة بزي التمريض الكحلي وشعار المركز المطرز على الصدر">
  <div class="fcard fc1"><span class="ic"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="9" cy="8" r="3.2"/><path d="M3.5 19c.6-3 2.8-4.5 5.5-4.5S13.9 16 14.5 19M16 5.5a3.2 3.2 0 0 1 0 5.6M17.5 14.7c1.7.6 2.7 2 3 4.3"/></svg></span><div><b class="num">+250</b><span>كادر طبي وتمريضي</span></div></div>
  <div class="fcard fc3"><div><svg viewBox="0 0 74 26"><polyline points="0,13 14,13 19,4 25,22 30,13 46,13 51,6 56,20 60,13 74,13"/></svg><span>متابعة مؤشرات حيوية</span></div></div>
  <div class="fcard fc2"><span class="ic"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l7 3v5c0 4.6-3 8.4-7 10-4-1.6-7-5.4-7-10V6z"/><path d="M9 12l2.2 2.2L15.5 10"/></svg></span><div><b>مرخّصون ومعتمدون</b><span>من وزارة الصحة السعودية</span></div></div>
  <span class="plus p1">+</span><span class="plus p2">+</span>
  <p class="note">صحتهم أمانتنا…<br><em>وراحتهم أولويتنا</em></p>
 </div>
</div></section>

<section class="wrap" style="padding-top:44px"><div class="specs" id="specs"></div></section>

<section class="sec" id="about"><div class="wrap about-grid">
 <div class="about-photo reveal">
  <img src="/img/d14/about.webp" alt="ممرضة أفنان تقيس ضغط مسن سعودي في بيته وبجانبه ابنته">
  <div class="afloat"><span class="ic"><svg width="23" height="23" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 11l9-7 9 7"/><path d="M5.5 9.5V20h13V9.5"/><path d="M12 17.5s-2.6-1.6-2.6-3.3c0-.9.7-1.6 1.5-1.6.5 0 .9.2 1.1.6.2-.4.6-.6 1.1-.6.8 0 1.5.7 1.5 1.6 0 1.7-2.6 3.3-2.6 3.3z"/></svg></span><div><b>رعاية داخل البيت</b><span>أجهزة وفريق… من غير مشوار مستشفى</span></div></div>
 </div>
 <div class="reveal">
  <span class="kicker"><i></i> عن أفنان الفائقة</span>
  <h2 class="h2">مركز مرخّص…<br>لمستقبل <span class="g">أهدى وأصحّ</span> لأهلك</h2>
  <p class="lead">الأجهزة مهمة، بس اللي يسرّع التعافي فعلًا أبسط من كذا: نومة هادية في سريره، أكل بيته، وصوت أهله حوله. عشان كذا إحنا ما ننقل المريض إلى الرعاية… ننقل الرعاية له.</p>
  <ul class="checks">
   <li><i>✓</i><p><b>فريق ثابت يعرف الحالة بالاسم</b> — نفس الوجوه في كل زيارة، مو كل مرة شخص جديد.</p></li>
   <li><i>✓</i><p><b>اشتراك واضح من شهر إلى سنة</b> — خطة مكتوبة ومواعيد تعرفونها مسبقًا.</p></li>
   <li><i>✓</i><p><b>تقارير توصلك أول بأول</b> — مؤشرات وأدوية ونتائج تحاليل عند العائلة والطبيب المتابع.</p></li>
  </ul>
  <a class="btn navy" href="#book">ابدأ خطة الرعاية <span class="arr">←</span></a>
 </div>
</div>
<div class="wrap" style="margin-top:56px"><div class="stats reveal">
 <div class="stat"><span class="ic"><svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><circle cx="9" cy="8" r="3.2"/><path d="M3.5 19c.6-3 2.8-4.5 5.5-4.5S13.9 16 14.5 19M16 5.5a3.2 3.2 0 0 1 0 5.6M17.5 14.7c1.7.6 2.7 2 3 4.3"/></svg></span><div><b class="num">+<span data-count="250">250</span></b><span>كادر طبي وتمريضي</span></div></div>
 <div class="stat"><span class="ic"><svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20.5S4 15.5 4 9.8A4.6 4.6 0 0 1 12 6a4.6 4.6 0 0 1 8 3.8c0 5.7-8 10.7-8 10.7z"/><path d="M6 12h3l1.4-2.6L12.6 14l1.4-2h4"/></svg></span><div><b class="num"><span data-count="17">17</span></b><span>خدمة طبية منزلية</span></div></div>
 <div class="stat"><span class="ic"><svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M12 21s-7-5.6-7-11a7 7 0 0 1 14 0c0 5.4-7 11-7 11z"/><circle cx="12" cy="10" r="2.8"/></svg></span><div><b class="num"><span data-count="13">13</span></b><span>منطقة في المملكة</span></div></div>
 <div class="stat"><span class="ic"><svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3.5 2"/></svg></span><div><b class="num">24/7</b><span>على مدار الساعة</span></div></div>
</div></div></section>

<section class="wrap" style="padding-bottom:20px"><div class="why">
 <div class="reveal"><span class="kicker"><i></i> لماذا أفنان؟</span><h2 class="h2">ثقة تُبنى…<br><span class="g">وعافية تدوم</span></h2><p class="lead">نركّز على اللي يهم فعلًا: صحة أهلك. بخبرة طبية وعناية صادقة والتزام ما يتغيّر، إحنا جنبكم في كل خطوة.</p></div>
 <div class="why-items reveal" id="whyItems"></div>
</div></section>

<section class="sec" id="services"><div class="wrap">
 <span class="kicker"><i></i> خدماتنا</span>
 <h2 class="h2">17 خدمة… <span class="g">كلها توصل لباب البيت</span></h2>
 <p class="lead">من الطبيب المنزلي إلى الممرضة المقيمة والعلاج الطبيعي والتحاليل والأشعة — اختر التصنيف، واضغط «احجز هذه الخدمة» وتتعبّى في نموذج الحجز على طول.</p>
 <div class="cats" id="cats"></div>
 <div class="sgrid" id="sgrid"></div>
</div></section>

<section class="wrap" id="areas">
 <span class="kicker"><i></i> التغطية</span>
 <h2 class="h2">نوصلكم في <span class="g">13 منطقة</span></h2>
 <p class="lead">نرسل الممرضين والممرضات والكوادر الصحية إلى مختلف مناطق المملكة. اختر منطقتك وتتثبّت في طلب الحجز.</p>
 <div class="areas" id="areaChips"></div>
</section>

<section class="wrap" id="book">
 <div class="book">
  <div class="book-nurse"><div class="halo"></div><img src="/img/d14/nurse-cta.webp" alt="ممرضة أفنان تحمل حقيبة الزيارة المنزلية وترحّب بكم"></div>
  <div class="book-grid">
   <div>
    <h2>صحتهم…<br><span class="y">رسالتنا كل يوم</span></h2>
    <p class="sub">خطوة واحدة تفصلك عن راحة البال. عبّي النموذج ويوصلنا طلبك على واتساب جاهز، وفريقنا يتواصل معك لتأكيد التفاصيل.</p>
    <p class="sub" style="margin-top:18px;font-weight:700;color:#fff">اتصل بنا مباشرة<br><a class="num" href="<?= e($tel) ?>" style="font-size:26px;font-weight:900"><bdi dir="ltr"><?= e($shown) ?></bdi></a></p>
   </div>
   <form class="bform" id="bform">
    <label for="fService">الخدمة المطلوبة</label><select id="fService"></select>
    <div class="row"><div><label for="fArea">المنطقة</label><select id="fArea"></select></div>
    <div><label for="fDur">مدة الاشتراك</label><select id="fDur"><option>شهر واحد</option><option>3 أشهر</option><option>6 أشهر</option><option>سنة كاملة</option></select></div></div>
    <div class="row"><div><label for="fPref">تفضيل الكادر</label><select id="fPref"><option>ممرضة</option><option>ممرض</option><option>لا يوجد تفضيل</option></select></div>
    <div><label for="fName">الاسم (اختياري)</label><input id="fName" type="text" placeholder="اسمك الكريم" autocomplete="name"></div></div>
    <button class="btn" type="submit">أرسل الطلب واتساب</button>
   </form>
   <div></div>
  </div>
 </div>
</section>

<section class="sec" id="faq"><div class="wrap">
 <span class="kicker"><i></i> أسئلة تتكرر</span>
 <h2 class="h2">قبل ما <span class="g">تحجز</span></h2>
 <div class="faq" id="faqList"></div>
</div></section>

<section class="wrap" id="contact">
 <span class="kicker"><i></i> تواصل معنا</span>
 <h2 class="h2">راسلنا أو اتصل… <span class="g">في أي وقت</span></h2>
 <div class="big-nums">
  <a href="<?= e($wa) ?>" target="_blank" rel="noopener"><span class="ic"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 4h4l2 5-2.5 1.5a12 12 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/></svg></span><div><span>واتساب — على مدار الساعة</span><b class="num"><bdi dir="ltr"><?= e($shown) ?></bdi></b></div></a>
  <a class="green" href="<?= e($tel) ?>"><span class="ic"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 20h16M6 20V8l6-4 6 4v12"/><path d="M10 20v-5h4v5"/></svg></span><div><span>اتصال مباشر</span><b class="num"><bdi dir="ltr"><?= e($shown) ?></bdi></b></div></a>
 </div>
</section>
</main>

<footer><div class="wrap">
 <div class="foot">
  <div><img class="lg" src="/img/d14/logo-w.png" alt="مركز أفنان الفائقة للخدمات الطبية"><p style="font-size:14.5px;max-width:320px;margin-top:14px">منشأة مرخّصة من وزارة الصحة. رعاية طبية وتمريضية متكاملة داخل البيت، في 13 منطقة بالمملكة، على مدار الساعة.</p><img class="vs" src="/img/vision-white.png" alt="رؤية السعودية 2030"></div>
  <div><h4>خدماتنا</h4><ul><li><a href="#services">الطبيب المنزلي</a></li><li><a href="#services">التمريض المنزلي والمقيم</a></li><li><a href="#services">رعاية كبار السن</a></li><li><a href="#services">الأم والمولود</a></li><li><a href="#services">العلاج الطبيعي والتأهيل</a></li><li><a href="#services">التحاليل والأشعة</a></li></ul></div>
  <div><h4>روابط سريعة</h4><ul><li><a href="#about">من نحن</a></li><li><a href="#areas">مناطق التغطية</a></li><li><a href="#book">اطلب الرعاية</a></li><li><a href="#faq">الأسئلة الشائعة</a></li></ul></div>
  <div><h4>تواصل</h4><ul><li>واتساب: <a class="num" href="<?= e($wa) ?>" target="_blank" rel="noopener"><bdi dir="ltr"><?= e($shown) ?></bdi></a></li><li>اتصال: <a class="num" href="<?= e($tel) ?>"><bdi dir="ltr"><?= e($shown) ?></bdi></a></li><li>على مدار الساعة، في جميع مناطق المملكة</li></ul></div>
 </div>
 <div class="copy"><p>© <?= date('Y') ?> مركز أفنان الفائقة للخدمات الطبية المنزلية</p><p>صحتهم أمانتنا… وراحتهم أولويتنا</p></div>
</div></footer>
<a class="fab" id="fab" href="<?= e($wa) ?>" target="_blank" rel="noopener" aria-label="تواصل واتساب"><svg width="29" height="29" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm5.2 14.2c-.2.6-1.3 1.2-1.8 1.2-.5.1-1 .2-3.4-.7-2.9-1.2-4.7-4.1-4.9-4.3-.1-.2-1.1-1.5-1.1-2.9s.7-2 1-2.3c.2-.3.5-.3.7-.3h.5c.2 0 .4 0 .6.5l.9 2.1c.1.2.1.4 0 .6l-.4.6-.4.5c-.1.1-.3.3-.1.6.2.3.8 1.3 1.7 2.1 1.2 1.1 2.2 1.4 2.5 1.6.3.1.5.1.7-.1l1-1.2c.2-.3.4-.2.7-.1l2.1 1c.3.2.5.3.6.4 0 .1 0 .7-.2 1.2z"/></svg></a>
<div class="toast" id="toast"></div>
<script>
var $=function(id){return document.getElementById(id)};
var WA=<?= json_encode((string) $rep['phone']) ?>,CODE=<?= json_encode((string) $rep['code']) ?>;
function esc(t){return String(t).replace(/[&<>"]/g,function(c){return {"&":"&amp;","<":"&lt;",">":"&gt;",'"':"&quot;"}[c]})}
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
var FAQ=<?= json_encode(array_map(fn($f) => [$f['q'], $f['a']], array_slice($data['faq'], 0, 6)), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?>;
var reduced=window.matchMedia("(prefers-reduced-motion: reduce)").matches;
var toastT=null;
function toast(m){var t=$("toast");t.textContent=m;t.classList.add("show");clearTimeout(toastT);toastT=setTimeout(function(){t.classList.remove("show")},3000)}
function art(kind){
 var defs='<defs><linearGradient id="g'+kind+'" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#3ec97a"/><stop offset="1" stop-color="#026e32"/></linearGradient><linearGradient id="n'+kind+'" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#2b5aa8"/><stop offset="1" stop-color="#011A55"/></linearGradient><linearGradient id="y'+kind+'" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#ecc987"/><stop offset="1" stop-color="#b4832f"/></linearGradient></defs>';
 if(kind==="steth")return '<svg viewBox="0 0 120 110">'+defs+'<path d="M38 12v26a18 18 0 0 0 36 0V12" fill="none" stroke="url(#n'+kind+')" stroke-width="7" stroke-linecap="round"/><circle cx="38" cy="10" r="6" fill="url(#y'+kind+')"/><circle cx="74" cy="10" r="6" fill="url(#y'+kind+')"/><path d="M56 56v14a16 16 0 0 0 16 16h6" fill="none" stroke="url(#g'+kind+')" stroke-width="7" stroke-linecap="round"/><circle cx="90" cy="86" r="15" fill="url(#n'+kind+')"/><circle cx="90" cy="86" r="9.5" fill="#dbe7f7"/><circle cx="90" cy="86" r="4" fill="url(#g'+kind+')"/></svg>';
 if(kind==="heart")return '<svg viewBox="0 0 120 110">'+defs+'<path d="M60 98S18 72 18 42a23 23 0 0 1 42-12 23 23 0 0 1 42 12c0 30-42 56-42 56z" fill="url(#g'+kind+')"/><path d="M60 98S18 72 18 42a23 23 0 0 1 42-12z" fill="rgba(255,255,255,.16)"/><polyline points="30,56 46,56 52,42 60,70 66,56 90,56" fill="none" stroke="#fff" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/></svg>';
 if(kind==="move")return '<svg viewBox="0 0 120 110">'+defs+'<circle cx="70" cy="16" r="10" fill="url(#y'+kind+')"/><path d="M66 30 L52 54 L68 66 L64 96" fill="none" stroke="url(#n'+kind+')" stroke-width="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M52 54 L34 72 L30 96" fill="none" stroke="url(#g'+kind+')" stroke-width="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M62 38 L86 48 L98 38" fill="none" stroke="url(#g'+kind+')" stroke-width="9" stroke-linecap="round" stroke-linejoin="round"/><path d="M60 40 L40 34" fill="none" stroke="url(#n'+kind+')" stroke-width="9" stroke-linecap="round"/><ellipse cx="60" cy="104" rx="42" ry="4.5" fill="rgba(1,36,111,.14)"/></svg>';
 return '<svg viewBox="0 0 120 110">'+defs+'<path d="M60 100S26 78 26 52a18 18 0 0 1 34-9 18 18 0 0 1 34 9c0 26-34 48-34 48z" fill="url(#y'+kind+')"/><circle cx="60" cy="34" r="15" fill="#fff"/><circle cx="60" cy="34" r="15" fill="none" stroke="url(#g'+kind+')" stroke-width="4"/><path d="M52 32q8-7 16 0" fill="none" stroke="#b4832f" stroke-width="3.4" stroke-linecap="round"/><circle cx="54.5" cy="37" r="1.9" fill="#12233d"/><circle cx="65.5" cy="37" r="1.9" fill="#12233d"/><path d="M55 43q5 4 10 0" fill="none" stroke="#12233d" stroke-width="2.6" stroke-linecap="round"/></svg>';
}
var SPECS=[
["s1","steth","التمريض المنزلي","محاليل وحقن وغيارات ومتابعة مؤشرات… بأيدٍ مرخّصة ومواعيد ثابتة."],
["s2","heart","كبار السن","عناية تحفظ كرامتهم واستقلاليتهم، وقلبك أنت مطمئن عليهم."],
["s3","move","العلاج الطبيعي والتأهيل","جلسات في البيت تعيد القوة والتوازن، خطوة محسوبة بعد خطوة."],
["s4","baby","الأم والمولود","بداية أهدى للمولود، ودعم كامل للأم في الرضاعة والتعافي."]];
$("specs").innerHTML=SPECS.map(function(s,i){
 return '<button type="button" class="spec '+s[0]+' reveal" data-cat="'+s[2]+'" style="transition-delay:'+(i*70)+'ms"><span class="go">↙</span><span class="art">'+art(s[1])+'</span><h3>'+(s[2]==="كبار السن"?"رعاية كبار السن":s[2])+'</h3><p>'+s[3]+'</p></button>';
}).join("");
var WHY=[
['<circle cx="9" cy="8" r="3.2"/><path d="M3.5 19c.6-3 2.8-4.5 5.5-4.5S13.9 16 14.5 19M16 5.5a3.2 3.2 0 0 1 0 5.6M17.5 14.7c1.7.6 2.7 2 3 4.3"/>',"كوادر خبيرة","أطباء وممرضون وأخصائيون مرخّصون، بخبرة حقيقية في الرعاية المنزلية."],
['<rect x="5" y="5" width="14" height="14" rx="3"/><path d="M9 2.5v3M15 2.5v3M9 18.5v3M15 18.5v3M2.5 9h3M2.5 15h3M18.5 9h3M18.5 15h3"/><circle cx="12" cy="12" r="2.6"/>',"أجهزة حديثة","أجهزة قياس وأشعة متنقلة وتحاليل تصل لبيتكم، من غير نقل ولا انتظار."],
['<path d="M12 20.5S4 15.5 4 9.8A4.6 4.6 0 0 1 12 6a4.6 4.6 0 0 1 8 3.8c0 5.7-8 10.7-8 10.7z"/>',"خطة على مقاس الحالة","كل حالة لها خطتها ومواعيدها وفريقها الثابت اللي يعرفها بالاسم."],
['<path d="M4 13a8 8 0 0 1 16 0"/><rect x="3" y="13" width="4" height="6" rx="2"/><rect x="17" y="13" width="4" height="6" rx="2"/><path d="M19 19a3 3 0 0 1-3 2.5h-3"/>',"دعم 24/7","الليل قبل النهار… فريقنا يرد عليكم في أي وقت تحتاجونه."]];
$("whyItems").innerHTML=WHY.map(function(w){
 return '<div class="witem"><div class="ic"><svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">'+w[0]+'</svg></div><h3>'+w[1]+'</h3><p>'+w[2]+'</p></div>';
}).join("");
var curCat="الكل";
function renderCats(){$("cats").innerHTML=CATS.map(function(c){return '<button type="button" data-c="'+c+'" class="'+(c===curCat?"on":"")+'">'+c+'</button>'}).join("")}
function renderServices(){
 var list=SERVICES.filter(function(s){return curCat==="الكل"||s[0]===curCat});
 $("sgrid").innerHTML=list.map(function(s){
  return '<article class="scard"><span class="tag">'+s[0]+'</span><h3>'+s[1]+'</h3><p>'+s[2]+'</p><button type="button" data-book="'+s[1]+'">احجز هذه الخدمة <i>←</i></button></article>';
 }).join("");
}
renderCats();renderServices();
$("cats").addEventListener("click",function(e){var b=e.target.closest("[data-c]");if(!b)return;curCat=b.dataset.c;renderCats();renderServices()});
$("specs").addEventListener("click",function(e){
 var b=e.target.closest("[data-cat]");if(!b)return;curCat=b.dataset.cat;renderCats();renderServices();
 document.getElementById("services").scrollIntoView({behavior:reduced?"auto":"smooth"});toast("عرضنا لك خدمات: "+curCat);
});
$("sgrid").addEventListener("click",function(e){
 var b=e.target.closest("[data-book]");if(!b)return;$("fService").value=b.dataset.book;
 document.getElementById("book").scrollIntoView({behavior:reduced?"auto":"smooth"});
 toast("اخترنا لك «"+b.dataset.book+"» — كمّل النموذج وأرسل واتساب");
});
var curArea="الرياض";
function renderAreas(){$("areaChips").innerHTML=AREAS.map(function(a){return '<button type="button" data-a="'+a+'" class="'+(a===curArea?"on":"")+'"><i></i>'+a+'</button>'}).join("")}
renderAreas();
$("fService").innerHTML=SERVICES.map(function(s){return "<option>"+s[1]+"</option>"}).join("");
$("fService").value="رعاية كبار السن";
$("fArea").innerHTML=AREAS.map(function(a){return "<option>"+a+"</option>"}).join("");
$("areaChips").addEventListener("click",function(e){
 var b=e.target.closest("[data-a]");if(!b)return;curArea=b.dataset.a;$("fArea").value=curArea;renderAreas();
 toast("منطقتك: "+curArea+" — نوصلكم فيها بإذن الله");
});
$("fArea").addEventListener("change",function(){curArea=this.value;renderAreas()});
$("bform").addEventListener("submit",function(e){
 e.preventDefault();var name=$("fName").value.trim();
 var msg="السلام عليكم، أرغب بحجز خدمة من مركز أفنان الفائقة للخدمات الطبية.\n• الخدمة: "+$("fService").value+"\n• المنطقة: "+$("fArea").value+"\n• مدة الاشتراك: "+$("fDur").value+"\n• تفضيل الكادر: "+$("fPref").value+(name?"\n• الاسم: "+name:"")+"\nبانتظار تواصلكم لتأكيد التفاصيل، شكرًا لكم.";
 window.open("https://wa.me/"+WA+"?text="+encodeURIComponent(msg+"\n("+CODE+")"),"_blank");
 toast("جهّزنا طلبك على واتساب — اضغط إرسال هناك");
});
$("heroWa").href="https://wa.me/"+WA+"?text="+encodeURIComponent("السلام عليكم، أستفسر عن خدمات مركز أفنان الفائقة للخدمات الطبية المنزلية.\n("+CODE+")");
$("faqList").innerHTML=FAQ.map(function(f,i){return '<details'+(i===0?" open":"")+'><summary>'+esc(f[0])+'<i>+</i></summary><p>'+esc(f[1])+'</p></details>'}).join("");
var io=new IntersectionObserver(function(es){es.forEach(function(e){
 if(!e.isIntersecting)return;e.target.classList.add("in");
 e.target.querySelectorAll("[data-count]").forEach(function(el){
  if(el.dataset.done)return;el.dataset.done=1;var end=+el.dataset.count,t0=performance.now();
  if(reduced){el.textContent=end;return}
  (function step(t){var p=Math.min(1,(t-t0)/1500);el.textContent=Math.round(end*(1-Math.pow(1-p,4)));if(p<1)requestAnimationFrame(step)})(t0);
 });
 io.unobserve(e.target);
})},{threshold:.06,rootMargin:"0px 0px 8% 0px"});
document.querySelectorAll(".reveal").forEach(function(el){io.observe(el)});
if(!reduced&&window.matchMedia("(pointer:fine)").matches){
 var stage=$("stage"),nurse=stage.querySelector(".nurse"),cards=stage.querySelectorAll(".fcard,.plus");
 stage.addEventListener("pointermove",function(e){
  var r=stage.getBoundingClientRect(),x=(e.clientX-r.left)/r.width-.5,y=(e.clientY-r.top)/r.height-.5;
  nurse.style.translate=(x*-10)+"px "+(y*-6)+"px";
  cards.forEach(function(c,i){c.style.translate=(x*(10+i*5))+"px "+(y*(8+i*4))+"px"});
 });
 stage.addEventListener("pointerleave",function(){nurse.style.translate="";cards.forEach(function(c){c.style.translate=""})});
}
window.addEventListener("scroll",function(){$("fab").classList.toggle("show",window.scrollY>560)},{passive:true});
</script>
<script src="/js/gsap.min.js" defer></script>
<script src="/js/ScrollTrigger.min.js" defer></script>
<script src="/js/afnan-motion.js?v=<?= @filemtime(__DIR__ . '/../js/afnan-motion.js') ?>" defer></script>
<script>document.addEventListener("DOMContentLoaded",function(){var A=window.AfnanMotion;if(A&&A.ok)A.auto({"cards": ".fcard, .scard, .witem"})});</script>
<?= $track ?>
</body>
</html>
