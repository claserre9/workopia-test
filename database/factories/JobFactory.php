<?php

namespace Database\Factories;

use App\Models\Job;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Job>
 */
class JobFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'title' => fake()->randomElement([
                'Développeur PHP / Laravel',
                'Développeur Full Stack',
                'Développeur Front-End React',
                'Développeur Front-End Vue.js',
                'Développeur Back-End',
                'Développeur Mobile',
                'Ingénieur DevOps',
                'Ingénieur Cloud AWS',
                'Administrateur de bases de données',
                'Administrateur systèmes et réseaux',
                'Analyste en cybersécurité',
                'Analyste de données',
                'Ingénieur en apprentissage automatique',
                'Analyste QA / Testeur logiciel',
                'Architecte logiciel',
                'Designer UX/UI',
                'Chef de projet TI',
                'Technicien de soutien informatique',
                'Scrum Master',
                'Ingénieur SRE',
            ]),
            'description' => fake()->paragraphs(3, true),
            'salary' => fake()->numberBetween(30, 200) * 1000,
            'tags' => implode(', ', fake()->randomElements(
                ['php', 'laravel', 'javascript', 'vue', 'react', 'sql', 'docker', 'aws', 'devops', 'design'],
                fake()->numberBetween(1, 4),
            )),
            'job_type' => fake()->randomElement(['full-time', 'part-time', 'internship']),
            'remote' => fake()->boolean(),
            'requirements' => implode(', ', fake()->randomElements([
                'Baccalauréat en informatique ou l\'équivalent',
                fake()->numberBetween(1, 8).' ans d\'expérience pertinente',
                'Maîtrise de Git',
                'Connaissance des méthodes Agile',
                'Expérience avec les API REST',
                'Bilinguisme français et anglais',
                'Expérience en tests automatisés',
            ], 3)),
            'benefits' => implode(', ', fake()->randomElements([
                'Assurances collectives',
                'REER collectif',
                'Horaire flexible',
                'Télétravail hybride',
                'Budget de formation',
                '4 semaines de vacances',
                'Équipement fourni',
            ], 3)),
            'city' => fake()->city(),
            'state' => fake()->stateAbbr(),
            'zipcode' => fake()->postcode(),
            'contact_email' => fake()->companyEmail(),
            'contact_phone' => fake()->phoneNumber(),
            'company_name' => fake()->company(),
            'company_description' => fake()->paragraph(),
            'company_website' => fake()->url(),
            'company_logo' => null,
        ];
    }
}
