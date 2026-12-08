<?php
/*
 * Theme «دار» (care1) — built with tasteskill 2.5 (Leonxlnx/taste-skill, MIT; its kit is copied in /tk).
 * kind: service · deal: hero photo (data-calm, the words in a box on the calm side), nav mega, close photo,
 * footer dark, rhythm surface-pairs, buttons arrow, mark: the client's own logo; palette linen-harbour
 * (warm linen ground, harbour blue: the calm of a family home and a clinic's blue); type: IBM Plex Sans Arabic
 * in place of the dealt Work Sans (an Arabic page needs an Arabic face); moments: pinned-chapters (a day with
 * the resident nurse), picture-develops (one photograph in the steps section).
 * Photographs: the center's own (Google Flow, the Afnan mark embroidered on the scrubs, reps/img/flow/*).
 * Same rules as every rep site: «مركز أفنان الفائقة» only, rep's number and pixels only, WhatsApp text ends
 * with the site code, no reviews, people or figures the center has not given.
 */
if (!isset($rep, $data, $I)) { http_response_code(404); exit; }
require __DIR__ . '/_kit.php';

$img = '/img/flow/';
$secImg = ['nurse' => 'night', 'elder' => 'courtyard', 'med' => 'plan', 'kids' => 'newborn', 'rehab' => 'physio', 'lab' => 'lab'];
$alt = ['night' => 'ممرضة تعدّل غطاء مسنّ في سريره مساءً', 'courtyard' => 'ممرضة تمشي مع سيدة مسنّة في حوش البيت', 'plan' => 'ممرضة تراجع خطة الرعاية مع الأسرة',
    'newborn' => 'ممرضة مع أم تحمل مولودها', 'physio' => 'ممرضة تساعد مسنّاً في تمارين العلاج الطبيعي', 'lab' => 'ممرض يسحب عينة دم في البيت',
    'glucose' => 'ممرضة تقيس السكر لمسنّ على طاولة الطعام', 'majlis' => 'ممرضة تقيس ضغط جدّ في المجلس', 'grandma' => 'ممرضة مع سيدة مسنّة وابنتها في غرفتها', 'child' => 'ممرضة تفحص طفلاً مع أمه'];
$pic = fn(string $n, string $cls = 'frame__img', bool $lazy = true, string $sizes = '(max-width:1023px) 100vw, 50vw', bool $hidden = false, string $extra = ''): string =>
    '<img class="' . $cls . '" src="' . $img . $n . '.webp" srcset="' . $img . $n . '-800.webp 800w, ' . $img . $n . '.webp 1366w" sizes="' . $sizes . '" width="1366" height="768" alt="' . e($alt[$n] ?? '') . '" decoding="async"' . ($lazy ? ' loading="lazy"' : ' fetchpriority="high"') . ($hidden ? ' hidden' : '') . $extra . '>';
$arrow = '<svg class="m-arrow" viewBox="0 0 12 12" aria-hidden="true"><path class="m-arrow__stem" d="M1 6h8"/><path class="m-arrow__head" d="M4.5 2.5 8 6l-3.5 3.5"/></svg>';
$quiz = fn(string $txt, string $cls = 'btn btn--primary', string $svc = '', string $dur = ''): string =>
    '<a class="' . $cls . '" href="' . e($wa) . '" target="_blank" rel="noopener" data-quiz' . ($svc ? ' data-svc="' . e($svc) . '"' : '') . ($dur ? ' data-dur="' . e($dur) . '"' : '') . '>' . e($txt) . $arrow . '</a>';
$call = fn(string $cls = 'btn btn--secondary'): string => '<a class="' . $cls . '" href="' . e($tel) . '">اتصل على <bdi dir="ltr">' . e($shown) . '</bdi></a>';
$items = array_sum(array_map(fn($s) => count($s['items']), $sections));
$nItems = fn(array $s): string => count($s['items']) . ' ' . (count($s['items']) > 2 ? 'خدمات' : (count($s['items']) === 2 ? 'خدمتان' : 'خدمة'));
$home = $page === 'home';
$logo = '<a class="nav__logo" href="' . e($u('/')) . '"><img src="/img/mark.png" alt="" width="40" height="35">' . e(BRAND) . '</a>';

