<?php

namespace Devlat\RelatedProducts\Model;

use Magento\Config\Model\ResourceModel\Config as ConfigResource;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\Exception\FileSystemException;
use Magento\Framework\Filesystem;
use Magento\Framework\Filesystem\Io\File;
use Magento\Framework\Module\Dir;
use Magento\Framework\Module\Dir\Reader;
use Magento\Framework\UrlInterface;
use Magento\Store\Model\ScopeInterface;
use Magento\Store\Model\StoreManagerInterface;
use Psr\Log\LoggerInterface as PsrLoggerInterface;

class Config
{
    /** @var string  */
    const PLACEHOLDER_IMAGE_FILE = 'DevlatLogo.png';
    /** @var string  */
    const PLACEHOLDER_DIR = 'related_products/placeholder';
    /** @var string  */
    const EMPTY = 'empty';
    /** @var string  */
    const DEVLAT = 'devlat';
    /** @var string  */
    const CUSTOM = 'custom';

    /**
     * @var ScopeConfigInterface
     */
    private ScopeConfigInterface $scopeConfig;
    /**
     * @var ConfigResource
     */
    private ConfigResource $configResource;
    /**
     * @var Reader
     */
    private Reader $moduleReader;
    /**
     * @var File
     */
    private File $file;
    /**
     * @var Filesystem
     */
    private Filesystem $filesystem;
    /**
     * @var Filesystem\DirectoryList
     */
    private Filesystem\DirectoryList $directoryList;
    /**
     * @var PsrLoggerInterface
     */
    private PsrLoggerInterface $logger;
    /**
     * @var StoreManagerInterface
     */
    private StoreManagerInterface $storeManager;
    /**
     * @var string
     */
    private string $configPlaceholderPath;
    /**
     * @var string
     */
    private string $configRelatedEnable;

    /**
     * @param ConfigResource $configResource
     * @param Reader $moduleReader
     * @param File $file
     * @param Filesystem $filesystem
     * @param Filesystem\DirectoryList $directoryList
     * @param ScopeConfigInterface $scopeConfig
     * @param PsrLoggerInterface $logger
     * @param StoreManagerInterface $storeManager
     * @param string $configPlaceholderPath
     * @param string $configRelatedEnable
     */
    public function __construct(
        ConfigResource $configResource,
        Reader $moduleReader,
        File $file,
        Filesystem $filesystem,
        Filesystem\DirectoryList $directoryList,
        ScopeConfigInterface $scopeConfig,
        PsrLoggerInterface $logger,
        StoreManagerInterface $storeManager,
        string $configPlaceholderPath = "",
        string $configRelatedEnable = ""
    )
    {
        $this->configResource = $configResource;
        $this->moduleReader = $moduleReader;
        $this->file = $file;
        $this->filesystem = $filesystem;
        $this->directoryList = $directoryList;
        $this->scopeConfig = $scopeConfig;
        $this->logger = $logger;
        $this->storeManager = $storeManager;
        $this->configPlaceholderPath = $configPlaceholderPath;
        $this->configRelatedEnable = $configRelatedEnable;
    }

    /**
     * Logo image management.
     * @return void
     * @throws FileSystemException
     */
    public function setPlaceholderImage(): void {
        $this->logger->info(
            __("Starting placeholder image setting...")
        );
        $placeholderDir = $this->directoryList->getPath('media') . '/' . self::PLACEHOLDER_DIR;
        if (!file_exists($placeholderDir)) {
            $this->logger->info(
                __("The directory images with the logo was created on related_products/placeholder directory in pub/media")
            );
            $this->file->mkdir($placeholderDir);
        }
        $moduleDir = $this->moduleReader->getModuleDir(
            Dir::MODULE_VIEW_DIR,
            'Devlat_RelatedProducts'
        );

        $moduleImage = $moduleDir."/adminhtml/web/images/" . self::PLACEHOLDER_IMAGE_FILE;
        $placeholderImageMedia = $this->filesystem
            ->getDirectoryWrite('media')
            ->getAbsolutePath(self::PLACEHOLDER_DIR . '/' . self::PLACEHOLDER_IMAGE_FILE);

        if (!file_exists($placeholderImageMedia)) {
            $this->file->cp($moduleImage, $placeholderImageMedia);
            $this->logger->info(
                __("File placeholder image has been copied in pub/media and config updated.")
            );

        }
        $this->configResource->saveConfig(
            $this->configPlaceholderPath,
            self::PLACEHOLDER_IMAGE_FILE,
            'default',
            0
        );
    }

    /**
     * Returns the current placeholder image state.
     * @return string
     */
    public function getPlaceholderImageState(): string
    {
        $state = '';
        $value = $this->scopeConfig->getValue(
            $this->configPlaceholderPath,
            ScopeInterface::SCOPE_STORE
        );
        if (!is_string($value) || $value === '') {
            $state = self::EMPTY;
        } elseif ($value === self::PLACEHOLDER_IMAGE_FILE) {
            $state = self::DEVLAT;
        } else {
            $state = self::CUSTOM;
        }
        return $state;
    }

    /**
     * Removes the devlat placeholder image.
     * @return void
     * @throws FileSystemException
     */
    public function removeModulePlaceholderImage(): void
    {
        $mediaWrite = $this->filesystem->getDirectoryWrite('media');
        $relativePath = self::PLACEHOLDER_DIR . '/' . self::PLACEHOLDER_IMAGE_FILE;

        if ($mediaWrite->isExist($relativePath)) {
            $mediaWrite->delete($relativePath);
            $this->logger->info(__('Devlat placeholder deleted on related_products/placeholder directory in pub/media'));
        }

        $this->configResource->saveConfig(
            $this->configPlaceholderPath,
            null,
            'default',
            0
        );
    }

    /**
     * Validates if it is enabled the custom related product.
     * @param string $scopeType
     * @param string|null $stringCode
     * @return bool
     */
    public function isEnabled(string $scopeType = ScopeInterface::SCOPE_STORE, ?string $stringCode = null): bool
    {
        return $this->scopeConfig->isSetFlag($this->configRelatedEnable, $scopeType, $stringCode);
    }

    /**
     * Returns the full media URL of the configured placeholder image, or null if none is set.
     * @return string|null
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     */
    public function getCustomPlaceholderImageUrl(): ?string
    {
        $filename = $this->scopeConfig->getValue(
            $this->configPlaceholderPath,
            ScopeInterface::SCOPE_STORE
        );
        if (!is_string($filename) || $filename === '') {
            return null;
        }

        $mediaUrl = $this->storeManager->getStore()->getBaseUrl(UrlInterface::URL_TYPE_MEDIA);
        return $mediaUrl . self::PLACEHOLDER_DIR . '/' . $filename;
    }

    /**
     * Gets the number of items to show in carousel.
     * @return int
     */
    public function getItemsToShow():int
    {
        return (int)$this->scopeConfig->getValue('related_products/carousel/items_to_show', ScopeInterface::SCOPE_STORE);
    }
}
