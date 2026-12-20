<?php
/*
 * Theme «باب ١٠» (care10) — Mahmoud's own app-style one-page design (afnan_care10_website_v2.zip, 19 Dec 2026), adapted to the rep-site
 * rules: the rep's number only (header call, quick actions, booking, contact, footer), every WhatsApp text ends with the site code,
 * noindex, the rep's pixels, no Vision 2030 logo, no centre-wide numbers, 18-number list, social handle or "verify on the unified
 * number" line; FAQ comes from data.json (or the rep's dashboard). Photos: reps/img/d10, fonts: reps/fonts/thmanyah.
 */
if (!isset($rep, $data, $I)) { http_response_code(404); exit; }
if ($page !== 'home') { header('Location: ' . $u('/'), true, 302); exit; }
$v = (string) @filemtime(__DIR__ . '/bab10.css');
?><!doctype html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="robots" content="noindex, nofollow">
<meta name="theme-color" content="#01246F">
<link rel="icon" href="/img/mark.png">
<title><?= e(BRAND) ?> | الرعاية الصحية المنزلية</title>
<meta name="description" content="<?= e(BRAND) ?> للخدمات الطبية المنزلية: تمريض ورعاية منزلية مرخّصة، باشتراك من شهر حتى سنة، في جميع مناطق المملكة، على مدار الساعة.">
<link rel="preload" href="/fonts/thmanyah/thmanyah-sans-Black.woff2" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="/fonts/thmanyah/thmanyah-sans-Regular.woff2" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="/themes/bab10.css?v=<?= e($v) ?>">
<?= $px ?>
</head>
<body>

<header id="hdr">
  <div class="hbar">
    <a class="brand" href="#top" aria-label="مركز أفنان الفائقة للخدمات الطبية">
      <img class="logo" src="/img/d10/logo.png" alt="شعار مركز أفنان الفائقة للخدمات الطبية">
      <span class="bt"><b>أفنان الفائقة</b><span>للخدمات الطبية المنزلية</span></span>
    </a>
    <nav class="hnav" aria-label="التنقل الرئيسي">
      <a href="#services">الخدمات</a>
      <a href="#book">احجز رعاية</a>
      <a href="#coverage">التغطية</a>
      <a href="#contact">تواصل معنا</a>
    </nav>
    <div class="hsp"></div>
    <span class="live"><i></i>متاحون الآن <span class="num">24/7</span></span>
    <a class="hcall" href="<?= e($tel) ?>" aria-label="اتصل بنا">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
    </a>
  </div>
</header>

