<?php

namespace App\Services\Midtrans;

use App\Exceptions\Midtrans\MidtransConfigurationException;
use Midtrans\Config as SdkConfig;

/**
 * Applies the Midtrans SDK configuration from config/services.php.
 *
 * Payment is refused unless every credential required for a safe
 * transaction is present, and production credentials are refused outside a
 * production environment.
 */
class MidtransConfigurator
{
    /**
     * Validate the credentials needed to talk to Midtrans.
     *
     * @throws MidtransConfigurationException
     */
    public static function assertReady(): void
    {
        if (trim((string) config('services.midtrans.server_key')) === '') {
            throw new MidtransConfigurationException('MIDTRANS_SERVER_KEY is not configured.');
        }

        if (trim((string) config('services.midtrans.merchant_id')) === '') {
            throw new MidtransConfigurationException(
                'MIDTRANS_MERCHANT_ID is not configured. Merchant validation is mandatory, so payments are disabled.'
            );
        }

        $isProduction = (bool) config('services.midtrans.is_production');

        if ($isProduction && ! app()->isProduction()) {
            throw new MidtransConfigurationException(
                'MIDTRANS_IS_PRODUCTION is enabled but the application is not running in production. Only sandbox is allowed here.'
            );
        }
    }

    /**
     * Push the configuration into the official SDK.
     *
     * @throws MidtransConfigurationException
     */
    public static function apply(): void
    {
        self::assertReady();

        SdkConfig::$serverKey = trim((string) config('services.midtrans.server_key'));
        SdkConfig::$isProduction = (bool) config('services.midtrans.is_production');
        SdkConfig::$isSanitized = true;
        SdkConfig::$is3ds = true;
    }

    /**
     * Base URL of Snap.js for the active environment.
     */
    public static function snapScriptUrl(): string
    {
        return (bool) config('services.midtrans.is_production')
            ? 'https://app.midtrans.com/snap/snap.js'
            : 'https://app.sandbox.midtrans.com/snap/snap.js';
    }
}
