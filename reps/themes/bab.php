<?php
/*
 * Theme «باب» (care6) — Mahmoud's own one-page design (afnan_website.zip, 18 Dec 2026), adapted to the rep-site rules:
 * the rep's number only (WhatsApp, call, float, footer), every WhatsApp text ends with the site code, noindex, the rep's pixels,
 * no partners section, no customer quote, no Vision 2030 logo, no centre-wide numbers or social handle; FAQ comes from data.json
 * (or the rep's dashboard). Photos: reps/img/d6 (from the design), fonts: reps/fonts/thmanyah.
 */
if (!isset($rep, $data, $I)) { http_response_code(404); exit; }
if ($page !== 'home') { header('Location: ' . $u('/'), true, 302); exit; }
$cities = ['الرياض', 'جدة', 'مكة المكرمة', 'المدينة المنورة', 'الدمام', 'الخبر', 'القصيم', 'أبها', 'تبوك', 'حائل', 'جازان', 'نجران', 'الباحة', 'الجوف', 'عرعر', 'مدينة أخرى'];
$v = (string) @filemtime(__DIR__ . '/bab.css');
?><!doctype html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="robots" content="noindex, nofollow">
<meta name="color-scheme" content="light">
<meta name="theme-color" content="#06163f">
<link rel="icon" href="/img/mark.png">
<title><?= e(BRAND) ?> | رعاية طبية منزلية</title>
<meta name="description" content="<?= e(BRAND) ?> للخدمات الطبية المنزلية: تمريض ورعاية كبار السن وطب منزلي وعلاج طبيعي وتحاليل، باشتراك من شهر حتى سنة، في جميع مناطق المملكة.">
<link rel="preload" href="/fonts/thmanyah/thmanyah-sans-Black.woff2" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="/fonts/thmanyah/thmanyah-sans-Regular.woff2" as="font" type="font/woff2" crossorigin>
<script>document.documentElement.className+=' js';</script>
<link rel="stylesheet" href="/themes/bab.css?v=<?= e($v) ?>">
<?= $px ?>
</head>
<body class="bab">
<div id="progress"></div>
<header><div class="wrap nav">
  <a class="brand" href="#top"><img src="/img/mark.png" width="180" height="155" alt="شعار مركز أفنان الفائقة"><span><b>مركز أفنان الفائقة</b><span>للخدمات الطبية المنزلية</span></span></a>
  <nav aria-label="أقسام الموقع">
    <a href="#day">يوم مع أفنان</a><a href="#services">خدماتنا</a><a href="#programs">برامج الرعاية</a><a href="#faq">الأسئلة الشائعة</a>
  </nav>
  <img class="vision-mini" src="/img/vision-white.png" alt="رؤية السعودية 2030">
  <a class="btn btn-green" href="#book">اطلب الرعاية</a>
</div></header>

<main id="top">
<div class="hero">
  <div class="hero-txt">
    <div class="status"><span class="pulse-dot"></span> متاحون الآن · على مدار الساعة · جميع مناطق المملكة</div>
    <h1>
      <span class="line"><span style="--d:.1s">يُفتح الباب..</span></span>
      <span class="line"><span class="g" style="--d:.24s">وتبدأ الطمأنينة</span></span>
    </h1>
    <p>ممرضون وممرضات يقيمون مع المريض في بيته، باشتراك من شهر حتى سنة. كوادر مرخّصة، خطة رعاية واضحة، وتقارير دورية تصل الأسرة أولًا بأول.</p>
    <div class="cta">
      <a class="btn btn-green" href="#book">ابنِ خطة الرعاية</a>
      <a class="btn btn-ghost" href="#day">شوف يومًا مع أفنان</a>
    </div>
    <svg class="ecg" viewBox="0 0 430 54" aria-hidden="true"><path d="M2 30 H96 l12-16 14 34 12-42 12 24 H220 l12-16 14 34 12-42 12 24 H428"/></svg>
  </div>
  <div class="hero-img">
    <img src="/img/d6/hero.webp" srcset="/img/d6/hero-800.webp 800w, /img/d6/hero.webp 1100w" sizes="(max-width:760px) 100vw, 50vw" fetchpriority="high" decoding="async" alt="ممرضة من أفنان الفائقة تدخل منزلًا سعوديًا في ضوء الصباح">
    <div class="hero-cap"><b>من شهر حتى سنة</b><small>رعاية مقيمة حسب احتياج الحالة</small></div>
  </div>
</div>

<div class="marquee" aria-hidden="true"><div class="mq-track" id="mq"></div></div>

