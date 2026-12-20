<?php
/*
 * Theme «مسار» (care8) — Mahmoud's own one-page design (afnan_care8_website_v3.zip, 19 Dec 2026), adapted to the rep-site rules:
 * the rep's number only (header, WhatsApp, call, float, mobile bar, contact, footer), every WhatsApp text ends with the site code,
 * noindex, the rep's pixels, no partners, no customer quote, no Vision 2030 logo, no centre-wide numbers or social handle;
 * FAQ comes from data.json (or the rep's dashboard). Photos: reps/img/d8 (from the design), fonts: reps/fonts/thmanyah.
 */
if (!isset($rep, $data, $I)) { http_response_code(404); exit; }
if ($page !== 'home') { header('Location: ' . $u('/'), true, 302); exit; }
$v = (string) @filemtime(__DIR__ . '/masar.css');
?><!doctype html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="robots" content="noindex, nofollow">
<meta name="color-scheme" content="light">
<link rel="icon" href="/img/mark.png">
<title><?= e(BRAND) ?> | الرعاية الطبية المنزلية</title>
<meta name="description" content="<?= e(BRAND) ?> للخدمات الطبية المنزلية: رعاية طبية منزلية مرخّصة على مدار الساعة، باشتراك من شهر حتى سنة، في جميع مناطق المملكة.">
<link rel="preload" href="/fonts/thmanyah/thmanyah-sans-Black.woff2" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="/fonts/thmanyah/thmanyah-sans-Regular.woff2" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="/themes/masar.css?v=<?= e($v) ?>">
<?= $px ?>
</head>
<body>
<div id="progress" aria-hidden="true"></div>

<header id="site-header">
  <div class="header-in">
    <a class="brand" href="#top" aria-label="مركز أفنان الفائقة للخدمات الطبية">
      <img src="/img/d8/logo.png" alt="شعار مركز أفنان الفائقة للخدمات الطبية">
      <span><b>أفنان الفائقة</b><small>CARE 8 · 24/7</small></span>
    </a>
    <nav class="main" aria-label="التنقل الرئيسي">
      <a href="#pathways">مسارات الرعاية</a>
      <a href="#services">الخدمات</a>
      <a href="#how">كيف نعمل</a>
      <a href="#coverage">التغطية</a>
      <a href="#faq">الأسئلة</a>
      <a href="#contact">التواصل</a>
    </nav>
    <div class="head-cta">
      <a class="head-phone num" href="<?= e($tel) ?>"><bdi dir="ltr"><?= e($shown) ?></bdi></a>
      <a class="btn btn-green" target="_blank" rel="noopener" href="<?= e($wa) ?>">اطلب الرعاية</a>
      <button class="menu-btn" id="menu-btn" type="button" aria-label="فتح القائمة" aria-expanded="false">☰</button>
    </div>
  </div>
  <nav class="mobile-nav" id="mobile-nav" aria-label="قائمة الجوال">
    <a href="#pathways">مسارات الرعاية</a><a href="#services">الخدمات</a><a href="#how">كيف نعمل</a>
    <a href="#coverage">التغطية</a><a href="#book">طلب الرعاية</a><a href="#faq">الأسئلة الشائعة</a><a href="#contact">التواصل</a>
  </nav>
</header>