$head = function (string $title, string $lead, array $trail, string $photo = '') use ($crumbs, $pic): string {
    return '<section class="hero hero--split dar-phead" data-enter aria-labelledby="hero-h"><div class="wrap"><div class="hero-text grid hero-split">'
        . '<div class="hero-copy span-6">' . $crumbs($trail) . '<h1 id="hero-h">' . e($title) . '</h1><p class="t-lead">' . e($lead) . '</p></div>'
        . ($photo ? '<div class="hero-visual frame frame--photo span-6 start-7">' . $pic($photo, 'frame__img', false) . '</div>' : '')
        . '</div></div></section>';
};
$rowsList = function (array $list) use ($u, $nItems): string {
    $h = '<ul class="rows">';
    foreach ($list as $s) { $h .= '<li><a class="rows__name" href="' . e($u('/services/' . $s['slug'])) . '">' . e($s['name']) . '</a><p>' . e($s['short']) . '</p><span class="rows__value">' . e($nItems($s)) . '</span></li>'; }
    return $h . '</ul>';
};
$faqSec = function (array $list) use ($tel, $shown): string {
    $h = '<section class="section" id="faq" aria-labelledby="faq-h"><div class="wrap grid grid--top"><div class="span-5 section-head"><h2 id="faq-h">أسئلة تتكرر علينا</h2><p>لو سؤالك مو هنا، كلّمنا على <a class="link" href="' . e($tel) . '"><bdi dir="ltr">' . e($shown) . '</bdi></a>.</p></div><div class="faq span-7 start-6">';
    foreach ($list as $f) { $h .= '<div class="faq__item"><h3>' . e($f['q']) . '</h3><p>' . e($f['a']) . '</p></div>'; }
    return $h . '</div></div></section>';
};
$cities = ['الرياض', 'جدة', 'مكة المكرمة', 'المدينة المنورة', 'الدمام', 'الخبر', 'القصيم', 'أبها', 'تبوك', 'حائل', 'جازان', 'نجران', 'الباحة', 'الجوف', 'عرعر', 'مدينة أخرى'];
$book = function () use ($sections, $cities, $I, $staff, $tel, $shown): string {
    $o = '<section class="section surface" id="book" aria-labelledby="book-h"><div class="wrap grid grid--top">'
        . '<div class="span-5 section-head"><h2 id="book-h">اطلب الرعاية <span class="muted">اختر الخدمة والمدينة، ويفتح واتساب برسالة جاهزة.</span></h2>'
        . '<dl class="dar-facts"><div><dt>ساعات العمل</dt><dd>على مدار الساعة، كل أيام الأسبوع</dd></div><div><dt>التغطية</dt><dd>جميع مناطق المملكة</dd></div><div><dt>الاشتراك</dt><dd>من شهر حتى سنة</dd></div><div><dt>الكادر</dt><dd>أكثر من ' . $staff . ' كادر صحي مرخّص</dd></div><div><dt>الدفع</dt><dd>خلال 24 ساعة بعد تقديم الخدمة</dd></div></dl></div>'
        . '<form class="dar-form span-6 start-7" id="dar-form" novalidate><div class="dar-row"><label for="dar-name">الاسم<input id="dar-name" type="text" autocomplete="name"></label>'
        . '<label for="dar-city">المدينة<select id="dar-city">';
    foreach ($cities as $c) { $o .= '<option>' . e($c) . '</option>'; }
    $o .= '</select></label></div><label for="dar-svc">الخدمة<select id="dar-svc"><option value="">اختر الخدمة</option>';
    foreach ($sections as $s) { $o .= '<optgroup label="' . e($s['name']) . '">'; foreach ($s['items'] as $it) { $o .= '<option>' . e($it['title']) . '</option>'; } $o .= '</optgroup>'; }
    $o .= '</select></label><label for="dar-dur">مدة الاشتراك<select id="dar-dur"><option>شهري</option><option>سنوي</option><option>لسه ما قررت</option></select></label>'
        . '<button class="btn btn--primary" type="submit">أرسل الطلب على واتساب</button><p class="t-small muted">ما نحفظ شي هنا: الطلب يروح مباشرة لواتساب ' . '<bdi dir="ltr">' . e($shown) . '</bdi>.</p></form></div></section>';
    return $o;
};
$day = [
    ['8:00 الصباح', 'أدوية الصباح وقياس الضغط والسكر، ثم المساعدة في النظافة الشخصية والإفطار.', 'glucose'],
    ['11:00 الظهر', 'تمارين خفيفة حسب خطة العلاج الطبيعي، ومشي آمن داخل البيت أو في الحوش.', 'courtyard'],
    ['4:00 العصر', 'وقت مع العائلة، ومتابعة الأكل والسوائل، وتسجيل المؤشرات في تقرير اليوم.', 'majlis'],
    ['9:00 الليل', 'أدوية المساء وتجهيز السرير، ومتابعة هادئة طول الليل للحالات اللي تحتاج.', 'night'],
];

