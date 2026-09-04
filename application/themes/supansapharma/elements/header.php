<?php
/**
 * elements/header.php
 * Site-wide header — loaded by every page template via $view->inc()
 *
 * หมายเหตุ ConcreteCMS v9:
 *  - $this ใน template file = PageView → ไม่มี getThemeURL()
 *  - ใช้ Theme::getSiteTheme()->getThemeURL() แทน
 *  - ConcreteCMS auto-inject assets (toolbar, block CSS/JS) ก่อน </head> และ </body>
 *    ผ่าน ResponseTransformer — ไม่ต้อง echo render method ใดๆ เพิ่ม
 */
defined('C5_EXECUTE') or die('Access Denied.');

use Concrete\Core\Area\GlobalArea;
use Concrete\Core\Page\Theme\Theme;
use Concrete\Core\Support\Facade\Site;
use Concrete\Core\View\View;

// $site ไม่ได้ inject อัตโนมัติใน template — ต้องดึงเอง
$site = Site::getSite();

// ดึง theme URL จาก Theme object — ใช้งานได้ใน template context
$activeTheme = Theme::getSiteTheme();
$themeUrl    = $activeTheme
    ? rtrim($activeTheme->getThemeURL(), '/')
    : rtrim(DIR_REL . '/application/themes/supansapharma', '/');
?>
<!doctype html>
<html lang="th" dir="ltr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#173B35">

  <title><?= h($c->getCollectionName()) ?> | สุพรรณษาเภสัช</title>

  <!-- Google Fonts: Noto Sans Thai Looped -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Noto+Sans+Thai+Looped:wght@100..900&display=swap"
    rel="stylesheet"
  >

  <!-- Theme stylesheet -->
  <link rel="stylesheet" href="<?= $themeUrl ?>/css/main.css">

  <?php View::element('header_required'); ?>
</head>

<body class="<?= $c->getPageWrapperClass() ?>">
<?php
  // ส่ง $themeUrl ต่อให้ footer.php ใช้ผ่าน global (วิธีง่ายที่สุดใน template scope)
  $GLOBALS['spThemeUrl'] = $themeUrl;
?>

<div class="site-wrapper">

  <!-- ======================================================
       GLOBAL NAV AREA
       Managed via Dashboard › Stacks › Navigation
  ======================================================= -->
  <header class="navbar" role="banner">
    <div class="navbar__inner">

      <!-- Logo — วาง logo.svg ไว้ที่ themes/supansapharma/images/logo.svg -->
      <a href="<?= DIR_REL ?>/" class="navbar__logo" aria-label="<?= h($site->getSiteName()) ?> — หน้าหลัก">
        <?php
          $logoPath = DIR_BASE . '/application/themes/supansapharma/images/logo.svg';
          if (file_exists($logoPath)) : ?>
            <img
              src="<?= $themeUrl ?>/images/logo.svg"
              alt="<?= h($site->getSiteName()) ?>"
              width="240"
              height="41"
            >
          <?php else : ?>
            <span style="font-size:1.25rem;font-weight:700;color:#173B35;">
              <?= h($site->getSiteName()) ?>
            </span>
          <?php endif; ?>
      </a>

      <!-- Main navigation (Global Area → manages as a Stack) -->
      <nav class="navbar__menu" role="navigation" aria-label="เมนูหลัก">
        <?php
          $a = new GlobalArea('Main Navigation');
          $a->display($c);
        ?>
      </nav>

      <!-- CTA button (Global Area — so editors can change the label/link) -->
      <div class="navbar__cta">
        <?php
          $a = new GlobalArea('Nav CTA');
          $a->display($c);
        ?>
      </div>

      <!-- Mobile hamburger -->
      <button
        class="navbar__toggle"
        aria-controls="mobile-menu"
        aria-expanded="false"
        aria-label="เปิด/ปิดเมนู"
        type="button"
      >
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
             stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
             aria-hidden="true">
          <line x1="3" y1="6"  x2="21" y2="6"/>
          <line x1="3" y1="12" x2="21" y2="12"/>
          <line x1="3" y1="18" x2="21" y2="18"/>
        </svg>
      </button>

    </div><!-- /.navbar__inner -->

    <!-- Mobile menu (hidden by default, toggled via JS) -->
    <div class="navbar__mobile" id="mobile-menu" aria-hidden="true" hidden>
      <?php
        $a = new GlobalArea('Mobile Navigation');
        $a->display($c);
      ?>
    </div>
  </header><!-- /.navbar -->

  <main id="main-content" tabindex="-1">
