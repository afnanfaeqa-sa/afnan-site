<?php
/*
 * Theme «يوم» (care12) — Mahmoud's own one-page design (afnan_care12_website_v3.zip, 19 Dec 2026), adapted to the rep-site rules:
 * the rep's number only (hero, ticket, footer), every WhatsApp text ends with the site code, noindex, the rep's pixels, no Vision 2030
 * logo, no centre-wide numbers, 18-number list or "verify on the unified number" lines; FAQ comes from data.json (or the rep's
 * dashboard). The day slider loads its five scenes from reps/img/d12/day-*.webp (the zip pointed at a missing assets/ folder).
 */
if (!isset($rep, $data, $I)) { http_response_code(404); exit; }
if ($page !== 'home') { header('Location: ' . $u('/'), true, 302); exit; }
$v = (string) @filemtime(__DIR__ . '/yawm.css');
?><!doctype html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="robots" content="noindex, nofollow">
<link rel="icon" href="/img/mark.png">
<title><?= e(BRAND) ?> | رعاية طبية كاملة داخل بيت أهلك</title>
<meta name="description" content="<?= e(BRAND) ?> للخدمات الطبية المنزلية: طبيب وتمريض وعلاج طبيعي وتحاليل داخل البيت، باشتراك من شهر حتى سنة، في جميع مناطق المملكة، على مدار الساعة.">
<script>document.documentElement.className+=" js";</script>
<link rel="preload" href="/fonts/thmanyah/thmanyah-sans-Black.woff2" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="/fonts/thmanyah/thmanyah-sans-Regular.woff2" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="/themes/yawm.css?v=<?= e($v) ?>">
<?= $px ?>
</head>
<body>
<div id="progress"></div>
<div id="loader" aria-hidden="true">
  <img src="/img/d12/logo-w.png" alt="">
  <svg class="ecg" viewBox="0 0 300 44"><path d="M0 22 H70 l10-14 12 28 10-22 6 8 H170 l10-14 12 28 10-22 6 8 H300"/></svg>
</div>

<header>
  <div class="pill">
    <a class="logo" href="#top" aria-label="أفنان الفائقة">
      <img src="/img/d12/logo.png" alt="شعار مركز أفنان الفائقة">
      <span class="lt"><b>أفنان الفائقة</b><span>للخدمات الطبية المنزلية</span></span>
    </a>
    <nav class="main">
      <a href="#day">يومكم معنا</a><a href="#services">الخدمات</a><a href="#team">الفريق</a><a href="#coverage">التغطية</a><a href="#faq">الأسئلة</a>
    </nav>
    <div class="hact">
      <img class="vision" src="/img/vision.png" alt="رؤية السعودية 2030"><a class="cta" href="#book">اطلب الرعاية</a>
    </div>
  </div>
</header>

<section class="hero" id="top">
  <div class="wrap hero-grid">
    <div>
      <span class="lic h-anim d1"><i></i>مركز أفنان الفائقة · منشأة مرخّصة من وزارة الصحة</span>
      <h1 class="h-anim d2">رعاية طبية كاملة<br><span class="g">داخل</span> <span class="u">بيت أهلك<svg viewBox="0 0 300 14" preserveAspectRatio="none" aria-hidden="true"><path d="M4 10 C 80 2, 200 2, 296 8"/></svg></span></h1>
      <p class="lead h-anim d3">نرسل لكم <b>الطبيب والممرضة وأخصائي العلاج الطبيعي وفني التحاليل</b> إلى البيت نفسه، باشتراك من شهر إلى سنة وفي 13 منطقة بالمملكة. أهلك يتعافون بين أهلهم، وأنت تتابع كل شيء وأنت مطمئن.</p>
      <div class="rotline h-anim d4"><span>اليوم عندكم في البيت:</span><span class="slot"><span id="rotWord">طبيب منزلي</span></span></div>
      <div class="hero-ctas h-anim d5">
        <a class="cta" href="#book">اطلب الرعاية الآن</a>
        <a class="call" href="<?= e($tel) ?>"><span><small>اتصل بنا</small><b class="num"><bdi dir="ltr"><?= e($shown) ?></bdi></b></span></a>
      </div>
    </div>
    <div class="hero-visual">
      <div class="ring r2"></div><div class="ring"></div>
      <div class="arch"><img id="heroImg" src="/img/d12/hero.webp" alt="ممرضة أفنان بشعار المركز المطرز على السكراب تصل إلى بيت عائلة سعودية ويستقبلها الابن عند الباب بينما والده المسن يبتسم من كرسيه"></div>
      <div class="arrived">
        <span class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg></span>
        <span><b>الفريق وصل البيت</b><span>أول زيارة: تقييم الحالة ووضع الخطة</span></span>
      </div>
    </div>
  </div>
  <div class="hero-ecg" aria-hidden="true"><svg viewBox="0 0 1440 56" preserveAspectRatio="none"><path d="M0 28 H300 l18-20 22 40 16-32 10 12 H700 l18-20 22 40 16-32 10 12 H1100 l18-20 22 40 16-32 10 12 H1440"/></svg></div>
  <div class="stats-strip"><div class="wrap in" id="stats">
    <div class="stat"><div class="n"><span class="num" data-count="17">17</span></div><p>خدمة طبية وتمريضية</p></div>
    <div class="stat"><div class="n"><span class="num" data-count="13">13</span></div><p>منطقة نصل إليها في المملكة</p></div>
    <div class="stat"><div class="n"><span class="num" data-count="250">250</span><small>+</small></div><p>كادر طبي وتمريضي مرخّص</p></div>
    <div class="stat"><div class="n"><span class="num" data-count="24">24</span><small>/7</small></div><p>كل أيام السنة، ليلًا ونهارًا</p></div>
  </div></div>
