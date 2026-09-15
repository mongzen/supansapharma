<?php defined('C5_EXECUTE') or die('Access Denied.'); ?>

<div class="ccm-ui">
	<div class="form-group">
		<?php
		$assetLibrary = Loader::helper('concrete/asset_library');
		echo $assetLibrary->file(
			'ccm-b-cta-banner-image',
			'imageFileID',
			t('Background Image'),
			$imageFileObject ?? null
		);
		?>
		<p class="help-block"><?= t('Recommended: 1920px wide or wider.') ?></p>
	</div>

	<hr>

	<div class="form-group">
		<label class="control-label" for="headline"><?= t('Heading') ?></label>
		<textarea class="form-control" name="headline" id="headline" rows="2"><?= h((string) ($headline ?? '')) ?></textarea>
	</div>
	<div class="form-group">
		<label class="control-label" for="subheadline"><?= t('Sub Text') ?></label>
		<textarea class="form-control" name="subheadline" id="subheadline" rows="2"><?= h((string) ($subheadline ?? '')) ?></textarea>
	</div>

	<h4><?= t('Primary Button') ?></h4>
	<div class="form-group">
		<label class="control-label" for="buttonPrimaryText"><?= t('Button Text') ?></label>
		<input type="text" class="form-control" name="buttonPrimaryText" id="buttonPrimaryText" value="<?= h((string) ($buttonPrimaryText ?? '')) ?>" maxlength="255">
	</div>
	<div class="form-group">
		<label class="control-label" for="buttonPrimaryUrl"><?= t('Button URL') ?></label>
		<input type="text" class="form-control" name="buttonPrimaryUrl" id="buttonPrimaryUrl" value="<?= h((string) ($buttonPrimaryUrl ?? '')) ?>" maxlength="255">
	</div>

	<h4><?= t('Secondary Button (Optional)') ?></h4>
	<div class="form-group">
		<label class="control-label" for="buttonSecondaryText"><?= t('Button Text') ?></label>
		<input type="text" class="form-control" name="buttonSecondaryText" id="buttonSecondaryText" value="<?= h((string) ($buttonSecondaryText ?? '')) ?>" maxlength="255">
	</div>
	<div class="form-group">
		<label class="control-label" for="buttonSecondaryUrl"><?= t('Button URL') ?></label>
		<input type="text" class="form-control" name="buttonSecondaryUrl" id="buttonSecondaryUrl" value="<?= h((string) ($buttonSecondaryUrl ?? '')) ?>" maxlength="255">
	</div>

	<hr>
	<h4><?= t('Box 1 (with image + button)') ?></h4>
	<div class="form-group">
		<?php
		echo $assetLibrary->file(
			'ccm-b-cta-banner-box1-image',
			'box1ImageFileID',
			t('Box 1 Image'),
			$box1ImageFileObject ?? null
		);
		?>
	</div>
	<div class="form-group">
		<label class="control-label" for="box1Title"><?= t('Box 1 Title') ?></label>
		<textarea class="form-control" name="box1Title" id="box1Title" rows="2" maxlength="255"><?= h((string) ($box1Title ?? '')) ?></textarea>
	</div>
	<div class="form-group">
		<label class="control-label" for="box1Text"><?= t('Box 1 Text') ?></label>
		<textarea class="form-control" name="box1Text" id="box1Text" rows="2"><?= h((string) ($box1Text ?? '')) ?></textarea>
	</div>
	<div class="form-group">
		<label class="control-label" for="box1ButtonText"><?= t('Box 1 Button Text') ?></label>
		<input type="text" class="form-control" name="box1ButtonText" id="box1ButtonText" value="<?= h((string) ($box1ButtonText ?? '')) ?>" maxlength="255">
	</div>
	<div class="form-group">
		<label class="control-label" for="box1ButtonUrl"><?= t('Box 1 Button URL') ?></label>
		<input type="text" class="form-control" name="box1ButtonUrl" id="box1ButtonUrl" value="<?= h((string) ($box1ButtonUrl ?? '')) ?>" maxlength="255">
	</div>

	<hr>
	<h4><?= t('Box 2') ?></h4>
	<div class="form-group">
		<label class="control-label" for="box2Title"><?= t('Box 2 Title') ?></label>
		<textarea class="form-control" name="box2Title" id="box2Title" rows="2" maxlength="255"><?= h((string) ($box2Title ?? '')) ?></textarea>
	</div>
	<div class="form-group">
		<label class="control-label" for="box2Text"><?= t('Box 2 Text') ?></label>
		<textarea class="form-control" name="box2Text" id="box2Text" rows="2"><?= h((string) ($box2Text ?? '')) ?></textarea>
	</div>

	<hr>
	<h4><?= t('Box 3') ?></h4>
	<div class="form-group">
		<label class="control-label" for="box3Title"><?= t('Box 3 Title') ?></label>
		<textarea class="form-control" name="box3Title" id="box3Title" rows="2" maxlength="255"><?= h((string) ($box3Title ?? '')) ?></textarea>
	</div>
	<div class="form-group">
		<label class="control-label" for="box3Text"><?= t('Box 3 Text') ?></label>
		<textarea class="form-control" name="box3Text" id="box3Text" rows="2"><?= h((string) ($box3Text ?? '')) ?></textarea>
	</div>
</div>
