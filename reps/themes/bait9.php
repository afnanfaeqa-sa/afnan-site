<?php
/*
 * Theme «بيت ٩» (care9) — Mahmoud's own one-page design (afnan_care9_website_v3.zip, 19 Dec 2026), adapted to the rep-site rules:
 * the rep's number only (header, menu, booking note, contact, footer, mobile bar), every WhatsApp text ends with the site code,
 * noindex, the rep's pixels, no Vision 2030 logo or quote band, no centre-wide numbers, 18-number list or social handle;
 * FAQ comes from data.json (or the rep's dashboard). Photos: reps/img/d9 (from the design), fonts: reps/fonts/thmanyah.
 */
if (!isset($rep, $data, $I)) { http_response_code(404); exit; }
if ($page !== 'home') { header('Location: ' . $u('/'), true, 302); exit; }
$v = (string) @filemtime(__DIR__ . '/bait9.css');
?><!doctype html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="robots" content="noindex, nofollow">
<link rel="icon" href="/img/mark.png">
<title><?= e(BRAND) ?> | رعاية منزلية في جميع مناطق المملكة</title>
<meta name="description" content="<?= e(BRAND) ?> للخدمات الطبية المنزلية: تمريض منزلي، رعاية كبار السن، علاج طبيعي، تحاليل ورعاية الأم والمولود، باشتراك من شهر حتى سنة، في جميع مناطق المملكة.">
<link rel="preload" href="/fonts/thmanyah/thmanyah-sans-Black.woff2" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="/fonts/thmanyah/thmanyah-sans-Regular.woff2" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="/themes/bait9.css?v=<?= e($v) ?>">
<?= $px ?>
</head>
<body>
<header id="site-head">
  <div class="head-in">
    <a class="brand" href="#top" aria-label="مركز أفنان الفائقة للخدمات الطبية">
      <img class="logo" src="/img/d9/logo.png" alt="شعار مركز أفنان الفائقة للخدمات الطبية">
      <span class="bt"><b>أفنان الفائقة</b><small>CARE 9 · رعاية منزلية 24/7</small></span>
    </a>
    <nav class="main" aria-label="التنقل الرئيسي">
      <a href="#rooms">جولة البيت</a>
      <a href="#services">خدماتنا</a>
      <a href="#plan">الاشتراك</a>
      <a href="#book">اطلب الرعاية</a>
      <a href="#contact">تواصل معنا</a>
    </nav>
    <div class="head-actions">
      <a class="head-phone" href="<?= e($tel) ?>"><i></i><span class="num"><bdi dir="ltr"><?= e($shown) ?></bdi></span></a>
      <a class="btn btn-green btn-sm" href="#book">اطلب الرعاية</a>
      <button id="menu-btn" type="button" aria-label="فتح القائمة" aria-expanded="false">☰</button>
    </div>
  </div>
  <nav class="mobile-nav" id="mobile-nav" aria-label="قائمة الجوال">
    <a href="#rooms">جولة البيت</a>
    <a href="#services">خدماتنا</a>
    <a href="#plan">الاشتراك</a>
    <a href="#book">اطلب الرعاية</a>
    <a href="#contact">تواصل معنا</a>
    <a href="<?= e($tel) ?>">اتصل <span class="num"><bdi dir="ltr"><?= e($shown) ?></bdi></span></a>
  </nav>
</header>

