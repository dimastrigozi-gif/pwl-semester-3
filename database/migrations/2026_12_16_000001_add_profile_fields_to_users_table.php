<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'phone')) {
                $table->string('phone')->nullable()->after('email');
            }
            if (!Schema::hasColumn('users', 'game_id')) {
                $table->string('game_id')->nullable()->after('phone');
            }
            if (!Schema::hasColumn('users', 'nickname')) {
                $table->string('nickname')->nullable()->after('game_id');
            }
            if (!Schema::hasColumn('users', 'position')) {
                $table->string('position')->nullable()->after('nickname');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $cols = array_values(array_filter(['phone','game_id','nickname','position'], fn($c)=>Schema::hasColumn('users',$c)));
            if ($cols) $table->dropColumn($cols);
        });
    }
};
