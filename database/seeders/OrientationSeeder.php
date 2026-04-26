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
<<<<<<< HEAD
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
=======
        $domainsData = [
            [
                'name' => [
                    'fr' => 'Technologies & Digital',
                    'en' => 'Technology & Digital',
                    'ar' => 'التكنولوجيا والرقمنة'
                ],
                'description' => [
                    'fr' => 'Programmation, IA, réseaux et solutions numériques.',
                    'en' => 'Programming, AI, networks and digital solutions.',
                    'ar' => 'البرمجة، الذكاء الاصطناعي، الشبكات والحلول الرقمية.'
                ],
                'icon' => 'zap'
>>>>>>> 891fd7052f13dd59939ff23049c15a3a85d27fd6
            ],
            [
                'name' => [
                    'fr' => 'Santé & Social',
<<<<<<< HEAD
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
=======
                    'en' => 'Health & Social',
                    'ar' => 'الصحة والعمل الاجتماعي'
                ],
                'description' => [
                    'fr' => 'Médecine, soins, psychologie et aide à la personne.',
                    'en' => 'Medicine, care, psychology and personal assistance.',
                    'ar' => 'الطب، الرعاية، علم النفس والمساعدة الاجتماعية.'
                ],
                'icon' => 'heart'
>>>>>>> 891fd7052f13dd59939ff23049c15a3a85d27fd6
            ],
            [
                'name' => [
                    'fr' => 'Commerce & Management',
<<<<<<< HEAD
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
=======
                    'en' => 'Business & Management',
                    'ar' => 'التجارة والإدارة'
                ],
                'description' => [
                    'fr' => 'Stratégie, marketing, vente et entrepreneuriat.',
                    'en' => 'Strategy, marketing, sales and entrepreneurship.',
                    'ar' => 'الاستراتيجية، التسويق، المبيعات وريادة الأعمال.'
                ],
                'icon' => 'briefcase'
            ]
        ];

        $domainModels = [];
        foreach ($domainsData as $d) {
            $model = Domain::create($d);
            $domainModels[$d['name']['fr']] = $model;
        }

        // 2. Create Orientation Questions
        $questions = [
            [
                'question_text' => [
                    'fr' => 'Quelle activité vous attire le plus pendant votre temps libre ?',
                    'en' => 'Which activity attracts you most during your free time?',
                    'ar' => 'ما هو النشاط الذي يجذبك أكثر خلال وقت فراغك؟'
>>>>>>> 891fd7052f13dd59939ff23049c15a3a85d27fd6
                ],
                'options' => [
                    [
                        'text' => [
                            'fr' => 'Résoudre des énigmes ou coder un petit programme.',
<<<<<<< HEAD
                            'ar' => 'حل الألغاز أو برمجة برنامج صغير.',
                            'en' => 'Solve puzzles or code a small program.'
                        ],
                        'ref_domain' => 'tech', 'pts' => 5
=======
                            'en' => 'Solving puzzles or coding a small program.',
                            'ar' => 'حل الألغاز أو برمجة برنامج صغير.'
                        ],
                        'domain' => 'Technologies & Digital',
                        'pts' => 5
>>>>>>> 891fd7052f13dd59939ff23049c15a3a85d27fd6
                    ],
                    [
                        'text' => [
                            'fr' => 'Aider une personne ou faire du bénévolat.',
<<<<<<< HEAD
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
=======
                            'en' => 'Helping someone or volunteering.',
                            'ar' => 'مساعدة شخص ما أو العمل التطوعي.'
                        ],
                        'domain' => 'Santé & Social',
                        'pts' => 5
>>>>>>> 891fd7052f13dd59939ff23049c15a3a85d27fd6
                    ],
                    [
                        'text' => [
                            'fr' => 'Organiser un événement ou lancer un projet business.',
<<<<<<< HEAD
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
=======
                            'en' => 'Organizing an event or launching a business project.',
                            'ar' => 'تنظيم حدث أو إطلاق مشروع تجاري.'
                        ],
                        'domain' => 'Commerce & Management',
                        'pts' => 5
                    ]
                ]
            ],
            [
                'question_text' => [
                    'fr' => 'Face à un problème technique, comment réagissez-vous ?',
                    'en' => 'Faced with a technical problem, how do you react?',
                    'ar' => 'عند مواجهة مشكلة تقنية، كيف تتصرف؟'
>>>>>>> 891fd7052f13dd59939ff23049c15a3a85d27fd6
                ],
                'options' => [
                    [
                        'text' => [
                            'fr' => 'Je cherche la logique et le bug dans le système.',
<<<<<<< HEAD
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
=======
                            'en' => 'I look for the logic and the bug in the system.',
                            'ar' => 'أبحث عن المنطق والخلل في النظام.'
                        ],
                        'domain' => 'Technologies & Digital',
                        'pts' => 5
>>>>>>> 891fd7052f13dd59939ff23049c15a3a85d27fd6
                    ],
                    [
                        'text' => [
                            'fr' => 'J\'analyse le contexte humain et social du problème.',
<<<<<<< HEAD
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
=======
                            'en' => 'I analyze the human and social context of the problem.',
                            'ar' => 'أحلل السياق الإنساني والاجتماعي للمشكلة.'
                        ],
                        'domain' => 'Santé & Social',
                        'pts' => 5
                    ]
                ]
            ]
        ];

        foreach ($questions as $q) {
            $question = OrientationQuestion::create(['question_text' => $q['question_text']]);
>>>>>>> 891fd7052f13dd59939ff23049c15a3a85d27fd6
            foreach ($q['options'] as $o) {
                OrientationOption::create([
                    'orientation_question_id' => $question->id,
                    'option_text' => $o['text'],
<<<<<<< HEAD
                    'domain_id' => $domainModels[$o['ref_domain']]->id,
=======
                    'domain_id' => $domainModels[$o['domain']]->id,
>>>>>>> 891fd7052f13dd59939ff23049c15a3a85d27fd6
                    'points' => $o['pts']
                ]);
            }
        }

        // 3. Create Formations, Courses, and Lessons
        $formations = [
            [
<<<<<<< HEAD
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
=======
                'domain' => 'Technologies & Digital',
                'title' => [
                    'fr' => 'Génie Logiciel',
                    'en' => 'Software Engineering',
                    'ar' => 'هندسة البرمجيات'
                ],
                'description' => [
                    'fr' => 'Formation complète en développement logiciel, IA et systèmes distribués.',
                    'en' => 'Complete training in software development, AI and distributed systems.',
                    'ar' => 'دورة كاملة في تطوير البرمجيات، الذكاء الاصطناعي والأنظمة الموزعة.'
                ],
>>>>>>> 891fd7052f13dd59939ff23049c15a3a85d27fd6
                'courses' => [
                    [
                        'title' => [
                            'fr' => 'Développement Full-Stack',
<<<<<<< HEAD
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
=======
                            'en' => 'Full-Stack Development',
                            'ar' => 'تطوير Full-Stack'
                        ],
                        'description' => [
                            'fr' => 'Création d\'applications avec Laravel et React.',
                            'en' => 'Creating applications with Laravel and React.',
                            'ar' => 'إنشاء تطبيقات باستخدام Laravel و React.'
                        ],
                        'lessons' => [
                            [
                                'title' => ['fr' => 'Introduction à Laravel', 'en' => 'Introduction to Laravel', 'ar' => 'مقدمة في Laravel'],
                                'content' => ['fr' => 'Structure MVC, routes...', 'en' => 'MVC structure, routes...', 'ar' => 'هيكل MVC، المسارات...'],
                                'order' => 1
                            ],
                            [
                                'title' => ['fr' => 'Introduction à React', 'en' => 'Introduction to React', 'ar' => 'مقدمة في React'],
                                'content' => ['fr' => 'Composants, hooks...', 'en' => 'Components, hooks...', 'ar' => 'المكونات, الـ hooks...'],
                                'order' => 2
                            ]
                        ]
                    ]
                ]
            ],
            [
                'domain' => 'Santé & Social',
                'title' => [
                    'fr' => 'Sciences Infirmières',
                    'en' => 'Nursing Sciences',
                    'ar' => 'علوم التمريض'
                ],
                'description' => [
                    'fr' => 'Apprenez les bases des soins infirmiers et de la santé communautaire.',
                    'en' => 'Learn the basics of nursing care and community health.',
                    'ar' => 'تعلم أساسيات الرعاية التمريضية والصحة المجتمعية.'
                ],
                'courses' => [
                    [
                        'title' => [
                            'fr' => 'Soins de Base',
                            'en' => 'Basic Care',
                            'ar' => 'الرعاية الأساسية'
                        ],
                        'description' => [
                            'fr' => 'Techniques fondamentales de soins aux patients.',
                            'en' => 'Fundamental techniques for patient care.',
                            'ar' => 'التقنيات الأساسية لرعاية المرضى.'
                        ],
                        'lessons' => [
                            [
                                'title' => ['fr' => 'Hygiène hospitalière', 'en' => 'Hospital hygiene', 'ar' => 'نظافة المستشفيات'],
                                'content' => ['fr' => 'Protocoles de stérilisation...', 'en' => 'Sterilization protocols...', 'ar' => 'بروتوكولات التعقيم...'],
                                'order' => 1
                            ],
                            [
                                'title' => ['fr' => 'Premiers secours', 'en' => 'First aid', 'ar' => 'الإسعافات الأولية'],
                                'content' => ['fr' => 'Gestes de survie essentiels...', 'en' => 'Essential survival gestures...', 'ar' => 'إيماءات البقاء الأساسية...'],
                                'order' => 2
                            ]
>>>>>>> 891fd7052f13dd59939ff23049c15a3a85d27fd6
                        ]
                    ]
                ]
            ],
            [
                'domain' => 'Commerce & Management',
                'title' => [
                    'fr' => 'Marketing Digital',
                    'en' => 'Digital Marketing',
                    'ar' => 'التسويق الرقمي'
                ],
                'description' => [
                    'fr' => 'Maîtrisez les outils de publicité en ligne et de stratégie de marque.',
                    'en' => 'Master online advertising tools and brand strategy.',
                    'ar' => 'إتقان أدوات الإعلان عبر الإنترنت واستراتيجية العلامة التجارية.'
                ],
                'courses' => [
                    [
                        'title' => [
                            'fr' => 'Stratégie Social Media',
                            'en' => 'Social Media Strategy',
                            'ar' => 'استراتيجية التواصل الاجتماعي'
                        ],
                        'description' => [
                            'fr' => 'Gérer la présence d\'une marque sur les réseaux.',
                            'en' => 'Manage a brand presence on networks.',
                            'ar' => 'إدارة تواجد العلامة التجارية على الشبكات.'
                        ],
                        'lessons' => [
                            [
                                'title' => ['fr' => 'Publicité Facebook', 'en' => 'Facebook Ads', 'ar' => 'إعلانات فيسبوك'],
                                'content' => ['fr' => 'Ciblage et budgets...', 'en' => 'Targeting and budgets...', 'ar' => 'الاستهداف والميزانيات...'],
                                'order' => 1
                            ]
                        ]
                    ]
                ]
            ]
        ];

        foreach ($formations as $f) {
            $formation = Formation::create([
<<<<<<< HEAD
                'domain_id' => $domainModels[$fData['domain_ref']]->id,
                'title' => $fData['title'],
                'description' => $fData['description'],
                'image' => $fData['image']
=======
                'domain_id' => $domainModels[$f['domain']]->id,
                'title' => $f['title'],
                'description' => $f['description']
>>>>>>> 891fd7052f13dd59939ff23049c15a3a85d27fd6
            ]);

            foreach ($f['courses'] as $c) {
                $course = Course::create([
                    'formation_id' => $formation->id,
<<<<<<< HEAD
                    'title' => $cData['title'],
                    'description' => $cData['description'],
                    'duration' => $cData['duration']
=======
                    'title' => $c['title'],
                    'description' => $c['description']
>>>>>>> 891fd7052f13dd59939ff23049c15a3a85d27fd6
                ]);

                foreach ($c['lessons'] as $l) {
                    Lesson::create([
                        'course_id' => $course->id,
<<<<<<< HEAD
                        'title' => $lData['title'],
                        'content' => $lData['content'],
                        'order' => $lData['order']
=======
                        'title' => $l['title'],
                        'content' => $l['content'],
                        'order' => $l['order']
>>>>>>> 891fd7052f13dd59939ff23049c15a3a85d27fd6
                    ]);
                }
            }
        }
    }
}
