<?php
/*
 * Theme «نور» (care1): the Afnan design the owner picked (navy, medical green and gold, an arch hero with a
 * follow-up card, stats, photo cards, programs, FAQ, a WhatsApp request form), moved onto a rep site.
 * Changed for the rep site: only the rep's number (the form and every WhatsApp link end with the site code),
 * no reviews, socials, center numbers or email, no claims the rep texts don't carry (ambulances).
 * Inner pages (services, a section, about, FAQ, contact) are built from data.json in the same look.
 */
if (!isset($rep, $data, $I)) { http_response_code(404); exit; }
require __DIR__ . '/_kit.php';
$home = $page === 'home';
$hp = $home ? '' : $u('/');
$img = '/img/d1/';
$secImg = ['nurse' => 's-nursing', 'elder' => 's-elderly', 'med' => 's-doctor', 'kids' => 's-mother', 'rehab' => 's-physio', 'lab' => 'p-chronic'];
$inner = function (string $title, string $lead, array $trail, string $photo = '') use ($crumbs, $img): string {
    return '<section class="hero ihero' . ($photo ? '' : ' noimg') . '"><div class="container"><div>' . str_replace('class="crumbs"', 'class="crumb"', $crumbs($trail))
        . '<h1 class="reveal">' . e($title) . '</h1><p class="lead reveal d1">' . e($lead) . '</p></div>'
        . ($photo ? '<div class="ih-ph reveal d2"><img src="' . $img . $photo . '.webp" alt=""></div>' : '') . '</div></section>';
};
echo $K['head']('noor', '#0d1847', '<script>(function(){var t=null;try{t=localStorage.getItem("afnan-theme")}catch(e){}if(!t)t=window.matchMedia&&matchMedia("(prefers-color-scheme: dark)").matches?"dark":"light";document.documentElement.setAttribute("data-theme",t)})();</script>' . $K['fonts']('family=IBM+Plex+Sans+Arabic:wght@300;400;500;600;700'));
?>
<body>
<a class="skip" href="#main">تخطَّ إلى المحتوى</a>

<!-- =========================================================
     1) الشريط العلوي
     ========================================================= -->
<header class="header" id="header">
  <div class="container">
    <a class="brand" href="<?= $hp ?>#top" aria-label="مركز أفنان الفائقة، الصفحة الرئيسية">
      <span class="brand-mark" aria-hidden="true"><img src="/img/mark.png" alt="" width="36" height="31"></span>
      <span><b>أفنان الفائقة</b><small>رعايتهم في راحة بيتهم</small></span>
    </a>

    <nav class="nav" id="nav" aria-label="القائمة الرئيسية">
      <a href="<?= $hp ?>#about">من نحن</a>
      <a href="<?= $hp ?>#services">خدماتنا</a>
      <a href="<?= $hp ?>#why">لماذا نحن</a>
      <a href="<?= $hp ?>#programs">برامج الرعاية</a>
      <a href="<?= $hp ?>#faq">الأسئلة الشائعة</a>
      <a href="<?= $hp ?>#contact">تواصل معنا</a>
      <a class="btn btn-primary" href="<?= $hp ?>#contact">اطلب الرعاية الآن</a>
    </nav>

    <div class="header-actions">
      <button class="icon-btn theme-toggle" id="themeToggle" type="button" aria-label="تبديل الوضع الفاتح والداكن">
        <svg class="sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="12" r="4.5"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg>
        <svg class="moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20.5 14.5A8.5 8.5 0 0 1 9.5 3.5 8.5 8.5 0 1 0 20.5 14.5z"/></svg>
      </button>
      <a class="btn btn-primary" href="<?= $hp ?>#contact">اطلب الرعاية الآن</a>
      <button class="icon-btn menu-btn" id="menuBtn" type="button" aria-label="فتح القائمة" aria-expanded="false" aria-controls="nav"><span></span></button>
    </div>
  </div>
</header>

<main id="main">
<?php if ($home): ?>

<!-- =========================================================
     2) القسم الرئيسي (Hero)
     ========================================================= -->