<section class="manifesto"><div class="wrap">
  <p id="manifesto">المريض ما يحتاج يترك سريره، ولا أهله، ولا ريحة بيته. إحنا اللي نجيه — بفريق صحي مرخّص، وأدوات معقّمة، ومتابعة ما تنقطع من أول يوم في الاشتراك إلى آخره.</p>
  <div class="nums">
    <div class="num-cell" data-reveal><b><span data-count="250">250</span><i>+</i></b><span>كادر صحي مرخّص ومدرّب</span></div>
    <div class="num-cell" data-reveal style="--d:.1s"><b><span data-count="13">13</span></b><span>منطقة نغطيها في المملكة</span></div>
    <div class="num-cell" data-reveal style="--d:.2s"><b>24<i>/7</i></b><span>خدمة على مدار الساعة</span></div>
    <div class="num-cell" data-reveal style="--d:.3s"><b><span data-count="17">17</span><i>+</i></b><span>خدمة طبية منزلية</span></div>
  </div>
</div></section>

<section class="day" id="day"><div class="wrap">
  <span class="eyebrow" style="color:var(--bright)" data-reveal>رعاية مقيمة، لا زيارة عابرة</span>
  <h2 data-reveal>يوم كامل في البيت،<br>من الفجر إلى النوم</h2>
  <p class="lead" data-reveal style="margin-top:18px">هذا الفرق بين زيارة منفردة واشتراك رعاية: وجه ثابت يعرف المريض، ويلاحظ أي تغيّر قبل ما يكبر.</p>
  <div class="day-grid">
    <div class="day-visual" aria-hidden="true">
      <img src="/img/d6/day1.webp" srcset="/img/d6/day1-800.webp 800w, /img/d6/day1.webp 1100w" sizes="(max-width:760px) 100vw, 50vw" loading="lazy" decoding="async" alt="" class="on">
      <img src="/img/d6/day2.webp" srcset="/img/d6/day2-800.webp 800w, /img/d6/day2.webp 1100w" sizes="(max-width:760px) 100vw, 50vw" loading="lazy" decoding="async" alt="">
      <img src="/img/d6/day3.webp" srcset="/img/d6/day3-800.webp 800w, /img/d6/day3.webp 1100w" sizes="(max-width:760px) 100vw, 50vw" loading="lazy" decoding="async" alt="">
      <img src="/img/d6/day4.webp" srcset="/img/d6/day4-800.webp 800w, /img/d6/day4.webp 1100w" sizes="(max-width:760px) 100vw, 50vw" loading="lazy" decoding="async" alt="">
      <div class="day-clock" id="clock">07:00</div>
    </div>
    <div id="chapters">
      <article class="chapter on" data-time="07:00">
        <img src="/img/d6/day1.webp" srcset="/img/d6/day1-800.webp 800w, /img/d6/day1.webp 1100w" sizes="(max-width:760px) 100vw, 50vw" loading="lazy" decoding="async" alt="ممرضة تقدّم الفطور لكبير سن في منزله">
        <div class="time">الصباح</div><h3>يبدأ اليوم على مهل</h3>
        <p>مساعدة في الاستحمام والملبس والوجبات، وأدوية الصباح في وقتها. لا استعجال، ولا وجه غريب كل يوم.</p>
      </article>
      <article class="chapter" data-time="12:30">
        <img src="/img/d6/day2.webp" srcset="/img/d6/day2-800.webp 800w, /img/d6/day2.webp 1100w" sizes="(max-width:760px) 100vw, 50vw" loading="lazy" decoding="async" alt="قياس سكر الدم لسيدة كبيرة في السن في المنزل">
        <div class="time">الظهر</div><h3>المؤشرات تحت العين</h3>
        <p>قياس الضغط والسكر والمؤشرات الحيوية، ومتابعة الجروح والمحاليل. أي تغيّر يُلاحظ بدري، قبل ما يحتاج المريض المستشفى.</p>
      </article>
      <article class="chapter" data-time="17:00">
        <img src="/img/d6/day3.webp" srcset="/img/d6/day3-800.webp 800w, /img/d6/day3.webp 1100w" sizes="(max-width:760px) 100vw, 50vw" loading="lazy" decoding="async" alt="جدة مع حفيدها والممرضة في مجلس المنزل">
        <div class="time">العصر</div><h3>والبيت يرجع بيتًا</h3>
        <p>وقت العائلة يظل للعائلة. الكادر موجود قريب، والمريض بين أهله وأحفاده بكرامة وراحة.</p>
      </article>
      <article class="chapter" data-time="23:00">
        <img src="/img/d6/day4.webp" srcset="/img/d6/day4-800.webp 800w, /img/d6/day4.webp 1100w" sizes="(max-width:760px) 100vw, 50vw" loading="lazy" decoding="async" alt="ممرضة بجانب سرير مريضة ليلًا">
        <div class="time">الليل</div><h3>وأنتم تنامون مطمئنين</h3>
        <p>مرافقة ليلية ومتابعة على مدار الساعة، وتقرير واضح يصل الأسرة. الرعاية ما تنام، عشان أنتم تقدرون.</p>
      </article>
    </div>
  </div>
