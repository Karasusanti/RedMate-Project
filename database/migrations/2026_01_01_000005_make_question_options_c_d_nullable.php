<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ms_questions', function (Blueprint $table) {
            $table->text('option_c')->nullable()->change();
            $table->text('option_d')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('ms_questions', function (Blueprint $table) {
            $table->text('option_c')->nullable(false)->change();
            $table->text('option_d')->nullable(false)->change();
        });
    }
};
