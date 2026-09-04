<?php
/**
 * elements/footer.php
 * Site-wide footer — loaded by every page template via $view->inc()
 */
defined('C5_EXECUTE') or die('Access Denied.');

use Concrete\Core\Area\GlobalArea;
use Concrete\Core\Support\Facade\Site;
use Concrete\Core\View\View;

$site = Site::getSite();
?>

  </main><!-- /#main-content -->

  <!-- ======================================================
       FOOTER
  ======================================================= -->
  <footer class="footer" role="contentinfo">
    <div class="footer__inner">

      <div class="footer__layout">

        <div class="footer__brand">
          <div class="footer__brand-logo">
            <?php
              $themeUrl = $GLOBALS['spThemeUrl']
                  ?? rtrim(DIR_REL . '/application/themes/supansapharma', '/');
              $logoPath = DIR_BASE . '/application/themes/supansapharma/images/logo.svg';
              if (file_exists($logoPath)) : ?>
                <img
                  src="<?= $themeUrl ?>/images/logo.svg"
                  alt="<?= h($site->getSiteName()) ?>"
                  width="240"
                  height="41"
                >
              <?php else : ?>
                <span style="font-size:1rem;font-weight:700;color:#fff;">
                  <?= h($site->getSiteName()) ?>
                </span>
              <?php endif; ?>
          </div>
          <?php
            $a = new GlobalArea('Footer Brand');
            $a->display($c);
          ?>
        </div>

        <div class="footer__right">
          <div class="footer__columns">
            <div class="footer__col">
              <?php
                $a = new GlobalArea('Footer Links 1');
                $a->display($c);
              ?>
            </div>

            <div class="footer__col">
              <?php
                $a = new GlobalArea('Footer Links 2');
                $a->display($c);
              ?>
            </div>

            <div class="footer__col">
              <?php
                $a = new GlobalArea('Footer Links 3');
                $a->display($c);
              ?>
            </div>
          </div>

          <div class="footer__note">
            <?php
              $a = new GlobalArea('Footer Note');
              $a->display($c);
            ?>
          </div>
        </div>

      </div>

      <div class="footer__bottom">
        <p class="footer__copyright">
          &copy; <?= date('Y') ?> Supansa Pharmacy. All rights reserved.
        </p>

        <nav class="footer__bottom-links" aria-label="เมนูส่วนท้าย">
          <a href="<?= DIR_REL ?>/privacy-policy">นโยบายความเป็นส่วนตัว</a>
          <a href="<?= DIR_REL ?>/terms-of-use">ข้อกำหนดการใช้งาน</a>
        </nav>
      </div>

    </div>
  </footer>

</div><!-- /.site-wrapper -->

<?php
  // ดึง themeUrl จาก global ที่ header.php set ไว้ หรือ fallback
  $themeUrl = $GLOBALS['spThemeUrl']
      ?? rtrim(DIR_REL . '/application/themes/supansapharma', '/');
?>
  <!-- Theme JS -->
  <script src="<?= $themeUrl ?>/js/main.js"></script>
  <!-- ConcreteCMS ResponseTransformer inject toolbar JS + block scripts ก่อน </body> อัตโนมัติ -->

<script>
  // Mobile menu toggle
  (function () {
    var btn  = document.querySelector('.navbar__toggle');
    var menu = document.getElementById('mobile-menu');
    if (!btn || !menu) return;

    btn.addEventListener('click', function () {
      var open = btn.getAttribute('aria-expanded') === 'true';
      btn.setAttribute('aria-expanded', String(!open));
      menu.setAttribute('aria-hidden', String(open));
      menu.hidden = open;
    });
  }());
</script>

<?php View::element('footer_required'); ?>

</body>
</html>
