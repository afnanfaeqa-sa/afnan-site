<?php
/*
 * Theme «مدار» — the afnanmedical.sa design moved onto a rep site (first used by care3).
 * Look: Riyadh-modern clinical — deep navy from the logo, logo green as accent, ice-white ground, a full-bleed
 * photo hero, a Sadu-woven band, a bento of the six sections and a "day with our nurse" timeline, using the
 * center's own Flow photos (reps/img/flow/*).
 * Same rules as every rep site: speaks only as «مركز أفنان الفائقة», rep's number only, rep's pixels only,
 * the WhatsApp text ends with the site code, and the texts come from data.json / _kit.php (no new claims).
 */
if (!isset($rep, $data, $I)) { http_response_code(404); exit; }
require __DIR__ . '/_kit.php';

$img = '/img/flow/';
$secImg = ['nurse' => 'night', 'elder' => 'courtyard', 'med' => 'plan', 'kids' => 'newborn', 'rehab' => 'physio', 'lab' => 'lab'];
$pic = fn(string $n, string $alt = '', string $cls = '', bool $lazy = true, string $sizes = '(max-width:760px) 100vw, 50vw'): string =>
    '<img' . ($cls ? ' class="' . $cls . '"' : '') . ' src="' . $img . $n . '.webp" srcset="' . $img . $n . '-800.webp 800w, ' . $img . $n . '.webp 1366w" sizes="' . $sizes . '" width="1366" height="768" alt="' . e($alt) . '" decoding="async"' . ($lazy ? ' loading="lazy"' : ' fetchpriority="high"') . '>';
$quiz = fn(string $txt, string $cls = 'btn wa', string $svc = ''): string =>
    '<a class="' . $cls . '" href="' . e($wa) . '" target="_blank" rel="noopener" data-quiz' . ($svc ? ' data-svc="' . e($svc) . '"' : '') . '>' . $I['wa'] . '<span>' . e($txt) . '</span></a>';
$call = fn(string $cls = 'btn ghost'): string => '<a class="' . $cls . '" href="' . e($tel) . '">' . $I['tel'] . '<bdi dir="ltr">' . e($shown) . '</bdi></a>';
$items = array_sum(array_map(fn($s) => count($s['items']), $sections));
$bySec = []; foreach ($sections as $s) { $bySec[$s['key']] = $s; }
$secUrl = fn(string $k): string => isset($bySec[$k]) ? $u('/services/' . $bySec[$k]['slug']) : $u('/services');
$nItems = fn(array $s): string => count($s['items']) . ' ' . (count($s['items']) > 2 ? 'خدمات' : (count($s['items']) === 2 ? 'خدمتان' : 'خدمة'));
$home = $page === 'home';

$hero = function (string $title, string $lead, array $trail, string $photo = '') use ($crumbs, $pic): string {
    $im = $photo ? '<div class="ph-img">' . $pic($photo, '', '', false, '(max-width:760px) 100vw, 45vw') . '</div>' : '';
    return '<section class="pghero' . ($photo ? ' has-img' : '') . '"><div class="wrap pghero-g"><div class="pghero-t">' . $crumbs($trail) . '<h1>' . e($title) . '</h1><p class="lead">' . e($lead) . '</p></div>' . $im . '</div></section>';
};
$cta = '<section class="cta"><div class="wrap"><div class="cta-g rv"><div><h2>جاهزين نرتّب الرعاية لأهلك</h2><p>اشتراك من شهر حتى سنة · كوادر مرخّصة · جميع مناطق المملكة</p></div><div class="cta-b">' . $quiz('اطلب الرعاية الآن') . $call() . '</div></div></div></section>';
$faqBlock = function (array $list) : string {
    $h = '<section class="sec alt" id="faq"><div class="wrap faq-g"><div class="sh rv"><span class="k">أسئلة شائعة</span><h2>أسئلة تتكرر علينا</h2><p>لو سؤالك مو هنا، راسلنا ونرد عليك.</p></div><div class="faq">';
    foreach ($list as $f) { $h .= '<details class="qa rv"><summary>' . e($f['q']) . '</summary><p>' . e($f['a']) . '</p></details>'; }
    return $h . '</div></div></section>';
};
$secCard = fn(array $s): string => '<a class="scard rv" href="' . e($u('/services/' . $s['slug'])) . '"><div class="im">' . $pic($secImg[$s['key']] ?? 'plan', $s['name'], '', true, '(max-width:760px) 100vw, 33vw') . '</div>'
    . '<div class="bd"><span class="tg">' . $nItems($s) . '</span><h3>' . e($s['name']) . '</h3><p>' . e($s['short']) . '</p><span class="more"><i aria-hidden="true">←</i>تفاصيل القسم</span></div></a>';

