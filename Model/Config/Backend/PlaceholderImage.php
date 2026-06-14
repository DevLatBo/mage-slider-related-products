<?php

namespace Devlat\RelatedProducts\Model\Config\Backend;

use Magento\Config\Model\Config\Backend\Image;
use Magento\Config\Model\Config\Backend\File;

class PlaceholderImage extends Image
{
    /** @var string */
    protected string $_uploadDir = 'related_products/placeholder';

    /**
     * Allowed extensions.
     * @return string[]
     */
    protected function _getAllowedExtensions(): array
    {
        return ['jpg', 'jpeg', 'gif', 'png'];
    }

    /**
     * Upload to related_products/placeholder.
     * @return string
     */
    protected function _getUploadDir(): string
    {
        return $this->_mediaDirectory->getAbsolutePath($this->_uploadDir);
    }

    /**
     * Before saving the image, checks and removes if there is an image.
     * @return PlaceholderImage
     * @throws \Magento\Framework\Exception\FileSystemException
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function beforeSave(): File
    {
        $value = $this->getValue();
        $oldValue = $this->getOldValue();
        $isDelete = is_array($value) && !empty($value['delete']);
        $isNewUpload = !empty(
            $_FILES['groups']['tmp_name'][$this->getGroupId()]['fields'][$this->getField()]['value'] ?? null
        );

        if (($isDelete || $isNewUpload) && $oldValue !== '') {
            $this->deletePlaceholderImage($oldValue);
        }

        return parent::beforeSave();

    }

    /**
     * Removes the old placeholder image.
     * @param string $filename
     * @return void
     * @throws \Magento\Framework\Exception\FileSystemException
     */
    private function deletePlaceholderImage(string $filename): void
    {
        $relativePath = $this->_uploadDir . '/' . $filename;
        if ($this->_mediaDirectory->isExist($relativePath)) {
            $this->_mediaDirectory->delete($relativePath);
        }
    }
}