<main id="top">
  <div class="hero">
    <div class="wrap hero-grid">
      <div>
        <span class="greet"><img src="/img/vision.png" alt="رؤية السعودية 2030">منشأة مرخّصة من وزارة الصحة</span>
        <h1 style="margin-top:18px">العناية توصـــل<br><span class="g">لين باب البيـــت</span></h1>
        <p class="hero-sub" style="margin-top:16px">تمريض ورعاية طبية منزلية من <b>مركز أفنان الفائقة</b> — فريق ثابت يعرف أهلك بالاسم، ويتابع حالتهم أولًا بأول، في جميع مناطق المملكة وعلى مدار الساعة.</p>
        <form class="searchbar" id="searchForm" style="margin-top:22px" role="search">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
          <input id="searchInput" type="search" placeholder="وش تحتاج اليوم؟ جرّب: تمريض، تحاليل…" aria-label="ابحث عن خدمة">
          <button type="submit">ابحث</button>
        </form>
        <div class="quick">
          <a class="qa" href="#book"><span class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="3"/><path d="M16 2v4M8 2v4M3 10h18M9 16l2 2 4-4"/></svg></span>احجز رعاية</a>
          <a class="qa" href="<?= e($tel) ?>"><span class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"/></svg></span>اتصل الآن</a>
          <a class="qa" target="_blank" rel="noopener" href="<?= e($wa) ?>"><span class="ic"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M17.47 14.38c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.64.07-.3-.15-1.25-.46-2.39-1.47-.88-.79-1.47-1.76-1.65-2.06-.17-.3-.02-.46.13-.6.13-.14.3-.35.45-.52.15-.18.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.8.37-.27.3-1.04 1.02-1.04 2.5 0 1.47 1.07 2.9 1.22 3.1.15.2 2.11 3.22 5.1 4.51.71.31 1.27.49 1.7.63.72.23 1.37.2 1.88.12.58-.09 1.76-.72 2.01-1.42.25-.7.25-1.29.17-1.42-.07-.13-.27-.2-.57-.35M12.05 21.79h-.01a9.87 9.87 0 0 1-5.03-1.38l-.36-.21-3.74.98 1-3.65-.24-.37a9.86 9.86 0 0 1-1.51-5.26c0-5.45 4.44-9.88 9.9-9.88a9.82 9.82 0 0 1 9.88 9.89c0 5.45-4.44 9.88-9.89 9.88m8.42-18.3A11.82 11.82 0 0 0 12.05 0C5.5 0 .16 5.34.16 11.9c0 2.1.55 4.14 1.59 5.95L.06 24l6.3-1.65a11.9 11.9 0 0 0 5.68 1.45h.01c6.55 0 11.89-5.34 11.89-11.9 0-3.18-1.24-6.16-3.48-8.41"/></svg></span>واتساب</a>
          <a class="qa" href="#coverage"><span class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg></span>مناطق التغطية</a>
        </div>
      </div>
      <div class="hero-photo">
        <img src="/img/d10/door.webp" alt="ممرضة أفنان بالسكراب الكحلي وشعار المركز مطرز على صدرها تصل إلى باب بيت عميل سعودي ويستقبلها ابنه بابتسامة" fetchpriority="high">
        <div class="chip-float cf-1"><span class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-3.6 8-10V5l-8-3-8 3v7c0 6.4 8 10 8 10Z"/><path d="m9 11.5 2 2 4-4"/></svg></span><span>مرخّصة رسميًا<small>من وزارة الصحة السعودية</small></span></div>
        <div class="hero-cap"><b>نطرق الباب… ونبدأ الطمأنينة</b><span>كوادر صحية مرخّصة تصل إلى بيتك أينما كنت</span></div>
        <div class="chip-float cf-2"><span class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg></span><span><span class="num">+250</span> كادرًا صحيًا<small>ممرضون وممرضات وأطباء</small></span></div>
      </div>
    </div>
    <div class="wrap">
      <div class="bento">
        <div class="stat navy rv"><b class="num"><span data-count="17">0</span></b><span>خدمة طبية منزلية</span></div>
        <div class="stat green rv"><b class="num">+<span data-count="250">0</span></b><span>كادر صحي مرخّص</span></div>
        <div class="stat white rv"><b class="num"><span data-count="13">0</span></b><span>منطقة نغطيها في المملكة</span></div>
        <div class="stat sky rv"><b class="num">24/7</b><span>رعاية على مدار الساعة</span></div>
      </div>
    </div>
  </div>

  <!-- ===== Needs ===== -->
  <section class="sec" id="needs">
    <div class="wrap">
      <div class="sec-head rv">
        <span class="tag">من وين نبدأ؟</span>
        <h2>اختر احتياجك… ونرشّح لك الرعاية المناسبة</h2>
        <p>اضغط على الحالة الأقرب لأهلك، ونقول لك أي خدمة تناسبهم بالضبط.</p>
      </div>
      <div class="needs rv" id="needsRow" role="group" aria-label="اختر الاحتياج"></div>
      <div class="reco rv" id="recoCard">
        <div>
          <span class="r-tag">الخدمة المرشّحة لك</span>
          <h3 id="recoTitle">رعاية كبار السن</h3>
          <p id="recoText">رعاية شاملة تحفظ كرامة كبار السن وراحتهم، بوجه ثابت يعرفهم بالاسم وعاداتهم ومواعيد أدويتهم، وتقارير تطمئن الأسرة أولًا بأول.</p>
        </div>
        <button class="btn btn-green" id="recoBtn" type="button">احجز هذه الرعاية
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5m6-7-7 7 7 7"/></svg>
        </button>
      </div>
    </div>
  </section>

  <!-- ===== Booking ===== -->
  <section class="sec" id="book">
    <div class="wrap">
      <div class="book rv">
        <h2>احجز رعايتك في ثلاث خطوات</h2>
        <p class="b-sub">اختر الخدمة والمنطقة ومدة الاشتراك، ويوصلك تأكيدنا على واتساب. الاشتراكات من شهر واحد حتى سنة كاملة.</p>
        <div class="steps-bar" aria-hidden="true">
          <div class="sdot done" id="sd1"><i></i></div>
          <div class="sdot" id="sd2"><i></i></div>
          <div class="sdot" id="sd3"><i></i></div>
        </div>
        <p class="step-label" id="stepLabel">الخطوة <span>1 من 3</span> — وش الخدمة اللي تحتاجها؟</p>

        <div class="panel on" id="panel1">
          <div class="opt-grid" id="svcOpts" role="group" aria-label="اختر الخدمة"></div>
          <div class="book-nav">
            <button class="btn btn-green" type="button" data-next="2">التالي: المنطقة والمدة
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5m6-7-7 7 7 7"/></svg>
            </button>
          </div>
        </div>

        <div class="panel" id="panel2">
          <p style="font-weight:900;margin-bottom:10px">المنطقة</p>
          <div class="opt-grid" id="areaOpts" role="group" aria-label="اختر المنطقة"></div>
          <p style="font-weight:900;margin:20px 0 10px">مدة الاشتراك</p>
          <div class="opt-grid" id="durOpts" role="group" aria-label="اختر مدة الاشتراك"></div>
          <p style="font-weight:900;margin:20px 0 10px">تفضيل مقدم الرعاية</p>
          <div class="opt-grid" id="prefOpts" role="group" aria-label="اختر تفضيل مقدم الرعاية"></div>
          <div class="book-nav">
            <button class="btn btn-back" type="button" data-next="1" aria-label="رجوع">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14m-6-7 7 7-7 7"/></svg>
            </button>
            <button class="btn btn-green" type="button" data-next="3">التالي: تأكيد الطلب
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5m6-7-7 7 7 7"/></svg>
            </button>
          </div>
        </div>

        <div class="panel" id="panel3">
          <div class="summary">
            <div class="row"><span>الخدمة</span><b id="sumService">رعاية كبار السن</b></div>
            <div class="row"><span>المنطقة</span><b id="sumArea">الرياض</b></div>
            <div class="row"><span>مدة الاشتراك</span><b id="sumDur">شهر واحد</b></div>
            <div class="row"><span>مقدم الرعاية</span><b id="sumPref">ممرضة</b></div>
          </div>
          <div class="book-nav">
            <button class="btn btn-back" type="button" data-next="2" aria-label="رجوع">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14m-6-7 7 7-7 7"/></svg>
            </button>
            <a class="btn btn-green" id="waSend" target="_blank" rel="noopener" href="<?= e($wa) ?>">أرسل الطلب واتساب
              <svg viewBox="0 0 24 24" fill="currentColor"><path d="M17.47 14.38c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.64.07-.3-.15-1.25-.46-2.39-1.47-.88-.79-1.47-1.76-1.65-2.06-.17-.3-.02-.46.13-.6.13-.14.3-.35.45-.52.15-.18.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.8.37-.27.3-1.04 1.02-1.04 2.5 0 1.47 1.07 2.9 1.22 3.1.15.2 2.11 3.22 5.1 4.51.71.31 1.27.49 1.7.63.72.23 1.37.2 1.88.12.58-.09 1.76-.72 2.01-1.42.25-.7.25-1.29.17-1.42-.07-.13-.27-.2-.57-.35M12.05 21.79h-.01a9.87 9.87 0 0 1-5.03-1.38l-.36-.21-3.74.98 1-3.65-.24-.37a9.86 9.86 0 0 1-1.51-5.26c0-5.45 4.44-9.88 9.9-9.88a9.82 9.82 0 0 1 9.88 9.89c0 5.45-4.44 9.88-9.89 9.88m8.42-18.3A11.82 11.82 0 0 0 12.05 0C5.5 0 .16 5.34.16 11.9c0 2.1.55 4.14 1.59 5.95L.06 24l6.3-1.65a11.9 11.9 0 0 0 5.68 1.45h.01c6.55 0 11.89-5.34 11.89-11.9 0-3.18-1.24-6.16-3.48-8.41"/></svg>
            </a>
          </div>
          <p style="margin-top:14px;font-size:13.5px;opacity:.75;font-weight:500">أو اتصل بنا على <a href="<?= e($tel) ?>" style="font-weight:900;text-decoration:underline"><span class="num"><bdi dir="ltr"><?= e($shown) ?></bdi></span></a> ويتواصل معك فريقنا لتأكيد التفاصيل.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== Services ===== -->
  <section class="sec" id="services">
    <div class="wrap">
      <div class="sec-head rv">
        <span class="tag">خدماتنا</span>
        <h2>سبع عشرة خدمة… كلها عندك في البيت</h2>
        <p>صفِّ حسب نوع الرعاية أو ابحث، واضغط أي خدمة لتبدأ حجزها مباشرة.</p>
      </div>
      <div class="filters rv" id="filters" role="group" aria-label="تصفية الخدمات"></div>
      <div class="svc-list" id="svcList"></div>
    </div>
  </section>

  <!-- ===== Stories ===== -->
  <section class="sec" id="stories">
    <div class="wrap">
      <div class="sec-head rv">
        <span class="tag">من بيوت أهلنا</span>
        <h2>الرعاية كما تُعاش… لا كما تُوصف</h2>
      </div>
      <div class="stories">
        <article class="story rv">
          <img src="/img/d10/sugar.webp" alt="ممرضة أفنان بشعار المركز على سكرابها تقيس سكر الدم لوالدة سعودية بالعباية السوداء في صالة بيتها" loading="lazy">
          <div class="in">
            <span class="tag2">متابعة السكري والضغط</span>
            <h3>قياساتها اليومية… من غير مشاوير</h3>
            <p>متابعة دورية للمؤشرات الحيوية والأدوية في بيتها، ونتائج موثّقة تصل الأسرة أولًا بأول.</p>
            <button class="btn btn-green" type="button" data-book="المتابعة والرعاية المنزلية">احجز المتابعة</button>
          </div>
        </article>
        <article class="story rv">
          <img src="/img/d10/physio.webp" alt="أخصائي علاج طبيعي من أفنان بشعار المركز على سكرابه يدرّب شابًا سعوديًا على تأهيل الركبة في بيته" loading="lazy">
          <div class="in">
            <span class="tag2">العلاج الطبيعي والتأهيل</span>
            <h3>الخطوة ترجع… في البيت نفسه</h3>
            <p>جلسات تأهيل حركي آمن بعد العمليات والإصابات، خطوة بعد خطوة حتى يثبت المشي ويعود التوازن.</p>
            <button class="btn btn-green" type="button" data-book="العلاج الطبيعي المنزلي">احجز التأهيل</button>
          </div>
        </article>
        <article class="story rv">
          <img src="/img/d10/garden.webp" alt="ممرضة أفنان بشعار المركز على سكرابها تساند والدًا سعوديًا بالثوب الأبيض في مشيه بحديقة بيته وقت الغروب" loading="lazy">
          <div class="in">
            <span class="tag2">رعاية كبار السن</span>
            <h3>يمشي في حديقته… ويدٌ تسنده</h3>
            <p>مرافقة يومية تحفظ كرامته واستقلاله، في بيته وبين أهله، بخصوصية تامة.</p>
            <button class="btn btn-green" type="button" data-book="رعاية كبار السن">احجز رعاية كبار السن</button>
          </div>
        </article>
      </div>
    </div>
  </section>

  <!-- ===== Coverage ===== -->
  <section class="sec" id="coverage">
    <div class="wrap">
      <div class="sec-head rv">
        <span class="tag">التغطية</span>
        <h2>نوصل لجميع مناطق المملكة</h2>
        <p>اختر منطقتك وسيُضاف اختيارك إلى طلب الحجز تلقائيًا.</p>
      </div>
      <div class="areas rv" id="areasRow" role="group" aria-label="اختر المنطقة"></div>
      <div class="cover-note rv">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/></svg>
        <span>نرسل الممرضين والممرضات والكوادر الصحية إلى مختلف مناطق المملكة العربية السعودية، باشتراكات من شهر واحد حتى سنة كاملة.</span>
      </div>
    </div>
  </section>

  <!-- ===== How ===== -->
  <section class="sec" id="how">
    <div class="wrap">
      <div class="sec-head rv">
        <span class="tag">كيف نبدأ؟</span>
        <h2>ثلاث خطوات… ويبدأ فريقك</h2>
      </div>
      <div class="how">
        <div class="hstep rv"><span class="n num">1</span><div><h3>احجز أو راسلنا</h3><p>اختر الخدمة والمنطقة ومدة الاشتراك من نموذج الحجز، أو راسلنا واتساب مباشرة.</p></div></div>
        <div class="hstep rv"><span class="n num">2</span><div><h3>نؤكد ونطابق الحالة</h3><p>يتواصل معك فريقنا لتأكيد التفاصيل واختيار مقدم الرعاية الأنسب لحالة أهلك.</p></div></div>
        <div class="hstep rv"><span class="n num">3</span><div><h3>تبدأ الرعاية في البيت</h3><p>خطة رعاية واضحة وفريق ثابت يتابع الحالة، ويُسدَّد مقابل الخدمة خلال 24 ساعة من تقديمها.</p></div></div>
      </div>
    </div>
  </section>

  <!-- ===== FAQ ===== -->
  <section class="sec" id="faq">
    <div class="wrap">
      <div class="sec-head rv">
        <span class="tag">أسئلة شائعة</span>
        <h2>قبل ما تحجز… اعرف</h2>
      </div>
      <div class="faq rv" id="faqList"></div>
    </div>
  </section>

  <!-- ===== Contact ===== -->
  <section class="sec" id="contact">
    <div class="wrap">
      <div class="sec-head rv">
        <span class="tag">تواصل معنا</span>
        <h2>راسلنا أو اتصل… نرد على مدار الساعة</h2>
        <p>للحجز والاستفسار، راسلنا على واتساب أو اتصل مباشرة.</p>
      </div>
      <div class="big-nums">
        <a class="bnum navy rv" href="<?= e($wa) ?>" target="_blank" rel="noopener">
          <span class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"/></svg></span>
          <span><small>واتساب</small><b class="num"><bdi dir="ltr"><?= e($shown) ?></bdi></b></span>
        </a>
        <a class="bnum green rv" href="<?= e($tel) ?>">
          <span class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"/></svg></span>
          <span><small>اتصال مباشر</small><b class="num"><bdi dir="ltr"><?= e($shown) ?></bdi></b></span>
        </a>
      </div>
    </div>
  </section>
