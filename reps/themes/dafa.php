<?php
/*
 * Theme «دفا» (care4) — sunlit and generous, the warmth of an afternoon courtyard.
 * Direction: Product = home medical care by subscription for Saudi families. Character = generous, sunlit, steady.
 * World = a Najdi courtyard in the afternoon: saffron light on mud walls, palm shade, a family gathered.
 * Moments = the hero (one flat saffron field with a honeycomb of the center's own photos) and the coverage band
 * listing the Kingdom's 13 regions. Signature = one long curve that opens every colour band.
 * Ideas taken from elder-care brands (bold colour field + photo cluster, big plain figures, cards with a coloured
 * base line, a curved footer), never their content. Same rules as every rep site: «مركز أفنان الفائقة» only,
 * rep's number and pixels only, WhatsApp text ends with the site code, no reviews or claims we can't back.
 */
if (!isset($rep, $data, $I)) { http_response_code(404); exit; }
require __DIR__ . '/_kit.php';

$img = '/img/flow/';
$secImg = ['nurse' => 'night', 'elder' => 'courtyard', 'med' => 'plan', 'kids' => 'child', 'rehab' => 'physio', 'lab' => 'lab'];
$pic = fn(string $n, string $alt = '', string $cls = '', bool $lazy = true, string $sizes = '(max-width:760px) 100vw, 50vw'): string =>
    '<img' . ($cls ? ' class="' . $cls . '"' : '') . ' src="' . $img . $n . '.webp" srcset="' . $img . $n . '-800.webp 800w, ' . $img . $n . '.webp 1366w" sizes="' . $sizes . '" width="1366" height="768" alt="' . e($alt) . '" decoding="async"' . ($lazy ? ' loading="lazy"' : ' fetchpriority="high"') . '>';
$arrow = '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M19 12H5m6-6-6 6 6 6" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>';
$tick = '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="m5 12.5 4.5 4.5L19 7.5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>';
$quiz = fn(string $txt, string $cls = 'd-btn', string $svc = '', string $dur = ''): string =>
    '<a class="' . $cls . '" href="' . e($wa) . '" target="_blank" rel="noopener" data-quiz' . ($svc ? ' data-svc="' . e($svc) . '"' : '') . ($dur ? ' data-dur="' . e($dur) . '"' : '') . '><span>' . e($txt) . '</span>' . $arrow . '</a>';
$call = fn(string $cls = 'd-btn d-alt'): string => '<a class="' . $cls . '" href="' . e($tel) . '">' . $I['tel'] . '<bdi dir="ltr">' . e($shown) . '</bdi></a>';
$items = array_sum(array_map(fn($s) => count($s['items']), $sections));
$nItems = fn(array $s): string => count($s['items']) . ' ' . (count($s['items']) > 2 ? 'خدمات' : (count($s['items']) === 2 ? 'خدمتان' : 'خدمة'));
$home = $page === 'home';
$regions = ['الرياض', 'مكة المكرمة', 'المدينة المنورة', 'المنطقة الشرقية', 'القصيم', 'عسير', 'تبوك', 'حائل', 'الحدود الشمالية', 'جازان', 'نجران', 'الباحة', 'الجوف'];

$head = function (string $title, string $lead, array $trail, string $photo = '') use ($crumbs, $pic): string {
    return '<section class="d-phead"><div class="d-wrap d-phead-g' . ($photo ? ' has-img' : '') . '"><div>' . $crumbs($trail) . '<h1>' . e($title) . '</h1><p>' . e($lead) . '</p></div>'
        . ($photo ? '<figure class="d-hex d-phead-im">' . $pic($photo, '', '', false, '(max-width:860px) 80vw, 34vw') . '</figure>' : '') . '</div></section>';
};
$card = fn(array $s): string => '<a class="d-card" href="' . e($u('/services/' . $s['slug'])) . '"><figure>' . $pic($secImg[$s['key']] ?? 'plan', '', '', true, '(max-width:760px) 100vw, 33vw') . '</figure>'
    . '<span class="d-card-b"><b>' . e($s['name']) . '</b><small>' . e($s['short']) . '</small><em>' . e($nItems($s)) . $arrow . '</em></span></a>';