$tk = '/tk/';
$extraHead = $K['fonts']('family=IBM+Plex+Sans+Arabic:wght@400;500;600')
    . '<link rel="stylesheet" href="' . $tk . 'system.css"><link rel="stylesheet" href="' . $tk . 'ui/cards.css"><link rel="stylesheet" href="' . $tk . 'motion/motion.css"><link rel="stylesheet" href="' . $tk . 'layout/layout.css">'
    . '<script>document.documentElement.classList.add("m-enter");setTimeout(function(){document.documentElement.classList.add("m-enter-done")},700)</script>'
    . '<script>document.documentElement.classList.add("mo-js");setTimeout(function(){document.documentElement.classList.add("mo-safe")},2500)</script>'
    . '<meta name="site-kind" content="other"><meta name="page-type" content="service">';
echo str_replace('<html lang="ar" dir="rtl">', '<html lang="ar" dir="rtl" data-type="service" data-radius="soft" data-buttons="arrow" data-motion>', $K['head']('dar', '#f3f1ec', $extraHead));
?>
<body class="dar p-<?= e($page) ?>">
<header class="nav">
  <div class="wrap nav__bar">
    <a class="skip-link" href="#top">تخطَّ إلى المحتوى</a>
    <?= $logo ?>
    <nav class="nav__links" aria-label="القائمة الرئيسية">
      <div class="nav__item">
        <a class="nav__link" href="<?= e($u('/services')) ?>">الخدمات <svg class="chev" viewBox="0 0 12 12" aria-hidden="true"><path d="M3 4.5l3 3 3-3" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
        <div class="nav__menu"><div class="wrap grid">
          <?php foreach (array_chunk($sections, 3) as $ci => $chunk): ?>
          <div class="menu-col span-3"><p class="t-label"><?= $ci ? 'رعاية متخصصة' : 'الرعاية اليومية' ?></p>
            <?php foreach ($chunk as $s): ?><a href="<?= e($u('/services/' . $s['slug'])) ?>"><?= e($s['name']) ?><span><?= e($s['short']) ?></span></a><?php endforeach; ?>
          </div>
          <?php endforeach; ?>
          <a class="menu-card span-3 start-10" href="<?= e($u('/services/' . ($sections[1]['slug'] ?? ''))) ?>"><div class="panel"><?= $pic('night', 'frame__img', true, '300px') ?></div><span class="t-card">الرعاية المقيمة</span><span class="t-small muted">ممرضة مع المريض طول اليوم</span></a>
        </div></div>
      </div>
      <?php foreach ($nav as [$h, $t]): if ($h === '/' || $h === '/services') continue; ?><div class="nav__item"><a class="nav__link" href="<?= e($u($h)) ?>"<?= $cur === $h ? ' aria-current="page"' : '' ?>><?= e($t) ?></a></div><?php endforeach; ?>
    </nav>
    <div class="nav__actions"><?= $quiz('اطلب الرعاية', 'btn btn--primary') ?></div>
    <button class="nav__toggle" type="button" aria-expanded="false" aria-label="القائمة"><svg width="18" height="18" viewBox="0 0 18 18" aria-hidden="true"><path d="M2 5h14M2 13h14" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg></button>
  </div>
