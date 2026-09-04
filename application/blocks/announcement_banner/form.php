<?php defined('C5_EXECUTE') or die('Access Denied.'); ?>

<div class="ccm-ui">
	<div class="form-group">
		<?php
		$assetLibrary = Loader::helper('concrete/asset_library');
		echo $assetLibrary->file(
			'ccm-b-announcement-banner-image',
			'imageFileID',
			t('Background Image'),
			$imageFileObject ?? null
		);
		?>
	</div>

	<hr>
	<h4><?= t('Date Card') ?></h4>
	<div class="form-group">
		<label class="control-label" for="badgeLabel"><?= t('Badge Label') ?></label>
		<input type="text" class="form-control" name="badgeLabel" id="badgeLabel" value="<?= h((string) ($badgeLabel ?? '')) ?>" maxlength="255">
	</div>
	<div class="form-group">
		<label class="control-label" for="dateMonth"><?= t('Month') ?></label>
		<input type="text" class="form-control" name="dateMonth" id="dateMonth" value="<?= h((string) ($dateMonth ?? '')) ?>" maxlength="100">
	</div>
	<div class="form-group">
		<label class="control-label" for="dateDay"><?= t('Day') ?></label>
		<input type="text" class="form-control" name="dateDay" id="dateDay" value="<?= h((string) ($dateDay ?? '')) ?>" maxlength="20">
	</div>
	<div class="form-group">
		<label class="control-label" for="dateYear"><?= t('Year') ?></label>
		<input type="text" class="form-control" name="dateYear" id="dateYear" value="<?= h((string) ($dateYear ?? '')) ?>" maxlength="20">
	</div>
	<div class="form-group">
		<label class="control-label" for="weekdayLabel"><?= t('Weekday Label') ?></label>
		<input type="text" class="form-control" name="weekdayLabel" id="weekdayLabel" value="<?= h((string) ($weekdayLabel ?? '')) ?>" maxlength="100">
	</div>

	<hr>
	<h4><?= t('Detail Card') ?></h4>
	<div class="form-group">
		<label class="control-label" for="titleLine1"><?= t('Title Line 1') ?></label>
		<input type="text" class="form-control" name="titleLine1" id="titleLine1" value="<?= h((string) ($titleLine1 ?? '')) ?>" maxlength="255">
	</div>
	<div class="form-group">
		<label class="control-label" for="highlightText"><?= t('Highlighted Text (shown in red)') ?></label>
		<input type="text" class="form-control" name="highlightText" id="highlightText" value="<?= h((string) ($highlightText ?? '')) ?>" maxlength="255">
	</div>
	<div class="form-group">
		<label class="control-label" for="titleLine2"><?= t('Title Line 2') ?></label>
		<input type="text" class="form-control" name="titleLine2" id="titleLine2" value="<?= h((string) ($titleLine2 ?? '')) ?>" maxlength="255">
	</div>
	<div class="form-group">
		<label class="control-label" for="eventDateText"><?= t('Event Date Text') ?></label>
		<input type="text" class="form-control" name="eventDateText" id="eventDateText" value="<?= h((string) ($eventDateText ?? '')) ?>" maxlength="255">
	</div>
	<div class="form-group">
		<label class="control-label" for="noteText"><?= t('Note') ?></label>
		<textarea class="form-control" name="noteText" id="noteText" rows="2"><?= h((string) ($noteText ?? '')) ?></textarea>
		<p class="help-block"><?= t('Use a new line to break into 2 lines.') ?></p>
	</div>

	<hr>
	<h4><?= t('Buttons') ?></h4>
	<div class="form-group">
		<label class="control-label" for="button1Text"><?= t('Button 1 Text') ?></label>
		<input type="text" class="form-control" name="button1Text" id="button1Text" value="<?= h((string) ($button1Text ?? '')) ?>" maxlength="255">
	</div>
	<div class="form-group">
		<label class="control-label" for="button1Url"><?= t('Button 1 URL') ?></label>
		<input type="text" class="form-control" name="button1Url" id="button1Url" value="<?= h((string) ($button1Url ?? '')) ?>" maxlength="255">
	</div>
	<div class="form-group">
		<label class="control-label" for="button2Text"><?= t('Button 2 Text') ?></label>
		<input type="text" class="form-control" name="button2Text" id="button2Text" value="<?= h((string) ($button2Text ?? '')) ?>" maxlength="255">
	</div>
	<div class="form-group">
		<label class="control-label" for="button2Url"><?= t('Button 2 URL') ?></label>
		<input type="text" class="form-control" name="button2Url" id="button2Url" value="<?= h((string) ($button2Url ?? '')) ?>" maxlength="255">
	</div>
</div>
