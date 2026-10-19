<?php defined('C5_EXECUTE') or die('Access Denied.');

$contactHeadingValue = trim((string) ($contactHeading ?? ''));
$phoneValue = trim((string) ($phone ?? ''));
$lineOfficialValue = trim((string) ($lineOfficial ?? ''));
$facebookValue = trim((string) ($facebook ?? ''));

$hoursHeadingValue = trim((string) ($hoursHeading ?? ''));
$hoursTextValue = trim((string) ($hoursText ?? ''));
$hoursNoteValue = trim((string) ($hoursNote ?? ''));

$buttonTextValue = trim((string) ($buttonText ?? ''));
$buttonUrlValue = trim((string) ($buttonUrl ?? ''));
?>

<div class="contact-info">
	<?php if ($contactHeadingValue !== '' || $phoneValue !== '' || $lineOfficialValue !== '' || $facebookValue !== ''): ?>
		<div class="contact-info__card">
			<?php if ($contactHeadingValue !== ''): ?>
				<h3 class="contact-info__heading"><?= h($contactHeadingValue) ?></h3>
			<?php endif; ?>
			<?php if ($phoneValue !== ''): ?>
				<p class="contact-info__row"><?= t('โทร') ?>: <?= h($phoneValue) ?></p>
			<?php endif; ?>
			<?php if ($lineOfficialValue !== ''): ?>
				<p class="contact-info__row">LINE OFFICIAL: <?= h($lineOfficialValue) ?></p>
			<?php endif; ?>
			<?php if ($facebookValue !== ''): ?>
				<p class="contact-info__row">FACEBOOK: <?= h($facebookValue) ?></p>
			<?php endif; ?>
		</div>
	<?php endif; ?>

	<?php if ($hoursHeadingValue !== '' || $hoursTextValue !== '' || $hoursNoteValue !== ''): ?>
		<div class="contact-info__card">
			<?php if ($hoursHeadingValue !== ''): ?>
				<h3 class="contact-info__heading"><?= h($hoursHeadingValue) ?></h3>
			<?php endif; ?>
			<?php if ($hoursTextValue !== ''): ?>
				<p class="contact-info__row"><?= h($hoursTextValue) ?></p>
			<?php endif; ?>
			<?php if ($hoursNoteValue !== ''): ?>
				<p class="contact-info__note"><?= nl2br(h($hoursNoteValue)) ?></p>
			<?php endif; ?>
		</div>
	<?php endif; ?>

	<?php if ($buttonTextValue !== ''): ?>
		<a class="contact-info__button" href="<?= h($buttonUrlValue !== '' ? $buttonUrlValue : '#') ?>"><?= h($buttonTextValue) ?></a>
	<?php endif; ?>
</div>
