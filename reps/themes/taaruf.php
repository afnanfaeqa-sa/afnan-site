<?php
/*
 * Theme «تعارف» (care13) — Mahmoud's own one-page design (afnan_care13_website.zip, 19 Dec 2026), adapted to the rep-site rules:
 * the rep's number only (hero, FAQ, contact box, footer, sticky bar), every WhatsApp text ends with the site code, noindex,
 * the rep's pixels, no Vision 2030 logo, no centre-wide numbers, 18-number list, social accounts or main-site link; no
 * "most chosen" flag or "priority" promise on the plans (nothing backs them); FAQ comes from data.json (or the rep's dashboard).
 */
if (!isset($rep, $data, $I)) { http_response_code(404); exit; }
if ($page !== 'home') { header('Location: ' . $u('/'), true, 302); exit; }
$v = (string) @filemtime(__DIR__ . '/taaruf.css');
?><!doctype html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="robots" content="noindex, nofollow">
<link rel="icon" href="/img/mark.png">
<title><?= e(BRAND) ?> | رعاية طبية منزلية في جميع مناطق المملكة</title>
<meta name="description" content="<?= e(BRAND) ?> للخدمات الطبية المنزلية: طبيب وتمريض وعلاج طبيعي وتحاليل داخل بيتكم، باشتراك من شهر حتى سنة، في جميع مناطق المملكة، على مدار الساعة.">
<link rel="preload" href="/fonts/thmanyah/thmanyah-sans-Black.woff2" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="/fonts/thmanyah/thmanyah-sans-Regular.woff2" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="/themes/taaruf.css?v=<?= e($v) ?>">
<?= $px ?>
</head>
<body>
<header id="hdr"><div class="bar">
  <a class="brand" href="#top" aria-label="أفنان الفائقة — الرئيسية"><img src="/img/d13/logo.png" alt="شعار مركز أفنان الفائقة للخدمات الطبية"><span><b>أفنان الفائقة</b><small>للخدمات الطبية المنزلية</small></span></a>
  <nav aria-label="أقسام الموقع"><a href="#about">من نحن</a><a href="#services">الخدمات</a><a href="#plans">الاشتراكات</a><a href="#cover">التغطية</a><a href="#faq">الأسئلة</a></nav>
  <div class="h-cta"><img class="vis" src="/img/vision.png" alt="رؤية السعودية 2030"><a class="btn btn-g" href="#book">احجزوا الرعاية</a></div>
</div></header>

<section class="hero" id="top"><div class="wrap hero-in">
  <span class="tag"><i></i> منشأة مرخّصة من وزارة الصحة · متاحون الآن على مدار الساعة</span>
  <h1><span class="l1">تعرّفوا على</span><span class="l2">أفنان الفائقة</span></h1>
  <p class="hero-sub">مركزٌ طبي سعودي يرعى أهلكم <b>داخل بيتكم</b> — طبيب وتمريض وعلاج طبيعي وتحاليل، بخطة ثابتة ووجهٍ يعرف أهلكم بالاسم، أينما كنتم في المملكة.</p>
  <div class="stage" id="stage">
    <p class="side-note sn-r"><b>لسنا زيارة عابرة</b>فريق ثابت يتابع الحالة يومًا بعد يوم، ويسجّل كل تغيّر أولًا بأول.</p>
    <p class="side-note sn-l"><b>بيتكم يبقى بيتكم</b>رعاية كاملة من غير مشاوير مستشفى، ومن غير ما يفارق أهلكم مجلسهم.</p>
    <div class="arch"><img src="/img/d13/hero.webp" alt="ممرضة من أفنان الفائقة بزيها الكحلي وشعار المركز مطرز على صدرها، تبتسم في مجلس بيت سعودي"></div>
    <div class="chip c-a"><b class="num">250+</b><small>كادر طبي وتمريضي</small></div>
    <div class="chip c-b"><b><span class="dot"></span><span class="num">24/7</span></b><small>رعاية لا تنام</small></div>
    <div class="chip c-c"><b class="num">13</b><small>منطقة نغطّيها</small></div>
    <div class="nameplate"><b>أسرة أفنان الفائقة</b><small>مركز أفنان الفائقة للخدمات الطبية</small></div>
  </div>
  <div class="hero-cta">
    <a class="btn btn-g" href="#book"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2Zm5.2 14.2c-.2.6-1.3 1.2-1.8 1.2-.5.1-1 .2-3.4-.7-2.9-1.2-4.7-4.1-4.9-4.3-.1-.2-1.1-1.5-1.1-2.9s.7-2 1-2.3c.2-.3.5-.3.7-.3h.5c.2 0 .4 0 .6.5l.9 2.1c.1.2.1.4 0 .6l-.4.6-.4.5c-.1.1-.3.3-.1.6.2.3.8 1.3 1.7 2.1 1.2 1.1 2.2 1.4 2.5 1.6.3.1.5.1.7-.1l1-1.2c.2-.3.4-.2.7-.1l2.1 1c.3.2.5.3.6.4 0 .1 0 .7-.2 1.2Z"/></svg>احجزوا عبر واتساب</a>
    <a class="btn btn-o" href="<?= e($tel) ?>"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 2 .7 2.9a2 2 0 0 1-.4 2.1L8.1 10a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.9.6 2.9.7a2 2 0 0 1 1.6 2Z"/></svg><span class="num"><bdi dir="ltr"><?= e($shown) ?></bdi></span></a>
  </div>