$programs = [
    ['رعاية كبار السن', 'ممرضة مقيمة، ومرافقة يومية، ومتابعة الأدوية والمؤشرات.', 'شهري أو سنوي', 'elder'],
    ['التأهيل الحركي', 'جلسات علاج طبيعي متتابعة وتمارين منزلية وتقييم دوري للتقدم.', 'من شهر', 'rehab'],
    ['ما بعد الجراحة', 'عناية منتظمة بالجرح ومراقبة المؤشرات وتقارير دورية للأسرة.', 'من شهر', 'nurse'],
    ['الأمراض المزمنة', 'قياسات دورية وتحاليل منزلية وإرشاد لمرضى السكري والضغط.', 'من شهر', 'med'],
];
$day = [
    ['الصباح', 'بداية اليوم بهدوء', 'قياس الضغط والسكر، ثم أدوية الصباح في وقتها، ومساعدة في النظافة الشخصية والإفطار.', 'glucose'],
    ['الظهر', 'حركة ونشاط', 'تمارين خفيفة حسب خطة العلاج الطبيعي، ومشي آمن داخل البيت أو في الحوش.', 'courtyard'],
    ['العصر', 'مع العائلة', 'وقت مع الأهل، ومتابعة للأكل والسوائل، وتسجيل المؤشرات في تقرير اليوم.', 'majlis'],
    ['الليل', 'نوم مطمئن', 'أدوية المساء، وتجهيز السرير، ومتابعة هادئة طول الليل للحالات اللي تحتاج.', 'night'],
];

echo $K['head']('madar', '#0d2350', $K['fonts']('family=Alexandria:wght@300;400;500;600;700;800'));
?>
<body class="<?= $home ? 'home' : 'inner' ?> p-<?= e($page) ?>">
<header class="hdr"><div class="wrap hdr-in">
  <a class="brand" href="<?= e($u('/')) ?>"><img src="/img/mark.png" alt="" width="44" height="38"><span><b><?= e(BRAND) ?></b><small>للخدمات الطبية المنزلية</small></span></a>
  <nav class="nav" aria-label="القائمة الرئيسية"><?php foreach ($nav as [$h, $t]): ?><a href="<?= e($u($h)) ?>"<?= $cur === $h ? ' aria-current="page"' : '' ?>><?= e($t) ?></a><?php endforeach; ?></nav>
  <?= $quiz('اطلب الرعاية', 'btn wa hdr-wa') ?>
  <?= $K['menuBtn']('menu-btn') ?>
</div></header>

<main id="main">
<?php if ($home): ?>
<section class="hero"><?= $pic('grandma', 'ممرضة من مركز أفنان مع سيدة مسنّة وابنتها في غرفة النوم', '', false, '100vw') ?>
  <div class="wrap"><div class="hero-t"><span class="pill"><i></i>متاحون الآن · على مدار الساعة</span>
    <h1>رعاية طبية وتمريضية <span>تجيكم لين البيت</span></h1>
    <p class="lead">طبيب، وتمريض، ورعاية مقيمة، وعلاج طبيعي، وتحاليل، كلها في منزلك باشتراك من شهر حتى سنة، وفي جميع مناطق المملكة.</p>
    <div class="acts"><?= $quiz('اطلب الرعاية الآن') ?><a class="btn ghost" href="<?= e($u('/services')) ?>">كل الخدمات</a></div></div>
    <div class="finder"><div><b><bdi dir="ltr"><span data-count="<?= $staff ?>"><?= $staff ?></span>+</bdi></b><span>كادر صحي مرخّص</span></div><div><b data-count="13">13</b><span>منطقة نغطيها</span></div><div><b>24/7</b><span>على مدار الساعة</span></div><div><b data-count="<?= $items ?>"><?= $items ?></b><span>خدمة منزلية</span></div></div>
  </div>
