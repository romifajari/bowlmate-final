<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::rename('complaints', 'feedbacks');

        Schema::table('feedbacks', function (Blueprint $table) {
            $table->string('type', 20)->default('negative')->after('user_id');
        });

        Schema::table('feedbacks', function (Blueprint $table) {
            $table->dropColumn('subject');
        });

        Schema::table('feedbacks', function (Blueprint $table) {
            $table->renameColumn('description', 'content');
        });
    }

    public function down(): void
    {
        Schema::table('feedbacks', function (Blueprint $table) {
            $table->renameColumn('content', 'description');
        });

        Schema::table('feedbacks', function (Blueprint $table) {
            $table->string('subject')->default('Masukan');
        });

        Schema::table('feedbacks', function (Blueprint $table) {
            $table->dropColumn('type');
        });

        Schema::rename('feedbacks', 'complaints');
    }
};