<main id="top">
  <!-- HERO -->
  <div class="hero">
    <div class="hero-word" aria-hidden="true">CARE&nbsp;8</div>
    <div class="wrap hero-grid">
      <div data-reveal>
        <span class="eyebrow"><i></i> منشأة مرخّصة من وزارة الصحة</span>
        <h1 aria-label="بيت واحد… وفريق طبي كامل عند الباب">بيــت واحــــــد…<br>و<span class="hl">فريــــــق طبــــي</span><br><span class="g">كامل عند البــاب</span></h1>
        <p class="hero-sub">تمريض منزلي، رعاية كبار السن، علاج طبيعي، تحاليل ورعاية الأم والمولود — كوادر مرخّصة تصل إلى بيتكم في جميع مناطق المملكة، باشتراك من شهر حتى سنة، وعلى مدار الساعة.</p>
        <div class="hero-actions">
          <a class="btn btn-navy" href="#book">ابدأ خطة الرعاية
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M19 12H6m6-7-7 7 7 7" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
          <a class="btn btn-ghost" href="#services">تصفّح الخدمات الـ17</a>
        </div>
        <div class="hero-trust">
          <span><svg viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg> كادر مرخّص ومدرّب</span>
          <span><svg viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg> وجه ثابت يعرفهم بالاسم</span>
          <span><svg viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg> تقارير تصل الأسرة أولًا بأول</span>
        </div>
      </div>
      <div class="hero-visual" data-reveal style="--d:.12s">
        <div class="arch"><img id="hero-img" src="/img/d8/hero.webp" alt="والد سعودي في بيته وممرضة أفنان تقيس ضغطه وشعار المركز مطرز على سكرابها"></div>
        <div class="orbit" aria-hidden="true"><span><b class="num">24/7</b><br><small>على مدار الساعة</small></span></div>
        <div class="vital vital-ecg" aria-hidden="true">
          <small>متابعة المؤشرات الحيوية</small><b>نبضٌ مستقر، وبيتٌ مطمئن</b>
          <svg viewBox="0 0 220 40" preserveAspectRatio="none"><path class="ecg-path" d="M2 20 H42 L52 20 L60 6 L72 34 L80 20 H118 L128 20 L136 6 L148 34 L156 20 H218"/></svg>
        </div>
        <div class="vital vital-staff">
          <span class="dot">✚</span>
          <span><b class="num">250+</b><small>كادر صحي مرخّص ومدرّب</small></span>
        </div>
        <div class="hero-caption">رعاية في البيت، بكرامة البيت</div>
      </div>
    </div>
  </div>

  <!-- STATS -->
  <div class="stats">
    <div class="wrap stats-grid">
      <div class="stat" data-reveal><b dir="ltr"><span data-count="250">0</span><em>+</em></b><span>كادر صحي مرخّص ومدرّب</span></div>
      <div class="stat" data-reveal style="--d:.08s"><b dir="ltr"><span data-count="17">0</span></b><span>خدمة طبية منزلية</span></div>
      <div class="stat" data-reveal style="--d:.16s"><b dir="ltr"><span data-count="13">0</span></b><span>منطقة نغطيها في المملكة</span></div>
      <div class="stat" data-reveal style="--d:.24s"><b dir="ltr">24<em>/7</em></b><span>خدمة على مدار الساعة</span></div>
    </div>
  </div>

  <!-- PATHWAYS -->
  <section class="pathways" id="pathways">
    <div class="wrap">
      <div class="sec-head" data-reveal>
        <span class="kicker">مسارات الرعاية</span>
        <h2>من يحتاج الرعاية؟<br><span class="g">نبدأ من عنده</span></h2>
        <p>اختر الحالة الأقرب لأهلك، وسنعرض لك المسار المناسب والخدمات المرتبطة به مباشرة.</p>
      </div>
      <div class="path-grid">
        <div class="path-tabs" id="path-tabs" role="tablist" aria-label="مسارات الرعاية"></div>
        <div class="path-panel" data-reveal>
          <div class="path-media" id="path-media"><span class="path-badge" id="path-badge"></span></div>
          <div class="path-copy" id="path-copy"></div>
        </div>
      </div>
    </div>
  </section>

  <!-- SERVICES -->
  <section id="services">
    <div class="wrap">
      <div class="sec-head" data-reveal>
        <span class="kicker">خدماتنا</span>
        <h2>سبع عشرة خدمة،<br><span class="g">كلها تصل إلى البيت</span></h2>
        <p>فلتر حسب نوع الرعاية أو ابحث بالاسم، واطلب أي خدمة مباشرة على واتساب. جميع الخدمات باشتراك من شهر واحد حتى سنة كاملة.</p>
      </div>
      <div class="svc-tools" data-reveal>
        <div class="filters" id="filters" role="group" aria-label="تصنيفات الخدمات"></div>
        <div class="search">
          <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.8-3.8"/></svg>
          <input id="svc-search" type="search" placeholder="ابحث عن خدمة…" aria-label="ابحث عن خدمة">
        </div>
      </div>
      <p class="svc-count" id="svc-count" aria-live="polite"></p>
      <div class="svc-grid" id="svc-grid"></div>
    </div>
  </section>

  <!-- HOW -->
  <section class="steps-sec" id="how">
    <div class="wrap">
      <div class="sec-head" data-reveal>
        <span class="kicker">كيف نعمل</span>
        <h2>أربع خطوات،<br>والرعاية تبدأ</h2>
        <p>من أول رسالة حتى التقرير الدوري — مسار واضح تعرفه الأسرة من البداية.</p>
      </div>
      <div class="steps">
        <article class="step" data-reveal><div class="n num">01</div><h3>تواصلوا معنا</h3><p>بالاتصال أو واتساب، في أي وقت من اليوم أو الليل، من أي منطقة في المملكة.</p></article>
        <article class="step" data-reveal style="--d:.08s"><div class="n num">02</div><h3>نقيّم الحالة</h3><p>نراجع حالة المريض واحتياجاته مع الأسرة قبل بدء الرعاية، ونحدد الكادر المناسب.</p></article>
        <article class="step" data-reveal style="--d:.16s"><div class="n num">03</div><h3>خطة مكتوبة</h3><p>نصمّم خطة رعاية واضحة بمدة الاشتراك والزيارات والمهام، من شهر واحد حتى سنة كاملة.</p></article>
        <article class="step" data-reveal style="--d:.24s"><div class="n num">04</div><h3>متابعة وتقارير</h3><p>وجه ثابت يتابع الحالة، وتقارير واضحة تصل الأسرة أولًا بأول وين ما كانت.</p></article>
      </div>
    </div>
  </section>

  <!-- WHY -->
  <section id="why">
    <div class="wrap">
      <div class="sec-head center" data-reveal>
        <span class="kicker">لماذا أفنان</span>
        <h2>رعاية طبية موثوقة،<br><span class="g">بلمسة إنسانية</span></h2>
      </div>
      <div class="bento">
        <article class="tile dark" data-reveal style="--d:.16s">
          <div class="ic">✚</div><h3>ترخيص وتدريب</h3>
          <p>منشأة مرخّصة من وزارة الصحة، وممرضون وممرضات مرخّصون ومدرّبون حسب تفضيلكم وحالة المريض.</p>
        </article>
        <article class="tile" data-reveal>
          <div class="ic">⌂</div><h3>خصوصية البيت</h3>
          <p>نحترم طبع كل بيت وخصوصية أهله وعاداتهم، في كل منطقة من مناطق المملكة.</p>
        </article>
        <article class="tile" data-reveal style="--d:.08s">
          <div class="ic">◈</div><h3>مكافحة العدوى</h3>
          <p>أدوات معقّمة أحادية الاستخدام، والتزام كامل بإجراءات مكافحة العدوى في كل زيارة.</p>
        </article>
        <article class="tile" data-reveal style="--d:.16s">
          <div class="ic">☰</div><h3>تقارير واضحة</h3>
          <p>تقارير دورية عن حالة المريض ومؤشراته تصل الأسرة أولًا بأول، وين ما كانت.</p>
        </article>
        <article class="tile" data-reveal style="--d:.24s">
          <div class="ic">↻</div><h3>اشتراك مرن</h3>
          <p>رعاية سبعة أيام في الأسبوع باشتراك من شهر واحد حتى سنة كاملة، حسب حالة المريض.</p>
        </article>
      </div>
    </div>
  </section>

  <!-- COVERAGE -->
  <section id="coverage" style="padding-top:0">
    <div class="wrap">
      <div class="coverage-box" data-reveal>
        <div class="coverage-grid">
          <div>
            <span class="kicker" style="color:var(--lime)">التغطية</span>
            <h2>ثلاث عشرة منطقة…<br>وبيتكم واحد منها</h2>
            <p class="lead">اختر منطقتك وسيُجهَّز طلبك عليها مباشرة. نرسل الممرضين والممرضات والكوادر الصحية إلى مختلف مناطق المملكة العربية السعودية.</p>
            <a class="btn btn-green" href="#book">جهّز طلبي الآن</a>
          </div>
          <div>
            <div class="area-chips" id="area-chips" role="group" aria-label="مناطق التغطية"></div>
            <p class="coverage-note" id="coverage-note" aria-live="polite"></p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- BOOKING -->
  <section id="book" style="padding-top:0">
    <div class="wrap">
      <div class="sec-head" data-reveal>
        <span class="kicker">طلب الرعاية</span>
        <h2>ركّب طلبك،<br><span class="g">ونوصلكم وين ما كنتم</span></h2>
        <p>اختر الخدمة والمنطقة ومدة الاشتراك وتفضيل الكادر، وسنجهّز لك رسالة واتساب كاملة بضغطة واحدة.</p>
      </div>
      <div class="book-grid">
        <form class="book-form" id="book-form" data-reveal>
          <div class="field">
            <label for="b-service">الخدمة المطلوبة</label>
            <select id="b-service"></select>
          </div>
          <div class="field">
            <label for="b-region">المنطقة</label>
            <select id="b-region"></select>
          </div>
          <div class="field">
            <span>مدة الاشتراك</span>
            <div class="seg" id="durs" role="group" aria-label="مدة الاشتراك"></div>
          </div>
          <div class="field" style="margin-bottom:0">
            <span>تفضيل الكادر</span>
            <div class="seg three" id="prefs" role="group" aria-label="تفضيل الكادر"></div>
          </div>
        </form>
        <aside class="summary" data-reveal style="--d:.1s">
          <img src="/img/d8/walk.webp" alt="والدة سعودية تمشي بمساندة ممرضة أفنان وشعار المركز مطرز على سكرابها">
          <div class="summary-in">
            <h3>ملخص طلبك</h3>
            <div class="sum-row"><span>الخدمة</span><b id="sum-service"></b></div>
            <div class="sum-row"><span>المنطقة</span><b id="sum-region"></b></div>
            <div class="sum-row"><span>المدة</span><b id="sum-dur"></b></div>
            <div class="sum-row"><span>الكادر</span><b id="sum-pref"></b></div>
            <a class="btn btn-green" id="b-send" target="_blank" rel="noopener" href="#">
              <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5.1-1.3A10 10 0 1 0 12 2zm5.2 14.2c-.2.6-1.3 1.2-1.8 1.2-.5.1-1 .2-3.4-.7-2.9-1.2-4.7-4.1-4.9-4.3-.1-.2-1.1-1.5-1.1-2.9s.7-2 1-2.3c.2-.3.5-.3.7-.3h.5c.2 0 .4 0 .6.5l.9 2.1c.1.2.1.4 0 .6l-.4.6-.4.5c-.1.1-.3.3-.1.6.2.3.8 1.3 1.7 2.1 1.2 1 2.1 1.4 2.4 1.5.3.1.5.1.7-.1l1-1.2c.2-.3.4-.2.7-.1l2.1 1c.3.2.5.3.6.4 0 .1 0 .7-.2 1.2z"/></svg>
              أرسل الطلب على واتساب</a>
            <small>باشتراك فقط، من شهر واحد حتى سنة كاملة · فريقنا يرد على مدار الساعة</small>
          </div>
        </aside>
      </div>
    </div>
  </section>

  <!-- FAQ -->
  <section id="faq" style="padding-top:0">
    <div class="wrap faq-grid">
      <div class="faq-side" data-reveal>
        <span class="kicker">الأسئلة الشائعة</span>
        <h2>قبل ما تطلبون،<br><span class="g">اسألوا على مهلكم</span></h2>
        <div class="card">
          <b>ما لقيتوا إجابتكم؟</b>
          <p>فريقنا يرد مباشرة على مدار الساعة، بالاتصال أو واتساب.</p>
          <a class="btn btn-green" target="_blank" rel="noopener" href="<?= e($wa) ?>">واتساب <span class="num"><bdi dir="ltr"><?= e($shown) ?></bdi></span></a>
        </div>
      </div>
      <div id="faq-list" data-reveal style="--d:.1s"></div>
    </div>
  </section>

  <!-- CONTACT -->
  <section class="contact-sec" id="contact">
    <div class="wrap">
      <div class="sec-head" data-reveal>
        <span class="kicker">تواصلوا معنا</span>
        <h2>رقم التواصل،<br><span class="g">كلّمونا في أي وقت</span></h2>
        <p>اضغط للمراسلة على واتساب أو للاتصال مباشرة. فريقنا يرد على مدار الساعة، في جميع مناطق المملكة.</p>
      </div>
      <div class="contact-main">
        <a class="contact-big unified" href="<?= e($wa) ?>" target="_blank" rel="noopener" data-reveal>
          <small>واتساب</small><b class="num"><bdi dir="ltr"><?= e($shown) ?></bdi></b>
          <span>لطلب الرعاية والاستفسارات على مدار الساعة</span>
        </a>
        <a class="contact-big land" href="<?= e($tel) ?>" data-reveal style="--d:.08s">
          <small>اتصال مباشر</small><b class="num"><bdi dir="ltr"><?= e($shown) ?></bdi></b>
          <span>مركز أفنان الفائقة للخدمات الطبية المنزلية</span>
        </a>
      </div>
    </div>
  </section>
