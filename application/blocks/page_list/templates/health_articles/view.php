<?php
/**
 * Custom Page List template: health_articles
 *
 * Renders each result as a horizontal card (.health-articles__card), matching
 * the "สาระสุขภาพ" (Health Articles) section of the Home page design.
 * Point a "Page List" block at this template, filtered to the Health Article
 * page type, to populate the Home page's "Health Articles" area.
 *
 * A "View all" button is shown below the list, linking to VIEW_ALL_URL —
 * change the constant below (or the page path) to match the real articles
 * listing page once it exists.
 */

defined('C5_EXECUTE') or die('Access Denied.');

use Concrete\Core\Page\Theme\Theme;

$activeTheme = Theme::getSiteTheme();
$themeUrl = $activeTheme
	? rtrim($activeTheme->getThemeURL(), '/')
	: rtrim(DIR_REL . '/application/themes/supansapharma', '/');

$placeholderImage = $themeUrl . '/images/bg.webp';

$viewAllUrl = '/health-articles';

/** @var \Concrete\Core\Page\Page[] $pages */
$pages = $pages ?? [];
?>

<div class="health-articles">
	<?php if (empty($pages)): ?>
		<p class="health-articles__empty"><?= t('No articles yet.') ?></p>
	<?php else: ?>
		<div class="health-articles__list">
			<?php foreach ($pages as $post): ?>
				<?php
				if (!is_object($post)) {
					continue;
				}

				$title = $post->getCollectionName();
				$description = trim(strip_tags((string) $post->getCollectionDescription()));
				$link = (string) $post->getCollectionLink();

				$imageUrl = $placeholderImage;
				$thumbnailObj = method_exists($post, 'getAttribute') ? $post->getAttribute('thumbnail') : null;
				if (is_object($thumbnailObj)) {
					$imageUrl = $thumbnailObj->getURL();
				}
				?>
				<article class="health-articles__card">
					<div class="health-articles__image">
						<img src="<?= h($imageUrl) ?>" alt="<?= h($title) ?>" loading="lazy">
					</div>
					<div class="health-articles__body">
						<h3 class="health-articles__title"><?= h($title) ?></h3>
						<?php if ($description !== ''): ?>
							<p class="health-articles__text"><?= h($description) ?></p>
						<?php endif; ?>
						<a class="health-articles__link" href="<?= h($link) ?>"><?= t('อ่านสาระสุขภาพ') ?><span aria-hidden="true">→</span></a>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>

	<div class="health-articles__footer">
		<a class="health-articles__all" href="<?= h($viewAllUrl) ?>"><?= t('อ่านสาระสุขภาพทั้งหมด') ?></a>
	</div>
</div>
