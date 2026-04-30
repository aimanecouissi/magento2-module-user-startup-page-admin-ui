<?php
/**
 * Aimane Couissi - https://aimanecouissi.com
 * Copyright © Aimane Couissi 2026–present. All rights reserved.
 * Licensed under the MIT License. See LICENSE for details.
 */

declare(strict_types=1);

namespace AimaneCouissi\UserStartupPageAdminUi\Plugin\Magento\User\Model;

use AimaneCouissi\UserStartupPageAdminUi\Model\Config;
use AimaneCouissi\UserStartupPageAdminUi\Model\Filter\MenuItemId;
use Magento\Framework\App\RequestInterface;
use Magento\User\Model\User;

class UserPlugin
{
    /**
     * @param RequestInterface $request
     * @param MenuItemId $menuItemId
     */
    public function __construct(
        private readonly RequestInterface $request,
        private readonly MenuItemId       $menuItemId,
    )
    {
    }

    /**
     * @param User $subject
     * @return array|null
     */
    public function beforeSave(User $subject): ?array
    {
        $subject->setData(Config::STARTUP_MENU_ITEM_ID, $this->resolveStartupMenuItemId($subject));
        return null;
    }

    /**
     * @param User $user
     * @return string|null
     */
    private function resolveStartupMenuItemId(User $user): ?string
    {
        $menuItemId = $this->request->getFullActionName() === 'adminhtml_system_account_save'
            ? $this->request->getParam(Config::STARTUP_MENU_ITEM_ID, $user->getData(Config::STARTUP_MENU_ITEM_ID))
            : $user->getData(Config::STARTUP_MENU_ITEM_ID);
        return $this->menuItemId->filter($menuItemId);
    }
}