</div></section>

<section class="faces" id="faces"><div class="wrap">
  <div class="arc" id="arc" aria-hidden="true"><svg viewBox="0 0 980 340" preserveAspectRatio="none"><path d="M20 330 Q490 -200 960 330"/></svg></div>
  <div class="faces-txt rv"><h2>وجوهٌ تعرفها <em>بيوت المملكة</em></h2><p>أطباء وممرضون وممرضات وأخصائيو علاج طبيعي — يدخلون البيت ضيوفًا في أول زيارة، ويصيرون من أهله بعدها.</p></div>
  <div class="counters rv d1">
    <div class="counter"><b><span data-count="250">250</span><i>+</i></b><small>كادر صحي</small></div>
    <div class="counter"><b><span data-count="17">17</span></b><small>خدمة منزلية</small></div>
    <div class="counter"><b><span data-count="13">13</span></b><small>منطقة بالمملكة</small></div>
    <div class="counter"><b><span data-count="24">24</span><i>/7</i></b><small>على مدار الساعة</small></div>
  </div>
</div></section>

<section class="sec about" id="about"><div class="wrap about-g">
  <div class="about-ph rv"><div class="main"><img src="/img/d13/about.webp" alt="ممرضة أفنان تقيس ضغط مسنّ سعودي في مجلسه بينما تقدّم ابنته القهوة العربية" loading="lazy"></div>
  <div class="badge"><img src="/img/d13/logo.png" alt=""><span><b>منشأة مرخّصة</b><small>من وزارة الصحة السعودية</small></span></div></div>
  <div class="rv d1">
    <span class="tag"><i></i> من نحن</span>
    <h2 class="h2">مركزٌ طبي… <em>يشتغل بروح العائلة</em></h2>
    <p class="lead">أفنان الفائقة مركز سعودي للرعاية الطبية المنزلية. نرسل الأطباء والممرضين والممرضات والكوادر الصحية إلى بيوتكم في مختلف مناطق المملكة، باشتراكات من شهر واحد حتى سنة كاملة — لأن الرعاية الحقيقية خطةٌ تستمر، لا زيارةٌ تنتهي.</p>
    <ul class="cred">
      <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-3.6 8-10V5l-8-3-8 3v7c0 6.4 8 10 8 10Z"/><path d="m9 11.5 2.2 2.2L15.5 9"/></svg><span><b>ترخيص واعتماد:</b> منشأة مرخّصة من وزارة الصحة، وكوادر مؤهلة ومرخّصة في كل تخصص.</span></li>
      <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.9M16 3.1a4 4 0 0 1 0 7.8"/></svg><span><b>فريق ثابت للحالة:</b> نفس الوجوه تعود كل مرة، فتعرف الحالة وأدويتها ومزاجها.</span></li>
      <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z"/><path d="M14 2v6h6M9 13h6M9 17h4"/></svg><span><b>خطة مكتوبة وواضحة:</b> مواعيد وأدوية ومؤشرات مسجّلة، وتوصيات تصل العائلة بعد كل متابعة.</span></li>
    </ul>
    <div class="sign"><span class="s">أسرة أفنان الفائقة</span><small>نرعاهم كأنهم أهلنا… لأنهم صاروا كذلك</small></div>
  </div>
</div></section>

<section class="sec why"><div class="wrap">
  <div class="rv"><span class="tag"><i></i> لماذا أفنان؟</span><h2 class="h2">أربعة أسباب <em>تخلّي البيت يطمئن</em></h2></div>
  <div class="why-g">
    <article class="wcard rv"><span class="n num">01</span><div class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m3 10 9-7 9 7v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2Z"/><path d="M9 14h6M12 11v6"/></svg></div><h3>كل شيء داخل البيت</h3><p>كشف وتمريض وتحاليل وأشعة وعلاج طبيعي — من غير ما يتحرك المريض، ومن غير انتظار في زحمة.</p></article>
    <article class="wcard rv d1"><span class="n num">02</span><div class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3.5 2"/></svg></div><h3>عينٌ عليهم طول اليوم</h3><p>رعاية مقيمة أو مستمرة على مدار الساعة، تسجّل المؤشرات والأدوية وأي تغيّر يطرأ في وقته.</p></article>
    <article class="wcard rv d2"><span class="n num">03</span><div class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19.5 12.6 12 20l-7.5-7.4A5 5 0 1 1 12 6.2a5 5 0 1 1 7.5 6.4Z"/></svg></div><h3>كرامة قبل كل شيء</h3><p>عناية تراعي استقلالية المسنّ وخصوصيته، في الأدوية والوجبات والنوم والحركة والمزاج.</p></article>
    <article class="wcard rv d3"><span class="n num">04</span><div class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg></div><h3>نوصل أينما كنتم</h3><p>نرسل كوادرنا إلى مناطق المملكة الثلاث عشرة كلها، من الرياض إلى جازان والجوف وعسير.</p></article>
  </div>