<main id="top">
<!-- الهيرو -->
<div class="hero">
  <div class="wrap hero-grid">
    <div>
      <span class="eyebrow"><i></i> منشأة مرخّصة من وزارة الصحة</span>
      <h1>بيتُكم عامــــر…<br><span class="g">والرعاية فيــــه</span><br><span class="sand">على مدار الساعة</span></h1>
      <p class="hero-sub">تمريض منزلي، رعاية كبار السن، علاج طبيعي، تحاليل ورعاية الأم والمولود — كوادر مرخّصة تصل إلى بيتكم في جميع مناطق المملكة، باشتراك من شهر حتى سنة.</p>
      <div class="hero-cta">
        <a class="btn btn-green" href="#book">ابدأ طلب الرعاية ←</a>
        <a class="btn btn-ghost" href="#rooms">تجوّل في البيت</a>
      </div>
      <div class="hero-stats">
        <div class="hstat"><b class="num" dir="ltr"><span data-count="250">0</span>+</b><span>كادر صحي مرخّص ومدرّب</span></div>
        <div class="hstat"><b class="num"><span data-count="17">0</span></b><span>خدمة طبية منزلية</span></div>
        <div class="hstat"><b class="num"><span data-count="13">0</span></b><span>منطقة نغطيها في المملكة</span></div>
        <div class="hstat"><b class="num">24/7</b><span>رعاية على مدار الساعة</span></div>
      </div>
    </div>
    <div class="hero-art">
      <div class="hero-frame">
        <img src="/img/d9/majlis.webp" alt="صورة واقعية لممرضة أفنان بالسكراب الكحلي وشعار المركز على صدرها تقيس ضغط والد سعودي في مجلس بيته">
      </div>
      <div class="badge-float bf-1">
        <span class="ic"><svg viewBox="0 0 24 24"><path d="M12 21s-7-4.6-9.3-9A5.4 5.4 0 0 1 12 6.4 5.4 5.4 0 0 1 21.3 12C19 16.4 12 21 12 21Z"/><path d="M4 12h4l2-3 3 6 2-3h5"/></svg></span>
        <span><b>مؤشرات حيوية متابَعة</b><small>ضغط وسكر وتقارير للأسرة</small></span>
      </div>
      <div class="badge-float bf-2">
        <span class="ic"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3.5 2"/></svg></span>
        <span><b class="num">24/7</b><small>حضور ورعاية بلا انقطاع</small></span>
      </div>
    </div>
  </div>
  <div class="wrap hero-vision">
    <img src="/img/vision.png" alt="شعار رؤية المملكة العربية السعودية 2030"><span>رعاية منزلية تليق بطموح وطن… ضمن مستهدفات رؤية السعودية 2030 في جودة الحياة والرعاية الصحية.</span>
  </div>
  <div class="sadu" aria-hidden="true"></div>
</div>

<div class="marquee" aria-hidden="true"><div class="mq-track" id="mq-track"></div></div>

<!-- جولة البيت -->
<section class="rooms" id="rooms">
  <div class="wrap">
    <div class="sec-head" data-reveal>
      <span class="kicker">جولة في البيت</span>
      <h2>كل غرفة في بيتكم… <span class="g">لها رعايتها</span></h2>
      <p>من المجلس إلى غرفة المولود، فريق أفنان حاضر حيث تعيشون فعلًا. اختاروا الغرفة وشاهدوا كيف تصل الرعاية إليها.</p>
    </div>
    <div class="room-tabs" id="room-tabs" role="tablist" aria-label="غرف البيت"></div>
    <div class="room-stage" data-reveal>
      <div class="room-media" id="room-media"><span class="room-badge" id="room-badge"></span></div>
      <div class="room-copy" id="room-copy"></div>
    </div>
  </div>
</section>

<!-- الخدمات -->
<section id="services">
  <div class="wrap">
    <div class="sec-head" data-reveal>
      <span class="kicker">خدماتنا</span>
      <h2><span class="num">17</span> خدمة طبية… <span class="g">تصل إلى بابكم</span></h2>
      <p>صفّوا حسب نوع الرعاية أو ابحثوا بالاسم، واطلبوا الخدمة مباشرة عبر واتساب.</p>
    </div>
    <div class="svc-tools" data-reveal>
      <div class="filters" id="filters" role="group" aria-label="تصفية الخدمات"></div>
      <div class="svc-search">
        <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.8-3.8"/></svg>
        <input id="svc-search" type="search" placeholder="ابحث عن خدمة…" aria-label="ابحث عن خدمة">
      </div>
    </div>
    <p class="svc-count" id="svc-count"></p>
    <div class="svc-grid" id="svc-grid"></div>
  </div>
</section>

