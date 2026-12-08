<?php
/*
 * Theme «قصة» (care2): the Afnan design the owner picked (El Messiri headlines, navy, ivory and gold, a hanging logo
 * that opens stories, the Riyadh clock, pinned services, stacked programs, a step journey and a booking dock that
 * builds the WhatsApp request), moved onto a rep site. Its scripts live beside it (qissa-*.js).
 * Changed for the rep site: only the rep's number, the request ends with the site code, no reviews, partners or
 * article pages; the staff count and FAQ come from data.json; inner pages are built from data.json in the same look.
 */
if (!isset($rep, $data, $I)) { http_response_code(404); exit; }
require __DIR__ . '/_kit.php';
$home = $page === 'home';
$hp = $home ? '' : $u('/');
$bySec = []; foreach ($sections as $s) { $bySec[$s['key']] = $s; }
$secUrl = fn(string $k): string => isset($bySec[$k]) ? $u('/services/' . $bySec[$k]['slug']) : $u('/services');
$secImg = ['nurse' => 'n-svc-nursing', 'elder' => 'n-svc-elderly', 'med' => 'n-svc-doctor', 'kids' => 'n-svc-mother', 'rehab' => 'n-svc-physio', 'lab' => 'n-svc-lab'];
$items = array_sum(array_map(fn($s) => count($s['items']), $sections));
$v = (string) @filemtime(__DIR__ . '/qissa-core.js');
$book = fn(string $svc, string $txt = 'اطلب الرعاية', string $cls = 'btn wa'): string => '<button class="' . $cls . '" type="button" data-book="' . e($svc) . '" style="border:0;font:inherit;font-weight:600;font-size:17px;cursor:pointer">' . e($txt) . ' <span class="arr" aria-hidden="true">←</span></button>';
$end = fn(string $h): string => '<section class="end" aria-label="اطلب" data-ctx="اطلب الآن"><span class="arch"></span><span class="arch two"></span><div class="wrap"><span class="eyebrow rvl">ابدأ الآن</span><h2 class="rvl d1">' . e($h) . '</h2><p class="rvl d2">اطلبوا من الشاشة في دقيقة، أو اتصلوا علينا مباشرة. نرتّب معكم الكادر ومدة الاشتراك في أي منطقة من المملكة.</p>'
    . '<button class="btn wa rvl d3" type="button" data-book style="border:0;font:inherit;font-weight:600;font-size:17px;cursor:pointer">اطلب الرعاية <span class="arr" aria-hidden="true">←</span></button><span class="phone">أو اتصلوا على <b><bdi dir="ltr">' . e($shown) . '</bdi></b></span></div></section>';
$ih = function (string $eyebrow, string $title, string $lead, array $trail, string $photo = '', string $svc = '') use ($crumbs, $book, $tel): string {
    $c = str_replace(['class="crumbs"'], ['class="crumb rvl"'], $crumbs($trail));
    return '<section class="ih light" data-ctx="اطلب الرعاية في دقيقة"><div class="wrap' . ($photo ? ' ih-grid' : '') . '"><div>' . $c . '<span class="eyebrow rvl">' . e($eyebrow) . '</span><h1 class="rvl d1" style="color:var(--navy)">' . e($title) . '</h1><p class="lead rvl d2">' . e($lead) . '</p>'
        . '<div class="acts rvl d3">' . $book($svc, $svc ? 'اطلب هذه الخدمة' : 'اطلب الرعاية', 'btn dark mag') . '<a class="ghost dark" href="' . e($tel) . '">اتصل الآن</a></div></div>'
        . ($photo ? '<div class="ih-ph rv-clip"><img src="/img/d2/' . $photo . '.webp" alt=""></div>' : '') . '</div></section>';
};
$sc = fn(array $s, ?array $it = null): string => '<a class="sc rvl" href="' . e($u('/services/' . $s['slug'])) . '" data-sec="' . e($s['key']) . '"><span class="ph"><img src="/img/d2/' . ($GLOBALS['__q_img'][$s['key']] ?? 'n-hero') . '.webp" alt="" loading="lazy"></span><small>' . e($s['name']) . '</small><h3>' . e($it ? $it['title'] : $s['name']) . '</h3><p>' . e($it ? $it['description'] : $s['short']) . '</p><span class="more">التفاصيل <span>←</span></span></a>';
$GLOBALS['__q_img'] = $secImg;
$flow = '<section class="flow" aria-label="كيف تبدأ الخدمة" data-ctx="ابدأ الخطوة الأولى"><div class="wrap"><span class="eyebrow rvl">كيف تبدأ الخدمة</span><h2 class="rvl d1">أربع خطوات، وكل شيء واضح</h2><div class="flow-row">';
foreach ($K['steps'] as $i => [$t, $p]) { $flow .= '<div class="fs rvl' . ($i ? ' d' . $i : '') . '"><i>' . ($i + 1) . '</i><b>' . e($t) . '</b><span>' . e($p) . '</span></div>'; }
$flow .= '</div></div></section>';