<section class="hero" id="top" aria-labelledby="heroTitle">
  <!-- نقش هندسي خفيف في الخلفية -->
  <svg class="hero-pattern" aria-hidden="true" width="100%" height="100%">
    <defs>
      <pattern id="pat" width="64" height="64" patternUnits="userSpaceOnUse">
        <path d="M32 4 L36 28 L60 32 L36 36 L32 60 L28 36 L4 32 L28 28 Z" fill="none" stroke="rgba(199,160,74,.13)" stroke-width="1"/>
      </pattern>
      <linearGradient id="fade" x1="0" y1="0" x2="1" y2="0"><stop offset="0" stop-color="#fff" stop-opacity="1"/><stop offset=".6" stop-color="#fff" stop-opacity="0"/></linearGradient>
      <mask id="m"><rect width="100%" height="100%" fill="url(#fade)"/></mask>
    </defs>
    <rect width="100%" height="100%" fill="url(#pat)" mask="url(#m)"/>
  </svg>

  <div class="container">
    <div>
      <span class="hero-badge reveal"><span class="live-dot" aria-hidden="true"></span>فريقنا متاح على مدار 24 ساعة · جميع مناطق المملكة</span>
      <!-- نص العنوان الرئيسي -->
      <h1 id="heroTitle" class="reveal d1">أفنان الفائقة..<br>رعايتهم في <span class="gold" style="white-space:nowrap">راحة بيتهم</span></h1>
      <p class="lead reveal d2">ممرضون وممرضات وأطباء مؤهلون يرعون مريضكم في بيته، باشتراك شهري أو سنوي، مع تقارير متابعة دورية تطمّنكم عليه وأنتم بعيد.</p>
      <div class="hero-actions reveal d3">
        <a class="btn btn-primary" href="<?= $hp ?>#contact">اطلب الرعاية الآن <svg class="arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5M11 6l-6 6 6 6"/></svg></a>
        <a class="btn btn-ghost" href="<?= $hp ?>#services">اكتشف خدماتنا</a>
      </div>
      <div class="hero-trust reveal d4">
        <span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3l7 3v5c0 4.5-3 8.2-7 10-4-1.8-7-5.5-7-10V6l7-3z"/><path d="M9 12l2 2 4-4"/></svg>كوادر مؤهلة ومرخّصة</span>
        <span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>24 ساعة طوال الأسبوع</span>
        <span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/></svg>اشتراك من شهر حتى سنة</span>
      </div>
    </div>

    <!-- رسم توضيحي: بيت داخل قوس + بطاقات عائمة -->
    <div class="hero-visual reveal d2">
      <div class="arch">
        <img class="arch-img" src="/img/d1/hero.webp" alt="ممرضة من أفنان الفائقة تساعد سيدة كبيرة في السن داخل بيتها" width="1100" height="614" fetchpriority="high">
      </div>

      <div class="float-card shift" aria-hidden="true">
        <span class="avatar"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4.4 3.6-8 8-8s8 3.6 8 8"/></svg></span>
        <span><b>الممرضة مع المريض</b><small><span class="live-dot"></span>رعاية مقيمة الآن</small></span>
      </div>

      <div class="float-card report" aria-hidden="true">
        <div class="report-head">
          <span class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 4h6l1 2h3v15H5V6h3z"/><path d="M9 12h6M9 16h4"/></svg></span>
          <span><b>تقرير المتابعة اليومي</b><small>يصل للأسرة بانتظام</small></span>
        </div>
        <ul>
          <li><span>الأدوية في مواعيدها</span><span class="tick"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5 9-10"/></svg></span></li>
          <li><span>الضغط والسكر</span><b class="num">تم القياس</b></li>
          <li><span>الوجبات والسوائل</span><span class="tick"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5 9-10"/></svg></span></li>
        </ul>
        <span class="sample">نموذج توضيحي لشكل التقرير</span>
      </div>
    </div>
  </div>
</section>

<!-- =========================================================
     3) من نحن + أرقام الإنجازات
     ========================================================= -->
<section class="section" id="about" aria-labelledby="aboutTitle">
  <div class="container about-grid">
    <div class="about-text">
      <span class="eyebrow reveal">من نحن</span>
      <h2 id="aboutTitle" class="reveal d1" style="font-size:clamp(30px,4.2vw,46px);margin-top:12px">رعاية طبية متكاملة،<br>والمريض بين أهله</h2>
      <p class="reveal d2">مركز أفنان الفائقة للخدمات الطبية المنزلية، مقرّه الرياض ويخدم جميع مناطق المملكة. نوفر رعاية طبية متكاملة في منزل المريض بفريق مؤهل يضم أكثر من <?= $staff ?> ممرضًا وممرضة وطبيبًا، على مدار 24 ساعة.</p>
      <p class="reveal d3">نعمل باشتراك شهري أو سنوي فقط، لأن الرعاية الحقيقية تحتاج خطة واضحة وفريقًا ثابتًا يعرف المريض ويتابعه يومًا بيوم، ونرسل للأسرة تقارير متابعة دورية.</p>
      <div class="quote reveal d4">«هدفنا أن يبقى المريض بين أهله، وتطمئن الأسرة عليه.»</div>
    </div>

    <div class="about-side">
    <figure class="about-photo reveal"><img src="/img/d1/about.webp" alt="ممرضة من أفنان تراجع تقرير المتابعة مع أسرة المريض" width="825" height="1100" loading="lazy"></figure>
    <!-- الأرقام: عدّل data-count لتغيير الرقم -->
    <div class="stats">
      <div class="stat reveal"><div class="value"><span class="unit">+</span><span class="num" data-count="<?= $staff ?>">0</span></div><p>ممرض وممرضة وطبيب ضمن فريقنا</p></div>
      <div class="stat reveal d1"><div class="value"><span class="num" data-count="13">0</span></div><p>منطقة نغطيها في المملكة</p></div>
      <div class="stat reveal d2"><div class="value"><span class="num" data-count="24">0</span><span class="unit">/7</span></div><p>ساعة يوميًا، طوال أيام الأسبوع</p></div>
      <div class="stat reveal d3"><div class="value"><span class="num" data-count="12">0</span></div><p>شهرًا أقصى مدة للاشتراك، ويبدأ من شهر واحد</p></div>
    </div>
    </div>
  </div>
</section>

<!-- =========================================================
     4) الخدمات
     ========================================================= -->
