<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $tables = [
            'domains', 
            'formations', 
            'courses', 
            'lessons', 
            'quizzes', 
            'orientation_questions', 
            'quiz_questions'
        ];

        foreach ($tables as $table) {
            Schema::table($table, function (Blueprint $table) {
                $table->string('translation_group')->nullable()->index();
            });
        }
    }

    public function down(): void
    {
        $tables = [
            'domains', 
            'formations', 
            'courses', 
            'lessons', 
            'quizzes', 
            'orientation_questions', 
            'quiz_questions'
        ];

        foreach ($tables as $table) {
            Schema::table($table, function (Blueprint $table) {
                $table->dropColumn('translation_group');
            });
        }
    }
};