$faqBlock = function (array $list): string {
    $h = '<section class="d-sec"><div class="d-wrap d-narrow"><h2 class="d-h2 d-c">أسئلة تتكرر علينا</h2><div class="d-faq">';
    foreach ($list as $f) { $h .= '<details><summary>' . e($f['q']) . '<i aria-hidden="true"></i></summary><p>' . e($f['a']) . '</p></details>'; }
    return $h . '</div></div></section>';
};
$close = '<section class="d-close"><div class="d-wrap d-close-g"><div><h2>كلّمنا عن الحالة</h2><p>يرشّح لك الفريق الطبي الخدمة ومدة الاشتراك المناسبة، ويبدأ الكادر في البيت.</p></div><div class="d-acts">' . $quiz('اطلب الرعاية') . $call() . '</div></div></section>';

echo $K['head']('dafa', '#c4522a', $K['fonts']('family=Readex+Pro:wght@400;500;600'));
?>
<body class="d p-<?= e($page) ?>">
<header class="d-top"><div class="d-wrap d-top-in">
  <a class="d-brand" href="<?= e($u('/')) ?>"><img src="/img/mark.png" alt="" width="42" height="36"><span><?= e(BRAND) ?></span></a>
  <nav class="d-nav" aria-label="القائمة الرئيسية"><?php foreach ($nav as [$h, $t]): ?><a href="<?= e($u($h)) ?>"<?= $cur === $h ? ' aria-current="page"' : '' ?>><?= e($t) ?></a><?php endforeach; ?></nav>
  <?= $quiz('اطلب الرعاية', 'd-btn d-sm d-top-cta') ?>
  <?= $K['menuBtn']('d-menu') ?>
</div></header>

<main>
<?php if ($home): ?>
<section class="d-hero"><div class="d-field"><div class="d-wrap d-hero-g">
  <div class="d-hero-t">
    <h1>يكبرون في بيتهم، ونحن معهم</h1>
    <p>ممرضون وممرضات وأطباء مرخّصون يتابعون أهلك في البيت، باشتراك من شهر حتى سنة، في جميع مناطق المملكة.</p>
    <div class="d-acts"><?= $quiz('اطلب الرعاية', 'd-btn d-ink') ?><?= $call('d-btn d-glass') ?></div>
  </div>
  <div class="d-comb" aria-hidden="true">
    <figure class="d-hex d-x1"><?= $pic('courtyard', '', '', false, '(max-width:860px) 60vw, 26vw') ?></figure>
    <figure class="d-hex d-x2"><?= $pic('child', '', '', true, '(max-width:860px) 40vw, 18vw') ?></figure>
    <figure class="d-hex d-x3"><?= $pic('physio', '', '', true, '(max-width:860px) 40vw, 18vw') ?></figure>
  </div>
</div></div></section>

<section class="d-sec d-intro"><div class="d-wrap">
  <h2 class="d-h2 d-c">رعاية على مقاس الحالة</h2>
  <p class="d-c d-intro-p">نقيّم حالة المريض أول، ثم نتفق مع الأسرة على الخدمة والكادر ومدة الاشتراك. ونفس الفريق يتابع الحالة لين آخر يوم.</p>
  <div class="d-figs">
    <div><b><bdi dir="ltr"><?= $staff ?>+</bdi></b><span>كادر صحي مرخّص</span></div>
    <div><b>24/7</b><span>متابعة بالاتصال أو واتساب</span></div>
    <div><b><?= $items ?></b><span>خدمة في ستة أقسام</span></div>
    <div><b><bdi dir="ltr">1–12</bdi></b><span>شهرًا مدة الاشتراك</span></div>
  </div>
</div></section>

<section class="d-sec"><div class="d-wrap d-split">
  <figure class="d-hex d-split-im"><?= $pic('grandma', 'ممرضة من مركز أفنان مع سيدة مسنّة وابنتها', '', true, '(max-width:860px) 80vw, 40vw') ?></figure>
  <div>
    <h2 class="d-h2">الرعاية المقيمة: أحد جنب المريض طول اليوم</h2>
    <p>ممرض أو ممرضة حسب تفضيلكم، يتابع الأدوية والمؤشرات، ويساعد المريض في يومه، ويطمّن الأسرة بتقارير منتظمة.</p>
    <ul class="d-ticks"><li><?= $tick ?>متابعة الأدوية في مواعيدها</li><li><?= $tick ?>قياس المؤشرات الحيوية</li><li><?= $tick ?>مساعدة في الحركة والنظافة والوجبات</li><li><?= $tick ?>تقارير دورية للأسرة</li></ul>
    <?= $quiz('اطلب ممرضة مقيمة', 'd-btn', '') ?>
  </div>
