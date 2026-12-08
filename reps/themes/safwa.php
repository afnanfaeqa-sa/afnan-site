<?php
/*
 * Theme «صفوة» — airy clinical-blue design (white/ice ground, royal blue + teal, Tajawal, framed photo hero with
 * a slider, a blue facts card, a service carousel with filter chips, photo tiles with blue overlay, a request form
 * that opens WhatsApp, and a blue coverage panel). Layout inspired by a Saudi clinic landing page the owner picked;
 * all content, photos and branding are Afnan's own (reps/img/flow/*). First used by care2.
 * Same rules as every rep site: speaks only as «مركز أفنان الفائقة», rep's number only, rep's pixels only,
 * the WhatsApp text ends with the site code, no reviews or claims we can't back.
 */
if (!isset($rep, $data, $I)) { http_response_code(404); exit; }
require __DIR__ . '/_kit.php';

$img = '/img/flow/';
$secImg = ['nurse' => 'night', 'elder' => 'courtyard', 'med' => 'plan', 'kids' => 'newborn', 'rehab' => 'physio', 'lab' => 'lab'];
$pic = fn(string $n, string $alt = '', string $cls = '', bool $lazy = true, string $sizes = '(max-width:760px) 100vw, 50vw'): string =>
    '<img' . ($cls ? ' class="' . $cls . '"' : '') . ' src="' . $img . $n . '.webp" srcset="' . $img . $n . '-800.webp 800w, ' . $img . $n . '.webp 1366w" sizes="' . $sizes . '" width="1366" height="768" alt="' . e($alt) . '" decoding="async"' . ($lazy ? ' loading="lazy"' : ' fetchpriority="high"') . '>';
$arrow = $K['arrow'];
$quiz = fn(string $txt, string $cls = 's-btn', string $svc = '', string $dur = ''): string =>
    '<a class="' . $cls . '" href="' . e($wa) . '" target="_blank" rel="noopener" data-quiz' . ($svc ? ' data-svc="' . e($svc) . '"' : '') . ($dur ? ' data-dur="' . e($dur) . '"' : '') . '><span>' . e($txt) . '</span>' . $arrow . '</a>';
$waBtn = fn(string $txt = 'تواصل عبر واتساب', string $cls = 's-btn s-white'): string => '<a class="' . $cls . '" href="' . e($wa) . '" target="_blank" rel="noopener"><i class="s-wa">' . $I['wa'] . '</i><span>' . e($txt) . '</span></a>';
$items = array_sum(array_map(fn($s) => count($s['items']), $sections));
$nItems = fn(array $s): string => count($s['items']) . ' ' . (count($s['items']) > 2 ? 'خدمات' : (count($s['items']) === 2 ? 'خدمتان' : 'خدمة'));
$home = $page === 'home';
$secIcon = [
    'med' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 3v6a4 4 0 0 0 8 0V3M10 13v2a5 5 0 0 0 10 0v-2" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><circle cx="20" cy="11" r="2" fill="none" stroke="currentColor" stroke-width="1.8"/></svg>',
    'nurse' => '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="7" width="18" height="13" rx="3" fill="none" stroke="currentColor" stroke-width="1.8"/><path d="M9 7V5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v2M12 10.5v6M9 13.5h6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>',
    'elder' => '<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="4.5" r="2" fill="none" stroke="currentColor" stroke-width="1.8"/><path d="M11 7.5v6l-3 7M11 13.5l3 3v4M8 10.5l3-1 3 2M17 12v9" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>',
    'kids' => '<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="9" r="5" fill="none" stroke="currentColor" stroke-width="1.8"/><path d="M10 8.5h.01M14 8.5h.01M10.5 11a2 2 0 0 0 3 0M5 21a7 7 0 0 1 14 0" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>',
    'rehab' => '<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="13" cy="4" r="2" fill="none" stroke="currentColor" stroke-width="1.8"/><path d="M7 21l3-6 3 2v4M10 15l1-5 4 2 3-1M11 10l-3 1-1 3" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>',
    'lab' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 3h6M10 3v6L5 18a2 2 0 0 0 1.8 3h10.4a2 2 0 0 0 1.8-3L14 9V3M7.5 14h9" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>',
];

