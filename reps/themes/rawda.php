<?php
/*
 * Theme «روضة» (care3) — editorial and hushed, the way a family talks about its elders at home.
 * Direction: Product = home medical care by subscription for Saudi families. Character = hushed, warm, attentive.
 * World = a family home in the evening: majlis cushions, a folded care sheet on the side table, lamp light.
 * Moments = the hero photo with the nurse's daily care sheet beside it, and the day timeline.
 * Signature = the ruled care-sheet card (lined paper, a time column, green ticks), reused for plans and the request form.
 * Ideas taken from editorial health brands (serif display, quiet feature row, two-ways-to-start membership cards,
 * "what you get" comparison), never their content. Same rules as every rep site: «مركز أفنان الفائقة» only,
 * rep's number and pixels only, WhatsApp text ends with the site code, no reviews or claims we can't back.
 */
if (!isset($rep, $data, $I)) { http_response_code(404); exit; }
require __DIR__ . '/_kit.php';

$img = '/img/flow/';
$secImg = ['nurse' => 'night', 'elder' => 'courtyard', 'med' => 'plan', 'kids' => 'newborn', 'rehab' => 'physio', 'lab' => 'lab'];
$pic = fn(string $n, string $alt = '', string $cls = '', bool $lazy = true, string $sizes = '(max-width:760px) 100vw, 50vw'): string =>
    '<img' . ($cls ? ' class="' . $cls . '"' : '') . ' src="' . $img . $n . '.webp" srcset="' . $img . $n . '-800.webp 800w, ' . $img . $n . '.webp 1366w" sizes="' . $sizes . '" width="1366" height="768" alt="' . e($alt) . '" decoding="async"' . ($lazy ? ' loading="lazy"' : ' fetchpriority="high"') . '>';
$arrow = '<svg class="r-dir" viewBox="0 0 24 24" aria-hidden="true"><path d="M19 12H5m6-6-6 6 6 6" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>';
$tick = '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="m5 12.5 4.5 4.5L19 7.5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>';
$quiz = fn(string $txt, string $cls = 'r-btn', string $svc = '', string $dur = ''): string =>
    '<a class="' . $cls . '" href="' . e($wa) . '" target="_blank" rel="noopener" data-quiz' . ($svc ? ' data-svc="' . e($svc) . '"' : '') . ($dur ? ' data-dur="' . e($dur) . '"' : '') . '><span>' . e($txt) . '</span>' . $arrow . '</a>';
$call = fn(string $cls = 'r-btn r-alt'): string => '<a class="' . $cls . '" href="' . e($tel) . '">' . $I['tel'] . '<bdi dir="ltr">' . e($shown) . '</bdi></a>';
$items = array_sum(array_map(fn($s) => count($s['items']), $sections));
$nItems = fn(array $s): string => count($s['items']) . ' ' . (count($s['items']) > 2 ? 'خدمات' : (count($s['items']) === 2 ? 'خدمتان' : 'خدمة'));
$home = $page === 'home';

$head = function (string $title, string $lead, array $trail, string $photo = '') use ($crumbs, $pic): string {
    return '<section class="r-phead"><div class="r-wrap r-phead-g' . ($photo ? ' has-img' : '') . '"><div>' . $crumbs($trail) . '<h1>' . e($title) . '</h1><p>' . e($lead) . '</p></div>'
        . ($photo ? '<figure class="r-phead-im">' . $pic($photo, '', '', false, '(max-width:860px) 100vw, 40vw') . '</figure>' : '') . '</div></section>';
};
$faqBlock = function (array $list) : string {
    $h = '<section class="r-sec"><div class="r-wrap r-faq-g"><div class="r-sh"><h2>أسئلة تتكرر علينا</h2><p>لو سؤالك مو هنا، راسلنا ونرد عليك.</p></div><div class="r-faq">';
    foreach ($list as $f) { $h .= '<details><summary>' . e($f['q']) . '<i aria-hidden="true"></i></summary><p>' . e($f['a']) . '</p></details>'; }
    return $h . '</div></div></section>';
};
$close = '<section class="r-close"><div class="r-wrap r-close-g"><h2>نرتّب الرعاية لأهلك، ونبقى معكم طول الاشتراك</h2><div class="r-acts">' . $quiz('اطلب الرعاية', 'r-btn r-light') . $call('r-btn r-line') . '</div></div></section>';
$secRow = fn(array $s, int $i): string => '<a class="r-srow" href="' . e($u('/services/' . $s['slug'])) . '"><span class="r-num">' . str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) . '</span>'
    . '<figure>' . $pic($secImg[$s['key']] ?? 'plan', '', '', true, '160px') . '</figure><span class="r-srow-t"><b>' . e($s['name']) . '</b><small>' . e($s['short']) . '</small></span>'
    . '<span class="r-srow-m">' . e($nItems($s)) . '</span>' . $arrow . '</a>';