</div></section>

<section id="services"><div class="wrap">
  <div class="svc-head">
    <div><span class="eyebrow" data-reveal>خدماتنا الطبية المنزلية</span>
    <h2 data-reveal>سبع عشرة خدمة،<br>تحت سقف واحد: بيتكم</h2></div>
    <p class="lead" data-reveal>من المولود في أسابيعه الأولى، إلى الوالدين في كبرهم. ينفّذها كادر صحي مرخّص بأدوات معقّمة، على مدار الساعة وفي جميع مناطق المملكة. اضغط أي خدمة لطلبها على واتساب.</p>
  </div>
  <div class="tabs" id="tabs" role="group" aria-label="تصنيفات الخدمات"></div>
  <p class="count" id="count"></p>
  <div class="rows" id="service-rows"></div>
</div></section>

<section class="programs" id="programs"><div class="wrap">
  <span class="eyebrow" data-reveal>برامج الرعاية</span>
  <h2 data-reveal>حالات تحتاج وقتًا أطول،<br>فنعطيها وقتها</h2>
  <p class="lead" data-reveal style="margin-top:18px">برامج منظّمة باشتراك من شهر واحد حتى سنة كاملة، مع تقارير دورية للأسرة.</p>
  <div class="collage">
    <article class="prog">
      <div class="ph" data-clip><img data-parallax="26" src="/img/d6/prog1.webp" srcset="/img/d6/prog1-800.webp 800w, /img/d6/prog1.webp 1100w" sizes="(max-width:760px) 100vw, 50vw" loading="lazy" decoding="async" alt="ممرضة تمسك يد سيدة كبيرة في السن في منزلها"></div>
      <div class="prog-meta" data-reveal><span class="n">01</span><div><h3>رعاية كبار السن</h3><p>ممرضة مقيمة، ومرافقة يومية، ومتابعة الأدوية والمؤشرات.</p><span class="tag">شهري أو سنوي</span></div></div>
    </article>
    <article class="prog">
      <div class="ph" data-clip><img data-parallax="26" src="/img/d6/prog2.webp" srcset="/img/d6/prog2-800.webp 800w, /img/d6/prog2.webp 1100w" sizes="(max-width:760px) 100vw, 50vw" loading="lazy" decoding="async" alt="ممرضة ترافق سيدة تمشي بالمشاية في ممر المنزل"></div>
      <div class="prog-meta" data-reveal><span class="n">02</span><div><h3>التأهيل الحركي</h3><p>جلسات علاج طبيعي متتابعة وتمارين منزلية وتقييم دوري للتقدم.</p><span class="tag">من شهر</span></div></div>
    </article>
    <article class="prog">
      <div class="ph" data-clip><img data-parallax="26" src="/img/d6/prog3.webp" srcset="/img/d6/prog3-800.webp 800w, /img/d6/prog3.webp 1100w" sizes="(max-width:760px) 100vw, 50vw" loading="lazy" decoding="async" alt="متابعة مريضة بعد الجراحة على أريكة منزلها"></div>
      <div class="prog-meta" data-reveal><span class="n">03</span><div><h3>ما بعد الجراحة</h3><p>عناية منتظمة بالجرح ومراقبة المؤشرات وتقارير دورية للأسرة.</p><span class="tag">من شهر</span></div></div>
    </article>
    <article class="prog">
      <div class="ph" data-clip><img data-parallax="26" src="/img/d6/prog4.webp" srcset="/img/d6/prog4-800.webp 800w, /img/d6/prog4.webp 1100w" sizes="(max-width:760px) 100vw, 50vw" loading="lazy" decoding="async" alt="متابعة سكر الدم لمريضة في مطبخ منزلها"></div>
      <div class="prog-meta" data-reveal><span class="n">04</span><div><h3>الأمراض المزمنة</h3><p>قياسات دورية وتحاليل منزلية وإرشاد لمرضى السكري والضغط.</p><span class="tag">شهري أو سنوي</span></div></div>
    </article>
  </div>
