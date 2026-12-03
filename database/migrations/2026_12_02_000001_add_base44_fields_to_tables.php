<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tournaments', function (Blueprint $table) {
            if (! Schema::hasColumn('tournaments', 'organizer_id')) {
                $table->unsignedBigInteger('organizer_id')->nullable();
            }
            if (! Schema::hasColumn('tournaments', 'organizer_name')) {
                $table->string('organizer_name')->nullable();
            }
            if (! Schema::hasColumn('tournaments', 'organizer_email')) {
                $table->string('organizer_email')->nullable();
            }
            if (! Schema::hasColumn('tournaments', 'is_spotlight')) {
                $table->boolean('is_spotlight')->default(false);
            }
            if (! Schema::hasColumn('tournaments', 'prize_1')) {
                $table->unsignedBigInteger('prize_1')->nullable();
            }
            if (! Schema::hasColumn('tournaments', 'prize_2')) {
                $table->unsignedBigInteger('prize_2')->nullable();
            }
            if (! Schema::hasColumn('tournaments', 'prize_mvp')) {
                $table->unsignedBigInteger('prize_mvp')->nullable();
            }
            if (! Schema::hasColumn('tournaments', 'commission')) {
                $table->unsignedBigInteger('commission')->nullable();
            }
            if (! Schema::hasColumn('tournaments', 'payout_account_type')) {
                $table->string('payout_account_type')->nullable();
            }
            if (! Schema::hasColumn('tournaments', 'payout_account_number')) {
                $table->string('payout_account_number')->nullable();
            }
            if (! Schema::hasColumn('tournaments', 'brochure_description')) {
                $table->text('brochure_description')->nullable();
            }
            if (! Schema::hasColumn('tournaments', 'design_reference_uri')) {
                $table->string('design_reference_uri')->nullable();
            }
        });

        Schema::table('app_notifications', function (Blueprint $table) {
            if (! Schema::hasColumn('app_notifications', 'audience')) {
                $table->string('audience')->nullable();
            }
            if (! Schema::hasColumn('app_notifications', 'recipient_email')) {
                $table->string('recipient_email')->nullable();
            }
            if (! Schema::hasColumn('app_notifications', 'tournament_id')) {
                $table->unsignedBigInteger('tournament_id')->nullable();
            }
        });

        Schema::table('escrow_transactions', function (Blueprint $table) {
            if (! Schema::hasColumn('escrow_transactions', 'reference')) {
                $table->string('reference')->nullable();
            }
            if (! Schema::hasColumn('escrow_transactions', 'method')) {
                $table->string('method')->nullable();
            }
            if (! Schema::hasColumn('escrow_transactions', 'account_type')) {
                $table->string('account_type')->nullable();
            }
            if (! Schema::hasColumn('escrow_transactions', 'account_number')) {
                $table->string('account_number')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('tournaments', function (Blueprint $table) {
            $table->dropColumn([
                'organizer_id', 'organizer_name', 'organizer_email', 'is_spotlight',
                'prize_1', 'prize_2', 'prize_mvp', 'commission',
                'payout_account_type', 'payout_account_number',
                'brochure_description', 'design_reference_uri',
            ]);
        });

        Schema::table('app_notifications', function (Blueprint $table) {
            $table->dropColumn(['audience', 'recipient_email', 'tournament_id']);
        });

        Schema::table('escrow_transactions', function (Blueprint $table) {
            $table->dropColumn(['reference', 'method', 'account_type', 'account_number']);
        });
    }
};