</main>

<footer>
  <div class="wrap">
    <div class="foot-grid">
      <div class="foot-brand">
        <img class="logo" src="/img/d8/logo.png" alt="شعار مركز أفنان الفائقة للخدمات الطبية">
        <p>مركز أفنان الفائقة للخدمات الطبية — تمريض منزلي، رعاية كبار السن، علاج طبيعي، تحاليل منزلية ورعاية الأم والمولود باشتراك من شهر حتى سنة، على مدار الساعة في جميع مناطق المملكة.</p>
        <img class="vision" src="/img/vision.png" alt="شعار رؤية المملكة العربية السعودية 2030">
      </div>
      <div>
        <h4>الموقع</h4>
        <div class="foot-links">
          <a href="#pathways">مسارات الرعاية</a><a href="#services">الخدمات</a><a href="#how">كيف نعمل</a>
          <a href="#coverage">التغطية</a><a href="#book">طلب الرعاية</a><a href="#faq">الأسئلة الشائعة</a>
        </div>
      </div>
      <div>
        <h4>تواصل معنا</h4>
        <div class="foot-links">
          <a target="_blank" rel="noopener" href="<?= e($wa) ?>">واتساب <span class="num"><bdi dir="ltr"><?= e($shown) ?></bdi></span></a>
          <a href="<?= e($tel) ?>">اتصال <span class="num"><bdi dir="ltr"><?= e($shown) ?></bdi></span></a>
          <a href="#contact">على مدار الساعة</a>
        </div>
      </div>
    </div>
    <div class="foot-bottom">
      <span>© <?= date('Y') ?> مركز أفنان الفائقة للخدمات الطبية المنزلية</span>
      <span>جميع مناطق المملكة العربية السعودية · على مدار الساعة</span>
    </div>
  </div>
