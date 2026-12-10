<?php
/**
 * Magemagic_FloatingContact
 *
 * @author    Magemagic
 * @license   Proprietary
 */
declare(strict_types=1);

namespace Magemagic\FloatingContact\Model\Config\Source;

use Magento\Framework\Data\OptionSourceInterface;

/**
 * Source model for the on-screen position of the floating contact widget.
 */
class Position implements OptionSourceInterface
{
    public const BOTTOM_RIGHT = 'bottom_right';
    public const BOTTOM_LEFT = 'bottom_left';

    /**
     * @inheritDoc
     */
    public function toOptionArray(): array
    {
        return [
            ['value' => self::BOTTOM_RIGHT, 'label' => __('Bottom Right')],
            ['value' => self::BOTTOM_LEFT, 'label' => __('Bottom Left')],
        ];
    }
}