</div></section>

<section class="sec exp" id="exp"><div class="wrap">
  <div class="exp-head rv"><div><span class="tag"><i></i> مجالات خبرتنا</span><h2 class="h2">تخصصات تدخل <em>من باب بيتكم</em></h2></div>
  <p class="lead" style="max-width:360px">اضغطوا أي تخصص لعرض خدماته في القائمة تحت، واختيار ما يناسب حالتكم.</p></div>
  <div class="exp-g" id="expG"></div>
</div></section>

<section class="sec svc" id="services"><div class="wrap">
  <div class="panel rv">
    <span class="tag"><i></i> خدماتنا</span>
    <h2 class="h2"><span class="num">17</span> خدمة… <em>وخطة واحدة تجمعها</em></h2>
    <p class="lead">صفّوا حسب التخصص، واضغطوا الخدمة اللي تحتاجونها — بتنتقل معكم مباشرة إلى نموذج الحجز.</p>
    <div class="tabs" id="tabs" aria-label="تصنيفات الخدمات"></div>
    <p class="svc-count" id="svcCount"></p>
    <div class="svc-list" id="svcList"></div>
    <div class="svc-foot"><p>الخدمة المختارة: <b id="svcPick">رعاية كبار السن</b></p><a class="btn btn-g" href="#book" style="min-height:50px;padding:11px 26px 13px">أكملوا الحجز</a></div>
  </div>
</div></section>

<section class="sec plans" id="plans"><div class="wrap">
  <div class="center rv"><span class="tag warm"><i></i> الاشتراكات</span>
  <h2 class="h2">اشتراكٌ على قدّ <span class="cu">احتياج الحالة</span></h2>
  <p class="lead">ما نشتغل بزيارات منفردة، لأن الحالة تستاهل خطة تستمر. اشتراكاتنا من شهر واحد حتى سنة كاملة، والسعر يُحدَّد بعد تقييم الحالة — من غير مفاجآت.</p></div>
  <div class="plan-g" id="planG"></div>
  <p class="plans-note rv">يتم سداد قيمة الخدمة خلال 24 ساعة من تقديمها · يمكنكم اختيار ممرض أو ممرضة عند الحجز</p>
</div></section>

<section class="sec journey"><div class="wrap">
  <div class="rv"><span class="tag warm"><i></i> رحلة الرعاية</span><h2 class="h2">من أول رسالة… <span class="cu">إلى بيتٍ مطمئن</span></h2></div>
  <div class="j-g">
    <div class="step rv"><div class="bub num">1</div><div><h3>احكوا لنا عن الحالة</h3><p>رسالة واتساب أو مكالمة قصيرة تكفي. نسمع منكم: العمر، الحالة، واللي يقلقكم أكثر شيء.</p><span class="when">في أي وقت، على مدار الساعة</span></div></div>
    <div class="step rv d1"><div class="bub num">2</div><div><h3>نقيّم ونرسم الخطة</h3><p>نحدّد الخدمات والمواعيد والفريق المناسب، ونكتب لكم خطة واضحة قبل ما تبدأ أول زيارة.</p><span class="when">تقييم طبي للحالة</span></div></div>
    <div class="step rv d2"><div class="bub num">3</div><div><h3>الفريق يصل إلى الباب</h3><p>نفس الوجوه في مواعيد ثابتة تعرفونها مسبقًا، بزيّ أفنان وشعاره، وبكل ما تحتاجه الحالة معهم.</p><span class="when">في منطقتكم، أينما كانت</span></div></div>
    <div class="step rv d3"><div class="bub num">4</div><div><h3>متابعة لا تنقطع</h3><p>مؤشرات مسجّلة، أدوية في وقتها، وتوصيات مكتوبة تصلكم — وأي تغيّر نلتقطه بدري، قبل ما يكبر.</p><span class="when">طوال مدة الاشتراك</span></div></div>
  </div>
</div></section>

<section class="night">
  <div class="bg"><img src="/img/d13/night.webp" alt="ممرضة أفنان الليلية تمسك يد مسنّة سعودية في سريرها على ضوء مصباح دافئ وأضواء الرياض خلف النافذة" loading="lazy"></div>
  <div class="wrap"><div class="night-in rv">
    <span class="tag"><i></i> وعدنا لكم</span>
    <h2>تنامون مطمئنين…<br><em>لأن أحدًا صاحٍ جنبهم</em></h2>
    <p>أصعب ساعات الرعاية هي الليل. عشان كذا رعايتنا المقيمة والمستمرة ما توقف عند المغرب: دواء في وقته، يدٌ قريبة لو قاموا، وعينٌ طبية تلتقط أي تغيّر قبل الصباح.</p>
    <svg class="ecg" viewBox="0 0 520 64" aria-hidden="true"><path class="base" d="M0 32h70l10-14 12 28 8-14h60l12-26 14 52 10-26h74l10-14 12 28 8-14h60l12-26 14 52 10-26h74"/><path class="live" d="M0 32h70l10-14 12 28 8-14h60l12-26 14 52 10-26h74l10-14 12 28 8-14h60l12-26 14 52 10-26h74"/></svg>
    <div class="vitals"><span><b class="num">24/7</b>رعاية مقيمة ومستمرة</span><span><b>مواعيد ثابتة</b>أدوية ومؤشرات مسجّلة</span><span><b>فريق واحد</b>يعرف الحالة بالاسم</span></div>
    <a class="btn btn-g" href="#book">اطلبوا الرعاية المقيمة</a>
  </div></div>