</footer>

<a class="wa-float" target="_blank" rel="noopener" aria-label="تواصل عبر واتساب" href="<?= e($wa) ?>">
  <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5.1-1.3A10 10 0 1 0 12 2zm5.2 14.2c-.2.6-1.3 1.2-1.8 1.2-.5.1-1 .2-3.4-.7-2.9-1.2-4.7-4.1-4.9-4.3-.1-.2-1.1-1.5-1.1-2.9s.7-2 1-2.3c.2-.3.5-.3.7-.3h.5c.2 0 .4 0 .6.5l.9 2.1c.1.2.1.4 0 .6l-.4.6-.4.5c-.1.1-.3.3-.1.6.2.3.8 1.3 1.7 2.1 1.2 1 2.1 1.4 2.4 1.5.3.1.5.1.7-.1l1-1.2c.2-.3.4-.2.7-.1l2.1 1c.3.2.5.3.6.4 0 .1 0 .7-.2 1.2z"/></svg>
</a>
<div class="mobile-bar">
  <a class="btn btn-navy" href="<?= e($tel) ?>">اتصل <span class="num"><bdi dir="ltr"><?= e($shown) ?></bdi></span></a>
  <a class="btn btn-green" target="_blank" rel="noopener" href="<?= e($wa) ?>">واتساب</a>
