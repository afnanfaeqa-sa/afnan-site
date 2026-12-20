<?php
/*
 * Theme «رحلة» (care11) — Mahmoud's own one-page design (afnan_care11_website_v4.zip, 19 Dec 2026), adapted to the rep-site rules:
 * the rep's number only (header, hero, booking note, footer, mobile bar), every WhatsApp text ends with the site code, noindex,
 * the rep's pixels, no Vision 2030 logo, no centre-wide numbers, 18-number list or social accounts; FAQ comes from data.json
 * (or the rep's dashboard). Photos: reps/img/d11 (from the design), fonts: reps/fonts/thmanyah.
 */
if (!isset($rep, $data, $I)) { http_response_code(404); exit; }
if ($page !== 'home') { header('Location: ' . $u('/'), true, 302); exit; }
$v = (string) @filemtime(__DIR__ . '/rihla.css');
?><!doctype html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="robots" content="noindex, nofollow">
<link rel="icon" href="/img/mark.png">
<title><?= e(BRAND) ?> | الرعاية تصل إلى باب بيتك</title>
<meta name="description" content="<?= e(BRAND) ?> للخدمات الطبية المنزلية: رعاية طبية وتمريضية منزلية باشتراك من شهر حتى سنة، في جميع مناطق المملكة، على مدار الساعة.">
<link rel="preload" href="/fonts/thmanyah/thmanyah-sans-Black.woff2" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="/fonts/thmanyah/thmanyah-sans-Regular.woff2" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="/themes/rihla.css?v=<?= e($v) ?>">
<?= $px ?>
</head>
<body>
<header id="hdr">
  <div class="wrap bar">
    <a class="logo" href="#top" aria-label="مركز أفنان الفائقة للخدمات الطبية">
      <img src="/img/d11/logo.png" alt="شعار مركز أفنان الفائقة للخدمات الطبية">
      <span class="lt"><b>أفنان الفائقة</b><span>للخدمات الطبية المنزلية</span></span>
    </a>
    <nav class="main" aria-label="التنقل الرئيسي">
      <a href="#journeys">رحلات الرعاية</a>
      <a href="#services">الخدمات</a>
      <a href="#coverage">التغطية</a>
      <a href="#book">احجز</a>
      <a href="#contact">تواصل</a>
    </nav>
    <div class="hact">
      <img class="vision" src="/img/vision-white.png" alt="رؤية السعودية 2030"><a class="call num" href="<?= e($tel) ?>"><span class="dot"></span><bdi dir="ltr"><?= e($shown) ?></bdi></a>
      <a class="cta" href="#book">اطلب الرعاية</a>
    </div>
  </div>