</div></section>

<section id="about"><div class="wrap">
  <div class="about-grid">
    <div class="about-imgs">
      <div class="ph a" data-clip><img data-parallax="22" src="/img/d6/about1.webp" srcset="/img/d6/about1-800.webp 800w, /img/d6/about1.webp 1100w" sizes="(max-width:760px) 100vw, 50vw" loading="lazy" decoding="async" alt="شعار أفنان الفائقة مطرّزًا على زي الممرضة"></div>
      <div class="ph b" data-clip style="--d:.18s"><img src="/img/d6/about2.webp" srcset="/img/d6/about2-800.webp 800w, /img/d6/about2.webp 1100w" sizes="(max-width:760px) 100vw, 50vw" loading="lazy" decoding="async" alt="يد ممرضة تمسك يد مريضة كبيرة في السن"></div>
    </div>
    <div>
      <span class="eyebrow" data-reveal>مركز أفنان الفائقة</span>
      <h2 data-reveal>فريق صحي متكامل،<br>يجيكم لين باب البيت</h2>
      <p class="lead" data-reveal style="margin-top:20px">نقدّم رعاية طبية وتمريضية وتأهيلية داخل المنزل، بكوادر مرخّصة وأدوات معقّمة. نصمّم الرعاية حسب حالة كل مريض واحتياج أسرته، ونتابع معكم بتقارير واضحة.</p>
      <ul class="checks">
        <li data-reveal><span class="check">✓</span> كوادر مرخّصة ومدرّبة</li>
        <li data-reveal style="--d:.08s"><span class="check">✓</span> ممرضون وممرضات حسب تفضيلكم</li>
        <li data-reveal style="--d:.16s"><span class="check">✓</span> خطة رعاية واضحة لكل مريض</li>
        <li data-reveal style="--d:.24s"><span class="check">✓</span> اشتراك من شهر حتى سنة</li>
      </ul>
    </div>
  </div>
  <h2 data-reveal style="margin-top:120px;font-size:clamp(28px,3.6vw,42px)">الرعاية تبدأ قبل ما نوصل بيتك</h2>
  <div class="steps">
    <div class="step" data-reveal><b>01</b><h3>مراجعة الحالة</h3><p>نراجع حالة المريض مع الأسرة قبل بدء الرعاية.</p></div>
    <div class="step" data-reveal style="--d:.12s"><b>02</b><h3>أدوات معقّمة</h3><p>أدوات أحادية الاستخدام مجهّزة لكل حالة.</p></div>
    <div class="step" data-reveal style="--d:.24s"><b>03</b><h3>مكافحة العدوى</h3><p>التزام كامل بإجراءات مكافحة العدوى.</p></div>
    <div class="step" data-reveal style="--d:.36s"><b>04</b><h3>تقارير دورية</h3><p>تقارير واضحة تصل الأسرة أولًا بأول.</p></div>
  </div>
</div></section>

<section style="padding-top:0" id="book"><div class="wrap">
  <div class="plan" data-reveal>
    <div>
      <span class="eyebrow" style="color:var(--bright)">ابدأ من هنا</span>
      <h2>وش تحتاج الحالة؟<br>وكم تبغى المدة؟</h2>
      <p class="lead" style="margin-top:18px">اختر الخدمة ومدة الاشتراك، ونجهّز لك رسالة الحجز على واتساب. مش متأكد؟ راسلنا ووصف لنا حالة المريض، ونرشّح لك الخدمة المناسبة.</p>
    </div>
    <form id="plan-form">
      <label for="b-service">الخدمة</label>
      <select id="b-service"></select>
      <label for="b-city" style="margin-top:22px">المدينة</label>
      <select id="b-city"><?php foreach ($cities as $c): ?><option><?= e($c) ?></option><?php endforeach; ?></select>
      <label style="margin-top:26px">مدة الاشتراك</label>
      <div class="durs" id="durs" role="group" aria-label="مدة الاشتراك"></div>
      <div class="arc"><i id="arc"></i></div>
      <a class="btn btn-green" id="b-send" target="_blank" rel="noopener" href="<?= e($wa) ?>">احجز عبر واتساب</a>
      <p class="plan-note">خدماتنا باشتراك فقط، من شهر واحد حتى سنة كاملة · يرد فريقنا على مدار الساعة</p>
    </form>
  </div>
</div></section>

