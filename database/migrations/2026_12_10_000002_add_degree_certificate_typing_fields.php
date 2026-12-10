<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('degree_clcs', function (Blueprint $table) {
            $table->string('honours_subject')->nullable();
            $table->string('certificate_session_text')->nullable();
            $table->string('examination_text')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('degree_clcs', function (Blueprint $table) {
            $table->dropColumn([
                'honours_subject',
                'certificate_session_text',
                'examination_text',
            ]);
        });
    }
};
