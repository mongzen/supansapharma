<?php
/**
 * views/frontend/maintenance_mode.php
 * Overrides concrete/views/frontend/maintenance_mode.php
 *
 * Shown to every visitor while Dashboard › System & Settings › Maintenance Mode
 * is enabled. Used as the "ร้านปิดกิจการแล้ว" notice page.
 */
defined('C5_EXECUTE') or die('Access Denied.');

use Concrete\Core\Page\Theme\Theme;

$themeUrl = rtrim(DIR_REL . '/application/themes/supansapharma', '/');
try {
    $activeTheme = Theme::getByHandle('supansapharma');
    if ($activeTheme) {
        $themeUrl = rtrim($activeTheme->getThemeURL(), '/');
    }
} catch (\Throwable $e) {
    // keep fallback path
}

$logoExists = file_exists(DIR_BASE . '/application/themes/supansapharma/images/logo.svg');
?>
<!doctype html>
<html lang="th" dir="ltr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex">
  <meta name="theme-color" content="#173B35">

  <title>ปิดกิจการแล้ว | สุพรรณษาเภสัช</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Noto+Sans+Thai+Looped:wght@100..900&display=swap"
    rel="stylesheet"
  >
  <link rel="stylesheet" href="<?= $themeUrl ?>/css/main.css">

  <style>
    /* Concrete wraps this view in .main-container > .row > .col-sm-12;
       fixed + inset:0 breaks out of that container to cover the full screen. */
    html, body { margin: 0; padding: 0; }
    body { overflow: hidden; }
    .closed {
      position: fixed;
      inset: 0;
      z-index: 9999;
      overflow-y: auto;
      box-sizing: border-box;
      width: 100%;
      height: 100%;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 32px 16px;
      background:
        linear-gradient(rgba(23, 59, 53, 0.88), rgba(23, 59, 53, 0.92)),
        url("<?= $themeUrl ?>/images/bg-shop.webp") center / cover no-repeat;
      color: #fff;
    }
    .closed__card {
      width: 100%;
      max-width: 640px;
      padding: 56px 40px;
      text-align: center;
      background: #F7F2EA;
      color: #2F2418;
      border: 1px solid #D8C39F;
      border-radius: 16px;
      box-shadow: 0 8px 32px rgba(47, 36, 24, 0.16);
    }
    .closed__logo { margin-bottom: 32px; }
    .closed__logo img { max-width: 240px; height: auto; }
    .closed__logo span { font-size: 1.5rem; font-weight: 700; color: #173B35; }
    .closed__eyebrow {
      display: inline-block;
      margin-bottom: 16px;
      padding: 4px 16px;
      font-size: 0.875rem;
      font-weight: 600;
      color: #EF691C;
      background: #E8DDC9;
      border-radius: 9999px;
    }
    .closed__title {
      margin: 0 0 16px;
      font-size: 2.25rem;
      line-height: 1.3;
      color: #173B35;
    }
    .closed__text {
      margin: 0 auto 12px;
      max-width: 480px;
      font-size: 1.125rem;
      line-height: 1.7;
    }
    .closed__date {
      margin: 20px auto;
      padding: 12px 24px;
      display: inline-block;
      font-size: 1.125rem;
      color: #173B35;
      background: #E8DDC9;
      border-radius: 8px;
    }
    .closed__date strong { color: #EF691C; }
    .closed__thanks {
      margin: 32px 0 0;
      padding-top: 24px;
      border-top: 1px solid #D8C39F;
      font-weight: 600;
      color: #173B35;
    }
    @media (max-width: 575px) {
      .closed__card { padding: 40px 24px; }
      .closed__title { font-size: 1.75rem; }
      .closed__text { font-size: 1rem; }
    }
  </style>
</head>
<body>
  <main class="closed" id="main-content">
    <div class="closed__card">

      <div class="closed__logo">
        <?php if ($logoExists) : ?>
          <img src="<?= $themeUrl ?>/images/logo.svg" alt="สุพรรณษาเภสัช" width="240" height="41">
        <?php else : ?>
          <span>สุพรรณษาเภสัช</span>
        <?php endif; ?>
      </div>

      <span class="closed__eyebrow">ประกาศปิดกิจการ</span>

      <h1 class="closed__title">ขณะนี้ร้านสุพรรณษาเภสัช<br>ได้ปิดกิจการแล้ว</h1>

      <p class="closed__text">
        ขอแจ้งให้ลูกค้าและผู้ที่เกี่ยวข้องทุกท่านทราบว่า ร้านสุพรรณษาเภสัชได้ยุติการดำเนินกิจการ
        และไม่เปิดให้บริการอีกต่อไป
      </p>
      <p class="closed__date">
        ปิดกิจการอย่างเป็นทางการเมื่อวันที่ <strong>19 ตุลาคม 2569</strong>
      </p>
      <p class="closed__text">
        ขออภัยในความไม่สะดวกที่เกิดขึ้น
      </p>

      <p class="closed__thanks">
        ขอขอบคุณทุกท่านที่ไว้วางใจและให้การสนับสนุนเรามาโดยตลอด
      </p>

    </div>
  </main>
</body>
</html>
