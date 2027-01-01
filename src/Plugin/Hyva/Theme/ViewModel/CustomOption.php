<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionSelect2Hyva\Plugin\Hyva\Theme\ViewModel;

use Hyva\Theme\ViewModel\CustomOption as Subject;
use Infrangible\CatalogProductOptionSelect2\Model\OptionType;
use Magento\Catalog\Api\Data\ProductCustomOptionInterface;
use Magento\Catalog\Model\Product;
use Magento\Catalog\Model\Product\Option;

/**
 * Renders custom options of the type "Select2" as drop-down, because Hyvä only knows the types of Magento.
 */
class CustomOption
{
    /**
     * Renders the option with the type of a drop-down, and restores its type afterwards.
     *
     * @param Subject $subject
     * @param callable $proceed
     * @param Option $option
     * @param Product $product
     *
     * @return string
     *
     * @noinspection PhpUnusedParameterInspection
     */
    public function aroundGetOptionHtml(Subject $subject, callable $proceed, Option $option, Product $product): string
    {
        if ($option->getType() !== OptionType::SELECT2) {
            return $proceed($option, $product);
        }

        $option->setType(ProductCustomOptionInterface::OPTION_TYPE_DROP_DOWN);

        try {
            return $proceed($option, $product);
        } finally {
            $option->setType(OptionType::SELECT2);
        }
    }
}