<!-- الاشتراك -->
<section class="plan" id="plan">
  <div class="wrap">
    <div class="sec-head" data-reveal>
      <span class="kicker">كيف يعمل الاشتراك</span>
      <h2>خطة رعاية واضحة… <span class="g">وفريق ثابت يعرفكم</span></h2>
      <p>خدماتنا باشتراك من شهر واحد حتى سنة كاملة، عشان يكون للحالة خطة واضحة وفريق يتابعها باستمرار — لا زيارات متفرقة ولا وجوه متبدّلة.</p>
    </div>
    <div class="steps">
      <div class="step" data-reveal><div class="sn num">01</div><h3>اطلبوا الخدمة</h3><p>اختاروا الخدمة والمنطقة ومدة الاشتراك من نموذج الطلب، أو راسلونا على واتساب مباشرة.</p></div>
      <div class="step" data-reveal style="--d:.1s"><div class="sn num">02</div><h3>تقييم الحالة</h3><p>يتواصل معكم فريقنا لفهم الحالة الصحية واحتياجاتها وتفضيلكم لممرض أو ممرضة.</p></div>
      <div class="step" data-reveal style="--d:.2s"><div class="sn num">03</div><h3>خطة وفريق ثابت</h3><p>نضع خطة رعاية موثّقة ونرسل كادرًا مرخّصًا ومدرّبًا يصل إلى بيتكم في منطقتكم.</p></div>
      <div class="step" data-reveal style="--d:.3s"><div class="sn num">04</div><h3>متابعة وتقارير</h3><p>متابعة مستمرة للمؤشرات والحالة، وتقارير تطمئن الأسرة أولًا بأول طوال مدة الاشتراك.</p></div>
    </div>
    <div class="durations" data-reveal>
      <b>مدد الاشتراك:</b>
      <span class="dur">شهر<small>واحد</small></span>
      <span class="dur"><span class="num">3</span> أشهر</span>
      <span class="dur"><span class="num">6</span> أشهر</span>
      <span class="dur">سنة<small>كاملة</small></span>
      <p>ويتم سداد قيمة الخدمة خلال 24 ساعة من تقديمها.</p>
    </div>
  </div>
</section>

<!-- لماذا أفنان -->
<section id="why">
  <div class="wrap">
    <div class="sec-head center" data-reveal>
      <span class="kicker">لماذا أفنان الفائقة؟</span>
      <h2>رعاية تُشبه أهل البيت… <span class="g">بمعايير طبية</span></h2>
    </div>
    <div class="why-grid">
      <div class="why" data-reveal><span class="ic"><svg viewBox="0 0 24 24"><path d="M12 3 5 6v5c0 4.6 3 8.4 7 10 4-1.6 7-5.4 7-10V6Z"/><path d="m9 12 2.2 2.2L15.5 10"/></svg></span><h3>منشأة مرخّصة</h3><p>مركز مرخّص من وزارة الصحة، وممرضون وممرضات مرخّصون ومدرّبون حسب تفضيلكم وحالة المريض.</p></div>
      <div class="why" data-reveal style="--d:.08s"><span class="ic"><svg viewBox="0 0 24 24"><circle cx="9" cy="8" r="3.4"/><path d="M3 20c.7-3.4 3-5 6-5s5.3 1.6 6 5"/><circle cx="17" cy="9" r="2.7"/><path d="M16.5 15.2c2.4.3 4 1.8 4.5 4.3"/></svg></span><h3><span class="num">250+</span> كادر صحي</h3><p>فريق كبير من الممرضين والممرضات والكوادر الصحية، تختارون منهم ما يناسب حالة أحبّائكم وخصوصيتهم.</p></div>
      <div class="why" data-reveal style="--d:.16s"><span class="ic"><svg viewBox="0 0 24 24"><path d="M12 21s-6.5-5.4-6.5-10.4A6.5 6.5 0 0 1 12 4a6.5 6.5 0 0 1 6.5 6.6C18.5 15.6 12 21 12 21Z"/><circle cx="12" cy="10.5" r="2.4"/></svg></span><h3>جميع مناطق المملكة</h3><p>نرسل الكوادر الصحية إلى مختلف مناطق المملكة العربية السعودية الثلاث عشرة، أينما كان بيتكم.</p></div>
      <div class="why" data-reveal><span class="ic"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3.5 2"/></svg></span><h3>على مدار الساعة</h3><p>رعاية مقيمة ومرافقة يومية ومتابعة مستمرة، نهارًا وليلًا، باشتراك من شهر حتى سنة.</p></div>
      <div class="why" data-reveal style="--d:.08s"><span class="ic"><svg viewBox="0 0 24 24"><path d="M4 20V9.5L12 4l8 5.5V20"/><path d="M9.5 20v-5.5h5V20"/></svg></span><h3>في بيتكم، بين أهلكم</h3><p>لا مشاوير للمستشفى ولا غرف غريبة: العلاج والمتابعة والتحاليل والأشعة داخل المنزل نفسه.</p></div>
      <div class="why" data-reveal style="--d:.16s"><span class="ic"><svg viewBox="0 0 24 24"><path d="M6 3h9l4 4v14H6Z"/><path d="M15 3v4h4M9 12h6M9 16h6"/></svg></span><h3>تقارير تطمئن الأسرة</h3><p>خطة رعاية موثّقة ومتابعة للمؤشرات الحيوية والأدوية، ونتائج التحاليل تصلكم دون عناء.</p></div>
    </div>
  </div>
