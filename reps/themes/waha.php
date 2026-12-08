<?php
/*
 * Theme «واحة» — the afnanhealth.sa design moved onto a rep site (first used by care2).
 * Look: warm Najdi daylight — sand ground, palm green, terracotta, pointed-arch photo frames, triangle frieze,
 * and the center's own Flow photos (staff in scrubs with the Afnan mark embroidered on the chest, reps/img/flow/*).
 * Same rules as every rep site: speaks only as «مركز أفنان الفائقة», rep's number only, rep's pixels only,
 * the WhatsApp text ends with the site code, and the texts come from data.json / _kit.php (no new claims).
 */
if (!isset($rep, $data, $I)) { http_response_code(404); exit; }
require __DIR__ . '/_kit.php';

$img = '/img/flow/';
$secImg = ['nurse' => 'night', 'elder' => 'courtyard', 'med' => 'plan', 'kids' => 'child', 'rehab' => 'physio', 'lab' => 'lab'];
$pic = fn(string $n, string $alt = '', string $cls = '', bool $lazy = true, string $sizes = '(max-width:760px) 100vw, 50vw'): string =>
    '<img' . ($cls ? ' class="' . $cls . '"' : '') . ' src="' . $img . $n . '.webp" srcset="' . $img . $n . '-800.webp 800w, ' . $img . $n . '.webp 1366w" sizes="' . $sizes . '" width="1366" height="768" alt="' . e($alt) . '" decoding="async"' . ($lazy ? ' loading="lazy"' : ' fetchpriority="high"') . '>';
$quiz = fn(string $txt, string $cls = 'btn wa', string $svc = ''): string =>
    '<a class="' . $cls . '" href="' . e($wa) . '" target="_blank" rel="noopener" data-quiz' . ($svc ? ' data-svc="' . e($svc) . '"' : '') . '>' . $I['wa'] . '<span>' . e($txt) . '</span></a>';
$call = fn(string $cls = 'btn ghost'): string => '<a class="' . $cls . '" href="' . e($tel) . '">' . $I['tel'] . '<bdi dir="ltr">' . e($shown) . '</bdi></a>';
$items = array_sum(array_map(fn($s) => count($s['items']), $sections));
$bySec = []; foreach ($sections as $s) { $bySec[$s['key']] = $s; }
$secUrl = fn(string $k): string => isset($bySec[$k]) ? $u('/services/' . $bySec[$k]['slug']) : $u('/services');

$hero = function (string $title, string $lead, array $trail, string $photo = '') use ($crumbs, $pic): string {
    $im = $photo ? '<div class="ph-img">' . $pic($photo, '', '', false, '(max-width:760px) 100vw, 45vw') . '</div>' : '';
    return '<section class="pghero' . ($photo ? ' has-img' : '') . '"><div class="wrap pghero-g"><div class="pghero-t">' . $crumbs($trail) . '<h1>' . e($title) . '</h1><p class="lead">' . e($lead) . '</p></div>' . $im . '</div></section>';
};
$cta = '<section class="cta"><div class="wrap cta-g rv"><div><h2>جاهزين نرتّب الرعاية لأهلك</h2><p>اشتراك من شهر حتى سنة · كوادر مرخّصة · جميع مناطق المملكة</p></div><div class="cta-b">' . $quiz('اطلب الرعاية على واتساب') . $call() . '</div></div></section>';
$faqBlock = function (array $list) use ($I): string {
    $h = '<section class="sec alt" id="faq"><div class="wrap faq-g"><div class="sh rv"><span class="k">أسئلة شائعة</span><h2>أسئلة تتكرر علينا</h2><p>لو سؤالك مو هنا، راسلنا ونرد عليك.</p></div><div class="faq">';
    foreach ($list as $f) { $h .= '<details class="qa rv"><summary>' . e($f['q']) . '</summary><p>' . e($f['a']) . '</p></details>'; }
    return $h . '</div></div></section>';
};
$secCard = fn(array $s): string => '<a class="scard rv" href="' . e($u('/services/' . $s['slug'])) . '"><div class="im">' . $pic($secImg[$s['key']] ?? 'plan', $s['name'], '', true, '(max-width:760px) 100vw, 33vw') . '</div>'
    . '<div class="bd"><span class="tg">' . count($s['items']) . ' ' . (count($s['items']) > 2 ? 'خدمات' : (count($s['items']) === 2 ? 'خدمتان' : 'خدمة')) . '</span><h3>' . e($s['name']) . '</h3><p>' . e($s['short']) . '</p><span class="more">تفاصيل القسم<i aria-hidden="true">←</i></span></div></a>';