</header>

<main id="top">
<?php if ($home): ?>
  <section class="hero hero--photo" data-enter data-calm="left" aria-labelledby="hero-h">
    <?= $pic('grandma', 'hero__bg', false, '100vw', false, ' style="--ly-pos: 34% 50%; --ly-pos-phone: 30% 50%"') ?>
    <div class="wrap"><div class="hero-text"><div class="hero__text">
      <h1 id="hero-h">تمريض ورعاية في البيت، لأهلك</h1>
      <p class="hero__lead">ممرضة مقيمة أو زيارات حسب خطة الحالة، باشتراك من شهر حتى سنة. أكثر من <?= $staff ?> كادر صحي مرخّص في جميع مناطق المملكة.</p>
      <div class="btn-row"><?= $quiz('اطلب الرعاية') ?><?= $call() ?></div>
    </div></div></div>
  </section>

  <section class="section" id="services" style="--hm: 2" aria-labelledby="services-h">
    <div class="wrap">
      <div class="section-head"><h2 id="services-h">ست أقسام رعاية في البيت. <span class="muted"><?= $items ?> خدمة، وكل خدمة باشتراك.</span></h2></div>
      <div class="grid grid--top fill" data-peek>
        <ul class="rows span-6">
          <?php foreach ($sections as $i => $s): ?><li data-peek-to="<?= e($s['key']) ?>" tabindex="0"><a class="rows__name" href="<?= e($u('/services/' . $s['slug'])) ?>"><?= e($s['name']) ?></a><p><?= e($s['short']) ?></p><span class="rows__value"><?= e($nItems($s)) ?></span></li><?php endforeach; ?>
        </ul>
        <div class="frame frame--photo frame--fill span-6 start-7">
          <?php foreach ($sections as $i => $s) { echo $pic($secImg[$s['key']] ?? 'plan', 'frame__img', true, '(max-width:1023px) 100vw, 50vw', $i > 0, ' data-peek-for="' . e($s['key']) . '"'); } ?>
        </div>
      </div>
    </div>
  </section>

  <section class="section surface" id="day" style="--h: 2" data-moment="pinned-chapters" aria-labelledby="day-h">
    <div class="wrap mo-pc__grid">
      <div class="mo-pc__text">
        <h2 id="day-h">يوم مع الممرضة المقيمة</h2>
        <ol class="mo-pc__steps">
          <?php foreach ($day as [$t, $p, $im]): ?><li class="mo-pc__step"><h3><?= e($t) ?></h3><p><?= e($p) ?></p><figure class="mo-pc__visual"><?= $pic($im, '', true) ?></figure></li><?php endforeach; ?>
        </ol>
      </div>
      <div class="mo-pc__visuals frame"></div>
    </div>
  </section>

  <section class="section" id="start" aria-labelledby="start-h">
    <div class="wrap grid grid--top">
      <div class="span-6">
        <div class="section-head"><h2 id="start-h">من أول رسالة لأول يوم رعاية</h2><p>نفس الفريق يتابع الحالة لين آخر يوم في الاشتراك.</p></div>
        <ol class="rows dar-steps">
          <?php foreach ($K['steps'] as [$t, $p]): ?><li><span class="rows__name"><?= e($t) ?></span><p><?= e($p) ?></p></li><?php endforeach; ?>
        </ol>
        <div class="btn-row"><?= $quiz('اطلب الرعاية') ?></div>
      </div>
      <figure class="dar-develop span-6 start-7" data-moment="picture-develops"><?= $pic('plan', '', true) ?></figure>
    </div>
  </section>

  <section class="section surface" id="plans" aria-labelledby="plans-h">
    <div class="wrap grid grid--top">
      <div class="span-4 section-head"><h2 id="plans-h">الاشتراك <span class="muted">خدماتنا باشتراك فقط، ما عندنا زيارة منفردة.</span></h2>
        <ul class="dar-incl"><li>تقييم الحالة قبل البدء</li><li>نفس الكادر طول المدة</li><li>تقارير دورية للأسرة</li><li>الدفع خلال 24 ساعة بعد تقديم الخدمة</li></ul><figure class="dar-plan-photo"><?= $pic('physio', '', true, '(max-width:1023px) 100vw, 30vw') ?></figure></div>
      <?php foreach ($K['plans'] as $i => [$v, $t, $s, $p]): ?>
      <div class="card card--plan span-4 <?= $i ? 'start-9 is-featured' : 'start-5' ?>"><h3><?= e($t) ?></h3><p class="muted"><?= e($s) ?></p><p><?= e($p) ?></p><?= $quiz('اختر ' . $t, $i ? 'btn btn--primary' : 'btn btn--secondary', '', $v) ?></div>
      <?php endforeach; ?>
    </div>
  </section>

  <?= $faqSec(array_slice($data['faq'], 0, 6)) ?>
  <?= $book() ?>

