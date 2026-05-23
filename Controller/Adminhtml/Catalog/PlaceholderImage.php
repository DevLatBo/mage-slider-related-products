<?php

namespace Devlat\RelatedProducts\Controller\Adminhtml\Catalog;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Config\Model\ResourceModel\Config;
use Magento\Framework\App\Action\HttpPostActionInterface;
use Magento\Framework\App\Cache\TypeListInterface;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\Controller\Result\Json;
use Magento\Framework\Controller\Result\JsonFactory;
use Magento\Framework\Exception\FileSystemException;
use Magento\Store\Model\ScopeInterface;
use Devlat\RelatedProducts\Model\Config as PlaceholderConfig;
use Psr\Log\LoggerInterface as PsrLoggerInterface;

class PlaceholderImage extends Action implements HttpPostActionInterface
{
    /**
     * @var JsonFactory
     */
    private JsonFactory $jsonFactory;
    /**
     * @var TypeListInterface
     */
    private TypeListInterface $cacheTypeList;
    /**
     * @var ScopeConfigInterface
     */
    private ScopeConfigInterface $scopeConfig;
    /**
     * @var Config
     */
    private Config $config;
    /**
     * @var PlaceholderConfig
     */
    private PlaceholderConfig $placeholderConfig;
    /**
     * @var PsrLoggerInterface
     */
    private PsrLoggerInterface $logger;
    /**
     * @var string
     */
    private string $configPathCatalog;
    /**
     * @var string
     */
    private string $pathValue;

    /**
     * Constructor.
     * @param JsonFactory $jsonFactory
     * @param TypeListInterface $cacheTypeList
     * @param ScopeConfigInterface $scopeConfig
     * @param Config $config
     * @param Context $context
     * @param PlaceholderConfig $placeholderConfig
     * @param PsrLoggerInterface $logger
     * @param string $configPathCatalog
     * @param string $pathValue
     */
    public function __construct(
        JsonFactory $jsonFactory,
        TypeListInterface $cacheTypeList,
        ScopeConfigInterface $scopeConfig,
        Config $config,
        Context $context,
        PlaceholderConfig $placeholderConfig,
        PsrLoggerInterface $logger,
        string $configPathCatalog,
        string $pathValue
    )
    {
        parent::__construct($context);
        $this->jsonFactory = $jsonFactory;
        $this->cacheTypeList = $cacheTypeList;
        $this->scopeConfig = $scopeConfig;
        $this->config = $config;
        $this->placeholderConfig = $placeholderConfig;
        $this->logger = $logger;
        $this->configPathCatalog = $configPathCatalog;
        $this->pathValue = $pathValue;
    }

    /**
     * Add/Remove the custom placeholder image.
     * @return Json
     */
    public function execute(): Json
    {
        $reload = true;
        $this->logger->info(
            __("Ajax request started for placeholder image.")
        );
        $request = $this->getRequest();
        $resultJson = $this->jsonFactory->create();
        if (!$request->isXmlHttpRequest()) {
            return $resultJson->setData([
                'message' => __('Not an Ajax Request')
            ]);
        }
        try {
            $placeholderConfig = $this->scopeConfig->getValue(
                $this->configPathCatalog,
                ScopeInterface::SCOPE_STORE
            );
            if (empty($placeholderConfig)) {
                $this->placeholderConfig->setPlaceholderImage();
                $message = __('DevLat Placeholder Image has been set successfully.');
            } elseif ($placeholderConfig === $this->pathValue) {
                $this->config->saveConfig(
                    $this->configPathCatalog,
                    null,
                    'default',
                    0);
                $message = __('DevLat Placeholder image has been removed.');
            } else {
                $message = __('No action taken: a custom placeholder is already configured');
                $reload = false;
            }
            if ($reload) {
                $this->cacheTypeList->cleanType('config');
                $this->cacheTypeList->cleanType('block_html');
                $this->cacheTypeList->cleanType('full_page');
            }


            $this->logger->info(
                __("Ajax Request successful."));

            return $resultJson->setData(
                [
                    'message'   =>  $message,
                    'reload'    =>  $reload,
                ]
            );
        } catch (FileSystemException $e) {
            $this->logger->error($e->getMessage());
            return $resultJson->setHttpResponseCode(500)
                ->setData(
                    [
                        'message'   =>  __('Could not update the placeholder image.'),
                    ]
                );
        }
    }

    /**
     * Defines permissions by Checking the access control (ACL).
     * @return bool
     */
    protected function _isAllowed(): bool
    {
        return $this->_authorization->isAllowed('Devlat_RelatedProducts::related');
    }
}
