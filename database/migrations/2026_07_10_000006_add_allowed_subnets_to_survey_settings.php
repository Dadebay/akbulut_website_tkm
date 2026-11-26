<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('survey_settings', function (Blueprint $table) {
            $table->string('allowed_subnets', 500)->nullable()->after('current_round');
        });

        // Häzirki .env sazlamasyny (bar bolsa) başlangyç bahasy hökmünde göçürýäris,
        // şeýlelik bilen admin panelinde üýtgedip başlansa öňki rugsat bozulmaýar.
        \DB::table('survey_settings')->update([
            'allowed_subnets' => config('survey.allowed_subnets', '172.16.14.0/24'),
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('survey_settings', function (Blueprint $table) {
            $table->dropColumn('allowed_subnets');
        });
    }
};
