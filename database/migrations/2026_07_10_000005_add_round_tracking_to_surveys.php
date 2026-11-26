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
        Schema::table('survey_responses', function (Blueprint $table) {
            $table->unsignedInteger('round')->default(1)->after('ip_address');
        });

        // Bir hatarlyk sazlama tablosy: häzirki tapgyr belgisini saklaýar.
        // "Täze tapgyr başlat" basylanda diňe şu san 1 artýar -- könenäme
        // jogaplar pozulmaýar, diňe indiki jogaplar täze tapgyra degişli bolýar.
        Schema::create('survey_settings', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('current_round')->default(1);
            $table->timestamps();
        });

        \DB::table('survey_settings')->insert(['current_round' => 1]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('survey_responses', function (Blueprint $table) {
            $table->dropColumn('round');
        });

        Schema::dropIfExists('survey_settings');
    }
};