$hero = function (string $chip, string $title, string $lead, array $trail, string $photo = '') use ($crumbs, $pic): string {
    $im = $photo ? '<div class="s-frame s-ph-img">' . $pic($photo, '', '', false, '(max-width:760px) 100vw, 45vw') . '</div>' : '';
    return '<section class="s-phead"><div class="s-wrap s-phead-g' . ($photo ? ' has-img' : '') . '"><div>' . $crumbs($trail) . '<span class="s-chip">' . e($chip) . '</span><h1>' . e($title) . '</h1><p>' . e($lead) . '</p></div>' . $im . '</div></section>';
};
$tile = fn(array $s): string => '<a class="s-tile rv" href="' . e($u('/services/' . $s['slug'])) . '">' . $pic($secImg[$s['key']] ?? 'plan', '', '', true, '(max-width:760px) 100vw, 33vw')
    . '<span class="s-tile-b"><span class="s-tile-h"><i>' . ($GLOBALS['__secIcon'][$s['key']] ?? '') . '</i><b>' . e($s['name']) . '</b></span><small>' . e($s['short']) . ' · ' . e($nItems($s)) . '</small></span></a>';
$GLOBALS['__secIcon'] = $secIcon;
$faqBlock = function (array $list): string {
    $h = '<section class="s-sec s-alt"><div class="s-wrap s-faq-g"><div class="s-h rv"><span class="s-k">أسئلة شائعة</span><h2>قبل ما تسأل</h2><p>لو سؤالك مو هنا، راسلنا ونرد عليك.</p></div><div class="s-faq">';
    foreach ($list as $f) { $h .= '<details class="rv"><summary>' . e($f['q']) . '<i aria-hidden="true"></i></summary><p>' . e($f['a']) . '</p></details>'; }
    return $h . '</div></div></section>';
};
$cities = ['الرياض', 'جدة', 'مكة المكرمة', 'المدينة المنورة', 'الدمام', 'الخبر', 'القصيم', 'أبها', 'تبوك', 'حائل', 'جازان', 'نجران', 'الباحة', 'الجوف', 'عرعر', 'مدينة أخرى'];
$book = function () use ($sections, $cities, $wa, $I, $K, $staff): string {
    $o = '<section class="s-sec" id="book"><div class="s-wrap s-book">'
        . '<form class="s-form rv" id="s-form" action="' . e($wa) . '" novalidate><h2>اطلب الرعاية الآن</h2><p>اختر الخدمة والمدينة، ويفتح لك واتساب برسالة جاهزة يرد عليها الفريق الطبي.</p>'
        . '<div class="s-row"><label>الاسم<input id="s-name" type="text" autocomplete="name" placeholder="اسمك"></label>'
        . '<label>المدينة<select id="s-city">';
    foreach ($cities as $c) { $o .= '<option>' . e($c) . '</option>'; }
    $o .= '</select></label></div><label>الخدمة<select id="s-svc"><option value="">— اختر الخدمة —</option>';
    foreach ($sections as $s) { $o .= '<optgroup label="' . e($s['name']) . '">'; foreach ($s['items'] as $it) { $o .= '<option>' . e($it['title']) . '</option>'; } $o .= '</optgroup>'; }
    $o .= '</select></label><label>مدة الاشتراك<select id="s-dur"><option>شهري</option><option>سنوي</option><option>مو متأكد</option></select></label>'
        . '<button class="s-btn s-wide" type="submit">' . $I['wa'] . '<span>أرسل الطلب على واتساب</span></button><small>ما نحفظ بياناتك هنا، الطلب يروح مباشرة على واتساب.</small></form>'
        . '<div class="s-panel rv"><h2>' . $I['clock'] . 'التغطية والمواعيد</h2><dl>'
        . '<div><dt>ساعات العمل</dt><dd>على مدار الساعة، طوال أيام الأسبوع</dd></div>'
        . '<div><dt>التغطية</dt><dd>جميع مناطق المملكة العربية السعودية</dd></div>'
        . '<div><dt>المقر الرئيسي</dt><dd>الرياض</dd></div>'
        . '<div><dt>الاشتراك</dt><dd>من شهر واحد حتى سنة كاملة</dd></div>'
        . '<div><dt>الكادر</dt><dd>أكثر من ' . $staff . ' كادر صحي مرخّص</dd></div>'
        . '<div><dt>الدفع</dt><dd>خلال 24 ساعة بعد تقديم الخدمة</dd></div></dl>' . $K['pay'] . '</div></div></section>';
    return $o;
};
$slides = [
    ['رعاية منزلية باشتراك', 'رعاية طبية...', 'تجيك لين البيت.', 'طبيب، وتمريض، ورعاية مقيمة، وعلاج طبيعي، وتحاليل، كلها في بيتك باشتراك من شهر حتى سنة.', 'grandma', 'elder'],
    ['التمريض المنزلي', 'ممرضة مقيمة...', 'تطمّنك على أهلك.', 'ممرض أو ممرضة حسب تفضيلك، يتابع الأدوية والمؤشرات ويبقى نفس الكادر طوال الاشتراك.', 'glucose', 'nurse'],
    ['العلاج الطبيعي والتأهيل', 'خطوة بخطوة...', 'نرجّع الحركة.', 'جلسات وبرامج تأهيل داخل البيت بعد العمليات والإصابات، بخطة واضحة ومتابعة دورية.', 'physio', 'rehab'],
];