<?php elseif ($page === 'services'): ?>
  <?= $head('خدماتنا', $K['lead']['services'] . ' في جميع مناطق المملكة.', [[null, 'خدماتنا']], 'plan') ?>
  <section class="section"><div class="wrap"><div class="section-head"><h2>الأقسام <span class="muted"><?= $items ?> خدمة في ستة أقسام.</span></h2></div><?= $rowsList($sections) ?></div></section>
  <?= $book() ?>

<?php elseif ($page === 'section'): ?>
  <?= $head($sec['name'], $K['secLead']($sec), [['/services', 'خدماتنا'], [null, $sec['name']]], $secImg[$sec['key']] ?? 'plan') ?>
  <section class="section"><div class="wrap grid grid--top">
    <div class="span-7 dar-items">
    <?php foreach ($sec['items'] as $it): ?>
      <article class="dar-item"><h2><?= e($it['title']) ?></h2><p><?= e($it['description']) ?></p>
        <?php if (!empty($it['includes'])): ?><h3>تشمل</h3><ul class="dar-incl"><?php foreach ($it['includes'] as $x): ?><li><?= e($x) ?></li><?php endforeach; ?></ul><?php endif; ?>
        <?php if (!empty($it['suitable_for'])): ?><h3>تناسب</h3><p class="muted"><?= e(implode('، ', $it['suitable_for'])) ?></p><?php endif; ?>
      </article>
    <?php endforeach; ?>
    </div>
    <aside class="span-4 start-9 dar-side"><div class="card"><h3><?= e($sec['name']) ?></h3><p class="muted">باشتراك من شهر حتى سنة، مع خطة رعاية وتقارير دورية للأسرة.</p><div class="btn-row"><?= $quiz('اطلب الخدمة', 'btn btn--primary', $sec['name']) ?><?= $call() ?></div></div></aside>
  </div></section>
  <section class="section surface"><div class="wrap"><div class="section-head"><h2>أقسام أخرى</h2></div><?= $rowsList(array_filter($sections, fn($s) => $s['slug'] !== $sec['slug'])) ?></div></section>

<?php elseif ($page === 'about'): ?>
  <?= $head('من نحن', $K['lead']['about'], [[null, 'من نحن']], 'majlis') ?>
  <section class="section"><div class="wrap grid grid--top"><div class="span-7 dar-prose">
    <?php foreach ($K['about'] as [$t, $p]): ?><h2><?= e($t) ?></h2><p><?= e($p) ?></p><?php endforeach; ?><h2>رؤية المملكة 2030</h2><p><?= e($K['vision']) ?></p>
  </div></div></section>
  <?= $book() ?>

<?php elseif ($page === 'faq'): ?>
  <?= $head('الأسئلة الشائعة', $K['lead']['faq'], [[null, 'الأسئلة الشائعة']]) ?>
  <?= $faqSec($data['faq']) ?>
  <?= $book() ?>

