<?php
/*
 * Theme «نخيل» (care5) — built from the andalusiaegypt.com home page, with Afnan's identity.
 * Kept from the reference: glass pill menu over a full-bleed photo, a search bar on the hero's lower edge, a side
 * "request now" tab, a booking card (photo + form), an about split with two photos and the eight-point star,
 * a gold band with a phone, a team carousel, a sage section, two moving photo rows, service cards on a lattice,
 * a sage call-to-action with a cut-out nurse, and a white footer with a sage bar.
 * Left out on purpose: doctors' names and photos, blog, reviews, careers (nothing real to show for them here).
 * Same rules as every rep site: speaks only as «مركز أفنان الفائقة», rep's number only, rep's pixels only,
 * the WhatsApp text ends with the site code, texts come from data.json / _kit.php. Photos: reps/img/d5 (ChatGPT, emblem embroidered on the scrubs).
 */
if (!isset($rep, $data, $I)) { http_response_code(404); exit; }
require __DIR__ . '/_kit.php';

$P = [
    'hero' => [1366, 911], 'physio' => [1366, 911], 'meds' => [1366, 911],
    'baby' => [1024, 1536], 'portrait' => [1024, 1536], 'court' => [1024, 1536], 'grand' => [1024, 1536], 'door' => [1024, 1536], 'cut' => [1024, 1536],
];
$pic = function (string $n, string $alt = '', string $cls = '', bool $lazy = true, string $sizes = '(max-width:760px) 100vw, 50vw') use ($P): string {
    [$w, $h] = $P[$n]; $p = '/img/d5/' . $n;
    return '<img' . ($cls ? ' class="' . $cls . '"' : '') . ' src="' . $p . '.webp" srcset="' . $p . '-800.webp ' . ($n === 'cut' ? 400 : 800) . 'w, ' . $p . '.webp ' . $w . 'w" sizes="' . $sizes . '" width="' . $w . '" height="' . $h . '" alt="' . e($alt) . '" decoding="async"' . ($lazy ? ' loading="lazy"' : ' fetchpriority="high"') . '>';
};
$bySec = []; foreach ($sections as $s) { $bySec[$s['key']] = $s; }
$quiz = fn(string $txt, string $cls = 'btn btn-g', string $svc = ''): string =>
    '<a class="' . $cls . '" href="' . e($wa) . '" target="_blank" rel="noopener" data-quiz' . ($svc ? ' data-svc="' . e($svc) . '"' : '') . '><span>' . e($txt) . '</span>' . $K['arrow'] . '</a>';
$call = fn(string $cls = 'btn btn-w'): string => '<a class="' . $cls . '" href="' . e($tel) . '">' . $I['tel'] . '<bdi dir="ltr">' . e($shown) . '</bdi></a>';
$star = '<svg class="star" viewBox="0 0 100 100" aria-hidden="true"><g fill="none" stroke="currentColor" stroke-width="1.4"><rect x="20" y="20" width="60" height="60"/><rect x="20" y="20" width="60" height="60" transform="rotate(45 50 50)"/><circle cx="50" cy="50" r="17"/></g></svg>';
$chip = fn(string $t): string => '<span class="chip">' . e($t) . '</span>';

/* line icons for the six sections */
$ico = [
    'med' => '<path d="M6 3v5a4 4 0 0 0 8 0V3M10 12v2.5a5 5 0 0 0 10 0V13"/><circle cx="20" cy="11" r="2"/>',
    'nurse' => '<path d="M20.4 5.6a5 5 0 0 0-7.4 0L12 6.6l-1-1a5 5 0 0 0-7.4 6.8L12 21l8.4-8.6a5 5 0 0 0 0-6.8z"/><path d="M4 12h4l1.6-2.5 2.6 5 1.8-2.5H20"/>',
    'elder' => '<circle cx="10" cy="4.5" r="2"/><path d="M10 8v6l-3 7M10 14l3 7M10 10l-3.5 2M10 10l4 1.5M17.5 12v9M17.5 12a1.8 1.8 0 0 1 1.8-1.8"/>',
    'kids' => '<circle cx="12" cy="8" r="4"/><path d="M5 21c.8-3.8 3.6-6 7-6s6.2 2.2 7 6M10.6 8h.01M13.4 8h.01"/>',
    'rehab' => '<path d="M22 12h-4l-3 8-6-16-3 8H2"/>',
    'lab' => '<path d="M9 3h6M10 3v6l-5.4 9.4A2 2 0 0 0 6.3 21.5h11.4a2 2 0 0 0 1.7-3.1L14 9V3M7.2 15h9.6"/>',
];
$icon = fn(string $k): string => '<svg class="si" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . ($ico[$k] ?? $ico['nurse']) . '</svg>';

