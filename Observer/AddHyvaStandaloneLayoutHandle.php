<?php
/**
 * Copyright © Mage2Expert. All rights reserved.
 */
declare(strict_types=1);

namespace Mage2Expert\HyvaCompatDeliveryDate\Observer;

use Hyva\Theme\Service\CurrentTheme;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\Framework\View\LayoutInterface;
use Mage2Expert\DeliveryDate\Observer\AddStandaloneHandle;

/**
 * Adds the Hyvä variant of the base module's "standalone checkout" layout handle.
 *
 * Hyvä adds "hyva_" handles before the base module adds its handle, so the Hyvä variant is added here.
 */
class AddHyvaStandaloneLayoutHandle implements ObserverInterface
{
    /**
     * @param CurrentTheme $currentTheme
     */
    public function __construct(
        private readonly CurrentTheme $currentTheme
    ) {
    }

    /**
     * @inheritdoc
     */
    public function execute(Observer $observer): void
    {
        /** @var LayoutInterface $layout */
        $layout = $observer->getData('layout');
        $update = $layout->getUpdate();
        if (!$this->currentTheme->isHyva()
            || !in_array(AddStandaloneHandle::HANDLE, $update->getHandles(), true)
        ) {
            return;
        }

        $update->addHandle('hyva_' . AddStandaloneHandle::HANDLE);
    }
}
