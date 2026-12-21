<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        $table = DB::connection()->getQueryGrammar()->wrapTable('subusers');

        // Run with membership writes paused until the unique index is in place.
        // Retain the earliest membership and its permissions. Never combine grants.
        DB::statement("DELETE newer FROM {$table} AS newer
            INNER JOIN {$table} AS older ON older.user_id = newer.user_id
                AND older.server_id = newer.server_id AND older.id < newer.id");

        Schema::table('subusers', function (Blueprint $table) {
            $table->unique(['user_id', 'server_id'], 'subusers_user_id_server_id_unique');
        });
    }

    public function down(): void
    {
        // InnoDB may have removed the implicit index used by the user_id foreign key.
        $hasUserIndex = collect(Schema::getIndexes('subusers'))->contains(
            fn (array $index) => $index['name'] !== 'subusers_user_id_server_id_unique' && $index['columns'][0] === 'user_id'
        );

        Schema::table('subusers', function (Blueprint $table) use ($hasUserIndex) {
            if (!$hasUserIndex) {
                $table->index('user_id');
            }

            $table->dropUnique('subusers_user_id_server_id_unique');
        });
    }
};
