<?php
/**
 * page_theme.php
 * ConcreteCMS Theme Class — Supansapharma
 *
 * @package Application\Theme\Supansapharma
 */

namespace Application\Theme\Supansapharma;

use Concrete\Core\Page\Theme\Theme;

defined('C5_EXECUTE') or die('Access Denied.');

class PageTheme extends Theme
{
    // -------------------------------------------------------------------------
    // Theme metadata
    // -------------------------------------------------------------------------
    public function getThemeName(): string
    {
        return t('Supansapharma');
    }

    public function getThemeDescription(): string
    {
        return t('ธีมสำหรับเว็บไซต์ร้านยาสุพรรณษาเภสัช รองรับ Responsive ตาม Viewport 1600px');
    }

    // -------------------------------------------------------------------------
    // Page templates provided by this theme
    // -------------------------------------------------------------------------
    public function getThemePageTemplates(): array
    {
        return [
            'home'    => t('Home'),
            'default' => t('Default'),
        ];
    }

    // -------------------------------------------------------------------------
    // Editor custom classes (available in rich-text editor)
    // -------------------------------------------------------------------------
    public function getThemeEditorClasses(): array
    {
        return [
            ['title' => t('Button — Primary'),  'class' => 'btn btn--primary'],
            ['title' => t('Button — Outline'),   'class' => 'btn btn--outline'],
            ['title' => t('Button — Ghost'),     'class' => 'btn btn--ghost'],
            ['title' => t('Lead Text'),           'class' => 'lead'],
            ['title' => t('Small Text'),          'class' => 'small'],
            ['title' => t('Section Eyebrow'),     'class' => 'eyebrow'],
        ];
    }
}
