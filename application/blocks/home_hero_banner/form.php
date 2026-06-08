<?php defined('C5_EXECUTE') or die('Access Denied.'); ?>

<div class="ccm-ui">
	<div class="form-group">
		<?php
		$assetLibrary = Loader::helper('concrete/asset_library');
		echo $assetLibrary->file(
			'ccm-b-home-hero-banner-image',
			'imageFileID',
			t('Background Image'),
			$imageFileObject ?? null
		);
		?>
		<p class="help-block"><?= t('Recommended: 1920x673px (or wider) for best hero quality.') ?></p>
	</div>

	<hr>

	<div class="form-group">
		<label class="control-label" for="headline"><?= t('Heading Text') ?></label>
		<textarea class="form-control" name="headline" id="headline" rows="3"><?= h((string) ($headline ?? '')) ?></textarea>
		<p class="help-block"><?= t('Use a new line to break title into 2 lines.') ?></p>
	</div>

	<div class="form-group">
		<label class="control-label" for="subheadline"><?= t('Sub Text') ?></label>
		<textarea class="form-control" name="subheadline" id="subheadline" rows="2"><?= h((string) ($subheadline ?? '')) ?></textarea>
	</div>

	<hr>

	<h4><?= t('Primary Button') ?></h4>
	<div class="form-group">
		<label class="control-label" for="buttonPrimaryText"><?= t('Button Text') ?></label>
		<input type="text" class="form-control" name="buttonPrimaryText" id="buttonPrimaryText" value="<?= h((string) ($buttonPrimaryText ?? '')) ?>" maxlength="255">
	</div>
	<div class="form-group">
		<label class="control-label" for="buttonPrimaryUrl"><?= t('Button URL') ?></label>
		<input type="text" class="form-control" name="buttonPrimaryUrl" id="buttonPrimaryUrl" value="<?= h((string) ($buttonPrimaryUrl ?? '')) ?>" maxlength="255" placeholder="/services">
	</div>

	<hr>

	<h4><?= t('Secondary Button (Optional)') ?></h4>
	<div class="form-group">
		<label class="control-label" for="buttonSecondaryText"><?= t('Button Text') ?></label>
		<input type="text" class="form-control" name="buttonSecondaryText" id="buttonSecondaryText" value="<?= h((string) ($buttonSecondaryText ?? '')) ?>" maxlength="255">
	</div>
	<div class="form-group">
		<label class="control-label" for="buttonSecondaryUrl"><?= t('Button URL') ?></label>
		<input type="text" class="form-control" name="buttonSecondaryUrl" id="buttonSecondaryUrl" value="<?= h((string) ($buttonSecondaryUrl ?? '')) ?>" maxlength="255" placeholder="/contact">
	</div>
</div>