</header>
<div class="hero" id="top" data-sec="01">
  <div class="hero-bg" id="heroBg"><img src="/img/d11/hero.webp" alt="ممرضة أفنان تصل إلى باب فيلا سعودية عند الغسق" fetchpriority="high"></div>
  <nav class="side-num" aria-label="أقسام الصفحة">
    <a href="#top" data-n="01" class="on num">01</a>
    <a href="#journeys" data-n="02" class="num">02</a>
    <a href="#services" data-n="03" class="num">03</a>
    <a href="#coverage" data-n="04" class="num">04</a>
    <a href="#book" data-n="05" class="num">05</a>
  </nav>
  <div class="hero-in">
   <div class="hero-content">
    <span class="kicker"><i></i>متاحون الآن في جميع مناطق المملكة</span>
    <h1>
      <span class="ln"><span>الرعايــــــة تصــــــل</span></span>
      <span class="ln"><span>إلى باب بيتــــــك</span></span>
    </h1>
    <p class="hero-sub"><b>مركز أفنان الفائقة للخدمات الطبية</b> — فريق طبي وتمريضي مرخّص يصل إلى منزلك أينما كنت في المملكة، <b>على مدار الساعة</b>، بخطة رعاية ثابتة ووجهٍ يعرف أهلك بالاسم.</p>
    <div class="hero-btns">
      <a class="cta btn-big" id="heroWa" href="<?= e($wa) ?>" target="_blank" rel="noopener">
        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M17.5 14.4c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-.3-.15-1.25-.46-2.39-1.47-.88-.79-1.47-1.76-1.65-2.06-.17-.3-.02-.46.13-.61.14-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.8.37-.27.3-1.04 1.02-1.04 2.5 0 1.47 1.07 2.9 1.22 3.1.15.2 2.11 3.22 5.1 4.51.71.31 1.27.49 1.7.63.72.23 1.37.2 1.89.12.57-.09 1.76-.72 2.01-1.42.25-.7.25-1.29.17-1.42-.07-.13-.27-.2-.57-.35M12.04 21.79h-.01a9.87 9.87 0 0 1-5.03-1.38l-.36-.21-3.74.98 1-3.65-.24-.37a9.86 9.86 0 0 1-1.51-5.26c0-5.45 4.44-9.88 9.9-9.88a9.82 9.82 0 0 1 6.99 2.9 9.82 9.82 0 0 1 2.9 7c0 5.45-4.45 9.87-9.9 9.87m8.42-18.3A11.8 11.8 0 0 0 12.04 0C5.5 0 .16 5.34.16 11.9c0 2.1.55 4.14 1.59 5.95L.06 24l6.3-1.65a11.9 11.9 0 0 0 5.68 1.45h.01c6.55 0 11.89-5.34 11.89-11.9 0-3.18-1.24-6.16-3.48-8.41"/></svg>
        احجز عبر واتساب</a>
      <a class="btn-ghost num" href="<?= e($tel) ?>">
        <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
        <bdi dir="ltr"><?= e($shown) ?></bdi></a>
    </div>
   </div>
    <div class="hero-strip">
      <span class="prog"></span>
      <div class="strip-grid">
        <div><b><em>+</em><span data-count="250">250</span></b><span>كادر طبي وتمريضي مرخّص</span></div>
        <div><b class="num"><span data-count="13">13</span></b><span>منطقة بتغطية كاملة في المملكة</span></div>
        <div><b class="num">24<em>/</em>7</b><span>رعاية ومتابعة على مدار الساعة</span></div>
      </div>
    </div>
  </div>
</div>
<div class="marquee" aria-hidden="true"><div class="mq-track" id="mqTrack"></div></div>

<section id="journeys" data-sec="02">
  <div class="wrap">
    <div class="sec-head reveal">
      <span class="pre">واحصل على طمأنينة لا تُنسى</span>
      <h2>رحلات الرعايــــــة</h2>
      <p>أربع رحلات تبدأ من باب بيتك — اختر رحلتك وسيصل إليك الفريق المناسب لحالتك.</p>
    </div>
    <div class="cards">
      <button type="button" class="card reveal" data-service="رعاية كبار السن">
        <img src="/img/d11/elder.webp" alt="ممرضة أفنان تقيس ضغط مسن سعودي في مجلسه" loading="lazy">
        <span class="no num">رحلة 01</span>
        <span class="cb"><h3>رعاية كبار السن</h3><p>كرامة وراحة ومتابعة يومية في مجلسهم وبين أهلهم.</p>
        <span class="go">ابدأ الرحلة <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5m6-7-7 7 7 7"/></svg></span></span>
      </button>
      <button type="button" class="card reveal d1" data-service="رعاية الأم والمولود">
        <img src="/img/d11/mom.webp" alt="ممرضة أفنان تحمل مولودًا بجانب أمه" loading="lazy">
        <span class="no num">رحلة 02</span>
        <span class="cb"><h3>الأم والمولود</h3><p>عناية متخصصة بالمولود في أسابيعه الأولى ومتابعة للأم.</p>
        <span class="go">ابدأ الرحلة <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5m6-7-7 7 7 7"/></svg></span></span>
      </button>
      <button type="button" class="card reveal d2" data-service="العلاج الطبيعي المنزلي">
        <img src="/img/d11/walk.webp" alt="ممرضة أفنان تساعد مسنة على المشي في منزلها" loading="lazy">
        <span class="no num">رحلة 03</span>
        <span class="cb"><h3>العلاج الطبيعي والتأهيل</h3><p>عودة تدريجية وآمنة للحركة بعد العمليات والإصابات.</p>
        <span class="go">ابدأ الرحلة <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5m6-7-7 7 7 7"/></svg></span></span>
      </button>
      <button type="button" class="card reveal d3" data-service="التحاليل والفحوصات المنزلية">
        <img src="/img/d11/lab.webp" alt="ممرضة أفنان تجهز عينات التحاليل في منزل العميل" loading="lazy">
        <span class="no num">رحلة 04</span>
        <span class="cb"><h3>التحاليل والأشعة</h3><p>سحب عينات وفحوصات في البيت، من غير مشاوير.</p>
        <span class="go">ابدأ الرحلة <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5m6-7-7 7 7 7"/></svg></span></span>
      </button>
    </div>
    <p class="cards-note">اضغط أي رحلة لاختيار خدمتها في نموذج الحجز</p>
  </div>
