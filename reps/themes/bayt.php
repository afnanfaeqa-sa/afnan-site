<?php
/*
 * Theme «بيت» (care4) — the 7keema.com home-nursing layout, rebuilt with a Saudi and Afnan identity.
 * Structure kept from the reference: phone in the header, full-bleed hero slider with two actions, "who we are" split
 * with a corner badge, a row of values, four photo service cards, a coloured band with a nurse pointing at the content,
 * a phone section, a dark band, and a four-column footer.
 * Identity: Afnan navy + Saudi green on Najdi sand, a sadu strip, the center's own new photos (reps/img/d4, made in Flow).
 * Same rules as every rep site: speaks only as «مركز أفنان الفائقة», rep's number only, rep's pixels only,
 * the WhatsApp text ends with the site code, and the texts come from data.json / _kit.php (no new claims, no reviews).
 */
if (!isset($rep, $data, $I)) { http_response_code(404); exit; }
require __DIR__ . '/_kit.php';

/* photos: name => [path, width, height] */
$P = [
    'door' => ['/img/d4/hero-door', 1366, 762], 'majlis' => ['/img/d4/hero-majlis', 1366, 762], 'window' => ['/img/d4/hero-window', 1366, 762],
    'elder' => ['/img/d4/elder', 1200, 896], 'nurse' => ['/img/d4/nurse', 1200, 896], 'rehab' => ['/img/d4/rehab', 1200, 896], 'kids' => ['/img/d4/kids', 1200, 896],
    'together' => ['/img/d4/together', 896, 1200], 'point' => ['/img/d4/point-cut', 896, 1070],
    'med' => ['/img/flow/plan', 1366, 768], 'lab' => ['/img/flow/lab', 1366, 768],
];
$pic = function (string $n, string $alt = '', string $cls = '', bool $lazy = true, string $sizes = '(max-width:760px) 100vw, 50vw') use ($P): string {
    [$p, $w, $h] = $P[$n];
    return '<img' . ($cls ? ' class="' . $cls . '"' : '') . ' src="' . $p . '.webp" srcset="' . $p . '-800.webp 800w, ' . $p . '.webp ' . $w . 'w" sizes="' . $sizes . '" width="' . $w . '" height="' . $h . '" alt="' . e($alt) . '" decoding="async"' . ($lazy ? ' loading="lazy"' : ' fetchpriority="high"') . '>';
};
$quiz = fn(string $txt, string $cls = 'btn btn-g', string $svc = ''): string =>
    '<a class="' . $cls . '" href="' . e($wa) . '" target="_blank" rel="noopener" data-quiz' . ($svc ? ' data-svc="' . e($svc) . '"' : '') . '>' . $I['wa'] . '<span>' . e($txt) . '</span></a>';
$call = fn(string $cls = 'btn btn-o'): string => '<a class="' . $cls . '" href="' . e($tel) . '">' . $I['tel'] . '<bdi dir="ltr">' . e($shown) . '</bdi></a>';
$bySec = []; foreach ($sections as $s) { $bySec[$s['key']] = $s; }
$secUrl = fn(string $k): string => isset($bySec[$k]) ? $u('/services/' . $bySec[$k]['slug']) : $u('/services');
$count = fn(array $s): string => count($s['items']) . ' ' . (count($s['items']) > 2 ? 'خدمات' : (count($s['items']) === 2 ? 'خدمتان' : 'خدمة'));
$sadu = '<div class="sadu" aria-hidden="true"></div>';

$card = fn(array $s): string => '<a class="svc rv" href="' . e($u('/services/' . $s['slug'])) . '"><span class="im">' . $pic($s['key'], $s['name'], '', true, '(max-width:760px) 100vw, 25vw') . '</span>'
    . '<span class="tx"><b>' . e($s['name']) . '</b><small>' . e($s['short']) . '</small></span><span class="go" aria-hidden="true">' . $K['arrow'] . '</span></a>';

