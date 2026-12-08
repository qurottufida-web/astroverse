<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QuizController extends Controller
{
    /**
     * Jumlah soal per tingkat.
     * Tingkat 1: 10 soal | Tingkat 2: 15 soal | Tingkat 3: 20 soal + timer
     */
    private const LEVEL_QUESTION_COUNTS = [
        1 => 10,
        2 => 15,
        3 => 20,
    ];

    /**
     * Timer (detik) per soal untuk tiap tingkat. null = tanpa batas waktu.
     */
    private const LEVEL_TIMER_SECONDS = [
        1 => null,
        2 => null,
        3 => 30,
    ];

    /**
     * Halaman pilih tingkat (3 card)
     */
    public function levels()
    {
        return view('quiz.index');
    }

    /**
     * Mainkan kuis sesuai tingkat yang dipilih.
     * Soal selalu diacak ulang setiap kali tingkat ini dibuka/dimainkan lagi.
     */
    public function play($level = 1)
    {
        $level = (int) $level;
        if (!array_key_exists($level, self::LEVEL_QUESTION_COUNTS)) {
            $level = 1;
        }

        $totalQuestions = self::LEVEL_QUESTION_COUNTS[$level];
        $timerSeconds = self::LEVEL_TIMER_SECONDS[$level];

        $allQuestions = $this->getQuestions();
        shuffle($allQuestions); // acak urutan & pilihan soal setiap kali dimainkan
        $questions = array_slice($allQuestions, 0, $totalQuestions);

        return view('quiz.play', compact('questions', 'totalQuestions', 'level', 'timerSeconds'));
    }

    /**
     * Proses jawaban kuis
     */
    public function answer(Request $request)
    {
        $request->validate([
            'quiz_id' => 'required|integer',
            'answer' => 'required|string',
        ]);

        $user = Auth::user();
        $questions = $this->getQuestions();
        $quiz = collect($questions)->firstWhere('id', $request->quiz_id);

        if (!$quiz) {
            return response()->json(['error' => 'Pertanyaan tidak ditemukan'], 404);
        }

        $isCorrect = $request->answer === $quiz['correct_answer'];

        // Normalisasi dulu: kalau kolom points/quiz_score masih NULL di database
        // (belum pernah diisi sama sekali), jadikan 0 supaya tidak pernah
        // mengembalikan null ke frontend, baik jawaban benar maupun salah.
        $user->points = $user->points ?? 0;
        $user->quiz_score = $user->quiz_score ?? 0;

        if ($isCorrect) {
            $user->points += 10;
            $user->quiz_score += 1;
        }

        // Selalu simpan (bukan cuma saat benar) supaya normalisasi null->0
        // di atas juga permanen tersimpan ke database.
        $user->save();
        $user->refresh();

        return response()->json([
            'points' => $user->points,
            'score' => $user->quiz_score,
            'is_correct' => $isCorrect,
            'correct_answer' => $quiz['correct_answer'],
        ]);
    }

    /**
     * Update level akun user (sistem gamifikasi berbasis jumlah jawaban benar,
     * TIDAK SAMA dengan tingkat kesulitan kuis 1/2/3 di atas)
     */
    public function updateLevel(Request $request)
    {
        $request->validate([
            'level' => 'required|integer|min:1|max:10',
        ]);

        $user = Auth::user();
        $user->level = $request->level;
        $user->save();

        return response()->json(['success' => true]);
    }

    /**
     * Data pertanyaan (25 soal tentang tata surya)
     *
     * CATATAN MEDIA SOAL:
     * Setiap soal boleh (opsional) diberi salah satu dari dua key berikut:
     *   - 'image_url' => asset('images/nama-file.jpg')   // untuk gambar
     *   - 'video_url' => asset('media/nama-file.mp4')    // untuk video
     * Kalau video_url diisi, video yang dipakai (video diprioritaskan).
     * Kalau keduanya kosong / tidak ditulis, soal tampil tanpa media seperti biasa.
     *
     * CATATAN 'explanation':
     * Teks singkat yang ditampilkan di popup ketika user menjawab salah
     * (atau waktu habis), untuk menjelaskan kenapa jawaban tersebut yang benar.
     */
    private function getQuestions()
    {
        return [
            [
                'id' => 1,
                'question' => 'Perputaran planet pada porosnya disebut...',
                'option_a' => 'Gravitasi',
                'option_b' => 'Gaya',
                'option_c' => 'Rotasi',
                'option_d' => 'Revolusi',
                'correct_answer' => 'c',
                'explanation' => 'Rotasi adalah perputaran planet pada porosnya sendiri, berbeda dengan revolusi yang merupakan perputaran mengelilingi Matahari.',
            ],
            [
                'id' => 2,
                'question' => 'Planet yang mempunyai lapisan menyerupai cincin adalah...',
                'option_a' => 'Mars',
                'option_b' => 'Uranus',
                'option_c' => 'Jupiter',
                'option_d' => 'Saturnus',
                'correct_answer' => 'd',
                'explanation' => 'Saturnus paling dikenal karena sistem cincinnya yang besar dan jelas terlihat, tersusun dari es dan batuan.',
            ],
            [
                'id' => 3,
                'question' => 'Benda langit yang jatuh dan terbakar di atmosfer bumi adalah...',
                'option_a' => 'Meteor',
                'option_b' => 'Meteorit',
                'option_c' => 'Satelit',
                'option_d' => 'Asteroid',
                'correct_answer' => 'a',
                'explanation' => 'Meteor adalah meteoroid yang terbakar saat memasuki atmosfer Bumi. Jika ada sisa yang sampai ke permukaan, itu baru disebut meteorit.',
            ],
            [
                'id' => 4,
                'question' => 'Apa nama planet terbesar di tata surya?',
                'option_a' => 'Saturnus',
                'option_b' => 'Jupiter',
                'option_c' => 'Uranus',
                'option_d' => 'Neptunus',
                'correct_answer' => 'b',
                'explanation' => 'Jupiter adalah planet terbesar di tata surya, dengan diameter lebih dari 11 kali diameter Bumi.',
                // Contoh: soal ini dikasih gambar. Ganti path sesuai file kamu di public/images/
                'image_url' => asset('images/jupiter.png'),
            ],
            [
                'id' => 5,
                'question' => 'Berapa jumlah planet di tata surya?',
                'option_a' => '7',
                'option_b' => '8',
                'option_c' => '9',
                'option_d' => '10',
                'correct_answer' => 'b',
                'explanation' => 'Tata surya kita memiliki 8 planet resmi sejak Pluto direklasifikasi menjadi planet kerdil pada tahun 2006.',
            ],
            [
                'id' => 6,
                'question' => 'Planet mana yang dikenal sebagai "Planet Merah"?',
                'option_a' => 'Venus',
                'option_b' => 'Jupiter',
                'option_c' => 'Mars',
                'option_d' => 'Merkurius',
                'correct_answer' => 'c',
                'explanation' => 'Mars disebut Planet Merah karena permukaannya banyak mengandung oksida besi (karat) yang memberi warna kemerahan.',
            ],
            [
                'id' => 7,
                'question' => 'Apa nama satelit alami Bumi?',
                'option_a' => 'Titan',
                'option_b' => 'Europa',
                'option_c' => 'Bulan',
                'option_d' => 'Ganymede',
                'correct_answer' => 'c',
                'explanation' => 'Bulan adalah satu-satunya satelit alami Bumi. Titan, Europa, dan Ganymede adalah satelit milik planet lain.',
            ],
            [
                'id' => 8,
                'question' => 'Planet mana yang paling panas di tata surya?',
                'option_a' => 'Merkurius',
                'option_b' => 'Venus',
                'option_c' => 'Bumi',
                'option_d' => 'Mars',
                'correct_answer' => 'b',
                'explanation' => 'Venus adalah planet terpanas karena atmosfernya yang tebal menyebabkan efek rumah kaca yang sangat ekstrem, meski Merkurius lebih dekat ke Matahari.',
            ],
            [
                'id' => 9,
                'question' => 'Apa nama galaksi tempat kita berada?',
                'option_a' => 'Andromeda',
                'option_b' => 'Bima Sakti',
                'option_c' => 'Sombrero',
                'option_d' => 'Triangulum',
                'correct_answer' => 'b',
                'explanation' => 'Tata surya kita berada di galaksi Bima Sakti (Milky Way), salah satu dari miliaran galaksi di alam semesta.',
            ],
            [
                'id' => 10,
                'question' => 'Planet mana yang dikenal sebagai "Bintang Kejora"?',
                'option_a' => 'Merkurius',
                'option_b' => 'Venus',
                'option_c' => 'Mars',
                'option_d' => 'Jupiter',
                'correct_answer' => 'b',
                'explanation' => 'Venus disebut Bintang Kejora karena sangat terang dan mudah terlihat di langit saat senja atau menjelang subuh.',
            ],
            [
                'id' => 11,
                'question' => 'Apa nama bintang terdekat dengan Bumi?',
                'option_a' => 'Proxima Centauri',
                'option_b' => 'Alpha Centauri',
                'option_c' => 'Matahari',
                'option_d' => 'Sirius',
                'correct_answer' => 'c',
                'explanation' => 'Matahari adalah bintang yang paling dekat dengan Bumi dan menjadi pusat tata surya kita.',
            ],
            [
                'id' => 12,
                'question' => 'Berapa lama waktu yang dibutuhkan Bumi untuk mengelilingi Matahari?',
                'option_a' => '365 hari',
                'option_b' => '300 hari',
                'option_c' => '400 hari',
                'option_d' => '200 hari',
                'correct_answer' => 'a',
                'explanation' => 'Bumi membutuhkan waktu sekitar 365 hari (satu tahun) untuk menyelesaikan satu kali revolusi mengelilingi Matahari.',
            ],
            [
                'id' => 13,
                'question' => 'Planet mana yang memiliki gunung tertinggi di tata surya?',
                'option_a' => 'Venus',
                'option_b' => 'Mars',
                'option_c' => 'Bumi',
                'option_d' => 'Merkurius',
                'correct_answer' => 'b',
                'explanation' => 'Mars memiliki Olympus Mons, gunung berapi tertinggi yang diketahui di seluruh tata surya.',
            ],
            [
                'id' => 14,
                'question' => 'Apa nama gunung tertinggi di Mars?',
                'option_a' => 'Everest',
                'option_b' => 'Olympus Mons',
                'option_c' => 'Kilimanjaro',
                'option_d' => 'Fuji',
                'correct_answer' => 'b',
                'explanation' => 'Olympus Mons adalah gunung berapi raksasa di Mars, tingginya sekitar tiga kali lipat Gunung Everest.',
            ],
            [
                'id' => 15,
                'question' => 'Planet mana yang memiliki cincin terindah?',
                'option_a' => 'Jupiter',
                'option_b' => 'Saturnus',
                'option_c' => 'Uranus',
                'option_d' => 'Neptunus',
                'correct_answer' => 'b',
                'explanation' => 'Saturnus terkenal memiliki sistem cincin paling menonjol dan indah dibanding planet lain.',
                // Contoh: soal ini dikasih video. Ganti path sesuai file kamu di public/media/
                'video_url' => asset('media/Planet Names.mp4'),
            ],
            [
                'id' => 16,
                'question' => 'Apa nama planet yang berotasi menyamping?',
                'option_a' => 'Uranus',
                'option_b' => 'Neptunus',
                'option_c' => 'Saturnus',
                'option_d' => 'Pluto',
                'correct_answer' => 'a',
                'explanation' => 'Uranus memiliki kemiringan sumbu rotasi sekitar 98 derajat, sehingga seolah-olah "berguling" mengelilingi Matahari.',
            ],
            [
                'id' => 17,
                'question' => 'Berapa persen permukaan Bumi yang tertutup air?',
                'option_a' => '50%',
                'option_b' => '60%',
                'option_c' => '71%',
                'option_d' => '80%',
                'correct_answer' => 'c',
                'explanation' => 'Sekitar 71% permukaan Bumi tertutup air, itulah sebabnya Bumi dijuluki Planet Biru.',
            ],
            [
                'id' => 18,
                'question' => 'Apa nama lapisan terluar Bumi?',
                'option_a' => 'Mantel',
                'option_b' => 'Kerak',
                'option_c' => 'Inti',
                'option_d' => 'Atmosfer',
                'correct_answer' => 'b',
                'explanation' => 'Kerak (crust) adalah lapisan terluar dan paling tipis dari struktur padat Bumi, tempat kita berpijak.',
            ],
            [
                'id' => 19,
                'question' => 'Planet mana yang memiliki suhu permukaan paling panas?',
                'option_a' => 'Merkurius',
                'option_b' => 'Venus',
                'option_c' => 'Bumi',
                'option_d' => 'Mars',
                'correct_answer' => 'b',
                'explanation' => 'Venus memiliki suhu permukaan tertinggi di tata surya akibat efek rumah kaca dari atmosfer karbon dioksidanya yang sangat tebal.',
            ],
            [
                'id' => 20,
                'question' => 'Apa yang dimaksud dengan rotasi planet?',
                'option_a' => 'Perputaran planet mengelilingi Matahari',
                'option_b' => 'Perputaran planet pada porosnya',
                'option_c' => 'Gerakan planet menjauh dari Matahari',
                'option_d' => 'Gerakan planet mendekati Matahari',
                'correct_answer' => 'b',
                'explanation' => 'Rotasi adalah perputaran sebuah planet pada porosnya sendiri, yang menyebabkan pergantian siang dan malam.',
            ],
            [
                'id' => 21,
                'question' => 'Planet mana yang memiliki jumlah bulan terbanyak?',
                'option_a' => 'Jupiter',
                'option_b' => 'Saturnus',
                'option_c' => 'Uranus',
                'option_d' => 'Neptunus',
                'correct_answer' => 'b',
                'explanation' => 'Saturnus tercatat memiliki jumlah bulan (satelit alami) terbanyak yang telah dikonfirmasi di antara planet-planet tata surya.',
            ],
            [
                'id' => 22,
                'question' => 'Apa nama asteroid terbesar di tata surya?',
                'option_a' => 'Ceres',
                'option_b' => 'Vesta',
                'option_c' => 'Pallas',
                'option_d' => 'Hygiea',
                'correct_answer' => 'a',
                'explanation' => 'Ceres adalah objek terbesar di sabuk asteroid, bahkan diklasifikasikan juga sebagai planet kerdil.',
            ],
            [
                'id' => 23,
                'question' => 'Berapa suhu permukaan Matahari?',
                'option_a' => '3.000°C',
                'option_b' => '5.500°C',
                'option_c' => '10.000°C',
                'option_d' => '15.000°C',
                'correct_answer' => 'b',
                'explanation' => 'Suhu permukaan (fotosfer) Matahari sekitar 5.500°C, jauh lebih dingin dibanding inti Matahari yang jutaan derajat.',
            ],
            [
                'id' => 24,
                'question' => 'Apa yang menyebabkan terjadinya pasang surut air laut?',
                'option_a' => 'Angin',
                'option_b' => 'Gravitasi Bulan',
                'option_c' => 'Gravitasi Matahari',
                'option_d' => 'Rotasi Bumi',
                'correct_answer' => 'b',
                'explanation' => 'Gravitasi Bulan adalah penyebab utama pasang surut air laut, meski gravitasi Matahari juga punya pengaruh lebih kecil.',
            ],
            [
                'id' => 25,
                'question' => 'Planet mana yang dikenal sebagai "Planet Biru"?',
                'option_a' => 'Bumi',
                'option_b' => 'Neptunus',
                'option_c' => 'Uranus',
                'option_d' => 'Venus',
                'correct_answer' => 'a',
                'explanation' => 'Bumi dijuluki Planet Biru karena sebagian besar permukaannya tertutup air yang tampak biru dari luar angkasa.',
            ],
        ];
    }
}