$day = [
    ['8:00 ص', 'أدوية الصباح وقياس الضغط والسكر'],
    ['11:00 ص', 'تمارين خفيفة حسب خطة العلاج الطبيعي'],
    ['4:00 م', 'وقت مع العائلة، ومتابعة الأكل والسوائل'],
    ['9:00 م', 'أدوية المساء وتجهيز السرير'],
];

echo $K['head']('rawda', '#f7f4ee', $K['fonts']('family=IBM+Plex+Sans+Arabic:wght@400;500;600&family=Noto+Naskh+Arabic:wght@500;600'));
?>
<body class="r p-<?= e($page) ?>">
<p class="r-note"><span>اشتراك من شهر حتى سنة · جميع مناطق المملكة · على مدار الساعة</span></p>
<header class="r-top"><div class="r-wrap r-top-in">
  <a class="r-brand" href="<?= e($u('/')) ?>"><img src="/img/mark.png" alt="" width="40" height="35"><span><?= e(BRAND) ?></span></a>
  <nav class="r-nav" aria-label="القائمة الرئيسية"><?php foreach ($nav as [$h, $t]): ?><a href="<?= e($u($h)) ?>"<?= $cur === $h ? ' aria-current="page"' : '' ?>><?= e($t) ?></a><?php endforeach; ?></nav>
  <?= $quiz('اطلب الرعاية', 'r-btn r-sm r-top-cta') ?>
  <?= $K['menuBtn']('r-menu') ?>
</div></header>

<main>
<?php if ($home): ?>
<section class="r-hero"><div class="r-wrap r-hero-g">
  <div class="r-hero-t">
    <h1>رعاية طبية في البيت، لأهلك اللي ما ودّك يطلعون منه</h1>
    <p class="r-lead">تمريض، وطبيب، وعلاج طبيعي، وتحاليل في بيت المريض. نفس الكادر يتابع الحالة من أول يوم في الاشتراك لآخر يوم.</p>
    <div class="r-acts"><?= $quiz('اطلب الرعاية') ?><a class="r-btn r-alt" href="<?= e($u('/services')) ?>"><span>تصفّح الخدمات</span></a></div>
  </div>
  <div class="r-hero-art">
    <figure class="r-hero-im"><?= $pic('grandma', 'ممرضة من مركز أفنان مع سيدة مسنّة وابنتها في البيت', '', false, '(max-width:900px) 100vw, 52vw') ?></figure>
    <div class="r-sheet" aria-label="مثال لورقة المتابعة اليومية">
      <p class="r-sheet-h"><b>ورقة المتابعة</b><small>مثال من يوم رعاية</small></p>
      <ol><?php foreach ($day as [$t, $d]): ?><li><time><?= e($t) ?></time><span><?= e($d) ?></span><i><?= $tick ?></i></li><?php endforeach; ?></ol>
    </div>
  </div>
</div></section>

<section class="r-facts" aria-label="عن المركز"><div class="r-wrap r-facts-g">
  <div><b><bdi dir="ltr"><?= $staff ?>+</bdi></b><span>كادر صحي مرخّص</span></div>
  <div><b>24/7</b><span>متابعة بالاتصال أو واتساب</span></div>
  <div><b>13</b><span>منطقة في المملكة</span></div>
  <div><b><bdi dir="ltr">1–12</bdi></b><span>شهرًا مدة الاشتراك</span></div>
</div></section>

<section class="r-sec"><div class="r-wrap r-story">
  <figure><?= $pic('majlis', 'ممرضة تقيس نبض جدّ في مجلس بيته', '', true, '(max-width:860px) 100vw, 44vw') ?></figure>
  <div>
    <h2>الرعاية تصير جزء من يوم البيت، مو زيارة ونمشي</h2>
    <p>نشتغل بالاشتراك فقط، من شهر حتى سنة. هذا يخلّي للحالة فريق ثابت يعرف المريض وعاداته، وخطة متابعة واضحة تشوفها الأسرة.</p>
    <ul class="r-list"><?php foreach ($K['why'] as [, $h, $p]): ?><li><?= $tick ?><span><b><?= e($h) ?></b><?= e($p) ?></span></li><?php endforeach; ?></ul>
  </div>
