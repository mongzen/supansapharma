<?php defined('C5_EXECUTE') or die('Access Denied.'); ?>

<div class="ccm-ui">
	<div class="form-group">
		<?php
		$assetLibrary = Loader::helper('concrete/asset_library');
		echo $assetLibrary->file(
			'ccm-b-service-card-image',
			'imageFileID',
			t('Card Image'),
			$imageFileObject ?? null
		);
		?>
		<p class="help-block"><?= t('Recommended: 480x300px (or wider), 16:10 ratio.') ?></p>
	</div>

	<hr>

	<div class="form-group">
		<label class="control-label" for="title"><?= t('Title') ?></label>
		<input type="text" class="form-control" name="title" id="title" value="<?= h((string) ($title ?? '')) ?>" maxlength="255">
	</div>

	<div class="form-group">
		<label class="control-label" for="text"><?= t('Description') ?></label>
		<textarea class="form-control" name="text" id="text" rows="3"><?= h((string) ($text ?? '')) ?></textarea>
	</div>

	<hr>

	<div class="form-group">
		<label class="control-label" for="linkText"><?= t('Link Text') ?></label>
		<input type="text" class="form-control" name="linkText" id="linkText" value="<?= h((string) ($linkText ?? '')) ?>" maxlength="255" placeholder="ไปยังร้าน">
	</div>
	<div class="form-group">
		<label class="control-label" for="linkUrl"><?= t('Link URL') ?></label>
		<input type="text" class="form-control" name="linkUrl" id="linkUrl" value="<?= h((string) ($linkUrl ?? '')) ?>" maxlength="255" placeholder="/services">
	</div>
</div>