</section>
<div class="sadu" aria-hidden="true"></div>

<section class="manifesto">
  <div class="big-ghost" id="ghost">التعافي</div>
  <div class="wrap">
    <div class="tag">ليش البيت؟</div>
    <p id="maniText"></p>
    <div class="principles">
      <div class="pr reveal"><span class="no num">01</span><h3>فريق واحد من أول يوم</h3><p>نفس الوجوه تتابع الحالة طوال الاشتراك، فتعرف أدويتها وعاداتها وحتى مزاجها في الصباح.</p></div>
      <div class="pr reveal"><span class="no num">02</span><h3>اشتراك واضح، بلا مفاجآت</h3><p>خطة محددة من البداية لمدة من شهر إلى سنة، والسداد خلال 24 ساعة من تقديم الخدمة.</p></div>
      <div class="pr reveal"><span class="no num">03</span><h3>مرخّصون ومسؤولون</h3><p>منشأة مرخّصة من وزارة الصحة، وكوادر مرخّصة ومدرّبة تتابع الحالة طوال الاشتراك.</p></div>
    </div>
  </div>
</section>

<section class="day" id="day">
  <div class="wrap">
    <div class="shead reveal">
      <div class="tag">جرّب بنفسك</div>
      <h2>اسحب الوقت…<br><span class="g">وشوف يوم بيتكم معنا</span></h2>
      <p>خمس لحظات من يوم واحد حقيقي: من أدوية الفجر إلى تحاليل المغرب. حرّك الشريط وخلي الشمس تمشي فوق البيت.</p>
    </div>
    <div class="day-card clip-reveal">
      <div class="sky" id="sky">
        <img id="dayImg" src="/img/d12/day-hero.webp" alt="مشهد رعاية منزلية يتغير مع ساعات اليوم">
        <div class="tint" id="dayTint"></div>
        <div class="stars" id="stars"></div>
        <div id="orb"></div>
        <div class="vign"></div>
        <div class="clock"><div class="t num" id="clockT">08:00</div><div class="d" id="clockD">الصباح</div></div>
        <div class="day-info" id="dayInfo"><h3 id="dayTitle"></h3><p id="dayDesc"></p></div>
      </div>
      <div class="day-ctl">
        <div class="lbl"><span>الفجر</span><span>الظهر</span><span>العصر</span><span>المغرب</span></div>
        <input type="range" id="timeRange" min="0" max="100" value="20" aria-label="وقت اليوم">
        <div class="day-chips" id="dayChips"></div>
      </div>
    </div>
  </div>
</section>

<section class="services" id="services">
  <div class="wrap">
    <div class="shead reveal">
      <div class="tag">خدماتنا</div>
      <h2>17 خدمة…<br><span class="out">اختر اللي تحتاجه بس</span></h2>
      <p>صفِّ حسب نوع الرعاية، واضغط أي خدمة عشان تقرأ وش تشمل بالضبط، ثم اطلبها بضغطة واحدة.</p>
    </div>
    <div class="chips" id="catChips"></div>
    <div class="svc-list" id="svcList"></div>
  </div>
</section>

