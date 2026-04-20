<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Domain;
use App\Models\OrientationQuestion;
use App\Models\OrientationOption;

class OrientationSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create Domains
        $domains = [
            ['name' => 'Technologies & Digital', 'description' => 'Programmation, IA, réseaux et solutions numériques.', 'icon' => 'zap'],
            ['name' => 'Santé & Social', 'description' => 'Médecine, soins, psychologie et aide à la personne.', 'icon' => 'heart'],
            ['name' => 'Arts & Design', 'description' => 'Création visuelle, architecture et expression artistique.', 'icon' => 'palette'],
            ['name' => 'Commerce & Management', 'description' => 'Stratégie, marketing, vente et entrepreneuriat.', 'icon' => 'briefcase'],
            ['name' => 'Ingénierie & Industrie', 'description' => 'Mécanique, construction et systèmes complexes.', 'icon' => 'settings'],
            ['name' => 'Sciences Humaines & Droit', 'description' => 'Analyse sociale, justice et comportement humain.', 'icon' => 'book'],
        ];

        $domainModels = [];
        foreach ($domains as $d) {
            $domainModels[$d['name']] = Domain::create($d);
        }

        // 2. Create Questions
        $questions = [
            [
                'text' => 'Quelle activité vous attire le plus pendant votre temps libre ?',
                'options' => [
                    ['text' => 'Résoudre des énigmes ou coder un petit programme.', 'domain' => 'Technologies & Digital', 'pts' => 5],
                    ['text' => 'Aider une personne ou faire du bénévolat.', 'domain' => 'Santé & Social', 'pts' => 5],
                    ['text' => 'Dessiner, peindre ou créer un objet.', 'domain' => 'Arts & Design', 'pts' => 5],
                    ['text' => 'Organiser un événement ou lancer un projet business.', 'domain' => 'Commerce & Management', 'pts' => 5],
                ]
            ],
            [
                'text' => 'Face à un problème technique, comment réagissez-vous ?',
                'options' => [
                    ['text' => 'Je cherche la logique et le bug dans le système.', 'domain' => 'Technologies & Digital', 'pts' => 5],
                    ['text' => 'Je démonte l\'objet pour voir son fonctionnement interne.', 'domain' => 'Ingénierie & Industrie', 'pts' => 5],
                    ['text' => 'J\'analyse le contexte humain et social du problème.', 'domain' => 'Sciences Humaines & Droit', 'pts' => 5],
                    ['text' => 'Je cherche une solution créative et visuelle.', 'domain' => 'Arts & Design', 'pts' => 5],
                ]
            ],
            [
                'text' => 'Dans un projet de groupe, quel rôle préférez-vous ?',
                'options' => [
                    ['text' => 'Le leader qui dirige et prend les décisions.', 'domain' => 'Commerce & Management', 'pts' => 5],
                    ['text' => 'Le médiateur qui s\'assure du bien-être de chacun.', 'domain' => 'Santé & Social', 'pts' => 5],
                    ['text' => 'L\'architecte qui conçoit la structure technique.', 'domain' => 'Ingénierie & Industrie', 'pts' => 5],
                    ['text' => 'L\'analyste qui étudie les lois et les règles.', 'domain' => 'Sciences Humaines & Droit', 'pts' => 5],
                ]
            ],
            [
                'text' => 'Quel domaine d\'étude vous semble le plus passionnant ?',
                'options' => [
                    ['text' => 'L\'intelligence artificielle et la robotique.', 'domain' => 'Technologies & Digital', 'pts' => 5],
                    ['text' => 'La psychologie et les neurosciences.', 'domain' => 'Santé & Social', 'pts' => 5],
                    ['text' => 'L\'architecture et le design urbain.', 'domain' => 'Arts & Design', 'pts' => 5],
                    ['text' => 'Le droit international et la sociologie.', 'domain' => 'Sciences Humaines & Droit', 'pts' => 5],
                ]
            ],
        ];

        foreach ($questions as $q) {
            $question = OrientationQuestion::create(['question_text' => $q['text']]);
            foreach ($q['options'] as $o) {
                OrientationOption::create([
                    'orientation_question_id' => $question->id,
                    'option_text' => $o['text'],
                    'domain_id' => $domainModels[$o['domain']]->id,
                    'points' => $o['pts'],
                ]);
            }
        }
    }
}
