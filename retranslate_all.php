<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$ai = app(\App\Services\AiService::class);
$languages = ['fr', 'ar', 'en'];

// Helper: given a JSON-decoded field (array or string), find the best source text
function getSourceText($field) {
    if (!$field) return '';
    if (is_string($field)) return $field;
    if (is_array($field)) {
        // Pick the best non-empty value
        foreach (['fr', 'ar', 'en'] as $l) {
            if (!empty($field[$l])) return $field[$l];
        }
    }
    return '';
}

// Helper: detect which language a source text is
function detectLang($text) {
    if (preg_match('/[\x{0600}-\x{06FF}]/u', $text)) return 'ar';
    if (preg_match('/[àâçéèêëîïôùûüæœ]/ui', $text)) return 'fr';
    return 'en';
}

// Helper: translate to all 3 langs
function translateAll($ai, $sourceLang, $sourceText, $languages) {
    $result = [];
    foreach ($languages as $lang) {
        if ($lang === $sourceLang) {
            $result[$lang] = $sourceText;
        } else {
            $result[$lang] = $ai->translateText($sourceText, $lang);
            echo "  [$lang]: {$result[$lang]}\n";
        }
    }
    return $result;
}

echo "=== DOMAINS ===\n";
$domains = \App\Models\Domain::all();
foreach ($domains as $domain) {
    $nameRaw = getSourceText($domain->getAttributes()['name'] ? json_decode($domain->getAttributes()['name'], true) : null);
    $descRaw = getSourceText($domain->getAttributes()['description'] ? json_decode($domain->getAttributes()['description'], true) : null);
    
    if (!$nameRaw) { echo "Skipping domain #{$domain->id}: no name.\n"; continue; }
    
    $sourceLang = detectLang($nameRaw);
    echo "Domain #{$domain->id}: '$nameRaw' (detected: $sourceLang)\n";
    
    $nameTranslations = translateAll($ai, $sourceLang, $nameRaw, $languages);
    $descTranslations = $descRaw ? translateAll($ai, $sourceLang, $descRaw, $languages) : ['fr' => '', 'ar' => '', 'en' => ''];
    
    $domain->update([
        'name' => $nameTranslations,
        'description' => $descTranslations,
    ]);
    echo "  → Domain #{$domain->id} updated.\n\n";
}

echo "=== FORMATIONS ===\n";
$formations = \App\Models\Formation::all();
foreach ($formations as $f) {
    $titleRaw = getSourceText($f->getAttributes()['title'] ? json_decode($f->getAttributes()['title'], true) : null);
    $descRaw = getSourceText($f->getAttributes()['description'] ? json_decode($f->getAttributes()['description'], true) : null);
    
    if (!$titleRaw) { echo "Skipping formation #{$f->id}: no title.\n"; continue; }
    
    $sourceLang = detectLang($titleRaw);
    echo "Formation #{$f->id}: '$titleRaw' (detected: $sourceLang)\n";
    
    $titleTranslations = translateAll($ai, $sourceLang, $titleRaw, $languages);
    $descTranslations = $descRaw ? translateAll($ai, $sourceLang, $descRaw, $languages) : ['fr' => '', 'ar' => '', 'en' => ''];
    
    $f->update([
        'title' => $titleTranslations,
        'description' => $descTranslations,
    ]);
    echo "  → Formation #{$f->id} updated.\n\n";
}

echo "=== COURSES ===\n";
$courses = \App\Models\Course::all();
foreach ($courses as $c) {
    $titleRaw = getSourceText($c->getAttributes()['title'] ? json_decode($c->getAttributes()['title'], true) : null);
    $descRaw = getSourceText($c->getAttributes()['description'] ? json_decode($c->getAttributes()['description'], true) : null);
    
    if (!$titleRaw) { echo "Skipping course #{$c->id}: no title.\n"; continue; }
    
    $sourceLang = detectLang($titleRaw);
    echo "Course #{$c->id}: '$titleRaw' (detected: $sourceLang)\n";
    
    $titleTranslations = translateAll($ai, $sourceLang, $titleRaw, $languages);
    $descTranslations = $descRaw ? translateAll($ai, $sourceLang, $descRaw, $languages) : ['fr' => '', 'ar' => '', 'en' => ''];
    
    $c->update([
        'title' => $titleTranslations,
        'description' => $descTranslations,
    ]);
    echo "  → Course #{$c->id} updated.\n\n";
}

