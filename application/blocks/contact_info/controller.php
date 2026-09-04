<?php namespace Application\Block\ContactInfo;

use Concrete\Core\Block\BlockController;

defined('C5_EXECUTE') or die('Access Denied.');

class Controller extends BlockController
{
	protected $btTable = 'btContactInfo';
	protected $btInterfaceWidth = '700';
	protected $btInterfaceHeight = '600';
	protected $btWrapperClass = 'ccm-ui';
	protected $btCacheBlockRecord = true;
	protected $btCacheBlockOutput = true;
	protected $btCacheBlockOutputOnPost = true;
	protected $btCacheBlockOutputForRegisteredUsers = true;
	protected $btCacheBlockOutputLifetime = 0;

	public function getBlockTypeName()
	{
		return t('Contact Info');
	}

	public function getBlockTypeDescription()
	{
		return t('Contact channels card and opening-hours card.');
	}

	public function add()
	{
		$this->set('contactHeading', 'ช่องทางติดต่อ');
		$this->set('phone', '035-123-456');
		$this->set('lineOfficial', '@SUPANSAPHARMACY');
		$this->set('facebook', 'สุพรรณษาเภสัช');
		$this->set('hoursHeading', 'เวลาเปิดทำการ');
		$this->set('hoursText', 'ทุกวัน: 09:00 - 19:30 น.');
		$this->set('hoursNote', 'หมายเหตุ: อาจมีหยุดกะทันหันถ้าต้องไปช่วยงานชุมชนต่างๆ');
		$this->set('buttonText', 'ดูที่ตั้งร้าน');
		$this->set('buttonUrl', '/contact');
	}

	public function getSearchableContent()
	{
		$parts = [
			(string) $this->contactHeading, (string) $this->phone, (string) $this->lineOfficial,
			(string) $this->facebook, (string) $this->hoursHeading, (string) $this->hoursText,
			(string) $this->hoursNote,
		];

		return implode(' ', array_filter($parts));
	}

	public function save($args)
	{
		foreach ([
			'contactHeading', 'phone', 'lineOfficial', 'facebook',
			'hoursHeading', 'hoursText', 'hoursNote', 'buttonText', 'buttonUrl',
		] as $field) {
			$args[$field] = isset($args[$field]) ? trim((string) $args[$field]) : '';
		}

		parent::save($args);
	}

	public function composer()
	{
		$this->edit();
	}
}
