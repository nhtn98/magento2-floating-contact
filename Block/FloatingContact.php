<?php
/**
 * Magemagic_FloatingContact
 *
 * @author    Magemagic
 * @license   Proprietary
 */
declare(strict_types=1);

namespace Magemagic\FloatingContact\Block;

use Magento\Framework\View\Element\Template;
use Magento\Store\Model\ScopeInterface;

/**
 * Renders the floating contact widget in the storefront.
 */
class FloatingContact extends Template
{
    private const XML_PATH = 'magemagic_floatingcontact/';

    /**
     * Whether the widget should be rendered at all.
     */
    public function isEnabled(): bool
    {
        return $this->getFlag('general/enabled') && !empty($this->getChannels());
    }

    /**
     * CSS modifier for the widget position.
     */
    public function getPositionClass(): string
    {
        $position = (string)$this->getValue('general/position');

        return $position === 'bottom_left'
            ? 'magemagic-fc--left'
            : 'magemagic-fc--right';
    }

    /**
     * Build the list of enabled channels, each ready to render.
     *
     * @return array<int, array{code:string,label:string,url:string,target:string,svg:string}>
     */
    public function getChannels(): array
    {
        $channels = [];

        // WhatsApp
        if ($this->getFlag('whatsapp/enabled')) {
            $number = $this->digits((string)$this->getValue('whatsapp/number'));
            if ($number !== '') {
                $message = trim((string)$this->getValue('whatsapp/message'));
                $url = 'https://wa.me/' . $number;
                if ($message !== '') {
                    $url .= '?text=' . rawurlencode($message);
                }
                $channels[] = $this->channel('whatsapp', (string)__('WhatsApp'), $url, '_blank');
            }
        }

        // Zalo
        if ($this->getFlag('zalo/enabled')) {
            $number = $this->digits((string)$this->getValue('zalo/number'));
            if ($number !== '') {
                $channels[] = $this->channel('zalo', (string)__('Zalo'), 'https://zalo.me/' . $number, '_blank');
            }
        }

        // Facebook Messenger
        if ($this->getFlag('messenger/enabled')) {
            $username = $this->handle((string)$this->getValue('messenger/username'));
            if ($username !== '') {
                $channels[] = $this->channel('messenger', (string)__('Messenger'), 'https://m.me/' . rawurlencode($username), '_blank');
            }
        }

        // Telegram
        if ($this->getFlag('telegram/enabled')) {
            $username = $this->handle((string)$this->getValue('telegram/username'));
            if ($username !== '') {
                $channels[] = $this->channel('telegram', (string)__('Telegram'), 'https://t.me/' . rawurlencode($username), '_blank');
            }
        }

        // Viber
        if ($this->getFlag('viber/enabled')) {
            $number = $this->digits((string)$this->getValue('viber/number'));
            if ($number !== '') {
                $channels[] = $this->channel('viber', (string)__('Viber'), 'viber://chat?number=%2B' . $number, '_self');
            }
        }

        // LINE
        if ($this->getFlag('line/enabled')) {
            $id = trim((string)$this->getValue('line/id'));
            if ($id !== '') {
                $channels[] = $this->channel('line', (string)__('LINE'), 'https://line.me/ti/p/' . rawurlencode($id), '_blank');
            }
        }

        // Skype
        if ($this->getFlag('skype/enabled')) {
            $username = trim((string)$this->getValue('skype/username'));
            if ($username !== '') {
                $channels[] = $this->channel('skype', (string)__('Skype'), 'skype:' . rawurlencode($username) . '?chat', '_self');
            }
        }

        // Instagram
        if ($this->getFlag('instagram/enabled')) {
            $username = $this->handle((string)$this->getValue('instagram/username'));
            if ($username !== '') {
                $channels[] = $this->channel('instagram', (string)__('Instagram'), 'https://instagram.com/' . rawurlencode($username), '_blank');
            }
        }

        // Phone call
        if ($this->getFlag('phone/enabled')) {
            $tel = $this->telNumber((string)$this->getValue('phone/number'));
            if ($tel !== '') {
                $channels[] = $this->channel('phone', (string)__('Call us'), 'tel:' . $tel, '_self');
            }
        }

        // SMS
        if ($this->getFlag('sms/enabled')) {
            $tel = $this->telNumber((string)$this->getValue('sms/number'));
            if ($tel !== '') {
                $channels[] = $this->channel('sms', (string)__('SMS'), 'sms:' . $tel, '_self');
            }
        }

        // Email
        if ($this->getFlag('email/enabled')) {
            $address = trim((string)$this->getValue('email/address'));
            if ($address !== '' && filter_var($address, FILTER_VALIDATE_EMAIL)) {
                $channels[] = $this->channel('email', (string)__('Email'), 'mailto:' . $address, '_self');
            }
        }

        return $channels;
    }