echo "=== LESSONS ===\n";
$lessons = \App\Models\Lesson::all();
foreach ($lessons as $l) {
    $titleRaw = getSourceText($l->getAttributes()['title'] ? json_decode($l->getAttributes()['title'], true) : null);
    $contentRaw = getSourceText($l->getAttributes()['content'] ? json_decode($l->getAttributes()['content'], true) : null);
    
    if (!$titleRaw) { echo "Skipping lesson #{$l->id}: no title.\n"; continue; }
    
    $sourceLang = detectLang($titleRaw);
    echo "Lesson #{$l->id}: '$titleRaw' (detected: $sourceLang)\n";
    
    $titleTranslations = translateAll($ai, $sourceLang, $titleRaw, $languages);
    $contentTranslations = $contentRaw ? translateAll($ai, $sourceLang, $contentRaw, $languages) : ['fr' => '', 'ar' => '', 'en' => ''];
    
    $l->update([
        'title' => $titleTranslations,
        'content' => $contentTranslations,
    ]);
    echo "  → Lesson #{$l->id} updated.\n\n";
}

echo "=== QUIZZES ===\n";
$quizzes = \App\Models\Quiz::all();
foreach ($quizzes as $q) {
    $titleRaw = getSourceText($q->getAttributes()['title'] ? json_decode($q->getAttributes()['title'], true) : null);
    $descRaw = getSourceText($q->getAttributes()['description'] ? json_decode($q->getAttributes()['description'], true) : null);
    
    if (!$titleRaw) { echo "Skipping quiz #{$q->id}: no title.\n"; continue; }
    
    $sourceLang = detectLang($titleRaw);
    echo "Quiz #{$q->id}: '$titleRaw' (detected: $sourceLang)\n";
    
    $titleTranslations = translateAll($ai, $sourceLang, $titleRaw, $languages);
    $descTranslations = $descRaw ? translateAll($ai, $sourceLang, $descRaw, $languages) : ['fr' => '', 'ar' => '', 'en' => ''];
    
    $q->update([
        'title' => $titleTranslations,
        'description' => $descTranslations,
    ]);
    echo "  → Quiz #{$q->id} updated.\n\n";
}

echo "=== QUIZ QUESTIONS ===\n";
$questions = \App\Models\QuizQuestion::all();
foreach ($questions as $q) {
    $textRaw = getSourceText($q->getAttributes()['question_text'] ? json_decode($q->getAttributes()['question_text'], true) : null);
    if (!$textRaw) { echo "Skipping question #{$q->id}: no text.\n"; continue; }
    
    $sourceLang = detectLang($textRaw);
    echo "Question #{$q->id}: '" . mb_substr($textRaw, 0, 40) . "' (detected: $sourceLang)\n";
    
    $textTranslations = translateAll($ai, $sourceLang, $textRaw, $languages);
    $q->update(['question_text' => $textTranslations]);
    echo "  → Question #{$q->id} updated.\n\n";
}

echo "=== QUIZ ANSWERS ===\n";
$answers = \App\Models\QuizAnswer::all();
foreach ($answers as $a) {
    $textRaw = getSourceText($a->getAttributes()['answer_text'] ? json_decode($a->getAttributes()['answer_text'], true) : null);
    if (!$textRaw) { echo "Skipping answer #{$a->id}: no text.\n"; continue; }
    
    $sourceLang = detectLang($textRaw);
    echo "Answer #{$a->id}: '$textRaw' (detected: $sourceLang)\n";
    
    $textTranslations = translateAll($ai, $sourceLang, $textRaw, $languages);
    $a->update(['answer_text' => $textTranslations]);
    echo "  → Answer #{$a->id} updated.\n\n";
}

echo "\n=== ORIENTATION QUESTIONS ===\n";
$oqs = \App\Models\OrientationQuestion::all();
foreach ($oqs as $q) {
    $textRaw = getSourceText($q->getAttributes()['question_text'] ? json_decode($q->getAttributes()['question_text'], true) : null);
    if (!$textRaw) { echo "Skipping OQ #{$q->id}: no text.\n"; continue; }
    
    $sourceLang = detectLang($textRaw);
    echo "OQ #{$q->id}: '" . mb_substr($textRaw, 0, 40) . "' (detected: $sourceLang)\n";
    
    $textTranslations = translateAll($ai, $sourceLang, $textRaw, $languages);
    $q->update(['question_text' => $textTranslations]);
    echo "  → OQ #{$q->id} updated.\n\n";
}

echo "\n=== ORIENTATION OPTIONS ===\n";
$opts = \App\Models\OrientationOption::all();
foreach ($opts as $o) {
    $textRaw = getSourceText($o->getAttributes()['option_text'] ? json_decode($o->getAttributes()['option_text'], true) : null);
    if (!$textRaw) { echo "Skipping option #{$o->id}: no text.\n"; continue; }
    
    $sourceLang = detectLang($textRaw);
    echo "Option #{$o->id}: '$textRaw' (detected: $sourceLang)\n";
    
    $textTranslations = translateAll($ai, $sourceLang, $textRaw, $languages);
    $o->update(['option_text' => $textTranslations]);
    echo "  → Option #{$o->id} updated.\n\n";
}

echo "\n✅ Terminé! Toutes les données ont été re-traduites.\n";