<section class="section services" id="services" aria-labelledby="servicesTitle">
  <div class="container">
    <div class="sec-head center">
      <span class="eyebrow reveal">خدماتنا</span>
      <h2 id="servicesTitle" class="reveal d1">كل ما يحتاجه مريضكم، في بيته</h2>
      <p class="reveal d2">جميع الخدمات ضمن اشتراك شهري أو سنوي، بخطة رعاية مكتوبة وفريق ثابت.</p>
    </div>

    <div class="cards">
      <article class="card reveal">
        <div class="card-photo"><img src="/img/d1/s-nursing.webp" alt="ممرض من أفنان يقيس ضغط مريض في بيته" loading="lazy" width="825" height="1100"></div>
        <div class="card-body">
        <div class="card-icon"><svg viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 28V14l10-8 10 8v14"/><path d="M16 24c-3.4-2.4-5.6-4.3-5.6-6.7a2.8 2.8 0 0 1 5.6-1.1 2.8 2.8 0 0 1 5.6 1.1c0 2.4-2.2 4.3-5.6 6.7z"/></svg></div>
        <h3>التمريض المنزلي</h3>
        <p>ممرض أو ممرضة مقيمة مع المريض في بيته: أدوية، جروح، محاليل، ومتابعة للمؤشرات الحيوية.</p>
        <span class="tag">ممرض أو ممرضة حسب تفضيلكم</span>
      </div>
      </article>
      <article class="card reveal d1">
        <div class="card-photo"><img src="/img/d1/s-elderly.webp" alt="ممرضة تجالس سيدة كبيرة في السن" loading="lazy" width="825" height="1100"></div>
        <div class="card-body">
        <div class="card-icon"><svg viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="13" cy="7" r="3"/><path d="M13 10v8l-4 10M13 18l4 4v6M13 13l-4 3M22 16v12M22 16a3 3 0 0 0-3-3"/></svg></div>
        <h3>رعاية كبار السن</h3>
        <p>مرافقة يومية تحفظ الكرامة والراحة، ومساعدة في الحركة والأكل والنظافة الشخصية، ومتابعة للأدوية.</p>
        <span class="tag">رعاية مقيمة</span>
      </div>
      </article>
      <article class="card reveal d2">
        <div class="card-photo"><img src="/img/d1/s-surgery.webp" alt="ممرض يعتني بجرح مريض بعد عملية" loading="lazy" width="825" height="1100"></div>
        <div class="card-body">
        <div class="card-icon"><svg viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="5" y="9" width="22" height="16" rx="3"/><path d="M12 9V6h8v3M16 13v8M12 17h8"/></svg></div>
        <h3>رعاية ما بعد العمليات</h3>
        <p>عناية بالجرح وتغيير الضماد بأدوات معقّمة، ومراقبة للمؤشرات حتى يتعافى المريض بأمان.</p>
        <span class="tag">تقارير للطبيب المعالج</span>
      </div>
      </article>
      <article class="card reveal">
        <div class="card-photo"><img src="/img/d1/s-physio.webp" alt="أخصائي علاج طبيعي يساعد مريضًا على المشي" loading="lazy" width="825" height="1100"></div>
        <div class="card-body">
        <div class="card-icon"><svg viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="18" cy="6" r="3"/><path d="M8 14l6-3 5 2 4 6M14 11l-2 8 6 3v6M12 19l-5 8"/></svg></div>
        <h3>العلاج الطبيعي المنزلي</h3>
        <p>تأهيل بعد الجلطات والإصابات والعمليات، بجلسات منتظمة وتمارين منزلية وتقييم دوري للتقدّم.</p>
        <span class="tag">خطة جلسات واضحة</span>
      </div>
      </article>
      <article class="card reveal d1">
        <div class="card-photo"><img src="/img/d1/s-doctor.webp" alt="طبيب يتابع حالة مريض في منزله" loading="lazy" width="825" height="1100"></div>
        <div class="card-body">
        <div class="card-icon"><svg viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 4v10a6 6 0 0 0 12 0V4M8 4h4M20 4h4"/><path d="M16 20v3a5 5 0 0 0 10 0v-2"/><circle cx="26" cy="19" r="2"/></svg></div>
        <h3>الطبيب والتحاليل المنزلية</h3>
        <p>طبيب يتابع الحالة ويعدّل الخطة العلاجية، وسحب للعينات في البيت مع وصول النتائج لكم، ضمن الاشتراك.</p>
        <span class="tag">بدون مشاوير للمستشفى</span>
      </div>
      </article>
      <article class="card reveal d2">
        <div class="card-photo"><img src="/img/d1/s-mother.webp" alt="ممرضة مع أم ومولودها" loading="lazy" width="825" height="1100"></div>
        <div class="card-body">
        <div class="card-icon"><svg viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="13" cy="8" r="3.5"/><path d="M6 27v-5a7 7 0 0 1 14 0"/><circle cx="23" cy="19" r="3"/><path d="M20 27a3 3 0 0 1 6 0"/></svg></div>
        <h3>رعاية الأم بعد الولادة</h3>
        <p>دعم للأم في الأسابيع الأولى، وعناية بالمولود: الرضاعة، والنوم الآمن، والسرّة، ومتابعة صحة الأم.</p>
        <span class="tag">ممرضة مختصة</span>
      </div>
      </article>
    </div>
  </div>
</section>

<!-- =========================================================
     5) لماذا تختارنا
     ========================================================= -->
<section class="section" id="why" aria-labelledby="whyTitle">
  <div class="container why-grid">
    <div class="why-side">
      <span class="eyebrow reveal">لماذا أفنان الفائقة</span>
      <h2 id="whyTitle" class="reveal d1" style="font-size:clamp(30px,4.2vw,46px);margin-top:12px">لأن أهلكم يستاهلون رعاية تشبه البيت</h2>
      <p class="reveal d2" style="margin-top:14px;color:var(--muted);font-size:18px">ما نرسل كادرًا ونختفي. نبقى مع الحالة من أول يوم حتى آخر يوم في الاشتراك.</p>
      <a class="btn btn-primary reveal d3" href="<?= $hp ?>#contact">احكوا لنا عن حالة مريضكم</a>
      <figure class="why-photo reveal d4"><img src="/img/d1/why.webp" alt="ممرض من أفنان يصل إلى بيت المريض ويستقبله صاحب البيت" width="825" height="1100" loading="lazy"></figure>
    </div>
    <div class="features">
      <div class="feature reveal"><span class="n">01</span><h3>فريق ثابت مع الحالة</h3><p>نفس الكادر يرافق المريض طوال الاشتراك، فيعرف عاداته وأدويته ويطمئن له.</p></div>
      <div class="feature reveal d1"><span class="n">02</span><h3>تقارير دورية للأسرة</h3><p>تعرفون كل جديد عن حالة مريضكم حتى لو كنتم في مدينة أخرى.</p></div>
      <div class="feature reveal d2"><span class="n">03</span><h3>جاهزية على مدار الساعة</h3><p>فريق مناوب على مدار الساعة، بالاتصال أو واتساب.</p></div>
      <div class="feature reveal d3"><span class="n">04</span><h3>ممرض أو ممرضة حسب تفضيلكم</h3><p>نختار الكادر المناسب لحالة المريض وخصوصية البيت، بأدوات معقّمة ومعايير صحية.</p></div>
    </div>
  </div>
