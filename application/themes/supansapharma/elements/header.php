<?php
/**
 * elements/header.php
 * Site-wide header — loaded by every page template via $view->inc()
 *
 * ConcreteCMS v9 API:
 *  - ใช้ $html->css() / $html->javascript() แทน renderAssetGroup()
 *  - $this->getThemeURL() คือ URL ของ theme folder
 *  - $view->addHeaderItem() / $view->addFooterItem() สำหรับ inject assets
 */
defined('C5_EXECUTE') or die('Access Denied.');

use Concrete\Core\Area\GlobalArea;
use Concrete\Core\Support\Facade\Application;

$app  = Application::getFacadeApplication();
$html = $app->make('helper/html');

// Queue theme CSS into <head> via ConcreteCMS asset pipeline
$view->addHeaderItem($html->css($this->getThemeURL() . '/css/main.css'));
?>
<!doctype html>
<html lang="th" dir="ltr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#173B35">

  <!-- W3C / SEO -->
  <title><?= h($c->getCollectionName()) ?> | สุพรรณษาเภสัช</title>

  <!-- Google Fonts: Noto Looped Thai UI -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Noto+Looped+Thai+UI:wght@400;500;600;700&display=swap"
    rel="stylesheet"
  >

  <!-- ConcreteCMS injects required CSS + meta here automatically -->
  <?php \Concrete\Core\Support\Facade\View::getInstance()->renderHeaderAssets(); ?>
</head>

<body class="<?= $c->getPageWrapperClass() ?>">

<?php
  // ConcreteCMS toolbar (admin bar) — outputs nothing on frontend
  \Concrete\Core\Support\Facade\View::getInstance()->renderBodyHeaderAssets();
?>

<div class="site-wrapper">

  <!-- ======================================================
       GLOBAL NAV AREA
       Managed via Dashboard › Stacks › Navigation
  ======================================================= -->
  <header class="navbar" role="banner">
    <div class="navbar__inner">

      <!-- Logo -->
      <a href="<?= DIR_REL ?>/" class="navbar__logo" aria-label="<?= h($site->getSiteName()) ?> — หน้าหลัก">
        <?php
          // Use a file-manager image or fallback text
          $logo = \Concrete\Core\File\File::getByPath('/logo.png');
          if ($logo) {
              echo '<img src="' . $logo->getURL() . '" alt="' . h($site->getSiteName()) . '" width="160" height="48">';
          } else {
              echo '<span style="font-size:1.25rem;font-weight:700;color:#173B35;">' . h($site->getSiteName()) . '</span>';
          }
        ?>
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
