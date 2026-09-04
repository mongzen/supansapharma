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

$box1ImageUrl = null;
if (isset($box1ImageFileObject) && is_object($box1ImageFileObject) && method_exists($box1ImageFileObject, 'getURL')) {
	$box1ImageUrl = $box1ImageFileObject->getURL();
}

$headlineValue = trim((string) ($headline ?? ''));
$subheadlineValue = trim((string) ($subheadline ?? ''));
$buttonPrimaryTextValue = trim((string) ($buttonPrimaryText ?? ''));
$buttonPrimaryUrlValue = trim((string) ($buttonPrimaryUrl ?? ''));
$buttonSecondaryTextValue = trim((string) ($buttonSecondaryText ?? ''));
$buttonSecondaryUrlValue = trim((string) ($buttonSecondaryUrl ?? ''));

$box1TitleValue = trim((string) ($box1Title ?? ''));
$box1TextValue = trim((string) ($box1Text ?? ''));
$box1ButtonTextValue = trim((string) ($box1ButtonText ?? ''));
$box1ButtonUrlValue = trim((string) ($box1ButtonUrl ?? ''));

$box2TitleValue = trim((string) ($box2Title ?? ''));
$box2TextValue = trim((string) ($box2Text ?? ''));

$box3TitleValue = trim((string) ($box3Title ?? ''));
$box3TextValue = trim((string) ($box3Text ?? ''));
?>

<div class="cta-banner">
	<div class="cta-banner__background" aria-hidden="true">
		<img class="cta-banner__background-image" src="<?= h($backgroundUrl) ?>" alt="">
		<div class="cta-banner__overlay"></div>
	</div>

	<div class="cta-banner__inner">
		<div class="cta-banner__content">
			<?php if ($headlineValue !== ''): ?>
				<h2 class="cta-banner__title"><?= nl2br(h($headlineValue)) ?></h2>
			<?php endif; ?>
			<?php if ($subheadlineValue !== ''): ?>
				<p class="cta-banner__subtitle"><?= h($subheadlineValue) ?></p>
			<?php endif; ?>

			<?php if ($buttonPrimaryTextValue !== '' || $buttonSecondaryTextValue !== ''): ?>
				<div class="cta-banner__actions">
					<?php if ($buttonPrimaryTextValue !== ''): ?>
						<a class="cta-banner__button cta-banner__button--primary" href="<?= h($buttonPrimaryUrlValue !== '' ? $buttonPrimaryUrlValue : '#') ?>">
							<?= h($buttonPrimaryTextValue) ?>
						</a>
					<?php endif; ?>
					<?php if ($buttonSecondaryTextValue !== ''): ?>
						<a class="cta-banner__button cta-banner__button--outline" href="<?= h($buttonSecondaryUrlValue !== '' ? $buttonSecondaryUrlValue : '#') ?>">
							<?= h($buttonSecondaryTextValue) ?>
						</a>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>

		<div class="cta-banner__boxes">
			<div class="cta-banner__box cta-banner__box--featured">
				<?php if ($box1ImageUrl): ?>
					<div class="cta-banner__box-image">
						<img src="<?= h($box1ImageUrl) ?>" alt="" loading="lazy">
					</div>
				<?php endif; ?>
				<div class="cta-banner__box-body">
					<?php if ($box1TitleValue !== ''): ?>
						<h3 class="cta-banner__box-title"><?= h($box1TitleValue) ?></h3>
					<?php endif; ?>
					<?php if ($box1TextValue !== ''): ?>
						<p class="cta-banner__box-text"><?= h($box1TextValue) ?></p>
					<?php endif; ?>
					<?php if ($box1ButtonTextValue !== ''): ?>
						<a class="cta-banner__box-button" href="<?= h($box1ButtonUrlValue !== '' ? $box1ButtonUrlValue : '#') ?>">
							<?= h($box1ButtonTextValue) ?>
						</a>
					<?php endif; ?>
				</div>
			</div>

			<?php if ($box2TitleValue !== '' || $box2TextValue !== ''): ?>
				<div class="cta-banner__box">
					<div class="cta-banner__box-body">
						<?php if ($box2TitleValue !== ''): ?>
							<h3 class="cta-banner__box-title"><?= h($box2TitleValue) ?></h3>
						<?php endif; ?>
						<?php if ($box2TextValue !== ''): ?>
							<p class="cta-banner__box-text"><?= h($box2TextValue) ?></p>
						<?php endif; ?>
					</div>
				</div>
			<?php endif; ?>

			<?php if ($box3TitleValue !== '' || $box3TextValue !== ''): ?>
				<div class="cta-banner__box">
					<div class="cta-banner__box-body">
						<?php if ($box3TitleValue !== ''): ?>
							<h3 class="cta-banner__box-title"><?= h($box3TitleValue) ?></h3>
						<?php endif; ?>
						<?php if ($box3TextValue !== ''): ?>
							<p class="cta-banner__box-text"><?= h($box3TextValue) ?></p>
						<?php endif; ?>
					</div>
				</div>
			<?php endif; ?>
		</div>
	</div>
</div>