</div></section>

<section class="d-sec d-sand"><div class="d-wrap">
  <div class="d-sh"><h2 class="d-h2">أقسام الرعاية</h2><a class="d-link" href="<?= e($u('/services')) ?>">كل الخدمات<?= $arrow ?></a></div>
  <div class="d-cards"><?php foreach ($sections as $s) { echo $card($s); } ?></div>
</div></section>

<section class="d-band"><div class="d-wrap d-band-g">
  <div><h2>نوصل لكم في 13 منطقة</h2><p>من مقرّنا في الرياض، نرتّب الكادر في مدينتكم أينما كنتم في المملكة.</p></div>
  <ul class="d-regions"><?php foreach ($regions as $r): ?><li><?= e($r) ?></li><?php endforeach; ?></ul>
</div></section>

<section class="d-sec"><div class="d-wrap">
  <h2 class="d-h2 d-c">من أول رسالة إلى أول يوم رعاية</h2>
  <ol class="d-steps"><?php foreach ($K['steps'] as $i => [$t, $p]): ?><li><span><?= $i + 1 ?></span><h3><?= e($t) ?></h3><p><?= e($p) ?></p></li><?php endforeach; ?></ol>
  <div class="d-plans"><?php foreach ($K['plans'] as $i => [$v, $t, $s, $p]): ?><div class="d-plan"><small><?= e($s) ?></small><h3><?= e($t) ?></h3><p><?= e($p) ?></p><?= $quiz('اختر ' . $t, 'd-btn ' . ($i ? '' : 'd-alt'), '', $v) ?></div><?php endforeach; ?></div>
</div></section>

<?= $faqBlock(array_slice($data['faq'], 0, 6)) ?>
<?= $close ?>

<?php elseif ($page === 'services'): ?>
<?= $head('خدماتنا', $K['lead']['services'] . ' في جميع مناطق المملكة.', [[null, 'خدماتنا']]) ?>
<section class="d-sec"><div class="d-wrap"><div class="d-cards"><?php foreach ($sections as $s) { echo $card($s); } ?></div></div></section>
<?= $close ?>

<?php elseif ($page === 'section'): ?>
<?= $head($sec['name'], $K['secLead']($sec), [['/services', 'خدماتنا'], [null, $sec['name']]], $secImg[$sec['key']] ?? 'plan') ?>
<section class="d-sec"><div class="d-wrap d-svc-l">
  <div>
  <?php foreach ($sec['items'] as $it): ?>
    <article class="d-item"><h2><?= e($it['title']) ?></h2><p><?= e($it['description']) ?></p>
      <?php if (!empty($it['includes'])): ?><h3>تشمل</h3><ul class="d-ticks"><?php foreach ($it['includes'] as $x): ?><li><?= $tick ?><?= e($x) ?></li><?php endforeach; ?></ul><?php endif; ?>
      <?php if (!empty($it['suitable_for'])): ?><h3>تناسب</h3><p class="d-for"><?= e(implode('، ', $it['suitable_for'])) ?></p><?php endif; ?>
    </article>
  <?php endforeach; ?>
  </div>
  <aside class="d-side"><div class="d-side-c"><h2><?= e($sec['name']) ?></h2><p>باشتراك من شهر حتى سنة، مع خطة رعاية وتقارير دورية للأسرة.</p><?= $quiz('اطلب الخدمة', 'd-btn d-ink', $sec['name']) ?><?= $call('d-btn d-glass') ?></div></aside>
</div></section>
<section class="d-sec d-sand"><div class="d-wrap"><div class="d-sh"><h2 class="d-h2">أقسام أخرى</h2></div><div class="d-cards"><?php foreach ($sections as $s) { if ($s['slug'] !== $sec['slug']) echo $card($s); } ?></div></div></section>