    /**
     * Assemble a single channel entry.
     *
     * @return array{code:string,label:string,url:string,target:string,svg:string}
     */
    private function channel(string $code, string $label, string $url, string $target): array
    {
        return [
            'code' => $code,
            'label' => $label,
            'url' => $url,
            'target' => $target,
            'svg' => $this->getIcon($code),
        ];
    }

    /**
     * Inline SVG icon markup for a channel. Static, trusted markup.
     */
    private function getIcon(string $code): string
    {
        $icons = [
            'whatsapp' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M17.5 14.4c-.3-.2-1.7-.8-2-.9-.3-.1-.5-.2-.7.2-.2.3-.7.9-.9 1.1-.2.2-.3.2-.6.1-1.7-.9-2.9-1.6-4-3.6-.3-.5.3-.5.8-1.5.1-.2 0-.3 0-.5 0-.2-.7-1.6-.9-2.2-.2-.6-.5-.5-.7-.5h-.6c-.2 0-.5.1-.8.4-.3.3-1 1-1 2.5s1.1 2.9 1.2 3.1c.2.2 2.1 3.3 5.1 4.6 2 .8 2.4.7 2.8.6.5 0 1.7-.7 1.9-1.3.2-.7.2-1.2.2-1.3-.1-.2-.3-.3-.6-.4zM12 2a10 10 0 00-8.6 15l-1.3 4.6 4.8-1.3A10 10 0 1012 2z"/></svg>',
            'zalo' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 3h14a2 2 0 012 2v11a2 2 0 01-2 2h-6l-5 4v-4H5a2 2 0 01-2-2V5a2 2 0 012-2zm2.5 6.2v1.1h2l-2.2 2.9v1h3.7v-1.1H10l2.2-2.9v-1H7.5zm6.6-.1c-1 0-1.8.8-1.8 1.9s.8 1.9 1.8 1.9c.4 0 .8-.1 1-.4v.3h1V9.2h-1v.3c-.2-.3-.6-.4-1-.4zm3.3-.6v4.6h1V8.5h-1zm-3.1 1.5c.5 0 .9.4.9.9s-.4.9-.9.9-.9-.4-.9-.9.4-.9.9-.9z"/></svg>',
            'messenger' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2C6.3 2 2 6.2 2 11.7c0 2.9 1.2 5.4 3.2 7.1.2.1.3.3.3.6l.1 1.8c0 .6.6 1 1.1.7l2-.9c.2-.1.4-.1.6-.1 1 .3 2 .4 3 .4 5.7 0 10-4.2 10-9.7S17.7 2 12 2zm6 7.5l-2.9 4.6c-.5.7-1.5.9-2.2.4l-2.3-1.7c-.2-.2-.5-.2-.7 0l-3.1 2.4c-.4.3-1-.2-.7-.6l2.9-4.6c.5-.7 1.5-.9 2.2-.4l2.3 1.7c.2.2.5.2.7 0l3.1-2.4c.4-.3 1 .2.7.6z"/></svg>',
            'telegram' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M21.9 4.3l-3 15.1c-.2 1-.8 1.2-1.6.8l-4.5-3.3-2.2 2.1c-.2.2-.4.4-.8.4l.3-4.3 7.7-6.9c.3-.3-.1-.4-.5-.2l-9.5 6-4.1-1.3c-.9-.3-.9-.9.2-1.3l16-6.2c.7-.3 1.4.2 1.1 1.3z"/></svg>',
            'viber' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2.5c-2 0-4.6.2-6.4 1.9C4.2 5.7 4 7.3 4 9.2v3.3c0 1.9.2 3.5 1.6 4.8.5.5 1.2.9 2 1.1v2.6c0 .5.6.8 1 .4l2.3-2.3h1.1c2 0 4.6-.2 6.4-1.9 1.4-1.3 1.6-2.9 1.6-4.8V9.2c0-1.9-.2-3.5-1.6-4.8C16.6 2.7 14 2.5 12 2.5zm-.3 2.6c.2 0 .3.1.3.3s-.1.3-.3.3c-2.3.1-3.9 1.7-4 4 0 .2-.2.3-.3.3s-.3-.2-.3-.3c.1-2.6 2-4.6 4.6-4.9zm3 1.1c.2 0 .4.2.6.6l.4.9c.1.2 0 .4-.2.6l-.3.2c-.2.1-.2.3-.1.5.3.6 1 1.3 1.6 1.5.2.1.4 0 .5-.1l.2-.3c.2-.2.4-.2.6-.1l.9.4c.4.2.6.4.6.6 0 .9-.9 1.4-1.6 1.3-1.8-.3-4.2-2.7-4.5-4.5-.1-.7.3-1.5 1.1-1.6zm-2.8.3c.2 0 .3.1.3.3s-.1.3-.3.3c-1.3.1-2.1.9-2.2 2.2 0 .2-.2.3-.3.3s-.3-.1-.3-.3c.1-1.6 1.2-2.9 2.8-3.1zm.2 1.4c1.1.1 1.8.8 1.9 1.9 0 .2-.1.3-.3.3s-.3-.1-.3-.3c-.1-.8-.5-1.2-1.3-1.3-.2 0-.3-.2-.3-.3 0-.2.2-.3.6-.3z"/></svg>',
            'line' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3C6.5 3 2 6.6 2 11c0 4 3.6 7.3 8.4 7.9.3.1.8.2.9.5.1.3.1.7 0 1l-.1.9c0 .3-.2 1 .9.6s5.9-3.5 8-6c1.5-1.6 2-3.3 2-4.9C20 6.6 15.5 3 12 3zM8 13.3H6c-.2 0-.4-.2-.4-.4V9.3c0-.2.2-.4.4-.4s.4.2.4.4v3.2H8c.2 0 .4.2.4.4s-.2.4-.4.4zm1.6-.4c0 .2-.2.4-.4.4s-.4-.2-.4-.4V9.3c0-.2.2-.4.4-.4s.4.2.4.4v3.6zm4.3 0c0 .2-.1.3-.3.4h-.1c-.1 0-.3-.1-.3-.2l-1.8-2.5v2.3c0 .2-.2.4-.4.4s-.4-.2-.4-.4V9.3c0-.2.1-.3.3-.4h.1c.1 0 .2.1.3.2l1.8 2.5V9.3c0-.2.2-.4.4-.4s.4.2.4.4v3.6zm2.9-2.2c.2 0 .4.2.4.4s-.2.4-.4.4h-1v.6h1c.2 0 .4.2.4.4s-.2.4-.4.4h-1.5c-.2 0-.4-.2-.4-.4V9.3c0-.2.2-.4.4-.4h1.5c.2 0 .4.2.4.4s-.2.4-.4.4h-1v.6h1z"/></svg>',
            'skype' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20.7 13.9a10 10 0 00.3-2.4A9.1 9.1 0 0012 2.4c-.8 0-1.6.1-2.3.3a5 5 0 00-6.8 6.6A9.6 9.6 0 003 11.5a9.1 9.1 0 009 9.1c.8 0 1.5-.1 2.2-.3a5 5 0 006.5-6.4zm-8.5 3.3c-2.5 0-4.6-1.1-4.6-2.7 0-.6.4-1 1-1 1.3 0 1.3 1.8 3.6 1.8 1.2 0 1.9-.6 1.9-1.2 0-.9-1-1.1-2.5-1.5-2.1-.5-4.2-1.1-4.2-3.3 0-2.1 2-3.1 4.3-3.1 2.1 0 4.3.8 4.3 2.4 0 .6-.4 1-1.1 1-1.1 0-1.1-1.4-3.1-1.4-1.1 0-1.7.4-1.7 1.1 0 .8 1 1 2.5 1.4 1.9.4 4.2 1 4.2 3.3 0 2.2-1.9 3.5-4.3 3.5z"/></svg>',
            'instagram' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2c2.7 0 3 0 4.1.1 1 .1 1.7.2 2.3.5.6.2 1.1.5 1.6 1 .5.5.8 1 1 1.6.2.6.4 1.3.5 2.3.1 1.1.1 1.4.1 4.1s0 3-.1 4.1c-.1 1-.3 1.7-.5 2.3-.2.6-.5 1.1-1 1.6-.5.5-1 .8-1.6 1-.6.2-1.3.4-2.3.5-1.1.1-1.4.1-4.1.1s-3 0-4.1-.1c-1-.1-1.7-.3-2.3-.5-.6-.2-1.1-.5-1.6-1-.5-.5-.8-1-1-1.6-.2-.6-.4-1.3-.5-2.3C2 15 2 14.7 2 12s0-3 .1-4.1c.1-1 .3-1.7.5-2.3.2-.6.5-1.1 1-1.6.5-.5 1-.8 1.6-1 .6-.2 1.3-.4 2.3-.5C9 2 9.3 2 12 2zm0 1.8c-2.7 0-3 0-4 .1-.9 0-1.4.2-1.7.3-.4.2-.7.4-1 .7-.3.3-.5.6-.7 1-.1.3-.3.8-.3 1.7-.1 1-.1 1.3-.1 4s0 3 .1 4c0 .9.2 1.4.3 1.7.2.4.4.7.7 1 .3.3.6.5 1 .7.3.1.8.3 1.7.3 1 .1 1.3.1 4 .1s3 0 4-.1c.9 0 1.4-.2 1.7-.3.4-.2.7-.4 1-.7.3-.3.5-.6.7-1 .1-.3.3-.8.3-1.7.1-1 .1-1.3.1-4s0-3-.1-4c0-.9-.2-1.4-.3-1.7-.2-.4-.4-.7-.7-1-.3-.3-.6-.5-1-.7-.3-.1-.8-.3-1.7-.3-1-.1-1.3-.1-4-.1zm0 3.1a5.1 5.1 0 110 10.2 5.1 5.1 0 010-10.2zm0 1.8a3.3 3.3 0 100 6.6 3.3 3.3 0 000-6.6zm5.3-3.2a1.2 1.2 0 110 2.4 1.2 1.2 0 010-2.4z"/></svg>',
            'phone' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6.6 10.8c1.4 2.8 3.8 5.2 6.6 6.6l2.2-2.2c.3-.3.7-.4 1-.2 1.1.4 2.3.6 3.6.6.6 0 1 .4 1 1V20c0 .6-.4 1-1 1C10.6 21 3 13.4 3 4c0-.6.4-1 1-1h3.4c.6 0 1 .4 1 1 0 1.2.2 2.4.6 3.6.1.4 0 .8-.3 1l-2.1 2.2z"/></svg>',
            'sms' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 4h16a2 2 0 012 2v9a2 2 0 01-2 2H9l-5 4v-4a2 2 0 01-2-2V6a2 2 0 012-2zm3 6a1.2 1.2 0 100 2.4A1.2 1.2 0 007 10zm5 0a1.2 1.2 0 100 2.4A1.2 1.2 0 0012 10zm5 0a1.2 1.2 0 100 2.4A1.2 1.2 0 0017 10z"/></svg>',
            'email' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 4h16a2 2 0 012 2v12a2 2 0 01-2 2H4a2 2 0 01-2-2V6a2 2 0 012-2zm0 2v.4l8 5 8-5V6H4zm16 2.7l-7.5 4.7a1 1 0 01-1 0L4 8.7V18h16V8.7z"/></svg>',
        ];

        return $icons[$code] ?? '';
    }

    /**
     * Keep digits only (for wa.me / zalo.me / viber path segments).
     */
    private function digits(string $value): string
    {
        return preg_replace('/\D+/', '', $value) ?? '';
    }

    /**
     * Normalize a phone number for tel:/sms: links (keep digits and a leading +).
     */
    private function telNumber(string $value): string
    {
        return preg_replace('/[^0-9+]/', '', $value) ?? '';
    }

    /**
     * Normalize a social handle (strip leading slashes and @).
     */
    private function handle(string $value): string
    {
        return ltrim(trim($value), '/@');
    }

    private function getValue(string $path): ?string
    {
        $value = $this->_scopeConfig->getValue(self::XML_PATH . $path, ScopeInterface::SCOPE_STORE);

        return $value === null ? null : (string)$value;
    }

    private function getFlag(string $path): bool
    {
        return $this->_scopeConfig->isSetFlag(self::XML_PATH . $path, ScopeInterface::SCOPE_STORE);
    }
}
