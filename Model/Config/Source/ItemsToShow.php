<?php

namespace Devlat\RelatedProducts\Model\Config\Source;

use Magento\Framework\Data\OptionSourceInterface;

class ItemsToShow implements OptionSourceInterface
{
    /** @var int[] Number of products the carousel may show at once */
    private const ALLOWED_VALUES = [4, 5, 6];

    /**
     * Options for the "Items to Show" carousel select.
     * @return array
     */
    public function toOptionArray(): array
    {
        $options = [];
        foreach (self::ALLOWED_VALUES as $value) {
            $options[] = ['value' => $value, 'label' => (string)$value];
        }

        return $options;
    }
}