$pghero = function (string $title, string $lead, array $trail, string $photo = 'door') use ($crumbs, $pic, $sadu): string {
    return '<section class="pg"><div class="pg-bg">' . $pic($photo, '', '', false, '100vw') . '</div><div class="wrap pg-in">' . $crumbs($trail)
        . '<h1>' . e($title) . '</h1><p>' . e($lead) . '</p></div>' . $sadu . '</section>';
};
$faqBlock = fn(array $list, string $title = 'أسئلة تتكرر علينا'): string => '<section class="sec" id="faq"><div class="wrap faq-g"><div class="sh rv"><span class="ey">أسئلة شائعة</span><h2>' . e($title) . '</h2><p>لو سؤالك مو هنا، راسلنا على واتساب ونرد عليك.</p></div>' . $K['faq']($list, 'k-faq rv') . '</div></section>';
$band = '<section class="dark"><div class="wrap dark-in rv"><span class="ey">الاشتراك</span><h2>رعاية باشتراك، لا زيارة عابرة</h2>'
    . '<p class="lead">خدماتنا باشتراك فقط، من شهر واحد حتى سنة كاملة، حتى يكون للحالة فريق ثابت وخطة متابعة واضحة.</p><div class="plans">';
foreach ($K['plans'] as [$v, $t, $s, $p]) { $band .= '<div class="plan"><b>' . e($t) . '</b><small>' . e($s) . '</small><p>' . e($p) . '</p></div>'; }
$band .= '</div>' . $K['pay'] . '<div class="acts">' . $quiz('اطلب اشتراكك الآن') . '</div></div></section>';

$slides = [
    ['door', 'رعاية أهلك تبدأ', 'من باب البيت', 'تمريض منزلي ورعاية كبار السن باشتراك من شهر حتى سنة، في جميع مناطق المملكة.', 'ممرضة تصل إلى باب فيلا ويستقبلها رب الأسرة'],
    ['majlis', 'متابعة يومية', 'في مجلسكم', 'قياس المؤشرات ومتابعة الأدوية بكادر ثابت، وتقارير دورية للأسرة.', 'ممرضة تقيس ضغط مسنّ في المجلس بحضور حفيدته'],
    ['window', 'قريبين من كبارنا', 'كل يوم', 'ممرضة مقيمة أو زيارات حسب خطة الرعاية، والمتابعة على مدار الساعة.', 'ممرضة تساعد سيدة مسنّة على الجلوس بجانب النافذة'],
];
$sample = $waBase . "\nالخدمة: " . ($bySec['elder']['name'] ?? 'كبار السن') . "\nالرعاية: لأبوي أو أمي\nالمدة: شهري\nالمدينة: الرياض\n(" . $K['code'] . ')';

$items = array_sum(array_map(fn($s) => count($s['items']), $sections));
echo $K['head']('bayt', '#0a1d5c', '<link rel="preload" href="/fonts/thmanyah/thmanyah-sans-Bold.woff2" as="font" type="font/woff2" crossorigin><link rel="preload" href="/fonts/thmanyah/thmanyah-sans-Regular.woff2" as="font" type="font/woff2" crossorigin>');
?>
<body class="b p-<?= e($page) ?>">
<a class="skip" href="#main">تخطَّ إلى المحتوى</a>
<header class="hdr"><div class="wrap hdr-in">
  <a class="brand" href="<?= e($u('/')) ?>"><img src="/img/mark.png" alt="" width="44" height="38"><span><b><?= e(BRAND) ?></b><small>للخدمات الطبية المنزلية</small></span></a>
  <nav class="nav" aria-label="القائمة الرئيسية"><?php foreach ($nav as [$h, $t]): ?><a href="<?= e($u($h)) ?>"<?= $cur === $h ? ' aria-current="page"' : '' ?>><?= e($t) ?></a><?php endforeach; ?></nav>
  <a class="hdr-tel" href="<?= e($tel) ?>" aria-label="اتصل بنا على <?= e($shown) ?>"><span class="ring"><?= $I['tel'] ?></span><span class="t"><small>اتصل بنا</small><bdi dir="ltr"><?= e($shown) ?></bdi></span></a>
  <?= $K['menuBtn']('menu-btn') ?>
</div></header>