echo str_replace('<html lang="ar" dir="rtl">', '<html lang="ar" dir="rtl" class="js">', $K['head']('qissa', '#0d1847', '<script>(function(d){d.classList.add("js");try{if(sessionStorage.getItem("afnSeen"))d.classList.add("seen")}catch(e){}})(document.documentElement)</script>' . $K['fonts']('family=El+Messiri:wght@500;600;700&family=IBM+Plex+Sans+Arabic:wght@300;400;500;600')));
?>
<body>
<div class="ptr home" id="pt" aria-hidden="true"><span class="pm"><img src="/img/mark.png" alt=""></span></div>
<div class="curtain" id="curtain" aria-hidden="true">
  <div class="mark"><img src="/img/mark.png" alt=""><b>أفنان الفائقة</b><i></i></div>
</div>

<header class="tb" id="tb">
  <div class="wrap tb-in">
    <div class="tb-side">
      <div class="clock"><b id="clk">--:--</b><small><i class="live" aria-hidden="true"></i>فريق مناوب الآن<span class="full">&nbsp;· الرياض</span></small></div>
      <span class="tb-sep" aria-hidden="true"></span>
      <a class="l" href="<?= e($u('/services')) ?>">الخدمات</a>
      <a class="l" href="<?= $hp ?>#programs">البرامج</a>
    </div>
    <div class="hang"><span class="tab" aria-hidden="true"></span><button class="logo-st" id="logoSt" type="button" aria-label="قصص أفنان، اضغط للمشاهدة"><span class="st-ring" aria-hidden="true"></span><img src="/img/mark.png" alt=""><span class="st-badge" aria-hidden="true">6</span></button></div>
    <div class="tb-side tb-end">
      <a class="l" href="<?= e($u('/faq')) ?>">الأسئلة الشائعة</a>
      <a class="l" href="<?= e($u('/about')) ?>">من نحن</a>
      <a class="call" href="<?= e($tel) ?>" aria-label="اتصل بنا على <?= e($shown) ?>">
        <span class="ic"><svg width="15" height="15" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M6.6 10.8a15.1 15.1 0 0 0 6.6 6.6l2.2-2.2c.3-.3.7-.4 1-.2 1.1.4 2.3.6 3.6.6.6 0 1 .4 1 1V20c0 .6-.4 1-1 1A17 17 0 0 1 3 4c0-.6.4-1 1-1h3.5c.6 0 1 .4 1 1 0 1.3.2 2.5.6 3.6.1.3 0 .7-.2 1l-2.3 2.2Z"/></svg></span>
        <span class="t">اتصل الآن</span><span class="n"><?= e($shown) ?></span>
      </a>
    </div>
    <span class="tb-prog" id="prog" aria-hidden="true"></span>
  </div>
</header>