</section>

<section class="sec cover" id="cover"><div class="wrap">
  <div class="rv"><span class="tag"><i></i> التغطية</span><h2 class="h2">أينما كان بيتكم… <em>نوصل إليه</em></h2>
  <p class="lead">نرسل الممرضين والممرضات والكوادر الصحية إلى مناطق المملكة العربية السعودية كلها. اختاروا منطقتكم:</p></div>
  <div class="areas rv d1" id="areaGrid"></div>
  <div class="cover-note rv d2"><span>منطقتكم المختارة: <b id="areaPick">الرياض</b></span><span>·</span><span>بتظهر معكم جاهزة في نموذج الحجز، وتقدرون تغيّرونها أي وقت.</span></div>
</div></section>

<section class="sec faq" id="faq"><div class="wrap faq-g">
  <div class="rv"><span class="tag warm"><i></i> الأسئلة الشائعة</span>
  <h2 class="h2">عندكم سؤال؟ <span class="cu">غالبًا جوابه هنا</span></h2>
  <p class="lead">ولو ما لقيتوه، راسلونا على واتساب أو اتصلوا على <b class="num"><bdi dir="ltr"><?= e($shown) ?></bdi></b> — نرد على مدار الساعة.</p>
  <a class="btn btn-n" href="<?= e($tel) ?>" style="margin-top:22px">اتصلوا بنا الآن</a></div>
  <div class="rv d1" id="faqList"></div>
</div></section>

<section class="sec book" id="book"><div class="wrap">
  <div class="rv"><span class="tag"><i></i> الحجز والتواصل</span><h2 class="h2">خلّونا نتعرّف <em>على حالتكم</em></h2>
  <p class="lead">عبّوا أربع خانات بس، ونجهّز لكم رسالة واتساب كاملة — ما عليكم إلا تضغطون إرسال.</p></div>
  <div class="book-g">
    <form class="form rv" id="bookForm" onsubmit="return false">
      <h3>طلب الرعاية</h3><p class="sub">اختياراتكم من الخدمات والاشتراكات والتغطية وصلت هنا جاهزة.</p>
      <div class="fld"><label for="fService">الخدمة المطلوبة</label><select id="fService"></select></div>
      <div class="f2">
        <div class="fld"><label for="fArea">المنطقة</label><select id="fArea"></select></div>
        <div class="fld"><label for="fDur">مدة الاشتراك</label><select id="fDur"><option>شهر واحد</option><option>عدة أشهر</option><option>سنة كاملة</option><option>لسا ما قررنا — نبي استشارة</option></select></div>
      </div>
      <div class="fld"><label>تفضّلون</label><div class="seg" id="prefSeg"><button type="button" data-v="ممرضة" class="on">ممرضة</button><button type="button" data-v="ممرض">ممرض</button><button type="button" data-v="ما يفرق معنا">ما يفرق</button></div></div>
      <div class="fld"><label for="fName">اسمكم الكريم <span style="color:var(--soft);font-weight:500">(اختياري)</span></label><input id="fName" type="text" placeholder="مثال: أبو فهد" autocomplete="name"></div>
      <div class="summary" id="summary" aria-live="polite"></div>
      <a class="btn btn-g" id="sendWa" href="<?= e($wa) ?>" target="_blank" rel="noopener"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2Zm5.2 14.2c-.2.6-1.3 1.2-1.8 1.2-.5.1-1 .2-3.4-.7-2.9-1.2-4.7-4.1-4.9-4.3-.1-.2-1.1-1.5-1.1-2.9s.7-2 1-2.3c.2-.3.5-.3.7-.3h.5c.2 0 .4 0 .6.5l.9 2.1c.1.2.1.4 0 .6l-.4.6-.4.5c-.1.1-.3.3-.1.6.2.3.8 1.3 1.7 2.1 1.2 1.1 2.2 1.4 2.5 1.6.3.1.5.1.7-.1l1-1.2c.2-.3.4-.2.7-.1l2.1 1c.3.2.5.3.6.4 0 .1 0 .7-.2 1.2Z"/></svg>أرسلوا الطلب عبر واتساب</a>
      <p class="tiny">الرسالة تُفتح في واتساب جاهزة، وتقدرون تعدّلونها قبل الإرسال.</p>
    </form>
    <aside class="contact rv d1">
      <h3>تواصلوا معنا مباشرة</h3><p class="sub">راسلونا على واتساب أو اتصلوا، نرد على مدار الساعة.</p>
      <div class="big-nums">
        <a href="<?= e($wa) ?>" target="_blank" rel="noopener"><span class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 2 .7 2.9a2 2 0 0 1-.4 2.1L8.1 10a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.9.6 2.9.7a2 2 0 0 1 1.6 2Z"/></svg></span><span><small>واتساب — على مدار الساعة</small><b class="num"><bdi dir="ltr"><?= e($shown) ?></bdi></b></span></a>
        <a href="<?= e($tel) ?>"><span class="ic" style="background:var(--copper)"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M3 21h18M5 21V7l7-4 7 4v14M9 21v-6h6v6"/></svg></span><span><small>اتصال مباشر</small><b class="num"><bdi dir="ltr"><?= e($shown) ?></bdi></b></span></a>
      </div>
    </aside>
  </div>