<section style="padding-top:20px"><div class="wrap">
  <div class="vision-top">
    <div><span class="eyebrow" data-reveal>رعاية منزلية بطموح رؤية المملكة 2030</span>
    <h2 data-reveal>جودة الحياة تبدأ من البيت</h2>
    <p class="lead" data-reveal style="margin-top:16px">فنقدّم رعاية متكاملة لأهلنا في راحة بيوتهم، في جميع مناطق المملكة، بما يتماشى مع مستهدفات رؤية المملكة 2030.</p></div>
    <div class="vlogo" data-reveal><img src="/img/vision-white.png" alt="رؤية السعودية 2030"></div>
  </div>
  <div class="vlist">
    <div class="vitem" data-reveal><span class="n">01</span><h3>رعاية أقرب إلى المنزل</h3><p>برنامج تحوّل القطاع الصحي يقرّب الرعاية من بيت المريض، وهذا شغلنا كل يوم.</p></div>
    <div class="vitem" data-reveal><span class="n">02</span><h3>جودة الحياة</h3><p>يتعافى المريض ويعيش أيامه بين أهله، بكرامة وراحة.</p></div>
    <div class="vitem" data-reveal><span class="n">03</span><h3>الوقاية قبل العلاج</h3><p>متابعة يومية للمؤشرات الحيوية تكشف أي تغيّر بدري، قبل ما يحتاج المريض المستشفى.</p></div>
  </div>
</div></section>



<section id="faq" style="padding-top:20px"><div class="wrap faq-grid">
  <div><span class="eyebrow" data-reveal>الأسئلة الشائعة</span>
  <h2 data-reveal>عندك سؤال<br>قبل الحجز؟</h2>
  <p class="lead" data-reveal style="margin-top:16px">هذه أكثر الأسئلة اللي تصلنا. وإذا ما لقيت إجابتك، فريقنا يرد عليك مباشرة على مدار الساعة.</p>
  <p class="phone-big" data-reveal><a href="<?= e($tel) ?>"><bdi dir="ltr"><?= e($shown) ?></bdi></a></p></div>
  <div id="faq-list"></div>
</div></section>

<section style="padding:0"><div class="wrap">
  <div class="final" data-clip>
    <img src="/img/d6/final.webp" srcset="/img/d6/final-800.webp 800w, /img/d6/final.webp 1100w" sizes="(max-width:760px) 100vw, 50vw" loading="lazy" decoding="async" alt="كبير سن يمشي في منزله بمرافقة ممرضة أفنان">
    <div class="txt">
      <h2>أفنان الفائقة..<br>رعايتهم في راحة بيتهم</h2>
      <p>كلّمنا الآن، ونرتّب لك الرعاية المناسبة في أقرب وقت، في جميع مناطق المملكة.</p>
      <div class="phone-big"><a href="<?= e($tel) ?>"><bdi dir="ltr"><?= e($shown) ?></bdi></a></div>
      <div class="cta"><a class="btn btn-green" target="_blank" rel="noopener" href="<?= e($wa) ?>">راسلنا على واتساب</a><a class="btn btn-ghost" href="<?= e($tel) ?>">اتصال مباشر</a></div>
    </div>
  </div>
</div></section>
</main>

<footer><div class="wrap">
  <div class="foot">
    <div><img class="logo" src="/img/d6/logo-w.png" width="300" height="351" loading="lazy" alt="مركز أفنان الفائقة للخدمات الطبية المنزلية">
      <p>تمريض منزلي، رعاية كبار السن، علاج طبيعي، تحاليل منزلية ورعاية الأم والمولود باشتراك من شهر حتى سنة، على مدار الساعة في جميع مناطق المملكة.</p>
      <img src="/img/vision-white.png" alt="رؤية السعودية 2030" style="width:130px;margin-top:18px"></div>
    <div><h3>تواصل معنا</h3>
      <span>على مدار الساعة، طوال الأسبوع</span>
      <a class="num" target="_blank" rel="noopener" href="<?= e($wa) ?>">واتساب: <bdi dir="ltr"><?= e($shown) ?></bdi></a>
      <a class="num" href="<?= e($tel) ?>">اتصال: <bdi dir="ltr"><?= e($shown) ?></bdi></a></div>
    <div><h3>محتوى الموقع</h3>
      <a href="#services">خدماتنا</a><a href="#programs">برامج الرعاية</a><a href="#faq">الأسئلة الشائعة</a><a href="#book">اطلب الرعاية</a></div>
  </div>
  <div class="copy"><span>© <?= date('Y') ?> مركز أفنان الفائقة للخدمات الطبية المنزلية</span><span>جميع مناطق المملكة العربية السعودية · على مدار الساعة</span></div>
</div></footer>

