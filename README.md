# Infrangible Catalog Product Option Select2 Hyvä

Shows the custom options with the type of
[Catalog Product Option Select2](https://www.infrangible.dev/modules/catalog-product-option-select2) in stores with a Hyvä theme.
Without this module, Hyvä shows their values as empty text fields.

## Features

- Options of the type "Select2" are shown as drop-down, with the prices of the values.
- Products can be used in stores with Luma and with Hyvä at the same time, without changing their options.

## How it works

Hyvä does not use jQuery, which Select2 needs, so the module uses the normal drop-down of the browser in the style of Hyvä.
It needs no JavaScript and no styles of its own; it works with the CSP version of the theme, too.

## Configuration

There are no settings.

## Requirements

- Magento Open Source or Adobe Commerce 2.4.6 or newer
- PHP 8.1 or newer
- Hyvä Theme 1.3.11 or newer
- `infrangible/m2-catalog-product-option-select2` 2.0

## Installation

```bash
composer require infrangible/m2-catalog-product-option-select2-hyva
bin/magento module:enable Infrangible_CatalogProductOptionSelect2Hyva
bin/magento setup:upgrade
```

In production mode, also run `bin/magento setup:di:compile` and `bin/magento setup:static-content:deploy`.

## License

Infrangible Catalog Product Option Select2 Hyvä is licensed under the MIT License - see the LICENSE file for details.
