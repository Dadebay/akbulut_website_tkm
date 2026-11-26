<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('survey_questions', function (Blueprint $table) {
            $table->foreignId('survey_campaign_id')->nullable()->after('id')->constrained()->nullOnDelete();
        });

        $defaultCampaignId = DB::table('survey_campaigns')->where('name', 'Anket 1')->value('id');

        if ($defaultCampaignId) {
            DB::table('survey_questions')
                ->whereNull('survey_campaign_id')
                ->update(['survey_campaign_id' => $defaultCampaignId]);
        }
    }

    public function down(): void
    {
        Schema::table('survey_questions', function (Blueprint $table) {
            $table->dropConstrainedForeignId('survey_campaign_id');
        });
    }
};