$programs = [
    ['رعاية كبار السن', 'ممرضة مقيمة، ومرافقة يومية، ومتابعة الأدوية والمؤشرات.', 'شهري أو سنوي', 'elder'],
    ['التأهيل الحركي', 'جلسات علاج طبيعي متتابعة وتمارين منزلية وتقييم دوري للتقدم.', 'من شهر', 'rehab'],
    ['ما بعد الجراحة', 'عناية منتظمة بالجرح ومراقبة المؤشرات وتقارير دورية للأسرة.', 'من شهر', 'nurse'],
    ['الأمراض المزمنة', 'قياسات دورية وتحاليل منزلية وإرشاد لمرضى السكري والضغط.', 'من شهر', 'med'],
];

echo $K['head']('waha', '#0f4a32', $K['fonts']('family=IBM+Plex+Sans+Arabic:wght@300;400;500;600;700&family=Noto+Kufi+Arabic:wght@500;700;800'));
?>
<body class="w p-<?= e($page) ?>">
<header class="hdr"><div class="wrap hdr-in">
  <a class="brand" href="<?= e($u('/')) ?>"><img src="/img/mark.png" alt="" width="46" height="40"><span><b><?= e(BRAND) ?></b><small>للخدمات الطبية المنزلية</small></span></a>
  <nav class="nav" aria-label="القائمة الرئيسية"><?php foreach ($nav as [$h, $t]): ?><a href="<?= e($u($h)) ?>"<?= $cur === $h ? ' aria-current="page"' : '' ?>><?= e($t) ?></a><?php endforeach; ?></nav>
  <?= $quiz('احجز الرعاية', 'btn wa hdr-wa') ?>
  <?= $K['menuBtn']('menu-btn') ?>
</div></header>

<main id="main">
<?php if ($page === 'home'): ?>
<section class="hero"><div class="wrap hero-g">
  <div class="hero-t"><span class="eyebrow">رعاية منزلية باشتراك · جميع مناطق المملكة</span>
    <h1><span class="ln"><span>ممرضة مقيمة لأهلك</span></span><span class="ln"><span><em>في بيتهم</em>، وبين أهلهم</span></span></h1>
    <p class="lead">ممرضون وممرضات مرخّصون يقيمون مع المريض أو يزورونه حسب خطته، باشتراك من شهر حتى سنة، مع تقارير دورية للأسرة.</p>
    <div class="acts"><?= $quiz('احجز عبر واتساب') ?><a class="btn ghost" href="<?= e($u('/services')) ?>">تصفّح الخدمات</a></div>
    <div class="trust"><span>كوادر مرخّصة</span><span>ممرض أو ممرضة حسب تفضيلكم</span><span>على مدار الساعة</span></div>
  </div>
  <div class="arches" aria-hidden="true"><div class="arch-ring"></div>
    <div class="arch a1"><?= $pic('courtyard', '', '', false, '(max-width:860px) 90vw, 45vw') ?></div>
    <div class="arch a2"><?= $pic('newborn', '', '', true, '(max-width:860px) 40vw, 20vw') ?></div>
    <div class="badge"><b><bdi dir="ltr"><span data-count="<?= $staff ?>"><?= $staff ?></span>+</bdi></b><span>كادر صحي<br>مرخّص</span></div>
  </div>
</div><div class="frieze" aria-hidden="true"></div></section>

<section class="stats" aria-label="أرقام المركز"><div class="wrap">
  <div><b><bdi dir="ltr"><span data-count="<?= $staff ?>"><?= $staff ?></span>+</bdi></b><span>كادر صحي مرخّص</span></div>
  <div><b data-count="13">13</b><span>منطقة نغطيها</span></div>
  <div><b>24/7</b><span>على مدار الساعة</span></div>
  <div><b data-count="<?= $items ?>"><?= $items ?></b><span>خدمة طبية منزلية</span></div>
