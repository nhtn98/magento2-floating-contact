# Magemagic Floating Contact Button for Magento 2

A lightweight, dependency-free **floating contact widget** for Magento 2 / Adobe Commerce.
Show WhatsApp, Zalo, Messenger, Telegram, Viber, LINE, Skype, Instagram, click-to-call,
SMS and email buttons in a sticky corner of the storefront — all configurable from the
admin, no coding required.

![Magento](https://img.shields.io/badge/Magento-2.4.x-orange)
![PHP](https://img.shields.io/badge/PHP-8.1%20%7C%208.2%20%7C%208.3-blue)
![License](https://img.shields.io/badge/license-Proprietary-blue)

## Features

- 📱 Channels: **WhatsApp, Zalo, Facebook Messenger, Telegram, Viber, LINE, Skype, Instagram, Phone call, SMS, Email**
- ⚙️ Enable/disable each channel independently from the admin
- 📍 Choose position: **bottom-right** or **bottom-left**
- ✍️ Pre-filled WhatsApp message
- 🎨 Clean CSS-only animation, brand colors, labels on hover
- 🏬 Store-view scoped configuration (different numbers per store view)
- 🪶 No JavaScript dependency, no external libraries

## Requirements

| | |
|---|---|
| Magento | 2.4.x (Open Source / Adobe Commerce) |
| PHP | 8.1, 8.2 or 8.3 |

> Built and styled for Luma and standard Magento themes. On Hyvä the markup renders,
> but you may prefer to port the styles to Tailwind.

## Installation

### Option A — Composer (recommended)

```bash
composer require magemagic/module-floating-contact
bin/magento module:enable Magemagic_FloatingContact
bin/magento setup:upgrade
bin/magento setup:static-content:deploy -f   # production mode only
bin/magento cache:flush
```

### Option B — Manual

1. Copy the module into `app/code/Magemagic/FloatingContact`.
2. Run:

```bash
bin/magento module:enable Magemagic_FloatingContact
bin/magento setup:upgrade
bin/magento cache:flush
```

## Configuration

Go to **Admin → Stores → Configuration → Magemagic → Floating Contact Button**.

| Group | Setting | Notes |
|---|---|---|
| General | Enable Floating Contact Button | Master on/off switch |
| General | Position | Bottom Right / Bottom Left |
| WhatsApp | Number | International format, digits only, e.g. `84901234567` |
| WhatsApp | Pre-filled Message | Optional text pre-filled in the chat |
| Zalo | Number / ID | Opens `https://zalo.me/<number>` |
| Messenger | Page Username | Opens `https://m.me/<username>` |
| Telegram | Username | Opens `https://t.me/<username>` |
| Viber | Number | Opens `viber://chat?number=<number>` |
| LINE | ID | Opens `https://line.me/ti/p/<id>` |
| Skype | Username | Opens a Skype chat (`skype:<user>?chat`) |
| Instagram | Username | Opens `https://instagram.com/<username>` |
| Phone | Number | Click-to-call (`tel:`) |
| SMS | Number | Opens the SMS app (`sms:`) |
| Email | Address | Opens the mail client (`mailto:`) |

Each channel is shown only when it is enabled **and** its value is filled in.

## How it works

The module injects a block into the `before.body.end` container via
`view/frontend/layout/default.xml`. The block
(`Magemagic\FloatingContact\Block\FloatingContact`) reads the store-scoped
configuration, builds the enabled channels, and the
`button.phtml` template renders them. Styling lives in
`view/frontend/web/css/floating-contact.css`.

All generated links and attributes are escaped through Magento's `Escaper`;
phone and WhatsApp numbers are sanitized to digits before building the URL.

## Uninstall

```bash
bin/magento module:disable Magemagic_FloatingContact
composer remove magemagic/module-floating-contact   # if installed via Composer
bin/magento setup:upgrade
bin/magento cache:flush
```

## License

[Proprietary](LICENSE) — free to download and use under the Magemagic License Agreement; redistribution is not permitted.

## Contributing

Issues and pull requests are welcome. If you add a channel or a theme port
(e.g. Hyvä), please describe the Magento/PHP version you tested on.
