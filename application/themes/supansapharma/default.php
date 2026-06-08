<?php
/**
 * default.php
 * Fallback template for all other page types
 */
defined('C5_EXECUTE') or die('Access Denied.');

use Concrete\Core\Area\Area;

$view->inc('elements/header.php');
?>

<section class="section section--ivory">
  <div class="container">
    <?php
      $a = new Area('Main');
      $a->setAreaGridMaximumColumns(12);
      $a->display($c);
    ?>
  </div>
</section>

<?php
$view->inc('elements/footer.php');