</section>

<!-- التغطية والحجز -->
<section class="book" id="book">
  <div class="wrap">
    <div class="sec-head" data-reveal>
      <span class="kicker">التغطية وطلب الرعاية</span>
      <h2>نصلكم في <span class="g"><span class="num">13</span> منطقة</span>… اختاروا منطقتكم</h2>
      <p>اضغطوا على منطقتكم ثم أكملوا طلبكم، وسيصلنا عبر واتساب جاهزًا بكل التفاصيل.</p>
    </div>
    <div class="area-chips" id="area-chips" data-reveal></div>
    <div class="book-grid">
      <form class="book-form" id="book-form" data-reveal>
        <h3>ركّبوا طلب الرعاية</h3>
        <p>أربع خطوات صغيرة، ويتواصل معكم فريقنا لتأكيد التفاصيل.</p>
        <div class="field">
          <label for="b-service">الخدمة المطلوبة</label>
          <select id="b-service"></select>
        </div>
        <div class="field">
          <label for="b-region">المنطقة</label>
          <select id="b-region"></select>
        </div>
        <div class="field">
          <label>مدة الاشتراك</label>
          <div class="seg" id="durs" role="group" aria-label="مدة الاشتراك"></div>
        </div>
        <div class="field" style="margin-bottom:0">
          <label>تفضيل الكادر</label>
          <div class="seg" id="prefs" role="group" aria-label="تفضيل الكادر"></div>
        </div>
      </form>
      <aside class="book-summary" data-reveal style="--d:.12s">
        <h3>ملخص طلبكم</h3>
        <div class="sum-row"><span>الخدمة</span><b id="sum-service">—</b></div>
        <div class="sum-row"><span>المنطقة</span><b id="sum-region">—</b></div>
        <div class="sum-row"><span>مدة الاشتراك</span><b id="sum-dur">—</b></div>
        <div class="sum-row"><span>تفضيل الكادر</span><b id="sum-pref">—</b></div>
        <a class="btn btn-green" id="b-send" target="_blank" rel="noopener" href="#">أرسلوا الطلب عبر واتساب</a>
        <p class="note">أو اتصلوا على <a class="num" href="<?= e($tel) ?>" style="font-weight:900;color:#fff"><bdi dir="ltr"><?= e($shown) ?></bdi></a> على مدار الساعة</p>
      </aside>
    </div>
  </div>
</section>

<!-- الأسئلة -->
<section id="faq">
  <div class="wrap">
    <div class="sec-head center" data-reveal>
      <span class="kicker">أسئلة شائعة</span>
      <h2>كل ما تريدون معرفته… <span class="g">قبل أن نصل</span></h2>
    </div>
    <div class="faq-list" id="faq-list" data-reveal></div>
  </div>
</section>

