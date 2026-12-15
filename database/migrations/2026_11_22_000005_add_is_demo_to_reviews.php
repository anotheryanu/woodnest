<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Adds the demo flag to reviews, archives every review that belongs to an
     * archived demo booking, and recomputes the rating cache from real
     * reviews only. No review is deleted.
     */
    public function up(): void
    {
        Schema::table('reviews', function (Blueprint $table) {
            $table->boolean('is_demo')->default(false)->after('is_published');
        });

        DB::table('reviews')
            ->whereIn('booking_id', DB::table('bookings')->where('is_demo', true)->select('id'))
            ->update(['is_demo' => true]);

        DB::statement(<<<'SQL'
            UPDATE cabins
            SET rating_cache = COALESCE((
                    SELECT ROUND(AVG(reviews.rating), 2)
                    FROM reviews
                    WHERE reviews.cabin_id = cabins.id
                      AND reviews.is_published = 1
                      AND reviews.is_demo = 0
                ), 0),
                reviews_count = (
                    SELECT COUNT(*)
                    FROM reviews
                    WHERE reviews.cabin_id = cabins.id
                      AND reviews.is_published = 1
                      AND reviews.is_demo = 0
                )
        SQL);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('reviews', function (Blueprint $table) {
            $table->dropColumn('is_demo');
        });
    }
};
