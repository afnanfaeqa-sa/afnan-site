<?php
/*
 * Theme «بيوت» (care7) — Mahmoud's own one-page design (afnan_care7_website_v6.zip, 19 Dec 2026), adapted to the rep-site rules:
 * the rep's number only (WhatsApp, call, float, contact, footer), every WhatsApp text ends with the site code, noindex, the rep's pixels,
 * no partners section, no customer quote, no Vision 2030 logo, no centre-wide numbers or social handle; FAQ comes from data.json
 * (or the rep's dashboard). Photos: reps/img/d7h (from the design), fonts: reps/fonts/thmanyah.
 */
if (!isset($rep, $data, $I)) { http_response_code(404); exit; }
if ($page !== 'home') { header('Location: ' . $u('/'), true, 302); exit; }
$v = (string) @filemtime(__DIR__ . '/buyut.css');
?><!doctype html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="robots" content="noindex, nofollow">
<meta name="color-scheme" content="light">
<link rel="icon" href="/img/mark.png">
<title><?= e(BRAND) ?> | أهلنا في بيوت المملكة</title>
<meta name="description" content="<?= e(BRAND) ?> للخدمات الطبية المنزلية: رعاية طبية منزلية بهوية سعودية، باشتراك من شهر حتى سنة، في جميع مناطق المملكة.">
<link rel="preload" href="/fonts/thmanyah/thmanyah-sans-Black.woff2" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="/fonts/thmanyah/thmanyah-sans-Regular.woff2" as="font" type="font/woff2" crossorigin>
<script>document.documentElement.className+=' js';</script>
<link rel="stylesheet" href="/themes/buyut.css?v=<?= e($v) ?>">
<?= $px ?>
</head>
<body>
<div id="progress" aria-hidden="true"></div>
<header id="site-header"><div class="wrap nav">
  <a class="brand" href="#top" aria-label="مركز أفنان الفائقة">
    <img src="/img/d7h/logo.png" alt="شعار مركز أفنان الفائقة للخدمات الطبية">
    <span><b>مركز أفنان الفائقة</b><small>CARE 7 · 24/7</small></span>
  </a>
  <nav aria-label="أقسام الموقع">
    <a href="#regions">بيوت المملكة</a><a href="#services">سجل الخدمات</a><a href="#promises">وعودنا السبعة</a><a href="#faq">الأسئلة</a><a href="#contact">التواصل</a>
  </nav>
  <img class="vision-mini" src="/img/vision-white.png" alt="رؤية السعودية 2030"><a class="btn btn-green" href="#book">اطلب الرعاية</a>
</div><div class="sadu" aria-hidden="true"></div></header>

<div class="hero" id="top"><div class="wrap">
  <div class="hero-top">
    <div>
      <div class="licensed hero-in" style="--hd:.05s">منشأة مرخّصة من وزارة الصحة</div>
      <div class="eyebrow hero-in" style="--hd:.15s"><span class="tri" aria-hidden="true"><i></i><i></i><i></i></span>رعاية منزلية بهوية سعودية</div>
      <h1><span class="hline"><span style="--hd:.25s">أهلنــــا فــي بيــــوت</span></span><span class="hline"><span style="--hd:.4s"><span class="g">المملكــــة</span>.. بخيــــر</span></span></h1>
      <svg class="pulse" viewBox="0 0 220 34" aria-hidden="true"><path class="roof" d="M4 26 L46 6 L88 26"/><path d="M92 24 H128 L138 10 L148 30 L156 18 H216"/></svg>
    </div>
    <div class="hero-side hero-in" style="--hd:.55s">
      <p>من فناءٍ نجدي في الرياض، إلى رواشين الحجاز وقطّ عسير ونخيل الأحساء — كوادر أفنان المرخّصة تقيم مع أهلكم في بيوتهم، بخصوصيتهم وعاداتهم وكرامتهم، باشتراك من شهر حتى سنة.</p>
      <div class="hero-cta">
        <a class="btn btn-green" href="#book">ابدأ خطة الرعاية</a>
        <a class="btn btn-ghost" href="<?= e($tel) ?>">اتصال <bdi dir="ltr"><?= e($shown) ?></bdi></a>
      </div>
    </div>
  </div>
  <div class="hero-photo hero-in-photo">
    <img id="hero-img" src="/img/d7h/najd.webp" alt="والد سعودي بثوبه الأبيض في فناء بيته النجدي بالرياض وممرضة أفنان جنبه وشعار المركز على سكرابها">
    <span class="float-tag a"><i></i>كادر مرخّص ومدرّب</span>
    <span class="float-tag b"><i></i>رعاية على مدار الساعة</span>
    <span class="float-tag c"><i></i>وجه ثابت يعرفهم بالاسم</span>
    <div class="hero-tag"><span class="tri" aria-hidden="true"><i></i><i></i><i></i></span><b>نجد · الرياض</b><small>رعاية مقيمة ومرافقة يومية لكبارنا، في مجلسهم وفنائهم</small></div>
    <img class="hero-logo" src="/img/d7h/logo.png" alt="مركز أفنان الفائقة للخدمات الطبية">
  </div>