</section>

<!-- =========================================================
     6) برامج الرعاية (بدل معرض الأعمال: نماذج لما نقدمه)
     ========================================================= -->
<section class="section programs" id="programs" aria-labelledby="programsTitle">
  <div class="container">
    <div class="sec-head center">
      <span class="eyebrow reveal">برامج الرعاية</span>
      <h2 id="programsTitle" class="reveal d1">برامج جاهزة لأكثر الحالات اللي نخدمها</h2>
      <p class="reveal d2">كل برنامج يُفصَّل على حالة المريض بعد التقييم، ومدته من شهر حتى سنة.</p>
    </div>
    <div class="prog-grid">
      <article class="prog reveal">
        <div class="prog-cover c1"><span class="dur">من شهر حتى سنة</span><img src="/img/d1/p-elderly.webp" alt="ممرضة ترافق سيدة كبيرة في السن في حديقة البيت" loading="lazy" width="1100" height="821"></div>
        <div class="prog-body"><h3>الرعاية المقيمة لكبار السن</h3><p>ممرضة مقيمة على مدار الساعة لكبار السن محدودي الحركة وأصحاب الأمراض المزمنة.</p><ul><li>مرافقة يومية ومساعدة في الحركة</li><li>متابعة الأدوية والمؤشرات</li><li>تقارير دورية للأسرة</li></ul></div>
      </article>
      <article class="prog reveal d1">
        <div class="prog-cover c2"><span class="dur">من شهر إلى 3 أشهر</span><img src="/img/d1/p-recovery.webp" alt="ممرض يغيّر ضماد جرح بعد عملية" loading="lazy" width="1100" height="821"></div>
        <div class="prog-body"><h3>التعافي بعد العمليات</h3><p>رعاية تمريضية منتظمة بعد الخروج من المستشفى حتى يقف المريض على رجليه.</p><ul><li>العناية بالجرح وتغيير الضماد</li><li>مراقبة علامات الالتهاب</li><li>تنسيق مع الطبيب المعالج</li></ul></div>
      </article>
      <article class="prog reveal d2">
        <div class="prog-cover c3"><span class="dur">من شهر إلى 3 أشهر</span><img src="/img/d1/p-rehab.webp" alt="أخصائية علاج طبيعي مع مريضة" loading="lazy" width="1100" height="821"></div>
        <div class="prog-body"><h3>التأهيل الحركي</h3><p>علاج طبيعي في البيت بعد الجلطات والإصابات وتغيير المفاصل.</p><ul><li>جلسات علاج طبيعي منتظمة</li><li>تمارين منزلية مع الأسرة</li><li>تقييم دوري للتقدّم</li></ul></div>
      </article>
      <article class="prog reveal">
        <div class="prog-cover c4"><span class="dur">من شهر حتى سنة</span><img src="/img/d1/p-chronic.webp" alt="ممرضة تقيس السكر لرجل كبير في السن" loading="lazy" width="1100" height="821"></div>
        <div class="prog-body"><h3>متابعة الأمراض المزمنة</h3><p>متابعة مستمرة لمرضى السكري والضغط والقلب، وتحاليل دورية في البيت.</p><ul><li>قياسات منتظمة وتسجيلها</li><li>سحب العينات في البيت</li><li>إرشاد غذائي ودوائي</li></ul></div>
      </article>
      <article class="prog reveal d1">
        <div class="prog-cover c5"><span class="dur">من شهر حتى سنة</span><img src="/img/d1/p-bed.webp" alt="ممرض يتابع مريضًا في سريره" loading="lazy" width="1100" height="821"></div>
        <div class="prog-body"><h3>رعاية طريحي الفراش</h3><p>رعاية تمريضية متكاملة للمرضى الملازمين للسرير، مع وقاية من قرح الفراش.</p><ul><li>تغيير الوضعية بانتظام</li><li>العناية بالجلد والنظافة</li><li>التغذية بالأنبوب عند الحاجة</li></ul></div>
      </article>
      <article class="prog reveal d2">
        <div class="prog-cover c6"><span class="dur">شهر قابل للتجديد</span><img src="/img/d1/p-mother.webp" alt="ممرضة مع أم ومولودها" loading="lazy" width="1100" height="821"></div>
        <div class="prog-body"><h3>الأم والمولود</h3><p>ممرضة مختصة تدعم الأم وتعتني بالمولود في أسابيعه الأولى.</p><ul><li>دعم الرضاعة الطبيعية</li><li>العناية بالسرّة والنظافة</li><li>متابعة صحة الأم بعد الولادة</li></ul></div>
      </article>
    </div>
  </div>
</section>

<!-- =========================================================
     8) الأسئلة الشائعة (عدّل الأسئلة والإجابات هنا)
     ========================================================= -->
