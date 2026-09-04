<?php namespace Application\Block\WhyChooseUs;

use Concrete\Core\Block\BlockController;
use Concrete\Core\File\File;

defined('C5_EXECUTE') or die('Access Denied.');

class Controller extends BlockController
{
	protected $btTable = 'btWhyChooseUs';
	protected $btExportTables = ['btWhyChooseUs'];
	protected $btExportFileColumns = ['imageFileID'];
	protected $btInterfaceWidth = '900';
	protected $btInterfaceHeight = '700';
	protected $btWrapperClass = 'ccm-ui';
	protected $btCacheBlockRecord = true;
	protected $btCacheBlockOutput = true;
	protected $btCacheBlockOutputOnPost = true;
	protected $btCacheBlockOutputForRegisteredUsers = true;
	protected $btCacheBlockOutputLifetime = 0;

	public function getBlockTypeName()
	{
		return t('Why Choose Us');
	}

	public function getBlockTypeDescription()
	{
		return t('Three numbered reasons, a center badge heading, and a photo.');
	}

	public function add()
	{
		$this->set('imageFileID', 0);
		$this->set('imageFileObject', null);
		$this->set('headingText', "ทำไมถึงเลือก\nสุพรรณษาเภสัช");
		$this->set('leadText', 'เราให้ความสำคัญกับคำแนะนำที่ถูกต้อง ความใส่ใจในการบริการ และความสะดวกสำหรับคนในชุมชน');
		$this->set('item1Title', 'รับฟังอาการและความต้องการ');
		$this->set('item1Text', 'สอบถามอาการ ยาที่ใช้อยู่ และข้อควรระวัง เพื่อเข้าใจปัญหาของลูกค้าแต่ละคน');
		$this->set('item2Title', 'ตรวจสอบข้อมูลเบื้องต้น');
		$this->set('item2Text', 'พิจารณาอาการ ประวัติการใช้ยา โรคประจำตัว หรือความเสี่ยงที่ควรระวัง');
		$this->set('item3Title', 'แนะนำอย่างเหมาะสม');
		$this->set('item3Text', 'ให้คำแนะนำเรื่องยา วิธีใช้ยา เวชภัณฑ์ หรือการดูแลเบื้องต้นอย่างเข้าใจง่าย');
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
			(string) $this->headingText,
			(string) $this->leadText,
			(string) $this->item1Title, (string) $this->item1Text,
			(string) $this->item2Title, (string) $this->item2Text,
			(string) $this->item3Title, (string) $this->item3Text,
		];

		return implode(' ', array_filter($parts));
	}

	public function save($args)
	{
		$args['imageFileID'] = isset($args['imageFileID']) ? (int) $args['imageFileID'] : 0;
		foreach (['headingText', 'leadText', 'item1Title', 'item1Text', 'item2Title', 'item2Text', 'item3Title', 'item3Text'] as $field) {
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
