<?php namespace Application\Block\AnnouncementBanner;

use Concrete\Core\Block\BlockController;
use Concrete\Core\File\File;

defined('C5_EXECUTE') or die('Access Denied.');

class Controller extends BlockController
{
	protected $btTable = 'btAnnouncementBanner';
	protected $btExportTables = ['btAnnouncementBanner'];
	protected $btExportFileColumns = ['imageFileID'];
	protected $btInterfaceWidth = '800';
	protected $btInterfaceHeight = '700';
	protected $btWrapperClass = 'ccm-ui';
	protected $btCacheBlockRecord = true;
	protected $btCacheBlockOutput = true;
	protected $btCacheBlockOutputOnPost = true;
	protected $btCacheBlockOutputForRegisteredUsers = true;
	protected $btCacheBlockOutputLifetime = 0;

	public function getBlockTypeName()
	{
		return t('Announcement Banner');
	}

	public function getBlockTypeDescription()
	{
		return t('Featured announcement with a date badge card and a detail card.');
	}

	public function add()
	{
		$this->set('imageFileID', 0);
		$this->set('imageFileObject', null);
		$this->set('badgeLabel', 'ประกาศหยุดเดือนนี้');
		$this->set('dateMonth', 'พฤษภาคม');
		$this->set('dateDay', '18');
		$this->set('dateYear', '2569');
		$this->set('weekdayLabel', 'วันจันทร์');
		$this->set('titleLine1', 'ร้านสุพรรณษาเภสัช');
		$this->set('highlightText', 'ขอปิดให้บริการชั่วคราว');
		$this->set('titleLine2', 'เนื่องจากเข้าร่วมงานในชุมชน');
		$this->set('eventDateText', 'วันที่ 18 พฤษภาคม 2569');
		$this->set('noteText', "เปิดให้บริการตามปกติในวันที่ 19 พฤษภาคม 2569\nขออภัยในความไม่สะดวก");
		$this->set('button1Text', 'สอบถามเพิ่มเติม');
		$this->set('button1Url', '/contact');
		$this->set('button2Text', 'ดูประกาศทั้งหมด');
		$this->set('button2Url', '/announcements');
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
			(string) $this->badgeLabel, (string) $this->titleLine1, (string) $this->highlightText,
			(string) $this->titleLine2, (string) $this->eventDateText, (string) $this->noteText,
		];

		return implode(' ', array_filter($parts));
	}

	public function save($args)
	{
		$args['imageFileID'] = isset($args['imageFileID']) ? (int) $args['imageFileID'] : 0;
		foreach ([
			'badgeLabel', 'dateMonth', 'dateDay', 'dateYear', 'weekdayLabel',
			'titleLine1', 'highlightText', 'titleLine2', 'eventDateText', 'noteText',
			'button1Text', 'button1Url', 'button2Text', 'button2Url',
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
