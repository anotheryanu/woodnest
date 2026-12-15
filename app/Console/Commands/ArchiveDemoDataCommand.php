<?php

namespace App\Console\Commands;

use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/**
 * Flags the seeded demo bookings (and their payments) as archived demo data.
 *
 * The rows are never deleted and no amount is rewritten; only the is_demo
 * flag is set, which hides them from guest-facing history and payment flows.
 */
class ArchiveDemoDataCommand extends Command
{
    protected $signature = 'woodnest:archive-demo-data {--dry-run : Report what would be flagged without writing anything}';

    protected $description = 'Mark seeded demo bookings and payments as archived demo data';

    public function handle(): int
    {
        $dryRun = (bool) $this->option('dry-run');

        $bookings = Booking::query()
            ->where('is_demo', false)
            ->where('status', Booking::STATUS_COMPLETED)
            ->whereHas('payment', function ($query) {
                $query->where('status', Payment::STATUS_PAID)
                    ->whereNull('transaction_id');
            })
            ->with(['payment', 'cabin'])
            ->orderBy('id')
            ->get();

        if ($bookings->isEmpty()) {
            $this->info('No demo bookings to archive.');

            return self::SUCCESS;
        }

        $this->table(
            ['ID', 'Booking', 'Cabin', 'Total', 'Payment'],
            $bookings->map(fn (Booking $booking) => [
                $booking->id,
                $booking->booking_code,
                (string) ($booking->cabin()->withTrashed()->value('name') ?? '—'),
                number_format((int) $booking->total_amount, 0, ',', '.'),
                (string) ($booking->payment()->value('payment_reference') ?? '—'),
            ])->all()
        );

        if ($dryRun) {
            $this->warn("Dry run: {$bookings->count()} booking(s) would be flagged as demo. Nothing was written.");

            return self::SUCCESS;
        }

        $flagged = DB::transaction(function () use ($bookings): int {
            $count = 0;

            foreach ($bookings as $booking) {
                $booking->forceFill(['is_demo' => true])->save();

                $booking->payment()
                    ->where('is_demo', false)
                    ->update(['is_demo' => true]);

                $count++;
            }

            return $count;
        });

        $this->info("Archived {$flagged} demo booking(s) and their payments. No rows were deleted and no amount was changed.");

        return self::SUCCESS;
    }
}
