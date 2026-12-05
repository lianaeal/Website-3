<?php
$products = [
  ["name"=>"کیک شکلاتی", "category"=>"کیک و دسر", "price"=>"۱۸۵٬۰۰۰", "desc"=>"لایه‌های لطیف شکلات با گاناش دست‌ساز", "image"=>"https://images.unsplash.com/photo-1578985545062-69928b1d9587?auto=format&fit=crop&w=900&q=85"],
  ["name"=>"چیزکیک توت‌فرنگی", "category"=>"کیک و دسر", "price"=>"۱۹۵٬۰۰۰", "desc"=>"چیزکیک خامه‌ای با سس توت‌فرنگی", "image"=>"https://images.unsplash.com/photo-1533134242443-d4fd215305ad?auto=format&fit=crop&w=900&q=85"],
  ["name"=>"کروسان کره‌ای", "category"=>"صبحانه و میان‌وعده", "price"=>"۹۵٬۰۰۰", "desc"=>"تازه، لایه‌لایه و طلایی", "image"=>"https://images.unsplash.com/photo-1555507036-ab1f4038808a?auto=format&fit=crop&w=900&q=85"],
  ["name"=>"لاته", "category"=>"نوشیدنی گرم", "price"=>"۱۳۵٬۰۰۰", "desc"=>"اسپرسوی متعادل با شیر مخملی", "image"=>"https://images.unsplash.com/photo-1461023058943-07fcbe16d735?auto=format&fit=crop&w=900&q=85"],
  ["name"=>"آیس‌لاته", "category"=>"نوشیدنی سرد", "price"=>"۱۴۵٬۰۰۰", "desc"=>"قهوه خنک با شیر و یخ", "image"=>"https://images.unsplash.com/photo-1461023058943-07fcbe16d735?auto=format&fit=crop&w=900&q=85"],
  ["name"=>"موکا", "category"=>"نوشیدنی گرم", "price"=>"۱۵۰٬۰۰۰", "desc"=>"ترکیب دلنشین قهوه و شکلات", "image"=>"https://images.unsplash.com/photo-1578314675249-a6910f80cc4e?auto=format&fit=crop&w=900&q=85"]
];
$categories = ["همه","کیک و دسر","نوشیدنی گرم","نوشیدنی سرد","صبحانه و میان‌وعده"];
?>
<!doctype html>
<html lang="fa" dir="rtl">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="کافه ساعدی نیا؛ قهوه، کیک و لحظه‌های شیرین.">
  <title>کافه ساعدی نیا | طعم لحظه‌های خوب</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="site-header">
  <a class="brand" href="#home"><span class="brand-mark">س</span><span>ساعدی نیا<small>کافه • قهوه • شیرینی</small></span></a>
  <button class="menu-toggle" aria-label="باز کردن منو">☰</button>
  <nav class="nav"><a href="#home">خانه</a><a href="#menu">منوی کافه</a><a href="#about">درباره ما</a><a href="#contact">ارتباط با ما</a></nav>
  <div class="header-tools"><button class="cart-trigger" id="cartTrigger" type="button">سبد خرید <span class="cart-count" id="cartCount">۰</span> <b>🛍</b></button><a class="header-cta" href="#menu">دیدن منو <span>↙</span></a></div>
</header>

<main><div class="decor decor-one">✳</div><div class="decor decor-two">✦</div>
<section class="hero" id="home">
  <div class="hero-copy">
    <span class="eyebrow"><i></i> یک مکث خوش‌طعم در روزمرگی</span>
    <h1>هر فنجان،<br><em>یک حال خوب</em></h1>
    <p>به کافه ساعدی نیا خوش آمدید؛ جایی برای عطر قهوه تازه، شیرینی‌های دوست‌داشتنی و لحظه‌هایی که دلتان می‌خواهد طولانی‌تر شوند.</p>
    <div class="hero-actions"><a class="btn-primary" href="#menu">منوی خوشمزه ما <span>←</span></a><a class="text-link" href="#about">داستان کافه <span>↙</span></a></div>
    <div class="hero-note"><span class="note-stars">★★★★★</span><span>با عشق آماده می‌شود، برای حال خوب شما</span></div>
  </div>
  <div class="hero-visual">
    <div class="hero-photo"></div>
    <div class="photo-label"><span>01 / 03</span><b>لحظه‌ای برای خودت</b></div>
    <div class="round-stamp">MADE<br>WITH<br>LOVE</div>
  </div>
  <div class="slider-controls"><button id="prevSlide" aria-label="اسلاید قبلی">←</button><div class="slider-dots"><button class="dot active" data-slide="0" aria-label="اسلاید ۱"></button><button class="dot" data-slide="1" aria-label="اسلاید ۲"></button><button class="dot" data-slide="2" aria-label="اسلاید ۳"></button></div><button id="nextSlide" aria-label="اسلاید بعدی">→</button></div>
</section>

<section class="ticker"><span>قهوه تازه</span> ✳ <span>کیک‌های روز</span> ✳ <span>لحظه‌های شیرین</span> ✳ <span>حس خوب کافه</span> ✳</section>

