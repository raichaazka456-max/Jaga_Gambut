<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $rows = DB::table('scores')->where('max_points', '>', 100)->get();

        foreach ($rows as $row) {
            $normalized = (int) round(($row->points / $row->max_points) * 100);
            DB::table('scores')->where('id', $row->id)->update([
                'points' => max(0, min(100, $normalized)),
                'max_points' => 100,
            ]);
        }
    }

    public function down(): void
    {
        
    }
};
