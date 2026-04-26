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
        $tables = [
            'domains',
            'orientation_questions',
            'orientation_options',
            'courses',
            'lessons',
            'quizzes',
            'quiz_questions',
            'quiz_answers'
        ];

        foreach ($tables as $tableName) {
            if (Schema::hasTable($tableName)) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->enum('language', ['fr', 'ar', 'en'])->default('fr')->after('id');
                });
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $tables = [
            'domains',
            'orientation_questions',
            'orientation_options',
            'courses',
            'lessons',
            'quizzes',
            'quiz_questions',
            'quiz_answers'
        ];

        foreach ($tables as $tableName) {
            if (Schema::hasTable($tableName)) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->dropColumn('language');
                });
            }
        }
    }
};