<?php elseif ($page === 'about'): ?>
<?= $head('من نحن', $K['lead']['about'], [[null, 'من نحن']], 'plan') ?>
<section class="d-sec"><div class="d-wrap d-narrow d-prose"><?php foreach ($K['about'] as [$t, $p]): ?><h2><?= e($t) ?></h2><p><?= e($p) ?></p><?php endforeach; ?><h2>رؤية المملكة 2030</h2><p><?= e($K['vision']) ?></p></div></section>
<section class="d-band"><div class="d-wrap d-band-g"><div><h2>نوصل لكم في 13 منطقة</h2><p>من مقرّنا في الرياض، نرتّب الكادر في مدينتكم.</p></div><ul class="d-regions"><?php foreach ($regions as $r): ?><li><?= e($r) ?></li><?php endforeach; ?></ul></div></section>
<?= $close ?>

<?php elseif ($page === 'faq'): ?>
<?= $head('الأسئلة الشائعة', $K['lead']['faq'], [[null, 'الأسئلة الشائعة']]) ?>
<?= $faqBlock($data['faq']) ?>
<?= $close ?>

<?php elseif ($page === 'contact'): ?>
<?= $head('تواصل معنا', $K['lead']['contact'], [[null, 'تواصل معنا']]) ?>
<section class="d-sec"><div class="d-wrap d-ctc">
  <a class="d-cc" href="<?= e($wa) ?>" target="_blank" rel="noopener"><?= $I['wa'] ?><span>واتساب</span><b><bdi dir="ltr"><?= e($shown) ?></bdi></b><small>الأسرع للرد وترتيب الخدمة</small></a>
  <a class="d-cc" href="<?= e($tel) ?>"><?= $I['tel'] ?><span>اتصال</span><b><bdi dir="ltr"><?= e($shown) ?></bdi></b><small>على مدار الساعة</small></a>
  <div class="d-cc"><?= $I['pin'] ?><span>التغطية</span><b>جميع مناطق المملكة</b><small>المقر الرئيسي: الرياض</small></div>
</div></section>

<?php else: ?>
<?= $head('الصفحة غير موجودة', $K['lead']['notfound'], [[null, 'غير موجودة']]) ?>
<section class="d-sec"><div class="d-wrap"><a class="d-btn" href="<?= e($u('/')) ?>"><span>العودة للرئيسية</span><?= $arrow ?></a></div></section>
<?php endif; ?>
</main>

<footer class="d-foot"><div class="d-wrap">
  <div class="d-foot-g">
    <div><a class="d-brand" href="<?= e($u('/')) ?>"><img src="/img/mark.png" alt="" width="42" height="36" loading="lazy"><span><?= e(BRAND) ?></span></a><p>رعاية صحية منزلية باشتراك من شهر حتى سنة، بكوادر مرخّصة في جميع مناطق المملكة العربية السعودية.</p></div>
    <nav aria-label="الأقسام"><h3>الأقسام</h3><?php foreach ($sections as $s): ?><a href="<?= e($u('/services/' . $s['slug'])) ?>"><?= e($s['name']) ?></a><?php endforeach; ?></nav>
    <nav aria-label="الموقع"><h3>الموقع</h3><?php foreach ($nav as [$h, $t]): ?><a href="<?= e($u($h)) ?>"><?= e($t) ?></a><?php endforeach; ?></nav>
    <div><h3>تواصل</h3><a href="<?= e($wa) ?>" target="_blank" rel="noopener">واتساب</a><a href="<?= e($tel) ?>"><bdi dir="ltr"><?= e($shown) ?></bdi></a><?= $K['pay'] ?></div>
  </div>
  <p class="d-copy">© <?= date('Y') ?> <?= e(BRAND) ?> للخدمات الطبية المنزلية · الدفع خلال 24 ساعة بعد تقديم الخدمة</p>
</div></footer>
<?= $K['tail'] ?>
<script>(function(){var t=document.querySelector('.d-top');var f=function(){t&&t.classList.toggle('scrolled',scrollY>8)};addEventListener('scroll',f,{passive:true});f()})();</script>
</body>
</html>
