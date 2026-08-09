<?php

namespace Devlat\RelatedProducts\ViewModel;

use Magento\Catalog\Api\Data\ProductInterface;
use Magento\Framework\View\Element\Block\ArgumentInterface;
use Devlat\RelatedProducts\Model\Config;
use Psr\Log\LoggerInterface;

class Related implements ArgumentInterface
{
    /** @var string Value of the image attribute when no image is selected */
    private const NO_SELECTION = 'no_selection';

    /** @var string Class that scopes every style shipped by this module */
    private const CAROUSEL_CLASS = 'devlat-related-carousel';

    /**
     * @var Config
     */
    private Config $config;
    /**
     * @var LoggerInterface
     */
    private LoggerInterface $logger;

    /**
     * @param Config $config
     * @param LoggerInterface $logger
     */
    public function __construct(
        Config $config,
        LoggerInterface $logger
    )
    {
        $this->config = $config;
        $this->logger = $logger;
    }

    /**
     * Whether the custom related products feature is enabled in config.
     * @return bool
     */
    public function isEnabled(): bool
    {
        return $this->config->isEnabled();
    }

    /**
     * Sets Css style in case config is enabled.
     * @return string|null
     */
    public function getClassRelated(): ?string
    {
        return $this->config->isEnabled() ? 'product-item-info-related' : null;
    }

    /**
     * Scope class for the carousel styles, only when the module is enabled.
     * All the module styles hang from it, so nothing is applied when disabled.
     * @return string|null
     */
    public function getCarouselClass(): ?string
    {
        return $this->config->isEnabled() ? self::CAROUSEL_CLASS : null;
    }

    /**
     * Whether the product has its own base image selected.
     * @param ProductInterface $product
     * @return bool
     */
    public function hasImage(ProductInterface $product): bool
    {
        $image = $product->getImage();

        return !empty($image) && $image !== self::NO_SELECTION;
    }

    /**
     * Returns the custom placeholder URL to use when a related product has no image.
     * Returns null when the module is disabled, no placeholder is configured, or on error,
     * so the template falls back to Magento's default image rendering.
     * @return string|null
     */
    public function getPlaceholderImageUrl(): ?string
    {
        if (!$this->config->isEnabled()) {
            return null;
        }
        try {
            return $this->config->getCustomPlaceholderImageUrl();
        } catch (\Exception $e) {
            $this->logger->error(
                'Devlat RelatedProducts: unable to resolve placeholder image URL. ' . $e->getMessage()
            );

            return null;
        }
    }

    /**
     * Number of items to show in carousel.
     * @return int
     */
    public function getNumberOfItems():int
    {
        return $this->config->getItemsToShow();
    }

}