$svcCard = fn(array $s): string => '<a class="svc rv" href="' . e($u('/services/' . $s['slug'])) . '">' . $star . '<span class="ic">' . $icon($s['key']) . '</span><b>' . e($s['name']) . '</b><p>' . e($K['secLead']($s)) . '</p><span class="more">اقرأ المزيد ' . $I['arrow'] . '</span></a>';

$pghero = fn(string $title, string $lead, array $trail, string $photo = 'hero'): string =>
    '<section class="pg"><div class="pg-bg">' . $pic($photo, '', '', false, '100vw') . '</div><div class="wrap pg-in">' . $crumbs($trail) . '<h1>' . e($title) . '</h1><p>' . e($lead) . '</p></div></section>';

$faqBlock = fn(array $list, string $title = 'أسئلة تتكرر علينا'): string => '<section class="sec faq" id="faq"><div class="wrap faq-g"><div class="sh rv">' . $chip('أسئلة شائعة') . '<h2>' . e($title) . '</h2><p>لو سؤالك مو هنا، راسلنا على واتساب ونرد عليك.</p>' . $quiz('اسألنا على واتساب', 'btn btn-o') . '</div>' . $K['faq']($list, 'k-faq rv') . '</div></section>';

$plans = '<section class="sec plans-s"><div class="wrap"><div class="sh c rv">' . $chip('الاشتراك') . '<h2>اشتراك من شهر حتى سنة</h2><p>خدماتنا باشتراك فقط، حتى يكون للحالة فريق ثابت وخطة متابعة واضحة. ولا نقدّم زيارات منفردة.</p></div><div class="plans">';
foreach ($K['plans'] as $i => [$v, $t, $s, $p]) {
    $plans .= '<div class="plan rv' . ($i ? ' alt' : '') . '">' . $star . '<span class="tag">' . e($v) . '</span><b>' . e($t) . '</b><small>' . e($s) . '</small><p>' . e($p) . '</p>' . $quiz('اطلب ' . $t, $i ? 'btn btn-g' : 'btn btn-o') . '</div>';
}
$plans .= '</div><div class="pay-row rv"><span>طرق الدفع</span>' . $K['pay'] . '</div></div></section>';

$cta = '<section class="cta-s"><div class="wrap"><div class="cta rv"><div class="cta-art" aria-hidden="true"><i></i><i></i><i></i>' . $pic('cut', '', '', true, '(max-width:760px) 60vw, 26vw') . '</div>'
    . '<div class="cta-t"><h2>ابدأ رعاية أهلك اليوم</h2><p>' . e($K['tagline']) . '</p><div class="acts">' . $quiz('اطلب الآن', 'btn btn-g') . $call('btn btn-w') . '</div></div></div></div></section>';

$cities = ['الرياض', 'جدة', 'مكة المكرمة', 'المدينة المنورة', 'الدمام', 'الخبر', 'القصيم', 'أبها', 'تبوك', 'حائل', 'جازان', 'نجران', 'الباحة', 'الجوف', 'عرعر', 'مدينة أخرى'];
$opts = fn(array $list, string $ph): string => '<option value="">' . e($ph) . '</option>' . implode('', array_map(fn($x) => '<option>' . e($x) . '</option>', $list));
$secNames = array_map(fn($s) => $s['name'], $sections);
$durs = ['شهري', 'سنوي', 'مو متأكد'];
$whos = ['لي أنا', 'لأبوي أو أمي', 'لزوجي أو زوجتي', 'لطفلي', 'لشخص ثاني'];

