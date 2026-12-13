<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('registrations', function (Blueprint $table) {
            if (! Schema::hasColumn('registrations', 'payment_type')) {
                $table->string('payment_type')->nullable()->after('whatsapp');
            }
            if (! Schema::hasColumn('registrations', 'account_detail')) {
                $table->string('account_detail')->nullable()->after('payment_type');
            }
        });
    }

    public function down(): void
    {
        Schema::table('registrations', function (Blueprint $table) {
            $columns = array_values(array_filter(['payment_type', 'account_detail'], fn ($col) => Schema::hasColumn('registrations', $col)));
            if (! empty($columns)) {
                $table->dropColumn($columns);
            }
        });
    }
};