</div></section>

<section class="sec" id="sections"><div class="wrap">
  <div class="sh rv"><span class="k">أقسام الرعاية</span><h2>رعاية تتكيّف مع كل مرحلة في حياة الأسرة</h2><p>من المولود في أسابيعه الأولى، إلى الوالدين في كبرهم. اختر القسم وشوف خدماته.</p></div>
  <div class="tabs" data-tabs>
    <div class="tablist" role="tablist" aria-label="أقسام الخدمة"><?php foreach ($sections as $s): ?><button type="button" role="tab" id="t-<?= e($s['key']) ?>" aria-controls="p-<?= e($s['key']) ?>"><i aria-hidden="true"></i><span><?= e($s['name']) ?><small><?= e($s['short']) ?></small></span></button><?php endforeach; ?></div>
    <div><?php foreach ($sections as $s): ?>
      <div class="panel" role="tabpanel" id="p-<?= e($s['key']) ?>" aria-labelledby="t-<?= e($s['key']) ?>">
        <div class="im"><?= $pic($secImg[$s['key']] ?? 'plan', $s['name'], '', true, '(max-width:900px) 100vw, 40vw') ?></div>
        <div class="pl"><h3><?= e($s['name']) ?></h3><p><?= e($K['secLead']($s)) ?></p>
          <ul><?php foreach ($s['items'] as $it): ?><li><a href="<?= e($u('/services/' . $s['slug'])) ?>"><?= e($it['title']) ?></a></li><?php endforeach; ?></ul>
        </div>
      </div>
    <?php endforeach; ?></div>
  </div>
</div></section>

<section class="sec alt"><div class="wrap feat">
  <div class="ph rv"><div class="arch"><?= $pic('night', 'ممرضة مقيمة تعدّل الغطاء لمسنّ في سريره مساءً', '', true, '(max-width:860px) 100vw, 45vw') ?></div></div>
  <div class="rv"><span class="eyebrow">الرعاية المقيمة</span><h2>ممرضة تعيش يوم المريض معه، من الصبح لين الليل</h2>
    <p>الرعاية المقيمة تعني إن فيه شخص مدرّب جنب المريض طول الوقت: يتابع الأدوية والمؤشرات، ويساعده في يومه، ويطمّن الأسرة بتقارير منتظمة.</p>
    <ul class="checks"><li>متابعة الأدوية في مواعيدها</li><li>قياس المؤشرات الحيوية يوميًا</li><li>مساعدة في الحركة والنظافة والوجبات</li><li>تقارير دورية للأسرة</li></ul>
    <?= $quiz('اطلب ممرضة مقيمة', 'btn wa', $bySec['nurse']['name'] ?? '') ?>
  </div>
</div></section>

<section class="sec"><div class="wrap">
  <div class="sh rv"><span class="k">كيف نبدأ</span><h2>من أول رسالة إلى أول يوم رعاية</h2></div>
  <div class="steps"><?php foreach ($K['steps'] as [$t, $p]): ?><div class="step rv"><h3><?= e($t) ?></h3><p><?= e($p) ?></p></div><?php endforeach; ?></div>
</div></section>

<section class="sec alt"><div class="wrap">
  <div class="sh rv"><span class="k">برامج الرعاية</span><h2>باقات لحالات تحتاج وقتًا أطول</h2><p>برامج منظّمة باشتراك من شهر واحد حتى سنة كاملة، مع تقارير دورية للأسرة.</p></div>
  <div class="progs"><?php foreach ($programs as [$t, $p, $d, $k]): ?><a class="prog rv" href="<?= e($secUrl($k)) ?>"><span class="d"><?= e($d) ?></span><h3><?= e($t) ?></h3><p><?= e($p) ?></p></a><?php endforeach; ?></div>
</div></section>