<section class="section" id="faq" aria-labelledby="faqTitle">
  <div class="container faq-grid">
    <div>
      <span class="eyebrow reveal">الأسئلة الشائعة</span>
      <h2 id="faqTitle" class="reveal d1" style="font-size:clamp(30px,4.2vw,46px);margin-top:12px">عندك سؤال قبل ما تبدأ؟</h2>
      <p class="reveal d2" style="margin-top:14px;color:var(--muted);font-size:18px">هذي أكثر الأسئلة اللي تصلنا. وإذا ما لقيت إجابتك، كلّمنا مباشرة.</p>
      <div class="faq-help reveal d3"><small>اتصال وواتساب، على مدار الساعة</small><a href="<?= e($tel) ?>" class="num"><?= e($shown) ?></a></div>
    </div>
    <div id="accordion">
      <div class="acc reveal"><h3><button class="acc-btn" type="button" aria-expanded="false" aria-controls="a1" id="q1">هل تقدمون زيارات منفردة؟<span class="pm" aria-hidden="true"></span></button></h3><div class="acc-panel" id="a1" role="region" aria-labelledby="q1"><div><p>لا، خدماتنا باشتراك فقط، من شهر واحد حتى سنة كاملة، عشان يكون للحالة خطة رعاية واضحة وفريق ثابت يتابعها.</p></div></div></div>
      <div class="acc reveal d1"><h3><button class="acc-btn" type="button" aria-expanded="false" aria-controls="a2" id="q2">كم سعر الاشتراك؟<span class="pm" aria-hidden="true"></span></button></h3><div class="acc-panel" id="a2" role="region" aria-labelledby="q2"><div><p>السعر يختلف حسب حالة المريض ونوع الخدمة ومدة الاشتراك. نقيّم الحالة أولًا، ثم نوضّح لكم السعر بالتفصيل قبل أي التزام.</p></div></div></div>
      <div class="acc reveal d2"><h3><button class="acc-btn" type="button" aria-expanded="false" aria-controls="a3" id="q3">هل تغطّون مدينتي؟<span class="pm" aria-hidden="true"></span></button></h3><div class="acc-panel" id="a3" role="region" aria-labelledby="q3"><div><p>نعم، مقرّنا في الرياض ونخدم جميع مناطق المملكة العربية السعودية.</p></div></div></div>
      <div class="acc reveal d3"><h3><button class="acc-btn" type="button" aria-expanded="false" aria-controls="a4" id="q4">هل أقدر أختار ممرض أو ممرضة؟<span class="pm" aria-hidden="true"></span></button></h3><div class="acc-panel" id="a4" role="region" aria-labelledby="q4"><div><p>نعم، لدينا ممرضون وممرضات، وتقدرون تحددون تفضيلكم عند الطلب.</p></div></div></div>
      <div class="acc reveal d4"><h3><button class="acc-btn" type="button" aria-expanded="false" aria-controls="a5" id="q5">هل تتوفر رعاية مقيمة طوال اليوم؟<span class="pm" aria-hidden="true"></span></button></h3><div class="acc-panel" id="a5" role="region" aria-labelledby="q5"><div><p>نعم، الرعاية المقيمة متاحة باشتراك من شهر واحد حتى سنة كاملة، حسب حالة المريض.</p></div></div></div>
      <div class="acc reveal d5"><h3><button class="acc-btn" type="button" aria-expanded="false" aria-controls="a6" id="q6">كيف أتابع حالة مريضي وأنا بعيد؟<span class="pm" aria-hidden="true"></span></button></h3><div class="acc-panel" id="a6" role="region" aria-labelledby="q6"><div><p>نرسل لكم تقارير متابعة دورية عن الأدوية والمؤشرات الحيوية والحالة العامة، وفريقنا متاح للتواصل على مدار الساعة.</p></div></div></div>
    </div>
  </div>
</section>

<!-- =========================================================
     9) تواصل معنا (عدّل بيانات التواصل هنا وفي التذييل)
     ========================================================= -->
<section class="section contact" id="contact" aria-labelledby="contactTitle">
  <div class="container">
    <div class="sec-head center">
      <span class="eyebrow reveal">تواصل معنا</span>
      <h2 id="contactTitle" class="reveal d1">احكوا لنا عن حالة مريضكم</h2>
      <p class="reveal d2">اكتبوا بياناتكم، وفريقنا يتواصل معكم لتقييم الحالة واقتراح الاشتراك المناسب.</p>
    </div>

    <div class="contact-grid">
      <div class="form-card reveal" id="formCard">
        <form id="contactForm" novalidate>
          <h3>اطلب الرعاية</h3>
          <p>نرد عليكم على مدار الساعة.</p>
          <div class="field">
            <label for="fName">الاسم</label>
            <input id="fName" name="name" type="text" autocomplete="name" placeholder="مثال: عبدالله محمد" aria-describedby="eName">
            <span class="err" id="eName" role="alert">اكتبوا الاسم لو سمحتم.</span>
          </div>
          <div class="field">
            <label for="fContact">رقم الجوال أو الإيميل</label>
            <input id="fContact" name="contact" type="text" inputmode="email" autocomplete="tel" placeholder="05XXXXXXXX أو name@example.com" dir="ltr" style="text-align:right" aria-describedby="eContact">
            <span class="err" id="eContact" role="alert">اكتبوا رقم جوال سعودي صحيح (يبدأ بـ 05) أو إيميل صحيح.</span>
          </div>
          <div class="field">
            <label for="fMsg">رسالتكم</label>
            <textarea id="fMsg" name="message" placeholder="مثال: الوالد عمره 78 سنة، بعد عملية في الركبة، ونحتاج ممرض مقيم في الرياض." aria-describedby="eMsg"></textarea>
            <span class="err" id="eMsg" role="alert">اكتبوا تفاصيل أكثر عن الحالة (10 أحرف على الأقل).</span>
          </div>
          <button class="btn btn-primary" type="submit">أرسل الطلب</button>
          <p class="form-note">بالضغط على إرسال، يفتح واتساب برسالتكم جاهزة لفريقنا.</p>
        </form>

        <div class="success" role="status" aria-live="polite">
          <div class="ok"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg></div>
          <h3>وصلنا طلبكم، شكرًا لكم</h3>
          <p>جهّزنا رسالتكم على واتساب. اضغطوا إرسال هناك، وفريقنا يتواصل معكم في أقرب وقت.</p>
          <p style="margin-top:14px">ما انفتح واتساب؟ <a id="waFallback" href="<?= e($wa) ?>" target="_blank" rel="noopener">افتحوه من هنا</a></p>
        </div>
      </div>

      <aside class="info-card reveal d1" aria-label="بيانات التواصل">
        <h3>بيانات التواصل</h3>
        <ul class="info-list">
          <li><span class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="6" y="2" width="12" height="20" rx="3"/><path d="M11 18h2"/></svg></span><div><small>اتصال وواتساب</small><a class="num ltr" href="<?= e($tel) ?>"><?= e($shown) ?></a></div></li>
          <li><span class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg></span><div><small>ساعات العمل</small><span class="v">على مدار الساعة، طوال الأسبوع</span></div></li>
          <li><span class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 21s-7-6.2-7-11.5a7 7 0 0 1 14 0C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></svg></span><div><small>التغطية</small><span class="v">جميع مناطق المملكة، والمقر الرئيسي في الرياض</span></div></li>
        </ul>
        
        <a class="btn btn-wa" style="margin-top:22px" href="<?= e($wa) ?>" target="_blank" rel="noopener">
          <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm0 18.2a8.2 8.2 0 0 1-4.2-1.2l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.2zm4.5-6.1c-.2-.1-1.5-.7-1.7-.8-.2-.1-.4-.1-.6.1l-.8 1c-.1.2-.3.2-.5.1a6.7 6.7 0 0 1-3.3-2.9c-.2-.4.2-.4.7-1.3.1-.2 0-.3 0-.4l-.8-1.8c-.2-.5-.4-.4-.6-.4h-.5a1 1 0 0 0-.7.3 3 3 0 0 0-.9 2.2 5.2 5.2 0 0 0 1.1 2.7 11.8 11.8 0 0 0 4.5 4c1.7.7 2.4.8 3.2.6.5-.1 1.5-.6 1.7-1.2.2-.6.2-1.1.1-1.2l-.4-.3z"/></svg>
          تواصل معنا على واتساب
        </a>
      </aside>
    </div>
  </div>