</div></section>

<section class="r-sec r-raised"><div class="r-wrap">
  <div class="r-sh r-sh-row"><div><h2>أقسام الرعاية</h2><p><?= $items ?> خدمة في ستة أقسام، كلها في بيت المريض.</p></div><a class="r-link" href="<?= e($u('/services')) ?>">كل الخدمات<?= $arrow ?></a></div>
  <div class="r-srows"><?php foreach ($sections as $i => $s) { echo $secRow($s, $i); } ?></div>
</div></section>

<section class="r-sec r-deep"><div class="r-wrap">
  <div class="r-sh"><h2>طريقتين تبدأ فيها</h2><p>نفس الخدمة ونفس الفريق، والفرق في مدة الاشتراك.</p></div>
  <div class="r-tbl-w"><table class="r-tbl">
    <thead><tr><th scope="col"><span class="r-vh">البند</span></th><?php foreach ($K['plans'] as [$v, $t]): ?><th scope="col"><?= e($t) ?></th><?php endforeach; ?></tr></thead>
    <tbody>
      <tr><th scope="row">المدة</th><?php foreach ($K['plans'] as [, , $sub]): ?><td><?= e($sub) ?></td><?php endforeach; ?></tr>
      <tr><th scope="row">يناسب</th><?php foreach ($K['plans'] as [, , , $p]): ?><td><?= e($p) ?></td><?php endforeach; ?></tr>
      <tr><th scope="row">الفريق</th><td><?= $tick ?>نفس الكادر طول المدة</td><td><?= $tick ?>نفس الكادر طول السنة</td></tr>
      <tr><th scope="row">الدفع</th><td>خلال 24 ساعة بعد تقديم الخدمة</td><td>خلال 24 ساعة بعد تقديم الخدمة</td></tr>
      <tr class="r-tbl-cta"><th scope="row"><span class="r-vh">اطلب</span></th><?php foreach ($K['plans'] as $i => [$v, $t]): ?><td><?= $quiz('اختر ' . $t, 'r-btn ' . ($i ? 'r-light' : 'r-line'), '', $v) ?></td><?php endforeach; ?></tr>
    </tbody>
  </table></div>
</div></section>

<section class="r-sec"><div class="r-wrap">
  <div class="r-sh"><h2>كيف نبدأ</h2></div>
  <ol class="r-steps"><?php foreach ($K['steps'] as $i => [$t, $p]): ?><li><span><?= $i + 1 ?></span><h3><?= e($t) ?></h3><p><?= e($p) ?></p></li><?php endforeach; ?></ol>
</div></section>

<?= $faqBlock(array_slice($data['faq'], 0, 6)) ?>
<?= $close ?>

<?php elseif ($page === 'services'): ?>
<?= $head('خدماتنا', $K['lead']['services'] . ' في جميع مناطق المملكة.', [[null, 'خدماتنا']]) ?>
<section class="r-sec"><div class="r-wrap"><div class="r-srows"><?php foreach ($sections as $i => $s) { echo $secRow($s, $i); } ?></div></div></section>
<?= $close ?>

<?php elseif ($page === 'section'): ?>
<?= $head($sec['name'], $K['secLead']($sec), [['/services', 'خدماتنا'], [null, $sec['name']]], $secImg[$sec['key']] ?? 'plan') ?>
<section class="r-sec"><div class="r-wrap r-svc-l">
  <div class="r-svc-main">
  <?php foreach ($sec['items'] as $it): ?>
    <article class="r-item"><h2><?= e($it['title']) ?></h2><p><?= e($it['description']) ?></p>
      <?php if (!empty($it['includes'])): ?><h3>تشمل</h3><ul class="r-list r-list-sm"><?php foreach ($it['includes'] as $x): ?><li><?= $tick ?><span><?= e($x) ?></span></li><?php endforeach; ?></ul><?php endif; ?>
      <?php if (!empty($it['suitable_for'])): ?><h3>تناسب</h3><p class="r-for"><?= e(implode('، ', $it['suitable_for'])) ?></p><?php endif; ?>
    </article>
  <?php endforeach; ?>
  </div>
  <aside class="r-side"><div class="r-sheet r-sheet-flat"><p class="r-sheet-h"><b><?= e($sec['name']) ?></b><small><?= e($nItems($sec)) ?></small></p>
    <ol><?php foreach ($K['steps'] as [$t, $p]): ?><li><span><b><?= e($t) ?></b><?= e($p) ?></span></li><?php endforeach; ?></ol>
    <div class="r-side-b"><?= $quiz('اطلب الخدمة', 'r-btn', $sec['name']) ?><?= $call() ?></div></div></aside>