$team = [
    ['nurse', 'ممرض وممرضة', 'تمريض منزلي وممرضة مقيمة'],
    ['elder', 'مرافق رعاية يومية', 'رعاية كبار السن ومرافقتهم'],
    ['rehab', 'أخصائي علاج طبيعي', 'جلسات وبرامج تأهيل'],
    ['med', 'طبيب منزلي', 'الطبيب والاستشارات'],
    ['lab', 'فني سحب عينات', 'تحاليل وأشعة في البيت'],
    ['kids', 'رعاية الأم والمولود', 'رعاية ما بعد الولادة'],
];
$sample = $waBase . "\nالخدمة: " . ($bySec['nurse']['name'] ?? 'التمريض المنزلي') . "\nالرعاية: لأبوي أو أمي\nالمدة: شهري\nالمدينة: الرياض\n(" . $K['code'] . ')';
$rowA = ['hero', 'court', 'meds', 'grand', 'physio']; $rowB = ['door', 'baby', 'portrait', 'meds', 'court'];
$strip = function (array $row) use ($pic): string { $h = ''; foreach (array_merge($row, $row) as $n) { $h .= '<li>' . $pic($n, '', '', true, '360px') . '</li>'; } return $h; };

$isHome = $page === 'home';
echo $K['head']('nakheel', '#3f5640', $K['fonts']('family=Alexandria:wght@400;500;600;700'));
?>
<body class="nk p-<?= e($page) ?>">
<a class="skip" href="#main">تخطَّ إلى المحتوى</a>
<header class="hdr<?= $isHome ? ' over' : '' ?>"><div class="wrap hdr-in">
  <a class="brand" href="<?= e($u('/')) ?>"><img src="/img/mark.png" alt="" width="46" height="40"><span><b><?= e(BRAND) ?></b><small>للخدمات الطبية المنزلية</small></span></a>
  <nav class="nav" aria-label="القائمة الرئيسية"><?php foreach ($nav as [$h, $t]): ?><a href="<?= e($u($h)) ?>"<?= $cur === $h ? ' aria-current="page"' : '' ?>><?= e($t) ?></a><?php endforeach; ?></nav>
  <div class="hdr-e"><a class="hdr-tel" href="<?= e($tel) ?>"><?= $I['tel'] ?><bdi dir="ltr"><?= e($shown) ?></bdi></a><?= $K['menuBtn']('menu-btn') ?></div>
</div></header>
<a class="side-tab" href="<?= e($wa) ?>" target="_blank" rel="noopener" data-quiz>اطلب الآن</a>

<main id="main">
<?php if ($isHome): ?>
<section class="hero">
  <div class="hero-bg"><?= $pic('hero', 'ممرضة من المركز تقيس ضغط مسنّ في مجلس بيته', '', false, '100vw') ?></div>
  <div class="wrap hero-in"><div class="hero-t">
    <?= $chip('رعاية طبية منزلية · جميع مناطق المملكة') ?>
    <h1>رعاية أهلكم في البيت<br><em>بفريق ثابت ومرخّص</em></h1>
    <p><?= e($K['tagline']) ?></p>
  </div></div>
  <div class="wrap"><form class="finder" data-finder aria-label="اطلب الخدمة">
    <label class="f-fld"><span class="f-ic"><?= $I['team'] ?></span><span class="f-tx"><b>الخدمة</b><select name="svc"><?= $opts($secNames, 'اختر الخدمة') ?></select></span></label>
    <label class="f-fld"><span class="f-ic"><?= $I['pin'] ?></span><span class="f-tx"><b>المدينة</b><select name="city"><?= $opts($cities, 'اختر المدينة') ?></select></span></label>
    <label class="f-fld"><span class="f-ic"><?= $I['cal'] ?></span><span class="f-tx"><b>مدة الاشتراك</b><select name="dur"><?= $opts($durs, 'شهري أو سنوي') ?></select></span></label>
    <a class="btn btn-g f-go" href="<?= e($wa) ?>" target="_blank" rel="noopener" data-send><?= $I['wa'] ?><span>اطلب</span></a>
  </form></div>
</section>