<main>
<?php if ($home): ?>
  <section class="hero" id="hero" aria-labelledby="h" data-ctx="اطلب الرعاية في دقيقة" data-sec="الرئيسية">
    <div class="bg"><img id="heroImg" src="/img/d2/n-hero.webp" alt="ممرضة من أفنان تساعد سيدة كبيرة في السن داخل بيتها"></div>
    <div class="shade"></div>
    <div class="wrap">
      <div class="copy">
        <span class="eyebrow h-in">رعاية طبية منزلية · جميع مناطق المملكة</span>
        <h1 id="h"><span class="ln"><span class="w">رعاية</span> <span class="w">طبية</span></span><span class="ln"><span class="w">تجيكم</span> <span class="w gold">لين</span> <span class="w gold">البيت</span></span></h1>
        <p class="lead h-in">ممرضون وممرضات مرخّصون يقيمون مع مريضكم في البيت، باشتراك من شهر حتى سنة، مع تقارير دورية للأسرة.</p>
        <div class="acts h-in">
          <button class="btn mag" type="button" data-book style="border:0;font:inherit;font-weight:600;font-size:17px;cursor:pointer">اطلب الرعاية <span class="arr" aria-hidden="true">←</span></button>
          <a class="ghost" href="<?= $hp ?>#services">اكتشف خدماتنا</a>
        </div>
        <div class="facts h-in"><span><b>+<?= $staff ?></b>كادر مرخّص</span><span><b>13</b>منطقة</span><span><b>24/7</b>على مدار الساعة</span></div>
      </div>
    </div>
    <div class="scrollcue" aria-hidden="true">مرّر<i></i></div>
    <div class="hticker" aria-hidden="true"><div class="ht-track"><span>+<?= $staff ?> كادر مرخّص</span><span>13 منطقة في المملكة</span><span>على مدار الساعة 24/7</span><span>ممرض أو ممرضة حسب تفضيلكم</span><span>أدوات معقّمة بمعايير المنشآت الصحية</span><span>الدفع بعد الخدمة</span><span>اشتراك من شهر حتى سنة</span><span>+<?= $staff ?> كادر مرخّص</span><span>13 منطقة في المملكة</span><span>على مدار الساعة 24/7</span><span>ممرض أو ممرضة حسب تفضيلكم</span><span>أدوات معقّمة بمعايير المنشآت الصحية</span><span>الدفع بعد الخدمة</span><span>اشتراك من شهر حتى سنة</span></div></div>
  </section>

  <div class="marquee" aria-hidden="true">
    <div class="mq-track" id="mq">
      <span>التمريض المنزلي</span><span>رعاية كبار السن</span><span>العلاج الطبيعي</span><span>التحاليل المنزلية</span><span>رعاية الأم والطفل</span><span>الرعاية المقيمة</span>
      <span>التمريض المنزلي</span><span>رعاية كبار السن</span><span>العلاج الطبيعي</span><span>التحاليل المنزلية</span><span>رعاية الأم والطفل</span><span>الرعاية المقيمة</span>
    </div>
  </div>

  <section class="svc" id="services" aria-labelledby="svcT" data-ctx="أي خدمة تحتاجونها؟" data-sec="الخدمات">
    <div class="svc-pin" id="svcPin">
      <div class="wrap svc-head">
        <div><span class="eyebrow">خدماتنا</span><h2 id="svcT">كل ما تحتاجه الرعاية،<br>في بيتك</h2></div>
        <div class="svc-side"><a class="lnk" href="<?= e($u('/services')) ?>" style="white-space:nowrap">كل الخدمات ←</a><div class="svc-count"><b id="svcNow">01</b> / 06</div><div class="svc-nav"><button type="button" id="svcPrev" aria-label="الخدمة السابقة">→</button><button type="button" id="svcNext" aria-label="الخدمة التالية">←</button></div></div>
      </div>
      <div class="svc-track" id="svcTrack">
        <a class="card" href="<?= e($secUrl('nurse')) ?>"><div class="ph clip"><img src="/img/d2/elderly-care.webp" alt="ممرضة مقيمة من أفنان مع سيدة كبيرة في السن داخل بيتها" loading="lazy"></div><div><span class="no">01</span><h3>الرعاية المقيمة</h3><p>ممرض أو ممرضة يقيم مع المريض في بيته، باشتراك من شهر حتى سنة.</p><span class="more">التفاصيل <span>←</span></span></div></a>
        <a class="card" href="<?= e($secUrl('nurse')) ?>"><div class="ph clip"><img src="/img/d2/n-svc-nursing.webp" alt="ممرض يقيس ضغط مريض في بيته" loading="lazy"></div><div><span class="no">02</span><h3>التمريض المنزلي</h3><p>جروح، حقن ومحاليل، ومتابعة المؤشرات الحيوية بعد العمليات.</p><span class="more">التفاصيل <span>←</span></span></div></a>
        <a class="card" href="<?= e($secUrl('elder')) ?>"><div class="ph clip"><img src="/img/d2/n-svc-elderly.webp" alt="ممرضة تجالس سيدة كبيرة في السن" loading="lazy"></div><div><span class="no">03</span><h3>رعاية كبار السن</h3><p>مرافقة يومية ومتابعة أدوية برعاية تحفظ الكرامة والراحة.</p><span class="more">التفاصيل <span>←</span></span></div></a>
        <a class="card" href="<?= e($secUrl('rehab')) ?>"><div class="ph clip"><img src="/img/d2/n-svc-physio.webp" alt="أخصائي علاج طبيعي مع مريض" loading="lazy"></div><div><span class="no">04</span><h3>العلاج الطبيعي</h3><p>تأهيل بعد الإصابات والجلطات والعمليات، بخطة جلسات واضحة.</p><span class="more">التفاصيل <span>←</span></span></div></a>
        <a class="card" href="<?= e($secUrl('lab')) ?>"><div class="ph clip"><img src="/img/d2/n-svc-lab.webp" alt="سحب عينة دم في المنزل" loading="lazy"></div><div><span class="no">05</span><h3>التحاليل المنزلية</h3><p>سحب العينات في بيتك ووصول النتائج لك بدون مشوار.</p><span class="more">التفاصيل <span>←</span></span></div></a>
        <a class="card" href="<?= e($secUrl('kids')) ?>"><div class="ph clip"><img src="/img/d2/n-svc-mother.webp" alt="ممرضة مع أم ومولودها" loading="lazy"></div><div><span class="no">06</span><h3>رعاية الأم والطفل</h3><p>عناية بالمولود ودعم للأم في الأسابيع الأولى بعد الولادة.</p><span class="more">التفاصيل <span>←</span></span></div></a>
        
      </div>
    </div>
  </section>

  <section class="prg" id="programs" aria-labelledby="prgT" data-ctx="أي برنامج يناسب حالتكم؟" data-sec="البرامج">
    <div class="wrap">
      <div class="prg-head"><span class="eyebrow">برامج الرعاية</span><h2 id="prgT">رعاية تمتد من شهر إلى سنة</h2><p>برامج منظّمة باشتراك من شهر واحد حتى سنة كاملة، مع تقارير دورية للأسرة.</p></div>
      <div class="stack" id="stack">
        <article class="pc"><div class="tx"><div><span class="no">برنامج 01</span><h3>رعاية كبار السن</h3><p>ممرضة مقيمة ومرافقة يومية، ومتابعة للأدوية والمؤشرات الحيوية.</p></div><div class="meta"><span class="dur">من شهر حتى سنة</span><button class="ask" type="button" data-book="رعاية كبار السن">اسأل عن البرنامج</button></div></div><div class="ph"><img src="/img/d2/n-prg-elderly.webp" alt="" loading="lazy"></div></article>
        <article class="pc"><div class="tx"><div><span class="no">برنامج 02</span><h3>التأهيل الحركي</h3><p>جلسات علاج طبيعي متتابعة وتمارين منزلية، وتقييم دوري للتقدّم.</p></div><div class="meta"><span class="dur">من شهر إلى 3 أشهر</span><button class="ask" type="button" data-book="العلاج الطبيعي">اسأل عن البرنامج</button></div></div><div class="ph"><img src="/img/d2/n-prg-rehab.webp" alt="" loading="lazy"></div></article>
        <article class="pc"><div class="tx"><div><span class="no">برنامج 03</span><h3>ما بعد الجراحة</h3><p>عناية منتظمة بالجرح ومراقبة للمؤشرات، وتقارير دورية للأسرة.</p></div><div class="meta"><span class="dur">شهر قابل للتجديد</span><button class="ask" type="button" data-book="التمريض المنزلي">اسأل عن البرنامج</button></div></div><div class="ph"><img src="/img/d2/n-prg-surgery.webp" alt="" loading="lazy"></div></article>
        <article class="pc"><div class="tx"><div><span class="no">برنامج 04</span><h3>الأمراض المزمنة</h3><p>قياسات دورية وتحاليل منزلية، وإرشاد لمرضى السكري والضغط.</p></div><div class="meta"><span class="dur">من شهر حتى سنة</span><button class="ask" type="button" data-book="التحاليل المنزلية">اسأل عن البرنامج</button></div></div><div class="ph"><img src="/img/d2/n-prg-chronic.webp" alt="" loading="lazy"></div></article>
      </div>
    </div>
  </section>

  <section class="say" aria-label="عن أفنان" data-ctx="تبون نجيكم البيت؟" data-sec="عن أفنان" id="about">
    <div class="wrap">
      <span class="eyebrow" style="color:var(--gold-deep)">عن أفنان الفائقة</span>
      <p id="sayText" style="margin-top:22px">نؤمن أن أفضل مكان للتعافي هو البيت، بين أهلك وقريب من اللي تحبهم. لذلك نجيب الرعاية لعندك، بنفس الدقة اللي تلقاها في المستشفى.</p>
      <div class="pts">
        <div class="pt"><svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M12 3l7 3v5c0 4.5-3 8.2-7 10-4-1.8-7-5.5-7-10V6l7-3z"/><path d="M9 12l2 2 4-4"/></svg><b>كوادر مرخّصة</b><span>أطباء وممرضون وأخصائيون مدرّبون على الرعاية المنزلية.</span></div>
        <div class="pt"><svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><circle cx="9" cy="8" r="3"/><circle cx="17" cy="9" r="2.5"/><path d="M3 20c0-3.3 2.7-6 6-6s6 2.7 6 6M14.5 14.5c3 0 6.5 1.5 6.5 5.5"/></svg><b>ممرض أو ممرضة</b><span>حسب تفضيلكم وحالة المريض.</span></div>
        <div class="pt"><svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M5 12h14M12 5v14"/><circle cx="12" cy="12" r="9"/></svg><b>أدوات معقّمة</b><span>بمعايير المنشآت الصحية، طوال مدة الرعاية.</span></div>
        <div class="pt"><svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><rect x="3" y="6" width="18" height="13" rx="2"/><path d="M3 10h18M7 15h4"/></svg><b>الدفع بعد الخدمة</b><span>خلال 24 ساعة من تقديمها، بالطريقة اللي تناسبكم.</span></div>
      </div>
    </div>
  </section>

  <section class="jr" id="journey" aria-labelledby="jrT" data-ctx="ابدأ الخطوة الأولى" data-sec="كيف نعمل">
    <div class="wrap jr-grid">
      <div>
        <div class="jr-head"><span class="eyebrow">كيف نعمل</span><h2 id="jrT">من أول رسالة،<br>إلى آخر متابعة</h2></div>
        <div class="steps" id="steps">
          <span class="rail"></span><span class="fill" id="fill"></span>
          <div class="step"><span class="stp-img"><img src="/img/d2/n-step-call.webp" alt="" loading="lazy"></span><small>الخطوة الأولى</small><h3>تطلبون أو تتصلون</h3><p>من شاشة الطلب أو باتصال، ونسمع منكم الحالة والمدينة ومدة الرعاية المناسبة.</p></div>
          <div class="step"><span class="stp-img"><img src="/img/d2/n-step-assess.webp" alt="" loading="lazy"></span><small>الخطوة الثانية</small><h3>نقيّم الحالة</h3><p>مختص يراجع الاحتياج ويقترح الخدمة والكادر المناسب قبل بدء الاشتراك.</p></div>
          <div class="step"><span class="stp-img"><img src="/img/d2/n-step-arrive.webp" alt="" loading="lazy"></span><small>الخطوة الثالثة</small><h3>يبدأ الكادر معكم</h3><p>ممرض أو ممرضة مرخّصة بزي أفنان، تقيم مع المريض بأدوات معقّمة من أول يوم.</p></div>
          <div class="step"><span class="stp-img"><img src="/img/d2/n-step-report.webp" alt="" loading="lazy"></span><small>الخطوة الرابعة</small><h3>متابعة وتقرير</h3><p>تقارير دورية، وخطة متابعة واضحة لكم وللطبيب المعالج.</p></div>
        </div>
      </div>
      <div class="jr-media" id="jrMedia" aria-hidden="true">
        <img class="on" src="/img/d2/n-step-call.webp" alt="" loading="lazy">
        <img src="/img/d2/n-step-assess.webp" alt="" loading="lazy">
        <img src="/img/d2/n-step-arrive.webp" alt="" loading="lazy">
        <img src="/img/d2/n-step-report.webp" alt="" loading="lazy">
      </div>
    </div>
  </section>

  
  <div class="cov" aria-label="مدن التغطية"><div class="cov-track"><span class="h">نخدمكم في</span><span>الرياض</span><span>جدة</span><span>مكة المكرمة</span><span>المدينة المنورة</span><span>الدمام</span><span>الخبر</span><span>الطائف</span><span>أبها</span><span>بريدة</span><span>تبوك</span><span>حائل</span><span>جازان</span><span>نجران</span><span>الأحساء</span><span>ينبع</span><span class="h">نخدمكم في</span><span>الرياض</span><span>جدة</span><span>مكة المكرمة</span><span>المدينة المنورة</span><span>الدمام</span><span>الخبر</span><span>الطائف</span><span>أبها</span><span>بريدة</span><span>تبوك</span><span>حائل</span><span>جازان</span><span>نجران</span><span>الأحساء</span><span>ينبع</span></div></div>

  

  <section class="faq" id="faq" aria-labelledby="faqT" data-ctx="عندكم سؤال؟ اطلبوا ونجاوب" data-sec="الأسئلة الشائعة">
    <div class="wrap faq-grid">
      <div class="side sec-head" style="display:block;margin:0"><span class="eyebrow">الأسئلة الشائعة</span><h2 id="faqT">عندك سؤال قبل ما تبدأ؟</h2><p>هذه أكثر الأسئلة اللي تصلنا. وإذا ما لقيت إجابتك، فريقنا يرد عليك مباشرة.</p><div class="help">اتصال وواتساب، على مدار الساعة<b><?= e($shown) ?></b></div></div>
      <div id="qaList"><?php foreach (array_slice($data['faq'], 0, 6) as $f): ?><div class="qa"><button type="button" aria-expanded="false"><b><?= e($f['q']) ?></b><span class="pm" aria-hidden="true"></span></button><div class="ans"><div><p><?= e($f['a']) ?></p></div></div></div><?php endforeach; ?></div>
    </div>
  </section>


  

  <section class="end" aria-labelledby="endT" data-ctx="اطلب الآن" data-sec="اطلب">
    <span class="arch"></span><span class="arch two"></span>
    <div class="wrap">
      <span class="eyebrow">ابدأ الآن</span>
      <h2 id="endT">جاهزين نخدمكم، اليوم.</h2>
      <p>اطلبوا من الشاشة في دقيقة، أو اتصلوا علينا مباشرة. نرتّب معكم الكادر ومدة الاشتراك في أي منطقة من المملكة.</p>
      <button class="btn wa mag" type="button" data-book style="border:0;font:inherit;font-weight:600;font-size:17px;cursor:pointer">اطلب الرعاية <span class="arr" aria-hidden="true">←</span></button>
      <span class="phone">أو اتصلوا على <b><?= e($shown) ?></b></span>
    </div>
  </section>