<main id="main">
<?php if ($page === 'home'): ?>
<section class="hero" aria-roledescription="عرض شرائح" aria-label="مركز أفنان الفائقة">
  <?php foreach ($slides as $i => [$ph, $l1, $l2, $sub, $alt]): ?>
  <div class="sl<?= $i === 0 ? ' on' : '' ?>" role="group" aria-roledescription="شريحة" aria-label="<?= $i + 1 ?> من <?= count($slides) ?>"<?= $i ? ' aria-hidden="true"' : '' ?>>
    <div class="sl-bg"><?= $pic($ph, $alt, '', $i > 0, '100vw') ?></div>
    <div class="wrap sl-in"><div class="sl-t">
      <span class="pill">رعاية منزلية باشتراك · جميع مناطق المملكة</span>
      <?= $i === 0 ? '<h1>' : '<h2 class="h1">' ?><?= e($l1) ?><br><em><?= e($l2) ?></em><?= $i === 0 ? '</h1>' : '</h2>' ?>
      <p><?= e($sub) ?></p>
      <div class="acts"><?= $quiz('اطلب الرعاية الآن', 'btn btn-g btn-lg') ?><?= $call('btn btn-w btn-lg') ?></div>
    </div></div>
  </div>
  <?php endforeach; ?>
  <div class="hcard" aria-hidden="true"><span class="ic"><?= $I['cal'] ?></span><span><b>اشتراك من شهر حتى سنة</b><small>فريق ثابت يتابع الحالة</small></span></div>
  <div class="hnav"><span class="cnt"><b data-cur>01</b> / <?= sprintf('%02d', count($slides)) ?></span><span class="bar"><i data-bar></i></span></div>
  <div class="dots" role="tablist" aria-label="اختر الشريحة"><?php foreach ($slides as $i => $s): ?><button type="button" role="tab" aria-label="الشريحة <?= $i + 1 ?>" aria-selected="<?= $i === 0 ? 'true' : 'false' ?>"></button><?php endforeach; ?></div>
  <?= $sadu ?>
</section>

<section class="stats" aria-label="أرقام المركز"><div class="wrap"><ul class="stats-c">
  <li><b><bdi dir="ltr">+<span data-count="<?= $staff ?>"><?= $staff ?></span></bdi></b><span>كادر صحي مرخّص</span></li>
  <li><b data-count="13">13</b><span>منطقة نغطيها في المملكة</span></li>
  <li><b><bdi dir="ltr">24/7</bdi></b><span>متابعة على مدار الساعة</span></li>
  <li><b data-count="<?= $items ?>"><?= $items ?></b><span>خدمة طبية منزلية</span></li>
</ul></div></section>

<section class="sec who"><div class="wrap who-g">
  <div class="who-ph rv"><?= $pic('together', 'ممرضة من المركز مع سيدة مسنّة في بيتها', '', true, '(max-width:860px) 90vw, 40vw') ?>
    <div class="badge"><span class="ic"><?= $I['team'] ?></span><span>ممرض أو ممرضة<br>حسب تفضيلكم</span></div></div>
  <div class="who-t rv"><span class="ey">من نحن</span><h2>وش هو مركز أفنان الفائقة؟</h2>
    <p class="lead"><?= e($K['about'][0][1]) ?></p>
    <p><?= e($K['about'][2][1]) ?></p>
    <p><?= e($K['vision']) ?></p>
    <div class="acts"><a class="btn btn-n" href="<?= e($u('/about')) ?>"><span>اعرف أكثر عنا</span><?= $K['arrow'] ?></a></div>
  </div>
</div></section>

<section class="sec vals" aria-labelledby="vals-h"><div class="wrap">
  <div class="sh c rv"><h2 id="vals-h">ليش تختارون أفنان</h2></div>
  <ul class="val-row"><?php foreach ($K['why'] as [$ic, $t, $p]): ?><li class="rv"><span class="ic"><?= $I[$ic] ?></span><b><?= e($t) ?></b><small><?= e($p) ?></small></li><?php endforeach; ?></ul>
</div></section>

<section class="sec svcs"><div class="wrap">
  <div class="sh c rv"><h2>خدماتنا</h2><p><?= e($K['lead']['services']) ?></p></div>
  <div class="svc-row"><?php foreach (['elder', 'nurse', 'rehab', 'kids'] as $k) { if (isset($bySec[$k])) echo $card($bySec[$k]); } ?></div>
  <div class="more rv"><span>وأيضًا:</span><?php foreach (['med', 'lab'] as $k): if (isset($bySec[$k])): ?><a href="<?= e($secUrl($k)) ?>"><?= e($bySec[$k]['name']) ?></a><?php endif; endforeach; ?><a class="btn btn-g" href="<?= e($u('/services')) ?>"><span>كل الخدمات</span><?= $K['arrow'] ?></a></div>
</div></section>

