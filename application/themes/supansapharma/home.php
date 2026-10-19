<?php
/**
 * home.php
 * Home page template — Supansapharma Theme
 *
 * Areas (Concrete CMS):
 *  - Hero Content              → full-width hero banner
 *  - Services                  → บริการดูแลสุขภาพ (4-card grid)
 *  - Why Choose Us             → ทำไมถึงเลือกสุพรรณษาเภสัช
 *  - CTA Banner                → ร้านยาใกล้บ้าน (dark green band)
 *  - Health Articles           → สาระสุขภาพ
 *  - Announcements             → ประกาศจากทางร้าน
 *  - Location & Contact        → ที่ตั้งและเวลาเปิดร้าน
 *
 * Global Areas (shared across pages):
 *  - Main Navigation, Nav CTA, Mobile Navigation (in header)
 *  - Footer Brand, Footer Links 1–3, Footer Legal (in footer)
 */

defined('C5_EXECUTE') or die('Access Denied.');

use Concrete\Core\Area\Area;

$view->inc('elements/header.php');
?>

<?php /* ==========================================================================
   SECTION 1 — HERO
   Background: #173B35 (forest) with photo overlay
   Columns: text left, image right (on desktop)
========================================================================== */ ?>
<section
  class="home-hero-slot"
  aria-label="แบนเนอร์หลัก"
>
  <?php
    $a = new Area('Hero Content');
    $a->setAreaGridMaximumColumns(12);
    $a->display($c);
  ?>
</section>
<!-- /hero -->


<?php /* ==========================================================================
   SECTION 6 — ANNOUNCEMENTS  (ประกาศจากทางร้าน)
   Background: #E8DDC9 (cream)
   Layout: section header + horizontal scroll / grid of announcement cards
========================================================================== */ ?>
<section
  class="section section--cream section--announcements"
  aria-labelledby="announce-heading"
>
  <div class="container">

    <div class="section__header">
      <h2 id="announce-heading">ประกาศจากทางร้าน</h2>
      <p class="lead">ติดตามวันหยุดพิเศษ เวลาเปิด-ปิด และข่าวสารสำคัญของสุพรรณษาเภสัช</p>
    </div>

    <?php
      $a = new Area('Announcements');
      $a->setAreaGridMaximumColumns(12);
      $a->display($c);
    ?>

  </div>
</section>
<!-- /announcements -->

<?php /* ==========================================================================
   SECTION 2 — SERVICES  (บริการดูแลสุขภาพใกล้บ้านคุณ)
   Background: #F7F2EA (ivory)
   Layout: section header + 4-column card grid
========================================================================== */ ?>
<section
  class="section section--ivory section-services"
  aria-labelledby="services-heading"
>
  <div class="container">

    <div class="section__header">
      <h2 id="services-heading">บริการดูแลสุขภาพใกล้บ้านคุณ</h2>
    </div>

    <div class="grid grid--4 grid--gap-lg">
      <?php
        // Each block = 1 service card (editors drop "Feature" or custom block here)
        $a = new Area('Services');
        $a->setAreaGridMaximumColumns(12);
        $a->display($c);
      ?>
    </div>

  </div>
</section>
<!-- /services -->


<?php /* ==========================================================================
   SECTION 3 — WHY CHOOSE US  (ทำไมถึงเลือกสุพรรณษาเภสัช)
   Background: #E8DDC9 (cream)
   Layout: numbered list left + image right
========================================================================== */ ?>
<section
  class="section"
  aria-label="ทำไมถึงเลือกสุพรรณษาเภสัช"
>
  <div class="container">

    <?php
      // Single unified block: numbered list + badge heading + image, rendered internally
      $a = new Area('Why Choose Us');
      $a->display($c);
    ?>

  </div>
</section>
<!-- /why-choose-us -->


<?php /* ==========================================================================
   SECTION 4 — CTA BANNER  (ร้านยาใกล้บ้าน)
   Background: warm brown with a full-width pharmacy photo
   Layout: heading and actions, featured card left, two stacked cards right
========================================================================== */ ?>
<section
  class="section section--dark section--cta-banner"
  aria-label="<?= t('Pharmacy advice and care') ?>"
>
  <?php
    $a = new Area('CTA Banner');
    $a->setAreaGridMaximumColumns(12);
    $a->display($c);
  ?>
</section>
<!-- /cta-banner -->


<?php /* ==========================================================================
   SECTION 5 — HEALTH ARTICLES  (สาระสุขภาพ)
   Background: #F7F2EA (ivory)
   Layout: section header + 3 horizontal article cards + "ดูบทความทั้งหมด" button
========================================================================== */ ?>
<section
  class="section section--ivory section--health-articles"
  aria-labelledby="articles-heading"
>
  <div class="container">

    <div class="section__header">
      <h2 id="articles-heading">สาระสุขภาพ</h2>
      <p class="lead">ความรู้เรื่องยาและการดูแลสุขภาพเบื้องต้น<br>ที่ช่วยให้คุณดูแลตัวเองและครอบครัวได้อย่างมั่นใจ</p>
    </div>

    <?php
      // Editors drop a "Page List" block here (filtered to Articles page type)
      $a = new Area('Health Articles');
      $a->setAreaGridMaximumColumns(12);
      $a->display($c);
    ?>

  </div>
</section>
<!-- /health-articles -->


<?php /* ==========================================================================
   SECTION 7 — LOCATION & CONTACT  (ที่ตั้งและเวลาเปิดร้าน)
   Background: #173B35 (forest) — photo background with overlay
   Layout: photo/map left + contact details right
========================================================================== */ ?>
<section
  class="section section--forest section--location"
  aria-labelledby="location-heading"
>
  <div class="container">

    <div class="section__header">
      <h2 id="location-heading">ที่ตั้งและเวลาเปิดร้าน</h2>
      <p class="lead">แวะมาปรึกษาเรื่องยาและสุขภาพกับเราได้ที่สุพรรณษาเภสัช</p>
    </div>

    <div class="location-layout">

      <!-- Left: map / store image -->
      <div class="location-layout__image">
        <?php
          $a = new Area('Location Image');
          $a->display($c);
        ?>
      </div>

      <!-- Right: contact info + hours -->
      <div class="location-layout__details">
        <?php
          $a = new Area('Contact Info');
          $a->display($c);
        ?>
      </div>

    </div><!-- /.grid -->

  </div>
</section>
<!-- /location -->


<?php
$view->inc('elements/footer.php');