<!-- التواصل -->
<section class="contact" id="contact">
  <div class="wrap">
    <div class="sec-head" data-reveal>
      <span class="kicker">تواصل معنا</span>
      <h2>كلّمونا… <span class="g">واحنا نوصلكم</span></h2>
      <p>راسلونا على واتساب أو اتصلوا مباشرة، فريقنا يرد على مدار الساعة.</p>
    </div>
    <div class="contact-big-grid">
      <a class="contact-big unified" href="<?= e($wa) ?>" target="_blank" rel="noopener" data-reveal>
        <small>واتساب — على مدار الساعة</small>
        <b class="num"><bdi dir="ltr"><?= e($shown) ?></bdi></b>
        <span>لطلب الرعاية والاستفسارات</span>
      </a>
      <a class="contact-big land" href="<?= e($tel) ?>" data-reveal style="--d:.1s">
        <small>اتصال مباشر</small>
        <b class="num"><bdi dir="ltr"><?= e($shown) ?></bdi></b>
        <span>مركز أفنان الفائقة للخدمات الطبية المنزلية</span>
      </a>
    </div>
  </div>
</section>
</main>

<footer>
  <div class="wrap foot-grid">
    <div class="foot-brand">
      <img class="logo" src="/img/d9/logo.png" alt="شعار مركز أفنان الفائقة للخدمات الطبية">
      <p>مركز أفنان الفائقة للخدمات الطبية — تمريض منزلي، رعاية كبار السن، علاج طبيعي، تحاليل منزلية ورعاية الأم والمولود باشتراك من شهر حتى سنة، على مدار الساعة في جميع مناطق المملكة.</p><img class="vision" src="/img/vision.png" alt="شعار رؤية المملكة العربية السعودية 2030">
    </div>
    <div>
      <h4>روابط سريعة</h4>
      <div class="foot-links">
        <a href="#rooms">جولة البيت</a>
        <a href="#services">خدماتنا الـ<span class="num">17</span></a>
        <a href="#plan">كيف يعمل الاشتراك</a>
        <a href="#book">اطلب الرعاية</a>
        <a href="#faq">الأسئلة الشائعة</a>
      </div>
    </div>
    <div>
      <h4>قنوات التواصل</h4>
      <div class="foot-links">
        <a target="_blank" rel="noopener" href="<?= e($wa) ?>">واتساب <span class="num"><bdi dir="ltr"><?= e($shown) ?></bdi></span></a>
        <a href="<?= e($tel) ?>">اتصال <span class="num"><bdi dir="ltr"><?= e($shown) ?></bdi></span></a>
        <a href="#contact">على مدار الساعة</a>
      </div>
    </div>
  </div>
  <div class="wrap foot-bottom">
    <span>© <?= date('Y') ?> مركز أفنان الفائقة للخدمات الطبية المنزلية</span>
    <span>جميع مناطق المملكة · على مدار الساعة</span>
  </div>
  <div class="sadu" aria-hidden="true"></div>
</footer>

<div class="sticky-cta">
  <a class="btn btn-navy" href="<?= e($tel) ?>">اتصل <span class="num"><bdi dir="ltr"><?= e($shown) ?></bdi></span></a>
  <a class="btn btn-green" target="_blank" rel="noopener" href="<?= e($wa) ?>">واتساب</a>