</div></div>

<div class="stats"><div class="wrap" data-reveal>
  <div class="stat"><b><span data-count="250">0</span><i>+</i></b><span>كادر صحي مرخّص ومدرّب</span></div>
  <div class="stat"><b><span data-count="13">0</span></b><span>منطقة نغطيها في المملكة</span></div>
  <div class="stat"><b>24<i>/7</i></b><span>خدمة على مدار الساعة</span></div>
  <div class="stat"><b><span data-count="17">0</span><i>+</i></b><span>خدمة طبية منزلية</span></div>
</div></div>

<div class="manifesto"><div class="wrap">
  <p data-reveal>رعاية طبية <img class="chip" style="object-position:72% 58%" src="/img/d7h/hijaz.webp" alt="ممرضة أفنان وشعار المركز على سكرابها في بيت بالحجاز" loading="lazy"> <b>موثوقة</b>، بلمسة <span class="g">إنسانية</span> <img class="chip" style="object-position:64% 52%" src="/img/d7h/asir.webp" alt="ممرضة أفنان وشعار المركز على سكرابها في بيت بعسير" loading="lazy"> تخلي أهلكم <b>مطمئنين</b>.. في بيوتهم</p>
</div></div>

<div class="ticker" aria-hidden="true"><div class="ticker-track" id="ticker-track"></div></div>

<section id="regions"><div class="wrap">
  <div class="regions-head">
    <div>
      <div class="eyebrow" data-reveal><span class="tri" aria-hidden="true"><i></i><i></i><i></i></span>بيوت المملكة</div>
      <h2 data-reveal>كل بيتٍ له طبعه..<br><span class="g">والرعاية تحترمه</span></h2>
    </div>
    <p class="lead" data-reveal style="--d:.1s">ما نجيب المستشفى لبيتكم، نجيب الرعاية على طبع البيت. تنقّل بين بيوت أهلنا، وشوف وش نقدّم في كل بيت.</p>
  </div>
  <div>
    <div class="region-tabs" id="region-tabs" role="group" aria-label="بيوت المملكة"></div>
    <div class="region-stage">
      <div class="region-img" id="region-img"></div>
      <div class="region-copy" id="region-copy" aria-live="polite"></div>
    </div>
  </div>
</div></section>

<section class="services" id="services"><div class="wrap svc-grid">
  <div class="sticky">
    <div class="eyebrow" data-reveal><span class="tri" aria-hidden="true"><i></i><i></i><i></i></span>سجل الخدمات</div>
    <h2 data-reveal>سبع عشرة خدمة،<br><span class="g">مكتوبة على مهل</span></h2>
    <p class="lead" data-reveal style="--d:.1s;margin-top:18px">افتح أي باب من أبواب السجل، واطلب الخدمة مباشرة على واتساب. كل الخدمات باشتراك من شهر واحد حتى سنة كاملة، وبأدوات معقّمة وكادر مرخّص.</p>
    <p data-reveal style="--d:.16s;margin-top:28px"><a class="btn btn-line" href="#book">ركّب طلبك كاملًا</a></p>
  </div>
  <div id="cats"></div>
</div></section>