</section>

<section id="services" data-sec="03">
  <div class="wrap">
    <div class="sec-head reveal">
      <span class="pre">17 خدمة تحت سقف واحد</span>
      <h2>خدماتنــــــا الطبيــــــة</h2>
      <p>من الطبيب المنزلي إلى الرعاية المقيمة — خطط اشتراك من شهر حتى سنة، بفريق ثابت يتابع الحالة أولًا بأول.</p>
    </div>
    <div class="chips reveal" id="catChips"></div>
    <div class="search reveal">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
      <input type="search" id="svcSearch" placeholder="ابحث عن خدمة… مثل: تمريض، تحاليل، تأهيل" aria-label="ابحث عن خدمة">
    </div>
    <div class="svc-list" id="svcList"></div>
    <p class="empty" id="svcEmpty">لا توجد خدمة مطابقة لبحثك — جرّب كلمة أخرى أو راسلنا على واتساب وسنرشدك.</p>
  </div>
</section>

<section class="night" id="night">
  <div class="night-bg" id="nightBg"><img src="/img/d11/night.webp" alt="ممرضة أفنان ترعى مسنًا ليلًا وأضواء الرياض خلف النافذة" loading="lazy"></div>
  <div class="wrap night-in">
    <span class="kicker reveal"><i></i>رعاية ليلية ومقيمة</span>
    <h2 class="reveal d1">نسهــــــر معــــــك<br><em>ليطمئن قلبــــــك</em></h2>
    <p class="reveal d2">حين تنام المدينة، يبقى فريقنا بجانب من تحب — متابعة ليلية للمؤشرات الحيوية والأدوية، ورعاية مقيمة داخل المنزل بعقود شهرية أو سنوية، وتقارير تطمئن الأسرة أولًا بأول.</p>
    <div class="reveal d3">
      <button type="button" class="cta btn-big" data-service="الرعاية المنزلية المقيمة">اطلب الرعاية المقيمة</button>
    </div>
    <div class="night-stats reveal d3">
      <div><b class="num">24/7</b><span>إشراف ومتابعة مستمرة</span></div>
      <div><b class="num"><span data-count="17">17</span></b><span>خدمة طبية منزلية</span></div>
      <div><b>+<span data-count="250">250</span></b><span>كادر مرخّص من وزارة الصحة</span></div>
    </div>
  </div>
</section>

<section id="coverage" data-sec="04">
  <div class="wrap">
    <div class="sec-head reveal">
      <span class="pre">من الرياض إلى جازان</span>
      <h2>نصــــــل إلى منطقتــــــك</h2>
      <p>نرسل الممرضين والممرضات والكوادر الصحية إلى مختلف مناطق المملكة العربية السعودية. اختر منطقتك لبدء الحجز.</p>
    </div>
    <div class="areas reveal" id="areaGrid"></div>
  </div>