<section class="steps" aria-labelledby="st-h"><div class="wrap steps-g">
  <div class="steps-ph" aria-hidden="true"><span class="disc"></span><?= $pic('point', '', '', true, '(max-width:860px) 70vw, 34vw') ?></div>
  <div class="steps-t rv"><span class="ey">كيف نبدأ</span><h2 id="st-h">من أول رسالة<br>إلى أول يوم رعاية</h2>
    <div class="st-view" data-steps>
      <?php foreach ($K['steps'] as $i => [$t, $p]): ?><div class="st<?= $i === 0 ? ' on' : '' ?>" id="st-<?= $i ?>" role="tabpanel"<?= $i ? ' hidden' : '' ?>><span class="n">الخطوة <?= $i + 1 ?></span><b><?= e($t) ?></b><p><?= e($p) ?></p></div><?php endforeach; ?>
      <div class="st-nav" role="tablist" aria-label="خطوات البدء"><?php foreach ($K['steps'] as $i => [$t]): ?><button type="button" role="tab" aria-controls="st-<?= $i ?>" aria-selected="<?= $i === 0 ? 'true' : 'false' ?>"><span><?= $i + 1 ?></span><small><?= e($t) ?></small></button><?php endforeach; ?></div>
    </div>
  </div>
</div></section>

<section class="sec phone"><div class="wrap phone-g">
  <div class="phone-t rv"><span class="ey">التمريض المنزلي</span><h2>اطلب الرعاية<br>من جوالك</h2>
    <p class="lead">ثلاثة أسئلة سريعة، وتنفتح محادثة واتساب برسالة جاهزة فيها اختياراتك، ويرد عليك الفريق الطبي.</p>
    <ol class="mini"><li>اختر الخدمة</li><li>لمين الرعاية</li><li>مدة الاشتراك والمدينة</li></ol>
    <div class="acts"><?= $quiz('ابدأ الطلب على واتساب', 'btn btn-g btn-lg') ?><?= $call('btn btn-o btn-lg') ?></div>
  </div>
  <div class="mock rv" aria-hidden="true"><div class="dev"><div class="isl"></div>
    <div class="chat-h"><img src="/img/mark.png" alt="" width="34" height="30" loading="lazy"><span><b><?= e(BRAND) ?></b><small><bdi dir="ltr"><?= e($shown) ?></bdi></small></span></div>
    <div class="chat-b"><span class="day">مثال على الرسالة الجاهزة</span><p class="bub"><?= nl2br(e($sample)) ?><i>الآن ✓✓</i></p></div>
    <div class="chat-f"><span>اكتب رسالة</span><i><?= $I['wa'] ?></i></div>
  </div></div>
</div></section>

<?= $band ?>
<?= $faqBlock(array_slice($data['faq'], 0, 6)) ?>

<?php elseif ($page === 'services'): ?>
<?= $pghero('خدماتنا', $K['lead']['services'] . ' في جميع مناطق المملكة.', [[null, 'خدماتنا']], 'majlis') ?>
<section class="sec"><div class="wrap"><div class="svc-row all"><?php foreach ($sections as $s) { echo str_replace('</a>', '<span class="cnt">' . e($count($s)) . '</span></a>', $card($s)); } ?></div></div></section>
<?= $band ?>

<?php elseif ($page === 'section'): ?>
<?= $pghero($sec['name'], $K['secLead']($sec), [['/services', 'خدماتنا'], [null, $sec['name']]], in_array($sec['key'], ['elder', 'nurse', 'rehab', 'kids'], true) ? $sec['key'] : 'majlis') ?>
<section class="sec"><div class="wrap svc-l">
  <div class="svc-main">
  <?php foreach ($sec['items'] as $it): ?>
    <article class="blk rv"><h2><?= e($it['title']) ?></h2><p class="desc"><?= e($it['description']) ?></p>
      <?php if (!empty($it['includes'])): ?><h3>تشمل</h3><ul class="ticks"><?php foreach ($it['includes'] as $x): ?><li><?= $I['check'] ?><span><?= e($x) ?></span></li><?php endforeach; ?></ul><?php endif; ?>
      <?php if (!empty($it['suitable_for'])): ?><h3>تناسب</h3><ul class="tags"><?php foreach ($it['suitable_for'] as $x): ?><li><?= e($x) ?></li><?php endforeach; ?></ul><?php endif; ?>
    </article>
  <?php endforeach; ?>
    <div class="blk rv"><h2>كيف تبدأ</h2><ol class="flow"><?php foreach ($K['steps'] as [$t, $p]): ?><li><b><?= e($t) ?></b><span><?= e($p) ?></span></li><?php endforeach; ?></ol></div>
  </div>
  <aside class="side rv"><div class="side-c"><span class="ey"><?= e($sec['name']) ?></span><h3>اطلب الخدمة</h3><p>باشتراك من شهر حتى سنة، مع خطة رعاية وتقارير دورية للأسرة.</p>
    <?= $quiz('راسلنا على واتساب', 'btn btn-g', $sec['name']) ?><?= $call() ?></div></aside>