<div class="sadu dark" aria-hidden="true"></div>
<section class="promises" id="promises"><div class="wrap">
  <div class="eyebrow" data-reveal ><span class="tri" aria-hidden="true"><i></i><i></i><i></i></span>أفنان CARE 7</div>
  <h2 data-reveal>سبعة وعود،<br><span class="g">ما تتغيّر بتغيّر البيت</span></h2>
  <div class="p-list" id="p-list"></div>
</div></section>
<div class="sadu dark" aria-hidden="true"></div>

<section id="book"><div class="wrap book-grid">
  <div class="book-photo" data-reveal="zoom">
    <img id="book-img" src="/img/d7h/ahsa.webp" alt="والد سعودي يمشي بعصاه بين نخيل بيته في الأحساء وممرضة أفنان ترافقه وشعار المركز على سكرابها" loading="lazy">
  </div>
  <div>
    <div class="eyebrow" data-reveal><span class="tri" aria-hidden="true"><i></i><i></i><i></i></span>طلب الرعاية</div>
    <h2 data-reveal>قول لنا وين البيت،<br><span class="g">ونوصلكم</span></h2>
    <form class="form" id="book-form" data-reveal style="--d:.1s">
      <label for="b-service">الخدمة</label>
      <select id="b-service"></select>
      <label for="b-region">المنطقة</label>
      <select id="b-region"></select>
      <label>مدة الاشتراك</label>
      <div class="pills" id="durs"></div>
      <label>تفضيل الكادر</label>
      <div class="pills three" id="prefs"></div>
      <a class="btn btn-green" id="b-send" target="_blank" rel="noopener" href="<?= e($wa) ?>">أرسل الطلب على واتساب</a>
      <small>باشتراك فقط، من شهر واحد حتى سنة كاملة · فريقنا يرد على مدار الساعة</small>
    </form>
  </div>
</div></section>

<section class="vision"><div class="wrap vision-grid">
  <img src="/img/vision-white.png" alt="شعار رؤية السعودية 2030" data-reveal><div>
    <h2 data-reveal>إنسانُنا أولًا.. في بيته أولًا</h2>
    <p data-reveal style="--d:.1s">مستهدفات رؤية المملكة 2030 في تحوّل القطاع الصحي وجودة الحياة تقرّب الرعاية من الإنسان. شغلنا كل يوم ترجمة عملية لها: متابعة وقائية في البيت، وتعافٍ بين الأهل، وخدمة تصل جميع مناطق المملكة.</p>
  </div>
</div></section>


<section class="faq" id="faq"><div class="wrap faq-grid">
  <div>
    <div class="eyebrow" data-reveal><span class="tri" aria-hidden="true"><i></i><i></i><i></i></span>الأسئلة الشائعة</div>
    <h2 data-reveal>قبل ما تطلبون،<br><span class="g">اسألوا على مهلكم</span></h2>
    <p class="lead" data-reveal style="--d:.1s;margin-top:18px">وإذا ما لقيتوا إجابتكم هنا، فريقنا يرد مباشرة على مدار الساعة.</p>
    <p data-reveal style="--d:.16s;margin-top:26px"><a class="btn btn-green" target="_blank" rel="noopener" href="<?= e($wa) ?>">واتساب <bdi dir="ltr"><?= e($shown) ?></bdi></a></p>
  </div>
  <div id="faq-list" data-reveal style="--d:.08s"></div>
</div></section>

<section id="contact"><div class="wrap">
  <div class="contact-head">
    <div>
      <div class="eyebrow" data-reveal><span class="tri" aria-hidden="true"><i></i><i></i><i></i></span>تواصلوا معنا</div>
      <h2 data-reveal>رقم التواصل،<br><span class="g">كلّمونا في أي وقت</span></h2>
    </div>
    <p class="lead" data-reveal style="--d:.1s">اضغط للمراسلة على واتساب أو للاتصال مباشرة. فريقنا يرد على مدار الساعة، في جميع مناطق المملكة.</p>
  </div>
  <div class="contact-main" data-reveal>
    <a class="contact-card unified" href="<?= e($wa) ?>" target="_blank" rel="noopener">
      <small>واتساب</small><b><bdi dir="ltr"><?= e($shown) ?></bdi></b><span>لطلب الرعاية والاستفسارات على مدار الساعة</span>
    </a>
    <a class="contact-card landline" href="<?= e($tel) ?>">
      <small>اتصال مباشر</small><b><bdi dir="ltr"><?= e($shown) ?></bdi></b><span>مركز أفنان الفائقة للخدمات الطبية المنزلية</span>
    </a>
  </div>