echo $K['head']('safwa', '#004d99', $K['fonts']('family=Tajawal:wght@400;500;700;800'));
?>
<body class="s p-<?= e($page) ?>">
<header class="s-top"><div class="s-wrap s-top-in">
  <a class="s-brand" href="<?= e($u('/')) ?>"><img src="/img/mark.png" alt="" width="46" height="40"><span><b><?= e(BRAND) ?></b><small>للخدمات الطبية المنزلية</small></span></a>
  <nav class="s-nav" aria-label="القائمة الرئيسية"><?php foreach ($nav as [$h, $t]): ?><a href="<?= e($u($h)) ?>"<?= $cur === $h ? ' aria-current="page"' : '' ?>><?= e($t) ?></a><?php endforeach; ?></nav>
  <a class="s-tel" href="<?= e($tel) ?>" aria-label="اتصل بنا"><i><?= $I['tel'] ?></i><bdi dir="ltr"><?= e($shown) ?></bdi></a>
  <?= $quiz('اطلب الرعاية الآن', 's-btn s-sm s-top-cta') ?>
  <?= $K['menuBtn']('s-menu') ?>
</div></header>

<main>
<?php if ($home): ?>
<section class="s-hero"><div class="s-wrap s-hero-g">
  <div class="s-hero-t" data-slider>
    <?php foreach ($slides as $i => [$chip, $l1, $l2, $lead, $im]): ?>
    <div class="s-slide<?= $i === 0 ? ' on' : '' ?>"<?= $i ? ' aria-hidden="true"' : '' ?>><span class="s-chip"><?= e($chip) ?></span>
      <<?= $i === 0 ? 'h1' : 'p class="s-h1"' ?>><span><?= e($l1) ?></span><span class="s-teal"><?= e($l2) ?></span></<?= $i === 0 ? 'h1' : 'p' ?>>
      <p class="s-lead"><?= e($lead) ?></p></div>
    <?php endforeach; ?>
    <div class="s-acts"><?= $quiz('اطلب الرعاية الآن') ?><?= $waBtn() ?></div>
  </div>
  <div class="s-hero-art">
    <div class="s-frame"><?php foreach ($slides as $i => $s) { echo $pic($s[4], $i === 0 ? 'ممرضة من مركز أفنان مع سيدة مسنّة وابنتها في البيت' : '', $i === 0 ? 'on' : '', $i !== 0, '(max-width:860px) 92vw, 44vw'); } ?></div>
    <div class="s-dots" aria-label="الشرائح"><?php foreach ($slides as $i => $sl): ?><button type="button"<?= $i === 0 ? ' aria-current="true"' : '' ?>><?= $secIcon[$sl[5]] ?><span><?= e($sl[0]) ?></span></button><?php endforeach; ?></div>
    <span class="s-flag"><i></i>كادر صحي مرخّص</span>
    <div class="s-stat"><span class="s-stat-ic"><?= $I['shield'] ?></span><div><small>رعاية في ستة أقسام</small><b><bdi dir="ltr">+<?= $staff ?></bdi> كادر</b></div><i class="s-bar"></i></div>
  </div>
