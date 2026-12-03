<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tournaments', function (Blueprint $table) {
            if (! Schema::hasColumn('tournaments', 'description')) {
                $table->text('description')->nullable()->after('title');
            }
            if (! Schema::hasColumn('tournaments', 'game_mode')) {
                $table->string('game_mode')->nullable()->after('game');
            }
            if (! Schema::hasColumn('tournaments', 'bracket_format')) {
                $table->string('bracket_format')->nullable()->after('game_mode');
            }
            if (! Schema::hasColumn('tournaments', 'bracket_generated_at')) {
                $table->timestamp('bracket_generated_at')->nullable()->after('verified_at');
            }
            if (! Schema::hasColumn('tournaments', 'custom_banner_description')) {
                $table->text('custom_banner_description')->nullable()->after('description');
            }
            if (! Schema::hasColumn('tournaments', 'custom_banner_reference')) {
                $table->string('custom_banner_reference')->nullable()->after('custom_banner_description');
            }
        });
    }

    public function down(): void
    {
        Schema::table('tournaments', function (Blueprint $table) {
            $table->dropColumn(['description', 'game_mode', 'bracket_format', 'bracket_generated_at', 'custom_banner_description', 'custom_banner_reference']);
        });
    }
};
