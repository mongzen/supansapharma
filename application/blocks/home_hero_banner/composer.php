<?php defined('C5_EXECUTE') or die('Access Denied.'); ?>

<div class="form-group">
    <label class="form-label"><?php echo $label; ?></label>
    <?php if ($description): ?>
        <i class="fas fa-question-circle launch-tooltip" title="" data-original-title="<?php echo $description; ?>"></i>
    <?php endif; ?>
    <div class="controls controls-custom">
        <?php
        $pageTypeComposerFormLayoutSetControlID = '';
        $pageTypeComposerFormLayoutSetControlObject = $view->getPageTypeComposerFormLayoutSetControlObject();
        if (is_object($pageTypeComposerFormLayoutSetControlObject)) {
            $pageTypeComposerFormLayoutSetControlID = $pageTypeComposerFormLayoutSetControlObject->getPageTypeComposerFormLayoutSetControlID();
        }
        ?>
        <div class="ccm-ui" data-page-type-composer-form-layout-set-control-id="<?php echo $pageTypeComposerFormLayoutSetControlID; ?>">
            <?php echo $view->inc('form.php', ['view' => $view]); ?>
        </div>
    </div>
</div>