</section>

<section id="book" data-sec="05">
  <div class="wrap">
    <div class="sec-head reveal">
      <span class="pre">خطوات بسيطة وتصلنا رسالتك</span>
      <h2>احجــــــز رعايتــــــك</h2>
      <p>اختر الخدمة والمنطقة والمدة، وسنفتح لك واتساب برسالة جاهزة — أكّدها وسيتواصل معك فريقنا.</p>
    </div>
    <div class="book-grid">
      <div class="panel reveal">
        <h3>تفاصيل الطلب</h3>
        <p class="hint">خدماتنا باشتراك فقط، من شهر واحد حتى سنة كاملة، عشان يكون للحالة خطة واضحة وفريق ثابت.</p>
        <div class="fld">
          <label for="fService">الخدمة المطلوبة</label>
          <select id="fService"></select>
        </div>
        <div class="fld">
          <label for="fArea">المنطقة</label>
          <select id="fArea"></select>
        </div>
        <div class="fld">
          <label>مدة الاشتراك</label>
          <div class="opts" id="fDur"></div>
        </div>
        <div class="fld">
          <label>تفضيل مقدم الرعاية</label>
          <div class="opts" id="fPref"></div>
        </div>
        <div class="fld" style="margin-bottom:0">
          <label for="fName">الاسم (اختياري)</label>
          <input type="text" id="fName" placeholder="اسمك الكريم" autocomplete="name">
        </div>
      </div>
      <img class="vis-f" src="/img/vision-white.png" alt="رؤية السعودية 2030"><div class="panel summary reveal d1">
        <h3>ملخص طلبك</h3>
        <p class="hint">راجع التفاصيل ثم أرسلها عبر واتساب.</p>
        <div class="sum-row"><span>الخدمة</span><b id="sService">—</b></div>
        <div class="sum-row"><span>المنطقة</span><b id="sArea">—</b></div>
        <div class="sum-row"><span>المدة</span><b id="sDur">—</b></div>
        <div class="sum-row"><span>مقدم الرعاية</span><b id="sPref">—</b></div>
        <a class="cta btn-big sum-cta" id="sendWa" href="<?= e($wa) ?>" target="_blank" rel="noopener">
          <svg viewBox="0 0 24 24" fill="currentColor"><path d="M17.5 14.4c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-.3-.15-1.25-.46-2.39-1.47-.88-.79-1.47-1.76-1.65-2.06-.17-.3-.02-.46.13-.61.14-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.8.37-.27.3-1.04 1.02-1.04 2.5 0 1.47 1.07 2.9 1.22 3.1.15.2 2.11 3.22 5.1 4.51.71.31 1.27.49 1.7.63.72.23 1.37.2 1.89.12.57-.09 1.76-.72 2.01-1.42.25-.7.25-1.29.17-1.42-.07-.13-.27-.2-.57-.35M12.04 21.79h-.01a9.87 9.87 0 0 1-5.03-1.38l-.36-.21-3.74.98 1-3.65-.24-.37a9.86 9.86 0 0 1-1.51-5.26c0-5.45 4.44-9.88 9.9-9.88a9.82 9.82 0 0 1 6.99 2.9 9.82 9.82 0 0 1 2.9 7c0 5.45-4.45 9.87-9.9 9.87m8.42-18.3A11.8 11.8 0 0 0 12.04 0C5.5 0 .16 5.34.16 11.9c0 2.1.55 4.14 1.59 5.95L.06 24l6.3-1.65a11.9 11.9 0 0 0 5.68 1.45h.01c6.55 0 11.89-5.34 11.89-11.9 0-3.18-1.24-6.16-3.48-8.41"/></svg>
          إرسال الطلب عبر واتساب</a>
        <p class="sum-note">أو اتصل على <a class="num" href="<?= e($tel) ?>" style="color:#9FE8BE;font-weight:800"><bdi dir="ltr"><?= e($shown) ?></bdi></a> — يتم سداد قيمة الخدمة خلال 24 ساعة من تقديمها.</p>
      </div>
    </div>
  </div>