<?php elseif ($page === 'services'): ?>
<?= $ih('خدماتنا', 'كل خدماتنا، في مكان واحد', $items . ' خدمة طبية وتمريضية وتأهيلية في البيت، مقسّمة على ' . count($sections) . ' أقسام. اختاروا القسم، أو تصفحوا الكل.', [[null, 'الخدمات']]) ?>
<div class="filters"><div class="wrap" role="toolbar" aria-label="تصفية حسب القسم"><button class="fl on" type="button" data-f="all">الكل<small><?= $items ?></small></button><?php foreach ($sections as $s): ?><button class="fl" type="button" data-f="<?= e($s['key']) ?>"><?= e($s['name']) ?><small><?= count($s['items']) ?></small></button><?php endforeach; ?></div></div>
<section class="blk ivory" data-ctx="اطلب الرعاية في دقيقة" style="padding-top:44px"><div class="wrap"><p class="hub-count" id="hubCount" aria-live="polite"><?= $items ?> خدمة</p><div class="hub" id="hub"><?php foreach ($sections as $s) { foreach ($s['items'] as $it) { echo $sc($s, $it); } } ?></div></div></section>
<?= $end('جاهزين نخدمكم، اليوم.') ?>
<?php elseif ($page === 'section'): ?>
<?= $ih($sec['name'], $sec['name'], $K['secLead']($sec), [['/services', 'الخدمات'], [null, $sec['name']]], $secImg[$sec['key']] ?? 'n-hero', $sec['name']) ?>
<section class="blk paper" data-ctx="اطلب <?= e($sec['name']) ?>"><div class="wrap"><span class="eyebrow rvl">خدمات القسم</span><h2 class="rvl d1">كل اللي تحتاجه الحالة، مع فريق ثابت</h2><div class="items2" style="margin-top:28px">
<?php foreach ($sec['items'] as $it): ?><article class="rvl"><h3><?= e($it['title']) ?></h3><p><?= e($it['description']) ?></p>
<?php if (!empty($it['includes'])): ?><h4>ماذا تشمل</h4><div class="inc"><?php foreach ($it['includes'] as $x): ?><div><?= e($x) ?></div><?php endforeach; ?></div><?php endif; ?>
<?php if (!empty($it['suitable_for'])): ?><h4>تناسب</h4><div class="fit"><?php foreach ($it['suitable_for'] as $x): ?><span><?= e($x) ?></span><?php endforeach; ?></div><?php endif; ?>
</article><?php endforeach; ?></div></div></section>
<?= $flow ?>
<section class="blk ivory" data-ctx="أي خدمة تحتاجونها؟"><div class="wrap"><div class="head-row"><div><span class="eyebrow rvl">أقسام أخرى</span><h2 class="rvl d1">قد تحتاجون أيضًا</h2></div><a class="lnk rvl" href="<?= e($u('/services')) ?>">كل الخدمات ←</a></div><div class="rel"><?php $n = 0; foreach ($sections as $s) { if ($s['slug'] === $sec['slug'] || $n >= 3) continue; $n++; echo $sc($s); } ?></div></div></section>
<?= $end('نرتّب لكم ' . $sec['name'] . '، اليوم.') ?>
<?php elseif ($page === 'about'): ?>
<?= $ih('من نحن', 'رعاية في البيت، بين أهلك', $K['lead']['about'], [[null, 'من نحن']], 'n-prg-elderly') ?>
<section class="blk paper" data-ctx="اطلب الرعاية في دقيقة"><div class="wrap" style="max-width:820px"><?php foreach ($K['about'] as [$t, $p]): ?><h2 class="rvl" style="margin-top:28px"><?= e($t) ?></h2><p class="rvl" style="margin-top:10px;font-size:17px;line-height:1.9"><?= e($p) ?></p><?php endforeach; ?><h2 class="rvl" style="margin-top:28px">رؤية المملكة 2030</h2><p class="rvl" style="margin-top:10px;font-size:17px;line-height:1.9"><?= e($K['vision']) ?></p></div></section>
<?= $flow ?>
<?= $end('جاهزين نخدمكم، اليوم.') ?>
<?php elseif ($page === 'faq'): ?>
<?= $ih('الأسئلة الشائعة', 'عندك سؤال قبل ما تبدأ؟', $K['lead']['faq'], [[null, 'الأسئلة الشائعة']]) ?>
<section class="faq" id="faq" data-ctx="عندكم سؤال؟ اطلبوا ونجاوب"><div class="wrap"><div id="qaList"><?php foreach ($data['faq'] as $f): ?><div class="qa"><button type="button" aria-expanded="false"><b><?= e($f['q']) ?></b><span class="pm" aria-hidden="true"></span></button><div class="ans"><div><p><?= e($f['a']) ?></p></div></div></div><?php endforeach; ?></div></div></section>
<?= $end('جاهزين نخدمكم، اليوم.') ?>
<?php else: ?>
<?= $ih($page === 'contact' ? 'تواصل معنا' : '404', $page === 'contact' ? 'تواصل معنا' : 'الصفحة غير موجودة', $page === 'contact' ? $K['lead']['contact'] : $K['lead']['notfound'], [[null, $page === 'contact' ? 'تواصل معنا' : 'غير موجودة']]) ?>
<?= $end('جاهزين نخدمكم، اليوم.') ?>
<?php endif; ?>
</main>


