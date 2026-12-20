<?php
/*
 * Theme «c4v2» (care4) — Mahmoud's new one-page design (afnan_care4_website.zip, 19 Dec 2026), replacing the earlier care4 theme.
 * Rep-site rules: the rep's number and code come from reps.json, every WhatsApp text ends with the site code, noindex,
 * the rep's pixels, FAQ from data.json; no centre-wide numbers, handle or main-site link. Vision 2030 logo kept at Mahmoud's request.
 */
if (!isset($rep, $data, $I)) { http_response_code(404); exit; }
if ($page !== 'home') { header('Location: ' . $u('/'), true, 302); exit; }
?><!doctype html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="robots" content="noindex, nofollow">
<link rel="icon" href="/img/mark.png">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title><?= e(BRAND) ?> | رعاية طبية منزلية في جميع مناطق المملكة</title>
<meta name="description" content="مركز أفنان الفائقة للخدمات الطبية — رعاية طبية وتمريضية مرخّصة داخل بيتكم في 13 منطقة بالمملكة، تبدأ برسالة واتساب واحدة.">
<style>
@font-face{font-family:Thmanyah;src:url(/fonts/thmanyah/thmanyah-sans-Regular.woff2) format('woff2');font-weight:400;font-display:swap}
@font-face{font-family:Thmanyah;src:url(/fonts/thmanyah/thmanyah-sans-Medium.woff2) format('woff2');font-weight:500;font-display:swap}
@font-face{font-family:Thmanyah;src:url(/fonts/thmanyah/thmanyah-sans-Bold.woff2) format('woff2');font-weight:700;font-display:swap}
@font-face{font-family:Thmanyah;src:url(/fonts/thmanyah/thmanyah-sans-Black.woff2) format('woff2');font-weight:900;font-display:swap}
:root{--navy:#01246f;--deep:#011a55;--ink:#0a1f45;--green:#028e40;--wa:#1faa55;--mint:#e7f4ec;--chatbg:#ece5da;--bubble-out:#d9f2c6;--gold:#c69a4a;--mut:#5a6b87;--line:#dde4ee;--r:20px}
*{box-sizing:border-box;margin:0;padding:0}
html{scroll-behavior:smooth}
body{font-family:Thmanyah,system-ui,sans-serif;color:var(--ink);background:#f4f7fb;line-height:1.75;overflow-x:hidden}
img{max-width:100%;display:block}
a{color:inherit;text-decoration:none}
button{font-family:inherit;cursor:pointer}
.wrap{width:min(1160px,100% - 36px);margin-inline:auto}
::selection{background:var(--green);color:#fff}
header{position:sticky;top:0;z-index:60;background:linear-gradient(120deg,var(--deep),var(--navy) 60%,#043a8f);color:#fff;box-shadow:0 6px 24px rgba(1,26,85,.28)}
.hbar{display:flex;align-items:center;gap:12px;padding:9px 0}
.avatar{position:relative;width:48px;height:48px;flex:0 0 48px;border-radius:50%;background:#fff;display:grid;place-items:center}
.avatar img{width:40px;height:40px;object-fit:contain;border-radius:50%}
.avatar::after{content:"";position:absolute;bottom:1px;inset-inline-end:1px;width:12px;height:12px;border-radius:50%;background:#2ee06f;border:2.5px solid var(--deep)}
.hname{line-height:1.3;min-width:0}
.hname b{font-size:16.5px;font-weight:900;display:block;white-space:nowrap}
.hname small{font-size:12px;color:#9fe8bb;font-weight:500}
.hname small i{font-style:normal;color:#c7d6f2}
.hnav{display:none;gap:4px;margin-inline-start:14px}
.hnav a{padding:8px 13px;border-radius:99px;font-size:14px;font-weight:700;color:#d5e1f6}
.hnav a:hover{background:rgba(255,255,255,.13);color:#fff}
.hact{margin-inline-start:auto;display:flex;align-items:center;gap:9px}
.vision-h{height:38px;width:auto;opacity:.95}
.hicon{width:42px;height:42px;border-radius:50%;display:grid;place-items:center;background:rgba(255,255,255,.13);color:#fff;transition:.2s}
.hicon svg{width:20px;height:20px}
.hicon.wa{background:var(--wa)}
.hero{position:relative;background:radial-gradient(700px 420px at 88% -10%,#cdeeda 0,transparent 60%),radial-gradient(640px 460px at -8% 30%,#d7e3f8 0,transparent 60%),linear-gradient(180deg,#eef4fb,#f4f7fb);overflow:hidden}
.hero-grid{display:grid;gap:34px;padding:40px 0 54px;align-items:center}
.lic{display:inline-flex;align-items:center;gap:8px;background:#fff;border:1px solid var(--line);border-radius:99px;padding:6px 15px 6px 12px;font-size:13px;font-weight:700;color:var(--navy);box-shadow:0 4px 14px rgba(1,36,111,.07)}
.lic .dot{width:9px;height:9px;border-radius:50%;background:var(--green);box-shadow:0 0 0 4px #d6f0e0;animation:pulse 2s infinite}
@keyframes pulse{50%{box-shadow:0 0 0 7px #e2f5e9}}
h1{font-size:clamp(33px,6.4vw,58px);font-weight:900;line-height:1.42;color:var(--deep);margin:18px 0 14px;letter-spacing:-.3px}
h1 .g{color:var(--green);position:relative;white-space:nowrap}
h1 .g svg{position:absolute;inset-inline:0;bottom:-4px;width:100%;height:10px}
.hero-sub{font-size:clamp(16px,2.4vw,19px);color:#33476b;max-width:34em;font-weight:500}
.hero-sub b{color:var(--deep)}
.cta-row{display:flex;flex-wrap:wrap;gap:12px;margin-top:26px}
.btn{display:inline-flex;align-items:center;gap:10px;border:0;border-radius:99px;padding:15px 28px;font-size:16.5px;font-weight:900;transition:.22s;min-height:54px}
.btn svg{width:21px;height:21px;flex:0 0 auto}
.btn-wa{background:linear-gradient(120deg,#25c05f,var(--green));color:#fff;box-shadow:0 12px 28px rgba(2,142,64,.34)}
.btn-wa:hover{transform:translateY(-2px)}
.btn-ghost{background:#fff;color:var(--navy);border:1.5px solid #c9d6ec}
.btn .num{direction:ltr;unicode-bidi:embed;letter-spacing:.4px}
.trust{display:flex;flex-wrap:wrap;gap:8px 20px;margin-top:24px;font-size:13.5px;font-weight:700;color:#43597c}
.trust span{display:inline-flex;align-items:center;gap:7px}
.trust svg{width:17px;height:17px;color:var(--green)}
.phone-zone{position:relative;display:flex;justify-content:center}
.phone{position:relative;width:min(380px,100%);background:#10151d;border-radius:46px;padding:11px;box-shadow:0 34px 70px rgba(1,26,85,.35),inset 0 0 0 2px #2a3342;transform:rotate(-1.2deg)}
.screen{border-radius:37px;overflow:hidden;background:var(--chatbg);display:flex;flex-direction:column;height:610px}
.chatbg{flex:1;background-color:var(--chatbg);background-image:radial-gradient(rgba(1,36,111,.055) 1.2px,transparent 1.3px),radial-gradient(rgba(2,142,64,.05) 1.2px,transparent 1.3px);background-size:26px 26px,26px 26px;background-position:0 0,13px 13px;padding:14px 12px;overflow:hidden;display:flex;flex-direction:column;gap:8px}
.phead{background:linear-gradient(120deg,var(--deep),var(--navy));color:#fff;display:flex;align-items:center;gap:10px;padding:12px 14px 10px}
.phead .avatar{width:40px;height:40px;flex-basis:40px}
.phead .avatar img{width:33px;height:33px}
.phead b{font-size:14.5px;display:block;line-height:1.3}
.phead small{font-size:11.5px;color:#9fe8bb}
.phead .ph-ic{margin-inline-start:auto;display:flex;gap:16px;color:#c7d6f2}
.phead .ph-ic svg{width:19px;height:19px}
.daychip{align-self:center;background:#fff;border-radius:9px;padding:2px 14px;font-size:11.5px;font-weight:700;color:#6b7a8d;box-shadow:0 1px 3px rgba(0,0,0,.12)}
.enc{align-self:center;background:#fdf3c6;border-radius:9px;padding:5px 12px;font-size:10.5px;color:#6d5c14;text-align:center;max-width:92%;line-height:1.6;box-shadow:0 1px 3px rgba(0,0,0,.08)}
.msg{max-width:84%;padding:8px 12px 6px;border-radius:14px;font-size:14px;line-height:1.7;position:relative;box-shadow:0 1.5px 3px rgba(20,30,50,.14);opacity:0;transform:translateY(14px) scale(.96);font-weight:500}
.msg.in{opacity:1;transform:none;transition:.45s cubic-bezier(.2,.9,.3,1.25)}
.msg.them{background:#fff;align-self:flex-start;border-start-start-radius:4px}
.msg.me{background:var(--bubble-out);align-self:flex-end;border-start-end-radius:4px}
.msg .t{display:flex;justify-content:flex-end;align-items:center;gap:4px;font-size:10px;color:#7c8a9c;margin-top:2px}
.msg .t svg{width:15px;height:10px;color:#3aa7e8}
.msg b{color:var(--deep)}
.msg .hl{color:var(--green);font-weight:900}
.msg.photo{padding:5px 5px 6px;width:78%}
.msg.photo img{border-radius:10px;aspect-ratio:4/3;object-fit:cover;object-position:top;width:100%}
.msg.photo p{padding:6px 7px 0;font-size:13.5px}
.vitals{display:flex;gap:6px;flex-wrap:wrap;margin:7px 7px 0}
.vitals span{background:var(--mint);color:#04602c;border-radius:8px;padding:1px 9px;font-size:11.5px;font-weight:900}
.typing{background:#fff;align-self:flex-start;border-radius:14px;border-start-start-radius:4px;padding:12px 16px;display:none;gap:5px;box-shadow:0 1.5px 3px rgba(20,30,50,.14)}
.typing.on{display:flex}
.typing i{width:7px;height:7px;border-radius:50%;background:#93a5bb;animation:tp 1s infinite}
.typing i:nth-child(2){animation-delay:.15s}.typing i:nth-child(3){animation-delay:.3s}
@keyframes tp{40%{transform:translateY(-5px);background:var(--green)}}
.composer{display:flex;gap:8px;padding:9px 10px;background:var(--chatbg)}
.composer .field{flex:1;background:#fff;border-radius:99px;padding:11px 18px;font-size:13.5px;color:#8a97a9;display:flex;align-items:center;box-shadow:0 1px 3px rgba(0,0,0,.1)}
.composer .send{width:46px;height:46px;flex:0 0 46px;border-radius:50%;background:var(--wa);color:#fff;display:grid;place-items:center;box-shadow:0 4px 12px rgba(2,142,64,.4)}
.composer .send svg{width:20px;height:20px;transform:scaleX(-1)}
.float-card{position:absolute;background:#fff;border-radius:16px;box-shadow:0 16px 40px rgba(1,26,85,.18);padding:11px 16px;display:flex;align-items:center;gap:11px;z-index:3;animation:floaty 5s ease-in-out infinite}
.float-card .fic{width:40px;height:40px;border-radius:12px;background:var(--mint);color:var(--green);display:grid;place-items:center}
.float-card .fic svg{width:21px;height:21px}
.float-card b{font-size:15px;display:block;line-height:1.35;color:var(--deep)}
.float-card small{font-size:11.5px;color:var(--mut);font-weight:700}
.fc1{top:74px;inset-inline-start:-16px}
.fc2{bottom:44px;inset-inline-end:-4px;animation-delay:1.4s}
@keyframes floaty{50%{transform:translateY(-9px)}}
.stats{background:linear-gradient(120deg,var(--deep),var(--navy) 55%,#04503a);color:#fff}
.stats .wrap{display:grid;grid-template-columns:repeat(2,1fr);padding:8px 0}
.stat{text-align:center;padding:20px 8px}
.stat b{font-size:clamp(28px,5vw,40px);font-weight:900;display:block;line-height:1.2}
.stat b em{font-style:normal;color:#3fe08a}
.stat span{font-size:13.5px;color:#bccdf0;font-weight:700}
section{padding:72px 0}
.kicker{display:inline-flex;align-items:center;gap:8px;background:var(--mint);color:#04602c;font-weight:900;font-size:13px;border-radius:99px;padding:5px 16px}
h2{font-size:clamp(27px,4.6vw,42px);font-weight:900;color:var(--deep);line-height:1.5;margin:14px 0 10px}
h2 .g{color:var(--green)}
.lead{color:#43597c;font-size:17px;max-width:42em;font-weight:500}
.center{text-align:center}.center .lead{margin-inline:auto}
.rv{transition:.7s cubic-bezier(.2,.8,.3,1)}
.rv.in{opacity:1;transform:none}
.thread-sec{background:linear-gradient(180deg,#f4f7fb,#e9eef6)}
.thread{max-width:760px;margin:44px auto 0;background-color:var(--chatbg);background-image:radial-gradient(rgba(1,36,111,.05) 1.2px,transparent 1.3px),radial-gradient(rgba(2,142,64,.045) 1.2px,transparent 1.3px);background-size:26px 26px,26px 26px;background-position:0 0,13px 13px;border-radius:30px;padding:26px 18px 30px;box-shadow:inset 0 0 0 1px #e0d8c8,0 24px 60px rgba(1,26,85,.12);display:flex;flex-direction:column;gap:10px}
.thread .msg{font-size:15.5px;opacity:1;transform:none}
.thread .msg.photo{width:min(440px,90%)}
.thread .msg.photo img{aspect-ratio:16/10}
.step-tag{display:inline-block;background:var(--navy);color:#fff;font-size:11px;font-weight:900;border-radius:7px;padding:1px 10px;margin-bottom:5px}
.msg.me .step-tag{background:var(--green)}
.chips{display:flex;flex-wrap:wrap;gap:9px;margin:34px 0 26px;justify-content:center}
.chip{border:1.5px solid #c9d6ec;background:#fff;color:var(--navy);font-weight:900;font-size:14px;border-radius:99px;padding:10px 20px;min-height:44px;transition:.2s}
.chip.on{background:var(--navy);color:#fff;border-color:var(--navy);box-shadow:0 8px 20px rgba(1,36,111,.25)}
.sgrid{display:grid;gap:16px}
.scard{background:#fff;border:1px solid var(--line);border-radius:var(--r);padding:22px;display:flex;flex-direction:column;transition:.25s}
.scard:hover{transform:translateY(-4px);box-shadow:0 18px 40px rgba(1,36,111,.12);border-color:#bcd9c7}
.scard .cat{font-size:11.5px;font-weight:900;color:var(--green);background:var(--mint);align-self:flex-start;border-radius:7px;padding:2px 11px}
.scard h3{font-size:19px;font-weight:900;color:var(--deep);margin:11px 0 6px;line-height:1.55}
.scard p{font-size:14.5px;color:#4a5d7d;font-weight:500;flex:1}
.scard a{margin-top:16px;display:inline-flex;align-items:center;gap:8px;font-weight:900;font-size:14px;color:var(--green);background:#eef8f1;border-radius:99px;padding:9px 17px;align-self:flex-start;min-height:40px;transition:.2s}
.scard a:hover{background:var(--green);color:#fff}
.scard a svg{width:16px;height:16px}
.scard.hide{display:none}
.areas-sec{background:linear-gradient(150deg,var(--deep),var(--navy) 60%,#043d33);color:#fff;position:relative;overflow:hidden}
.areas-sec::before{content:"";position:absolute;inset:0;background:radial-gradient(600px 340px at 85% 0%,rgba(2,142,64,.35),transparent 60%),radial-gradient(rgba(255,255,255,.07) 1.2px,transparent 1.3px);background-size:auto,26px 26px}
.areas-sec .wrap{position:relative}
.areas-sec h2{color:#fff}.areas-sec .lead{color:#bccdf0}
.areas-sec .kicker{background:rgba(255,255,255,.13);color:#9fe8bb}
.agrid{display:flex;flex-wrap:wrap;gap:10px;margin-top:36px}
.area{border:1.5px solid rgba(255,255,255,.28);background:rgba(255,255,255,.07);color:#e6edfa;font-weight:900;font-size:15px;border-radius:99px;padding:11px 22px;min-height:48px;display:inline-flex;align-items:center;gap:8px;transition:.2s}
.area svg{width:15px;height:15px;color:#3fe08a}
.area:hover{border-color:#3fe08a;transform:translateY(-2px)}
.area.on{background:var(--green);border-color:var(--green);color:#fff;box-shadow:0 10px 26px rgba(2,142,64,.45)}
.area.on svg{color:#fff}
.area-note{margin-top:22px;font-size:14.5px;color:#9fb4d8;font-weight:700}
.area-note b{color:#3fe08a}
.book-grid{display:grid;gap:30px;margin-top:44px;align-items:start}
.form{background:#fff;border:1px solid var(--line);border-radius:26px;padding:26px 22px;box-shadow:0 20px 50px rgba(1,36,111,.09)}
.form label{display:block;font-weight:900;font-size:14px;color:var(--deep);margin:16px 0 7px}
.form label:first-child{margin-top:0}
.form input,.form select,.form textarea{width:100%;font-family:inherit;font-size:15.5px;font-weight:500;color:var(--ink);border:1.5px solid var(--line);border-radius:14px;padding:13px 16px;background:#f8fafd;outline:0;transition:.2s;min-height:52px}
.form textarea{min-height:76px;resize:vertical}
.form input:focus,.form select:focus,.form textarea:focus{border-color:var(--green);background:#fff;box-shadow:0 0 0 4px #e2f5e9}
.seg{display:flex;flex-wrap:wrap;gap:8px}
.seg button{border:1.5px solid var(--line);background:#f8fafd;border-radius:99px;padding:10px 18px;font-weight:900;font-size:13.5px;color:#43597c;min-height:44px;transition:.2s}
.seg button.on{background:var(--navy);color:#fff;border-color:var(--navy)}
.preview{position:sticky;top:92px}
.pv-phone{background:#10151d;border-radius:38px;padding:10px;box-shadow:0 28px 60px rgba(1,26,85,.3)}
.pv-screen{border-radius:30px;overflow:hidden;background:var(--chatbg)}
.pv-chat{background-color:var(--chatbg);background-image:radial-gradient(rgba(1,36,111,.055) 1.2px,transparent 1.3px);background-size:26px 26px;padding:18px 14px;display:flex;flex-direction:column;gap:9px;min-height:260px}
.pv-chat .msg{opacity:1;transform:none;font-size:14.5px;white-space:pre-line;max-width:92%}
.send-big{width:100%;justify-content:center;margin-top:16px;font-size:17.5px;padding:17px}
.pv-note{text-align:center;font-size:13px;color:var(--mut);font-weight:700;margin-top:12px}
.faq-sec{background:#eef3fa}
.faq{max-width:800px;margin:40px auto 0;display:flex;flex-direction:column;gap:12px}
.qa{background:#fff;border:1px solid var(--line);border-radius:18px;overflow:hidden}
.qa button{width:100%;background:none;border:0;display:flex;align-items:center;gap:12px;text-align:start;padding:18px 20px;font-size:16.5px;font-weight:900;color:var(--deep);min-height:60px}
.qa .q-ic{width:34px;height:34px;flex:0 0 34px;border-radius:50%;background:var(--bubble-out);color:#2c6b12;display:grid;place-items:center;font-size:15px}
.qa .chev{margin-inline-start:auto;transition:.3s;color:var(--mut);flex:0 0 auto}
.qa .chev svg{width:19px;height:19px}
.qa.open .chev{transform:rotate(180deg)}
.qa .ans{max-height:0;overflow:hidden;transition:max-height .45s ease}
.qa .ans-in{margin:0 20px 18px;background:#f2f7f3;border-radius:14px;border-start-start-radius:4px;padding:14px 18px;font-size:15px;color:#33476b;font-weight:500}
footer{background:linear-gradient(160deg,var(--deep),#010f33);color:#bccdf0;padding:60px 0 130px}
.fgrid{display:grid;gap:34px}
.flogo{height:92px;width:auto}
.fvision{height:52px;width:auto;margin-top:18px}
footer p{font-size:14.5px;max-width:30em;font-weight:500;margin-top:14px}
footer h4{color:#fff;font-size:16px;font-weight:900;margin-bottom:14px}
.flinks a{display:block;padding:6px 0;font-size:14.5px;font-weight:700;min-height:36px}
.flinks a:hover{color:#3fe08a}
.fcontact a{display:flex;align-items:center;gap:12px;background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.14);border-radius:16px;padding:13px 17px;margin-bottom:10px;font-weight:900;color:#fff}
.fcontact .fic{width:38px;height:38px;flex:0 0 38px;border-radius:11px;background:var(--wa);display:grid;place-items:center;color:#fff}
.fcontact .fic.nv{background:#123a86}
.fcontact .fic svg{width:19px;height:19px}
.fcontact small{display:block;font-size:11.5px;color:#8fa5c9;font-weight:700}
.fcontact .num{direction:ltr;unicode-bidi:embed;letter-spacing:.5px;font-size:17px}
.fbot{border-top:1px solid rgba(255,255,255,.12);margin-top:44px;padding-top:20px;display:flex;flex-wrap:wrap;gap:8px 24px;font-size:13px;font-weight:700;color:#7e95ba}
.fbot .code{margin-inline-start:auto;background:rgba(255,255,255,.09);border-radius:8px;padding:2px 13px;color:#c7d6f2;direction:ltr}
.sticky{position:fixed;inset-inline:0;bottom:0;z-index:70;display:flex;gap:10px;padding:10px 14px calc(10px + max(env(safe-area-inset-bottom,0px),var(--bottom-padding,0px)));background:rgba(255,255,255,.92);backdrop-filter:blur(14px);border-top:1px solid var(--line);box-shadow:0 -8px 30px rgba(1,26,85,.12)}
.sticky a{flex:1;display:flex;align-items:center;justify-content:center;gap:9px;border-radius:99px;padding:14px;font-weight:900;font-size:15.5px;min-height:54px}
.sticky a svg{width:20px;height:20px}
.sticky .s-wa{background:linear-gradient(120deg,#25c05f,var(--green));color:#fff;box-shadow:0 8px 22px rgba(2,142,64,.35);flex:1.5}
.sticky .s-call{background:var(--navy);color:#fff}
@media(min-width:640px){.sgrid{grid-template-columns:repeat(2,1fr)}.stats .wrap{grid-template-columns:repeat(4,1fr)}}
@media(min-width:960px){.hnav{display:flex}.hero-grid{grid-template-columns:1.05fr .95fr;padding:64px 0 80px}.sgrid{grid-template-columns:repeat(3,1fr)}.book-grid{grid-template-columns:1.05fr .95fr}.fgrid{grid-template-columns:1.3fr .7fr 1fr}.sticky{display:none}footer{padding-bottom:40px}.thread{padding:34px 34px 38px}}
@media(max-width:480px){.float-card{padding:8px 12px}.float-card b{font-size:13px}.fc1{top:8px}.fc2{bottom:14px}.vision-h{display:none}.hname small i{display:none}}
@media(prefers-reduced-motion:reduce){*{animation:none!important;transition:none!important}.rv,.msg{opacity:1!important;transform:none!important}}
</style>
<?= $px ?>
</head>
<body>
<header>
 <div class="wrap hbar">
  <a href="#top" class="avatar" aria-label="أفنان الفائقة"><img src="/img/n4/logo.png" alt="شعار مركز أفنان الفائقة"></a>
  <div class="hname"><b>مركز أفنان الفائقة</b><small>متصل الآن <i>· يرد عادةً خلال دقائق</i></small></div>
  <nav class="hnav"><a href="#how">كيف نبدأ؟</a><a href="#services">الخدمات</a><a href="#areas">مناطقنا</a><a href="#faq">الأسئلة</a></nav>
  <div class="hact">
   <img class="vision-h" src="/img/n4/vision-white.png" alt="رؤية السعودية 2030">
   <a class="hicon" href="<?= e($tel) ?>" aria-label="اتصلوا بنا"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M5 4h4l2 5-2.5 1.5a12 12 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/></svg></a>
   <a class="hicon wa" data-wa aria-label="واتساب"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm0 18.2a8.2 8.2 0 0 1-4.2-1.2l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.2zm4.6-6.1c-.3-.1-1.5-.7-1.7-.8-.2-.1-.4-.1-.6.1l-.8 1c-.1.2-.3.2-.5.1a6.7 6.7 0 0 1-3.3-2.9c-.3-.4 0-.5.2-.8l.5-.6c.1-.2.1-.4 0-.5l-.8-1.9c-.2-.5-.4-.4-.6-.4h-.5a1 1 0 0 0-.7.3A2.9 2.9 0 0 0 6.9 9c0 1.4.7 2.7 1.5 3.7a15 15 0 0 0 4.4 3.4c1.6.7 2 .8 2.7.7a2.3 2.3 0 0 0 1.5-1c.1-.4.1-.7 0-.8l-.4-.1z"/></svg></a>
  </div>
 </div>
</header>
<main id="top">
<div class="hero">
 <div class="wrap hero-grid">
  <div>
   <span class="lic"><span class="dot"></span>منشأة مرخّصة من وزارة الصحة</span>
   <h1>رعاية طبية منزلية<br>تبدأ <span class="g">برسالة واتساب<svg viewBox="0 0 200 12" preserveAspectRatio="none"><path d="M2 9 Q 100 1 198 7" fill="none" stroke="#c69a4a" stroke-width="4.5" stroke-linecap="round"/></svg></span> واحدة</h1>
   <p class="hero-sub">اكتبوا لنا حالة أهلكم بجملة واحدة، ونرد عليكم بخطة رعاية واضحة وفريق طبي وتمريضي مرخّص يصل إلى بيتكم — <b>من غير نماذج طويلة، ومن غير انتظار</b>. وبعدها توصلكم تقارير الزيارات والقياسات في نفس المحادثة.</p>
   <div class="cta-row">
    <a class="btn btn-wa" data-wa><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm0 18.2a8.2 8.2 0 0 1-4.2-1.2l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.2zm4.6-6.1c-.3-.1-1.5-.7-1.7-.8-.2-.1-.4-.1-.6.1l-.8 1c-.1.2-.3.2-.5.1a6.7 6.7 0 0 1-3.3-2.9c-.3-.4 0-.5.2-.8l.5-.6c.1-.2.1-.4 0-.5l-.8-1.9c-.2-.5-.4-.4-.6-.4h-.5a1 1 0 0 0-.7.3A2.9 2.9 0 0 0 6.9 9c0 1.4.7 2.7 1.5 3.7a15 15 0 0 0 4.4 3.4c1.6.7 2 .8 2.7.7a2.3 2.3 0 0 0 1.5-1c.1-.4.1-.7 0-.8l-.4-.1z"/></svg>ابدؤوا المحادثة الآن</a>
    <a class="btn btn-ghost" href="<?= e($tel) ?>"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M5 4h4l2 5-2.5 1.5a12 12 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/></svg><span class="num"><?= e($shown) ?></span></a>
   </div>
   <div class="trust">
    <span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l7 3v5c0 5-3 8.5-7 10-4-1.5-7-5-7-10V6z"/><path d="M9 12l2 2 4-4.5"/></svg>فريق مرخّص ومؤمّن</span>
    <span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3.5 2"/></svg>خدمة على مدار الساعة</span>
    <span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 21s-7-5.3-7-11a7 7 0 0 1 14 0c0 5.7-7 11-7 11z"/><circle cx="12" cy="10" r="2.6"/></svg>13 منطقة بالمملكة</span>
   </div>
  </div>
  <div class="phone-zone">
   <div class="float-card fc1"><span class="fic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round"><path d="M4 12h4l2.5-6 3.5 11 2.5-5H20"/></svg></span><span><b>قياسات اليوم وصلت</b><small>ضغط · سكر · أكسجين</small></span></div>
   <div class="float-card fc2"><span class="fic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6L9 17l-5-5"/></svg></span><span><b>الزيارة تأكدت</b><small>غدًا 9 صباحًا · ممرضة مقيمة</small></span></div>
   <div class="phone">
    <div class="screen">
     <div class="phead">
      <span class="avatar"><img src="/img/n4/logo.png" alt=""></span>
      <span><b>أفنان الفائقة · الرعاية المنزلية</b><small id="ppresence">متصل الآن</small></span>
      <span class="ph-ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="2.5" y="6" width="13" height="12" rx="3"/><path d="M15.5 10.5L21 7v10l-5.5-3.5"/></svg><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M5 4h4l2 5-2.5 1.5a12 12 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/></svg></span>
     </div>
     <div class="chatbg" id="heroChat">
      <span class="daychip">اليوم</span>
      <span class="enc">محادثتكم مع فريق الرعاية خاصة وآمنة، وتفاصيل الحالة لا تخرج منها أبدًا.</span>
     </div>
     <div class="composer"><span class="field">اكتبوا رسالتكم هنا…</span><span class="send"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M3 20.5v-7L16 12 3 10.5v-7L22 12z"/></svg></span></div>
    </div>
   </div>
  </div>
 </div>
</div>
<div class="stats"><div class="wrap" id="statsWrap">
 <div class="stat"><b><em>+</em><span data-count="250">0</span></b><span>طبيب وممرض ومعالج</span></div>
 <div class="stat"><b><span data-count="17">0</span></b><span>خدمة طبية منزلية</span></div>
 <div class="stat"><b><span data-count="13">0</span></b><span>منطقة نصل إليها</span></div>
 <div class="stat"><b>24<em>/</em>7</b><span>ردّ ورعاية بلا توقف</span></div>
</div></div>
<section class="thread-sec" id="how">
 <div class="wrap">
  <div class="center rv">
   <span class="kicker">كيف تتم المحادثة؟</span>
   <h2>من أول رسالة… إلى <span class="g">صورة أهلكم وهم بخير</span></h2>
   <p class="lead">أربع خطوات داخل محادثة واحدة، وتشوفون كل خطوة وهي تحصل — بالقياسات والصور، لا بالوعود.</p>
  </div>
  <div class="thread" id="thread">
   <span class="daychip">السبت</span>
   <div class="msg me"><span class="step-tag">الخطوة 1 · رسالتكم</span><br>السلام عليكم، والدتي كبيرة بالسن وعندها سكري وضغط، ونحتاج ممرضة تتابعها في البيت بالرياض.<span class="t">9:02 ص <svg viewBox="0 0 18 11" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M1 6l3.5 3.5L11 2.5M7 9.5L13.5 2.5"/></svg></span></div>
   <div class="msg them"><span class="step-tag">الخطوة 2 · ردّنا وخطة الرعاية</span><br>وعليكم السلام، الله يحفظها لكم. جهزنا لها خطة: <b>زيارات تمريضية منتظمة</b> لقياس الضغط والسكر وتنظيم الأدوية، ومتابعة طبيب دورية، وتقرير يصلكم هنا بعد كل زيارة. نبدأ متى ما يناسبكم.<span class="t">9:07 ص</span></div>
   <div class="msg me">ممتاز، نبدأ من بكرة إن شاء الله.<span class="t">9:10 ص <svg viewBox="0 0 18 11" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M1 6l3.5 3.5L11 2.5M7 9.5L13.5 2.5"/></svg></span></div>
   <span class="daychip">الأحد</span>
   <div class="msg them photo"><img src="/img/n4/elder.webp" alt="ممرضة أفنان تقيس ضغط مسنّة سعودية في بيتها"><p><span class="step-tag">الخطوة 3 · الزيارة الأولى</span><br>وصلنا واطمأنينا عليها، وهي اليوم أهدى وأحسن. أخذنا قياساتها وراجعنا أدويتها معها على القهوة.</p><span class="vitals"><span>الضغط 128/82</span><span>السكر 132</span><span>الأكسجين 98%</span></span><span class="t">10:24 ص</span></div>
   <div class="msg them photo"><img src="/img/n4/physio.webp" alt="معالجة طبيعية من أفنان تساعد مريضًا سعوديًا على المشي بعد عملية"><p>ومع كل زيارة نبني على اللي قبلها: جلسات علاج طبيعي متدرجة، وخطوات اليوم أكثر من خطوات أمس.</p><span class="vitals"><span>جلسة علاج طبيعي</span><span>مشي آمن بالمسند</span></span><span class="t">11:15 ص</span></div>
   <div class="msg them photo"><img src="/img/n4/mother.webp" alt="ممرضة أفنان تعتني بمولود جديد مع والدته في البيت"><p><span class="step-tag">الخطوة 4 · متابعة لا تنقطع</span><br>وللأمهات الجدد نفس الطمأنينة: عناية بالمولود ودعم للأم في أسابيعها الأولى، وتقرير لكل زيارة يصل العائلة أولًا بأول.</p><span class="t">6:40 م</span></div>
   <div class="msg me">الله يعطيكم العافية، هذا بالضبط اللي كنا نحتاجه.<span class="t">6:44 م <svg viewBox="0 0 18 11" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M1 6l3.5 3.5L11 2.5M7 9.5L13.5 2.5"/></svg></span></div>
  </div>
 </div>
</section>
<section id="services">
 <div class="wrap">
  <div class="center rv">
   <span class="kicker">17 خدمة داخل البيت</span>
   <h2>وش تحتاجون؟ <span class="g">اختاروا واطلبوها برسالة</span></h2>
   <p class="lead">كل خدمة لها زر يفتح واتساب برسالة جاهزة باسمها — عدّلوا فيها ما تشاؤون قبل الإرسال.</p>
  </div>
  <div class="chips" id="chips"></div>
  <div class="sgrid" id="sgrid"></div>
 </div>
</section>
<section class="areas-sec" id="areas">
 <div class="wrap">
  <div class="rv">
   <span class="kicker">تغطية المملكة</span>
   <h2>بيتكم في أي منطقة؟ <span style="color:#3fe08a">نوصلكم</span></h2>
   <p class="lead">نخدم المناطق الثلاث عشرة كلها بفرق محلية تعرف أحياءها. اختاروا منطقتكم وستدخل تلقائيًا في رسالة الحجز بالأسفل.</p>
  </div>
  <div class="agrid" id="agrid"></div>
  <p class="area-note" id="areaNote">لم تختاروا منطقة بعد — <b>اضغطوا على منطقتكم</b> لتجهيز رسالتكم.</p>
 </div>
</section>
<section id="book">
 <div class="wrap">
  <div class="center rv">
   <span class="kicker">رسالة الحجز</span>
   <h2>جهّزوا رسالتكم هنا، <span class="g">وشوفوها قبل ما ترسلونها</span></h2>
   <p class="lead">عبّؤوا ما تعرفونه فقط، والباقي نسألكم عنه في المحادثة. المعاينة تتحدث مع كل حرف تكتبونه.</p>
  </div>
  <div class="book-grid">
   <form class="form" id="bookForm" autocomplete="off">
    <label for="fName">اسمكم الكريم</label>
    <input id="fName" type="text" placeholder="مثال: أبو فهد">
    <label for="fService">الخدمة المطلوبة</label>
    <select id="fService"></select>
    <label for="fArea">المنطقة</label>
    <select id="fArea"></select>
    <label>متى تحتاجون البدء؟</label>
    <div class="seg" id="fWhen"><button type="button" class="on">في أقرب وقت</button><button type="button">خلال هذا الأسبوع</button><button type="button">أستفسر أولًا</button></div>
    <label>نوع الرعاية</label>
    <div class="seg" id="fType"><button type="button" class="on">زيارات منتظمة</button><button type="button">ممرض/ة مقيم/ة</button><button type="button">لست متأكدًا</button></div>
    <label for="fNotes">نبذة عن الحالة <span style="color:var(--mut);font-weight:700">(اختياري)</span></label>
    <textarea id="fNotes" placeholder="مثال: والدتي عمرها 78، سكري وضغط، وتحتاج متابعة أدوية وقياسات…"></textarea>
   </form>
   <div class="preview">
    <div class="pv-phone"><div class="pv-screen">
     <div class="phead"><span class="avatar"><img src="/img/n4/logo.png" alt=""></span><span><b>أفنان الفائقة · الرعاية المنزلية</b><small>متصل الآن</small></span></div>
     <div class="pv-chat"><span class="daychip">اليوم</span><div class="msg me" id="pvMsg"></div></div>
    </div></div>
    <a class="btn btn-wa send-big" id="sendBtn" target="_blank" rel="noopener"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm0 18.2a8.2 8.2 0 0 1-4.2-1.2l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.2zm4.6-6.1c-.3-.1-1.5-.7-1.7-.8-.2-.1-.4-.1-.6.1l-.8 1c-.1.2-.3.2-.5.1a6.7 6.7 0 0 1-3.3-2.9c-.3-.4 0-.5.2-.8l.5-.6c.1-.2.1-.4 0-.5l-.8-1.9c-.2-.5-.4-.4-.6-.4h-.5a1 1 0 0 0-.7.3A2.9 2.9 0 0 0 6.9 9c0 1.4.7 2.7 1.5 3.7a15 15 0 0 0 4.4 3.4c1.6.7 2 .8 2.7.7a2.3 2.3 0 0 0 1.5-1c.1-.4.1-.7 0-.8l-.4-.1z"/></svg>إرسال الرسالة عبر واتساب</a>
    <p class="pv-note">تُفتح المحادثة على رقم <span dir="ltr"><?= e($shown) ?></span> والرسالة جاهزة فيها — الإرسال بقراركم أنتم.</p>
   </div>
  </div>
 </div>
</section>
<section class="faq-sec" id="faq">
 <div class="wrap">
  <div class="center rv">
   <span class="kicker">أسئلة تتكرر في المحادثات</span>
   <h2>سألتمونا… <span class="g">وهذا ردّنا</span></h2>
  </div>
  <div class="faq" id="faqList"></div>
 </div>
</section>
</main>
<footer>
 <div class="wrap">
  <div class="fgrid">
   <div>
    <img class="flogo" src="/img/n4/logo-white.png" alt="مركز أفنان الفائقة للخدمات الطبية">
    <p>مركز أفنان الفائقة للخدمات الطبية — منشأة مرخّصة من وزارة الصحة تقدّم الرعاية الطبية والتمريضية داخل البيوت في مناطق المملكة الثلاث عشرة، بفريق يعرف أهلكم بالاسم ويتابعهم يومًا بيوم.</p>
    <img class="fvision" src="/img/n4/vision-white.png" alt="رؤية السعودية 2030">
   </div>
   <div>
    <h4>تصفّحوا الموقع</h4>
    <nav class="flinks"><a href="#how">كيف تتم المحادثة؟</a><a href="#services">الخدمات الـ17</a><a href="#areas">مناطق التغطية</a><a href="#book">رسالة الحجز</a><a href="#faq">الأسئلة الشائعة</a></nav>
   </div>
   <div>
    <h4>تواصلوا مع مستشار الرعاية</h4>
    <div class="fcontact">
     <a data-wa><span class="fic"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm0 18.2a8.2 8.2 0 0 1-4.2-1.2l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.2zm4.6-6.1c-.3-.1-1.5-.7-1.7-.8-.2-.1-.4-.1-.6.1l-.8 1c-.1.2-.3.2-.5.1a6.7 6.7 0 0 1-3.3-2.9c-.3-.4 0-.5.2-.8l.5-.6c.1-.2.1-.4 0-.5l-.8-1.9c-.2-.5-.4-.4-.6-.4h-.5a1 1 0 0 0-.7.3A2.9 2.9 0 0 0 6.9 9c0 1.4.7 2.7 1.5 3.7a15 15 0 0 0 4.4 3.4c1.6.7 2 .8 2.7.7a2.3 2.3 0 0 0 1.5-1c.1-.4.1-.7 0-.8l-.4-.1z"/></svg></span><span><small>واتساب · ردّ خلال دقائق عادةً</small><span class="num"><?= e($shown) ?></span></span></a>
     <a href="<?= e($tel) ?>"><span class="fic nv"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M5 4h4l2 5-2.5 1.5a12 12 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/></svg></span><span><small>اتصال مباشر · على مدار الساعة</small><span class="num"><?= e($shown) ?></span></span></a>
    </div>
   </div>
  </div>
  <div class="fbot"><span>© مركز أفنان الفائقة للخدمات الطبية</span><span>منشأة مرخّصة من وزارة الصحة</span><span class="code"><?= e($rep['code']) ?></span></div>
 </div>
</footer>
<div class="sticky">
 <a class="s-wa" data-wa><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm0 18.2a8.2 8.2 0 0 1-4.2-1.2l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.2zm4.6-6.1c-.3-.1-1.5-.7-1.7-.8-.2-.1-.4-.1-.6.1l-.8 1c-.1.2-.3.2-.5.1a6.7 6.7 0 0 1-3.3-2.9c-.3-.4 0-.5.2-.8l.5-.6c.1-.2.1-.4 0-.5l-.8-1.9c-.2-.5-.4-.4-.6-.4h-.5a1 1 0 0 0-.7.3A2.9 2.9 0 0 0 6.9 9c0 1.4.7 2.7 1.5 3.7a15 15 0 0 0 4.4 3.4c1.6.7 2 .8 2.7.7a2.3 2.3 0 0 0 1.5-1c.1-.4.1-.7 0-.8l-.4-.1z"/></svg>واتساب · ابدؤوا المحادثة</a>
 <a class="s-call" href="<?= e($tel) ?>"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M5 4h4l2 5-2.5 1.5a12 12 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/></svg>اتصال</a>
</div>
<script>
var PHONE="<?= e($rep['phone']) ?>", CODE="(<?= e($rep['code']) ?>)";
function waLink(t){return "https://wa.me/"+PHONE+"?text="+encodeURIComponent(t+" "+CODE)}
var WA='<svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm0 18.2a8.2 8.2 0 0 1-4.2-1.2l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.2zm4.6-6.1c-.3-.1-1.5-.7-1.7-.8-.2-.1-.4-.1-.6.1l-.8 1c-.1.2-.3.2-.5.1a6.7 6.7 0 0 1-3.3-2.9c-.3-.4 0-.5.2-.8l.5-.6c.1-.2.1-.4 0-.5l-.8-1.9c-.2-.5-.4-.4-.6-.4h-.5a1 1 0 0 0-.7.3A2.9 2.9 0 0 0 6.9 9c0 1.4.7 2.7 1.5 3.7a15 15 0 0 0 4.4 3.4c1.6.7 2 .8 2.7.7a2.3 2.3 0 0 0 1.5-1c.1-.4.1-.7 0-.8l-.4-.1z"/></svg>';
var TICKS='<svg viewBox="0 0 18 11" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M1 6l3.5 3.5L11 2.5M7 9.5L13.5 2.5"/></svg>';
document.querySelectorAll("[data-wa]").forEach(function(a){a.href=waLink("السلام عليكم، أرغب في الاستفسار عن خدمات الرعاية الطبية المنزلية لدى مركز أفنان الفائقة.");a.target="_blank";a.rel="noopener"});
var chat=document.getElementById("heroChat"), presence=document.getElementById("ppresence");
var SCRIPT=[
 {who:"me",html:"السلام عليكم، والدي طلع من عملية قبل أسبوع ويحتاج متابعة وعلاج طبيعي في البيت.",t:"10:14 ص"},
 {who:"them",html:"وعليكم السلام ورحمة الله، والحمد لله على سلامته. <b>نرتب له خطة كاملة</b>: متابعة جرح العملية، وجلسات علاج طبيعي متدرجة، وقياسات يومية توصلكم هنا.",t:"10:16 ص"},
 {who:"them",photo:"/img/n4/hero.webp",html:"هذه ممرضتنا المسؤولة عن حالته، بتكون وجهًا ثابتًا يعرفه ويرتاح له.",t:"10:16 ص"},
 {who:"me",html:"ممتاز. متى تقدرون تبدؤون؟",t:"10:18 ص"},
 {who:"them",html:"من <span class=\"hl\">غدًا صباحًا</span> إن شاء الله، وأول تقرير يصلكم بعد الزيارة مباشرة.",t:"10:19 ص"}];
var reduced=window.matchMedia("(prefers-reduced-motion: reduce)").matches;
function addMsg(m){
 var d=document.createElement("div");d.className="msg "+m.who+(m.photo?" photo":"");
 d.innerHTML=(m.photo?'<img src="'+m.photo+'" alt="ممرضة أفنان مع مسنّ سعودي في بيته"><p>'+m.html+"</p>":m.html)+'<span class="t">'+m.t+(m.who==="me"?" "+TICKS:"")+"</span>";
 chat.appendChild(d);
 requestAnimationFrame(function(){requestAnimationFrame(function(){d.classList.add("in")})});
 chat.scrollTop=chat.scrollHeight;
}
if(reduced){SCRIPT.forEach(addMsg)}else{
 var i=0;
 (function next(){
  if(i>=SCRIPT.length){presence.textContent="متصل الآن";return}
  var m=SCRIPT[i++];
  if(m.who==="them"){
   presence.textContent="يكتب الآن…";
   var tp=document.createElement("div");tp.className="typing on";tp.innerHTML="<i></i><i></i><i></i>";
   chat.appendChild(tp);chat.scrollTop=chat.scrollHeight;
   setTimeout(function(){tp.remove();presence.textContent="متصل الآن";addMsg(m);setTimeout(next,420)},m.photo?420:650);
  }else{setTimeout(function(){addMsg(m);setTimeout(next,320)},i===1?450:250)}
 })();
}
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
var FAQ=<?= json_encode(array_map(fn($f) => [$f['q'], $f['a']], array_slice($data['faq'], 0, 6)), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
function esc(t){return String(t).replace(/[&<>"']/g,function(c){return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]})}
var chipsEl=document.getElementById("chips"),grid=document.getElementById("sgrid");
CATS.forEach(function(c,idx){
 var b=document.createElement("button");b.className="chip"+(idx===0?" on":"");b.textContent=c;
 b.onclick=function(){chipsEl.querySelectorAll(".chip").forEach(function(x){x.classList.remove("on")});b.classList.add("on");
  grid.querySelectorAll(".scard").forEach(function(card){card.classList.toggle("hide",c!=="الكل"&&card.dataset.cat!==c)})};
 chipsEl.appendChild(b);
});
SERVICES.forEach(function(s){
 var d=document.createElement("article");d.className="scard rv";d.dataset.cat=s[0];
 d.innerHTML='<span class="cat">'+s[0]+'</span><h3>'+s[1]+'</h3><p>'+s[2]+'</p><a target="_blank" rel="noopener" href="'+waLink("السلام عليكم، أرغب في طلب خدمة «"+s[1]+"» من مركز أفنان الفائقة. هل ممكن تفاصيل الخطة والمواعيد؟")+'">'+WA+'اطلبوها برسالة</a>';
 grid.appendChild(d);
});
var fArea=document.getElementById("fArea"),agrid=document.getElementById("agrid"),areaNote=document.getElementById("areaNote");
fArea.innerHTML='<option value="">اختاروا المنطقة…</option>'+AREAS.map(function(a){return "<option>"+a+"</option>"}).join("");
var PIN='<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 21s-7-5.3-7-11a7 7 0 0 1 14 0c0 5.7-7 11-7 11z"/><circle cx="12" cy="10" r="2.6"/></svg>';
AREAS.forEach(function(a){
 var b=document.createElement("button");b.className="area";b.innerHTML=PIN+a;b.dataset.a=a;
 b.onclick=function(){setArea(fArea.value===a?"":a)};
 agrid.appendChild(b);
});
function setArea(a){
 fArea.value=a;
 agrid.querySelectorAll(".area").forEach(function(x){x.classList.toggle("on",x.dataset.a===a)});
 areaNote.innerHTML=a?("اخترتم <b>"+a+"</b> — صارت داخل رسالة الحجز بالأسفل، وفريق المنطقة جاهز لخدمتكم."):'لم تختاروا منطقة بعد — <b>اضغطوا على منطقتكم</b> لتجهيز رسالتكم.';
 updatePreview();
}
fArea.addEventListener("change",function(){setArea(fArea.value)});
var fService=document.getElementById("fService");
fService.innerHTML='<option value="">لست متأكدًا — انصحوني</option>'+SERVICES.map(function(s){return "<option>"+s[1]+"</option>"}).join("");
function segVal(id){var b=document.querySelector("#"+id+" button.on");return b?b.textContent:""}
["fWhen","fType"].forEach(function(id){
 document.getElementById(id).querySelectorAll("button").forEach(function(b){
  b.onclick=function(){b.parentNode.querySelectorAll("button").forEach(function(x){x.classList.remove("on")});b.classList.add("on");updatePreview()}});
});
function updatePreview(){
 var name=document.getElementById("fName").value.trim(),svc=fService.value,area=fArea.value,notes=document.getElementById("fNotes").value.trim();
 var lines=["السلام عليكم، أنا "+(name||"…")+" وأرغب في ترتيب رعاية طبية منزلية مع مركز أفنان الفائقة."];
 lines.push("• الخدمة: "+(svc||"أحتاج نصحكم بالأنسب للحالة"));
 lines.push("• المنطقة: "+(area||"—"));
 lines.push("• نوع الرعاية: "+segVal("fType"));
 lines.push("• البدء: "+segVal("fWhen"));
 if(notes)lines.push("• عن الحالة: "+notes);
 var text=lines.join("\n"),pv=document.getElementById("pvMsg");
 pv.textContent=text+" "+CODE;
 var t=document.createElement("span");t.className="t";t.innerHTML="الآن "+TICKS;pv.appendChild(t);
 document.getElementById("sendBtn").href=waLink(text);
}
["fName","fNotes"].forEach(function(id){document.getElementById(id).addEventListener("input",updatePreview)});
fService.addEventListener("change",updatePreview);
document.getElementById("bookForm").addEventListener("submit",function(e){e.preventDefault()});
updatePreview();
var faqList=document.getElementById("faqList");
FAQ.forEach(function(f){
 var d=document.createElement("div");d.className="qa rv";
 d.innerHTML='<button type="button"><span class="q-ic">؟</span>'+esc(f[0])+'<span class="chev"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9l6 6 6-6"/></svg></span></button><div class="ans"><div class="ans-in">'+esc(f[1])+"</div></div>";
 var btn=d.querySelector("button"),ans=d.querySelector(".ans");
 btn.onclick=function(){
  var open=d.classList.contains("open");
  faqList.querySelectorAll(".qa").forEach(function(x){x.classList.remove("open");x.querySelector(".ans").style.maxHeight="0"});
  if(!open){d.classList.add("open");ans.style.maxHeight=ans.scrollHeight+"px"}};
 faqList.appendChild(d);
});
var io=new IntersectionObserver(function(es){
 es.forEach(function(e){
  if(!e.isIntersecting)return;
  var el=e.target;
  if(el.classList.contains("msg")){setTimeout(function(){el.classList.add("in")},(Array.prototype.indexOf.call(el.parentNode.children,el)%3)*130)}
  else el.classList.add("in");
  el.querySelectorAll("[data-count]").forEach(function(c){
   if(c.dataset.done)return;c.dataset.done=1;
   var end=+c.dataset.count,t0=performance.now();
   (function tick(t){var p=Math.min(1,(t-t0)/1300);c.textContent=Math.round(end*(1-Math.pow(1-p,3)));if(p<1)requestAnimationFrame(tick)})(t0);
  });
  io.unobserve(el);
 });
},{threshold:.05,rootMargin:"0px 0px 240px 0px"});
document.querySelectorAll(".rv,.thread .msg,#statsWrap").forEach(function(el){io.observe(el)});
setTimeout(function(){document.querySelectorAll(".rv:not(.in),.thread .msg:not(.in)").forEach(function(el){el.classList.add("in")})},2600);
</script>
<script src="/js/gsap.min.js" defer></script>
<script src="/js/ScrollTrigger.min.js" defer></script>
<script src="/js/afnan-motion.js?v=<?= @filemtime(__DIR__ . '/../js/afnan-motion.js') ?>" defer></script>
<script>document.addEventListener("DOMContentLoaded",function(){var A=window.AfnanMotion;if(A&&A.ok)A.auto({"cards": ".float-card", "skipImgs": ".msg img"})});</script>
<?= $track ?>
</body>
</html>