</section>


<?php elseif ($page === 'services' || $page === 'section'): ?>
<?php $list = $page === 'section' ? [$sec] : $sections; ?>
<?= $page === 'section' ? $inner($sec['name'], $K['secLead']($sec), [['/services', 'خدماتنا'], [null, $sec['name']]], $secImg[$sec['key']] ?? 'about') : $inner('خدماتنا', $K['lead']['services'] . ' في جميع مناطق المملكة.', [[null, 'خدماتنا']], 'p-elderly') ?>
<?php if ($page === 'section'): ?>
<section class="section"><div class="container"><div class="items">
<?php foreach ($sec['items'] as $it): ?><article class="item reveal"><h2><?= e($it['title']) ?></h2><p><?= e($it['description']) ?></p>
<?php if (!empty($it['includes'])): ?><h3>تشمل</h3><ul><?php foreach ($it['includes'] as $x): ?><li><?= e($x) ?></li><?php endforeach; ?></ul><?php endif; ?>
<?php if (!empty($it['suitable_for'])): ?><h3>تناسب</h3><p style="color:var(--muted)"><?= e(implode('، ', $it['suitable_for'])) ?></p><?php endif; ?>
</article><?php endforeach; ?>
<div><a class="btn btn-primary" href="<?= e($wa) ?>" target="_blank" rel="noopener" data-quiz data-svc="<?= e($sec['name']) ?>">اطلب الخدمة على واتساب</a></div>
</div></div></section>
<?php endif; ?>
<section class="section services"><div class="container">
<div class="sec-head center"><span class="eyebrow reveal">أقسام الرعاية</span><h2 class="reveal d1"><?= $page === 'section' ? 'أقسام أخرى' : 'كل ما يحتاجه مريضكم، في بيته' ?></h2></div>
<div class="cards"><?php foreach ($sections as $i => $s): if ($page === 'section' && $s['slug'] === $sec['slug']) continue; ?>
<a class="card reveal d<?= $i % 3 ?>" href="<?= e($u('/services/' . $s['slug'])) ?>"><div class="card-photo"><img src="<?= $img . ($secImg[$s['key']] ?? 'about') ?>.webp" alt="" loading="lazy"></div><div class="card-body" style="padding-top:22px"><h3><?= e($s['name']) ?></h3><p><?= e($s['short']) ?></p><span class="tag"><?= count($s['items']) ?> <?= count($s['items']) > 2 ? 'خدمات' : (count($s['items']) === 2 ? 'خدمتان' : 'خدمة') ?></span></div></a>
<?php endforeach; ?></div></div></section>
<?php elseif ($page === 'about'): ?>
<?= $inner('من نحن', $K['lead']['about'], [[null, 'من نحن']], 'about') ?>
<section class="section"><div class="container prose"><?php foreach ($K['about'] as [$t, $p]): ?><h2 class="reveal"><?= e($t) ?></h2><p class="reveal"><?= e($p) ?></p><?php endforeach; ?><h2 class="reveal">رؤية المملكة 2030</h2><p class="reveal"><?= e($K['vision']) ?></p></div></section>
<?php elseif ($page === 'faq'): ?>
<?= $inner('الأسئلة الشائعة', $K['lead']['faq'], [[null, 'الأسئلة الشائعة']]) ?>
<section class="section"><div class="container"><div id="accordion">
<?php foreach ($data['faq'] as $i => $f): ?><div class="acc reveal"><h3><button class="acc-btn" type="button" aria-expanded="false" aria-controls="fa<?= $i ?>" id="fq<?= $i ?>"><?= e($f['q']) ?><span class="pm" aria-hidden="true"></span></button></h3><div class="acc-panel" id="fa<?= $i ?>" role="region" aria-labelledby="fq<?= $i ?>"><div><p><?= e($f['a']) ?></p></div></div></div><?php endforeach; ?>
</div></div></section>
<?php else: ?>
<?= $inner($page === 'contact' ? 'تواصل معنا' : 'الصفحة غير موجودة', $page === 'contact' ? $K['lead']['contact'] : $K['lead']['notfound'], [[null, $page === 'contact' ? 'تواصل معنا' : 'غير موجودة']]) ?>
<section class="section"><div class="container" style="display:flex;flex-wrap:wrap;gap:14px"><a class="btn btn-primary" href="<?= e($wa) ?>" target="_blank" rel="noopener">راسلنا على واتساب</a><a class="btn btn-primary" style="background:var(--navy)" href="<?= e($tel) ?>">اتصل على <bdi dir="ltr"><?= e($shown) ?></bdi></a></div></section>
<?php endif; ?>
</main>