<footer class="ft">
  <div class="wrap">
    <div class="ft-grid">
      <div><div class="brand"><span class="chip"><img src="/img/mark.png" alt=""></span><b>أفنان الفائقة</b></div><p>مركز أفنان الفائقة للخدمات الطبية المنزلية. رعاية صحية في البيت باحترافية واهتمام، بكوادر مرخّصة في جميع مناطق المملكة.</p></div>
      <div><h4>خدماتنا</h4><ul><li><a href="<?= e($secUrl('nurse')) ?>">التمريض المنزلي</a></li><li><a href="<?= e($secUrl('elder')) ?>">رعاية كبار السن</a></li><li><a href="<?= e($secUrl('rehab')) ?>">العلاج الطبيعي المنزلي</a></li><li><a href="<?= e($secUrl('lab')) ?>">التحاليل والفحوصات المنزلية</a></li><li><a href="<?= e($secUrl('kids')) ?>">رعاية الأم والمولود</a></li><li><a href="<?= e($secUrl('nurse')) ?>">الرعاية المنزلية المقيمة</a></li><li><a href="<?= e($u('/services')) ?>">كل الخدمات ←</a></li></ul></div>
      <div><h4>روابط</h4><ul><li><a href="<?= e($u('/about')) ?>">من نحن</a></li><li><a href="<?= $hp ?>#programs">برامج الرعاية</a></li><li></li><li><a href="<?= $hp ?>#faq">الأسئلة الشائعة</a></li><li><a href="<?= e($u('/contact')) ?>">تواصل معنا</a></li></ul></div>
      <div><h4>تواصل معنا</h4><ul><li>اتصال وواتساب</li><li class="ph" style="color:var(--on-night)"><?= e($shown) ?></li><li>على مدار الساعة، طوال الأسبوع</li><li>جميع مناطق المملكة العربية السعودية</li></ul></div>
    </div>
    <div class="pay"><small>وسائل الدفع</small><span><img src="/img/pay/mada.png" alt="mada" loading="lazy"></span><span><img src="/img/pay/visa.png" alt="visa" loading="lazy"></span><span><img src="/img/pay/applepay.png" alt="applepay" loading="lazy"></span><span><img src="/img/pay/stcpay.png" alt="stcpay" loading="lazy"></span><span><img src="/img/pay/tabby.png" alt="tabby" loading="lazy"></span><span><img src="/img/pay/tamara.png" alt="tamara" loading="lazy"></span><span><img src="/img/pay/hala.png" alt="hala" loading="lazy"></span><span><img src="/img/pay/sab.png" alt="sab" loading="lazy"></span><span><img src="/img/pay/sifi.png" alt="sifi" loading="lazy"></span></div>
    <div class="ft-bot"><span>© 2026 مركز أفنان الفائقة للخدمات الطبية</span><span>جميع مناطق المملكة العربية السعودية</span></div>
  </div>
