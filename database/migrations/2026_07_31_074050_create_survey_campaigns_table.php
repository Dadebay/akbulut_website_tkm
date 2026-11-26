<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('survey_campaigns', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->boolean('is_active')->default(false);
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('ends_at')->nullable();
            $table->unsignedInteger('participant_limit')->nullable();
            $table->timestamps();
        });

        // Bar bolan soraglar üçin başlangyç kampaniýa -- passiw döredilýär,
        // admin "aktiw" edýänçä hiç kime görünmez.
        DB::table('survey_campaigns')->insert([
            'name' => 'Anket 1',
            'is_active' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('survey_campaigns');
    }
};
