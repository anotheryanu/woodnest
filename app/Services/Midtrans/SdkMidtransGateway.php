<?php

namespace App\Services\Midtrans;

use App\Contracts\MidtransGateway;
use App\Exceptions\Midtrans\PaymentGatewayException;
use Midtrans\Snap;
use Midtrans\Transaction;
use Throwable;

/**
 * Real implementation backed by the official midtrans/midtrans-php SDK.
 */
class SdkMidtransGateway implements MidtransGateway
{
    /**
     * @param  array<string, mixed>  $params
     * @return array{token: string, redirect_url: string|null}
     */
    public function createSnapTransaction(array $params): array
    {
        MidtransConfigurator::apply();

        try {
            $response = Snap::createTransaction($params);
        } catch (Throwable $exception) {
            throw new PaymentGatewayException(
                'Unable to create a Midtrans Snap transaction: '.$exception->getMessage(),
                previous: $exception
            );
        }

        /** @var array<string, mixed>|null $payload */
        $payload = json_decode((string) json_encode($response), true);

        $token = $payload['token'] ?? null;
        $redirectUrl = $payload['redirect_url'] ?? null;

        if (! is_string($token) || $token === '') {
            throw new PaymentGatewayException('Midtrans did not return a Snap token.');
        }

        return [
            'token' => $token,
            'redirect_url' => is_string($redirectUrl) ? $redirectUrl : null,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function fetchTransactionStatus(string $orderId): array
    {
        MidtransConfigurator::apply();

        try {
            $response = Transaction::status($orderId);
        } catch (Throwable $exception) {
            throw new PaymentGatewayException(
                'Unable to fetch the Midtrans transaction status: '.$exception->getMessage(),
                previous: $exception
            );
        }

        /** @var array<string, mixed>|null $payload */
        $payload = json_decode((string) json_encode($response), true);

        if (! is_array($payload)) {
            throw new PaymentGatewayException('Midtrans returned an unexpected status payload.');
        }

        return $payload;
    }
}
