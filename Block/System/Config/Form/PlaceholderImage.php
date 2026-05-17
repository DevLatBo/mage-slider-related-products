<?php

namespace Devlat\RelatedProducts\Block\System\Config\Form;

use Devlat\RelatedProducts\Model\Config;
use Magento\Backend\Block\Template\Context;
use Magento\Config\Block\System\Config\Form\Field;
use Magento\Framework\View\Helper\SecureHtmlRenderer;
use Magento\Framework\Data\Form\Element\AbstractElement;

class PlaceholderImage extends Field
{

    /**
     * @var Config
     */
    private Config $config;

    /**
     * Constructor.
     * @param Context $context
     * @param Config $config
     * @param array $data
     * @param SecureHtmlRenderer|null $secureRenderer
     */
    public function __construct(
        Context $context,
        Config $config,
        array $data = [],
        ?SecureHtmlRenderer $secureRenderer = null
    )
    {
        $this->config = $config;
        parent::__construct($context, $data, $secureRenderer);
    }

    /**
     * Render is based on placeholder image state button.
     * @param AbstractElement $element
     * @return string
     */
    public function render(AbstractElement $element): string
    {
        if($this->config->getPlaceholderImageState() === 'devlat') {
            return '';
        }
        return parent::render($element);
    }

    /**
     * Modifies the input image type properties.
     * @param AbstractElement $element
     * @return string
     */
    protected function _getElementHtml(AbstractElement $element): string
    {
        $html = parent::_getElementHtml($element);
        return str_replace(
            'height="22" width="22"',
            'style="border-radius:20px;" width="100"',
            $html
        );
    }
}