</footer>

<div class="scrim" id="scrim"></div>
<nav class="secs" id="secs" aria-label="أقسام الموقع" aria-hidden="true"><a href="<?= $hp ?>#hero">الرئيسية</a><a href="<?= $hp ?>#services">الخدمات</a><a href="<?= $hp ?>#programs">البرامج</a><a href="<?= $hp ?>#about">عن أفنان</a><a href="<?= $hp ?>#journey">كيف نعمل</a><a href="<?= $hp ?>#faq">الأسئلة الشائعة</a><a href="<?= e($u('/services')) ?>">كل الخدمات ←</a><a href="<?= e($u('/contact')) ?>">تواصل معنا ←</a></nav>
<button class="secbtn" id="secBtn" type="button" aria-expanded="false" aria-controls="secs"><svg width="20" height="16" viewBox="0 0 20 16" aria-hidden="true"><path d="M2 15V8a8 8 0 0 1 16 0v7" fill="none" stroke="#fbf8f1" stroke-width="1.6" stroke-linecap="round"/><circle cx="10" cy="9" r="1.6" fill="#fbf8f1"/></svg>الأقسام</button>
<div class="dock" id="dock" role="region" aria-label="طلب الرعاية">
  <div class="dbar">
    <button class="bookbtn" id="bookBtn" type="button" aria-expanded="false">
      <svg class="mark-ic" width="44" height="44" viewBox="0 0 64 64" aria-hidden="true"><g fill="none" stroke="#c9a24e" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 52V30a16 16 0 0 1 32 0v22"/><path d="M32 46c-6-4.2-10-7.6-10-12a5.2 5.2 0 0 1 10-2 5.2 5.2 0 0 1 10 2c0 4.4-4 7.8-10 12z"/><path class="pulse" d="M12 52h14l3-5 4 9 3-6 3 2h13"/></g></svg>
      <span class="who"><small><i class="live" aria-hidden="true"></i>مساعد الطلب · متاح الآن</small><b><span class="lbl" id="lbl">اطلب الرعاية في دقيقة</span></b></span>
      <span class="go" aria-hidden="true">←</span>
    </button>
  </div>
  <div class="bk" id="bk" role="dialog" aria-modal="false" aria-labelledby="bkT">
    <div class="bk-h">
      <div class="bk-top"><svg class="mark-ic" width="46" height="46" viewBox="0 0 64 64" aria-hidden="true"><g fill="none" stroke="#c9a24e" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 52V30a16 16 0 0 1 32 0v22"/><path d="M32 46c-6-4.2-10-7.6-10-12a5.2 5.2 0 0 1 10-2 5.2 5.2 0 0 1 10 2c0 4.4-4 7.8-10 12z"/><path class="pulse" d="M12 52h14l3-5 4 9 3-6 3 2h13"/></g></svg><div class="t"><b id="bkT">اطلب الرعاية</b><small id="bkStep">الخطوة 1 من 4</small></div><button class="x" id="bkX" type="button" aria-label="إغلاق">×</button></div>
      <div class="bars" id="bars" aria-hidden="true"><i></i><i></i><i></i><i></i></div>
    </div>
    <div class="bk-b">
      <div class="step-p" data-s="1"><h3>وش الخدمة اللي تحتاجونها؟</h3><p class="sub">اختاروا، ونكمل معكم.</p><div class="tiles" id="tiles"></div></div>
      <div class="step-p" data-s="2" hidden><h3>وين ومتى نبدأ؟</h3><p class="sub">المدينة، واليوم اللي تبون تبدأ فيه الرعاية.</p><span class="lab">المدينة</span><div class="cities" id="cities"></div><span class="lab">يوم البدء</span><div class="days" id="days"></div><p class="today-note"><i class="live" aria-hidden="true"></i>نستقبل الطلبات على مدار الساعة، حتى لنفس اليوم.</p></div>
      <div class="step-p" data-s="3" hidden><h3>كم مدة الاشتراك؟</h3><p class="sub">اسحبوا على القوس، أو اختاروا من تحت. تقدرون تجددون بعدها.</p><div class="arcw"><svg id="arc" viewBox="0 0 320 190" role="img" aria-label="اختيار مدة الاشتراك"></svg><div class="arc-mid"><b id="pName">شهر</b><span id="pRange">اشتراك شهري</span></div></div><div class="periods" id="periods"></div><span class="lab" style="margin-top:20px">تفضيل الكادر (اختياري)</span><div class="cities" id="pref"></div></div>
      <div class="step-p" data-s="4" hidden><h3>بياناتكم</h3><p class="sub">عشان نتواصل معكم ونأكد التفاصيل.</p>
        <label class="fld"><span>الاسم</span><input id="fName" type="text" autocomplete="name" placeholder="مثال: عبدالله"></label>
        <label class="fld"><span>رقم الجوال</span><span class="phone-in"><em>+966</em><input id="fPhone" type="tel" inputmode="numeric" autocomplete="tel-national" placeholder="5XXXXXXXX" maxlength="10"></span></label>
        <label class="fld"><span>ملاحظة عن الحالة (اختياري)</span><input id="fNote" type="text" placeholder="مثال: الوالد بعد عملية في الركبة"></label>
        <p class="err" id="err" role="alert"></p>
      </div>
      <div class="step-p" data-s="5" hidden><div id="ticketBox"></div></div>
    </div>
    <div class="bk-f" id="bkF"><button class="back" id="bkBack" type="button" disabled>→ رجوع</button><button class="next" id="bkNext" type="button" disabled>التالي</button></div>
  </div>