</div></section>

<section class="s-kpis" aria-label="أرقام المركز"><div class="s-wrap s-kpis-g">
  <div class="rv"><i><?= $I['team'] ?></i><b><bdi dir="ltr">+<span data-count="<?= $staff ?>"><?= $staff ?></span></bdi></b><span>كادر صحي مرخّص</span></div>
  <div class="rv"><i><?= $I['clock'] ?></i><b>24/7</b><span>على مدار الساعة</span></div>
  <div class="rv"><i><?= $I['pin'] ?></i><b data-count="13">13</b><span>منطقة نغطيها</span></div>
  <div class="rv"><i><?= $I['check'] ?></i><b data-count="<?= $items ?>"><?= $items ?></b><span>خدمة طبية منزلية</span></div>
  <div class="rv"><i><?= $I['cal'] ?></i><b><bdi dir="ltr">1–12</bdi></b><span>شهرًا مدة الاشتراك</span></div>
</div></section>

<section class="s-sec s-about"><div class="s-wrap s-about-g">
  <div class="s-about-t rv"><span class="s-chip s-dot">عن المركز</span>
    <h2><?= e(BRAND) ?>، رعاية صحية منزلية تضم <mark>أكثر من <?= $staff ?> كادر صحي مرخّص</mark> في <mark>جميع مناطق المملكة</mark>.</h2>
    <?php foreach ($K['about'] as $i => [$t, $p]): if ($i === 1) continue; ?><p><?= e($p) ?></p><?php endforeach; ?>
    <p class="s-sign"><i></i>أفنان... رعايتكم علينا.</p>
    <a class="s-link" href="<?= e($u('/about')) ?>">تعرّف على المركز<?= $arrow ?></a>
  </div>
  <div class="s-facts rv">
    <h3 class="s-facts-h">ليش أفنان؟</h3><p class="s-facts-p">رعاية باشتراك فقط، حتى يكون للحالة فريق ثابت وخطة متابعة واضحة.</p>
    <span class="s-pin"><?= $I['pin'] ?>جميع مناطق المملكة</span>
    <div class="s-feats"><?php foreach ($K['why'] as [$ic, $h, $p]): ?><div><i><?= $I[$ic] ?? '' ?></i><b><?= e($h) ?></b></div><?php endforeach; ?></div>
  </div>
</div></section>

<section class="s-sec s-alt"><div class="s-wrap">
  <div class="s-h rv"><span class="s-k">خدماتنا</span><h2>رعاية في بيتك، بكوادر مرخّصة</h2></div>
  <div class="s-chips" role="group" aria-label="تصفية حسب القسم" data-filter>
    <button type="button" data-f="all" aria-pressed="true">الكل (<?= $items ?>)</button>
    <?php foreach ($sections as $s): ?><button type="button" data-f="<?= e($s['key']) ?>" aria-pressed="false"><?= e($s['name']) ?> (<?= count($s['items']) ?>)</button><?php endforeach; ?>
  </div>
  <div class="s-car">
    <button class="s-nav-b s-prev" type="button" aria-label="السابق"><?= $I['arrow'] ?></button>
    <div class="s-track" tabindex="0">
    <?php foreach ($sections as $s): foreach ($s['items'] as $it): ?>
      <article class="s-card" data-c="<?= e($s['key']) ?>"><figure><?= $pic($secImg[$s['key']] ?? 'plan', '', '', true, '240px') ?><span><?= e($s['name']) ?></span></figure>
        <h3><?= e($it['title']) ?></h3><p><?= e($it['description']) ?></p>
        <a class="s-plus" href="<?= e($wa) ?>" target="_blank" rel="noopener" data-quiz data-svc="<?= e($s['name']) ?>" aria-label="اطلب <?= e($it['title']) ?>">+</a></article>
    <?php endforeach; endforeach; ?>
    </div>
    <button class="s-nav-b s-next" type="button" aria-label="التالي"><?= $I['arrow'] ?></button>
  </div>
