<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Domain;
use App\Models\OrientationQuestion;
use App\Models\OrientationOption;
use App\Models\Formation;
use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Support\Facades\Schema;

class OrientationSeeder extends Seeder
{
    public function run(): void
    {
        // Disable foreign key checks for truncation
        Schema::disableForeignKeyConstraints();
        Domain::truncate();
        OrientationQuestion::truncate();
        OrientationOption::truncate();
        Formation::truncate();
        Course::truncate();
        Lesson::truncate();
        Schema::enableForeignKeyConstraints();

        // 1. Create Domains
        $domains = [
            // French
            ['name' => 'Technologies & Digital', 'description' => 'Programmation, IA, réseaux et solutions numériques.', 'icon' => 'zap', 'language' => 'fr'],
            ['name' => 'Santé & Social', 'description' => 'Médecine, soins, psychologie et aide à la personne.', 'icon' => 'heart', 'language' => 'fr'],
            ['name' => 'Arts & Design', 'description' => 'Création visuelle, architecture et expression artistique.', 'icon' => 'palette', 'language' => 'fr'],
            ['name' => 'Commerce & Management', 'description' => 'Stratégie, marketing, vente et entrepreneuriat.', 'icon' => 'briefcase', 'language' => 'fr'],
            ['name' => 'Ingénierie & Industrie', 'description' => 'Mécanique, construction et systèmes complexes.', 'icon' => 'settings', 'language' => 'fr'],
            ['name' => 'Sciences Humaines & Droit', 'description' => 'Analyse sociale, justice et comportement humain.', 'icon' => 'book', 'language' => 'fr'],
            // Arabic
            ['name' => 'التكنولوجيا والرقمنة', 'description' => 'البرمجة، الذكاء الاصطناعي، الشبكات والحلول الرقمية.', 'icon' => 'zap', 'language' => 'ar'],
            ['name' => 'الصحة والعمل الاجتماعي', 'description' => 'الطب، الرعاية، علم النفس والمساعدة الاجتماعية.', 'icon' => 'heart', 'language' => 'ar'],
            ['name' => 'الفنون والتصميم', 'description' => 'الإبداع البصري، الهندسة المعمارية والتعبير الفني.', 'icon' => 'palette', 'language' => 'ar'],
            ['name' => 'التجارة والإدارة', 'description' => 'الاستراتيجية، التسويق، المبيعات وريادة الأعمال.', 'icon' => 'briefcase', 'language' => 'ar'],
            ['name' => 'الهندسة والصناعة', 'description' => 'الميكانيك، البناء والأنظمة المعقدة.', 'icon' => 'settings', 'language' => 'ar'],
            ['name' => 'العلوم الإنسانية والقانون', 'description' => 'التحليل الاجتماعي، العدالة والسلوك البشري.', 'icon' => 'book', 'language' => 'ar'],
        ];

        $domainModels = [];
        foreach ($domains as $d) {
            $model = Domain::create($d);
            $domainModels[$d['language']][$d['name']] = $model;
        }

        // 2. Create Questions
        $questions = [
            // French
            [
                'text' => 'Quelle activité vous attire le plus pendant votre temps libre ?',
                'language' => 'fr',
                'options' => [
                    ['text' => 'Résoudre des énigmes ou coder un petit programme.', 'domain' => 'Technologies & Digital', 'pts' => 5],
                    ['text' => 'Aider une personne ou faire du bénévolat.', 'domain' => 'Santé & Social', 'pts' => 5],
                    ['text' => 'Dessiner, peindre ou créer un objet.', 'domain' => 'Arts & Design', 'pts' => 5],
                    ['text' => 'Organiser un événement ou lancer un projet business.', 'domain' => 'Commerce & Management', 'pts' => 5],
                ]
            ],
            // Arabic
            [
                'text' => 'ما هو النشاط الذي يجذبك أكثر خلال وقت فراغك؟',
                'language' => 'ar',
                'options' => [
                    ['text' => 'حل الألغاز أو برمجة برنامج صغير.', 'domain' => 'التكنولوجيا والرقمنة', 'pts' => 5],
                    ['text' => 'مساعدة شخص ما أو العمل التطوعي.', 'domain' => 'الصحة والعمل الاجتماعي', 'pts' => 5],
                    ['text' => 'الرسم، التلوين أو صنع شيء ما.', 'domain' => 'الفنون والتصميم', 'pts' => 5],
                    ['text' => 'تنظيم حدث أو إطلاق مشروع تجاري.', 'domain' => 'التجارة والإدارة', 'pts' => 5],
                ]
            ],
            // French
            [
                'text' => 'Face à un problème technique, comment réagissez-vous ?',
                'language' => 'fr',
                'options' => [
                    ['text' => 'Je cherche la logique et le bug dans le système.', 'domain' => 'Technologies & Digital', 'pts' => 5],
                    ['text' => 'Je démonte l\'objet pour voir son fonctionnement interne.', 'domain' => 'Ingénierie & Industrie', 'pts' => 5],
                    ['text' => 'J\'analyse le contexte humain et social du problème.', 'domain' => 'Sciences Humaines & Droit', 'pts' => 5],
                    ['text' => 'Je cherche une solution créative et visuelle.', 'domain' => 'Arts & Design', 'pts' => 5],
                ]
            ],
            // Arabic
            [
                'text' => 'عند مواجهة مشكلة تقنية، كيف تتصرف؟',
                'language' => 'ar',
                'options' => [
                    ['text' => 'أبحث عن المنطق والخلل في النظام.', 'domain' => 'التكنولوجيا والرقمنة', 'pts' => 5],
                    ['text' => 'أقوم بتفكيك الشيء لرؤية عمله الداخلي.', 'domain' => 'الهندسة والصناعة', 'pts' => 5],
                    ['text' => 'أحلل السياق الإنساني والاجتماعي للمشكلة.', 'domain' => 'العلوم الإنسانية والقانون', 'pts' => 5],
                    ['text' => 'أبحث عن حل إبداعي وبصري.', 'domain' => 'الفنون والتصميم', 'pts' => 5],
                ]
            ],
        ];

        foreach ($questions as $q) {
            $question = OrientationQuestion::create([
                'question_text' => $q['text'],
                'language' => $q['language']
            ]);
            foreach ($q['options'] as $o) {
                OrientationOption::create([
                    'orientation_question_id' => $question->id,
                    'option_text' => $o['text'],
                    'domain_id' => $domainModels[$q['language']][$o['domain']]->id,
                    'points' => $o['pts'],
                    'language' => $q['language']
                ]);
            }
        }

        // 3. Create Formations, Courses, and Lessons
        $formations = [
            // French
            [
                'language' => 'fr',
                'domain' => 'Technologies & Digital',
                'title' => 'Génie Logiciel',
                'description' => 'Formation complète en développement logiciel, IA et systèmes distribués.',
                'image' => null,
                'courses' => [
                    [
                        'title' => 'Développement Full-Stack',
                        'description' => 'Création d\'applications avec Laravel et React.',
                        'duration' => '30h',
                        'lessons' => [
                            ['title' => 'Introduction à Laravel', 'content' => 'Structure MVC, routes...', 'order' => 1],
                            ['title' => 'Introduction à React', 'content' => 'Composants, hooks...', 'order' => 2],
                        ]
                    ]
                ]
            ],
            // Arabic
            [
                'language' => 'ar',
                'domain' => 'التكنولوجيا والرقمنة',
                'title' => 'هندسة البرمجيات',
                'description' => 'دورة كاملة في تطوير البرمجيات، الذكاء الاصطناعي والأنظمة الموزعة.',
                'image' => null,
                'courses' => [
                    [
                        'title' => 'تطوير Full-Stack',
                        'description' => 'إنشاء تطبيقات باستخدام Laravel و React.',
                        'duration' => '30 ساعة',
                        'lessons' => [
                            ['title' => 'مقدمة في Laravel', 'content' => 'هيكل MVC، المسارات...', 'order' => 1],
                            ['title' => 'مقدمة في React', 'content' => 'المكونات، الـ hooks...', 'order' => 2],
                        ]
                    ]
                ]
            ],
        ];

        foreach ($formations as $fData) {
            $formation = Formation::create([
                'domain_id' => $domainModels[$fData['language']][$fData['domain']]->id,
                'title' => $fData['title'],
                'description' => $fData['description'],
                'image' => $fData['image'],
                'language' => $fData['language'],
            ]);

            foreach ($fData['courses'] as $cData) {
                $course = Course::create([
                    'formation_id' => $formation->id,
                    'title' => $cData['title'],
                    'description' => $cData['description'],
                    'duration' => $cData['duration'],
                    'language' => $fData['language'],
                ]);

                foreach ($cData['lessons'] as $lData) {
                    Lesson::create([
                        'course_id' => $course->id,
                        'title' => $lData['title'],
                        'content' => $lData['content'],
                        'order' => $lData['order'],
                        'language' => $fData['language'],
                    ]);
                }
            }
        }
    }
}
