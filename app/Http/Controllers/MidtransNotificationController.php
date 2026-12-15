<?php

namespace App\Http\Controllers;

use App\Exceptions\Midtrans\AmountMismatchException;
use App\Exceptions\Midtrans\CurrencyMismatchException;
use App\Exceptions\Midtrans\InvalidPayloadException;
use App\Exceptions\Midtrans\InvalidSignatureException;
use App\Exceptions\Midtrans\MerchantMismatchException;
use App\Exceptions\Midtrans\MidtransConfigurationException;
use App\Exceptions\Midtrans\UnknownOrderException;
use App\Services\Midtrans\MidtransNotificationHandler;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class MidtransNotificationController extends Controller
{
    public function __construct(private readonly MidtransNotificationHandler $handler) {}

    /**
     * Handle the Midtrans HTTP notification (webhook).
     */
    public function __invoke(Request $request): JsonResponse
    {
        /** @var array<string, mixed> $payload */
        $payload = $request->all();

        try {
            $attempt = $this->handler->handleWebhook($payload);
        } catch (InvalidPayloadException $exception) {
            Log::warning('Rejected Midtrans notification: malformed payload', [
                'message' => $exception->getMessage(),
            ]);

            return response()->json(['message' => 'Malformed payload.'], 422);
        } catch (InvalidSignatureException $exception) {
            Log::warning('Rejected Midtrans notification: invalid signature', [
                'order_id' => $payload['order_id'] ?? null,
            ]);

            return response()->json(['message' => 'Invalid signature.'], 403);
        } catch (MerchantMismatchException $exception) {
            Log::warning('Rejected Midtrans notification: merchant mismatch', [
                'order_id' => $payload['order_id'] ?? null,
            ]);

            return response()->json(['message' => 'Merchant mismatch.'], 403);
        } catch (CurrencyMismatchException $exception) {
            Log::warning('Rejected Midtrans notification: unsupported currency', [
                'order_id' => $payload['order_id'] ?? null,
                'currency' => $payload['currency'] ?? null,
            ]);

            return response()->json(['message' => 'Unsupported currency.'], 422);
        } catch (UnknownOrderException $exception) {
            Log::warning('Rejected Midtrans notification: unknown order', [
                'order_id' => $payload['order_id'] ?? null,
            ]);

            return response()->json(['message' => 'Unknown order.'], 404);
        } catch (AmountMismatchException $exception) {
            Log::warning('Rejected Midtrans notification: amount mismatch', [
                'order_id' => $payload['order_id'] ?? null,
                'gross_amount' => $payload['gross_amount'] ?? null,
            ]);

            return response()->json(['message' => 'Amount mismatch.'], 422);
        } catch (MidtransConfigurationException $exception) {
            Log::error('Midtrans notification rejected: configuration missing', [
                'message' => $exception->getMessage(),
            ]);

            return response()->json(['message' => 'Payment provider is not configured.'], 503);
        }

        return response()->json([
            'message' => 'Notification processed.',
            'order_id' => $attempt->order_id,
            'status' => $attempt->status,
        ]);
    }
}