</div></section>

<section class="s-sec"><div class="s-wrap">
  <div class="s-h s-c rv"><span class="s-k">أكثر من مجرد زيارة</span><h2>أقسام الرعاية</h2></div>
  <div class="s-tiles"><?php foreach ($sections as $s) { echo $tile($s); } ?></div>
</div></section>

<section class="s-sec s-alt"><div class="s-wrap">
  <div class="s-h s-c rv"><span class="s-k">كيف نبدأ</span><h2>من أول رسالة إلى أول يوم رعاية</h2><p>أربع خطوات، ونفس الفريق معك طوال الاشتراك.</p></div>
  <ol class="s-steps"><?php foreach ($K['steps'] as $i => [$t, $p]): ?><li class="rv"><span><?= $i + 1 ?></span><h3><?= e($t) ?></h3><p><?= e($p) ?></p></li><?php endforeach; ?></ol>
  <div class="s-plans"><?php foreach ($K['plans'] as [$v, $t, $s, $p]): ?><div class="s-plan rv"><span class="s-chip"><?= e($s) ?></span><h3><?= e($t) ?></h3><p><?= e($p) ?></p><?= $quiz('اختر ' . $t, 's-btn s-white', '', $v) ?></div><?php endforeach; ?></div>
</div></section>

<?= $book() ?>
<?= $faqBlock(array_slice($data['faq'], 0, 6)) ?>

<?php elseif ($page === 'services'): ?>
<?= $hero('خدماتنا', 'خدماتنا', $K['lead']['services'] . ' في جميع مناطق المملكة.', [[null, 'خدماتنا']]) ?>
<section class="s-sec"><div class="s-wrap"><div class="s-tiles"><?php foreach ($sections as $s) { echo $tile($s); } ?></div></div></section>
<?= $book() ?>

<?php elseif ($page === 'section'): ?>
<?= $hero($nItems($sec), $sec['name'], $K['secLead']($sec), [['/services', 'خدماتنا'], [null, $sec['name']]], $secImg[$sec['key']] ?? 'plan') ?>
<section class="s-sec"><div class="s-wrap s-svc-l">
  <div class="s-svc-main">
  <?php foreach ($sec['items'] as $it): ?>
    <article class="s-blk rv"><h2><?= e($it['title']) ?></h2><p><?= e($it['description']) ?></p>
      <?php if (!empty($it['includes'])): ?><h3>تشمل</h3><ul class="s-ticks"><?php foreach ($it['includes'] as $x): ?><li><?= $I['check'] ?><?= e($x) ?></li><?php endforeach; ?></ul><?php endif; ?>
      <?php if (!empty($it['suitable_for'])): ?><h3>تناسب</h3><p class="s-for"><?= e(implode('، ', $it['suitable_for'])) ?></p><?php endif; ?>
    </article>
  <?php endforeach; ?>
  </div>
  <aside class="s-side rv"><div class="s-panel"><h2><?= $secIcon[$sec['key']] ?? '' ?><?= e($sec['name']) ?></h2><p>باشتراك من شهر حتى سنة، مع خطة رعاية وتقارير دورية للأسرة.</p>
    <?= $quiz('اطلب الخدمة', 's-btn s-white s-wide', $sec['name']) ?><a class="s-btn s-ghost s-wide" href="<?= e($tel) ?>"><?= $I['tel'] ?><bdi dir="ltr"><?= e($shown) ?></bdi></a></div></aside>
</div></section>
<section class="s-sec s-alt"><div class="s-wrap"><div class="s-h rv"><span class="s-k">أقسام أخرى</span><h2>رعاية أكثر لأهلك</h2></div><div class="s-tiles"><?php foreach ($sections as $s) { if ($s['slug'] !== $sec['slug']) echo $tile($s); } ?></div></div></section>