</main>

<footer>
  <div class="wrap">
    <div class="f-grid">
      <div class="f-brand">
        <img src="/img/d10/logo-w.png" alt="شعار مركز أفنان الفائقة للخدمات الطبية">
        <p>مركز أفنان الفائقة للخدمات الطبية — رعاية صحية منزلية مرخّصة تصل إلى بيتك في جميع مناطق المملكة، على مدار الساعة.</p>
        <span class="f-lic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-3.6 8-10V5l-8-3-8 3v7c0 6.4 8 10 8 10Z"/><path d="m9 11.5 2 2 4-4"/></svg>منشأة مرخّصة من وزارة الصحة</span>
      </div>
      <div>
        <h4>روابط سريعة</h4>
        <div class="f-links">
          <a href="#services">خدماتنا</a>
          <a href="#book">احجز رعاية</a>
          <a href="#coverage">مناطق التغطية</a>
          <a href="#faq">الأسئلة الشائعة</a>
        </div>
      </div>
      <div>
        <h4>تواصل معنا</h4>
        <div class="f-links">
          <a target="_blank" rel="noopener" href="<?= e($wa) ?>"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"/></svg><span>واتساب <span class="num"><bdi dir="ltr"><?= e($shown) ?></bdi></span></span></a>
          <a href="<?= e($tel) ?>"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"/></svg><span>اتصال <span class="num"><bdi dir="ltr"><?= e($shown) ?></bdi></span></span></a>
        </div>
      </div>
    </div>
    <div class="f-vision" style="margin-top:30px">
      <img src="/img/vision-white.png" alt="رؤية السعودية 2030"><p>رعاية منزلية تليق بمستهدفات رؤية السعودية 2030 في جودة الحياة وصحة الإنسان.</p>
    </div>
    <div class="f-bottom">
      <span>© <?= date('Y') ?> مركز أفنان الفائقة للخدمات الطبية المنزلية</span>
      <span>جميع مناطق المملكة · على مدار الساعة</span>
    </div>
  </div>
