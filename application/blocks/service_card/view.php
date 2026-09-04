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

$titleText = trim((string) ($title ?? ''));
$textValue = trim((string) ($text ?? ''));
$linkTextValue = trim((string) ($linkText ?? ''));
$linkUrlValue = trim((string) ($linkUrl ?? ''));
?>

<div class="card">
	<div class="card__image">
		<img src="<?= h($imageUrl) ?>" alt="<?= h($titleText) ?>" loading="lazy">
	</div>
	<div class="card__body">
		<?php if ($titleText !== ''): ?>
			<h3 class="card__title"><?= h($titleText) ?></h3>
		<?php endif; ?>

		<?php if ($textValue !== ''): ?>
			<p class="card__text"><?= h($textValue) ?></p>
		<?php endif; ?>

		<?php if ($linkTextValue !== ''): ?>
			<a class="card__link" href="<?= h($linkUrlValue !== '' ? $linkUrlValue : '#') ?>"><?= h($linkTextValue) ?></a>
		<?php endif; ?>
	</div>
</div>
