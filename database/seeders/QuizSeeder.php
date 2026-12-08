<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Quiz;

class QuizSeeder extends Seeder
{
    public function run(): void
    {
        $quizzes = [
            [
                'question' => 'Apa nama planet terbesar di tata surya?',
                'option_a' => 'Saturnus',
                'option_b' => 'Jupiter',
                'option_c' => 'Uranus',
                'option_d' => 'Neptunus',
                'correct_answer' => 'b',
                'category' => 'Planet',
                'points' => 10,
            ],
            [
                'question' => 'Berapa jumlah planet di tata surya?',
                'option_a' => '7',
                'option_b' => '8',
                'option_c' => '9',
                'option_d' => '10',
                'correct_answer' => 'b',
                'category' => 'Planet',
                'points' => 10,
            ],
            [
                'question' => 'Planet mana yang dikenal sebagai "Planet Merah"?',
                'option_a' => 'Venus',
                'option_b' => 'Jupiter',
                'option_c' => 'Mars',
                'option_d' => 'Merkurius',
                'correct_answer' => 'c',
                'category' => 'Planet',
                'points' => 10,
            ],
            [
                'question' => 'Apa nama satelit alami Bumi?',
                'option_a' => 'Titan',
                'option_b' => 'Europa',
                'option_c' => 'Bulan',
                'option_d' => 'Ganymede',
                'correct_answer' => 'c',
                'category' => 'Satelit',
                'points' => 10,
            ],
            [
                'question' => 'Planet mana yang memiliki cincin terbesar dan paling indah?',
                'option_a' => 'Jupiter',
                'option_b' => 'Saturnus',
                'option_c' => 'Uranus',
                'option_d' => 'Neptunus',
                'correct_answer' => 'b',
                'category' => 'Planet',
                'points' => 10,
            ],
            [
                'question' => 'Apa nama bintang terdekat dengan Bumi?',
                'option_a' => 'Proxima Centauri',
                'option_b' => 'Alpha Centauri',
                'option_c' => 'Matahari',
                'option_d' => 'Sirius',
                'correct_answer' => 'c',
                'category' => 'Bintang',
                'points' => 10,
            ],
            [
                'question' => 'Berapa lama waktu yang dibutuhkan Bumi untuk mengelilingi Matahari?',
                'option_a' => '365 hari',
                'option_b' => '300 hari',
                'option_c' => '400 hari',
                'option_d' => '200 hari',
                'correct_answer' => 'a',
                'category' => 'Bumi',
                'points' => 10,
            ],
            [
                'question' => 'Planet mana yang paling panas di tata surya?',
                'option_a' => 'Merkurius',
                'option_b' => 'Venus',
                'option_c' => 'Bumi',
                'option_d' => 'Mars',
                'correct_answer' => 'b',
                'category' => 'Planet',
                'points' => 10,
            ],
            [
                'question' => 'Apa nama galaksi tempat kita berada?',
                'option_a' => 'Andromeda',
                'option_b' => 'Bima Sakti',
                'option_c' => 'Sombrero',
                'option_d' => 'Triangulum',
                'correct_answer' => 'b',
                'category' => 'Galaksi',
                'points' => 10,
            ],
            [
                'question' => 'Planet mana yang dikenal sebagai "Bintang Kejora"?',
                'option_a' => 'Merkurius',
                'option_b' => 'Venus',
                'option_c' => 'Mars',
                'option_d' => 'Jupiter',
                'correct_answer' => 'b',
                'category' => 'Planet',
                'points' => 10,
            ],
        ];

        foreach ($quizzes as $quiz) {
            Quiz::create($quiz);
        }
    }
}