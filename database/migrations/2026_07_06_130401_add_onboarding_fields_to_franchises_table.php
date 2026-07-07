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
        Schema::table('franchises', function (Blueprint $table) {
            $table->string('whatsapp')->nullable()->after('phone');
            $table->string('photo')->nullable()->after('onboarding_status');
            $table->string('agreement_document')->nullable()->after('photo');
            $table->timestamp('terms_accepted_at')->nullable()->after('agreement_document');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('franchises', function (Blueprint $table) {
            $table->dropColumn(['whatsapp', 'photo', 'agreement_document', 'terms_accepted_at']);
        });
    }
};
