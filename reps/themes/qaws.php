<?php
/*
 * Theme «قوس» (care7) — one page, built from the "Morrow Form" studio concept Mahmoud's Pinterest search turned up (19 Dec 2026):
 * a full-bleed scene with a centred thin headline and one accent word in a second face, a sand section where arched cards overlap
 * a large interior photo, and a closing scene framed by arched windows. Afnan's content, not the studio's: services, pillars, steps,
 * subscription, FAQ. Same rules as every rep site: speaks only as «مركز أفنان الفائقة», the rep's number only, the rep's pixels only,
 * every WhatsApp text ends with the site code, noindex, texts come from data.json / _kit.php. Photos: reps/img/d7 (ChatGPT, emblem on the scrubs).
 */
if (!isset($rep, $data, $I)) { http_response_code(404); exit; }
if ($page !== 'home') { header('Location: ' . $u('/'), true, 302); exit; }
require __DIR__ . '/_kit.php';

$P = ['hero' => [1366, 911], 'majlis' => [1366, 911], 'close' => [1366, 911], 'c-nurse' => [683, 1025], 'c-elder' => [683, 1025], 'c-rehab' => [683, 1025]];
$pic = function (string $n, string $alt = '', bool $lazy = true, string $sizes = '100vw') use ($P): string {
    [$w, $h] = $P[$n]; $p = '/img/d7/' . $n;
    return '<img src="' . $p . '.webp" srcset="' . $p . '-800.webp ' . min(800, $w) . 'w, ' . $p . '.webp ' . $w . 'w" sizes="' . $sizes . '" width="' . $w . '" height="' . $h . '" alt="' . e($alt) . '" decoding="async"' . ($lazy ? ' loading="lazy"' : ' fetchpriority="high"') . '>';
};
$bySec = []; foreach ($sections as $s) { $bySec[$s['key']] = $s; }
$quiz = fn(string $txt, string $cls = 'btn', string $svc = '', string $dur = ''): string =>
    '<a class="' . $cls . '" href="' . e($wa) . '" target="_blank" rel="noopener" data-quiz' . ($svc ? ' data-svc="' . e($svc) . '"' : '') . ($dur ? ' data-dur="' . e($dur) . '"' : '') . '><span>' . e($txt) . '</span></a>';
$call = fn(string $cls = 'btn btn-o'): string => '<a class="' . $cls . '" href="' . e($tel) . '">' . $I['tel'] . '<bdi dir="ltr">' . e($shown) . '</bdi></a>';
$cards = [['nurse', 'c-nurse', 'ممرضة من المركز تجهّز أدوية مريضة في بيتها'], ['elder', 'c-elder', 'ممرضة من المركز تساعد مسنّة على المشي في بيتها'], ['rehab', 'c-rehab', 'أخصائي علاج طبيعي من المركز مع مريض في بيته']];
$links = [['#services', 'خدماتنا'], ['#how', 'كيف نبدأ'], ['#plans', 'الاشتراك'], ['#faq', 'الأسئلة الشائعة']];

echo $K['head']('qaws', '#2f271e', $K['fonts']('family=IBM+Plex+Sans+Arabic:wght@300;400;500;600&family=Amiri:ital@0;1'));
?>
<body class="qw">
<a class="skip" href="#main">تخطَّ إلى المحتوى</a>
<header class="hdr"><div class="wrap hdr-in">
  <a class="brand" href="<?= e($u('/')) ?>"><img src="/img/mark.png" alt="" width="46" height="40"><span><b><?= e(BRAND) ?></b><small>للخدمات الطبية المنزلية</small></span></a>
  <nav class="nav" aria-label="أقسام الصفحة"><?php foreach ($links as [$h, $t]): ?><a href="<?= $h ?>"><?= e($t) ?></a><?php endforeach; ?></nav>
  <?= $quiz('اطلب الرعاية', 'btn btn-s') ?>
</div></header>

<main id="main">
<section class="hero">
  <div class="hero-bg"><?= $pic('hero', 'ممرضة من المركز تدخل فناء بيت بأقواس نجدية في الصباح', false) ?></div>
  <div class="wrap hero-in">
    <h1>رعاية طبية..<br>وأنت في <em>بيتك</em></h1>
    <p><?= e($K['tagline']) ?></p>
    <div class="acts"><?= $quiz('اطلب الرعاية') ?><a class="btn btn-o" href="#services"><span>خدماتنا</span></a></div>
  </div>
</section>

<section class="sel" id="services">
  <div class="sel-bg"><?= $pic('majlis', 'ممرضة من المركز تقيس ضغط مسنّ في مجلس بيته') ?></div>
  <div class="wrap">
    <p class="eyebrow rv"><span>خدمات مختارة</span><i></i></p>
    <div class="cards"><?php foreach ($cards as [$k, $img, $alt]): if (!isset($bySec[$k])) continue; $s = $bySec[$k]; ?>
      <a class="card rv" href="<?= e($wa) ?>" target="_blank" rel="noopener" data-quiz data-svc="<?= e($s['name']) ?>"><figure><?= $pic($img, $alt, true, '(max-width:760px) 78vw, 30vw') ?></figure><span class="cap"><b><?= e($s['name']) ?></b><em><?= e($s['short']) ?></em></span></a>
    <?php endforeach; ?></div>
  </div>