</div></section>

<footer><div class="wrap">
  <div class="ecg-wrap"><svg class="ecg" viewBox="0 0 1040 52" preserveAspectRatio="none" aria-hidden="true"><path class="base" d="M0 26h150l12-12 14 24 10-12h130l14-22 16 44 12-22h160l12-12 14 24 10-12h130l14-22 16 44 12-22h170"/><path class="live" d="M0 26h150l12-12 14 24 10-12h130l14-22 16 44 12-22h160l12-12 14 24 10-12h130l14-22 16 44 12-22h170"/></svg></div>
  <div class="foot">
    <div><div class="logos"><img class="l" src="/img/d13/logo-w.png" alt="مركز أفنان الفائقة للخدمات الطبية"><img class="v" src="/img/vision-white.png" alt="رؤية السعودية 2030"></div>
    <p>مركز أفنان الفائقة للخدمات الطبية — منشأة مرخّصة من وزارة الصحة. رعاية طبية وتمريضية منزلية في جميع مناطق المملكة، على مدار الساعة.</p></div>
    <div class="col"><h4>الموقع</h4><a href="#about">من نحن</a><a href="#exp">مجالات خبرتنا</a><a href="#services">الخدمات</a><a href="#plans">الاشتراكات</a></div>
    <div class="col"><h4>سريع</h4><a href="#cover">التغطية</a><a href="#faq">الأسئلة الشائعة</a><a href="#book">احجزوا الرعاية</a></div>
    <div><h4>تواصلوا معنا</h4>
      <div class="col"><a href="<?= e($wa) ?>" target="_blank" rel="noopener">واتساب <b class="num"><bdi dir="ltr"><?= e($shown) ?></bdi></b></a><a href="<?= e($tel) ?>">اتصال <b class="num"><bdi dir="ltr"><?= e($shown) ?></bdi></b></a><a href="#book">على مدار الساعة</a></div>
    </div>
  </div>
  <div class="copy"><span>© <?= date('Y') ?> مركز أفنان الفائقة للخدمات الطبية المنزلية</span><span>رعاية تليق بأهلكم، داخل بيتكم</span></div>
</div></footer>

<div class="sticky" id="sticky"><a class="btn btn-o" href="<?= e($tel) ?>">اتصال</a><a class="btn btn-g" href="#book">احجزوا الرعاية عبر واتساب</a></div>
<div class="toast" id="toast" role="status"></div>

