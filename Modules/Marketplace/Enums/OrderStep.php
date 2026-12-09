<?php

namespace Modules\Marketplace\Enums;

/**
 * The simple steps buyers and sellers see: Paid -> In progress -> Delivered -> Completed, or Cancelled.
 * Every stored order status shows as one of them.
 */
enum OrderStep: string
{
    case PAID = 'paid';
    case WORKING = 'working';
    case DELIVERED = 'delivered';
    case COMPLETED = 'completed';
    case CANCELLED = 'cancelled';

    private const OF_STATUS = [
        'draft' => 'paid', 'pending_payment' => 'paid', 'pending_requirements' => 'paid', 'pending' => 'paid',
        'processing' => 'working', 'in_progress' => 'working', 'active' => 'working', 'need_more_information' => 'working',
        'extension_requested' => 'working', 'revision' => 'working', 'disputed' => 'working', 'cancellation_requested' => 'working',
        'delivered' => 'delivered', 'completed' => 'completed', 'auto_completed' => 'completed',
        'cancelled' => 'cancelled', 'refunded' => 'cancelled',
    ];

    /** The four steps in order (Cancelled is not one of them). */
    public const PROGRESS = [self::PAID, self::WORKING, self::DELIVERED, self::COMPLETED];

    public static function of(ServiceOrderStatus|string|null $status): self
    {
        $value = $status instanceof ServiceOrderStatus ? $status->value : (string) $status;

        return self::from(self::OF_STATUS[$value] ?? self::WORKING->value);
    }

    /** The seller still has work to do on it. */
    public function sellerMustAct(): bool
    {
        return $this === self::PAID || $this === self::WORKING;
    }

    public function label(): string
    {
        return $this === self::CANCELLED ? __('marketplace_order.cancelled') : __('marketplace_order.steps.'.$this->value);
    }
}