<section class="sec book-s"><div class="wrap"><div class="book rv">
  <div class="book-ph"><?= $pic('door', 'ممرضة من المركز تصل إلى باب بيت العائلة', '', true, '(max-width:860px) 100vw, 40vw') ?><div class="book-cap"><small>اطلب الآن</small><b>اطلب اشتراكك بسهولة</b><span>نرد عليك على واتساب أو بالاتصال، على مدار الساعة</span></div></div>
  <form class="book-f" data-finder aria-labelledby="bk-h">
    <span class="ey">طلب سريع</span><h2 id="bk-h">اطلب الرعاية</h2><p class="mut">املأ البيانات، ويفتح واتساب برسالة جاهزة يرد عليها الفريق الطبي.</p>
    <div class="grid2">
      <label class="fld"><span>الاسم</span><input name="name" type="text" autocomplete="name" placeholder="اكتب اسمك" maxlength="60"></label>
      <label class="fld"><span>الخدمة</span><select name="svc"><?= $opts($secNames, 'اختر الخدمة') ?></select></label>
      <label class="fld"><span>الرعاية لمين؟</span><select name="who"><?= $opts($whos, 'اختر') ?></select></label>
      <label class="fld"><span>المدينة</span><select name="city"><?= $opts($cities, 'اختر المدينة') ?></select></label>
      <label class="fld"><span>مدة الاشتراك</span><select name="dur"><?= $opts($durs, 'شهري أو سنوي') ?></select></label>
      <label class="fld"><span>ملاحظات</span><input name="note" type="text" placeholder="عن الحالة باختصار (اختياري)" maxlength="160"></label>
    </div>
    <a class="btn btn-g btn-wide" href="<?= e($wa) ?>" target="_blank" rel="noopener" data-send><?= $I['wa'] ?><span>أرسل الطلب على واتساب</span></a>
  </form>
</div></div></section>

<section class="sec about-s"><div class="wrap about">
  <div class="about-t rv"><?= $chip('من نحن') ?><h2>مركز أفنان الفائقة..<br><em>رعاية طبية في بيتكم</em></h2>
    <p><?= e($K['about'][0][1]) ?></p>
    <b class="lbl">ركائز الرعاية لدينا:</b>
    <ul class="dots"><?php foreach ($K['why'] as [, $t, $p]): ?><li><b><?= e($t) ?>:</b> <?= e($p) ?></li><?php endforeach; ?></ul>
    <p><?= e($K['about'][2][1]) ?></p>
    <a class="btn btn-o" href="<?= e($u('/about')) ?>"><span>اعرف المزيد</span><?= $K['arrow'] ?></a>
  </div>
  <div class="about-ph rv" aria-hidden="true"><?= $star ?><figure class="p1"><?= $pic('grand', '', '', true, '(max-width:860px) 50vw, 22vw') ?></figure><figure class="p2"><?= $pic('court', '', '', true, '(max-width:860px) 50vw, 22vw') ?></figure></div>
</div></section>

<section class="sec band-s"><div class="wrap"><div class="band rv">
  <div class="band-t"><?= $chip('من جوالك') ?><h2>اطلب الرعاية من جوالك<br>في ثلاث خطوات</h2>
    <p>اختر الخدمة، وحدد لمين الرعاية ومدة الاشتراك والمدينة، وتنفتح محادثة واتساب برسالة جاهزة يرد عليها الفريق الطبي.</p>
    <?= $quiz('ابدأ الطلب', 'btn btn-w') ?></div>
  <div class="mock" aria-hidden="true"><div class="dev"><div class="isl"></div>
    <div class="chat-h"><img src="/img/mark.png" alt="" width="34" height="30" loading="lazy"><span><b><?= e(BRAND) ?></b><small><bdi dir="ltr"><?= e($shown) ?></bdi></small></span></div>
    <div class="chat-b"><span class="day">مثال على الرسالة الجاهزة</span><p class="bub"><?= nl2br(e($sample)) ?><i>الآن ✓✓</i></p></div>
    <div class="chat-f"><span>اكتب رسالة</span><i><?= $I['wa'] ?></i></div>
  </div></div>
</div></div></section>