<section class="sec"><div class="wrap feat feat-r">
  <div class="rv"><span class="eyebrow">الاشتراك</span><h2>خطة رعاية، لا زيارة عابرة</h2>
    <p>خدماتنا باشتراك فقط، من شهر واحد حتى سنة كاملة، حتى يكون للحالة فريق ثابت وخطة متابعة واضحة.</p>
    <div class="plans"><?php foreach ($K['plans'] as [$v, $t, $s, $p]): ?><div class="plan"><b><?= e($t) ?></b><small><?= e($s) ?></small><p><?= e($p) ?></p></div><?php endforeach; ?></div>
    <?= $K['pay'] ?>
  </div>
  <div class="ph rv"><div class="arch"><?= $pic('grandma', 'ممرضة مع سيدة مسنّة وابنتها في البيت', '', true, '(max-width:860px) 100vw, 45vw') ?></div></div>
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

<footer class="ftr"><div class="frieze" aria-hidden="true"></div><div class="wrap"><div class="ftr-g">
  <div class="about"><a class="brand" href="<?= e($u('/')) ?>"><img src="/img/mark.png" alt="" width="46" height="40" loading="lazy"><span><b><?= e(BRAND) ?></b><small>للخدمات الطبية المنزلية</small></span></a><p>رعاية صحية منزلية باشتراك من شهر حتى سنة، بكوادر مرخّصة تصل إليكم في جميع مناطق المملكة العربية السعودية.</p></div>
  <div><h4>الأقسام</h4><ul><?php foreach ($sections as $s): ?><li><a href="<?= e($u('/services/' . $s['slug'])) ?>"><?= e($s['name']) ?></a></li><?php endforeach; ?></ul></div>
  <div><h4>روابط</h4><ul><?php foreach ($nav as [$h, $t]): ?><li><a href="<?= e($u($h)) ?>"><?= e($t) ?></a></li><?php endforeach; ?></ul></div>
  <div><h4>تواصل</h4><ul><li><a href="<?= e($wa) ?>" target="_blank" rel="noopener">واتساب: <bdi dir="ltr"><?= e($shown) ?></bdi></a></li><li><a href="<?= e($tel) ?>">اتصال: <bdi dir="ltr"><?= e($shown) ?></bdi></a></li><li>على مدار الساعة طوال الأسبوع</li></ul><?= $K['pay'] ?><p class="paynote">الدفع خلال 24 ساعة بعد تقديم الخدمة</p></div>
</div><div class="ftr-b"><span>© <?= date('Y') ?> <?= e(BRAND) ?> للخدمات الطبية المنزلية</span><span>جميع مناطق المملكة العربية السعودية</span></div></div></footer>

<?= $K['tail'] ?>
<script>(function(){var d=document,RM=matchMedia('(prefers-reduced-motion: reduce)').matches;
requestAnimationFrame(function(){d.body.classList.add('ready')});
var h=d.querySelector('.hdr');var sc=function(){h&&h.classList.toggle('scrolled',scrollY>12)};addEventListener('scroll',sc,{passive:true});sc();
var cnt=function(e){var to=+e.dataset.count;if(RM){e.textContent=to;return}var t0=performance.now();var f=function(t){var k=Math.min(1,(t-t0)/1400);e.textContent=Math.round(to*(1-Math.pow(1-k,3)));if(k<1)requestAnimationFrame(f)};requestAnimationFrame(f)};
var cs=[].slice.call(d.querySelectorAll('[data-count]'));if('IntersectionObserver' in window&&!RM){var co=new IntersectionObserver(function(es){es.forEach(function(x){if(x.isIntersecting){cnt(x.target);co.unobserve(x.target)}})},{threshold:.5});cs.forEach(function(e){co.observe(e)})}
[].forEach.call(d.querySelectorAll('[data-tabs]'),function(w){var bs=[].slice.call(w.querySelectorAll('[role=tab]')),ps=[].slice.call(w.querySelectorAll('[role=tabpanel]'));var go=function(i){bs.forEach(function(b,j){b.setAttribute('aria-selected',i===j);b.tabIndex=i===j?0:-1});ps.forEach(function(p,j){p.hidden=i!==j})};bs.forEach(function(b,i){b.addEventListener('click',function(){go(i)});b.addEventListener('keydown',function(e){var k={ArrowLeft:1,ArrowRight:-1}[e.key];if(k){e.preventDefault();var n=(i+k+bs.length)%bs.length;go(n);bs[n].focus()}})});go(0)});
})();</script>
</body>
</html>