</section>

<section id="faq">
  <div class="wrap">
    <div class="sec-head reveal">
      <span class="pre">قبل أن تسأل</span>
      <h2>أسئلة شائعــــــة</h2>
    </div>
    <div class="faq reveal" id="faqList"></div>
  </div>
</section>

<footer id="contact">
  <div class="wrap">
    <div class="foot-top">
      <div class="fl">
        <img class="logo-f" src="/img/d11/logo.png" alt="شعار مركز أفنان الفائقة للخدمات الطبية">
        <div>
          <h3>مركز أفنان الفائقة<br>للخدمات الطبية</h3>
          <p>رعاية طبية منزلية في جميع مناطق المملكة — على مدار الساعة.</p>
          <span class="licensed"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-3.6 8-10V5l-8-3-8 3v7c0 6.4 8 10 8 10Z"/><path d="m9 11.5 2 2 4-4.5"/></svg>منشأة مرخّصة من وزارة الصحة</span>
        </div>
      </div>
    </div>
    <div class="foot-grid">
      <div>
        <h4>احجز عبر واتساب</h4>
        <a class="big-num" id="footWa" href="<?= e($wa) ?>" target="_blank" rel="noopener">
          <svg viewBox="0 0 24 24" fill="currentColor"><path d="M17.5 14.4c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-.3-.15-1.25-.46-2.39-1.47-.88-.79-1.47-1.76-1.65-2.06-.17-.3-.02-.46.13-.61.14-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.8.37-.27.3-1.04 1.02-1.04 2.5 0 1.47 1.07 2.9 1.22 3.1.15.2 2.11 3.22 5.1 4.51.71.31 1.27.49 1.7.63.72.23 1.37.2 1.89.12.57-.09 1.76-.72 2.01-1.42.25-.7.25-1.29.17-1.42-.07-.13-.27-.2-.57-.35M12.04 21.79h-.01a9.87 9.87 0 0 1-5.03-1.38l-.36-.21-3.74.98 1-3.65-.24-.37a9.86 9.86 0 0 1-1.51-5.26c0-5.45 4.44-9.88 9.9-9.88a9.82 9.82 0 0 1 6.99 2.9 9.82 9.82 0 0 1 2.9 7c0 5.45-4.45 9.87-9.9 9.87m8.42-18.3A11.8 11.8 0 0 0 12.04 0C5.5 0 .16 5.34.16 11.9c0 2.1.55 4.14 1.59 5.95L.06 24l6.3-1.65a11.9 11.9 0 0 0 5.68 1.45h.01c6.55 0 11.89-5.34 11.89-11.9 0-3.18-1.24-6.16-3.48-8.41"/></svg>
          <span><b class="num"><bdi dir="ltr"><?= e($shown) ?></bdi></b><span>واتساب — على مدار الساعة</span></span>
        </a>
      </div>
      <div>
        <h4>اتصل بنا</h4>
        <a class="big-num" href="<?= e($tel) ?>">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
          <span><b class="num"><bdi dir="ltr"><?= e($shown) ?></bdi></b><span>اتصال مباشر — جميع مناطق المملكة</span></span>
        </a>
      </div>
    </div>
    <div class="foot-bot">
      <span>© <?= date('Y') ?> مركز أفنان الفائقة للخدمات الطبية المنزلية</span>
      <span>جميع مناطق المملكة · على مدار الساعة</span>
    </div>
  </div>
</footer>

