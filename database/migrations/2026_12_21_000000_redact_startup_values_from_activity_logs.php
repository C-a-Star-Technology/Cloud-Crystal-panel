<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        DB::table('activity_logs')
            ->where('event', 'server:startup.edit')
            ->whereRaw("JSON_CONTAINS_PATH(properties, 'one', '$.old', '$.new')")
            ->update(['properties' => DB::raw("JSON_REMOVE(properties, '$.old', '$.new')")]);
    }

    public function down(): void
    {
        // Deleted credential values cannot be restored.
    }
};
