# AimaneCouissi_UserStartupPageAdminUi

[![Latest Stable Version](http://poser.pugx.org/aimanecouissi/module-user-startup-page-admin-ui/v)](https://packagist.org/packages/aimanecouissi/module-user-startup-page-admin-ui) [![Total Downloads](http://poser.pugx.org/aimanecouissi/module-user-startup-page-admin-ui/downloads)](https://packagist.org/packages/aimanecouissi/module-user-startup-page-admin-ui) [![Magento Version](https://img.shields.io/badge/magento-2.4.x-E68718)](https://packagist.org/packages/aimanecouissi/module-user-startup-page-admin-ui) [![License](http://poser.pugx.org/aimanecouissi/module-user-startup-page-admin-ui/license)](https://packagist.org/packages/aimanecouissi/module-user-startup-page-admin-ui) [![PHP Version Require](http://poser.pugx.org/aimanecouissi/module-user-startup-page-admin-ui/require/php)](https://packagist.org/packages/aimanecouissi/module-user-startup-page-admin-ui)

Adds **Startup Page** selection to Admin user, role, and account forms. The module stores a preferred Admin menu page
for users or roles and uses that preference when resolving the post-login Admin landing page.

## Installation

```bash
composer require aimanecouissi/module-user-startup-page-admin-ui
bin/magento module:enable AimaneCouissi_UserStartupPageAdminUi
bin/magento setup:upgrade
bin/magento cache:flush
```

## Usage

The **Startup Page** dropdown appears on the **Admin → System → Permissions → All Users** grid edit form, the **Admin →
System → Permissions → User Roles** grid edit form, and the Admin account form in the upper-right account menu. Saving a
value stores the selected Admin menu item for that user or role.

When both values exist, the user-level **Startup Page** takes precedence over the role-level value. If neither value is
set, Magento uses **Stores → Configuration → Advanced → Admin → Startup Page**.

## Uninstall

```bash
bin/magento module:disable AimaneCouissi_UserStartupPageAdminUi
composer remove aimanecouissi/module-user-startup-page-admin-ui
bin/magento setup:upgrade
bin/magento cache:flush
```

## Changelog

See [CHANGELOG](CHANGELOG.md) for all recent changes.

## License

[MIT](LICENSE)