<div class="mbar" id="mbar">
  <a class="m-call num" href="<?= e($tel) ?>">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
    <bdi dir="ltr"><?= e($shown) ?></bdi></a>
  <a class="m-wa" href="#book">
    <svg viewBox="0 0 24 24" fill="currentColor"><path d="M17.5 14.4c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-.3-.15-1.25-.46-2.39-1.47-.88-.79-1.47-1.76-1.65-2.06-.17-.3-.02-.46.13-.61.14-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.8.37-.27.3-1.04 1.02-1.04 2.5 0 1.47 1.07 2.9 1.22 3.1.15.2 2.11 3.22 5.1 4.51.71.31 1.27.49 1.7.63.72.23 1.37.2 1.89.12.57-.09 1.76-.72 2.01-1.42.25-.7.25-1.29.17-1.42-.07-.13-.27-.2-.57-.35M12.04 21.79h-.01a9.87 9.87 0 0 1-5.03-1.38l-.36-.21-3.74.98 1-3.65-.24-.37a9.86 9.86 0 0 1-1.51-5.26c0-5.45 4.44-9.88 9.9-9.88a9.82 9.82 0 0 1 6.99 2.9 9.82 9.82 0 0 1 2.9 7c0 5.45-4.45 9.87-9.9 9.87m8.42-18.3A11.8 11.8 0 0 0 12.04 0C5.5 0 .16 5.34.16 11.9c0 2.1.55 4.14 1.59 5.95L.06 24l6.3-1.65a11.9 11.9 0 0 0 5.68 1.45h.01c6.55 0 11.89-5.34 11.89-11.9 0-3.18-1.24-6.16-3.48-8.41"/></svg>
    احجز رعايتك</a>