</footer>

<nav class="tabbar" aria-label="التنقل السفلي">
  <div class="tab-in">
    <a class="tab on" href="#top" data-tab="top">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="m3 10.5 9-7.5 9 7.5"/><path d="M5 9.5V21h14V9.5"/><path d="M9.5 21v-6h5v6"/></svg>الرئيسية</a>
    <a class="tab" href="#services" data-tab="services">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="2"/><rect x="14" y="3" width="7" height="7" rx="2"/><rect x="3" y="14" width="7" height="7" rx="2"/><rect x="14" y="14" width="7" height="7" rx="2"/></svg>الخدمات</a>
    <a class="tab cta" href="#book" data-tab="book">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="3"/><path d="M16 2v4M8 2v4M3 10h18M12 13v6M9 16h6"/></svg>احجز</a>
    <a class="tab" href="#coverage" data-tab="coverage">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>التغطية</a>
    <a class="tab" href="#contact" data-tab="contact">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"/></svg>تواصل</a>
  </div>
</nav>

<div class="toast" id="toast" role="status" aria-live="polite">
  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="m8.5 12.5 2.5 2.5 4.5-5"/></svg>
  <span id="toastText"></span>
</div>

<script>
(function(){
"use strict";
var WA=<?= json_encode((string) $rep['phone']) ?>,CODE=<?= json_encode((string) $rep['code']) ?>;
function esc(t){return String(t).replace(/[&<>"]/g,function(c){return {"&":"&amp;","<":"&lt;",">":"&gt;",'"':"&quot;"}[c]})}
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
["التحاليل والأشعة","الأشعة المنزلية","تصوير الأشعة في البيت، من غير ما يتحرك المريض للمستشفى."]
];
var AREAS=["الرياض","مكة المكرمة","المدينة المنورة","المنطقة الشرقية","القصيم","حائل","تبوك","الحدود الشمالية","جازان","نجران","الباحة","الجوف","عسير"];
var NEEDS=[
["والدي أو والدتي كبار في السن","رعاية كبار السن","رعاية شاملة تحفظ كرامة كبار السن وراحتهم، بوجه ثابت يعرفهم بالاسم وعاداتهم ومواعيد أدويتهم، وتقارير تطمئن الأسرة أولًا بأول."],
["بعد عملية جراحية","التأهيل بعد العمليات","تأهيل حركي آمن بعد التدخلات الجراحية داخل المنزل، خطوة بعد خطوة حتى تثبت المشية ويعود التوازن."],
["مولود جديد في البيت","رعاية الأم والمولود","عناية متخصصة بالمولود في أسابيعه الأولى ومتابعة للأم بعد الولادة، في بيتها وبين أهلها، بهدوء وخصوصية تامة."],
["سكري أو ضغط يحتاج متابعة","المتابعة والرعاية المنزلية","متابعة دورية للمؤشرات الحيوية والأدوية وقياسات السكري والضغط في البيت، من غير مراجعات متكررة."],
["إصابة رياضية أو حادث","التأهيل بعد الإصابات","عودة تدريجية وآمنة للحركة بعد الإصابات الرياضية أو الحوادث، بجلسات علاج طبيعي في المنزل."],
["تحاليل من غير مشاوير","التحاليل والفحوصات المنزلية","تحاليل وسحب عينات وأشعة في البيت، ونتائج موثّقة تصل الأسرة — من غير ما يتحرك المريض للمستشفى."],
["حالة تحتاج إشرافًا دائمًا","الرعاية المنزلية المقيمة","ممرض أو مقدم رعاية مقيم داخل المنزل بعقود شهرية أو سنوية، لإشراف مستمر وطمأنينة كاملة للأسرة."],
["أبغى طبيب يتابع الحالة","الطبيب المنزلي","طبيب متابع لحالتك وحالة أفراد أسرتك في المنزل، مع استشارات وتوصيات مكتوبة."]
];
var FAQ=<?= json_encode(array_map(fn($f) => [$f['q'], $f['a']], array_slice($data['faq'], 0, 6)), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?>;
var CAT_STYLE={
"الخدمات الطبية":["#E1EBFA","#01246F",'<path d="M4.8 2.3A.3.3 0 1 0 5 2H4a2 2 0 0 0-2 2v5a6 6 0 0 0 6 6 6 6 0 0 0 6-6V4a2 2 0 0 0-2-2h-1a.2.2 0 1 0 .3.3"/><path d="M8 15v1a6 6 0 0 0 6 6 6 6 0 0 0 6-6v-4"/><circle cx="20" cy="10" r="2"/>'],
"التمريض المنزلي":["#E2F2E7","#028E40",'<path d="M19 14c1.5-1.5 3-3.2 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.8 0-3.4 1-4.5 2.5C10.9 4 9.3 3 7.5 3A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4 3 5.5l7 7Z"/><path d="M3.2 12h5.3l1.5-3 3 6 1.5-3h5.3"/>'],
"كبار السن":["#FFF1DC","#B26A00",'<circle cx="12" cy="5" r="2"/><path d="m13 20 1-4-2.5-.5L10 10l2.5 2L15 13"/><path d="M8.5 22a6.5 6.5 0 1 0 7-6.5"/>'],
"الأم والمولود":["#FCE7F1","#BE185D",'<path d="M9 12h.01M15 12h.01M10 16c.5.3 1.2.5 2 .5s1.5-.2 2-.5"/><path d="M19 6.3a9 9 0 0 1 1.8 3.9 2 2 0 0 1 0 3.6 9 9 0 0 1-17.6 0 2 2 0 0 1 0-3.6A9 9 0 0 1 12 3c2 0 3.5 1.1 3.5 2.5s-.9 2.5-2 2.5c-.8 0-1.5-.4-1.5-1"/>'],
"العلاج الطبيعي والتأهيل":["#E0F2F1","#0F766E",'<path d="M22 12h-4l-3 9L9 3l-3 9H2"/>'],
"التحاليل والأشعة":["#EDE9FE","#6D28D9",'<path d="M10 2v7.5L4.5 20a2 2 0 0 0 1.8 3h11.4a2 2 0 0 0 1.8-3L14 9.5V2"/><path d="M8.5 2h7M7 16h10"/>']
};
function icon(cat){var s=CAT_STYLE[cat]||CAT_STYLE["التمريض المنزلي"];
  return '<span class="ic" style="background:'+s[0]+';color:'+s[1]+'"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">'+s[2]+'</svg></span>';}
function $(id){return document.getElementById(id);}
var toastTimer=null;
function toast(msg){$("toastText").textContent=msg;var t=$("toast");t.classList.add("show");
  clearTimeout(toastTimer);toastTimer=setTimeout(function(){t.classList.remove("show");},3200);}

/* ===== Booking state ===== */
var state={service:"رعاية كبار السن",area:"الرياض",dur:"شهر واحد",pref:"ممرضة"};
var step=1;
var STEP_LABELS={1:'الخطوة <span>1 من 3</span> — وش الخدمة اللي تحتاجها؟',
2:'الخطوة <span>2 من 3</span> — وين وكم المدة؟',
3:'الخطوة <span>3 من 3</span> — راجع طلبك وأرسله'};
function optBtn(label,on,wide){return '<button type="button" class="opt'+(on?" on":"")+(wide?" wide":"")+'" data-val="'+label+'" aria-pressed="'+on+'"><span class="ck"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg></span>'+label+'</button>';}
function renderOpts(){
  $("svcOpts").innerHTML=SERVICES.map(function(s){return optBtn(s[1],state.service===s[1]);}).join("");
  $("areaOpts").innerHTML=AREAS.map(function(a){return optBtn(a,state.area===a);}).join("");
  $("durOpts").innerHTML=["شهر واحد","3 أشهر","6 أشهر","سنة كاملة"].map(function(d){return optBtn(d,state.dur===d);}).join("");
  $("prefOpts").innerHTML=["ممرضة","ممرض","لا يوجد تفضيل"].map(function(p){return optBtn(p,state.pref===p);}).join("");
  bindOpts("svcOpts","service");bindOpts("areaOpts","area");bindOpts("durOpts","dur");bindOpts("prefOpts","pref");
  syncSummary();syncAreas();
}
function bindOpts(id,key){
  var box=$(id);if(!box)return;
  Array.prototype.forEach.call(box.querySelectorAll(".opt"),function(b){
    b.addEventListener("click",function(){state[key]=b.getAttribute("data-val");renderOpts();});
  });
}
function syncSummary(){
  $("sumService").textContent=state.service;
  $("sumArea").textContent=state.area;
  $("sumDur").textContent=state.dur;
  $("sumPref").textContent=state.pref;
  var msg="السلام عليكم، أرغب في حجز خدمة: "+state.service+"\nالمنطقة: "+state.area+"\nمدة الاشتراك: "+state.dur+"\nتفضيل مقدم الرعاية: "+state.pref+"\n("+CODE+")";
  $("waSend").href="https://wa.me/"+WA+"?text="+encodeURIComponent(msg);
}
function goStep(n){
  step=n;
  [1,2,3].forEach(function(i){
    $("panel"+i).classList.toggle("on",i===n);
    $("sd"+i).classList.toggle("done",i<=n);
  });
  $("stepLabel").innerHTML=STEP_LABELS[n];
}
Array.prototype.forEach.call(document.querySelectorAll("[data-next]"),function(b){
  b.addEventListener("click",function(){goStep(parseInt(b.getAttribute("data-next"),10));});
});
function bookService(name,announce){
  state.service=name;renderOpts();goStep(2);
  document.getElementById("book").scrollIntoView({behavior:"smooth",block:"start"});
  if(announce!==false)toast("اخترت «"+name+"» — كمّل المنطقة والمدة");
}

/* ===== Needs ===== */
var recoService=NEEDS[0][1];
$("needsRow").innerHTML=NEEDS.map(function(n,i){
  return '<button type="button" class="need'+(i===0?" on":"")+'" data-i="'+i+'">'+n[0]+'</button>';
}).join("");
Array.prototype.forEach.call($("needsRow").querySelectorAll(".need"),function(b){
  b.addEventListener("click",function(){
    Array.prototype.forEach.call($("needsRow").querySelectorAll(".need"),function(x){x.classList.remove("on");});
    b.classList.add("on");
    var n=NEEDS[parseInt(b.getAttribute("data-i"),10)];
    recoService=n[1];$("recoTitle").textContent=n[1];$("recoText").textContent=n[2];
    var card=$("recoCard");card.style.animation="none";void card.offsetWidth;card.style.animation="slideIn .45s cubic-bezier(.22,.9,.3,1)";
  });
});
$("recoBtn").addEventListener("click",function(){bookService(recoService);});

/* ===== Services ===== */
var CATS=["الكل","الخدمات الطبية","التمريض المنزلي","كبار السن","الأم والمولود","العلاج الطبيعي والتأهيل","التحاليل والأشعة"];
var activeCat="الكل",query="";
$("filters").innerHTML=CATS.map(function(c,i){
  return '<button type="button" class="fchip'+(i===0?" on":"")+'" data-cat="'+c+'">'+c+'</button>';
}).join("");
Array.prototype.forEach.call($("filters").querySelectorAll(".fchip"),function(b){
  b.addEventListener("click",function(){
    activeCat=b.getAttribute("data-cat");
    Array.prototype.forEach.call($("filters").querySelectorAll(".fchip"),function(x){x.classList.toggle("on",x===b);});
    renderServices();
  });
});
function renderServices(){
  var list=SERVICES.filter(function(s){
    var okCat=activeCat==="الكل"||s[0]===activeCat;
    var okQ=!query||(s[1]+" "+s[2]+" "+s[0]).indexOf(query)>-1;
    return okCat&&okQ;
  });
  if(!list.length){
    $("svcList").innerHTML='<div class="empty">ما لقينا خدمة بهذا الاسم — جرّب كلمة ثانية أو راسلنا واتساب ونساعدك.</div>';
    return;
  }
  $("svcList").innerHTML=list.map(function(s){
    return '<button type="button" class="svc" data-svc="'+s[1]+'" aria-label="احجز خدمة '+s[1]+'">'+icon(s[0])+
      '<span class="tx"><span class="cat">'+s[0]+'</span><h3>'+s[1]+'</h3><p>'+s[2]+'</p></span>'+
      '<span class="go"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m14.5 5.5-6.5 6.5 6.5 6.5"/></svg></span></button>';
  }).join("");
  Array.prototype.forEach.call($("svcList").querySelectorAll(".svc"),function(b){
    b.addEventListener("click",function(){bookService(b.getAttribute("data-svc"));});
  });
}
renderServices();
$("searchForm").addEventListener("submit",function(e){
  e.preventDefault();
  query=$("searchInput").value.trim();activeCat="الكل";
  Array.prototype.forEach.call($("filters").querySelectorAll(".fchip"),function(x,i){x.classList.toggle("on",i===0);});
  renderServices();
  document.getElementById("services").scrollIntoView({behavior:"smooth"});
  if(query)toast("نتائج البحث عن «"+query+"»");
});
$("searchInput").addEventListener("input",function(){
  query=this.value.trim();renderServices();
});

/* story buttons */
Array.prototype.forEach.call(document.querySelectorAll("[data-book]"),function(b){
  b.addEventListener("click",function(){bookService(b.getAttribute("data-book"));});
});

/* ===== Coverage ===== */
function syncAreas(){
  Array.prototype.forEach.call($("areasRow").querySelectorAll(".area"),function(b){
    b.classList.toggle("on",b.getAttribute("data-area")===state.area);
  });
}
$("areasRow").innerHTML=AREAS.map(function(a){
  return '<button type="button" class="area" data-area="'+a+'"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>'+a+'</button>';
}).join("");
Array.prototype.forEach.call($("areasRow").querySelectorAll(".area"),function(b){
  b.addEventListener("click",function(){
    state.area=b.getAttribute("data-area");renderOpts();
    toast("تم اختيار منطقة "+state.area+" في طلب الحجز");
  });
});

/* ===== FAQ ===== */
$("faqList").innerHTML=FAQ.map(function(f){
  return '<div class="fitem"><button type="button" class="fq" aria-expanded="false">'+esc(f[0])+
    '<span class="pl"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg></span></button>'+
    '<div class="fa"><p>'+esc(f[1])+'</p></div></div>';
}).join("");
Array.prototype.forEach.call($("faqList").querySelectorAll(".fitem"),function(item){
  var btn=item.querySelector(".fq"),body=item.querySelector(".fa");
  btn.addEventListener("click",function(){
    var open=item.classList.contains("open");
    Array.prototype.forEach.call($("faqList").querySelectorAll(".fitem"),function(x){
      x.classList.remove("open");x.querySelector(".fa").style.maxHeight="0";
      x.querySelector(".fq").setAttribute("aria-expanded","false");
    });
    if(!open){item.classList.add("open");body.style.maxHeight=body.scrollHeight+"px";
      btn.setAttribute("aria-expanded","true");}
  });
});


renderOpts();

/* ===== Header, reveal, counters, tabs ===== */
var hdr=$("hdr");
window.addEventListener("scroll",function(){
  hdr.classList.toggle("scrolled",window.scrollY>24);
},{passive:true});

var io=new IntersectionObserver(function(entries){
  entries.forEach(function(en){
    if(en.isIntersecting){en.target.classList.add("in");io.unobserve(en.target);}
  });
},{threshold:.12});
Array.prototype.forEach.call(document.querySelectorAll(".rv"),function(el){io.observe(el);});

var cio=new IntersectionObserver(function(entries){
  entries.forEach(function(en){
    if(!en.isIntersecting)return;
    var el=en.target,target=parseInt(el.getAttribute("data-count"),10),t0=null;
    cio.unobserve(el);
    function tick(ts){
      if(!t0)t0=ts;
      var p=Math.min((ts-t0)/1300,1);
      el.textContent=Math.round(target*(1-Math.pow(1-p,3)));
      if(p<1)requestAnimationFrame(tick);
    }
    requestAnimationFrame(tick);
  });
},{threshold:.4});
Array.prototype.forEach.call(document.querySelectorAll("[data-count]"),function(el){cio.observe(el);});

var tabs=document.querySelectorAll(".tab[data-tab]");
var tio=new IntersectionObserver(function(entries){
  entries.forEach(function(en){
    if(en.isIntersecting){
      var id=en.target.id;
      Array.prototype.forEach.call(tabs,function(t){
        t.classList.toggle("on",t.getAttribute("data-tab")===id);
      });
    }
  });
},{rootMargin:"-38% 0px -52% 0px"});
["top","services","book","coverage","contact"].forEach(function(id){
  var el=document.getElementById(id);if(el)tio.observe(el);
});
})();
</script>
<script src="/js/gsap.min.js" defer></script>
<script src="/js/ScrollTrigger.min.js" defer></script>
<script src="/js/afnan-motion.js?v=<?= @filemtime(__DIR__ . '/../js/afnan-motion.js') ?>" defer></script>
<script>document.addEventListener("DOMContentLoaded",function(){var A=window.AfnanMotion;if(A&&A.ok)A.auto({"cards": ".fitem"})});</script>
<?= $track ?>
</body>
</html>