<?php elseif ($page === 'about'): ?>
<?= $hero('من نحن', 'من نحن', $K['lead']['about'], [[null, 'من نحن']], 'plan') ?>
<section class="s-sec s-about"><div class="s-wrap s-about-g">
  <div class="s-about-t rv"><?php foreach ($K['about'] as [$t, $p]): ?><h2 class="s-h2s"><?= e($t) ?></h2><p><?= e($p) ?></p><?php endforeach; ?><h2 class="s-h2s">رؤية المملكة 2030</h2><p><?= e($K['vision']) ?></p></div>
  <div class="s-facts rv">
    <div class="s-nums"><div><b><bdi dir="ltr">+<?= $staff ?></bdi></b><span>كادر صحي مرخّص</span></div><div><b>24/7</b><span>على مدار الساعة</span></div></div>
    <span class="s-pin"><?= $I['pin'] ?>جميع مناطق المملكة</span>
    <div class="s-feats"><?php foreach ($K['why'] as [$ic, $h, $p]): ?><div><i><?= $I[$ic] ?? '' ?></i><b><?= e($h) ?></b></div><?php endforeach; ?></div>
  </div>
</div></section>
<?= $book() ?>

<?php elseif ($page === 'faq'): ?>
<?= $hero('الأسئلة الشائعة', 'الأسئلة الشائعة', $K['lead']['faq'], [[null, 'الأسئلة الشائعة']]) ?>
<?= $faqBlock($data['faq']) ?>
<?= $book() ?>

<?php elseif ($page === 'contact'): ?>
<?= $hero('تواصل معنا', 'تواصل معنا', $K['lead']['contact'], [[null, 'تواصل معنا']]) ?>
<section class="s-sec"><div class="s-wrap s-ctc">
  <a class="s-cc rv" href="<?= e($wa) ?>" target="_blank" rel="noopener"><i class="s-wa"><?= $I['wa'] ?></i><span>واتساب</span><b><bdi dir="ltr"><?= e($shown) ?></bdi></b><small>الأسرع للرد وترتيب الخدمة</small></a>
  <a class="s-cc rv" href="<?= e($tel) ?>"><i><?= $I['tel'] ?></i><span>اتصال مباشر</span><b><bdi dir="ltr"><?= e($shown) ?></bdi></b><small>على مدار الساعة</small></a>
  <div class="s-cc rv"><i><?= $I['pin'] ?></i><span>التغطية</span><b>جميع مناطق المملكة</b><small>المقر الرئيسي: الرياض</small></div>
</div></section>
<?= $book() ?>

<?php else: ?>
<?= $hero('404', 'الصفحة غير موجودة', $K['lead']['notfound'], [[null, 'غير موجودة']]) ?>
<section class="s-sec"><div class="s-wrap"><a class="s-btn" href="<?= e($u('/')) ?>"><span>العودة للرئيسية</span><?= $arrow ?></a></div></section>
<?php endif; ?>
</main>

<footer class="s-foot"><div class="s-wrap">
  <div class="s-foot-top">
    <a class="s-brand" href="<?= e($u('/')) ?>"><img src="/img/mark.png" alt="" width="46" height="40" loading="lazy"><span><b><?= e(BRAND) ?></b><small>للخدمات الطبية المنزلية</small></span></a>
    <nav aria-label="روابط"><?php foreach ($nav as [$h, $t]): ?><a href="<?= e($u($h)) ?>"><?= e($t) ?></a><?php endforeach; ?></nav>
  </div>
  <div class="s-foot-mid"><?php foreach ($sections as $s): ?><a href="<?= e($u('/services/' . $s['slug'])) ?>"><?= e($s['name']) ?></a><?php endforeach; ?></div>
  <div class="s-foot-c"><a href="<?= e($wa) ?>" target="_blank" rel="noopener"><?= $I['wa'] ?>واتساب</a><a href="<?= e($tel) ?>"><?= $I['tel'] ?><bdi dir="ltr"><?= e($shown) ?></bdi></a><span><?= $I['clock'] ?>على مدار الساعة</span></div>
  <p class="s-copy">© <?= date('Y') ?> <?= e(BRAND) ?> للخدمات الطبية المنزلية. جميع الحقوق محفوظة.</p>
