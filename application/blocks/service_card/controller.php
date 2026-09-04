<?php namespace Application\Block\ServiceCard;

use Concrete\Core\Block\BlockController;
use Concrete\Core\File\File;

defined('C5_EXECUTE') or die('Access Denied.');

class Controller extends BlockController
{
	protected $btTable = 'btServiceCard';
	protected $btExportTables = ['btServiceCard'];
	protected $btExportFileColumns = ['imageFileID'];
	protected $btInterfaceWidth = '700';
	protected $btInterfaceHeight = '500';
	protected $btWrapperClass = 'ccm-ui';
	protected $btCacheBlockRecord = true;
	protected $btCacheBlockOutput = true;
	protected $btCacheBlockOutputOnPost = true;
	protected $btCacheBlockOutputForRegisteredUsers = true;
	protected $btCacheBlockOutputLifetime = 0;

	public function getBlockTypeName()
	{
		return t('Service Card');
	}

	public function getBlockTypeDescription()
	{
		return t('One service card (image, title, text, link) for the Services grid.');
	}

	public function add()
	{
		$this->set('imageFileID', 0);
		$this->set('imageFileObject', null);
		$this->set('title', 'ให้คำปรึกษาเรื่องยา');
		$this->set('text', 'แนะนำการใช้ยา ขนาดยา และข้อควรระวังอย่างถูกต้อง');
		$this->set('linkText', 'ไปยังร้าน');
		$this->set('linkUrl', '/services');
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
			(string) $this->title,
			(string) $this->text,
			(string) $this->linkText,
		];

		return implode(' ', array_filter($parts));
	}

	public function save($args)
	{
		$args['imageFileID'] = isset($args['imageFileID']) ? (int) $args['imageFileID'] : 0;
		$args['title'] = isset($args['title']) ? trim((string) $args['title']) : '';
		$args['text'] = isset($args['text']) ? trim((string) $args['text']) : '';
		$args['linkText'] = isset($args['linkText']) ? trim((string) $args['linkText']) : '';
		$args['linkUrl'] = isset($args['linkUrl']) ? trim((string) $args['linkUrl']) : '';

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