<section class="team" id="team">
  <div class="wrap">
    <div class="shead reveal">
      <div class="tag">الفريق</div>
      <h2>مين بيطرق <span class="g">بابكم؟</span></h2>
      <p>أربعة أدوار تغطي الحالة من كل جهة. مرّر، وبتتراكم البطاقات فوق بعضها مثل ملف الحالة وهو يكتمل.</p>
    </div>
    <div class="stack" id="stack">
      <article class="tcard t1" style="--i:0">
        <div class="ph"><img src="/img/d12/doctor.webp" alt="طبيب أفنان بشعار المركز على معطفه يشرح خطة المتابعة لمريض سعودي في شقته بالرياض" loading="lazy"></div>
        <div class="tx"><span class="tno num">01 / DOCTOR</span><h3>الطبيب المنزلي</h3>
          <p>صاحب الخطة من أول زيارة. يكشف ويشخّص في البيت، ويعدّل الأدوية كل ما تغيّرت الحالة، ويراجع نتائج التحاليل قبل ما توصلكم.</p>
          <ul class="does"><li>زيارات كشف مجدولة في البيت</li><li>توصيات مكتوبة واضحة للعائلة</li><li>تنسيق مباشر مع التمريض والعلاج الطبيعي</li></ul>
          <div class="tchips"><button type="button" data-pick="الطبيب المنزلي">اطلب الطبيب المنزلي</button><button type="button" data-pick="الاستشارات والمتابعة الطبية">استشارات ومتابعة</button></div>
        </div>
      </article>
      <article class="tcard t2" style="--i:1">
        <div class="ph"><img src="/img/d12/day-night.webp" alt="ممرضة مقيمة من أفنان تطمئن على مسنة سعودية في سريرها ليلًا على ضوء مصباح دافئ" loading="lazy"></div>
        <div class="tx"><span class="tno num">02 / NURSE</span><h3>الممرضة المقيمة</h3>
          <p>تعيش مع الحالة يومها كاملًا: أدوية في وقتها، محاليل وغيارات، وعين صاحية على المؤشرات حتى وأنتم نايمين. مع الوقت تصير من أهل البيت.</p>
          <ul class="does"><li>إقامة داخل البيت بعقد شهري أو سنوي</li><li>متابعة ليلية وتقليب آمن للحالات الملازمة للسرير</li><li>تقدر تختار ممرضًا أو ممرضة حسب راحة أهلك</li></ul>
          <div class="tchips"><button type="button" data-pick="الرعاية المنزلية المقيمة">اطلب رعاية مقيمة</button><button type="button" data-pick="التمريض المنزلي">تمريض منزلي</button></div>
        </div>
      </article>
      <article class="tcard t3" style="--i:2">
        <div class="ph"><img src="/img/d12/day-rehab.webp" alt="أخصائي علاج طبيعي من أفنان يمشي بجانب مسن سعودي يستخدم مشاية في حديقة فيلته صباحًا" loading="lazy"></div>
        <div class="tx"><span class="tno num">03 / PHYSIO</span><h3>أخصائي العلاج الطبيعي</h3>
          <p>يرجع للحالة حركتها على مهل: من أول وقفة بعد العملية، إلى مشية واثقة في حديقة البيت. كل جلسة محسوبة على قوة اليوم، مو على جدول جاهز.</p>
          <ul class="does"><li>تأهيل بعد العمليات والإصابات</li><li>تمارين توازن تقلل خطر السقوط</li><li>أجهزة وتمارين داخل البيت، بلا مشاوير</li></ul>
          <div class="tchips"><button type="button" data-pick="العلاج الطبيعي المنزلي">اطلب علاجًا طبيعيًا</button><button type="button" data-pick="التأهيل بعد العمليات">تأهيل بعد عملية</button></div>
        </div>
      </article>
      <article class="tcard t4" style="--i:3">
        <div class="ph"><img src="/img/d12/lab.webp" alt="فنية تحاليل من أفنان تجهز أنابيب العينات لمسنة سعودية في مجلسها مساءً" loading="lazy"></div>
        <div class="tx"><span class="tno num">04 / LAB &amp; X-RAY</span><h3>فنية التحاليل والأشعة</h3>
          <p>المختبر يجي لين المجلس. سحب عينات بيد خفيفة وتعقيم كامل، وأشعة بأجهزة متنقلة للحالات اللي يصعب نقلها، والنتائج تصل الطبيب المتابع مباشرة.</p>
          <ul class="does"><li>سحب عينات الدم في البيت</li><li>أشعة منزلية بلا نقل ولا انتظار</li><li>نتائج مرتبطة بخطة الطبيب، مو أرقامًا بلا شرح</li></ul>
          <div class="tchips"><button type="button" data-pick="التحاليل والفحوصات المنزلية">اطلب تحاليل</button><button type="button" data-pick="الأشعة المنزلية">أشعة منزلية</button></div>
        </div>
      </article>
    </div>
  </div>