<a class="wa-float" target="_blank" rel="noopener" aria-label="تواصل عبر واتساب" href="<?= e($wa) ?>">
<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5.1-1.3A10 10 0 1 0 12 2zm5.2 14.2c-.2.6-1.3 1.2-1.8 1.2-.5.1-1 .2-3.4-.7-2.9-1.2-4.7-4.1-4.9-4.3-.1-.2-1.1-1.5-1.1-2.9s.7-2 1-2.3c.2-.3.5-.3.7-.3h.5c.2 0 .4 0 .6.5l.9 2.1c.1.2.1.4 0 .6l-.4.6-.4.5c-.1.1-.3.3-.1.6.2.3.8 1.3 1.7 2.1 1.2 1 2.1 1.4 2.4 1.5.3.1.5.1.7-.1l1-1.2c.2-.3.4-.2.7-.1l2.1 1c.3.2.5.3.6.4 0 .1 0 .7-.2 1.2z"/></svg></a>

<script>
var SERVICES=[
["الخدمات الطبية","الطبيب المنزلي","طبيب متابع لحالتك وحالة أفراد أسرتك في المنزل."],
["الخدمات الطبية","الاستشارات والمتابعة الطبية","استشارة ومتابعة طبية لحالتك مع توصيات مكتوبة."],
["التمريض المنزلي","التمريض المنزلي","رعاية تمريضية احترافية على يد ممرضين مرخّصين في منزلك."],
["التمريض المنزلي","الرعاية التمريضية المستمرة","متابعة تمريضية ممتدة لحالات تحتاج إشرافًا دائمًا."],
["التمريض المنزلي","الرعاية المنزلية المقيمة","ممرض أو مقدم رعاية مقيم داخل المنزل، بعقود شهرية أو سنوية."],
["كبار السن","رعاية كبار السن","رعاية شاملة تحفظ كرامة كبار السن وراحتهم."],
["كبار السن","المساعدة في الأنشطة اليومية","دعم في الاستحمام والملبس والتنقل والوجبات."],
["كبار السن","المتابعة والرعاية المنزلية","متابعة دورية للمؤشرات الحيوية والأدوية."],
["كبار السن","المرافقة والرعاية اليومية","مرافق صحي يقضي اليوم مع المسن."],
["الأم والمولود","رعاية الأم والمولود","عناية متخصصة بالمولود في أسابيعه الأولى."],
["العلاج الطبيعي والتأهيل","العلاج الطبيعي المنزلي","جلسات علاج طبيعي بأجهزة وتمارين داخل منزلك."],
["العلاج الطبيعي والتأهيل","التأهيل بعد العمليات","تأهيل حركي آمن بعد التدخلات الجراحية."],
["العلاج الطبيعي والتأهيل","التأهيل بعد الإصابات","عودة تدريجية للحركة بعد الإصابات الرياضية أو الحوادث."],
["العلاج الطبيعي والتأهيل","برامج تحسين الحركة","برامج لتحسين التوازن والمشي والقدرة البدنية."],
["التحاليل والأشعة","التحاليل والفحوصات المنزلية","إجراء التحاليل المخبرية في منزلك وتسليم النتائج."],
["التحاليل والأشعة","سحب العينات","سحب عينات الدم والعينات المخبرية في المنزل."],
["التحاليل والأشعة","الأشعة المنزلية","تصوير الأشعة في البيت، من غير ما يتحرك المريض للمستشفى."]];
var FAQ=<?= json_encode(array_map(fn($f) => [(string) $f['q'], (string) $f['a']], $data['faq']), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?>;
var PHONE=<?= json_encode((string) $rep['phone']) ?>,CODE=<?= json_encode((string) $rep['code']) ?>;
function wa(m){return "https://wa.me/"+PHONE+"?text="+encodeURIComponent(m+"\n("+CODE+")")}
var reduced=window.matchMedia("(prefers-reduced-motion: reduce)").matches;
var words=["تمريض منزلي","رعاية كبار السن","علاج طبيعي","تحاليل منزلية","رعاية الأم والمولود","أشعة منزلية","رعاية مقيمة","على مدار الساعة"];
var half=words.map(function(w){return "<span>"+w+"<i></i></span>"}).join("");
document.getElementById("mq").innerHTML=half+half;
var cats=["كل الخدمات"];SERVICES.forEach(function(s){if(cats.indexOf(s[0])<0)cats.push(s[0])});
var tabs=document.getElementById("tabs"),rowsEl=document.getElementById("service-rows"),count=document.getElementById("count");
function pad(n){return (n<10?"0":"")+n}
function render(cat){
  var rows=SERVICES.map(function(s,i){return {s:s,i:i}}).filter(function(r){return cat==="كل الخدمات"||r.s[0]===cat});
  count.textContent=rows.length+" خدمة · كادر صحي مرخّص · أدوات معقّمة";
  rowsEl.innerHTML=rows.map(function(r,k){
    return '<a class="row" style="--d:'+(Math.min(k,10)*0.055)+'s" target="_blank" rel="noopener" href="'+wa("السلام عليكم، أرغب في الاستفسار عن خدمة: "+r.s[1])+'">'
      +'<span class="no">'+pad(r.i+1)+'</span>'
      +'<span><span class="cat">'+r.s[0]+'</span><h3>'+r.s[1]+'</h3></span>'
      +'<p>'+r.s[2]+'</p><span class="arr" aria-hidden="true">←</span></a>';
  }).join("");
  Array.prototype.forEach.call(tabs.children,function(b){b.setAttribute("aria-pressed",b.textContent===cat?"true":"false")});
  if(window.__kash)__kash(rowsEl);
}
cats.forEach(function(c){var b=document.createElement("button");b.className="tab";b.type="button";b.textContent=c;b.onclick=function(){render(c)};tabs.appendChild(b)});
render("كل الخدمات");
document.getElementById("faq-list").innerHTML=FAQ.map(function(f,i){
  var x=function(s){return String(s).replace(/[&<>"]/g,function(c){return {"&":"&amp;","<":"&lt;",">":"&gt;","\"":"&quot;"}[c]})};return "<details"+(i===0?" open":"")+"><summary>"+x(f[0])+"</summary><p>"+x(f[1])+"</p></details>"}).join("");
