<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('portfolios', function (Blueprint $table) {

            $table->string('email')->nullable();
            $table->string('location')->nullable();
            $table->string('education')->nullable();
            $table->string('freelance')->nullable();

        });
    }

    public function down(): void
    {
        Schema::table('portfolios', function (Blueprint $table) {

            $table->dropColumn([
                'email',
                'location',
                'education',
                'freelance',
            ]);

        });
    }
};