<script>
var WA=<?= json_encode((string) $rep['phone']) ?>,CODE=<?= json_encode((string) $rep['code']) ?>;
function esc(t){return String(t).replace(/[&<>"]/g,function(c){return {"&":"&amp;","<":"&lt;",">":"&gt;",'"':"&quot;"}[c]})}
var SERVICES=[
["الخدمات الطبية","الطبيب المنزلي","زيارات طبية مجدولة في البيت للكشف والتشخيص وتعديل الأدوية، من غير ما يتحرك المريض لأي عيادة أو ينتظر في زحمة."],
["الخدمات الطبية","الاستشارات والمتابعة الطبية","مراجعة دورية للحالة ونتائج التحاليل مع الطبيب المتابع، وتوصيات مكتوبة واضحة للعائلة بعد كل متابعة."],
["التمريض المنزلي","التمريض المنزلي","حقن ومحاليل وغيارات وقياس مؤشرات حيوية بأيدي ممرضين مرخّصين، في مواعيد ثابتة تعرفونها مسبقًا."],
["التمريض المنزلي","الرعاية التمريضية المستمرة","للحالات اللي تحتاج عينًا طبية عليها طول اليوم، مع تسجيل مستمر للمؤشرات والأدوية وأي تغيّر يطرأ."],
["التمريض المنزلي","الرعاية المنزلية المقيمة","ممرض أو ممرضة يقيمون داخل البيت بعقد شهري أو سنوي، فيصيرون جزءًا من روتين الحالة اليومي وليلها."],
["كبار السن","رعاية كبار السن","عناية شاملة تراعي كرامة المسن واستقلاليته، من الأدوية والوجبات إلى النوم والحركة والمزاج."],
["كبار السن","المساعدة في الأنشطة اليومية","دعم عملي في الاستحمام والملبس والتنقل داخل البيت، بهدوء كامل ومن غير أي إحراج."],
["كبار السن","المتابعة والرعاية المنزلية","زيارات دورية لقياس الضغط والسكر ومراجعة الأدوية، عشان نكتشف أي تغيّر في الحالة بدري."],
["كبار السن","المرافقة والرعاية اليومية","مرافق صحي يقضي اليوم مع المسن، يرافقه في مشاويره وينتبه له في البيت وبين أهله."],
["الأم والمولود","رعاية الأم والمولود","عناية متخصصة بالمولود في أسابيعه الأولى، ودعم للأم في الرضاعة والنوم والتعافي بعد الولادة."],
["العلاج الطبيعي والتأهيل","العلاج الطبيعي المنزلي","جلسات بأجهزة وتمارين مصممة على حالة المريض وقوته في كل يوم، داخل بيته وبين أهله."],
["العلاج الطبيعي والتأهيل","التأهيل بعد العمليات","برنامج حركي آمن ومتدرج بعد التدخلات الجراحية، مع متابعة لالتئام الجرح واستعادة القوة خطوة خطوة."],
["العلاج الطبيعي والتأهيل","التأهيل بعد الإصابات","عودة محسوبة للحركة بعد الإصابات الرياضية أو الحوادث، بلا استعجال وبلا جلسات أقسى مما يحتمله الجسم."],
["العلاج الطبيعي والتأهيل","برامج تحسين الحركة","تمارين توازن ومشي وتقوية لكبار السن، تقلل خطر السقوط وتزيد اعتمادهم على أنفسهم."],
["التحاليل والأشعة","التحاليل والفحوصات المنزلية","إجراء التحاليل المخبرية في البيت، وتوصيل النتائج للعائلة وللطبيب المتابع للحالة."],
["التحاليل والأشعة","سحب العينات","سحب عينات الدم والعينات المخبرية في المجلس أو غرفة المريض، بتعقيم كامل ويد خفيفة."],
["التحاليل والأشعة","الأشعة المنزلية","تصوير أشعة بأجهزة متنقلة داخل البيت، خصوصًا للحالات اللي يصعب أو يخطر نقلها للمستشفى."]];
var CATS=["الكل","الخدمات الطبية","التمريض المنزلي","كبار السن","الأم والمولود","العلاج الطبيعي والتأهيل","التحاليل والأشعة"];
var AREAS=["الرياض","مكة المكرمة","المدينة المنورة","المنطقة الشرقية","القصيم","حائل","تبوك","الحدود الشمالية","جازان","نجران","الباحة","الجوف","عسير"];
var FAQ=<?= json_encode(array_map(fn($f) => [$f['q'], $f['a']], array_slice($data['faq'], 0, 6)), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?>;
var EXP=[
["/img/d13/doctor.webp","الخدمات الطبية","الطبيب في مجلسكم","كشف وتشخيص وتعديل أدوية، وتوصيات مكتوبة للعائلة.","طبيب أفنان يجلس مع مسنّة سعودية في بيتها ويراجع حالتها"],
["/img/d13/physio.webp","العلاج الطبيعي والتأهيل","الحركة ترجع خطوة خطوة","جلسات مصممة على قوة الحالة في كل يوم، داخل البيت.","أخصائي علاج طبيعي من أفنان يدرّب رجلًا سعوديًا في بيته"],
["/img/d13/lab.webp","التحاليل والأشعة","تحاليلكم عندكم","سحب عينات بيد خفيفة، والنتائج تصل العائلة والطبيب.","ممرضة أفنان تسحب عينة دم لسيدة سعودية في بيتها"],
["/img/d13/mom.webp","الأم والمولود","بداية أهدى للأم ومولودها","عناية بالمولود في أسابيعه الأولى، ودعم كامل للأم.","ممرضة أفنان تفحص مولودًا بين يدي أمه في غرفته"]];
var PLANS=[
{d:"شهر واحد",t:"بداية مطمئنة",f:"للحالات اللي تحتاج متابعة مركّزة بعد عملية، أو لتجربة الرعاية قبل الالتزام الطويل.",hot:false,u:["خطة رعاية مكتوبة من أول يوم","فريق ثابت في مواعيد تعرفونها","متابعة مؤشرات وأدوية مسجّلة","تقارير تصل العائلة أولًا بأول"]},
{d:"عدة أشهر",t:"استقرار يستمر",f:"الاختيار الأكثر راحة للحالات المزمنة وكبار السن — وقت كافٍ ليصير الفريق من أهل البيت.",hot:true,u:["كل مزايا الاشتراك الشهري","مراجعة دورية للخطة وتعديلها مع الحالة","تنسيق التحاليل ومتابعة الطبيب","متابعة على مدار الساعة طوال الاشتراك"]},
{d:"سنة كاملة",t:"بيتٌ بلا قلق",f:"رعاية مقيمة أو مستمرة طوال العام، لمن يبي أهله في أمان كل ليلة، من غير ما يفكّر في التجديد.",hot:false,u:["رعاية مقيمة أو مستمرة حسب الحالة","فريق واحد يعرف الحالة بالاسم والتفصيل","خطط تأهيل وحركة طويلة المدى","متابعة شاملة لكل تخصصات أفنان"]}];
var state={service:"رعاية كبار السن",area:"الرياض",dur:"شهر واحد",pref:"ممرضة",name:""};
var curCat="الكل";
function $(id){return document.getElementById(id)}
function each(nl,fn){Array.prototype.forEach.call(nl,fn)}
var toastT=null;
function toast(m){var t=$("toast");t.textContent=m;t.classList.add("show");clearTimeout(toastT);toastT=setTimeout(function(){t.classList.remove("show")},2800)}
var reduced=window.matchMedia("(prefers-reduced-motion: reduce)").matches;
(function(){
 var F=[["/img/d13/doctor.webp","72% 22%"],["/img/d13/about.webp","76% 30%"],["/img/d13/mom.webp","82% 28%"],["/img/d13/hero.webp","55% 18%"],["/img/d13/lab.webp","18% 24%"],["/img/d13/night.webp","44% 24%"],["/img/d13/physio.webp","28% 26%"]];
 var arc=$("arc"),n=F.length;
 F.forEach(function(f,i){
  var t=i/(n-1),ang=Math.PI*(1-t);
  var x=50+46*Math.cos(ang),y=98-90*Math.sin(ang),rot=(t-.5)*34;
  var d=document.createElement("div");d.className="face";
  d.style.left=x+"%";d.style.top=y+"%";
  d.style.transform="translate(-50%,-50%) rotate("+rot+"deg)";
  d.style.animationDelay=(i*90)+"ms";d.style.zIndex=String(10-Math.abs(i-3));
  d.innerHTML='<img src="'+f[0]+'" alt="" style="object-position:'+f[1]+'" loading="lazy">';
  d.dataset.final="translate(-50%,-50%) rotate("+rot+"deg) scale(1)";
  arc.appendChild(d);
 });
})();
$("expG").innerHTML=EXP.map(function(e,i){
 return '<button type="button" class="ecard rv '+(i?"d"+i:"")+'" data-cat="'+e[1]+'"><img src="'+e[0]+'" alt="'+e[4]+'" loading="lazy">'
 +'<span class="go"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span>'
 +'<span class="cap"><small>'+e[1]+'</small><b>'+e[2]+'</b><span>'+e[3]+'</span></span></button>';
}).join("");
each(document.querySelectorAll(".ecard"),function(c){
 c.addEventListener("click",function(){setCat(c.dataset.cat);$("services").scrollIntoView({behavior:reduced?"auto":"smooth"})});
});
$("tabs").innerHTML=CATS.map(function(c){return '<button type="button" data-c="'+c+'" class="'+(c===curCat?"on":"")+'">'+c+'</button>'}).join("");
each($("tabs").children,function(b){b.addEventListener("click",function(){setCat(b.dataset.c)})});
function setCat(c){curCat=c;each($("tabs").children,function(b){b.classList.toggle("on",b.dataset.c===c)});renderSvc()}
function renderSvc(){
 var list=SERVICES.filter(function(s){return curCat==="الكل"||s[0]===curCat});
 $("svcCount").textContent=curCat==="الكل"?"كل الخدمات السبع عشرة — اضغطوا واحدة لاختيارها":list.length+" من 17 خدمة في «"+curCat+"»";
 $("svcList").innerHTML=list.map(function(s,i){
  var no=SERVICES.indexOf(s)+1;
  return '<button type="button" class="sitem'+(state.service===s[1]?" sel":"")+'" data-s="'+s[1]+'" style="animation-delay:'+(i*45)+'ms" aria-pressed="'+(state.service===s[1])+'">'
  +'<span class="no num">'+(no<10?"0":"")+no+'</span><span><small>'+s[0]+'</small><b>'+s[1]+'</b><p>'+s[2]+'</p></span>'
  +'<span class="pick"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="m4 12.5 5 5L20 6.5"/></svg></span></button>';
 }).join("");
 each($("svcList").children,function(b){
  b.addEventListener("click",function(){state.service=b.dataset.s;$("fService").value=state.service;renderSvc();sync();toast("اخترتم «"+state.service+"» — جاهزة في نموذج الحجز تحت")});
 });
}
$("planG").innerHTML=PLANS.map(function(p,i){
 return '<article class="plan rv '+(p.hot?"hot ":"")+(i?"d"+i:"")+'" data-d="'+p.d+'">'
 +(p.flag?'<span class="flag">'+p.flag+'</span>':"")
 +'<span class="dur">'+p.d+'</span><h3>'+p.t+'</h3><p class="for">'+p.f+'</p><ul>'
 +p.u.map(function(u){return '<li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="m4 12.5 5 5L20 6.5"/></svg><span>'+u+'</span></li>'}).join("")
 +'</ul><button type="button" class="btn '+(p.hot?"":"btn-n")+'">اختاروا '+p.d+'</button></article>';
}).join("");
each($("planG").children,function(c){
 c.querySelector("button").addEventListener("click",function(){
  state.dur=c.dataset.d;$("fDur").value=state.dur;sync();
  each($("planG").children,function(x){x.classList.toggle("sel",x===c)});
  $("book").scrollIntoView({behavior:reduced?"auto":"smooth"});
 });
});
$("areaGrid").innerHTML=AREAS.map(function(a){return '<button type="button" data-a="'+a+'" class="'+(a===state.area?"on":"")+'"><i></i>'+a+'</button>'}).join("");
each($("areaGrid").children,function(b){
 b.addEventListener("click",function(){state.area=b.dataset.a;$("fArea").value=state.area;
  each($("areaGrid").children,function(x){x.classList.toggle("on",x===b)});sync()});
});
$("faqList").innerHTML=FAQ.map(function(f,i){
 return '<div class="qa'+(i===0?" open":"")+'"><button type="button" aria-expanded="'+(i===0)+'"><span>'+esc(f[0])+'</span><span class="pm"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg></span></button><div class="a"><p>'+esc(f[1])+'</p></div></div>';
}).join("");
each(document.querySelectorAll(".qa"),function(q){
 var a=q.querySelector(".a");
 if(q.classList.contains("open"))setTimeout(function(){a.style.maxHeight=a.scrollHeight+"px"},60);
 q.querySelector("button").addEventListener("click",function(){
  var open=q.classList.toggle("open");
  q.querySelector("button").setAttribute("aria-expanded",open);
  a.style.maxHeight=open?a.scrollHeight+"px":"0px";
 });
});
$("fService").innerHTML=SERVICES.map(function(s){return '<option value="'+s[1]+'">'+s[1]+" — "+s[0]+"</option>"}).join("");
$("fArea").innerHTML=AREAS.map(function(a){return '<option value="'+a+'">'+a+"</option>"}).join("");
$("fService").value=state.service;$("fArea").value=state.area;
$("fService").addEventListener("change",function(){state.service=this.value;renderSvc();sync()});
$("fArea").addEventListener("change",function(){state.area=this.value;each($("areaGrid").children,function(x){x.classList.toggle("on",x.dataset.a===state.area)});sync()});
$("fDur").addEventListener("change",function(){state.dur=this.value;sync()});
$("fName").addEventListener("input",function(){state.name=this.value.trim();sync()});
each($("prefSeg").children,function(b){
 b.addEventListener("click",function(){state.pref=b.dataset.v;each($("prefSeg").children,function(x){x.classList.toggle("on",x===b)});sync()});
});
function sync(){
 $("svcPick").textContent=state.service;$("areaPick").textContent=state.area;
 $("summary").innerHTML="طلبكم: <b>"+state.service+"</b> في <b>"+state.area+"</b>، باشتراك <b>"+state.dur+"</b>، وتفضّلون <b>"+state.pref+"</b>."+(state.name?" باسم <b>"+state.name.replace(/</g,"")+"</b>.":"");
 var msg="السلام عليكم، مركز أفنان الفائقة.\n"+(state.name?"أنا "+state.name+"، و":"")+"أبي أستفسر عن خدمة «"+state.service+"».\nالمنطقة: "+state.area+"\nمدة الاشتراك: "+state.dur+"\nنفضّل: "+state.pref+"\nياليت تتواصلون معي لتقييم الحالة وتأكيد التفاصيل والسعر. شكرًا لكم.";
 $("sendWa").href="https://wa.me/"+WA+"?text="+encodeURIComponent(msg+"\n("+CODE+")");
}
renderSvc();sync();
var hdr=$("hdr"),sticky=$("sticky");
function onScroll(){
 var y=window.scrollY;
 hdr.classList.toggle("sc",y>24);
 var book=$("book").getBoundingClientRect();
 sticky.classList.toggle("show",y>640&&book.top>window.innerHeight*.55);
 if(!reduced&&y<900)$("stage").style.transform="translateY("+(y*.05)+"px)";
}
window.addEventListener("scroll",onScroll,{passive:true});onScroll();
function count(el){
 var end=+el.dataset.count;if(reduced){el.textContent=end;return}
 var t0=null;
 function f(t){if(!t0)t0=t;var p=Math.min((t-t0)/1400,1);el.textContent=Math.round(end*(1-Math.pow(1-p,3)));if(p<1)requestAnimationFrame(f)}
 requestAnimationFrame(f);
}
var io=new IntersectionObserver(function(es){
 es.forEach(function(e){
  if(!e.isIntersecting)return;
  e.target.classList.add("in");
  if(e.target.id==="faces"){
   each(document.querySelectorAll("[data-count]"),count);
  }
  io.unobserve(e.target);
 });
},{threshold:.12});
each(document.querySelectorAll(".rv,#faces"),function(el){io.observe(el)});
</script>
<script src="/js/gsap.min.js" defer></script>
<script src="/js/ScrollTrigger.min.js" defer></script>
<script src="/js/afnan-motion.js?v=<?= @filemtime(__DIR__ . '/../js/afnan-motion.js') ?>" defer></script>
<script>document.addEventListener("DOMContentLoaded",function(){var A=window.AfnanMotion;if(A&&A.ok)A.auto({"cards": ".ecard, .plan, .step"})});</script>
<?= $track ?>
</body>
</html>