</div></section>
<section class="sec alt"><div class="wrap"><div class="sh rv"><h2>أقسام أخرى قد تحتاجونها</h2></div><div class="svc-row all"><?php foreach ($sections as $s) { if ($s['slug'] !== $sec['slug']) echo $card($s); } ?></div></div></section>

<?php elseif ($page === 'about'): ?>
<?= $pghero('من نحن', $K['lead']['about'], [[null, 'من نحن']], 'window') ?>
<section class="sec"><div class="wrap who-g">
  <div class="who-ph rv"><?= $pic('together', 'ممرضة من المركز مع سيدة مسنّة في بيتها', '', true, '(max-width:860px) 90vw, 40vw') ?>
    <div class="badge"><b><bdi dir="ltr">+<?= $staff ?></bdi></b><span>كادر صحي<br>مرخّص</span></div></div>
  <article class="prose rv"><?php foreach ($K['about'] as [$t, $p]): ?><h2><?= e($t) ?></h2><p><?= e($p) ?></p><?php endforeach; ?>
    <h2>رؤية المملكة 2030</h2><p><?= e($K['vision']) ?></p>
    <h2>أقسام الخدمة</h2><ul><?php foreach ($sections as $s): ?><li><a href="<?= e($u('/services/' . $s['slug'])) ?>"><?= e($s['name']) ?></a>: <?= e($s['short']) ?></li><?php endforeach; ?></ul>
  </article>
</div></section>
<section class="sec vals alt"><div class="wrap"><ul class="val-row"><?php foreach ($K['why'] as [$ic, $t, $p]): ?><li class="rv"><span class="ic"><?= $I[$ic] ?></span><b><?= e($t) ?></b><small><?= e($p) ?></small></li><?php endforeach; ?></ul></div></section>
<?= $band ?>

<?php elseif ($page === 'faq'): ?>
<?= $pghero('الأسئلة الشائعة', $K['lead']['faq'], [[null, 'الأسئلة الشائعة']], 'majlis') ?>
<?= $faqBlock($data['faq'], 'كل ما تحتاجون معرفته') ?>
<?= $band ?>

<?php elseif ($page === 'contact'): ?>
<?= $pghero('تواصل معنا', $K['lead']['contact'], [[null, 'تواصل معنا']], 'door') ?>
<section class="sec"><div class="wrap ctc">
  <a class="cc rv" href="<?= e($wa) ?>" target="_blank" rel="noopener"><span class="ic"><?= $I['wa'] ?></span><small>واتساب</small><b><bdi dir="ltr"><?= e($shown) ?></bdi></b><span>الأسرع للرد وترتيب الخدمة</span></a>
  <a class="cc rv" href="<?= e($tel) ?>"><span class="ic"><?= $I['tel'] ?></span><small>اتصال مباشر</small><b><bdi dir="ltr"><?= e($shown) ?></bdi></b><span>على مدار الساعة، طوال الأسبوع</span></a>
  <div class="cc rv"><span class="ic"><?= $I['pin'] ?></span><small>التغطية</small><b>جميع مناطق المملكة</b><span>المقر الرئيسي في الرياض</span></div>
</div></section>
<?= $faqBlock(array_slice($data['faq'], 0, 4)) ?>

<?php else: ?>
<?= $pghero('الصفحة غير موجودة', $K['lead']['notfound'], [[null, 'غير موجودة']], 'door') ?>
<section class="sec"><div class="wrap acts"><a class="btn btn-g" href="<?= e($u('/')) ?>"><span>العودة للرئيسية</span></a><?= $call() ?></div></section>
<?php endif; ?>
</main>

