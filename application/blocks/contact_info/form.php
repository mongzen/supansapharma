<?php defined('C5_EXECUTE') or die('Access Denied.'); ?>

<div class="ccm-ui">
	<h4><?= t('Contact Card') ?></h4>
	<div class="form-group">
		<label class="control-label" for="contactHeading"><?= t('Heading') ?></label>
		<input type="text" class="form-control" name="contactHeading" id="contactHeading" value="<?= h((string) ($contactHeading ?? '')) ?>" maxlength="255">
	</div>
	<div class="form-group">
		<label class="control-label" for="phone"><?= t('Phone') ?></label>
		<input type="text" class="form-control" name="phone" id="phone" value="<?= h((string) ($phone ?? '')) ?>" maxlength="100">
	</div>
	<div class="form-group">
		<label class="control-label" for="lineOfficial"><?= t('LINE Official') ?></label>
		<input type="text" class="form-control" name="lineOfficial" id="lineOfficial" value="<?= h((string) ($lineOfficial ?? '')) ?>" maxlength="255">
	</div>
	<div class="form-group">
		<label class="control-label" for="facebook"><?= t('Facebook') ?></label>
		<input type="text" class="form-control" name="facebook" id="facebook" value="<?= h((string) ($facebook ?? '')) ?>" maxlength="255">
	</div>

	<hr>
	<h4><?= t('Hours Card') ?></h4>
	<div class="form-group">
		<label class="control-label" for="hoursHeading"><?= t('Heading') ?></label>
		<input type="text" class="form-control" name="hoursHeading" id="hoursHeading" value="<?= h((string) ($hoursHeading ?? '')) ?>" maxlength="255">
	</div>
	<div class="form-group">
		<label class="control-label" for="hoursText"><?= t('Hours Text') ?></label>
		<input type="text" class="form-control" name="hoursText" id="hoursText" value="<?= h((string) ($hoursText ?? '')) ?>" maxlength="255">
	</div>
	<div class="form-group">
		<label class="control-label" for="hoursNote"><?= t('Note') ?></label>
		<textarea class="form-control" name="hoursNote" id="hoursNote" rows="2"><?= h((string) ($hoursNote ?? '')) ?></textarea>
	</div>

	<hr>
	<div class="form-group">
		<label class="control-label" for="buttonText"><?= t('Button Text') ?></label>
		<input type="text" class="form-control" name="buttonText" id="buttonText" value="<?= h((string) ($buttonText ?? '')) ?>" maxlength="255">
	</div>
	<div class="form-group">
		<label class="control-label" for="buttonUrl"><?= t('Button URL') ?></label>
		<input type="text" class="form-control" name="buttonUrl" id="buttonUrl" value="<?= h((string) ($buttonUrl ?? '')) ?>" maxlength="255">
	</div>
</div>
