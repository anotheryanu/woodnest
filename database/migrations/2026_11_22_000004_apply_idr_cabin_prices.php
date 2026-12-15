<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Apply the approved IDR prices to the seven catalogue cabins.
     *
     * Only the price columns of existing cabins are touched: no booking, no
     * payment and no demo/archived record is modified.
     */
    public function up(): void
    {
        $prices = [
            'whispering-pines-a-frame' => ['price' => 1_850_000, 'cleaning' => 250_000],
            'the-nordic-glass-loft' => ['price' => 2_250_000, 'cleaning' => 300_000],
            'pine-ridge-sanctuary' => ['price' => 2_600_000, 'cleaning' => 350_000],
            'misty-ridge-modern-chalet' => ['price' => 2_900_000, 'cleaning' => 400_000],
            'lakeside-cedar-haven' => ['price' => 3_400_000, 'cleaning' => 450_000],
            'cascade-redwood-hideaway' => ['price' => 3_950_000, 'cleaning' => 500_000],
            'highland-stone-castle-lodge' => ['price' => 4_700_000, 'cleaning' => 600_000],
        ];

        foreach ($prices as $slug => $values) {
            DB::table('cabins')
                ->where('slug', $slug)
                ->update([
                    'price_per_night' => $values['price'],
                    'cleaning_fee' => $values['cleaning'],
                    'updated_at' => now(),
                ]);
        }
    }

    /**
     * Reverse the migrations.
     *
     * The previous USD amounts are intentionally not restored: rewriting
     * prices back and forth would misrepresent what guests were quoted.
     */
    public function down(): void
    {
        //
    }
};
