<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('tournaments', 'package')) {
            Schema::table('tournaments', function (Blueprint $table) {
                $table->string('package')->default('reguler')->after('game');
            });
        }

        if (! Schema::hasColumn('tournaments', 'platform_fee')) {
            Schema::table('tournaments', function (Blueprint $table) {
                $table->integer('platform_fee')->default(50000)->after('price');
            });
        }
    }

    public function down(): void
    {
        Schema::table('tournaments', function (Blueprint $table) {
            $table->dropColumn(['package', 'platform_fee']);
        });
    }
};