<?php elseif ($page === 'contact'): ?>
  <?= $head('تواصل معنا', $K['lead']['contact'], [[null, 'تواصل معنا']]) ?>
  <?= $book() ?>

<?php else: ?>
  <?= $head('الصفحة غير موجودة', $K['lead']['notfound'], [[null, 'غير موجودة']]) ?>
  <section class="section"><div class="wrap"><a class="btn btn--primary" href="<?= e($u('/')) ?>">العودة للرئيسية<?= $arrow ?></a></div></section>
<?php endif; ?>
</main>

<footer class="footer closing footer--dark ground-inverse" id="contact" aria-labelledby="close-h">
  <div class="wrap">
    <div class="closing__cta close--photo">
      <div class="dar-close-head"><div><h2 id="close-h">اطلب الرعاية لأهلك</h2><p class="t-small">على مدار الساعة، في جميع مناطق المملكة.</p></div><?= $quiz('اطلب الرعاية') ?></div>
      <div class="dar-close-photo"><?= $pic('child', '', true, '(max-width:1023px) 100vw, 1200px') ?></div>
    </div>
    <div class="closing__links">
      <div class="grid">
        <div class="span-4 stack-5"><?= $logo ?><p class="footer__lede">رعاية صحية منزلية باشتراك من شهر حتى سنة.</p></div>
        <div class="span-2 start-5 footer__col"><h4>الرعاية اليومية</h4><ul><?php foreach (array_slice($sections, 0, 3) as $s): ?><li><a href="<?= e($u('/services/' . $s['slug'])) ?>"><?= e($s['name']) ?></a></li><?php endforeach; ?></ul></div>
        <div class="span-2 footer__col"><h4>رعاية متخصصة</h4><ul><?php foreach (array_slice($sections, 3) as $s): ?><li><a href="<?= e($u('/services/' . $s['slug'])) ?>"><?= e($s['name']) ?></a></li><?php endforeach; ?></ul></div>
        <div class="span-2 footer__col"><h4>المركز</h4><ul><?php foreach ($nav as [$h, $t]): if ($h === '/') continue; ?><li><a href="<?= e($u($h)) ?>"><?= e($t) ?></a></li><?php endforeach; ?></ul></div>
        <div class="span-2 footer__col"><h4>تواصل</h4><ul><li><a href="<?= e($wa) ?>" target="_blank" rel="noopener">واتساب</a></li><li><a href="<?= e($tel) ?>"><bdi dir="ltr"><?= e($shown) ?></bdi></a></li></ul></div>
      </div>
      <div class="footer__legal"><span>&copy; <?= date('Y') ?> <?= e(BRAND) ?> للخدمات الطبية المنزلية</span><?= $K['pay'] ?></div>
    </div>
  </div>
</footer>

<?= $K['tail'] ?>
<script type="module" src="<?= $tk ?>system.js"></script>
<script type="module" src="<?= $tk ?>motion/motion.js"></script>
<script type="module" src="<?= $tk ?>layout/layout.js"></script>
<script>(function(){var f=document.getElementById('dar-form');if(!f)return;f.addEventListener('submit',function(e){e.preventDefault();
var BASE=<?= json_encode($waBase, JSON_UNESCAPED_UNICODE) ?>,CODE=<?= json_encode((string) $rep['code']) ?>,PHONE=<?= json_encode((string) $rep['phone']) ?>;
var g=function(id){return document.getElementById(id).value.trim()},l=[BASE],n=g('dar-name'),s=g('dar-svc');if(n)l.push('الاسم: '+n);if(s)l.push('الخدمة: '+s);l.push('المدة: '+g('dar-dur'));l.push('المدينة: '+g('dar-city'));
var url='https://wa.me/'+PHONE+'?text='+encodeURIComponent(l.join('\n')+'\n('+CODE+')');
if(navigator.sendBeacon){var d=new FormData();d.append('e','quiz');d.append('p',location.pathname);d.append('s',s);navigator.sendBeacon('/e',d)}
window.open(url,'_blank','noopener')||(location.href=url)})})();</script>
</body>
</html>