<section class="menu-section section-wrap" id="menu">
  <div class="section-heading"><div><span class="eyebrow">انتخابی از طعم‌های ما</span><h2>منوی <em>کافه</em></h2></div><p>از یک اسپرسوی پرانرژی تا یک برش کیک لطیف؛<br>برای هر سلیقه‌ای یک انتخاب داریم.</p></div>
  <div class="filters" id="filters">
    <?php foreach($categories as $i=>$cat): ?><button class="filter <?= $i===0?'active':'' ?>" data-filter="<?= htmlspecialchars($cat) ?>"><?= htmlspecialchars($cat) ?></button><?php endforeach; ?>
  </div>
  <div class="product-grid">
    <?php foreach($products as $p): ?>
    <article class="product-card" data-category="<?= htmlspecialchars($p['category']) ?>">
      <div class="product-image"><img src="<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['name']) ?>" loading="lazy"><span class="product-tag"><?= htmlspecialchars($p['category']) ?></span><button class="heart" aria-label="افزودن به علاقه‌مندی‌ها">♡</button></div>
      <div class="product-info"><div><h3><?= htmlspecialchars($p['name']) ?></h3><p><?= htmlspecialchars($p['desc']) ?></p></div><strong><?= htmlspecialchars($p['price']) ?><small> تومان</small></strong></div>
      <div class="product-actions">
        <button class="details-btn" type="button" data-name="<?= htmlspecialchars($p['name']) ?>" data-category="<?= htmlspecialchars($p['category']) ?>" data-price="<?= htmlspecialchars($p['price']) ?>" data-desc="<?= htmlspecialchars($p['desc']) ?>" data-image="<?= htmlspecialchars($p['image']) ?>">جزئیات محصول</button>
        <button class="add-cart-btn" type="button" data-name="<?= htmlspecialchars($p['name']) ?>" data-price="<?= htmlspecialchars($p['price']) ?>" data-image="<?= htmlspecialchars($p['image']) ?>">افزودن به سبد <span>＋</span></button>
      </div>
    </article>
    <?php endforeach; ?>
  </div>
</section>

<section class="quote-band"><div class="quote-mark">“</div><p>گاهی تمام چیزی که لازم داریم،<br><em>یک قهوه خوب و چند دقیقه آرامش است.</em></p><span>— کافه ساعدی نیا</span></section>

<section class="about-section section-wrap" id="about">
  <div class="about-image"><img src="https://images.unsplash.com/photo-1445116572660-236099ec97a0?auto=format&fit=crop&w=1100&q=85" alt="فضای گرم و صمیمی کافه" loading="lazy"><span class="image-caption">A LITTLE PLACE, A LOT OF LOVE</span></div>
  <div class="about-copy"><span class="eyebrow">داستان ما</span><h2>بهانه‌ای برای<br><em>کنار هم بودن</em></h2><p>در ساعدی نیا، ما به جزئیات کوچک اهمیت می‌دهیم؛ از عطر دانه‌های قهوه تا تازگی شیرینی‌ها. دوست داریم هر بار که به ما سر می‌زنید، طعمی به‌یادماندنی و حسی آرام با خودتان ببرید.</p><p>اینجا همه‌چیز با عشق آماده می‌شود؛ برای قرارهای دوستانه، خلوت‌های کوتاه و خاطره‌های تازه.</p><a class="text-link" href="#contact">با ما در ارتباط باش <span>↙</span></a></div>
</section>

<section class="visit-section" id="contact"><div><span class="eyebrow">منتظر دیدارت هستیم</span><h2>یک فنجان حال خوب،<br><em>نزدیک‌تر از همیشه</em></h2></div><a class="contact-pill" href="https://instagram.com/lianaeal" target="_blank" rel="noopener"><span class="ig-icon">◎</span><span><small>راه ارتباطی</small><b>@lianaeal</b></span><span class="arrow">↗</span></a></section>
</main>


<div class="modal-backdrop" id="detailModal" aria-hidden="true">
  <section class="detail-modal" role="dialog" aria-modal="true" aria-labelledby="detailName">
    <button class="modal-close" type="button" data-close="detailModal" aria-label="بستن">×</button>
    <img id="detailImage" src="" alt="">
    <div class="detail-content"><span class="eyebrow" id="detailCategory"></span><h2 id="detailName"></h2><p id="detailDesc"></p><strong id="detailPrice"></strong><button class="btn-primary" id="detailAdd" type="button">افزودن به سبد خرید <span>＋</span></button></div>
  </section>
</div>
<div class="cart-backdrop" id="cartDrawer" aria-hidden="true">
  <aside class="cart-panel" aria-label="سبد خرید">
    <div class="cart-head"><div><span class="eyebrow">انتخاب‌های خوشمزه شما</span><h2>سبد خرید</h2></div><button class="modal-close" type="button" data-close="cartDrawer" aria-label="بستن">×</button></div>
    <div class="cart-items" id="cartItems"><p class="empty-cart">هنوز چیزی به سبدت اضافه نکردی ☕</p></div>
    <div class="cart-footer"><div class="total-line"><span>جمع کل</span><strong id="cartTotal">۰ تومان</strong></div><button class="checkout-btn" id="checkoutBtn" type="button">ثبت سفارش <span>←</span></button><small>برای نهایی کردن سفارش، از راه ارتباطی کافه پیام بده.</small></div>
  </aside>
</div>

<footer class="footer"><a class="brand footer-brand" href="#home"><span class="brand-mark">س</span><span>ساعدی نیا<small>کافه • قهوه • شیرینی</small></span></a><p>ساخته‌شده برای لحظه‌های خوش‌طعم شما</p><div class="footer-credit">طراحی و اجرا: <b>فاطمه جهانی کیا</b></div><a class="footer-contact" href="https://instagram.com/lianaeal" target="_blank" rel="noopener">@lianaeal ↗</a><small class="copyright">© تمامی حقوق برای کافه ساعدی نیا محفوظ است.</small></footer>
<script src="script.js"></script>
</body></html>