</section>
<div class="ribbon" aria-hidden="true"><div class="track"><?php for ($k = 0; $k < 2; $k++): foreach ($sections as $s): foreach ($s['items'] as $it): ?><span><?= e($it['title']) ?></span><?php endforeach; endforeach; endfor; ?></div></div>

<section class="sec"><div class="wrap">
  <div class="sh-row"><div class="sh rv"><span class="k">أقسام الرعاية</span><h2>ستة أقسام، وفريق واحد يتابع حالتك</h2><p>اختر القسم الأقرب لاحتياجك، ونرتّب لك الخدمة والكادر المناسب.</p></div><a class="btn ghost rv" href="<?= e($u('/services')) ?>">كل الخدمات</a></div>
  <div class="bento"><?php foreach ($sections as $i => $s): $cls = $i === 0 ? 'b1' : (in_array($i, [3, 5], true) ? 'b2' : ''); ?>
    <a class="bx <?= $cls ?> rv" href="<?= e($u('/services/' . $s['slug'])) ?>"><?= $pic($secImg[$s['key']] ?? 'plan', '', '', true, '(max-width:560px) 100vw, 50vw') ?><span class="n"><?= e($nItems($s)) ?></span><span class="ar" aria-hidden="true">←</span><h3><?= e($s['name']) ?></h3><p><?= e($s['short']) ?></p></a>
  <?php endforeach; ?></div>
</div></section>
<div class="sadu" aria-hidden="true"></div>

<section class="sec alt"><div class="wrap day">
  <div class="ph rv" aria-hidden="true"><?php foreach ($day as [, $h, , $im]) { echo $pic($im, '', '', true, '(max-width:860px) 100vw, 45vw'); } ?></div>
  <div><div class="sh rv"><span class="k">الرعاية المقيمة</span><h2>كيف يمر يوم المريض مع ممرضتنا</h2><p>الرعاية المقيمة تعني إن فيه شخص مدرّب جنب المريض طول اليوم، بخطة واضحة وتقارير للأسرة.</p></div>
    <ol class="tl"><?php foreach ($day as [$t, $h, $p]): ?><li><time><?= e($t) ?></time><h3><?= e($h) ?></h3><p><?= e($p) ?></p></li><?php endforeach; ?></ol>
    <?= $quiz('اطلب ممرضة مقيمة', 'btn wa', $bySec['nurse']['name'] ?? '') ?></div>
</div></section>

<section class="sec"><div class="wrap">
  <div class="sh rv"><span class="k">برامج الرعاية</span><h2>باقات لحالات تحتاج وقتًا أطول</h2><p>برامج منظّمة باشتراك من شهر واحد حتى سنة كاملة.</p></div>
  <div class="progs"><?php foreach ($programs as [$t, $p, $d, $k]): ?><a class="prog rv" href="<?= e($secUrl($k)) ?>"><span class="d"><?= e($d) ?></span><h3><?= e($t) ?></h3><p><?= e($p) ?></p></a><?php endforeach; ?></div>
</div></section>

<section class="sec alt"><div class="wrap">
  <div class="sh rv"><span class="k">ليش أفنان</span><h2>رعاية ثابتة، وفريق تعرفه</h2><p>خدماتنا باشتراك فقط، حتى يكون للحالة فريق ثابت وخطة متابعة واضحة.</p></div>
  <div class="parts rv"><?php foreach ($K['why'] as [$ic, $h, $p]): ?><div class="part"><span class="ic"><?= $I[$ic] ?? '' ?></span><h3><?= e($h) ?></h3><p><?= e($p) ?></p></div><?php endforeach; ?></div>
  <div class="plans rv"><?php foreach ($K['plans'] as [$v, $t, $s, $p]): ?><div class="plan"><span class="d"><?= e($s) ?></span><h3><?= e($t) ?></h3><p><?= e($p) ?></p><?= str_replace(' data-quiz', ' data-quiz data-dur="' . e($v) . '"', $quiz('اختر ' . $t, 'btn ghost')) ?></div><?php endforeach; ?></div>
</div></section>

<?= $faqBlock(array_slice($data['faq'], 0, 6)) ?>
<?= $cta ?>