</div>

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
var CATS=["الكل","الخدمات الطبية","التمريض المنزلي","كبار السن","الأم والمولود","العلاج الطبيعي والتأهيل","التحاليل والأشعة"];
var AREAS=["الرياض","مكة المكرمة","المدينة المنورة","المنطقة الشرقية","القصيم","حائل","تبوك","الحدود الشمالية","جازان","نجران","الباحة","الجوف","عسير"];
var DURS=["شهر واحد","3 أشهر","6 أشهر","سنة كاملة"];
var PREFS=["ممرضة","ممرض","لا يهم"];
var FAQ=<?= json_encode(array_map(fn($f) => [$f['q'], $f['a']], array_slice($data['faq'], 0, 6)), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?>;
function $(id){return document.getElementById(id);}
var state={service:"رعاية كبار السن",area:"الرياض",dur:"شهر واحد",pref:"ممرضة",name:""};
var toastTimer=null;
function toast(msg){$("toastText").textContent=msg;var t=$("toast");t.classList.add("show");
  clearTimeout(toastTimer);toastTimer=setTimeout(function(){t.classList.remove("show");},3400);}
function waLink(text){return "https://wa.me/"+WA+"?text="+encodeURIComponent(text+"\n("+CODE+")");}

/* marquee */
(function(){
  var items=AREAS.concat(["رعاية على مدار الساعة","منشأة مرخّصة من وزارة الصحة"]);
  var half=items.map(function(a){return "<span>"+a+"<i></i></span>";}).join("");
  $("mqTrack").innerHTML=half+half;
})();

/* services */
var curCat="الكل",curQ="";
function renderCats(){
  $("catChips").innerHTML=CATS.map(function(c){
    return '<button type="button" class="chip'+(c===curCat?" on":"")+'" data-cat="'+c+'">'+c+"</button>";
  }).join("");
}
function renderServices(){
  var list=SERVICES.filter(function(s){
    return (curCat==="الكل"||s[0]===curCat)&&(!curQ||(s[1]+" "+s[2]+" "+s[0]).indexOf(curQ)>-1);
  });
  $("svcList").innerHTML=list.map(function(s){
    var i=SERVICES.indexOf(s)+1;
    return '<button type="button" class="svc" data-service="'+s[1]+'">'+
      '<span class="idx num">'+(i<10?"0"+i:i)+'</span>'+
      '<span class="tx"><h3>'+s[1]+'</h3><p>'+s[2]+'</p></span>'+
      '<span class="cat">'+s[0]+'</span>'+
      '<span class="arr"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5m6-7-7 7 7 7"/></svg></span></button>';
  }).join("");
  $("svcEmpty").style.display=list.length?"none":"block";
}
$("catChips").addEventListener("click",function(e){
  var b=e.target.closest("[data-cat]");if(!b)return;
  curCat=b.getAttribute("data-cat");renderCats();renderServices();
});
$("svcSearch").addEventListener("input",function(e){curQ=e.target.value.trim();renderServices();});

/* areas */
function renderAreas(){
  $("areaGrid").innerHTML=AREAS.map(function(a){
    return '<button type="button" class="area'+(a===state.area?" on":"")+'" data-area="'+a+'">'+
      '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>'+
      '<span>'+a+'<small>تغطية كاملة</small></span>'+
      '<span class="tick"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round"><path d="m5 13 4 4L19 7"/></svg></span></button>';
  }).join("");
}
$("areaGrid").addEventListener("click",function(e){
  var b=e.target.closest("[data-area]");if(!b)return;
  state.area=b.getAttribute("data-area");syncBook();renderAreas();
  toast("تم اختيار منطقة "+state.area+" — أكمل حجزك بالأسفل");
  document.getElementById("book").scrollIntoView({behavior:"smooth"});
});

/* booking */
function optsHTML(list,cur,key){
  return list.map(function(v){
    return '<button type="button" class="opt'+(v===cur?" on":"")+'" data-'+key+'="'+v+'">'+v+"</button>";
  }).join("");
}
function syncBook(){
  $("fService").value=state.service;
  $("fArea").value=state.area;
  $("fDur").innerHTML=optsHTML(DURS,state.dur,"dur");
  $("fPref").innerHTML=optsHTML(PREFS,state.pref,"pref");
  $("sService").textContent=state.service;
  $("sArea").textContent=state.area;
  $("sDur").textContent=state.dur;
  $("sPref").textContent=state.pref;
  var msg="السلام عليكم، أرغب بحجز خدمة من مركز أفنان الفائقة للخدمات الطبية:\n"+
    "• الخدمة: "+state.service+"\n• المنطقة: "+state.area+
    "\n• مدة الاشتراك: "+state.dur+"\n• مقدم الرعاية: "+state.pref+
    (state.name?"\n• الاسم: "+state.name:"");
  $("sendWa").href=waLink(msg);
}
$("fService").innerHTML=SERVICES.map(function(s){return '<option value="'+s[1]+'">'+s[1]+" — "+s[0]+"</option>";}).join("");
$("fArea").innerHTML=AREAS.map(function(a){return '<option value="'+a+'">'+a+"</option>";}).join("");
$("fService").addEventListener("change",function(e){state.service=e.target.value;syncBook();});
$("fArea").addEventListener("change",function(e){state.area=e.target.value;syncBook();renderAreas();});
$("fDur").addEventListener("click",function(e){var b=e.target.closest("[data-dur]");if(!b)return;state.dur=b.getAttribute("data-dur");syncBook();});
$("fPref").addEventListener("click",function(e){var b=e.target.closest("[data-pref]");if(!b)return;state.pref=b.getAttribute("data-pref");syncBook();});
$("fName").addEventListener("input",function(e){state.name=e.target.value.trim();syncBook();});
$("sendWa").addEventListener("click",function(){toast("جارٍ فتح واتساب برسالة طلبك…");});

/* pick service from cards / list / night */
document.addEventListener("click",function(e){
  var b=e.target.closest("[data-service]");if(!b)return;
  state.service=b.getAttribute("data-service");syncBook();
  toast("تم اختيار خدمة «"+state.service+"» — أكمل بيانات الحجز");
  document.getElementById("book").scrollIntoView({behavior:"smooth"});
});

/* faq */
$("faqList").innerHTML=FAQ.map(function(f){
  return '<div class="faq-item"><button type="button" class="faq-q" aria-expanded="false">'+esc(f[0])+
    '<span class="pm"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg></span></button>'+
    '<div class="faq-a"><p>'+esc(f[1])+"</p></div></div>";
}).join("");
$("faqList").addEventListener("click",function(e){
  var q=e.target.closest(".faq-q");if(!q)return;
  var item=q.parentElement,ans=item.querySelector(".faq-a"),open=item.classList.contains("open");
  document.querySelectorAll(".faq-item.open").forEach(function(it){
    it.classList.remove("open");it.querySelector(".faq-a").style.maxHeight="0";
    it.querySelector(".faq-q").setAttribute("aria-expanded","false");
  });
  if(!open){item.classList.add("open");ans.style.maxHeight=ans.scrollHeight+"px";q.setAttribute("aria-expanded","true");}
});

/* phones + wa links */
var hello=waLink("السلام عليكم، أرغب بالاستفسار عن خدمات مركز أفنان الفائقة للخدمات الطبية المنزلية.");
$("heroWa").href=hello;$("footWa").href=hello;

/* header + mbar + parallax */
var hdr=$("hdr"),mbar=$("mbar"),heroBg=$("heroBg"),nightBg=$("nightBg"),night=$("night");
var reduced=window.matchMedia("(prefers-reduced-motion: reduce)").matches;
var ticking=false;
function onScroll(){
  var y=window.scrollY;
  hdr.classList.toggle("scrolled",y>40);
  mbar.classList.toggle("show",y>window.innerHeight*.72);
  if(!reduced){
    if(y<window.innerHeight*1.2)heroBg.style.transform="translateY("+(y*.22)+"px)";
    var r=night.getBoundingClientRect();
    if(r.bottom>0&&r.top<window.innerHeight){
      var p=(window.innerHeight-r.top)/(window.innerHeight+r.height);
      nightBg.style.transform="translateY("+((p-.5)*90)+"px)";
    }
  }
  ticking=false;
}
window.addEventListener("scroll",function(){
  if(!ticking){ticking=true;requestAnimationFrame(onScroll);}
},{passive:true});
onScroll();

/* reveal + counters + side numbers */
function countUp(el){
  var target=+el.getAttribute("data-count"),t0=null;
  if(reduced){el.textContent=target;return;}
  function step(ts){
    if(!t0)t0=ts;
    var p=Math.min((ts-t0)/1500,1);
    el.textContent=Math.round(target*(1-Math.pow(1-p,3)));
    if(p<1)requestAnimationFrame(step);
  }
  requestAnimationFrame(step);
}
var io=new IntersectionObserver(function(entries){
  entries.forEach(function(en){
    if(en.isIntersecting){
      en.target.classList.add("in");
      en.target.querySelectorAll("[data-count]").forEach(countUp);
      io.unobserve(en.target);
    }
  });
},{threshold:.14});
document.querySelectorAll(".reveal").forEach(function(el){io.observe(el);});
document.querySelectorAll(".hero [data-count]").forEach(countUp);

var secIO=new IntersectionObserver(function(entries){
  entries.forEach(function(en){
    if(en.isIntersecting){
      var n=en.target.getAttribute("data-sec");
      document.querySelectorAll(".side-num a").forEach(function(a){
        a.classList.toggle("on",a.getAttribute("data-n")===n);
      });
    }
  });
},{rootMargin:"-42% 0px -52% 0px"});
document.querySelectorAll("[data-sec]").forEach(function(el){secIO.observe(el);});

renderCats();renderServices();renderAreas();syncBook();
})();
</script>
<script src="/js/gsap.min.js" defer></script>
<script src="/js/ScrollTrigger.min.js" defer></script>
<script src="/js/afnan-motion.js?v=<?= @filemtime(__DIR__ . '/../js/afnan-motion.js') ?>" defer></script>
<script>document.addEventListener("DOMContentLoaded",function(){var A=window.AfnanMotion;if(A&&A.ok)A.auto({"cards": ".card, .prog"})});</script>
<?= $track ?>
</body>
</html>
