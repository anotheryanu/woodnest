<?php

namespace App\Contracts;

use App\Exceptions\Midtrans\MidtransConfigurationException;
use App\Exceptions\Midtrans\PaymentGatewayException;

/**
 * Thin abstraction over the Midtrans SDK so the payment flow can be
 * exercised in tests without hitting the Midtrans API.
 */
interface MidtransGateway
{
    /**
     * Create (or refresh) a Snap transaction and return its token.
     *
     * @param  array<string, mixed>  $params
     * @return array{token: string, redirect_url: string|null}
     *
     * @throws PaymentGatewayException
     * @throws MidtransConfigurationException
     */
    public function createSnapTransaction(array $params): array;

    /**
     * Fetch the authoritative transaction status from Midtrans.
     *
     * @return array<string, mixed>
     *
     * @throws PaymentGatewayException
     * @throws MidtransConfigurationException
     */
    public function fetchTransactionStatus(string $orderId): array;
}
