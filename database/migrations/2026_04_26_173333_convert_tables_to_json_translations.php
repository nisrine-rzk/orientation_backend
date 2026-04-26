<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $tables = [
            'domains' => ['name', 'description'],
            'formations' => ['title', 'description'],
            'courses' => ['title', 'description'],
            'lessons' => ['title', 'content'],
            'quizzes' => ['title', 'description'],
            'orientation_questions' => ['question_text'],
            'orientation_options' => ['option_text'],
            'quiz_questions' => ['question_text'],
            'quiz_answers' => ['answer_text'],
        ];

        // Disable foreign key checks to truncate tables
        Schema::disableForeignKeyConstraints();
        foreach (array_keys($tables) as $table) {
            DB::table($table)->truncate();
        }
        Schema::enableForeignKeyConstraints();

        foreach ($tables as $table => $columns) {
            Schema::table($table, function (Blueprint $table) use ($columns) {
                foreach ($columns as $column) {
                    $table->json($column)->change();
                }
                
                if (Schema::hasColumn($table->getTable(), 'language')) {
                    $table->dropColumn('language');
                }
                if (Schema::hasColumn($table->getTable(), 'translation_group')) {
                    $table->dropColumn('translation_group');
                }
            });
        }
    }

    public function down(): void
    {
        // Reverting JSON to string is tricky and usually not needed in this dev context
    }
};