</div>

<div class="sv" id="sv" role="dialog" aria-modal="true" aria-label="قصص أفنان" aria-hidden="true"><div class="sv-bars" id="svBars"></div><img class="sv-img" id="svImg" alt=""><div class="sv-shade"></div><button class="sv-x" id="svX" type="button" aria-label="إغلاق">×</button><div class="sv-tap sv-p" id="svPrev"></div><div class="sv-tap sv-n" id="svNext"></div><div class="sv-copy"><small id="svT"></small><b id="svH"></b><p id="svP"></p><a class="btn" id="svCta" href="#">.</a></div></div>


<script>window.AFN_WA=<?= json_encode((string) $rep['phone']) ?>;window.AFN_CODE=<?= json_encode((string) $rep['code']) ?>;
window.AFN_SV=<?= json_encode(array_values(array_map(fn($s) => [$s['name'], '/img/d2/' . ($secImg[$s['key']] ?? 'n-hero') . '.webp'], $sections)), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>.concat([["خدمة أخرى",null]]);
window.AFN_STORIES=<?= json_encode(array_values(array_map(fn($s) => ['t' => $s['name'], 'img' => '/img/d2/' . ($secImg[$s['key']] ?? 'n-hero') . '.webp', 'h' => $s['short'], 'p' => $K['secLead']($s), 'href' => $u('/services/' . $s['slug']), 'cta' => 'تفاصيل القسم'], $sections)), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;</script>
<?= $K['tail'] ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
<script src="/themes/qissa-core.js?v=<?= $v ?>"></script>
<?php if ($home): ?><script src="/themes/qissa-home.js?v=<?= $v ?>"></script><?php endif; ?>
<script src="/themes/qissa-stories.js?v=<?= $v ?>"></script>
<?php if ($page === 'services'): ?><script>(function(){var b=[].slice.call(document.querySelectorAll('.fl')),c=[].slice.call(document.querySelectorAll('#hub .sc')),n=document.getElementById('hubCount');b.forEach(function(x){x.onclick=function(){b.forEach(function(y){y.classList.toggle('on',y===x)});var k=0;c.forEach(function(s){var on=x.dataset.f==='all'||s.dataset.sec===x.dataset.f;s.hidden=!on;if(on)k++});n.textContent=k+' خدمة'}})})();</script><?php endif; ?>
</body>
</html>