</section>

<section class="sec all"><div class="wrap">
  <div class="sh rv"><h2>ستة أقسام، كلها <em>في البيت</em></h2><p><?= e($K['lead']['services']) ?></p></div>
  <ul class="rows"><?php foreach ($sections as $i => $s): ?>
    <li class="rv"><span class="n"><?= sprintf('%02d', $i + 1) ?></span>
      <div class="r-t"><b><?= e($s['name']) ?></b><small><?= e($s['short']) ?></small></div>
      <p class="r-i"><?= e(implode('، ', array_map(fn($it) => $it['title'], $s['items']))) ?></p>
      <?= $quiz('اطلب', 'btn btn-l', $s['name']) ?></li>
  <?php endforeach; ?></ul>
</div></section>

<section class="sec why"><div class="wrap">
  <div class="sh c rv"><h2>رعاية <em>مطمئنة</em> من أول يوم</h2></div>
  <ul class="pill"><?php foreach ($K['why'] as [$ic, $t, $p]): ?><li class="rv"><span class="arch"><?= $I[$ic] ?? '' ?></span><b><?= e($t) ?></b><small><?= e($p) ?></small></li><?php endforeach; ?></ul>
</div></section>

<section class="sec how" id="how"><div class="wrap">
  <div class="sh rv"><h2>أربع خطوات، <em>ويبدأ الكادر</em></h2></div>
  <ol class="steps"><?php foreach ($K['steps'] as $i => [$t, $p]): ?><li class="rv"><span class="n"><?= $i + 1 ?></span><b><?= e($t) ?></b><small><?= e($p) ?></small></li><?php endforeach; ?></ol>
</div></section>

<section class="sec plans-s" id="plans"><div class="wrap">
  <div class="sh c rv"><h2>اشتراك من شهر <em>حتى سنة</em></h2><p>خدماتنا باشتراك فقط، حتى يكون للحالة فريق ثابت وخطة متابعة واضحة. ولا نقدّم زيارات منفردة.</p></div>
  <div class="plans"><?php foreach ($K['plans'] as [$v, $t, $s, $p]): ?>
    <div class="plan rv"><span class="tag"><?= e($v) ?></span><b><?= e($t) ?></b><em><?= e($s) ?></em><p><?= e($p) ?></p><?= $quiz('اطلب ' . $t, 'btn btn-d', '', $v) ?></div>
  <?php endforeach; ?></div>
  <div class="pay-row rv"><span>طرق الدفع</span><?= $K['pay'] ?></div>
</div></section>

<section class="sec faq" id="faq"><div class="wrap faq-g">
  <div class="sh rv"><h2>أسئلة <em>تتكرر علينا</em></h2><p>لو سؤالك مو هنا، راسلنا على واتساب ونرد عليك.</p><?= $quiz('اسألنا على واتساب', 'btn btn-d') ?></div>
  <?= $K['faq'](array_slice($data['faq'], 0, 6), 'k-faq rv') ?>
</div></section>

<section class="close">
  <div class="close-bg"><?= $pic('close', '') ?></div>
  <div class="wrap close-in rv">
    <h2>خلّنا نرتّب رعاية أهلك <em>من اليوم</em></h2>
    <p>نرد عليك على واتساب أو بالاتصال، على مدار الساعة.</p>
    <div class="acts"><?= $quiz('اطلب الرعاية') ?><?= $call() ?></div>
  </div>
</section>
</main>

<footer class="ftr"><div class="wrap ftr-g">
  <div class="f-about"><a class="brand" href="<?= e($u('/')) ?>"><img src="/img/mark.png" alt="" width="46" height="40" loading="lazy"><span><b><?= e(BRAND) ?></b><small>للخدمات الطبية المنزلية</small></span></a>
    <p><?= e($K['tagline']) ?></p><?= $K['pay'] ?></div>
  <div><h4>محتوى الصفحة</h4><ul><?php foreach ($links as [$h, $t]): ?><li><a href="<?= $h ?>"><?= e($t) ?></a></li><?php endforeach; ?></ul></div>
  <div><h4>تواصل معنا</h4><ul>
    <li><a href="<?= e($wa) ?>" target="_blank" rel="noopener">واتساب: <bdi dir="ltr"><?= e($shown) ?></bdi></a></li>
    <li><a href="<?= e($tel) ?>">اتصال: <bdi dir="ltr"><?= e($shown) ?></bdi></a></li>
    <li>على مدار الساعة، طوال الأسبوع</li>
    <li>جميع مناطق المملكة</li>
  </ul></div>
</div><div class="wrap ftr-b"><span>© <?= date('Y') ?> <?= e(BRAND) ?> للخدمات الطبية المنزلية</span></div></footer>

<?= $K['tail'] ?>
<script>(function(){var h=document.querySelector('.hdr');var sc=function(){h.classList.toggle('scrolled',scrollY>40)};addEventListener('scroll',sc,{passive:true});sc()})();</script>
</body>
</html>
