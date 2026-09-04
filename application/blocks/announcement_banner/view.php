<?php defined('C5_EXECUTE') or die('Access Denied.');

$imageUrl = null;
if (isset($imageFileObject) && is_object($imageFileObject) && method_exists($imageFileObject, 'getURL')) {
	$imageUrl = $imageFileObject->getURL();
}

$badgeLabelValue = trim((string) ($badgeLabel ?? ''));
$dateMonthValue = trim((string) ($dateMonth ?? ''));
$dateDayValue = trim((string) ($dateDay ?? ''));
$dateYearValue = trim((string) ($dateYear ?? ''));
$weekdayLabelValue = trim((string) ($weekdayLabel ?? ''));

$titleLine1Value = trim((string) ($titleLine1 ?? ''));
$highlightTextValue = trim((string) ($highlightText ?? ''));
$titleLine2Value = trim((string) ($titleLine2 ?? ''));
$eventDateTextValue = trim((string) ($eventDateText ?? ''));
$noteTextValue = trim((string) ($noteText ?? ''));

$button1TextValue = trim((string) ($button1Text ?? ''));
$button1UrlValue = trim((string) ($button1Url ?? ''));
$button2TextValue = trim((string) ($button2Text ?? ''));
$button2UrlValue = trim((string) ($button2Url ?? ''));
?>

<div class="announcement-banner">
	<?php if ($imageUrl): ?>
		<div class="announcement-banner__background" aria-hidden="true">
			<img class="announcement-banner__background-image" src="<?= h($imageUrl) ?>" alt="" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;border-radius:28px;opacity:.35;">
		</div>
	<?php endif; ?>

	<div class="announcement-banner__panel">
		<div class="announcement-banner__date-card">
			<?php if ($badgeLabelValue !== ''): ?>
				<span class="announcement-banner__badge">📅 <?= h($badgeLabelValue) ?></span>
			<?php endif; ?>
			<?php if ($dateMonthValue !== ''): ?>
				<span class="announcement-banner__month"><?= h($dateMonthValue) ?></span>
			<?php endif; ?>
			<?php if ($dateDayValue !== ''): ?>
				<span class="announcement-banner__day"><?= h($dateDayValue) ?></span>
			<?php endif; ?>
			<?php if ($dateYearValue !== ''): ?>
				<span class="announcement-banner__year"><?= h($dateYearValue) ?></span>
			<?php endif; ?>
			<?php if ($weekdayLabelValue !== ''): ?>
				<span class="announcement-banner__weekday">📅 <?= h($weekdayLabelValue) ?></span>
			<?php endif; ?>
		</div>

		<div class="announcement-banner__detail-card">
			<?php if ($titleLine1Value !== '' || $highlightTextValue !== ''): ?>
				<p class="announcement-banner__title">
					<?php if ($titleLine1Value !== ''): ?><?= h($titleLine1Value) ?> <?php endif; ?>
					<?php if ($highlightTextValue !== ''): ?><span class="announcement-banner__highlight"><?= h($highlightTextValue) ?></span><?php endif; ?>
					<?php if ($titleLine2Value !== ''): ?><br><?= h($titleLine2Value) ?><?php endif; ?>
				</p>
			<?php endif; ?>

			<?php if ($eventDateTextValue !== ''): ?>
				<div class="announcement-banner__divider">♥</div>
				<p class="announcement-banner__event-date"><?= h($eventDateTextValue) ?></p>
			<?php endif; ?>

			<?php if ($noteTextValue !== ''): ?>
				<p class="announcement-banner__note"><?= nl2br(h($noteTextValue)) ?></p>
			<?php endif; ?>
		</div>
	</div>

	<?php if ($button1TextValue !== '' || $button2TextValue !== ''): ?>
		<div class="announcement-banner__actions">
			<?php if ($button1TextValue !== ''): ?>
				<a class="announcement-banner__button announcement-banner__button--dark" href="<?= h($button1UrlValue !== '' ? $button1UrlValue : '#') ?>">💬 <?= h($button1TextValue) ?></a>
			<?php endif; ?>
			<?php if ($button2TextValue !== ''): ?>
				<a class="announcement-banner__button announcement-banner__button--outline" href="<?= h($button2UrlValue !== '' ? $button2UrlValue : '#') ?>"><?= h($button2TextValue) ?></a>
			<?php endif; ?>
		</div>
	<?php endif; ?>
</div>
