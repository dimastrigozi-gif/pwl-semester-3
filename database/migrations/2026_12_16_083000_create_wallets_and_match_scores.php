<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('wallets')) {
            Schema::create('wallets', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->string('provider')->default('ewallet');
                $table->string('account_number');
                $table->string('holder_name')->nullable();
                $table->string('status')->default('pending');
                $table->timestamp('verified_at')->nullable();
                $table->timestamps();
            });
        }

        Schema::table('tournament_matches', function (Blueprint $table) {
            if (!Schema::hasColumn('tournament_matches', 'team1_score')) {
                $table->unsignedTinyInteger('team1_score')->nullable()->after('team2_id');
            }
            if (!Schema::hasColumn('tournament_matches', 'team2_score')) {
                $table->unsignedTinyInteger('team2_score')->nullable()->after('team1_score');
            }
        });
    }

    public function down(): void
    {
        Schema::table('tournament_matches', function (Blueprint $table) {
            $columns = array_values(array_filter(
                ['team1_score', 'team2_score'],
                fn ($column) => Schema::hasColumn('tournament_matches', $column)
            ));
            if ($columns) {
                $table->dropColumn($columns);
            }
        });

        Schema::dropIfExists('wallets');
    }
};