<footer class="ftr"><?= $sadu ?><div class="wrap"><div class="ftr-g">
  <div class="f-about"><a class="brand" href="<?= e($u('/')) ?>"><img src="/img/mark.png" alt="" width="44" height="38" loading="lazy"><span><b><?= e(BRAND) ?></b><small>للخدمات الطبية المنزلية</small></span></a><p><?= e($K['tagline']) ?> بكوادر مرخّصة وفريق ثابت يتابع الحالة.</p></div>
  <div><h4>روابط</h4><ul><?php foreach ($nav as [$h, $t]): ?><li><a href="<?= e($u($h)) ?>"><?= e($t) ?></a></li><?php endforeach; ?></ul></div>
  <div><h4>الأقسام</h4><ul><?php foreach ($sections as $s): ?><li><a href="<?= e($u('/services/' . $s['slug'])) ?>"><?= e($s['name']) ?></a></li><?php endforeach; ?></ul></div>
  <div><h4>تواصل معنا</h4><ul><li><a href="<?= e($wa) ?>" target="_blank" rel="noopener">واتساب: <bdi dir="ltr"><?= e($shown) ?></bdi></a></li><li><a href="<?= e($tel) ?>">اتصال: <bdi dir="ltr"><?= e($shown) ?></bdi></a></li><li>على مدار الساعة، طوال الأسبوع</li><li>جميع مناطق المملكة، والمقر الرئيسي في الرياض</li></ul><?= $K['pay'] ?></div>
</div><div class="ftr-b"><span>© <?= date('Y') ?> <?= e(BRAND) ?> للخدمات الطبية المنزلية</span><a class="top" href="#main" aria-label="العودة لأعلى الصفحة"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 15 6-6 6 6"/></svg></a></div></div></footer>

<?= $K['tail'] ?>
<script>(function(){var d=document,RM=matchMedia('(prefers-reduced-motion: reduce)').matches;
var h=d.querySelector('.hdr');var sc=function(){h&&h.classList.toggle('scrolled',scrollY>8)};addEventListener('scroll',sc,{passive:true});sc();
var hero=d.querySelector('.hero');if(hero){var sl=[].slice.call(hero.querySelectorAll('.sl')),bt=[].slice.call(hero.querySelectorAll('.dots button')),cur=0,tm=null;
var go=function(n){cur=(n+sl.length)%sl.length;sl.forEach(function(s,i){var on=i===cur;s.classList.toggle('on',on);if(on){s.removeAttribute('aria-hidden');var im=s.querySelector('img');im&&im.removeAttribute('loading')}else s.setAttribute('aria-hidden','true')});bt.forEach(function(b,i){b.setAttribute('aria-selected',i===cur)});var c=hero.querySelector('[data-cur]');if(c)c.textContent=('0'+(cur+1)).slice(-2);var br=hero.querySelector('[data-bar]');if(br&&!RM){br.style.transition='none';br.style.transform='scaleX(0)';br.offsetWidth;br.style.transition='transform 6.5s linear';br.style.transform='scaleX(1)'}};
var play=function(){if(RM)return;clearInterval(tm);tm=setInterval(function(){go(cur+1)},6500)};
bt.forEach(function(b,i){b.addEventListener('click',function(){go(i);play()})});
hero.addEventListener('focusin',function(){clearInterval(tm)});hero.addEventListener('mouseenter',function(){clearInterval(tm)});hero.addEventListener('mouseleave',play);
var x0=null;hero.addEventListener('touchstart',function(e){x0=e.touches[0].clientX},{passive:true});hero.addEventListener('touchend',function(e){if(x0===null)return;var dx=e.changedTouches[0].clientX-x0;if(Math.abs(dx)>50){go(cur+(dx>0?1:-1));play()}x0=null});
go(0);play()}
[].forEach.call(d.querySelectorAll('[data-steps]'),function(w){var ps=[].slice.call(w.querySelectorAll('.st')),bs=[].slice.call(w.querySelectorAll('.st-nav button'));var show=function(i){ps.forEach(function(p,j){p.hidden=i!==j;p.classList.toggle('on',i===j)});bs.forEach(function(b,j){b.setAttribute('aria-selected',i===j)})};bs.forEach(function(b,i){b.addEventListener('click',function(){show(i)})})});
var cnt=function(e){var to=+e.dataset.count;if(RM){e.textContent=to;return}var t0=performance.now();var f=function(t){var k=Math.min(1,(t-t0)/1300);e.textContent=Math.round(to*(1-Math.pow(1-k,3)));if(k<1)requestAnimationFrame(f)};requestAnimationFrame(f)};
var cs=[].slice.call(d.querySelectorAll('[data-count]'));if('IntersectionObserver' in window&&!RM){var co=new IntersectionObserver(function(es){es.forEach(function(x){if(x.isIntersecting){cnt(x.target);co.unobserve(x.target)}})},{threshold:.6});cs.forEach(function(e){co.observe(e)})}
})();</script>
</body>
</html>
