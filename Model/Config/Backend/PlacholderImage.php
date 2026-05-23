<?php

namespace Devlat\RelatedProducts\Model\Config\Backend;

use Magento\Config\Model\Config\Backend\Image;
use Magento\Tests\NamingConvention\true\string;

class PlacholderImage extends Image
{
    protected $_uploadDir = 'related_products/placeholder';

    protected function _getAllowedExtensions(): array
    {
        return ['jpg', 'jpeg', 'gif', 'png'];
    }

    protected function _getUploadDir()
    {
        return $this->_mediaDirectory->getAbsolutePath($this->_uploadDir);
    }

    public function beforeSave()
    {
        $value = $this->getValue();
        $oldValue = $this->getOldValue();

    }

    /**
     * Removes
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