<!-- =========================================================
     10) التذييل
     ========================================================= -->
<footer class="footer">
  <div class="container">
    <div class="footer-grid">
      <div>
        <a class="foot-logo" href="<?= $hp ?>#top"><img src="/img/d1/logo.png" alt="شعار مركز أفنان الفائقة للخدمات الطبية" width="132" height="136" loading="lazy"></a>
        <p>مركز أفنان الفائقة للخدمات الطبية المنزلية. رعاية طبية متكاملة في بيت المريض، على مدار 24 ساعة، في جميع مناطق المملكة.</p>
      </div>
      <div>
        <h4>روابط سريعة</h4>
        <ul><li><a href="<?= $hp ?>#about">من نحن</a></li><li><a href="<?= $hp ?>#services">خدماتنا</a></li><li><a href="<?= $hp ?>#programs">برامج الرعاية</a></li><li><a href="<?= $hp ?>#faq">الأسئلة الشائعة</a></li><li><a href="<?= $hp ?>#contact">تواصل معنا</a></li></ul>
      </div>
      <div>
        <h4>خدماتنا</h4>
        <ul><?php foreach ($sections as $s): ?><li><a href="<?= e($u('/services/' . $s['slug'])) ?>"><?= e($s['name']) ?></a></li><?php endforeach; ?></ul>
      </div>
      <div>
        <h4>تواصل معنا</h4>
        
        <ul><li>اتصال وواتساب: <a class="num ltr" href="<?= e($tel) ?>"><?= e($shown) ?></a></li><li>على مدار الساعة، طوال الأسبوع</li></ul><?= $K['pay'] ?>
      </div>
    </div>
    <div class="footer-bottom">
      <span>© <span id="year" class="num">2026</span> مركز أفنان الفائقة للخدمات الطبية المنزلية. جميع الحقوق محفوظة.</span>
      <span>الرياض، المملكة العربية السعودية</span>
    </div>
  </div>
</footer>

<button class="to-top" id="toTop" type="button" aria-label="العودة لأعلى الصفحة">
  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 19V5M6 11l6-6 6 6"/></svg>
</button>


