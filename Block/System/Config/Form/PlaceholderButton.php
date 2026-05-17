<?php

namespace Devlat\RelatedProducts\Block\System\Config\Form;

use Devlat\RelatedProducts\Model\Config;
use Magento\Backend\Block\Template\Context;
use Magento\Config\Block\System\Config\Form\Field;
use Magento\Framework\Data\Form\Element\AbstractElement;
use Magento\Framework\View\Helper\SecureHtmlRenderer;

class PlaceholderButton extends Field
{
    /**
     * @var string|mixed
     */
    private string $buttonPlaceholderTemplate;

    /**
     * @var string
     */
    private string $buttonLabel;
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
     * @param string $buttonPlaceholderTemplate
     */
    public function __construct(
        Context $context,
        Config $config,
        array $data = [],
        ?SecureHtmlRenderer $secureRenderer = null,
        string $buttonPlaceholderTemplate = ""
    )
    {
        parent::__construct($context, $data, $secureRenderer);
        $this->config = $config;
        $this->buttonPlaceholderTemplate = $buttonPlaceholderTemplate;
    }

    /**
     * Sets template for the button in admin config form.
     * @return PlaceholderButton
     */
    protected function _prepareLayout(): PlaceholderButton
    {
        parent::_prepareLayout();
        if (!$this->getTemplate()) {
            $this->setTemplate($this->buttonPlaceholderTemplate);
        }
        return $this;
    }

    /**
     * Renders without configuration scope.
     * @param AbstractElement $element
     * @return string
     */
    public function render(AbstractElement $element): string
    {
        $element->unsScope()->unsCanUseWebsiteValue()->unsCanUseDefaultValue();
        return parent::render($element);
    }

    /**
     * Sets data for the button template.
     * @param AbstractElement $element
     * @return string
     */
    protected function _getElementHtml(AbstractElement $element): string
    {
        $state = $this->getPlaceholderImageState();
        $label = match($state) {
            'devlat' => __('Remove Devlat Placeholder'),
            'custom' => __('Another Placeholder is currently enabled'),
            default => __('Enable Devlat Placeholder')
        };
        $this->addData(
            [
                'id'            =>  'placeholder_toggle',
                'button_label'  =>  $label
            ]
        );
        return $this->_toHtml();
    }

    /**
     * Gets the placeholder image state.
     * @return string
     */
    public function getPlaceholderImageState(): string
    {
        return $this->config->getPlaceholderImageState();
    }
}
