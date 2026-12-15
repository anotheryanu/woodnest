<?php

namespace Tests\Support;

use App\Contracts\MidtransGateway;
use Throwable;

/**
 * In-memory Midtrans gateway used by feature tests.
 */
class FakeMidtransGateway implements MidtransGateway
{
    /** @var array<string, mixed> */
    public array $lastSnapParams = [];

    /** @var array<string, mixed> */
    public array $statusResponse = [];

    public string $token = 'snap-token-test';

    public ?Throwable $failSnapWith = null;

    public ?Throwable $failStatusWith = null;

    public int $snapCalls = 0;

    public int $statusCalls = 0;

    /** @var list<string> */
    public array $snapOrderIds = [];

    /** @var list<string> */
    public array $statusOrderIds = [];

    /**
     * @param  array<string, mixed>  $params
     * @return array{token: string, redirect_url: string|null}
     */
    public function createSnapTransaction(array $params): array
    {
        $this->snapCalls++;
        $this->lastSnapParams = $params;
        $this->snapOrderIds[] = (string) $params['transaction_details']['order_id'];

        if ($this->failSnapWith instanceof Throwable) {
            throw $this->failSnapWith;
        }

        return [
            'token' => $this->token,
            'redirect_url' => 'https://app.sandbox.midtrans.com/snap/v2/vtweb/'.$this->token,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function fetchTransactionStatus(string $orderId): array
    {
        $this->statusCalls++;
        $this->statusOrderIds[] = $orderId;

        if ($this->failStatusWith instanceof Throwable) {
            throw $this->failStatusWith;
        }

        return $this->statusResponse;
    }
}