<?= $K['tail'] ?>
<script>
(function () {
  'use strict';

  /* ========== إعدادات التواصل: عدّلها هنا ========== */
  var WHATSAPP = <?= json_encode((string) $rep['phone']) ?>, CODE = <?= json_encode((string) $rep['code']) ?>;
  var SOCIAL_HANDLE = 'afnan_alfaeqa';
  var SOCIALS = [
    { name: 'إنستجرام', url: 'https://instagram.com/' + SOCIAL_HANDLE, icon: '<rect x="3" y="3" width="18" height="18" rx="5" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="12" cy="12" r="4" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="17.5" cy="6.5" r="1.2" fill="currentColor"/>' },
    { name: 'X (تويتر)', url: 'https://x.com/' + SOCIAL_HANDLE, icon: '<path fill="currentColor" d="M17.8 3h3.1l-6.8 7.7L22 21h-6.2l-4.9-6.4L5.3 21H2.2l7.2-8.3L2 3h6.4l4.4 5.8L17.8 3zm-1.1 16.2h1.7L7.4 4.7H5.6l11.1 14.5z"/>' },
    { name: 'تيك توك', url: 'https://www.tiktok.com/@' + SOCIAL_HANDLE, icon: '<path fill="currentColor" d="M16.6 3c.4 2.2 1.8 3.7 4 4v3.1a7.5 7.5 0 0 1-4-1.2v6.3a5.8 5.8 0 1 1-5.8-5.8c.3 0 .6 0 .9.1v3.2a2.7 2.7 0 1 0 1.8 2.5V3h3.1z"/>' },
    { name: 'فيسبوك', url: 'https://facebook.com/' + SOCIAL_HANDLE, icon: '<path fill="currentColor" d="M14 8.5V6.8c0-.8.5-1 .9-1H17V2.1L14.2 2C11 2 10.3 4.4 10.3 6v2.5H8V12h2.3v10H14V12h2.7l.4-3.5H14z"/>' },
    { name: 'يوتيوب', url: 'https://youtube.com/@' + SOCIAL_HANDLE, icon: '<path fill="currentColor" d="M22 8.2a3 3 0 0 0-2.1-2.1C18 5.6 12 5.6 12 5.6s-6 0-7.9.5A3 3 0 0 0 2 8.2 31 31 0 0 0 1.6 12 31 31 0 0 0 2 15.8a3 3 0 0 0 2.1 2.1c1.9.5 7.9.5 7.9.5s6 0 7.9-.5a3 3 0 0 0 2.1-2.1c.3-1.2.4-2.5.4-3.8s-.1-2.6-.4-3.8zM10 15.1V8.9l5.2 3.1L10 15.1z"/>' }
  ];

  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var $ = function (s, r) { return (r || document).querySelector(s); };
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };

  /* أيقونات السوشيال (تُبنى في مكانين: التواصل والتذييل) */
  $$('.socials').forEach(function (box) {
    box.innerHTML = SOCIALS.map(function (s) {
      return '<a href="' + s.url + '" target="_blank" rel="noopener" aria-label="' + s.name + ' @' + SOCIAL_HANDLE + '"><svg viewBox="0 0 24 24" aria-hidden="true">' + s.icon + '</svg></a>';
    }).join('');
  });

  /* السنة الحالية في الحقوق */
  if ($('#year')) $('#year').textContent = new Date().getFullYear();

  /* ========== الوضع الفاتح والداكن ========== */
  var root = document.documentElement;
  $('#themeToggle').addEventListener('click', function () {
    var next = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
    root.setAttribute('data-theme', next);
    try { localStorage.setItem('afnan-theme', next); } catch (e) {}
  });

  /* ========== الشريط العلوي: خلفية عند التمرير + زر العودة لأعلى ========== */
  var header = $('#header'), toTop = $('#toTop');
  function onScroll() {
    var y = window.scrollY;
    header.classList.toggle('scrolled', y > 20);
    if (y < 200) $$('#nav a.active').forEach(function (a) { a.classList.remove('active'); });
    toTop.classList.toggle('show', y > 600);
  }
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();
  toTop.addEventListener('click', function () {
    window.scrollTo({ top: 0, behavior: reduce ? 'auto' : 'smooth' });
    $('.brand').focus({ preventScroll: true });
  });

  /* ========== قائمة الموبايل ========== */
  var nav = $('#nav'), menuBtn = $('#menuBtn');
  function setMenu(open) {
    nav.classList.toggle('open', open);
    menuBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
    menuBtn.setAttribute('aria-label', open ? 'إغلاق القائمة' : 'فتح القائمة');
    if (open) header.classList.add('scrolled'); else onScroll();
  }
  menuBtn.addEventListener('click', function () { setMenu(!nav.classList.contains('open')); });
  $$('#nav a').forEach(function (a) { a.addEventListener('click', function () { setMenu(false); }); });
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && nav.classList.contains('open')) { setMenu(false); menuBtn.focus(); }
  });
  document.addEventListener('click', function (e) {
    if (nav.classList.contains('open') && !nav.contains(e.target) && !menuBtn.contains(e.target)) setMenu(false);
  });

  /* تمييز رابط القسم الظاهر */
  var links = $$('#nav a[href^="#"]:not(.btn)');
  if ('IntersectionObserver' in window) {
    var secObs = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (!en.isIntersecting) return;
        links.forEach(function (l) { l.classList.toggle('active', l.getAttribute('href') === '#' + en.target.id); });
      });
    }, { rootMargin: '-45% 0px -50% 0px' });
    links.forEach(function (l) { var s = $(l.getAttribute('href')); if (s) secObs.observe(s); });
  }

  /* ========== ظهور العناصر عند التمرير ========== */
  var reveals = $$('.reveal');
  if (reduce || !('IntersectionObserver' in window)) {
    reveals.forEach(function (el) { el.classList.add('in'); });
  } else {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (en.isIntersecting) { en.target.classList.add('in'); io.unobserve(en.target); }
      });
    }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
    reveals.forEach(function (el) { io.observe(el); });
  }

  /* ========== عدّاد الأرقام ========== */
  function count(el) {
    var end = +el.getAttribute('data-count');
    if (reduce) { el.textContent = end; return; }
    var start = null, dur = 1600;
    function step(t) {
      if (!start) start = t;
      var p = Math.min((t - start) / dur, 1);
      el.textContent = Math.round(end * (1 - Math.pow(1 - p, 3)));
      if (p < 1) requestAnimationFrame(step);
    }
    requestAnimationFrame(step);
  }
  var counters = $$('[data-count]');
  if ('IntersectionObserver' in window) {
    var cio = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) { if (en.isIntersecting) { count(en.target); cio.unobserve(en.target); } });
    }, { threshold: 0.6 });
    counters.forEach(function (c) { cio.observe(c); });
  } else counters.forEach(function (c) { c.textContent = c.getAttribute('data-count'); });

  /* ========== الأكورديون ========== */
  $$('.acc-btn').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var item = btn.closest('.acc'), open = !item.classList.contains('open');
      $$('.acc').forEach(function (a) { a.classList.remove('open'); $('.acc-btn', a).setAttribute('aria-expanded', 'false'); });
      item.classList.toggle('open', open);
      btn.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
  });

  /* ========== نموذج التواصل ========== */
  var form = $('#contactForm'), card = $('#formCard');
  var reEmail = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
  function normPhone(v) {
    var d = v.replace(/[\s\-()]/g, '').replace(/[٠-٩]/g, function (c) { return '٠١٢٣٤٥٦٧٨٩'.indexOf(c); });
    if (/^(\+?966)5\d{8}$/.test(d)) d = '0' + d.replace(/^\+?966/, '');
    return /^05\d{8}$/.test(d) ? d : null;
  }
  function setInvalid(input, bad) {
    input.closest('.field').classList.toggle('invalid', bad);
    input.setAttribute('aria-invalid', bad ? 'true' : 'false');
  }
  if (form) form.addEventListener('submit', function (e) {
    e.preventDefault();
    var fName = $('#fName'), fContact = $('#fContact'), fMsg = $('#fMsg');
    var name = fName.value.trim(), contact = fContact.value.trim(), msg = fMsg.value.trim();
    var phone = normPhone(contact);
    var okName = name.length >= 2, okContact = !!phone || reEmail.test(contact), okMsg = msg.length >= 10;
    setInvalid(fName, !okName); setInvalid(fContact, !okContact); setInvalid(fMsg, !okMsg);
    if (!okName) return fName.focus();
    if (!okContact) return fContact.focus();
    if (!okMsg) return fMsg.focus();

    var text = 'السلام عليكم، طلب رعاية من الموقع\nالاسم: ' + name + '\nللتواصل: ' + (phone || contact) + '\nالحالة: ' + msg + '\n(' + CODE + ')';
    var url = 'https://wa.me/' + WHATSAPP + '?text=' + encodeURIComponent(text);
    $('#waFallback').href = url;
    window.open(url, '_blank', 'noopener');
    card.classList.add('done');
    $('.success h3', card).setAttribute('tabindex', '-1');
    $('.success h3', card).focus();
  });
  if (form) $$('input, textarea', form).forEach(function (el) {
    el.addEventListener('input', function () { if (el.closest('.field').classList.contains('invalid')) setInvalid(el, false); });
  });
})();
</script>
</body>
</html>
