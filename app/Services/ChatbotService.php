<?php

namespace App\Services;


class ChatbotService
{

    protected array $responses = [


        'stress' => [

            "Saya memahami bahwa tekanan yang Anda rasakan bisa terasa berat. Terima kasih sudah mau bercerita. Apa yang paling membuat Anda merasa tertekan saat ini?",

            "Saya mendengarkan Anda. Banyak mahasiswa mengalami masa sulit ketika menghadapi banyak tuntutan. Boleh ceritakan apa yang sedang terjadi?",

            "Terima kasih sudah terbuka. Perasaan stres adalah hal yang wajar, mari kita coba memahami penyebabnya bersama.",

            "Saya ada di sini untuk mendengarkan. Apakah stres yang Anda alami lebih banyak berasal dari kuliah, keluarga, atau hal lain?",

            "Tidak apa-apa merasa lelah. Mari kita pelan-pelan mencari tahu apa yang membuat pikiran Anda terasa berat."


        ],



        'cemas' => [

            "Saya memahami rasa cemas yang Anda alami. Perasaan tersebut bisa sangat melelahkan. Apa yang paling sering membuat Anda merasa cemas?",

            "Terima kasih sudah berbagi. Saya ingin memahami kondisi Anda lebih jauh. Kapan biasanya rasa cemas itu muncul?",

            "Rasa cemas bukan berarti Anda lemah. Banyak orang mengalami hal serupa ketika menghadapi tekanan.",

            "Saya siap mendengarkan. Apakah ada kejadian tertentu yang membuat kecemasan itu muncul?",

            "Mari kita coba membahasnya perlahan. Apa hal yang paling memenuhi pikiran Anda saat ini?"

        ],



        'takut' => [

            "Saya memahami bahwa rasa takut bisa membuat seseorang merasa tidak nyaman. Boleh ceritakan apa yang membuat Anda takut?",

            "Terima kasih sudah bercerita. Saya ingin memahami apa yang menjadi kekhawatiran Anda.",

            "Tidak apa-apa memiliki rasa takut. Kita bisa mencoba melihat masalahnya satu per satu.",

            "Saya mendengarkan Anda. Apakah rasa takut tersebut berkaitan dengan masa depan, kuliah, atau hal lain?",

            "Mari kita cari tahu bersama apa yang membuat perasaan itu muncul."

        ],



        'sedih' => [

            "Saya turut memahami apa yang Anda rasakan. Terima kasih sudah mempercayakan cerita Anda di sini.",

            "Hari yang berat bisa terjadi pada siapa saja. Boleh ceritakan apa yang membuat Anda merasa sedih?",

            "Saya siap mendengarkan tanpa menghakimi. Ceritakan saja perlahan.",

            "Terima kasih sudah terbuka. Apa yang paling membuat hati Anda terasa berat?",

            "Saya memahami bahwa rasa sedih bisa melelahkan. Mari kita bicarakan bersama."

        ],



        'marah' => [

            "Saya memahami bahwa rasa marah adalah emosi yang wajar. Apa yang membuat Anda merasa marah?",

            "Terima kasih sudah bercerita. Mari kita coba memahami penyebab dari perasaan tersebut.",

            "Saat seseorang merasa marah biasanya ada sesuatu yang sangat mengganggu pikirannya. Apa yang terjadi?",

            "Saya siap mendengarkan. Ceritakan apa yang membuat Anda kesal.",

            "Tidak apa-apa merasa marah. Yang penting kita mencoba memahami dan mengelolanya."

        ],



        'overthinking' => [

            "Saya memahami bahwa terlalu banyak berpikir bisa membuat pikiran terasa sangat lelah. Apa yang sedang sering Anda pikirkan?",

            "Terima kasih sudah berbagi. Apakah pikiran tersebut muncul terutama saat malam hari?",

            "Kadang pikiran yang berulang membuat kita sulit beristirahat. Mari ceritakan apa yang memenuhi pikiran Anda.",

            "Saya mendengarkan Anda. Apa hal yang paling sering muncul dalam pikiran akhir-akhir ini?",

            "Mari kita coba memahami pikiran tersebut bersama-sama."

        ],


    ];
        protected array $keywords = [


        'stress' => [

            'stress',
            'stres',
            'tertekan',
            'tekanan',
            'beban pikiran',
            'beban berat',
            'pusing',
            'capek pikiran'

        ],



        'cemas' => [

            'cemas',
            'khawatir',
            'gelisah',
            'panik',
            'was was',
            'takut gagal',
            'tidak tenang'

        ],



        'takut' => [

            'takut',
            'ketakutan',
            'ragu',
            'khawatir sekali',
            'merasa takut'

        ],



        'sedih' => [

            'sedih',
            'menangis',
            'nangis',
            'kecewa',
            'hancur',
            'down',
            'murung'

        ],



        'marah' => [

            'marah',
            'kesal',
            'emosi',
            'jengkel',
            'sebal',
            'benci'

        ],



        'overthinking' => [

            'overthinking',
            'berpikir terus',
            'kepikiran',
            'pikiran penuh',
            'tidak bisa berhenti berpikir',
            'memikirkan banyak hal'

        ],



        'kuliah' => [

            'kuliah',
            'kampus',
            'semester',
            'tugas',
            'dosen',
            'mata kuliah'

        ],



        'nilai' => [

            'nilai',
            'ipk',
            'ujian',
            'uts',
            'uas',
            'hasil belajar'

        ],



        'keluarga' => [

            'keluarga',
            'ayah',
            'ibu',
            'orang tua',
            'rumah',
            'masalah keluarga'

        ],



        'teman' => [

            'teman',
            'sahabat',
            'sendiri',
            'kesepian',
            'tidak punya teman'

        ],



        'ekonomi' => [

            'uang',
            'biaya',
            'ekonomi',
            'keuangan',
            'kuliah mahal',
            'sulit bayar'

        ],



        'tidur' => [

            'tidur',
            'insomnia',
            'susah tidur',
            'tidak bisa tidur',
            'begadang'

        ],


    ];



    public function reply(string $message): string
    {

        $message = strtolower($message);



        foreach($this->keywords as $intent => $words){


            foreach($words as $keyword){


                if(str_contains($message,$keyword)){


                    if(isset($this->responses[$intent])){


                        return $this->responses[$intent][

                            array_rand(
                                $this->responses[$intent]
                            )

                        ];


                    }


                }


            }


        }
                $default = [

            "Terima kasih sudah bercerita. Saya siap mendengarkan. Bisa ceritakan lebih detail apa yang sedang Anda rasakan?",

            "Saya memahami bahwa mungkin tidak mudah untuk menceritakan hal tersebut. Silakan lanjutkan cerita Anda.",

            "Terima kasih sudah mempercayai layanan konseling SiSehat. Saya akan mendengarkan Anda.",

            "Saya ingin memahami kondisi Anda lebih baik. Apa hal yang paling mengganggu pikiran Anda saat ini?",

            "Tidak apa-apa jika belum menemukan jawabannya sekarang. Mari kita bicarakan perlahan.",

            "Saya ada di sini untuk mendengarkan. Ceritakan apa yang sedang Anda alami.",

            "Setiap perasaan memiliki alasan. Boleh dijelaskan lebih lanjut mengenai keadaan Anda?"

        ];



        return $default[

            array_rand($default)

        ];


    }


}