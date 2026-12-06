<?php

namespace Modules\SoftwareStore\Services;

use Modules\SoftwareStore\Models\SoftwareProduct;

/**
 * The deposit that books a PRO system's live demo. It is a hidden store product (never listed), so it is paid
 * through the normal order and Kashier flow and reaches the owner like any other paid order.
 */
class ProDeposit
{
    public static function slug(string $system): string
    {
        return "pro-{$system}-deposit";
    }

    /** The deposit product of a PRO system, made on first use and kept at the amount in config/pro_systems.php. */
    public static function product(string $system): SoftwareProduct
    {
        $config = config("pro_systems.{$system}");
        $product = SoftwareProduct::firstOrNew(['slug' => self::slug($system)]);
        $product->forceFill([
            'name_ar' => trans($config['lang'].'.deposit_name', [], 'ar'),
            'name_en' => trans($config['lang'].'.deposit_name', [], 'en'),
            'price' => $config['deposit'],
            'currency' => 'EGP',
            'is_active' => false,
        ]);
        if ($product->isDirty()) {
            $product->save();
        }

        return $product;
    }

    public static function isDeposit(SoftwareProduct $product): bool
    {
        return preg_match('/^pro-([a-z0-9-]+)-deposit$/', (string) $product->slug, $match) === 1
            && is_array(config("pro_systems.{$match[1]}"));
    }
}