</div>

<script>
var reduced=window.matchMedia("(prefers-reduced-motion: reduce)").matches;
var PHONE=<?= json_encode((string) $rep['phone']) ?>,CODE=<?= json_encode((string) $rep['code']) ?>,SHOWN=<?= json_encode((string) $shown) ?>;
function wa(m){return "https://wa.me/"+PHONE+"?text="+encodeURIComponent(m+"\n("+CODE+")")}
function esc(t){return String(t).replace(/[&<>"]/g,function(c){return {"&":"&amp;","<":"&lt;",">":"&gt;",'"':"&quot;"}[c]})}
function pad(n){return (n<10?"0":"")+n}

/* ===== مسارات الرعاية ===== */
var PATHS=[
 {tab:"كبار السن",sub:"رعاية مقيمة ومرافقة",badge:"رعاية كبار السن",img:"/img/d8/hero.webp",
  alt:"والد سعودي في بيته وممرضة أفنان تقيس ضغطه وشعار المركز مطرز على سكرابها",
  h:"كبارنا في مجلسهم… والرعاية حولهم",
  p:"وجه ثابت يعرفهم بالاسم وعاداتهم ومواعيد أدويتهم، يقيم معهم أو يرافقهم يوميًا بكرامة وخصوصية، وتقارير تطمئن الأسرة أولًا بأول.",
  points:["رعاية مقيمة أو مرافقة يومية","متابعة المؤشرات الحيوية والأدوية","مساعدة في الأنشطة اليومية والتنقل"],
  services:["رعاية كبار السن","الرعاية المنزلية المقيمة","المرافقة والرعاية اليومية"],cta:"رعاية كبار السن"},
 {tab:"التعافي والحركة",sub:"علاج طبيعي وتأهيل",badge:"العلاج الطبيعي والتأهيل",img:"/img/d8/walk.webp",
  alt:"والدة سعودية تمشي بمساندة ممرضة أفنان وشعار المركز مطرز على سكرابها",
  h:"الخطوة ترجع… في البيت نفسه",
  p:"بعد العملية أو الإصابة، جلسات علاج طبيعي وتأهيل حركي آمن داخل المنزل وحديقته، خطوة بعد خطوة حتى تثبت المشية ويعود التوازن.",
  points:["تأهيل بعد العمليات والإصابات","برامج تحسين التوازن والمشي","جلسات بأجهزة وتمارين في المنزل"],
  services:["العلاج الطبيعي المنزلي","التأهيل بعد العمليات","برامج تحسين الحركة"],cta:"العلاج الطبيعي المنزلي"},
 {tab:"الأم والمولود",sub:"أول العمر بأمان",badge:"رعاية الأم والمولود",img:"/img/d8/mom.webp",
  alt:"أم سعودية تحمل مولودها وممرضة أفنان جنبها وشعار المركز مطرز على سكرابها",
  h:"أول أسابيع العمر… بيدٍ خبيرة",
  p:"عناية متخصصة بالمولود في أسابيعه الأولى ومتابعة للأم بعد الولادة، في بيتها وبين أهلها، بهدوء وخصوصية تامة.",
  points:["عناية متخصصة بالمولود","متابعة الأم بعد الولادة","تمريض منزلي مرخّص"],
  services:["رعاية الأم والمولود","التمريض المنزلي"],cta:"رعاية الأم والمولود"},
 {tab:"المتابعة والتحاليل",sub:"أمراض مزمنة وفحوصات",badge:"التحاليل والمتابعة",img:"/img/d8/lab.webp",
  alt:"ممرضة أفنان تجهّز عينات التحاليل في بيت عميل سعودي وشعار المركز مطرز على سكرابها",
  h:"قياسات وتحاليل… من غير مشاوير",
  p:"السكري والضغط والقلب ما يحتاجون مراجعات متكررة. تحاليل وسحب عينات وأشعة في البيت، ومتابعة طبية موثّقة تصل نتائجها للأسرة.",
  points:["تحاليل وفحوصات منزلية","سحب عينات وأشعة في البيت","استشارات ومتابعة طبية"],
  services:["التحاليل والفحوصات المنزلية","سحب العينات","الأشعة المنزلية"],cta:"التحاليل والفحوصات المنزلية"}
];
var pathTabs=document.getElementById("path-tabs"),pathMedia=document.getElementById("path-media"),
    pathCopy=document.getElementById("path-copy"),pathBadge=document.getElementById("path-badge");
PATHS.forEach(function(p){
  var im=document.createElement("img");im.src=p.img;im.alt=p.alt;im.loading="lazy";
  pathMedia.insertBefore(im,pathBadge);
});
var pathBtns=PATHS.map(function(p,i){
  var b=document.createElement("button");b.type="button";b.className="path-tab";b.setAttribute("role","tab");
  b.setAttribute("aria-selected","false");
  b.innerHTML='<span class="n num">'+pad(i+1)+'</span><span><b>'+p.tab+'</b><small>'+p.sub+'</small></span><span class="arr">←</span>';
  b.onclick=function(){setPath(i)};pathTabs.appendChild(b);return b;
});
function setPath(i){
  var p=PATHS[i];
  Array.prototype.forEach.call(pathMedia.querySelectorAll("img"),function(im,k){im.classList.toggle("on",k===i)});
  pathBtns.forEach(function(b,k){b.setAttribute("aria-selected",k===i?"true":"false")});
  pathBadge.textContent=p.badge;
  pathCopy.classList.remove("swap");void pathCopy.offsetWidth;pathCopy.classList.add("swap");
  pathCopy.innerHTML="<h3>"+p.h+"</h3><p>"+p.p+"</p><ul class='path-points'>"
    +p.points.map(function(x){return "<li>"+x+"</li>"}).join("")+"</ul>"
    +"<div class='path-services'>"+p.services.map(function(s){return "<span>"+s+"</span>"}).join("")+"</div>"
    +"<a class='btn btn-green' target='_blank' rel='noopener' href='"+wa("السلام عليكم، أرغب في الاستفسار عن خدمة: "+p.cta)+"'>اطلب هذا المسار</a>";
}
setPath(0);

/* ===== الخدمات ===== */
var ICONS={
 "الخدمات الطبية":'<path d="M12 21s-7-4.6-9.3-9A5.4 5.4 0 0 1 12 6.4 5.4 5.4 0 0 1 21.3 12C19 16.4 12 21 12 21Z"/><path d="M4 12h4l2-3 3 6 2-3h5"/>',
 "التمريض المنزلي":'<path d="M12 3v18M5 8h14M7 21h10"/><circle cx="12" cy="8" r="3.2"/>',
 "كبار السن":'<circle cx="12" cy="7" r="3.4"/><path d="M5 21c.8-3.8 3.4-5.6 7-5.6s6.2 1.8 7 5.6"/>',
 "الأم والمولود":'<circle cx="12" cy="12" r="8.5"/><circle cx="12" cy="10" r="3"/><path d="M6.5 18.5c1.6-1.8 3.4-2.6 5.5-2.6s3.9.8 5.5 2.6"/>',
 "العلاج الطبيعي والتأهيل":'<path d="M4 19c4-1 5-4 5-7V5"/><path d="M4 19h16"/><circle cx="15" cy="7" r="3.4"/><path d="m13 12 3 3 4-1"/>',
 "التحاليل والأشعة":'<path d="M9 3h6M10 3v6l-5 9a2.4 2.4 0 0 0 2.1 3.6h9.8A2.4 2.4 0 0 0 19 18l-5-9V3"/><path d="M7.5 15h9"/>'
};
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
var cats=["الكل"];SERVICES.forEach(function(s){if(cats.indexOf(s[0])<0)cats.push(s[0])});
var activeCat="الكل",query="";
var filtersEl=document.getElementById("filters");
cats.forEach(function(c){
  var b=document.createElement("button");b.type="button";b.className="filter";b.textContent=c;
  b.setAttribute("aria-pressed",c==="الكل"?"true":"false");
  b.onclick=function(){activeCat=c;
    Array.prototype.forEach.call(filtersEl.children,function(x){x.setAttribute("aria-pressed","false")});
    b.setAttribute("aria-pressed","true");renderServices()};
  filtersEl.appendChild(b);
});
document.getElementById("svc-search").addEventListener("input",function(e){query=e.target.value.trim();renderServices()});
function renderServices(){
  var rows=SERVICES.filter(function(s){
    return (activeCat==="الكل"||s[0]===activeCat)&&(!query||(s[1]+" "+s[2]).indexOf(query)>-1);
  });
  document.getElementById("svc-count").innerHTML="عرض <b>"+rows.length+"</b> من <b>17</b> خدمة";
  var grid=document.getElementById("svc-grid");
  if(!rows.length){grid.innerHTML='<div class="svc-empty">لا توجد خدمة مطابقة لبحثك — جرّب كلمة أخرى أو كلّمنا على <b class="num" dir="ltr">'+SHOWN+'</b></div>';return}
  grid.innerHTML=rows.map(function(s,i){
    return '<article class="svc" style="--d:'+(Math.min(i,8)*0.05)+'s">'
      +'<div class="svc-top"><span class="svc-icon"><svg viewBox="0 0 24 24" aria-hidden="true">'+ICONS[s[0]]+'</svg></span>'
      +'<span class="svc-num num">'+pad(SERVICES.indexOf(s)+1)+'</span></div>'
      +'<span class="svc-cat">'+s[0]+'</span><h3>'+s[1]+'</h3><p>'+s[2]+'</p>'
      +'<a target="_blank" rel="noopener" href="'+wa("السلام عليكم، أرغب في الاستفسار عن خدمة: "+s[1])+'">اطلب الخدمة <i>←</i></a></article>';
  }).join("");
}
renderServices();

/* ===== المناطق والحجز ===== */
var AREAS=["الرياض","مكة المكرمة","المدينة المنورة","المنطقة الشرقية","القصيم","حائل","تبوك","الحدود الشمالية","جازان","نجران","الباحة","الجوف","عسير"];
var sel=document.getElementById("b-service"),reg=document.getElementById("b-region"),send=document.getElementById("b-send");
sel.innerHTML=SERVICES.map(function(s){return "<option>"+s[1]+"</option>"}).join("")+"<option>خدمة أخرى</option>";
sel.value="رعاية كبار السن";
reg.innerHTML=AREAS.map(function(a){return "<option>"+a+"</option>"}).join("");
var durValue="شهر واحد",prefValue="ممرضة";
function update(){
  document.getElementById("sum-service").textContent=sel.value;
  document.getElementById("sum-region").textContent=reg.value;
  document.getElementById("sum-dur").textContent=durValue;
  document.getElementById("sum-pref").textContent=prefValue;
  send.href=wa("السلام عليكم، أرغب في حجز خدمة: "+sel.value+" · المنطقة: "+reg.value+" · مدة الاشتراك: "+durValue+" · تفضيل الكادر: "+prefValue);
  document.getElementById("coverage-note").textContent="المنطقة المختارة حاليًا: "+reg.value+" — أكمل طلبك في قسم طلب الرعاية بالأسفل.";
  Array.prototype.forEach.call(document.getElementById("area-chips").children,function(ch){
    ch.setAttribute("aria-pressed",ch.textContent===reg.value?"true":"false")});
}
var chipsEl=document.getElementById("area-chips");
AREAS.forEach(function(a){
  var b=document.createElement("button");b.type="button";b.className="area-chip";b.textContent=a;
  b.setAttribute("aria-pressed","false");
  b.onclick=function(){reg.value=a;update()};
  chipsEl.appendChild(b);
});
function segGroup(el,items,onPick){
  items.forEach(function(it,i){
    var b=document.createElement("button");b.type="button";
    b.innerHTML=it[0]+(it[1]?"<small>"+it[1]+"</small>":"");
    b.setAttribute("aria-pressed",i===0?"true":"false");
    b.onclick=function(){Array.prototype.forEach.call(el.children,function(x){x.setAttribute("aria-pressed","false")});
      b.setAttribute("aria-pressed","true");onPick(it);update()};
    el.appendChild(b);
  });
}
segGroup(document.getElementById("durs"),
  [["شهر","واحد","شهر واحد"],["3 أشهر","","ثلاثة أشهر"],["6 أشهر","","ستة أشهر"],["سنة","كاملة","سنة كاملة"]],
  function(it){durValue=it[2]});
segGroup(document.getElementById("prefs"),
  [["ممرضة"],["ممرض"],["حسب الحالة"]],
  function(it){prefValue=it[0]});
sel.onchange=update;reg.onchange=update;update();
document.getElementById("book-form").addEventListener("submit",function(e){e.preventDefault()});

/* ===== الأسئلة ===== */
var FAQ=<?= json_encode(array_map(fn($f) => [$f['q'], $f['a']], array_slice($data['faq'], 0, 6)), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?>;
document.getElementById("faq-list").innerHTML=FAQ.map(function(f,i){
  return "<details"+(i===0?" open":"")+'><summary>'+esc(f[0])+"<i>+</i></summary><p>"+esc(f[1])+"</p></details>"}).join("");


/* ===== قائمة الجوال ===== */
var menuBtn=document.getElementById("menu-btn"),mobileNav=document.getElementById("mobile-nav");
menuBtn.onclick=function(){
  var open=mobileNav.classList.toggle("open");
  menuBtn.setAttribute("aria-expanded",open?"true":"false");
  menuBtn.textContent=open?"✕":"☰";
};
mobileNav.addEventListener("click",function(){mobileNav.classList.remove("open");menuBtn.textContent="☰";menuBtn.setAttribute("aria-expanded","false")});

/* ===== الظهور والعدّادات ===== */
function countUp(el){
  var end=+el.getAttribute("data-count");if(reduced){el.textContent=end;return}
  var t0=null;
  function tick(t){if(!t0)t0=t;var p=Math.min((t-t0)/1500,1);
    el.textContent=Math.round(end*(1-Math.pow(1-p,4)));
    if(p<1)requestAnimationFrame(tick)}
  requestAnimationFrame(tick);
}
function revealEl(el){if(el.classList.contains("in"))return;el.classList.add("in");
  el.querySelectorAll("[data-count]").forEach(countUp)}
var io=new IntersectionObserver(function(es){
  es.forEach(function(e){if(e.isIntersecting){revealEl(e.target);io.unobserve(e.target)}});
},{threshold:.06,rootMargin:"0px 0px 8% 0px"});
var pendingReveal=[];
document.querySelectorAll("[data-reveal]").forEach(function(el){io.observe(el);pendingReveal.push(el)});
function sweepReveal(){pendingReveal=pendingReveal.filter(function(el){
  if(el.classList.contains("in"))return false;
  if(el.getBoundingClientRect().top<innerHeight*1.08){revealEl(el);return false}return true})}
addEventListener("scroll",sweepReveal,{passive:true});
addEventListener("resize",sweepReveal);
setTimeout(sweepReveal,400);

/* ===== الهيدر وشريط التقدم وبارالاكس الهيرو ===== */
var progressEl=document.getElementById("progress"),headerEl=document.getElementById("site-header");
var ticking=false;
function onScroll(){
  ticking=false;
  var y=scrollY,max=document.documentElement.scrollHeight-innerHeight;
  progressEl.style.width=(max>0?(y/max*100):0)+"%";
  headerEl.classList.toggle("scrolled",y>40);
}
addEventListener("scroll",function(){if(!ticking){ticking=true;requestAnimationFrame(onScroll)}},{passive:true});
onScroll();
/* تمييز القسم الحالي في قائمة الهيدر */
var navLinks=document.querySelectorAll("nav.main a,.mobile-nav a");
var navIO=new IntersectionObserver(function(es){
  es.forEach(function(e){
    if(!e.isIntersecting)return;
    navLinks.forEach(function(a){a.classList.toggle("active",a.getAttribute("href")==="#"+e.target.id)});
  });
},{rootMargin:"-38% 0px -55% 0px"});
["pathways","services","how","coverage","book","faq","contact"].forEach(function(id){
  var s=document.getElementById(id);if(s)navIO.observe(s);
});
if(!reduced&&matchMedia("(hover:hover) and (pointer:fine)").matches){
  var heroImg=document.getElementById("hero-img"),visual=document.querySelector(".hero-visual");
  visual.addEventListener("pointermove",function(e){
    var r=visual.getBoundingClientRect();
    var x=(e.clientX-r.left)/r.width-.5,y=(e.clientY-r.top)/r.height-.5;
    heroImg.style.transform="scale(1.1) translate("+(x*-14)+"px,"+(y*-12)+"px)";
  });
  visual.addEventListener("pointerleave",function(){heroImg.style.transform="scale(1.06)"});
}
</script>
<script src="/js/gsap.min.js" defer></script>
<script src="/js/ScrollTrigger.min.js" defer></script>
<script src="/js/afnan-motion.js?v=<?= @filemtime(__DIR__ . '/../js/afnan-motion.js') ?>" defer></script>
<script>document.addEventListener("DOMContentLoaded",function(){var A=window.AfnanMotion;if(A&&A.ok)A.auto({"cards": ".card, .step"})});</script>
<?= $track ?>
</body>
</html>
