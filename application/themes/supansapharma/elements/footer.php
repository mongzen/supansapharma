<?php
/**
 * elements/footer.php
 * Site-wide footer — loaded by every page template via $view->inc()
 */
defined('C5_EXECUTE') or die('Access Denied.');

use Concrete\Core\Area\GlobalArea;
?>

  </main><!-- /#main-content -->

  <!-- ======================================================
       FOOTER
  ======================================================= -->
  <footer class="footer" role="contentinfo">
    <div class="footer__inner">

      <!-- Footer content editable via Global Areas / Stacks -->
      <div class="footer__grid">

        <!-- Brand column -->
        <div class="footer__brand">
          <div class="footer__brand-logo">
            <?php
              $logo = \Concrete\Core\File\File::getByPath('/logo.png');
              if ($logo) {
                  echo '<img src="' . $logo->getURL() . '" alt="สุพรรณษาเภสัช" width="140" height="42">';
              }
            ?>
          </div>
          <?php
            $a = new GlobalArea('Footer Brand');
            $a->display($c);
          ?>
        </div><!-- /.footer__brand -->

        <!-- Link columns (Global Area per column) -->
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

      </div><!-- /.footer__grid -->

      <!-- Bottom bar -->
      <div class="footer__bottom">
        <p>
          &copy; <?= date('Y') ?>
          <?= h($site->getSiteName()) ?>.
          สงวนลิขสิทธิ์ทุกประการ.
        </p>
        <?php
          $a = new GlobalArea('Footer Legal');
          $a->display($c);
        ?>
      </div><!-- /.footer__bottom -->

    </div><!-- /.footer__inner -->
  </footer><!-- /.footer -->

</div><!-- /.site-wrapper -->

<?php
  // Queue theme JS — ConcreteCMS injects it before </body>
  $app  = \Concrete\Core\Support\Facade\Application::getFacadeApplication();
  $html = $app->make('helper/html');
  $view->addFooterItem($html->javascript($this->getThemeURL() . '/js/main.js'));

  // ConcreteCMS outputs queued footer JS + toolbar scripts
  \Concrete\Core\Support\Facade\View::getInstance()->renderFooterAssets();
?>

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

</body>
</html>