</div></footer>

<div class="s-fab"><a class="s-fab-tel" href="<?= e($tel) ?>" aria-label="اتصل بنا"><?= $I['tel'] ?></a><a class="s-fab-wa" href="<?= e($wa) ?>" target="_blank" rel="noopener"><span>احجز الآن عبر واتساب</span><i><?= $I['wa'] ?></i></a></div>

<?= $K['tail'] ?>
<script>(function(){var d=document,$=function(s,r){return(r||d).querySelector(s)},$$=function(s,r){return[].slice.call((r||d).querySelectorAll(s))},RM=matchMedia('(prefers-reduced-motion: reduce)').matches;
var top=$('.s-top');var sc=function(){top&&top.classList.toggle('scrolled',scrollY>10)};addEventListener('scroll',sc,{passive:true});sc();
/* hero slider */
var sl=$$('.s-slide'),im=$$('.s-frame img'),dots=$$('.s-dots button'),cur=0,tm;
function go(n){cur=(n+sl.length)%sl.length;sl.forEach(function(s,i){s.classList.toggle('on',i===cur);s.setAttribute('aria-hidden',i===cur?'false':'true')});im.forEach(function(m,i){m.classList.toggle('on',i===cur)});dots.forEach(function(b,i){b.toggleAttribute('aria-current',i===cur)})}
function auto(){clearInterval(tm);if(!RM&&sl.length>1)tm=setInterval(function(){go(cur+1)},5500)}
dots.forEach(function(b,i){b.addEventListener('click',function(){go(i);auto()})});auto();
/* counters */
$$('[data-count]').forEach(function(e){var to=+e.dataset.count;if(RM||!('IntersectionObserver' in window))return;var io=new IntersectionObserver(function(es){if(!es[0].isIntersecting)return;io.disconnect();var t0=performance.now();(function f(t){var k=Math.min(1,(t-t0)/1300);e.textContent=Math.round(to*(1-Math.pow(1-k,3)));if(k<1)requestAnimationFrame(f)})(t0)},{threshold:.6});io.observe(e)});
/* service carousel + filter */
var tr=$('.s-track');if(tr){var step=function(dir){var c=$('.s-card:not([hidden])',tr);var w=c?c.getBoundingClientRect().width+18:280;tr.scrollBy({left:dir*w*(innerWidth>760?2:1),behavior:RM?'auto':'smooth'})};
$('.s-prev').addEventListener('click',function(){step(1)});$('.s-next').addEventListener('click',function(){step(-1)});
var fs=$$('[data-filter] button');fs.forEach(function(b){b.addEventListener('click',function(){fs.forEach(function(x){x.setAttribute('aria-pressed',x===b)});$$('.s-card',tr).forEach(function(c){c.hidden=!(b.dataset.f==='all'||c.dataset.c===b.dataset.f)});tr.scrollTo({left:0})})})}
/* request form → WhatsApp with the site code at the end */
var fm=$('#s-form');if(fm){fm.addEventListener('submit',function(e){e.preventDefault();var BASE=<?= json_encode($waBase, JSON_UNESCAPED_UNICODE) ?>,CODE=<?= json_encode((string) $rep['code']) ?>,PHONE=<?= json_encode((string) $rep['phone']) ?>;
var l=[BASE],n=$('#s-name').value.trim(),s=$('#s-svc').value;if(n)l.push('الاسم: '+n);if(s)l.push('الخدمة: '+s);l.push('المدة: '+$('#s-dur').value);l.push('المدينة: '+$('#s-city').value);
var url='https://wa.me/'+PHONE+'?text='+encodeURIComponent(l.join('\n')+'\n('+CODE+')');
if(navigator.sendBeacon){var f=new FormData();f.append('e','quiz');f.append('p',location.pathname);f.append('s',s);navigator.sendBeacon('/e',f)}
window.open(url,'_blank','noopener')||(location.href=url)})}
})();</script>
</body>
</html>
