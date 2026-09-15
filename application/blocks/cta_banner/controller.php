<?php namespace Application\Block\CtaBanner;

use Concrete\Core\Block\BlockController;
use Concrete\Core\File\File;

defined('C5_EXECUTE') or die('Access Denied.');

class Controller extends BlockController
{
	protected $btTable = 'btCtaBanner';
	protected $btExportTables = ['btCtaBanner'];
	protected $btExportFileColumns = ['imageFileID', 'box1ImageFileID'];
	protected $btInterfaceWidth = '900';
	protected $btInterfaceHeight = '800';
	protected $btWrapperClass = 'ccm-ui';
	protected $btCacheBlockRecord = true;
	protected $btCacheBlockOutput = true;
	protected $btCacheBlockOutputOnPost = true;
	protected $btCacheBlockOutputForRegisteredUsers = true;
	protected $btCacheBlockOutputLifetime = 0;

	public function getBlockTypeName()
	{
		return t('CTA Banner');
	}

	public function getBlockTypeDescription()
	{
		return t('Full-width CTA band with heading, 2 buttons, and 3 info boxes.');
	}

	public function add()
	{
		$this->set('imageFileID', 0);
		$this->set('imageFileObject', null);
		$this->set('box1ImageFileID', 0);
		$this->set('box1ImageFileObject', null);
		$this->set('headline', "ร้านยาใกล้บ้าน\nที่พร้อมดูแลทุกคนในครอบครัว");
		$this->set('subheadline', 'ให้คำปรึกษาเรื่องยา เวชภัณฑ์ และสุขภาพเบื้องต้น ด้วยความใส่ใจจากเภสัชกร');
		$this->set('buttonPrimaryText', 'ติดต่อสอบถาม');
		$this->set('buttonPrimaryUrl', '/contact');
		$this->set('buttonSecondaryText', 'รู้จักร้านของเรา');
		$this->set('buttonSecondaryUrl', '/about');
		$this->set('box1Title', "คำแนะนำเรื่องยา\nที่เข้าใจง่ายและใกล้ชิด");
		$this->set('box1Text', "เภสัชกรพร้อมรับฟังอาการ ตรวจสอบยาที่ใช้อยู่\nและให้คำแนะนำอย่างเหมาะสมกับแต่ละคน");
		$this->set('box1ButtonText', 'ปรึกษาเภสัชกร');
		$this->set('box1ButtonUrl', '/contact');
		$this->set('box2Title', "ดูแลสุขภาพ\nของทุกคนในบ้าน");
		$this->set('box2Text', "พร้อมแนะนำยาและเวชภัณฑ์\nสำหรับการดูแลเบื้องต้นในชีวิตประจำวัน");
		$this->set('box3Title', "ติดตามและแนะนำ\nต่อเนื่อง");
		$this->set('box3Text', "แนะนำการสังเกตอาการการใช้ยาอย่างปลอดภัย\nและส่งต่อพบแพทย์เมื่อจำเป็น");
	}

	public function edit()
	{
		$this->set('imageFileObject', $this->getFileObject((int) ($this->imageFileID ?? 0)));
		$this->set('box1ImageFileObject', $this->getFileObject((int) ($this->box1ImageFileID ?? 0)));
	}

	public function view()
	{
		$this->set('imageFileObject', $this->getFileObject((int) ($this->imageFileID ?? 0)));
		$this->set('box1ImageFileObject', $this->getFileObject((int) ($this->box1ImageFileID ?? 0)));
	}

	public function getSearchableContent()
	{
		$parts = [
			(string) $this->headline, (string) $this->subheadline,
			(string) $this->buttonPrimaryText, (string) $this->buttonSecondaryText,
			(string) $this->box1Title, (string) $this->box1Text, (string) $this->box1ButtonText,
			(string) $this->box2Title, (string) $this->box2Text,
			(string) $this->box3Title, (string) $this->box3Text,
		];

		return implode(' ', array_filter($parts));
	}

	public function save($args)
	{
		$args['imageFileID'] = isset($args['imageFileID']) ? (int) $args['imageFileID'] : 0;
		$args['box1ImageFileID'] = isset($args['box1ImageFileID']) ? (int) $args['box1ImageFileID'] : 0;

		foreach ([
			'headline', 'subheadline',
			'buttonPrimaryText', 'buttonPrimaryUrl', 'buttonSecondaryText', 'buttonSecondaryUrl',
			'box1Title', 'box1Text', 'box1ButtonText', 'box1ButtonUrl',
			'box2Title', 'box2Text', 'box3Title', 'box3Text',
		] as $field) {
			$args[$field] = isset($args[$field]) ? trim((string) $args[$field]) : '';
		}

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

	private function getFileObject($fileID)
	{
		$fileID = (int) $fileID;
		if ($fileID <= 0) {
			return null;
		}

		$file = File::getByID($fileID);
		if (!is_object($file)) {
			return null;
		}

		if (method_exists($file, 'isError') && $file->isError()) {
			return null;
		}

		return $file;
	}
}