var sel=document.getElementById("b-service"),send=document.getElementById("b-send"),arc=document.getElementById("arc");
sel.innerHTML=SERVICES.map(function(s){return "<option>"+s[1]+"</option>"}).join("")+"<option>خدمة أخرى</option>";
sel.value="رعاية كبار السن";
var DURS=[["شهر","واحد","شهر واحد",8],["3","أشهر","ثلاثة أشهر",25],["6","أشهر","ستة أشهر",50],["سنة","كاملة","سنة كاملة",100]];
var durValue="شهر واحد",dursEl=document.getElementById("durs");
var city=document.getElementById("b-city");
function update(){send.href=wa("السلام عليكم، أرغب في حجز خدمة: "+sel.value+"\nمدة الاشتراك: "+durValue+"\nالمدينة: "+city.value)}
DURS.forEach(function(d,i){
  var b=document.createElement("button");b.type="button";b.className="dur";
  b.innerHTML="<b>"+d[0]+"</b>"+d[1];b.setAttribute("aria-pressed",i===0?"true":"false");
  b.onclick=function(){durValue=d[2];arc.style.width=d[3]+"%";
    Array.prototype.forEach.call(dursEl.children,function(x){x.setAttribute("aria-pressed","false")});
    b.setAttribute("aria-pressed","true");update()};
  dursEl.appendChild(b);
});
sel.onchange=update;city.onchange=update;update();
document.getElementById("plan-form").addEventListener("submit",function(e){e.preventDefault()});
function countUp(el){
  var end=+el.getAttribute("data-count");if(reduced){el.textContent=end;return}
  var t0=null;
  function tick(t){if(!t0)t0=t;var p=Math.min((t-t0)/1600,1);
    el.textContent=Math.round(end*(1-Math.pow(1-p,4)));
    if(p<1)requestAnimationFrame(tick)}
  requestAnimationFrame(tick);
}
var io=new IntersectionObserver(function(es){
  es.forEach(function(e){if(!e.isIntersecting)return;
    e.target.classList.add("in");
    e.target.querySelectorAll("[data-count]").forEach(countUp);
    io.unobserve(e.target)});
},{threshold:.12,rootMargin:"0px 0px -6% 0px"});
document.querySelectorAll("[data-reveal]").forEach(function(el){io.observe(el)});
// a clipped element has no visible area, so IntersectionObserver never fires on it: watch its parent instead
var clips=Array.prototype.slice.call(document.querySelectorAll("[data-clip]"));
var cio2=new IntersectionObserver(function(es){es.forEach(function(e){if(!e.isIntersecting)return;
  clips.forEach(function(c){if(c.parentElement===e.target)c.classList.add("in")});cio2.unobserve(e.target)})},{threshold:0,rootMargin:"0px 0px -8% 0px"});