<section class="sec team-s"><div class="wrap">
  <div class="sh row rv"><div><?= $chip('كادرنا') ?><h2>كوادر لكل حالة في البيت</h2><p>أكثر من <?= $staff ?> من الكوادر الصحية المرخّصة، ونختار لكل حالة الكادر المناسب لها.</p></div>
    <div class="arr"><button type="button" data-scroll="-1" aria-label="السابق"><?= $I['arrow'] ?></button><button type="button" data-scroll="1" aria-label="التالي"><?= $I['arrow'] ?></button></div></div>
  <div class="team">
    <div class="feat rv"><?= $pic('portrait', 'ممرضة من المركز', '', true, '(max-width:760px) 80vw, 300px') ?><div class="feat-t"><b>ممرض أو ممرضة</b><span>حسب تفضيلكم</span><?= $quiz('اطلب الآن', 'btn btn-g btn-wide', $bySec['nurse']['name'] ?? '') ?></div></div>
    <div class="t-rail" data-rail><?php foreach ($team as [$k, $role, $sub]): if (!isset($bySec[$k])) continue; ?>
      <div class="tc"><?= $star ?><span class="av"><?= $icon($k) ?></span><b><?= e($role) ?></b><small><?= e($sub) ?></small>
        <a class="loc" href="<?= e($u('/services/' . $bySec[$k]['slug'])) ?>"><?= $I['pin'] ?><span><?= e($bySec[$k]['name']) ?></span></a>
        <?= $quiz('اطلب', 'btn btn-g btn-wide', $bySec[$k]['name']) ?></div>
    <?php endforeach; ?></div>
  </div>
</div></section>

<section class="sec steps-s"><div class="wrap steps">
  <div class="steps-ph rv"><?= $pic('physio', 'أخصائي علاج طبيعي من المركز مع مريض في بيته', '', true, '(max-width:860px) 100vw, 45vw') ?><div class="cap"><span class="chip">كيف نبدأ</span><b>من أول رسالة إلى أول يوم رعاية</b></div></div>
  <div class="steps-l"><div class="sh rv"><?= $chip('خطوات البدء') ?><h2>أربع خطوات وتبدأ الرعاية</h2></div>
    <ol><?php foreach ($K['steps'] as $i => [$t, $p]): ?><li class="rv"><?= $star ?><span class="n"><?= $i + 1 ?></span><span><b><?= e($t) ?></b><small><?= e($p) ?></small></span></li><?php endforeach; ?></ol>
  </div>
</div></section>

<section class="strips" aria-hidden="true"><ul class="sr a"><?= $strip($rowA) ?></ul><ul class="sr b"><?= $strip($rowB) ?></ul></section>

<section class="sec svcs-s"><div class="wrap">
  <div class="sh c rv"><?= $chip('خدماتنا') ?><h2>الخدمات الطبية المنزلية</h2><p><?= e($K['lead']['services']) ?></p></div>
  <div class="svcs"><?php foreach ($sections as $s) echo $svcCard($s); ?></div>
  <div class="line-link rv"><a href="<?= e($u('/services')) ?>">عرض كل الخدمات <?= $I['arrow'] ?></a></div>
</div></section>

<?= $plans ?>
<?= $faqBlock(array_slice($data['faq'], 0, 6)) ?>
<?= $cta ?>

<?php elseif ($page === 'services'): ?>
<?= $pghero('خدماتنا', $K['lead']['services'] . ' في جميع مناطق المملكة.', [[null, 'خدماتنا']], 'meds') ?>
<section class="sec svcs-s"><div class="wrap"><div class="svcs"><?php foreach ($sections as $s) echo str_replace('</b>', '</b><em class="cnt">' . (count($s['items']) > 2 ? count($s['items']) . ' خدمات' : (count($s['items']) === 2 ? 'خدمتان' : 'خدمة واحدة')) . '</em>', $svcCard($s)); ?></div></div></section>
<?= $plans ?>
<?= $cta ?>

