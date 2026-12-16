<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('teams', function (Blueprint $table) {
            if (!Schema::hasColumn('teams', 'captain_name')) {
                $table->string('captain_name')->nullable()->after('name');
            }
            if (!Schema::hasColumn('teams', 'captain_game_id')) {
                $table->string('captain_game_id')->nullable()->after('captain_name');
            }
            if (!Schema::hasColumn('teams', 'members')) {
                $table->text('members')->nullable()->after('captain_game_id');
            }
            if (!Schema::hasColumn('teams', 'status')) {
                $table->string('status')->default('active')->after('members');
            }
        });
    }

    public function down(): void
    {
        Schema::table('teams', function (Blueprint $table) {
            $cols = array_values(array_filter(['captain_name','captain_game_id','members','status'], fn($c)=>Schema::hasColumn('teams',$c)));
            if ($cols) $table->dropColumn($cols);
        });
    }
};