</div></section>

<div class="final"><div class="wrap">
  <span class="tri" aria-hidden="true"><i></i><i></i><i></i><i></i><i></i><i></i><i></i></span>
  <h2 data-reveal>بيتكم في أي منطقة..<br><span class="g">إحنا قريبين</span></h2>
  <p data-reveal style="--d:.1s">ثلاث عشرة منطقة، وكادر واحد يعرف أهلكم بالاسم. كلّمونا الآن.</p>
  <svg class="pulse" viewBox="0 0 220 34" aria-hidden="true"><path class="roof" d="M4 26 L46 6 L88 26"/><path d="M92 24 H128 L138 10 L148 30 L156 18 H216"/></svg>
  <a class="phone" href="<?= e($tel) ?>" data-reveal style="--d:.16s"><bdi dir="ltr"><?= e($shown) ?></bdi></a>
</div></div>
<div class="sadu" aria-hidden="true"></div>

<footer><div class="wrap">
  <div class="f-grid">
    <div>
      <a class="brand" href="#top"><img src="/img/d7h/logo.png" alt="شعار مركز أفنان الفائقة"><span><b>مركز أفنان الفائقة</b><small>CARE 7 · 24/7</small></span></a>
      <p>تمريض منزلي، رعاية كبار السن، علاج طبيعي، تحاليل منزلية ورعاية الأم والمولود باشتراك من شهر حتى سنة، على مدار الساعة في جميع مناطق المملكة.</p>
      <img src="/img/vision-white.png" alt="رؤية السعودية 2030" style="width:130px;margin-top:22px">
    </div>
    <div><h4>تواصل معنا</h4>
      <a target="_blank" rel="noopener" href="<?= e($wa) ?>">واتساب: <bdi dir="ltr"><?= e($shown) ?></bdi></a>
      <a href="<?= e($tel) ?>">اتصال: <bdi dir="ltr"><?= e($shown) ?></bdi></a>
      <a href="#contact">على مدار الساعة</a>
    </div>
    <div><h4>الموقع</h4>
      <a href="#regions">بيوت المملكة</a><a href="#services">سجل الخدمات</a><a href="#promises">وعودنا السبعة</a><a href="#faq">الأسئلة الشائعة</a>
    </div>
  </div>
  <div class="copy"><span>© <?= date('Y') ?> مركز أفنان الفائقة للخدمات الطبية المنزلية</span><span>جميع مناطق المملكة العربية السعودية · على مدار الساعة</span></div>
</div></footer>

<a class="wa-float" target="_blank" rel="noopener" aria-label="تواصل عبر واتساب" href="<?= e($wa) ?>">
<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5.1-1.3A10 10 0 1 0 12 2zm5.2 14.2c-.2.6-1.3 1.2-1.8 1.2-.5.1-1 .2-3.4-.7-2.9-1.2-4.7-4.1-4.9-4.3-.1-.2-1.1-1.5-1.1-2.9s.7-2 1-2.3c.2-.3.5-.3.7-.3h.5c.2 0 .4 0 .6.5l.9 2.1c.1.2.1.4 0 .6l-.4.6-.4.5c-.1.1-.3.3-.1.6.2.3.8 1.3 1.7 2.1 1.2 1 2.1 1.4 2.4 1.5.3.1.5.1.7-.1l1-1.2c.2-.3.4-.2.7-.1l2.1 1c.3.2.5.3.6.4 0 .1 0 .7-.2 1.2z"/></svg></a>