<?php elseif ($page === 'section'): ?>
<?php $secPh = ['rehab' => 'physio', 'kids' => 'meds', 'elder' => 'hero', 'nurse' => 'meds', 'med' => 'hero', 'lab' => 'meds'][$sec['key']] ?? 'hero'; ?>
<?= $pghero($sec['name'], $K['secLead']($sec), [['/services', 'خدماتنا'], [null, $sec['name']]], $secPh) ?>
<section class="sec"><div class="wrap svc-l">
  <div class="svc-main">
  <?php foreach ($sec['items'] as $it): ?>
    <article class="blk rv"><?= $star ?><h2><?= e($it['title']) ?></h2><p class="desc"><?= e($it['description']) ?></p>
      <?php if (!empty($it['includes'])): ?><h3>تشمل</h3><ul class="ticks"><?php foreach ($it['includes'] as $x): ?><li><?= $I['check'] ?><span><?= e($x) ?></span></li><?php endforeach; ?></ul><?php endif; ?>
      <?php if (!empty($it['suitable_for'])): ?><h3>تناسب</h3><ul class="tags"><?php foreach ($it['suitable_for'] as $x): ?><li><?= e($x) ?></li><?php endforeach; ?></ul><?php endif; ?>
    </article>
  <?php endforeach; ?>
    <div class="blk rv"><h2>كيف تبدأ</h2><ol class="flow"><?php foreach ($K['steps'] as [$t, $p]): ?><li><b><?= e($t) ?></b><span><?= e($p) ?></span></li><?php endforeach; ?></ol></div>
  </div>
  <aside class="side rv"><div class="side-c"><span class="ic"><?= $icon($sec['key']) ?></span><h3>اطلب <?= e($sec['name']) ?></h3><p>باشتراك من شهر حتى سنة، بخطة رعاية واضحة وفريق ثابت يتابع الحالة.</p>
    <?= $quiz('راسلنا على واتساب', 'btn btn-g btn-wide', $sec['name']) ?><?= $call('btn btn-o btn-wide') ?></div></aside>
</div></section>
<section class="sec svcs-s"><div class="wrap"><div class="sh rv"><h2>أقسام أخرى قد تحتاجونها</h2></div><div class="svcs"><?php foreach ($sections as $s) { if ($s['slug'] !== $sec['slug']) echo $svcCard($s); } ?></div></div></section>

<?php elseif ($page === 'about'): ?>
<?= $pghero('من نحن', $K['lead']['about'], [[null, 'من نحن']], 'hero') ?>
<section class="sec about-s"><div class="wrap about">
  <article class="about-t prose rv"><?php foreach ($K['about'] as [$t, $p]): ?><h2><?= e($t) ?></h2><p><?= e($p) ?></p><?php endforeach; ?>
    <h2>رؤية المملكة 2030</h2><p><?= e($K['vision']) ?></p>
    <h2>أقسام الخدمة</h2><ul class="dots"><?php foreach ($sections as $s): ?><li><a href="<?= e($u('/services/' . $s['slug'])) ?>"><?= e($s['name']) ?></a>: <?= e($s['short']) ?></li><?php endforeach; ?></ul>
  </article>
  <div class="about-ph rv" aria-hidden="true"><?= $star ?><figure class="p1"><?= $pic('grand', '', '', true, '(max-width:860px) 50vw, 22vw') ?></figure><figure class="p2"><?= $pic('court', '', '', true, '(max-width:860px) 50vw, 22vw') ?></figure></div>
</div></section>
<?= $plans ?>
<?= $cta ?>

<?php elseif ($page === 'faq'): ?>
<?= $pghero('الأسئلة الشائعة', $K['lead']['faq'], [[null, 'الأسئلة الشائعة']], 'meds') ?>
<?= $faqBlock($data['faq'], 'كل ما تحتاجون معرفته') ?>
<?= $cta ?>

<?php elseif ($page === 'contact'): ?>
<?= $pghero('تواصل معنا', $K['lead']['contact'], [[null, 'تواصل معنا']], 'hero') ?>
<section class="sec"><div class="wrap ctc">
  <a class="cc rv" href="<?= e($wa) ?>" target="_blank" rel="noopener"><?= $star ?><span class="ic"><?= $I['wa'] ?></span><small>واتساب</small><b><bdi dir="ltr"><?= e($shown) ?></bdi></b><span>الأسرع للرد وترتيب الخدمة</span></a>
  <a class="cc rv" href="<?= e($tel) ?>"><?= $star ?><span class="ic"><?= $I['tel'] ?></span><small>اتصال مباشر</small><b><bdi dir="ltr"><?= e($shown) ?></bdi></b><span>على مدار الساعة، طوال الأسبوع</span></a>
  <div class="cc rv"><?= $star ?><span class="ic"><?= $I['pin'] ?></span><small>التغطية</small><b>جميع مناطق المملكة</b><span>المقر الرئيسي في الرياض</span></div>
</div></section>
<?= $faqBlock(array_slice($data['faq'], 0, 4)) ?>