</div>
<script>
var reduced=window.matchMedia("(prefers-reduced-motion: reduce)").matches;
var PHONE=<?= json_encode((string) $rep['phone']) ?>,CODE=<?= json_encode((string) $rep['code']) ?>,SHOWN=<?= json_encode((string) $shown) ?>;
function wa(m){return "https://wa.me/"+PHONE+"?text="+encodeURIComponent(m+"\n("+CODE+")")}
function esc(t){return String(t).replace(/[&<>"]/g,function(c){return {"&":"&amp;","<":"&lt;",">":"&gt;",'"':"&quot;"}[c]})}
function pad(n){return (n<10?"0":"")+n}

/* الشريط المتحرك */
var MQ=["رعاية كبار السن","التمريض المنزلي","العلاج الطبيعي","رعاية الأم والمولود","التحاليل المنزلية","الأشعة المنزلية","الرعاية المقيمة","الطبيب المنزلي","التأهيل بعد العمليات","على مدار الساعة"];
document.getElementById("mq-track").innerHTML=(MQ.concat(MQ)).map(function(x){return "<span>"+x+"</span>"}).join("");

/* جولة البيت */
var ROOMS=[
 {tab:"المجلس",sub:"رعاية كبار السن",badge:"رعاية كبار السن",img:"/img/d9/majlis.webp",
  alt:"صورة واقعية لممرضة أفنان تقيس ضغط والد سعودي في مجلس بيته وشعار المركز على سكرابها",
  h:"كبارنا في مجلسهم… والرعاية حولهم",
  p:"وجه ثابت يعرفهم بالاسم وعاداتهم ومواعيد أدويتهم، يقيم معهم أو يرافقهم يوميًا بكرامة وخصوصية، وتقارير تطمئن الأسرة أولًا بأول.",
  points:["رعاية مقيمة أو مرافقة يومية","متابعة المؤشرات الحيوية والأدوية","مساعدة في الأنشطة اليومية والتنقل"],
  services:["رعاية كبار السن","الرعاية المنزلية المقيمة","المرافقة والرعاية اليومية"],cta:"رعاية كبار السن"},
 {tab:"الصالة",sub:"علاج طبيعي وتأهيل",badge:"العلاج الطبيعي والتأهيل",img:"/img/d9/walk.webp",
  alt:"صورة واقعية لوالدة سعودية تمشي بمشاية بمساندة ممرضة أفنان وشعار المركز على سكرابها",
  h:"الخطوة ترجع… في البيت نفسه",
  p:"بعد العملية أو الإصابة، جلسات علاج طبيعي وتأهيل حركي آمن داخل المنزل، خطوة بعد خطوة حتى تثبت المشية ويعود التوازن.",
  points:["تأهيل بعد العمليات والإصابات","برامج تحسين التوازن والمشي","جلسات بأجهزة وتمارين في المنزل"],
  services:["العلاج الطبيعي المنزلي","التأهيل بعد العمليات","برامج تحسين الحركة"],cta:"العلاج الطبيعي المنزلي"},
 {tab:"غرفة المولود",sub:"الأم والمولود",badge:"رعاية الأم والمولود",img:"/img/d9/mom.webp",
  alt:"صورة واقعية لأم سعودية تحمل مولودها وممرضة أفنان جنبها وشعار المركز على سكرابها",
  h:"أول أسابيع العمر… بيدٍ خبيرة",
  p:"عناية متخصصة بالمولود في أسابيعه الأولى ومتابعة للأم بعد الولادة، في بيتها وبين أهلها، بهدوء وخصوصية تامة.",
  points:["عناية متخصصة بالمولود","متابعة الأم بعد الولادة","تمريض منزلي مرخّص"],
  services:["رعاية الأم والمولود","التمريض المنزلي"],cta:"رعاية الأم والمولود"},
 {tab:"طاولة الطعام",sub:"تحاليل ومتابعة",badge:"التحاليل والمتابعة",img:"/img/d9/lab.webp",
  alt:"صورة واقعية لممرضة أفنان تجهّز عينات التحاليل في بيت عميل سعودي وشعار المركز على سكرابها",
  h:"قياسات وتحاليل… من غير مشاوير",
  p:"السكري والضغط والقلب ما يحتاجون مراجعات متكررة. تحاليل وسحب عينات وأشعة في البيت، ومتابعة طبية موثّقة تصل نتائجها للأسرة.",
  points:["تحاليل وفحوصات منزلية","سحب عينات وأشعة في البيت","استشارات ومتابعة طبية"],
  services:["التحاليل والفحوصات المنزلية","سحب العينات","الأشعة المنزلية"],cta:"التحاليل والفحوصات المنزلية"}
];
var roomTabs=document.getElementById("room-tabs"),roomMedia=document.getElementById("room-media"),
    roomCopy=document.getElementById("room-copy"),roomBadge=document.getElementById("room-badge");
ROOMS.forEach(function(r){
  var im=document.createElement("img");im.src=r.img;im.alt=r.alt;im.loading="lazy";
  roomMedia.insertBefore(im,roomBadge);
});
var roomBtns=ROOMS.map(function(r,i){
  var b=document.createElement("button");b.type="button";b.className="room-tab";b.setAttribute("role","tab");
  b.setAttribute("aria-selected","false");
  b.innerHTML='<span class="rn num">'+pad(i+1)+'</span><span>'+r.tab+'<small>'+r.sub+'</small></span>';
  b.onclick=function(){setRoom(i,true)};roomTabs.appendChild(b);return b;
});
var roomIdx=0,roomTimer=null;
function setRoom(i,manual){
  roomIdx=i;var r=ROOMS[i];
  Array.prototype.forEach.call(roomMedia.querySelectorAll("img"),function(im,k){im.classList.toggle("on",k===i)});
  roomBtns.forEach(function(b,k){b.setAttribute("aria-selected",k===i?"true":"false")});
  roomBadge.textContent=r.badge;
  roomCopy.classList.remove("swap");void roomCopy.offsetWidth;roomCopy.classList.add("swap");
  roomCopy.innerHTML="<h3>"+r.h+"</h3><p>"+r.p+"</p><ul class='room-points'>"
    +r.points.map(function(x){return "<li>"+x+"</li>"}).join("")+"</ul>"
    +"<div class='room-services'>"+r.services.map(function(s){return "<span>"+s+"</span>"}).join("")+"</div>"
    +"<a class='btn btn-green' target='_blank' rel='noopener' href='"+wa("السلام عليكم، أرغب في الاستفسار عن خدمة: "+r.cta)+"'>اطلبوا هذه الرعاية</a>";
  if(manual)restartRoomTimer();
}
function restartRoomTimer(){
  if(reduced)return;
  clearInterval(roomTimer);
  roomTimer=setInterval(function(){setRoom((roomIdx+1)%ROOMS.length,false)},6500);
}
setRoom(0,false);restartRoomTimer();

/* الخدمات */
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

/* المناطق والحجز */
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

/* الأسئلة */
var FAQ=<?= json_encode(array_map(fn($f) => [$f['q'], $f['a']], array_slice($data['faq'], 0, 6)), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?>;
document.getElementById("faq-list").innerHTML=FAQ.map(function(f,i){
  return "<details"+(i===0?" open":"")+'><summary>'+esc(f[0])+"<i>+</i></summary><p>"+esc(f[1])+"</p></details>"}).join("");


/* الهيدر والقائمة */
var head=document.getElementById("site-head");
window.addEventListener("scroll",function(){
  head.classList.toggle("scrolled",window.scrollY>40);
},{passive:true});
var menuBtn=document.getElementById("menu-btn"),mobileNav=document.getElementById("mobile-nav");
menuBtn.onclick=function(){
  var open=mobileNav.classList.toggle("open");
  menuBtn.setAttribute("aria-expanded",open?"true":"false");
  menuBtn.textContent=open?"✕":"☰";
};
mobileNav.addEventListener("click",function(){mobileNav.classList.remove("open");menuBtn.textContent="☰";menuBtn.setAttribute("aria-expanded","false")});

/* الظهور والعدّادات */
function countUp(el){
  var end=+el.getAttribute("data-count");if(reduced){el.textContent=end;return}
  var t0=null;
  function tick(t){
    if(!t0)t0=t;var p=Math.min((t-t0)/1500,1);
    el.textContent=Math.round(end*(1-Math.pow(1-p,3)));
    if(p<1)requestAnimationFrame(tick);
  }
  requestAnimationFrame(tick);
}
var io=new IntersectionObserver(function(entries){
  entries.forEach(function(en){
    if(en.isIntersecting){
      en.target.classList.add("in");
      en.target.querySelectorAll("[data-count]").forEach(countUp);
      io.unobserve(en.target);
    }
  });
},{threshold:.08,rootMargin:"0px 0px 120px 0px"});
document.querySelectorAll("[data-reveal]").forEach(function(el){
  if(el.getBoundingClientRect().top>window.innerHeight*0.92&&!reduced)el.classList.add("pre");
  io.observe(el);
});
setTimeout(function(){document.querySelectorAll("[data-reveal].pre").forEach(function(el){
  if(el.getBoundingClientRect().top<window.innerHeight*1.4)el.classList.add("in");
})},2600);
document.querySelectorAll(".hero [data-count]").forEach(countUp);
</script>
<script src="/js/gsap.min.js" defer></script>
<script src="/js/ScrollTrigger.min.js" defer></script>
<script src="/js/afnan-motion.js?v=<?= @filemtime(__DIR__ . '/../js/afnan-motion.js') ?>" defer></script>
<script>document.addEventListener("DOMContentLoaded",function(){var A=window.AfnanMotion;if(A&&A.ok)A.auto({"cards": ".plan, .step"})});</script>
<?= $track ?>
</body>
</html>