<?php elseif ($page === 'services'): ?>
<?= $hero('خدماتنا', $K['lead']['services'] . ' في جميع مناطق المملكة.', [[null, 'خدماتنا']]) ?>
<section class="sec"><div class="wrap"><div class="sgrid"><?php foreach ($sections as $s) { echo $secCard($s); } ?></div></div></section>
<?= $cta ?>

<?php elseif ($page === 'section'): ?>
<?= $hero($sec['name'], $K['secLead']($sec), [['/services', 'خدماتنا'], [null, $sec['name']]], $secImg[$sec['key']] ?? 'plan') ?>
<section class="sec"><div class="wrap svc-l">
  <div class="svc-main">
  <?php foreach ($sec['items'] as $it): ?>
    <article class="blk rv"><h2><?= e($it['title']) ?></h2><p class="desc"><?= e($it['description']) ?></p>
      <?php if (!empty($it['includes'])): ?><h3>تشمل</h3><ul class="ticks"><?php foreach ($it['includes'] as $x): ?><li><?= e($x) ?></li><?php endforeach; ?></ul><?php endif; ?>
      <?php if (!empty($it['suitable_for'])): ?><h3>تناسب</h3><p class="for"><?= e(implode('، ', $it['suitable_for'])) ?></p><?php endif; ?>
    </article>
  <?php endforeach; ?>
    <div class="blk rv"><h2>كيف تبدأ</h2><ol class="steps-mini"><?php foreach ($K['steps'] as [$t, $p]): ?><li><b><?= e($t) ?></b><?= e($p) ?></li><?php endforeach; ?></ol></div>
  </div>
  <aside class="svc-side rv"><div class="side-card"><span class="tg"><?= e($sec['name']) ?></span><h3>اطلب الخدمة</h3><p>باشتراك من شهر حتى سنة، مع خطة رعاية وتقارير دورية للأسرة.</p>
    <?= $quiz('راسلنا على واتساب', 'btn wa', $sec['name']) ?><?= $call() ?></div></aside>
</div></section>
<section class="sec alt"><div class="wrap"><div class="sh rv"><h2>أقسام أخرى</h2></div><div class="sgrid"><?php foreach ($sections as $s) { if ($s['slug'] !== $sec['slug']) echo $secCard($s); } ?></div></div></section>
<?= $cta ?>

<?php elseif ($page === 'about'): ?>
<?= $hero('من نحن', $K['lead']['about'], [[null, 'من نحن']], 'plan') ?>
<section class="sec"><div class="wrap art-l">
  <article class="prose rv"><?php foreach ($K['about'] as [$t, $p]): ?><h2><?= e($t) ?></h2><p><?= e($p) ?></p><?php endforeach; ?>
    <h2>رؤية المملكة 2030</h2><p><?= e($K['vision']) ?></p>
    <h2>أقسام الخدمة</h2><ul><?php foreach ($sections as $s): ?><li><?= e($s['name']) ?>: <?= e($s['short']) ?></li><?php endforeach; ?></ul>
  </article>
  <aside class="svc-side rv"><div class="side-card"><span class="tg">تواصل</span><h3>نخدمكم على مدار الساعة</h3><p>في جميع مناطق المملكة العربية السعودية.</p><?= $quiz('راسلنا على واتساب') ?><?= $call() ?></div></aside>
</div></section>
<?= $cta ?>

<?php elseif ($page === 'faq'): ?>
<?= $hero('الأسئلة الشائعة', $K['lead']['faq'], [[null, 'الأسئلة الشائعة']]) ?>
<?= $faqBlock($data['faq']) ?>
<?= $cta ?>

<?php elseif ($page === 'contact'): ?>
<?= $hero('تواصل معنا', $K['lead']['contact'], [[null, 'تواصل معنا']]) ?>
<section class="sec"><div class="wrap ctc">
  <a class="ccard rv" href="<?= e($wa) ?>" target="_blank" rel="noopener"><span class="ic"><?= $I['wa'] ?></span><span class="k">واتساب</span><b><bdi dir="ltr"><?= e($shown) ?></bdi></b><span class="s">الأسرع للرد وترتيب الخدمة</span></a>
  <a class="ccard rv" href="<?= e($tel) ?>"><span class="ic"><?= $I['tel'] ?></span><span class="k">اتصال مباشر</span><b><bdi dir="ltr"><?= e($shown) ?></bdi></b><span class="s">على مدار الساعة</span></a>
  <div class="ccard rv"><span class="ic"><?= $I['pin'] ?></span><span class="k">التغطية</span><b>جميع مناطق المملكة</b><span class="s">المقر الرئيسي: الرياض</span></div>
