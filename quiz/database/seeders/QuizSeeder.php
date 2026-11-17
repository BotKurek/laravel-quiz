<?php

namespace Database\Seeders;

use App\Models\Quiz;
use Illuminate\Database\Seeder;

class QuizSeeder extends Seeder
{
    public function run(): void
    {
        $quiz = Quiz::updateOrCreate(
            ['title' => 'Quiz o Grach Wideo'],
            [
                'category' => 'Gry komputerowe',
                'description' => 'Odpowiedz na poniższe pytania i sprawdź swoją wiedzę ze świata gier.',
                'is_active' => true,
            ]
        );

        $questions = [
            [
                'question' => 'W której grze wcielamy się w postać Geralta z Rivii?',
                'options' => [
                    'a' => 'Cyberpunk 2077',
                    'b' => 'Wiedźmin 3: Dziki Gon',
                    'c' => 'Gothic II',
                    'd' => 'The Elder Scrolls V: Skyrim',
                ],
                'correct' => 'b',
            ],
            [
                'question' => 'Jak nazywa się fikcyjne miasto, w którym toczy się akcja gry GTA: Vice City?',
                'options' => [
                    'a' => 'Los Santos',
                    'b' => 'Liberty City',
                    'c' => 'Vice City',
                    'd' => 'San Fierro',
                ],
                'correct' => 'c',
            ],
            [
                'question' => 'Które studio stworzyło serię gier Dark Souls oraz Elden Ring?',
                'options' => [
                    'a' => 'FromSoftware',
                    'b' => 'Bethesda Game Studios',
                    'c' => 'CD Projekt RED',
                    'd' => 'Ubisoft',
                ],
                'correct' => 'a',
            ],
            [
                'question' => 'Jaki surowiec pozwala wytworzyć najtrwalszy ekwipunek w Minecraft (od wersji 1.16)?',
                'options' => [
                    'a' => 'Diament',
                    'b' => 'Obsydian',
                    'c' => 'Netheryt',
                    'd' => 'Szmaragd',
                ],
                'correct' => 'c',
            ],
        ];

        foreach ($questions as $q) {
            $quiz->questions()->updateOrCreate(
                ['question' => $q['question']],
                [
                    'options' => $q['options'],
                    'correct' => $q['correct'],
                ]
            );
        }
    }
}
