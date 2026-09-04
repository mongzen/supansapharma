<?php
/**
 * Custom Page List template: health_articles
 *
 * Renders each result as a horizontal card (.card.card--horizontal), matching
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
use Concrete\Core\Support\Facade\Application;

$activeTheme = Theme::getSiteTheme();
$themeUrl = $activeTheme
	? rtrim($activeTheme->getThemeURL(), '/')
	: rtrim(DIR_REL . '/application/themes/supansapharma', '/');

$placeholderImage = $themeUrl . '/images/bg.webp';

$viewAllUrl = '/health-articles';

/** @var \Concrete\Core\Page\Page[] $posts */
$posts = $posts ?? [];
?>

<div class="health-articles">
	<?php if (empty($posts)): ?>
		<p class="lead" style="text-align:center;"><?= t('No articles yet.') ?></p>
	<?php else: ?>
		<div class="health-articles__list" style="display:flex;flex-direction:column;gap:24px;">
			<?php foreach ($posts as $post): ?>
				<?php
				if (!is_object($post)) {
					continue;
				}

				$title = $post->getCollectionName();
				$description = trim(strip_tags((string) $post->getCollectionDescription()));
				$link = (string) $post->getCollectionLink();

				$imageUrl = $placeholderImage;
				$thumbnailObj = method_exists($post, 'getAttribute') ? $post->getAttribute('thumbnail') : null;
				if (is_object($thumbnailObj) && method_exists($thumbnailObj, 'getURL')) {
					$imageUrl = $thumbnailObj->getURL();
				}
				?>
				<article class="card card--horizontal">
					<div class="card__image">
						<img src="<?= h($imageUrl) ?>" alt="<?= h($title) ?>" loading="lazy">
					</div>
					<div class="card__body">
						<h3 class="card__title"><?= h($title) ?></h3>
						<?php if ($description !== ''): ?>
							<p class="card__text"><?= h($description) ?></p>
						<?php endif; ?>
						<a class="card__link card__link--button" href="<?= h($link) ?>"><?= t('อ่านสาระสุขภาพ') ?></a>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>

	<div class="section__footer-action">
		<a class="btn btn--dark" href="<?= h($viewAllUrl) ?>"><?= t('อ่านสาระสุขภาพทั้งหมด') ?></a>
	</div>
</div>
