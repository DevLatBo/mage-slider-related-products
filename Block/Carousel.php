<?php

namespace Devlat\RelatedProducts\Block;

use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\View\Element\Template;
use Magento\Store\Model\ScopeInterface;

class Carousel extends Template
{
    /**
     * @var ScopeConfigInterface
     */
    private ScopeConfigInterface $scopeConfig;

    /**
     * Constructor.
     * @param ScopeConfigInterface $scopeConfig
     * @param Template\Context $context
     * @param array $data
     */
    public function __construct(
        ScopeConfigInterface $scopeConfig,
        Template\Context $context,
        array $data = []
    )
    {
        parent::__construct($context, $data);
        $this->scopeConfig = $scopeConfig;
    }

    /**
     * Returns carousel config values.
     * @param string $field
     * @return string
     */
    public function getConfigValue(string $field): string
    {
        return $this->scopeConfig->getValue('related_products/carousel/' . $field, ScopeInterface::SCOPE_STORE);
    }
}
