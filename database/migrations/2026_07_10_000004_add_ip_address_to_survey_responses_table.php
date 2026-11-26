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
        // Ulanylan enjamdan diñe 1 gezek jogap alynmagyny üpjün etmek üçin
        // (jogaplaryñ mazmuny yene-de hic kim bilen baglanyshdyrylmayar, diñe
        // gaýtadan iberilmegin öñüni almak üçin ulanylýar).
        Schema::table('survey_responses', function (Blueprint $table) {
            $table->string('ip_address', 45)->nullable()->index()->after('id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('survey_responses', function (Blueprint $table) {
            $table->dropColumn('ip_address');
        });
    }
};
