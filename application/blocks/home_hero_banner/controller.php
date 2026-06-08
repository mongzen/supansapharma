<?php namespace Application\Block\HomeHeroBanner;

use Concrete\Core\Block\BlockController;
use Concrete\Core\File\File;

defined('C5_EXECUTE') or die('Access Denied.');

class Controller extends BlockController
{
	protected $btTable = 'btHomeHeroBanner';
	protected $btExportTables = ['btHomeHeroBanner'];
	protected $btExportFileColumns = ['imageFileID'];
	protected $btInterfaceWidth = '900';
	protected $btInterfaceHeight = '650';
	protected $btWrapperClass = 'ccm-ui';
	protected $btCacheBlockRecord = true;
	protected $btCacheBlockOutput = true;
	protected $btCacheBlockOutputOnPost = true;
	protected $btCacheBlockOutputForRegisteredUsers = true;
	protected $btCacheBlockOutputLifetime = 0;

	public function getBlockTypeName()
	{
		return t('Home Hero Banner');
	}

	public function getBlockTypeDescription()
	{
		return t('Homepage hero with heading, sub text, and up to 2 CTA buttons.');
	}

	public function add()
	{
		$this->set('imageFileID', 0);
		$this->set('imageFileObject', null);
		$this->set('headline', "ร้านยาที่ดูแลคุณ\nเหมือนคนในครอบครัว");
		$this->set('subheadline', 'ให้คำปรึกษาเรื่องยาและสุขภาพอย่างใกล้ชิด โดยเภสัชกรผู้เชี่ยวชาญ');
		$this->set('buttonPrimaryText', 'ดูบริการของร้าน');
		$this->set('buttonPrimaryUrl', '/services');
		$this->set('buttonSecondaryText', 'ดูที่ตั้งและเวลาเปิดร้าน');
		$this->set('buttonSecondaryUrl', '/contact');
	}

	public function edit()
	{
		$this->set('imageFileObject', $this->getImageFileObject());
	}

	public function view()
	{
		$this->set('imageFileObject', $this->getImageFileObject());
	}

	public function getSearchableContent()
	{
		$parts = [
			(string) $this->headline,
			(string) $this->subheadline,
			(string) $this->buttonPrimaryText,
			(string) $this->buttonSecondaryText,
		];

		return implode(' ', array_filter($parts));
	}

	public function save($args)
	{
		$args['imageFileID'] = isset($args['imageFileID']) ? (int) $args['imageFileID'] : 0;
		$args['headline'] = isset($args['headline']) ? trim((string) $args['headline']) : '';
		$args['subheadline'] = isset($args['subheadline']) ? trim((string) $args['subheadline']) : '';
		$args['buttonPrimaryText'] = isset($args['buttonPrimaryText']) ? trim((string) $args['buttonPrimaryText']) : '';
		$args['buttonPrimaryUrl'] = isset($args['buttonPrimaryUrl']) ? trim((string) $args['buttonPrimaryUrl']) : '';
		$args['buttonSecondaryText'] = isset($args['buttonSecondaryText']) ? trim((string) $args['buttonSecondaryText']) : '';
		$args['buttonSecondaryUrl'] = isset($args['buttonSecondaryUrl']) ? trim((string) $args['buttonSecondaryUrl']) : '';

		parent::save($args);
	}

	public function composer()
	{
		$this->edit();
	}

	public function scrapbook()
	{
		$this->edit();
	}

	private function getImageFileObject()
	{
		$imageFileID = (int) ($this->imageFileID ?? 0);
		if ($imageFileID <= 0) {
			return null;
		}

		$file = File::getByID($imageFileID);
		if (!is_object($file)) {
			return null;
		}

		if (method_exists($file, 'isError') && $file->isError()) {
			return null;
		}

		return $file;
	}
}
