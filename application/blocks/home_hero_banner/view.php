<?php defined('C5_EXECUTE') or die('Access Denied.');

use Concrete\Core\Page\Theme\Theme;

$activeTheme = Theme::getSiteTheme();
$themeUrl = $activeTheme
	? rtrim($activeTheme->getThemeURL(), '/')
	: rtrim(DIR_REL . '/application/themes/supansapharma', '/');

$backgroundUrl = $themeUrl . '/images/bg.webp';
if (isset($imageFileObject) && is_object($imageFileObject) && method_exists($imageFileObject, 'getURL')) {
	$backgroundUrl = $imageFileObject->getURL();
}
$headlineText = trim((string) ($headline ?? ''));
$subheadlineText = trim((string) ($subheadline ?? ''));
$headlineText = $headlineText !== '' ? $headlineText : "ร้านยาที่ดูแลคุณ\nเหมือนคนในครอบครัว";
$subheadlineText = $subheadlineText !== '' ? $subheadlineText : 'ให้คำปรึกษาเรื่องยาและสุขภาพอย่างใกล้ชิด โดยเภสัชกรผู้เชี่ยวชาญ';

$buttonPrimaryTextValue = trim((string) ($buttonPrimaryText ?? ''));
$buttonPrimaryUrlValue = trim((string) ($buttonPrimaryUrl ?? ''));
$buttonSecondaryTextValue = trim((string) ($buttonSecondaryText ?? ''));
$buttonSecondaryUrlValue = trim((string) ($buttonSecondaryUrl ?? ''));
?>

<div class="home-hero-banner">
	<div class="home-hero-banner__background" aria-hidden="true">
		<img class="home-hero-banner__background-image" src="<?= h($backgroundUrl) ?>" alt="">
		<div class="home-hero-banner__overlay"></div>
	</div>

	<div class="home-hero-banner__inner">
		<div class="home-hero-banner__content">
			<h1 class="home-hero-banner__title"><?= nl2br(h($headlineText)) ?></h1>
			<p class="home-hero-banner__subtitle"><?= h($subheadlineText) ?></p>

			<?php if ($buttonPrimaryTextValue !== '' || $buttonSecondaryTextValue !== ''): ?>
				<div class="home-hero-banner__actions">
					<?php if ($buttonPrimaryTextValue !== ''): ?>
						<a class="home-hero-banner__button home-hero-banner__button--light" href="<?= h($buttonPrimaryUrlValue !== '' ? $buttonPrimaryUrlValue : '#') ?>">
							<?= h($buttonPrimaryTextValue) ?>
						</a>
					<?php endif; ?>

					<?php if ($buttonSecondaryTextValue !== ''): ?>
						<a class="home-hero-banner__button home-hero-banner__button--dark" href="<?= h($buttonSecondaryUrlValue !== '' ? $buttonSecondaryUrlValue : '#') ?>">
							<?= h($buttonSecondaryTextValue) ?>
						</a>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>
	</div>
</div>