</div></section>
<?= $faqBlock(array_slice($data['faq'], 0, 4)) ?>

<?php else: ?>
<?= $hero('الصفحة غير موجودة', $K['lead']['notfound'], [[null, 'غير موجودة']]) ?>
<section class="sec"><div class="wrap"><a class="btn wa" href="<?= e($u('/')) ?>">العودة للرئيسية</a></div></section>
<?php endif; ?>
</main>

<footer class="ftr"><div class="sadu" aria-hidden="true"></div><div class="wrap">
  <div class="ftr-top"><h2>رعاية طبية وتمريضية في بيتك، على مدار الساعة</h2><?= $quiz('اطلب الرعاية') ?></div>
  <div class="ftr-g">
    <div class="about"><a class="brand" href="<?= e($u('/')) ?>"><img src="/img/mark.png" alt="" width="44" height="38" loading="lazy"><span><b><?= e(BRAND) ?></b><small>للخدمات الطبية المنزلية</small></span></a><p>رعاية صحية منزلية باشتراك من شهر حتى سنة، بكوادر مرخّصة في جميع مناطق المملكة العربية السعودية.</p></div>
    <div><h4>الأقسام</h4><ul><?php foreach ($sections as $s): ?><li><a href="<?= e($u('/services/' . $s['slug'])) ?>"><?= e($s['name']) ?></a></li><?php endforeach; ?></ul></div>
    <div><h4>المركز</h4><ul><?php foreach ($nav as [$h, $t]): ?><li><a href="<?= e($u($h)) ?>"><?= e($t) ?></a></li><?php endforeach; ?></ul></div>
    <div><h4>تواصل</h4><ul><li><a href="<?= e($wa) ?>" target="_blank" rel="noopener">واتساب: <bdi dir="ltr"><?= e($shown) ?></bdi></a></li><li><a href="<?= e($tel) ?>">اتصال: <bdi dir="ltr"><?= e($shown) ?></bdi></a></li></ul><?= $K['pay'] ?><p class="paynote">الدفع خلال 24 ساعة بعد تقديم الخدمة</p></div>
  </div>
  <div class="ftr-b"><span>© <?= date('Y') ?> <?= e(BRAND) ?> للخدمات الطبية المنزلية</span><span>جميع مناطق المملكة العربية السعودية</span></div>
</div></footer>

<?= $K['tail'] ?>
<script>(function(){var d=document,RM=matchMedia('(prefers-reduced-motion: reduce)').matches;
requestAnimationFrame(function(){requestAnimationFrame(function(){d.body.classList.add('ready')})});
var h=d.querySelector('.hdr');var sc=function(){h&&h.classList.toggle('scrolled',scrollY>12)};addEventListener('scroll',sc,{passive:true});sc();
var cnt=function(e){var to=+e.dataset.count;if(RM){e.textContent=to;return}var t0=performance.now();var f=function(t){var k=Math.min(1,(t-t0)/1400);e.textContent=Math.round(to*(1-Math.pow(1-k,3)));if(k<1)requestAnimationFrame(f)};requestAnimationFrame(f)};
var cs=[].slice.call(d.querySelectorAll('[data-count]'));if('IntersectionObserver' in window&&!RM){var co=new IntersectionObserver(function(es){es.forEach(function(x){if(x.isIntersecting){cnt(x.target);co.unobserve(x.target)}})},{threshold:.5});cs.forEach(function(e){co.observe(e)})}
var ims=[].slice.call(d.querySelectorAll('.day .ph img')),lis=[].slice.call(d.querySelectorAll('.tl li'));if(lis.length){var set=function(i){lis.forEach(function(l,j){l.classList.toggle('on',j<=i)});ims.forEach(function(m,j){m.classList.toggle('on',j===i)})};set(0);
if('IntersectionObserver' in window){var io=new IntersectionObserver(function(es){es.forEach(function(x){if(x.isIntersecting)set(lis.indexOf(x.target))})},{rootMargin:'-45% 0px -45% 0px'});lis.forEach(function(l){io.observe(l)})}}
})();</script>
</body>
</html>