<?php else: ?>
<?= $pghero('الصفحة غير موجودة', $K['lead']['notfound'], [[null, 'غير موجودة']], 'hero') ?>
<section class="sec"><div class="wrap acts c"><a class="btn btn-g" href="<?= e($u('/')) ?>"><span>العودة للرئيسية</span><?= $K['arrow'] ?></a><?= $call('btn btn-o') ?></div></section>
<?php endif; ?>
</main>

<footer class="ftr"><div class="wrap ftr-g">
  <div class="f-about"><a class="brand" href="<?= e($u('/')) ?>"><img src="/img/mark.png" alt="" width="46" height="40" loading="lazy"><span><b><?= e(BRAND) ?></b><small>للخدمات الطبية المنزلية</small></span></a>
    <p><?= e($K['tagline']) ?> بكوادر مرخّصة وفريق ثابت يتابع الحالة.</p><?= $K['pay'] ?><img src="/img/vision.png" alt="رؤية السعودية 2030" width="140" height="94" loading="lazy" style="display:block;width:140px;height:auto;margin-top:16px"></div>
  <div class="f-links"><h4>محتوى الموقع</h4><ul><?php foreach ($nav as [$h, $t]): ?><li><a href="<?= e($u($h)) ?>"><?= e($t) ?></a></li><?php endforeach; ?><?php foreach ($sections as $s): ?><li><a href="<?= e($u('/services/' . $s['slug'])) ?>"><?= e($s['name']) ?></a></li><?php endforeach; ?></ul></div>
  <div class="f-ctc"><h4>اتصل بنا</h4><ul>
    <li><?= $I['pin'] ?><span>جميع مناطق المملكة، والمقر الرئيسي في الرياض</span></li>
    <li><?= $I['wa'] ?><a href="<?= e($wa) ?>" target="_blank" rel="noopener">واتساب <bdi dir="ltr"><?= e($shown) ?></bdi></a></li>
    <li><?= $I['tel'] ?><a href="<?= e($tel) ?>"><bdi dir="ltr"><?= e($shown) ?></bdi></a></li>
    <li><?= $I['clock'] ?><span>على مدار الساعة، طوال الأسبوع</span></li>
  </ul></div>
</div><div class="ftr-b"><div class="wrap"><span>جميع الحقوق محفوظة © <?= date('Y') ?> <?= e(BRAND) ?> للخدمات الطبية المنزلية</span></div></div></footer>

<script src="/js/gsap.min.js" defer></script>
<script src="/js/ScrollTrigger.min.js" defer></script>
<script src="/js/afnan-motion.js?v=<?= @filemtime(__DIR__ . '/../js/afnan-motion.js') ?>" defer></script>
<script>document.addEventListener("DOMContentLoaded",function(){var A=window.AfnanMotion;if(A&&A.ok)A.auto({"cards": ".plan"})});</script>
<?= $K['tail'] ?>
<script>(function(){var d=document,PHONE=<?= json_encode((string) $rep['phone']) ?>,CODE=<?= json_encode((string) $rep['code']) ?>,BASE=<?= json_encode($waBase, JSON_UNESCAPED_UNICODE) ?>;
var h=d.querySelector('.hdr');var sc=function(){h&&h.classList.toggle('scrolled',scrollY>40)};addEventListener('scroll',sc,{passive:true});sc();
var L={name:'الاسم',svc:'الخدمة',who:'الرعاية',dur:'المدة',city:'المدينة',note:'ملاحظات'};
[].forEach.call(d.querySelectorAll('[data-finder]'),function(f){var a=f.querySelector('[data-send]');var up=function(){var l=[BASE];['name','svc','who','dur','city','note'].forEach(function(k){var el=f.elements[k];if(el&&el.value.trim())l.push(L[k]+': '+el.value.trim().slice(0,160))});a.href='https://wa.me/'+PHONE+'?text='+encodeURIComponent(l.join('\n')+'\n('+CODE+')')};f.addEventListener('input',up);f.addEventListener('change',up);f.addEventListener('submit',function(e){e.preventDefault();a.click()});up()});
var r=d.querySelector('[data-rail]');[].forEach.call(d.querySelectorAll('[data-scroll]'),function(b){b.addEventListener('click',function(){if(!r)return;var c=r.querySelector('.tc');r.scrollBy({left:-(+b.dataset.scroll)*((c?c.offsetWidth:240)+16),behavior:'smooth'})})});
})();</script>
</body>
</html>