</section>

<section class="coverage" id="coverage">
  <div class="wrap">
    <div class="shead reveal">
      <div class="tag" style="color:var(--gold2)">التغطية</div>
      <h2>وين ما كان بيتك…<br><span class="out">نوصله</span></h2>
      <p>اضغط منطقتك وبتتعبّى في طلبك على طول، من الرياض إلى جازان والحدود الشمالية.</p>
    </div>
    <div class="areas" id="areaGrid"></div>
    <div class="cover-note"><span>منطقتك المختارة: <b id="areaPick">الرياض</b></span><span>·</span><span>نرسل الممرضين والكوادر الصحية إلى مختلف مناطق المملكة العربية السعودية</span></div>
  </div>
</section>

<section class="book" id="book">
  <div class="wrap">
    <div class="shead reveal">
      <div class="tag">الحجز</div>
      <h2>قولوا لنا وش تحتاجون…<br><span class="g">والباقي علينا</span></h2>
      <p>خمسة اختيارات سريعة، وبتتجهز رسالة واتساب كاملة بطلبكم. فريقنا يتواصل معكم بعدها لتأكيد التفاصيل.</p>
    </div>
    <div class="book-grid">
      <div>
        <div class="fgroup"><label for="fService"><i>1</i>الخدمة اللي تحتاجها</label><select id="fService"></select></div>
        <div class="fgroup"><label for="fArea"><i>2</i>المنطقة</label><select id="fArea"></select></div>
        <div class="fgroup"><label><i>3</i>مدة الاشتراك</label><div class="opts" id="fDur"></div></div>
        <div class="fgroup"><label><i>4</i>مقدم الرعاية</label><div class="opts" id="fPref"></div></div>
        <div class="fgroup"><label for="fName"><i>5</i>اسمك <span style="color:var(--mut);font-weight:500;font-size:13px">(اختياري)</span></label><input type="text" id="fName" placeholder="مثال: أبو فهد" autocomplete="name"></div>
      </div>
      <div class="ticket-wrap">
        <div class="ticket" id="ticket">
          <div class="shine"></div>
          <div class="t-head">
            <img src="/img/d12/logo-w.png" alt="شعار أفنان الفائقة">
            <div class="no">بطاقة طلب رعاية<br><span class="num">AFT · 24/7</span></div>
          </div>
          <h3 id="sService">رعاية كبار السن</h3>
          <div style="color:var(--mutw);font-size:14px;font-weight:500;position:relative">تتحدث البطاقة لحظيًا مع كل اختيار</div>
          <div class="perf"></div>
          <div class="t-rows">
            <div><small>المنطقة</small><b id="sArea">الرياض</b></div>
            <div><small>المدة</small><b id="sDur">شهر واحد</b></div>
            <div><small>مقدم الرعاية</small><b id="sPref">ممرضة</b></div>
            <div><small>للتواصل</small><b class="num"><bdi dir="ltr"><?= e($shown) ?></bdi></b></div>
          </div>
          <a class="cta" id="sendWa" href="<?= e($wa) ?>" target="_blank" rel="noopener">أرسل الطلب واتساب</a>
          <div class="fine">خدماتنا باشتراك من شهر إلى سنة · السداد خلال 24 ساعة من تقديم الخدمة</div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="faq" id="faq">
  <div class="wrap">
    <div class="shead reveal"><div class="tag">قبل ما تسأل</div><h2>أسئلة <span class="g">أهلنا</span></h2></div>
    <div id="faqList"></div>
  </div>
</section>

<footer>
  <div class="wrap">
    <div class="giant">نبدأ من <span class="g">بيتكم</span><br><span class="out">اليوم؟</span></div>
    <div class="f-grid">
      <div class="f-brand">
        <img class="logo-w" src="/img/d12/logo-w.png" alt="شعار مركز أفنان الفائقة للخدمات الطبية">
        <p>مركز أفنان الفائقة للخدمات الطبية — منشأة مرخّصة من وزارة الصحة. رعاية طبية وتمريضية منزلية في جميع مناطق المملكة، على مدار الساعة.</p><img class="vision-w" src="/img/vision-white.png" alt="رؤية السعودية 2030">
      </div>
      <div class="f-nums">
        <h4>تواصل معنا</h4>
        <div class="big-nums">
          <a href="<?= e($wa) ?>" target="_blank" rel="noopener"><small>واتساب — على مدار الساعة</small><b class="num"><bdi dir="ltr"><?= e($shown) ?></bdi></b></a>
          <a href="<?= e($tel) ?>"><small>اتصال مباشر</small><b class="num"><bdi dir="ltr"><?= e($shown) ?></bdi></b></a>
        </div>
      </div>
    </div>
    <div class="f-bottom">
      <span>© <?= date('Y') ?> مركز أفنان الفائقة للخدمات الطبية المنزلية</span>
      <span>جميع مناطق المملكة · على مدار الساعة</span>
    </div>
  </div>