</div></section>
<section class="r-sec r-raised"><div class="r-wrap"><div class="r-sh"><h2>أقسام أخرى</h2></div><div class="r-srows"><?php foreach ($sections as $i => $s) { if ($s['slug'] !== $sec['slug']) echo $secRow($s, $i); } ?></div></div></section>

<?php elseif ($page === 'about'): ?>
<?= $head('من نحن', $K['lead']['about'], [[null, 'من نحن']], 'plan') ?>
<section class="r-sec"><div class="r-wrap r-prose">
  <?php foreach ($K['about'] as [$t, $p]): ?><h2><?= e($t) ?></h2><p><?= e($p) ?></p><?php endforeach; ?>
  <h2>رؤية المملكة 2030</h2><p><?= e($K['vision']) ?></p>
</div></section>
<?= $close ?>

<?php elseif ($page === 'faq'): ?>
<?= $head('الأسئلة الشائعة', $K['lead']['faq'], [[null, 'الأسئلة الشائعة']]) ?>
<?= $faqBlock($data['faq']) ?>
<?= $close ?>

<?php elseif ($page === 'contact'): ?>
<?= $head('تواصل معنا', $K['lead']['contact'], [[null, 'تواصل معنا']]) ?>
<section class="r-sec"><div class="r-wrap r-ctc">
  <a class="r-cc" href="<?= e($wa) ?>" target="_blank" rel="noopener"><?= $I['wa'] ?><span>واتساب</span><b><bdi dir="ltr"><?= e($shown) ?></bdi></b><small>الأسرع للرد وترتيب الخدمة</small></a>
  <a class="r-cc" href="<?= e($tel) ?>"><?= $I['tel'] ?><span>اتصال</span><b><bdi dir="ltr"><?= e($shown) ?></bdi></b><small>على مدار الساعة</small></a>
  <div class="r-cc"><?= $I['pin'] ?><span>التغطية</span><b>جميع مناطق المملكة</b><small>المقر الرئيسي: الرياض</small></div>
</div></section>

<?php else: ?>
<?= $head('الصفحة غير موجودة', $K['lead']['notfound'], [[null, 'غير موجودة']]) ?>
<section class="r-sec"><div class="r-wrap"><a class="r-btn" href="<?= e($u('/')) ?>"><span>العودة للرئيسية</span><?= $arrow ?></a></div></section>
<?php endif; ?>
</main>

<footer class="r-foot"><div class="r-wrap">
  <div class="r-foot-g">
    <div><a class="r-brand" href="<?= e($u('/')) ?>"><img src="/img/mark.png" alt="" width="40" height="35" loading="lazy"><span><?= e(BRAND) ?></span></a><p>رعاية صحية منزلية باشتراك من شهر حتى سنة، بكوادر مرخّصة في جميع مناطق المملكة العربية السعودية.</p></div>
    <nav aria-label="الأقسام"><h3>الأقسام</h3><?php foreach ($sections as $s): ?><a href="<?= e($u('/services/' . $s['slug'])) ?>"><?= e($s['name']) ?></a><?php endforeach; ?></nav>
    <nav aria-label="الموقع"><h3>الموقع</h3><?php foreach ($nav as [$h, $t]): ?><a href="<?= e($u($h)) ?>"><?= e($t) ?></a><?php endforeach; ?></nav>
    <div><h3>تواصل</h3><a href="<?= e($wa) ?>" target="_blank" rel="noopener">واتساب</a><a href="<?= e($tel) ?>"><bdi dir="ltr"><?= e($shown) ?></bdi></a><?= $K['pay'] ?></div>
  </div>
  <p class="r-copy">© <?= date('Y') ?> <?= e(BRAND) ?> للخدمات الطبية المنزلية · الدفع خلال 24 ساعة بعد تقديم الخدمة</p>
</div></footer>
<?= $K['tail'] ?>
<script>(function(){var t=document.querySelector('.r-top');var f=function(){t&&t.classList.toggle('scrolled',scrollY>8)};addEventListener('scroll',f,{passive:true});f()})();</script>
</body>
</html>