clips.forEach(function(c){cio2.observe(c.parentElement)});
var chapters=Array.prototype.slice.call(document.querySelectorAll(".chapter"));
var visuals=Array.prototype.slice.call(document.querySelectorAll(".day-visual img"));
var clock=document.getElementById("clock");
var cio=new IntersectionObserver(function(es){
  es.forEach(function(e){if(!e.isIntersecting)return;
    var i=chapters.indexOf(e.target);
    chapters.forEach(function(c,k){c.classList.toggle("on",k===i)});
    visuals.forEach(function(v,k){v.classList.toggle("on",k===i)});
    clock.textContent=e.target.getAttribute("data-time")});
},{rootMargin:"-42% 0px -42% 0px"});
chapters.forEach(function(c){cio.observe(c)});
var man=document.getElementById("manifesto");
man.innerHTML=man.textContent.trim().split(/\s+/).map(function(w){
  return '<span class="w'+(w.indexOf("نجيه")>=0||w.indexOf("إحنا")>=0?" hl":"")+'">'+w+"</span>"}).join(" ");
var mwords=Array.prototype.slice.call(man.querySelectorAll(".w"));
var px=Array.prototype.slice.call(document.querySelectorAll("[data-parallax]"));
var bar=document.getElementById("progress");
function frame(){
  var max=document.documentElement.scrollHeight-innerHeight;
  bar.style.transform="scaleX("+(max>0?window.scrollY/max:0)+")";
  if(!reduced){
    px.forEach(function(img){
      var r=img.parentElement.getBoundingClientRect();
      if(r.bottom<-80||r.top>innerHeight+80)return;
      var p=(r.top+r.height/2-innerHeight/2)/innerHeight;
      var amt=+img.getAttribute("data-parallax");
      img.style.transform="scale(1.14) translateY("+(-p*amt).toFixed(1)+"px)";
    });
    var mr=man.getBoundingClientRect();
    var p=Math.max(0,Math.min(1,(innerHeight*0.88-mr.top)/(innerHeight*0.6)));
    mwords.forEach(function(w,i){w.style.opacity=(i/mwords.length<p?1:0.13)});
  }
  requestAnimationFrame(frame);
}
if(reduced){mwords.forEach(function(w){w.style.opacity=1})}
requestAnimationFrame(frame);
/* kashida: a tatweel before the last letter of the last word on every line of the bold headings */
(function(){
  var DUAL="بتثجحخسشصضطظعغفقكلمنهيىئ",AR=/[\u0621-\u064A]/,DIA=/[\u064B-\u065F\u0670]/;
  function stretch(w){
    var c=w.split(""),idx=[];for(var i=0;i<c.length;i++){if(AR.test(c[i]))idx.push(i)}
    for(var k=idx.length-2;k>=0;k--){var i=idx[k];if(DUAL.indexOf(c[i])<0)continue;
      var j=i+1;while(j<c.length&&DIA.test(c[j]))j++;
      c.splice(j,0,"\u0640\u0640");return c.join("")}
    return w}
  function line(t){return t.replace(/([\u0621-\u064A\u064B-\u065F\u0670]+)([^\u0621-\u064A\u064B-\u065F\u0670]*)$/,function(m,w,tail){return stretch(w)+tail})}
  window.__kash=function(root){
    (root||document).querySelectorAll("h1,h2,h3").forEach(function(h){
      if(h.dataset.k)return;h.dataset.k=1;
      var tw=document.createTreeWalker(h,NodeFilter.SHOW_TEXT),nodes=[],n;while(n=tw.nextNode())if(n.nodeValue.trim())nodes.push(n);
      nodes.forEach(function(t){t.nodeValue=line(t.nodeValue.replace(/\s+$/,""))+(t.nodeValue.match(/\s+$/)||[""])[0]});
    });
  };
  __kash();
})();
var waf=document.querySelector(".wa-float"),hero=document.querySelector(".hero");
function wchk(){if(waf)waf.classList.toggle("show",scrollY>(hero?hero.offsetTop+hero.offsetHeight-innerHeight*0.4:innerHeight*0.8))}
addEventListener("scroll",wchk,{passive:true});addEventListener("resize",wchk);wchk();
</script>
<script src="/js/gsap.min.js" defer></script>
<script src="/js/ScrollTrigger.min.js" defer></script>
<script src="/js/afnan-motion.js?v=<?= @filemtime(__DIR__ . '/../js/afnan-motion.js') ?>" defer></script>
<script>document.addEventListener("DOMContentLoaded",function(){var A=window.AfnanMotion;if(A&&A.ok)A.auto({"cards": ".plan, .prog, .step"})});</script>
<?= $track ?>
</body>
</html>
