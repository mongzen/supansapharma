<?php defined('C5_EXECUTE') or die('Access Denied.');

use Concrete\Core\Page\Theme\Theme;

$activeTheme = Theme::getSiteTheme();
$themeUrl = $activeTheme
	? rtrim($activeTheme->getThemeURL(), '/')
	: rtrim(DIR_REL . '/application/themes/supansapharma', '/');

$imageUrl = $themeUrl . '/images/bg.webp';
if (isset($imageFileObject) && is_object($imageFileObject) && method_exists($imageFileObject, 'getURL')) {
	$imageUrl = $imageFileObject->getURL();
}

$headingValue = trim((string) ($headingText ?? ''));
$leadValue = trim((string) ($leadText ?? ''));

$items = [
	['title' => trim((string) ($item1Title ?? '')), 'text' => trim((string) ($item1Text ?? ''))],
	['title' => trim((string) ($item2Title ?? '')), 'text' => trim((string) ($item2Text ?? ''))],
	['title' => trim((string) ($item3Title ?? '')), 'text' => trim((string) ($item3Text ?? ''))],
];
?>

<div class="why-choose-us">
	<div class="why-choose-us__list">
		<?php foreach ($items as $index => $item): ?>
			<?php if ($item['title'] === '' && $item['text'] === '') continue; ?>
			<div class="why-choose-us__item<?= $index === 1 ? ' why-choose-us__item--active' : '' ?>">
				<span class="why-choose-us__num"><?= sprintf('%02d', $index + 1) ?></span>
				<?php if ($item['title'] !== ''): ?>
					<h3 class="why-choose-us__item-title"><?= h($item['title']) ?></h3>
				<?php endif; ?>
				<?php if ($item['text'] !== ''): ?>
					<p class="why-choose-us__item-text"><?= h($item['text']) ?></p>
				<?php endif; ?>
			</div>
		<?php endforeach; ?>
	</div>

	<div class="why-choose-us__badge">
		<div class="why-choose-us__badge-content">
			<?php if ($headingValue !== ''): ?>
				<h2 class="why-choose-us__badge-heading"><?= nl2br(h($headingValue)) ?></h2>
			<?php endif; ?>
			<?php if ($leadValue !== ''): ?>
				<p class="why-choose-us__badge-text"><?= h($leadValue) ?></p>
			<?php endif; ?>
		</div>
	</div>

	<div class="why-choose-us__image">
		<img src="<?= h($imageUrl) ?>" alt="" loading="lazy">
	</div>
</div>
