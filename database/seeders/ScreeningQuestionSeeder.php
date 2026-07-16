<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ScreeningQuestion;

class ScreeningQuestionSeeder extends Seeder
{
    public function run(): void
    {
        $questions = [

            // AKADEMIK
            [
                'category' => 'Akademik',
                'question' => 'Saya merasa kesulitan memahami materi perkuliahan.'
            ],
            [
                'category' => 'Akademik',
                'question' => 'Saya sering merasa stres karena tugas kuliah.'
            ],
            [
                'category' => 'Akademik',
                'question' => 'Saya sulit berkonsentrasi saat belajar.'
            ],
            [
                'category' => 'Akademik',
                'question' => 'Nilai kuliah membuat saya tertekan.'
            ],
            [
                'category' => 'Akademik',
                'question' => 'Saya kehilangan motivasi untuk belajar.'
            ],

            // EKONOMI
            [
                'category' => 'Ekonomi',
                'question' => 'Saya kesulitan memenuhi kebutuhan biaya kuliah.'
            ],
            [
                'category' => 'Ekonomi',
                'question' => 'Masalah keuangan membuat saya cemas.'
            ],
            [
                'category' => 'Ekonomi',
                'question' => 'Saya harus bekerja sehingga mengganggu kuliah.'
            ],
            [
                'category' => 'Ekonomi',
                'question' => 'Saya sering memikirkan kondisi ekonomi keluarga.'
            ],
            [
                'category' => 'Ekonomi',
                'question' => 'Saya merasa terbebani oleh biaya hidup.'
            ],

            // LINGKUNGAN
            [
                'category' => 'Lingkungan',
                'question' => 'Saya merasa kurang mendapat dukungan dari teman.'
            ],
            [   
                'category' => 'Lingkungan',
                'question' => 'Saya sering merasa kesepian di lingkungan kampus.'
            ],
            [
                'category' => 'Lingkungan',
                'question' => 'Saya sulit beradaptasi dengan lingkungan baru.'
            ],
            [
                'category' => 'Lingkungan',
                'question' => 'Saya merasa tidak nyaman berada di kampus.'
            ],
            [
                'category' => 'Lingkungan',
                'question' => 'Saya sering mengalami konflik dengan orang sekitar.'
            ],
        ];

        foreach ($questions as $question) {
            ScreeningQuestion::create($question);
        }
    }
}