<script>
var reduced=window.matchMedia("(prefers-reduced-motion: reduce)").matches;
var PHONE=<?= json_encode((string) $rep['phone']) ?>,CODE=<?= json_encode((string) $rep['code']) ?>;
function wa(m){return "https://wa.me/"+PHONE+"?text="+encodeURIComponent(m+"\n("+CODE+")")}
function esc(t){return String(t).replace(/[&<>"]/g,function(c){return {"&":"&amp;","<":"&lt;",">":"&gt;",'"':"&quot;"}[c]})}
function pad(n){return (n<10?"0":"")+n}

/* بيوت المملكة */
var REGIONS=[
 {name:"نجد",city:"الرياض والقصيم وحائل",img:"/img/d7h/najd.webp",alt:"والد سعودي في فناء بيته النجدي وممرضة أفنان جنبه وشعار المركز على سكرابها",
  h:"في الفناء، تحت النخلة",p:"كبارنا ما يتركون مجلسهم عشان يتعالجون. الكادر المقيم يعرف مواعيد أدويتهم وقهوتهم وزيارات عيالهم، ويرتّب يومه حولها لا العكس.",
  items:["رعاية مقيمة لكبار السن","متابعة الأدوية والمؤشرات","مرافقة يومية وونس"]},
 {name:"الحجاز",city:"جدة ومكة والمدينة",img:"/img/d7h/hijaz.webp",alt:"أم سعودية تحمل مولودها قرب رواشين بيتها في جدة وممرضة أفنان جنبها وشعار المركز على سكرابها",
  h:"أول العمر، على نور الرواشين",p:"أسابيع المولود الأولى وأمه بعد الولادة تحتاج يدًا خبيرة وبيتًا هاديًا. نعتني بالاثنين في بيتها، وبين أهلها.",
  items:["رعاية الأم والمولود","متابعة ما بعد الولادة","تمريض منزلي مرخّص"]},
 {name:"عسير",city:"أبها وخميس مشيط",img:"/img/d7h/asir.webp",alt:"والدة سعودية في بيتها بعسير قرب جدار القط العسيري وممرضة أفنان جنبها وشعار المركز على سكرابها",
  h:"بيتٌ ملوّن، وحالة مستقرة",p:"السكري والضغط والقلب ما يحتاجون مشاوير متكررة. قياسات وتحاليل ومتابعة دورية في البيت، وتقرير يصل الأسرة وين ما كانت.",
  items:["متابعة الأمراض المزمنة","تحاليل وسحب عينات منزلية","تقارير دورية للأسرة"]},
 {name:"الأحساء",city:"الهفوف والمنطقة الشرقية",img:"/img/d7h/ahsa.webp",alt:"والد سعودي يمشي بين نخيل بيته في الأحساء وممرضة أفنان ترافقه وشعار المركز على سكرابها",
  h:"الخطوة ترجع بين النخيل",p:"بعد العملية أو الإصابة، التأهيل ما يكون في صالة غريبة. جلسات علاج طبيعي في البيت وحديقته، خطوة بعد خطوة لين تثبت المشية.",
  items:["علاج طبيعي منزلي","تأهيل بعد العمليات والإصابات","برامج تحسين الحركة والتوازن"]}
];
var rTabs=document.getElementById("region-tabs"),rImg=document.getElementById("region-img"),rCopy=document.getElementById("region-copy");
REGIONS.forEach(function(r){var im=document.createElement("img");im.src=r.img;im.alt=r.alt;im.loading="lazy";rImg.appendChild(im)});
var rBtns=REGIONS.map(function(r,i){
  var b=document.createElement("button");b.type="button";b.className="rtab";b.setAttribute("aria-pressed","false");
  b.innerHTML="<small>"+r.city+"</small><b>"+r.name+'</b><span class="rtab-bar"></span>';
  b.onclick=function(){setRegion(i)};rTabs.appendChild(b);return b;
});
var regionIdx=0,regionTimer=null,regionsPaused=false;
function scheduleRegion(){
  clearTimeout(regionTimer);
  if(reduced)return;
  regionTimer=setTimeout(function(){if(!regionsPaused)setRegion((regionIdx+1)%REGIONS.length);else scheduleRegion()},6500);
}
function setRegion(i){
  regionIdx=i;
  var r=REGIONS[i];
  Array.prototype.forEach.call(rImg.children,function(im,k){im.classList.toggle("on",k===i)});
  rBtns.forEach(function(b,k){b.setAttribute("aria-pressed",k===i?"true":"false")});
  rCopy.innerHTML='<div class="swap"><span class="where">'+r.name+" · "+r.city+"</span><h3>"+r.h+"</h3><p>"+r.p+"</p><ul>"
    +r.items.map(function(x){return "<li>"+x+"</li>"}).join("")+"</ul></div>";
  /* إعادة تشغيل شريط التقدم */
  var bar=rBtns[i].querySelector(".rtab-bar");
  if(bar){bar.style.animation="none";void bar.offsetWidth;bar.style.animation=""}
  scheduleRegion();
}
setRegion(0);
var regionsSection=document.getElementById("regions");
["mouseenter","focusin","touchstart"].forEach(function(ev){
  regionsSection.addEventListener(ev,function(){regionsPaused=true;document.body.classList.add("regions-paused")},{passive:true});
});
["mouseleave","focusout"].forEach(function(ev){
  regionsSection.addEventListener(ev,function(){regionsPaused=false;document.body.classList.remove("regions-paused");scheduleRegion()});
});

/* سجل الخدمات */
var SERVICES=[
["الخدمات الطبية","الطبيب المنزلي","طبيب متابع لحالتك وحالة أفراد أسرتك في المنزل."],
["الخدمات الطبية","الاستشارات والمتابعة الطبية","استشارة ومتابعة طبية لحالتك مع توصيات مكتوبة."],
["التمريض المنزلي","التمريض المنزلي","رعاية تمريضية احترافية على يد ممرضين مرخّصين في منزلك."],
["التمريض المنزلي","الرعاية التمريضية المستمرة","متابعة تمريضية ممتدة لحالات تحتاج إشرافًا دائمًا."],
["التمريض المنزلي","الرعاية المنزلية المقيمة","ممرض أو مقدم رعاية مقيم داخل المنزل، بعقود شهرية أو سنوية."],
["كبار السن","رعاية كبار السن","رعاية شاملة تحفظ كرامة كبار السن وراحتهم."],
["كبار السن","المساعدة في الأنشطة اليومية","دعم في الاستحمام والملبس والتنقل والوجبات."],
["كبار السن","المتابعة والرعاية المنزلية","متابعة دورية للمؤشرات الحيوية والأدوية."],
["كبار السن","المرافقة والرعاية اليومية","مرافق صحي يقضي اليوم مع المسن."],
["الأم والمولود","رعاية الأم والمولود","عناية متخصصة بالمولود في أسابيعه الأولى."],
["العلاج الطبيعي والتأهيل","العلاج الطبيعي المنزلي","جلسات علاج طبيعي بأجهزة وتمارين داخل منزلك."],
["العلاج الطبيعي والتأهيل","التأهيل بعد العمليات","تأهيل حركي آمن بعد التدخلات الجراحية."],
["العلاج الطبيعي والتأهيل","التأهيل بعد الإصابات","عودة تدريجية للحركة بعد الإصابات الرياضية أو الحوادث."],
["العلاج الطبيعي والتأهيل","برامج تحسين الحركة","برامج لتحسين التوازن والمشي والقدرة البدنية."],
["التحاليل والأشعة","التحاليل والفحوصات المنزلية","إجراء التحاليل المخبرية في منزلك وتسليم النتائج."],
["التحاليل والأشعة","سحب العينات","سحب عينات الدم والعينات المخبرية في المنزل."],
["التحاليل والأشعة","الأشعة المنزلية","تصوير الأشعة في البيت، من غير ما يتحرك المريض للمستشفى."]];
var cats=[];SERVICES.forEach(function(s){if(cats.indexOf(s[0])<0)cats.push(s[0])});
var catsEl=document.getElementById("cats");
cats.forEach(function(c,ci){
  var rows=SERVICES.filter(function(s){return s[0]===c});
  var d=document.createElement("div");d.className="cat"+(ci===2?" open":"");
  d.innerHTML='<button type="button" aria-expanded="'+(ci===2)+'"><span class="n">'+pad(ci+1)+'</span><h3>'+c+'</h3><span class="cnt">'+(rows.length===1?'خدمة واحدة':rows.length===2?'خدمتان':rows.length+' خدمات')+'</span><span class="plus">+</span></button>'
    +'<div class="cat-body"><div class="cat-inner"><div>'+rows.map(function(s){
      return '<div class="svc-row"><div><b>'+s[1]+'</b><p>'+s[2]+'</p></div><a target="_blank" rel="noopener" href="'+wa("السلام عليكم، أرغب في الاستفسار عن خدمة: "+s[1])+'">اطلبها</a></div>'}).join("")+"</div></div></div>";
  d.querySelector("button").onclick=function(){
    var open=d.classList.contains("open");
    Array.prototype.forEach.call(catsEl.children,function(x){x.classList.remove("open");x.querySelector("button").setAttribute("aria-expanded","false")});
    if(!open){d.classList.add("open");d.querySelector("button").setAttribute("aria-expanded","true")}
  };
  catsEl.appendChild(d);
});

/* سبعة وعود */
var PROMISES=[
["وجهٌ ثابت","كادر واحد يعرف المريض باسمه وعاداته، لا وجه غريب كل يوم."],
["ترخيص وتدريب","ممرضون وممرضات مرخّصون ومدرّبون، حسب تفضيلكم وحالة المريض."],
["خصوصية البيت","نحترم طبع كل بيت وخصوصية أهله، في كل منطقة من المملكة."],
["مكافحة العدوى","أدوات معقّمة أحادية الاستخدام، والتزام كامل بإجراءات مكافحة العدوى."],
["خطة واضحة","نراجع الحالة مع الأسرة قبل بدء الرعاية، ونصمّم خطة مكتوبة لها."],
["تقارير تصل أولًا بأول","تقارير واضحة عن حالة المريض تصل الأسرة وين ما كانت."],
["سبعة أيام في الأسبوع","رعاية على مدار الساعة، باشتراك من شهر واحد حتى سنة كاملة."]];
document.getElementById("p-list").innerHTML=PROMISES.map(function(p,i){
  return '<div class="promise" data-reveal style="--d:'+(i*0.05)+'s"><span class="pn">'+pad(i+1)+'</span><h3>'+p[0]+'</h3><p>'+p[1]+"</p></div>"}).join("");

/* الحجز */
var AREAS=["الرياض","مكة المكرمة","المدينة المنورة","المنطقة الشرقية","القصيم","حائل","تبوك","الحدود الشمالية","جازان","نجران","الباحة","الجوف","عسير"];
var sel=document.getElementById("b-service"),reg=document.getElementById("b-region"),send=document.getElementById("b-send");
sel.innerHTML=SERVICES.map(function(s){return "<option>"+s[1]+"</option>"}).join("")+"<option>خدمة أخرى</option>";
sel.value="رعاية كبار السن";
reg.innerHTML=AREAS.map(function(a){return "<option>"+a+"</option>"}).join("");
var durValue="شهر واحد",prefValue="ممرضة";
function update(){send.href=wa("السلام عليكم، أرغب في حجز خدمة: "+sel.value+" · المنطقة: "+reg.value+" · مدة الاشتراك: "+durValue+" · تفضيل الكادر: "+prefValue)}
function pillGroup(el,items,onPick){
  items.forEach(function(it,i){
    var b=document.createElement("button");b.type="button";b.className="pill";
    b.innerHTML="<b>"+it[0]+"</b>"+(it[1]||"");b.setAttribute("aria-pressed",i===0?"true":"false");
    b.onclick=function(){Array.prototype.forEach.call(el.children,function(x){x.setAttribute("aria-pressed","false")});
      b.setAttribute("aria-pressed","true");onPick(it);update()};
    el.appendChild(b);
  });
}
pillGroup(document.getElementById("durs"),[["شهر","واحد","شهر واحد"],["3","أشهر","ثلاثة أشهر"],["6","أشهر","ستة أشهر"],["سنة","كاملة","سنة كاملة"]],function(it){durValue=it[2]});
pillGroup(document.getElementById("prefs"),[["ممرضة",""],["ممرض",""],["حسب الحالة",""]],function(it){prefValue=it[0]});
sel.onchange=update;reg.onchange=update;update();
document.getElementById("book-form").addEventListener("submit",function(e){e.preventDefault()});

/* الأسئلة */
var FAQ=<?= json_encode(array_map(fn($f) => [$f['q'], $f['a']], array_slice($data['faq'], 0, 6)), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?>;
document.getElementById("faq-list").innerHTML=FAQ.map(function(f,i){
  return "<details"+(i===0?" open":"")+'><summary>'+esc(f[0])+"</summary><p>"+esc(f[1])+"</p></details>"}).join("");

/* ظهور وعدّادات */
function countUp(el){
  var end=+el.getAttribute("data-count");if(reduced){el.textContent=end;return}
  var t0=null;
  function tick(t){if(!t0)t0=t;var p=Math.min((t-t0)/1600,1);
    el.textContent=Math.round(end*(1-Math.pow(1-p,4)));
    if(p<1)requestAnimationFrame(tick)}
  requestAnimationFrame(tick);
}
var pending=[];
function revealEl(el){if(el.classList.contains("in"))return;el.classList.add("in");el.querySelectorAll("[data-count]").forEach(countUp)}
var io=new IntersectionObserver(function(es){
  es.forEach(function(e){if(!e.isIntersecting)return;revealEl(e.target);io.unobserve(e.target)});
},{threshold:.05,rootMargin:"0px 0px 10% 0px"});
document.querySelectorAll("[data-reveal]").forEach(function(el){io.observe(el);pending.push(el)});
function sweep(){pending=pending.filter(function(el){
  if(el.classList.contains("in"))return false;
  if(el.getBoundingClientRect().top<innerHeight*1.05){revealEl(el);return false}return true})}
addEventListener("scroll",sweep,{passive:true});sweep();

/* ===== موشن: شريط تقدم، هيدر، بارالاكس، شريط متحرك، تمايل البطاقات ===== */
var progressEl=document.getElementById("progress"),headerEl=document.getElementById("site-header");
var heroImg=document.getElementById("hero-img"),bookImg=document.getElementById("book-img");
var ticking=false;
function motionFrame(){
  ticking=false;
  var y=scrollY,max=document.documentElement.scrollHeight-innerHeight;
  progressEl.style.width=(max>0?(y/max*100):0)+"%";
  headerEl.classList.toggle("scrolled",y>40);
  if(reduced)return;
  [heroImg,bookImg].forEach(function(img){
    if(!img)return;
    var r=img.parentElement.getBoundingClientRect();
    if(r.bottom<0||r.top>innerHeight)return;
    var p=(r.top+r.height/2-innerHeight/2)/innerHeight;
    img.style.transform="scale(1.14) translateY("+(p*-16)+"px)";
  });
}
addEventListener("scroll",function(){if(!ticking){ticking=true;requestAnimationFrame(motionFrame)}},{passive:true});
addEventListener("resize",motionFrame);motionFrame();

var tickerItems=["نجد","رعاية كبار السن","الحجاز","رعاية الأم والمولود","عسير","متابعة الأمراض المزمنة","الأحساء","العلاج الطبيعي المنزلي","13 منطقة","على مدار الساعة","كادر مرخّص","من شهر حتى سنة"];
var tickerHTML=tickerItems.map(function(t){return "<span>"+t+"<i></i></span>"}).join("");
document.getElementById("ticker-track").innerHTML=tickerHTML+tickerHTML;

if(!reduced&&matchMedia("(hover:hover) and (pointer:fine)").matches){
  document.querySelectorAll(".contact-card").forEach(function(card){
    card.addEventListener("pointermove",function(e){
      var r=card.getBoundingClientRect();
      var x=(e.clientX-r.left)/r.width-.5,y=(e.clientY-r.top)/r.height-.5;
      card.style.transform="perspective(900px) rotateY("+(x*-7)+"deg) rotateX("+(y*7)+"deg) translateY(-4px)";
    });
    card.addEventListener("pointerleave",function(){card.style.transform=""});
  });
}
</script>
<script src="/js/gsap.min.js" defer></script>
<script src="/js/ScrollTrigger.min.js" defer></script>
<script src="/js/afnan-motion.js?v=<?= @filemtime(__DIR__ . '/../js/afnan-motion.js') ?>" defer></script>
<script>document.addEventListener("DOMContentLoaded",function(){var A=window.AfnanMotion;if(A&&A.ok)A.auto({"cards": ".contact-card"})});</script>
<?= $track ?>
</body>
</html>
