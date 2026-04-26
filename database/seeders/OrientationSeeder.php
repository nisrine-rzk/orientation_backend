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
            [
                'name' => [
                    'fr' => 'Technologies & Digital',
                    'ar' => 'التكنولوجيا والرقمنة',
                    'en' => 'Technologies & Digital'
                ],
                'description' => [
                    'fr' => 'Programmation, IA, réseaux et solutions numériques.',
                    'ar' => 'البرمجة، الذكاء الاصطناعي، الشبكات والحلول الرقمية.',
                    'en' => 'Programming, AI, networks and digital solutions.'
                ],
                'icon' => 'zap',
                'ref' => 'tech'
            ],
            [
                'name' => [
                    'fr' => 'Santé & Social',
                    'ar' => 'الصحة والعمل الاجتماعي',
                    'en' => 'Health & Social'
                ],
                'description' => [
                    'fr' => 'Médecine, soins, psychologie et aide à la personne.',
                    'ar' => 'الطب، الرعاية، علم النفس والمساعدة الاجتماعية.',
                    'en' => 'Medicine, care, psychology and personal assistance.'
                ],
                'icon' => 'heart',
                'ref' => 'health'
            ],
            [
                'name' => [
                    'fr' => 'Arts & Design',
                    'ar' => 'الفنون والتصميم',
                    'en' => 'Arts & Design'
                ],
                'description' => [
                    'fr' => 'Création visuelle, architecture et expression artistique.',
                    'ar' => 'الإبداع البصري، الهندسة المعمارية والتعبير الفني.',
                    'en' => 'Visual creation, architecture and artistic expression.'
                ],
                'icon' => 'palette',
                'ref' => 'arts'
            ],
            [
                'name' => [
                    'fr' => 'Commerce & Management',
                    'ar' => 'التجارة والإدارة',
                    'en' => 'Commerce & Management'
                ],
                'description' => [
                    'fr' => 'Stratégie, marketing, vente et entrepreneuriat.',
                    'ar' => 'الاستراتيجية، التسويق، المبيعات وريادة الأعمال.',
                    'en' => 'Strategy, marketing, sales and entrepreneurship.'
                ],
                'icon' => 'briefcase',
                'ref' => 'business'
            ],
            [
                'name' => [
                    'fr' => 'Ingénierie & Industrie',
                    'ar' => 'الهندسة والصناعة',
                    'en' => 'Engineering & Industry'
                ],
                'description' => [
                    'fr' => 'Mécanique, construction et systèmes complexes.',
                    'ar' => 'الميكانيك، البناء والأنظمة المعقدة.',
                    'en' => 'Mechanics, construction and complex systems.'
                ],
                'icon' => 'settings',
                'ref' => 'industry'
            ],
            [
                'name' => [
                    'fr' => 'Sciences Humaines & Droit',
                    'ar' => 'العلوم الإنسانية والقانون',
                    'en' => 'Human Sciences & Law'
                ],
                'description' => [
                    'fr' => 'Analyse sociale, justice et comportement humain.',
                    'ar' => 'التحليل الاجتماعي، العدالة والسلوك البشري.',
                    'en' => 'Social analysis, justice and human behavior.'
                ],
                'icon' => 'book',
                'ref' => 'law'
            ],
        ];

        $domainModels = [];
        foreach ($domains as $d) {
            $ref = $d['ref'];
            unset($d['ref']);
            $model = Domain::create($d);
            $domainModels[$ref] = $model;
        }

        // 2. Create Questions
        $questionsData = [
            [
                'text' => [
                    'fr' => 'Quelle activité vous attire le plus pendant votre temps libre ?',
                    'ar' => 'ما هو النشاط الذي يجذبك أكثر خلال وقت فراغك؟',
                    'en' => 'Which activity attracts you most during your free time?'
                ],
                'options' => [
                    [
                        'text' => [
                            'fr' => 'Résoudre des énigmes ou coder un petit programme.',
                            'ar' => 'حل الألغاز أو برمجة برنامج صغير.',
                            'en' => 'Solve puzzles or code a small program.'
                        ],
                        'ref_domain' => 'tech', 'pts' => 5
                    ],
                    [
                        'text' => [
                            'fr' => 'Aider une personne ou faire du bénévolat.',
                            'ar' => 'مساعدة شخص ما أو العمل التطوعي.',
                            'en' => 'Help a person or volunteer.'
                        ],
                        'ref_domain' => 'health', 'pts' => 5
                    ],
                    [
                        'text' => [
                            'fr' => 'Dessiner, peindre ou créer un objet.',
                            'ar' => 'الرسم، التلوين أو صنع شيء ما.',
                            'en' => 'Draw, paint or create an object.'
                        ],
                        'ref_domain' => 'arts', 'pts' => 5
                    ],
                    [
                        'text' => [
                            'fr' => 'Organiser un événement ou lancer un projet business.',
                            'ar' => 'تنظيم حدث أو إطلاق مشروع تجاري.',
                            'en' => 'Organize an event or launch a business project.'
                        ],
                        'ref_domain' => 'business', 'pts' => 5
                    ],
                ]
            ],
            [
                'text' => [
                    'fr' => 'Face à un problème technique, comment réagissez-vous ?',
                    'ar' => 'عند مواجهة مشكلة تقنية، كيف تتصرف؟',
                    'en' => 'Faced with a technical problem, how do you react?'
                ],
                'options' => [
                    [
                        'text' => [
                            'fr' => 'Je cherche la logique et le bug dans le système.',
                            'ar' => 'أبحث عن المنطق والخلل في النظام.',
                            'en' => 'I look for the logic and the bug in the system.'
                        ],
                        'ref_domain' => 'tech', 'pts' => 5
                    ],
                    [
                        'text' => [
                            'fr' => 'Je démonte l\'objet pour voir son fonctionnement interne.',
                            'ar' => 'أقوم بتفكيك الشيء لرؤية عمله الداخلي.',
                            'en' => 'I take the object apart to see its internal workings.'
                        ],
                        'ref_domain' => 'industry', 'pts' => 5
                    ],
                    [
                        'text' => [
                            'fr' => 'J\'analyse le contexte humain et social du problème.',
                            'ar' => 'أحلل السياق الإنساني والاجتماعي للمشكلة.',
                            'en' => 'I analyze the human and social context of the problem.'
                        ],
                        'ref_domain' => 'law', 'pts' => 5
                    ],
                    [
                        'text' => [
                            'fr' => 'Je cherche une solution créative et visuelle.',
                            'ar' => 'أبحث عن حل إبداعي وبصري.',
                            'en' => 'I look for a creative and visual solution.'
                        ],
                        'ref_domain' => 'arts', 'pts' => 5
                    ],
                ]
            ],
        ];

        foreach ($questionsData as $q) {
            $question = OrientationQuestion::create([
                'question_text' => $q['text']
            ]);
            foreach ($q['options'] as $o) {
                OrientationOption::create([
                    'orientation_question_id' => $question->id,
                    'option_text' => $o['text'],
                    'domain_id' => $domainModels[$o['ref_domain']]->id,
                    'points' => $o['pts']
                ]);
            }
        }

        // 3. Create Formations, Courses, and Lessons
        $formations = [
            [
                'domain_ref' => 'tech',
                'title' => [
                    'fr' => 'Génie Logiciel',
                    'ar' => 'هندسة البرمجيات',
                    'en' => 'Software Engineering'
                ],
                'description' => [
                    'fr' => 'Formation complète en développement logiciel, IA et systèmes distribués.',
                    'ar' => 'دورة كاملة في تطوير البرمجيات، الذكاء الاصطناعي والأنظمة الموزعة.',
                    'en' => 'Complete training in software development, AI and distributed systems.'
                ],
                'image' => null,
                'courses' => [
                    [
                        'title' => [
                            'fr' => 'Développement Full-Stack',
                            'ar' => 'تطوير Full-Stack',
                            'en' => 'Full-Stack Development'
                        ],
                        'description' => [
                            'fr' => 'Création d\'applications avec Laravel et React.',
                            'ar' => 'إنشاء تطبيقات باستخدام Laravel و React.',
                            'en' => 'Creating applications with Laravel and React.'
                        ],
                        'duration' => '30h',
                        'lessons' => [
                            [
                                'title' => [
                                    'fr' => 'Introduction à Laravel',
                                    'ar' => 'مقدمة في Laravel',
                                    'en' => 'Introduction to Laravel'
                                ],
                                'content' => [
                                    'fr' => 'Structure MVC, routes...',
                                    'ar' => 'هيكل MVC، المسارات...',
                                    'en' => 'MVC structure, routes...'
                                ],
                                'order' => 1
                            ],
                            [
                                'title' => [
                                    'fr' => 'Introduction à React',
                                    'ar' => 'مقدمة في React',
                                    'en' => 'Introduction to React'
                                ],
                                'content' => [
                                    'fr' => 'Composants, hooks...',
                                    'ar' => 'المكونات، الـ hooks...',
                                    'en' => 'Components, hooks...'
                                ],
                                'order' => 2
                            ],
                        ]
                    ]
                ]
            ],
        ];

        foreach ($formations as $fData) {
            $formation = Formation::create([
                'domain_id' => $domainModels[$fData['domain_ref']]->id,
                'title' => $fData['title'],
                'description' => $fData['description'],
                'image' => $fData['image']
            ]);

            foreach ($fData['courses'] as $cData) {
                $course = Course::create([
                    'formation_id' => $formation->id,
                    'title' => $cData['title'],
                    'description' => $cData['description'],
                    'duration' => $cData['duration']
                ]);

                foreach ($cData['lessons'] as $lData) {
                    Lesson::create([
                        'course_id' => $course->id,
                        'title' => $lData['title'],
                        'content' => $lData['content'],
                        'order' => $lData['order']
                    ]);
                }
            }
        }
    }
}
