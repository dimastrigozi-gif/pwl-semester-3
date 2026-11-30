<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tournaments', function (Blueprint $table) {
            $table->integer('pool_prize')->nullable()->after('price');
            $table->string('payment_method')->nullable()->after('start_date');
            $table->string('payment_account')->nullable()->after('payment_method');
        });
    }

    public function down(): void
    {
        Schema::table('tournaments', function (Blueprint $table) {
            $table->dropColumn(['pool_prize', 'payment_method', 'payment_account']);
        });
    }
};
