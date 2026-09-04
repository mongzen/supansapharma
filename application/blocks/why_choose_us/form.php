<?php defined('C5_EXECUTE') or die('Access Denied.'); ?>

<div class="ccm-ui">
	<div class="form-group">
		<label class="control-label" for="headingText"><?= t('Center Heading') ?></label>
		<textarea class="form-control" name="headingText" id="headingText" rows="2"><?= h((string) ($headingText ?? '')) ?></textarea>
		<p class="help-block"><?= t('Use a new line to break title into 2 lines.') ?></p>
	</div>
	<div class="form-group">
		<label class="control-label" for="leadText"><?= t('Center Lead Text') ?></label>
		<textarea class="form-control" name="leadText" id="leadText" rows="2"><?= h((string) ($leadText ?? '')) ?></textarea>
	</div>

	<hr>

	<div class="form-group">
		<?php
		$assetLibrary = Loader::helper('concrete/asset_library');
		echo $assetLibrary->file(
			'ccm-b-why-choose-us-image',
			'imageFileID',
			t('Right-side Image'),
			$imageFileObject ?? null
		);
		?>
		<p class="help-block"><?= t('Recommended: portrait photo, 4:5 ratio.') ?></p>
	</div>

	<hr>

	<h4><?= t('Reason 1') ?></h4>
	<div class="form-group">
		<label class="control-label" for="item1Title"><?= t('Title') ?></label>
		<input type="text" class="form-control" name="item1Title" id="item1Title" value="<?= h((string) ($item1Title ?? '')) ?>" maxlength="255">
	</div>
	<div class="form-group">
		<label class="control-label" for="item1Text"><?= t('Text') ?></label>
		<textarea class="form-control" name="item1Text" id="item1Text" rows="2"><?= h((string) ($item1Text ?? '')) ?></textarea>
	</div>

	<h4><?= t('Reason 2 (highlighted)') ?></h4>
	<div class="form-group">
		<label class="control-label" for="item2Title"><?= t('Title') ?></label>
		<input type="text" class="form-control" name="item2Title" id="item2Title" value="<?= h((string) ($item2Title ?? '')) ?>" maxlength="255">
	</div>
	<div class="form-group">
		<label class="control-label" for="item2Text"><?= t('Text') ?></label>
		<textarea class="form-control" name="item2Text" id="item2Text" rows="2"><?= h((string) ($item2Text ?? '')) ?></textarea>
	</div>

	<h4><?= t('Reason 3') ?></h4>
	<div class="form-group">
		<label class="control-label" for="item3Title"><?= t('Title') ?></label>
		<input type="text" class="form-control" name="item3Title" id="item3Title" value="<?= h((string) ($item3Title ?? '')) ?>" maxlength="255">
	</div>
	<div class="form-group">
		<label class="control-label" for="item3Text"><?= t('Text') ?></label>
		<textarea class="form-control" name="item3Text" id="item3Text" rows="2"><?= h((string) ($item3Text ?? '')) ?></textarea>
	</div>
</div>