</footer>

<a id="fab" href="#book"><span class="ic"><svg viewBox="0 0 24 24" fill="#fff"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2Zm5.2 14.2c-.2.6-1.3 1.2-1.8 1.2-.5.1-1 .2-3.4-.7-2.9-1.2-4.7-4.1-4.9-4.3-.1-.2-1.1-1.5-1.1-2.9s.7-2 1-2.3c.2-.3.5-.3.7-.3h.5c.2 0 .4 0 .6.5l.9 2.1c.1.2.1.4 0 .6l-.4.6-.4.5c-.1.2-.3.4-.1.7.2.3.8 1.3 1.7 2.1 1.2 1.1 2.2 1.4 2.5 1.6.3.1.5.1.7-.1l1-1.2c.2-.3.4-.2.7-.1l2.1 1c.3.2.5.3.6.4 0 .1 0 .7-.2 1.2Z"/></svg></span>اطلب الرعاية الآن</a>
<div id="toast"></div>

<script>
(function(){
"use strict";
function $(id){return document.getElementById(id);}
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
var state={service:"رعاية كبار السن",area:"الرياض",dur:"شهر واحد",pref:"ممرضة",name:""};
var reduced=window.matchMedia("(prefers-reduced-motion: reduce)").matches;
var toastT=null;
function toast(m){var t=$("toast");t.textContent=m;t.classList.add("show");clearTimeout(toastT);toastT=setTimeout(function(){t.classList.remove("show");},3200);}
function lerp(a,b,t){return a+(b-a)*t;}
function clamp(v,a,b){return Math.max(a,Math.min(b,v));}

/* loader -> hero entrance */
setTimeout(function(){$("loader").classList.add("done");document.body.classList.add("ready");},reduced?60:720);

/* rotating service word in the hero */
var ROT=["طبيب منزلي","ممرضة مقيمة","أخصائي علاج طبيعي","تحاليل وأشعة","رعاية أم ومولود","مرافق لكبار السن"],ri=0;
if(!reduced)setInterval(function(){
 var el=$("rotWord");el.classList.add("out");
 setTimeout(function(){ri=(ri+1)%ROT.length;el.textContent=ROT[ri];el.classList.remove("out");},320);
},2400);

/* manifesto: words light up with scroll */
var mani="الأجهزة مهمة، بس اللي يسرّع التعافي فعلًا أبسط من كذا: *نومة هادية في سريره، أكل بيته، وصوت أهله حوله. عشان كذا إحنا ما ننقل المريض إلى الرعاية… إحنا ~ننقل الرعاية له، بكامل فريقها وأجهزتها، ونبقى معه لين تستقر حالته.";
$("maniText").innerHTML=mani.split(" ").map(function(w){
 var c="w";if(w[0]==="*"){c+=" hl";w=w.slice(1);}if(w[0]==="~"){c+=" gd";w=w.slice(1);}
 return '<span class="'+c+'">'+w+"</span>";
}).join(" ");
var maniWords=document.querySelectorAll("#maniText .w");
var tcards=[].slice.call(document.querySelectorAll(".tcard"));
function scrollFrame(){
 var vh=window.innerHeight,sy=window.scrollY;
 var r=$("maniText").getBoundingClientRect();
 var p=clamp((vh*0.9-r.top)/(vh*0.62),0,1);
 var n=Math.floor(p*maniWords.length);
 maniWords.forEach(function(w,i){w.style.opacity=i<n?"1":".13";});
 var g=$("ghost").parentNode.getBoundingClientRect();
 $("ghost").style.transform="translateX("+((g.top-vh/2)*0.12)+"px)";
 if(sy<vh*1.2)$("heroImg").style.transform="translateY("+(sy*-0.055)+"px)";
 if(!reduced)tcards.forEach(function(c,i){
  if(i===tcards.length-1)return;
  var next=tcards[i+1].getBoundingClientRect();
  var q=clamp((vh-next.top)/(vh*0.85),0,1);
  c.style.transform="scale("+(1-q*0.05)+")";
  c.style.filter="brightness("+(1-q*0.22)+")";
 });
 $("fab").classList.toggle("show",sy>650);
 var doc=document.documentElement;
 $("progress").style.width=(sy/Math.max(1,doc.scrollHeight-vh)*100)+"%";
}
var ticking=false;
function onScroll(){if(ticking)return;ticking=true;requestAnimationFrame(function(){scrollFrame();ticking=false;});}
window.addEventListener("scroll",onScroll,{passive:true});
window.addEventListener("resize",onScroll);
scrollFrame();

var io=new IntersectionObserver(function(es){es.forEach(function(e){
 if(!e.isIntersecting)return;e.target.classList.add("in");
 e.target.querySelectorAll("[data-count]").forEach(function(el){
  if(el.dataset.done)return;el.dataset.done=1;
  var end=+el.dataset.count,t0=performance.now();
  (function step(t){var p=clamp((t-t0)/1500,0,1);el.textContent=Math.round(end*(1-Math.pow(1-p,4)));if(p<1)requestAnimationFrame(step);})(t0);
 });
 io.unobserve(e.target);
});},{threshold:0.05,rootMargin:'0px 0px 10% 0px'});
document.querySelectorAll(".reveal,.clip-reveal,#stats").forEach(function(el){io.observe(el);});
/* clipped elements never report as visible: watch their parent instead */
var cio2=new IntersectionObserver(function(es){es.forEach(function(e){if(!e.isIntersecting)return;[].forEach.call(e.target.children,function(c){if(c.classList.contains("clip-reveal"))c.classList.add("in")});cio2.unobserve(e.target);});},{threshold:0.05});
document.querySelectorAll(".clip-reveal").forEach(function(c){cio2.observe(c.parentNode);});

/* one real day, five moments */
var DAY=[
 {t:5,d:"الفجر",img:"night",title:"أدوية الفجر، في وقتها بالدقيقة",desc:"الممرضة المقيمة صاحية قبل البيت كله: قياس مؤشرات، أدوية الفجر، وطمأنينة إن الليل عدّى بسلام.",f:"brightness(.92) saturate(.95)",tint:"rgba(30,50,120,.28)",stars:.8},
 {t:8,d:"الصباح",img:"hero",title:"ضغط وسكر قبل الفطور",desc:"متابعة صباحية على كرسيه المعتاد، وابنته تسمع النتيجة بنفسها قبل ما تطلع لدوامها.",f:"brightness(1.05) saturate(1.08)",tint:"rgba(255,190,90,.1)",stars:0},
 {t:11,d:"الضحى",img:"rehab",title:"تمرين توازن محسوب على حالته",desc:"جلسة علاج طبيعي في الصالة: وقوف ومشي وتقوية، بدرجة تزيد كل ما زادت ثقته بنفسه.",f:"brightness(1.1) saturate(1.1)",tint:"rgba(255,220,150,.07)",stars:0},
 {t:15,d:"العصر",img:"mother",title:"المولود ينام… وأمه ترتاح أخيرًا",desc:"عناية بالمولود ورضعاته ونومه في غرفته، عشان الأم تستعيد عافيتها من غير قلق.",f:"brightness(1.02) saturate(1.05) sepia(.1)",tint:"rgba(255,170,80,.14)",stars:0},
 {t:19,d:"المغرب",img:"lab",title:"العينة تُسحب في المجلس",desc:"تحاليل مسائية بين أهلها وقهوتها، والنتائج توصل الطبيب المتابع أول بأول.",f:"brightness(.94) saturate(1.08) sepia(.12)",tint:"rgba(200,90,40,.16)",stars:.35}];
var dayIdx=-1;
$("dayChips").innerHTML=DAY.map(function(s,i){return '<button type="button" data-day="'+i+'">'+s.d+' <span class="num" style="opacity:.65;font-size:12px">'+String(s.t).padStart(2,"0")+":00</span></button>";}).join("");
function setDay(p){
 var hour=5+p/100*16;
 var idx=0;DAY.forEach(function(s,i){if(hour>=s.t-1.1)idx=i;});
 var hh=Math.floor(hour)%24,mm=Math.floor((hour%1)*60);
 $("clockT").textContent=String(hh).padStart(2,"0")+":"+String(mm).padStart(2,"0");
 var a=clamp((hour-5)/15,0,1),night=hour<6.5||hour>19;
 var orb=$("orb");
 orb.style.left=(88-a*76)+"%";
 orb.style.top=(74-Math.sin(a*Math.PI)*60)+"%";
 if(night){orb.style.background="radial-gradient(circle at 38% 38%,#FFF7E0,#D8DEEA 60%,#AEB9CF)";orb.style.boxShadow="0 0 50px 14px rgba(220,230,255,.5)";}
 else if(hour<8.5||hour>17){orb.style.background="radial-gradient(circle,#FFE3A3,#F09A3E 65%,#E8743C)";orb.style.boxShadow="0 0 70px 24px rgba(240,140,60,.6)";}
 else{orb.style.background="radial-gradient(circle,#FFF6D8,#FFD76E 60%,#F5B83D)";orb.style.boxShadow="0 0 80px 30px rgba(255,205,90,.65)";}
 if(idx===dayIdx)return;dayIdx=idx;
 var s=DAY[idx],img=$("dayImg");
 img.style.opacity=0;
 setTimeout(function(){img.src="/img/d12/day-"+s.img+".webp";img.style.filter=s.f;img.style.opacity=1;},180);
 $("dayTint").style.background=s.tint;
 $("stars").style.opacity=s.stars;
 $("clockD").textContent=s.d;
 var info=$("dayInfo");
 $("dayTitle").textContent=s.title;$("dayDesc").textContent=s.desc;
 info.classList.remove("swap");void info.offsetWidth;info.classList.add("swap");
 document.querySelectorAll("#dayChips button").forEach(function(b,i){b.classList.toggle("on",i===idx);});
}
$("timeRange").addEventListener("input",function(e){setDay(+e.target.value);});
$("dayChips").addEventListener("click",function(e){
 var b=e.target.closest("[data-day]");if(!b)return;
 var target=clamp((DAY[+b.dataset.day].t+0.4-5)/16*100,0,100),r=$("timeRange"),from=+r.value,t0=performance.now();
 (function step(t){var p=clamp((t-t0)/750,0,1);var v=lerp(from,target,1-Math.pow(1-p,3));r.value=v;setDay(v);if(p<1)requestAnimationFrame(step);})(t0);
});
setDay(20);

/* services: typographic list, each service explains itself */
var curCat="الكل";
function renderCats(){$("catChips").innerHTML=CATS.map(function(c){return '<button type="button" class="chip'+(c===curCat?" on":"")+'" data-cat="'+c+'">'+c+"</button>";}).join("");}
function renderServices(){
 var list=SERVICES.filter(function(s){return curCat==="الكل"||s[0]===curCat;});
 $("svcList").innerHTML=list.map(function(s){
  var i=SERVICES.indexOf(s)+1;
  return '<div class="svc"><div class="fill"></div>'+
  '<button type="button" class="svc-head" aria-expanded="false"><span class="idx num">'+(i<10?"0"+i:i)+'</span><h3>'+s[1]+'</h3><span class="cat">'+s[0]+'</span>'+
  '<span class="plus"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg></span></button>'+
  '<div class="svc-body"><div class="in"><p>'+s[2]+'</p>'+
  '<button type="button" class="cta" data-pick="'+s[1]+'">اطلب هالخدمة</button></div></div></div>';
 }).join("");
}
renderCats();renderServices();
$("catChips").addEventListener("click",function(e){var b=e.target.closest("[data-cat]");if(!b)return;curCat=b.dataset.cat;renderCats();renderServices();});
function pickService(name){
 state.service=name;syncBook();
 toast("تم اختيار «"+name+"» — أكمل طلبك بالأسفل");
 $("book").scrollIntoView({behavior:reduced?"auto":"smooth"});
}
$("svcList").addEventListener("click",function(e){
 var pick=e.target.closest("[data-pick]");
 if(pick){pickService(pick.dataset.pick);return;}
 var head=e.target.closest(".svc-head");if(!head)return;
 var svc=head.parentNode,body=svc.querySelector(".svc-body"),open=svc.classList.contains("open");
 document.querySelectorAll(".svc.open").forEach(function(x){x.classList.remove("open");x.querySelector(".svc-body").style.maxHeight="0";x.querySelector(".svc-head").setAttribute("aria-expanded","false");});
 if(!open){svc.classList.add("open");body.style.maxHeight=body.scrollHeight+"px";head.setAttribute("aria-expanded","true");}
});
$("stack").addEventListener("click",function(e){
 var b=e.target.closest("[data-pick]");if(b)pickService(b.dataset.pick);
});

function renderAreas(){
 $("areaGrid").innerHTML=AREAS.map(function(a,i){
  return '<button type="button" class="area'+(a===state.area?" on":"")+'" data-area="'+a+'">'+a+'<small class="num">'+(i+1<10?"0"+(i+1):i+1)+"</small></button>";
 }).join("");
 $("areaPick").textContent=state.area;
}
renderAreas();
$("areaGrid").addEventListener("click",function(e){
 var b=e.target.closest("[data-area]");if(!b)return;
 state.area=b.dataset.area;renderAreas();syncBook();
 toast("منطقتك: "+state.area+" — تغطية كاملة على مدار الساعة");
});

var DURS=["شهر واحد","3 أشهر","6 أشهر","سنة كاملة"],PREFS=["ممرضة","ممرض","لا يهم"];
$("fService").innerHTML=SERVICES.map(function(s){return '<option value="'+s[1]+'">'+s[1]+" — "+s[0]+"</option>";}).join("");
$("fArea").innerHTML=AREAS.map(function(a){return '<option value="'+a+'">'+a+"</option>";}).join("");
function opts(list,cur,key){return list.map(function(v){return '<button type="button" class="opt'+(v===cur?" on":"")+'" data-'+key+'="'+v+'">'+v+"</button>";}).join("");}
function syncBook(){
 $("fService").value=state.service;$("fArea").value=state.area;
 $("fDur").innerHTML=opts(DURS,state.dur,"dur");
 $("fPref").innerHTML=opts(PREFS,state.pref,"pref");
 $("sService").textContent=state.service;$("sArea").textContent=state.area;
 $("sDur").textContent=state.dur;$("sPref").textContent=state.pref;
 var msg="السلام عليكم، أرغب بحجز خدمة من مركز أفنان الفائقة للخدمات الطبية:\n• الخدمة: "+state.service+"\n• المنطقة: "+state.area+"\n• مدة الاشتراك: "+state.dur+"\n• مقدم الرعاية: "+state.pref+(state.name?"\n• الاسم: "+state.name:"");
 $("sendWa").href="https://wa.me/"+WA+"?text="+encodeURIComponent(msg+"\n("+CODE+")");
}
$("fService").addEventListener("change",function(e){state.service=e.target.value;syncBook();});
$("fArea").addEventListener("change",function(e){state.area=e.target.value;syncBook();renderAreas();});
$("fDur").addEventListener("click",function(e){var b=e.target.closest("[data-dur]");if(b){state.dur=b.dataset.dur;syncBook();}});
$("fPref").addEventListener("click",function(e){var b=e.target.closest("[data-pref]");if(b){state.pref=b.dataset.pref;syncBook();}});
$("fName").addEventListener("input",function(e){state.name=e.target.value.trim();syncBook();});
$("sendWa").addEventListener("click",function(){toast("جارٍ فتح واتساب برسالة طلبك…");});
syncBook();
var ticket=$("ticket");
if(window.matchMedia("(hover:hover)").matches&&!reduced){
 ticket.addEventListener("mousemove",function(e){
  var r=ticket.getBoundingClientRect();
  var x=(e.clientX-r.left)/r.width-.5,y=(e.clientY-r.top)/r.height-.5;
  ticket.style.transform="rotateY("+(x*-11)+"deg) rotateX("+(y*9)+"deg)";
 });
 ticket.addEventListener("mouseleave",function(){ticket.style.transition="transform .7s cubic-bezier(.22,1,.36,1)";ticket.style.transform="";setTimeout(function(){ticket.style.transition="";},720);});
}

$("faqList").innerHTML=FAQ.map(function(f){
 return '<div class="faq-item"><button type="button" class="faq-q" aria-expanded="false">'+esc(f[0])+
 '<span class="pm"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg></span></button>'+
 '<div class="faq-a"><p>'+esc(f[1])+"</p></div></div>";
}).join("");
$("faqList").addEventListener("click",function(e){
 var q=e.target.closest(".faq-q");if(!q)return;
 var item=q.parentNode,ans=item.querySelector(".faq-a"),open=item.classList.contains("open");
 document.querySelectorAll(".faq-item.open").forEach(function(it){it.classList.remove("open");it.querySelector(".faq-a").style.maxHeight="0";it.querySelector(".faq-q").setAttribute("aria-expanded","false");});
 if(!open){item.classList.add("open");ans.style.maxHeight=ans.scrollHeight+"px";q.setAttribute("aria-expanded","true");}
});
})();
</script>
<script src="/js/gsap.min.js" defer></script>
<script src="/js/ScrollTrigger.min.js" defer></script>
<script src="/js/afnan-motion.js?v=<?= @filemtime(__DIR__ . '/../js/afnan-motion.js') ?>" defer></script>
<script>document.addEventListener("DOMContentLoaded",function(){var A=window.AfnanMotion;if(A&&A.ok)A.auto({"cards": ".tcard"})});</script>
<?= $track ?>
</body>
</html>
