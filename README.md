# Mage2Expert Delivery Date – Hyvä Compatibility

Makes [Mage2Expert Delivery Date](https://magentoexpert.co.in/extensions/delivery-date.html) work on stores that use the [Hyvä Theme](https://www.hyva.io/).

The base module stays responsible for all features: the delivery date, time slot and comment fields at
checkout, availability rules (processing days, cut-off time, weekdays, holidays), saving to the order, emails,
PDFs, admin order views, REST and GraphQL. On a Hyvä store the checkout runs in the Luma fallback theme
(Hyvä's default for `checkout/index`), so the base checkout fields work there unchanged. This module adds Hyvä
support to the rest of the storefront:

- shows the delivery information as a Hyvä card on the customer account order, invoice and shipment pages,
  on their print pages, and on the guest "Orders and Returns" order, invoice and shipment pages
  (the base module's Luma block is unstyled on Hyvä, and on print pages it appeared above the order title),
- removes the base module's RequireJS "standalone checkout" widget from Hyvä-rendered pages, where it
  cannot run, so no RequireJS markup is left on Hyvä pages.

## Requirements

- Magento Open Source / Adobe Commerce 2.4.4 or later, PHP 8.1 – 8.5
- [Mage2Expert Delivery Date](https://magentoexpert.co.in/extensions/delivery-date.html) (`mage2expert/module-delivery-date`) 1.x
- Hyvä Theme 1.3 or later with `hyva-themes/magento2-compat-module-fallback`

## Installation

```bash
composer require mage2expert/hyva-compat-delivery-date
bin/magento setup:upgrade
bin/magento hyva:config:generate
cd app/design/frontend/<Vendor>/<theme>/web/tailwind && npm run build
bin/magento cache:flush
```

## Notes

- Checkout: keep `checkout/index` in the Hyvä theme fallback list (Stores > Configuration > Hyvä Themes >
  Theme Fallback), which is the Hyvä default. Hyvä Checkout (Magewire) is not supported.
- The "Show in Customer Account" setting of the base module still decides whether the card is shown.

## Support

Magento Expert – <https://magentoexpert.co.in> – sukumargorai@gmail.com
