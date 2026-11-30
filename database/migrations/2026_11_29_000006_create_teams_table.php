<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('teams')) {
            Schema::create('teams', function (Blueprint $table) {
                $table->id();
                $table->foreignId('tournament_id')->constrained()->cascadeOnDelete();
                $table->string('name');
                $table->unsignedInteger('seed')->nullable();
                $table->timestamps();
            });

            return;
        }

        Schema::table('teams', function (Blueprint $table) {
            if (! Schema::hasColumn('teams', 'seed')) {
                $table->unsignedInteger('seed')->nullable()->after('name');
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('teams');
    }
};
