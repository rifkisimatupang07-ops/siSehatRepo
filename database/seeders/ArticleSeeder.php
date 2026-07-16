<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Article;


class ArticleSeeder extends Seeder
{

    public function run(): void
    {

        Article::insert([


            // =====================================
            // AKADEMIK 1
            // =====================================


            [

                'title' => 'Mengatasi Stres Akademik pada Mahasiswa',

                'category' => 'Akademik',

                'author' => 'Tim SiSehat Mahasiswa',

                'read_time' => '8 menit',

                'excerpt' => 'Stres akademik merupakan salah satu masalah yang sering dialami mahasiswa akibat tekanan tugas, ujian, dan tuntutan pencapaian akademik.',


                'content' =>
                "Stres akademik adalah kondisi ketika mahasiswa merasa kesulitan menghadapi tuntutan perkuliahan yang melebihi kemampuan dirinya.\n\n

                Tugas yang menumpuk, jadwal kuliah yang padat, target nilai tinggi, serta tekanan dari lingkungan dapat menjadi penyebab munculnya stres.\n\n

                Stres dalam tingkat tertentu sebenarnya dapat membantu seseorang menjadi lebih termotivasi. Namun, apabila berlangsung terlalu lama dan tidak dikelola dengan baik, stres dapat berdampak pada kesehatan mental maupun fisik.\n\n

                Beberapa tanda stres akademik antara lain sulit berkonsentrasi, kehilangan motivasi belajar, mudah merasa cemas, gangguan tidur, dan merasa tidak mampu menyelesaikan tanggung jawab.\n\n

                Untuk mengatasi stres akademik, mahasiswa dapat mulai dengan membuat daftar prioritas tugas, mengatur waktu belajar secara realistis, dan memberikan waktu istirahat bagi tubuh.\n\n

                Selain itu, menjaga komunikasi dengan teman, keluarga, atau konselor kampus dapat membantu mengurangi beban pikiran.\n\n

                Ingat bahwa keberhasilan akademik bukan hanya tentang mendapatkan nilai tinggi, tetapi juga tentang menjaga keseimbangan kehidupan dan kesehatan mental.",


                'created_at'=>now(),

                'updated_at'=>now()

            ],





            // =====================================
            // AKADEMIK 2
            // =====================================


            [

                'title'=>'Manajemen Waktu Efektif untuk Mahasiswa Produktif',

                'category'=>'Akademik',

                'author'=>'Tim SiSehat Mahasiswa',

                'read_time'=>'7 menit',

                'excerpt'=>'Mengatur waktu dengan baik membantu mahasiswa menyelesaikan tanggung jawab akademik tanpa mengalami tekanan berlebihan.',


                'content'=>
                "Manajemen waktu merupakan kemampuan mengatur aktivitas agar setiap kegiatan dapat berjalan secara terarah.\n\n

                Banyak mahasiswa mengalami kesulitan karena harus membagi waktu antara kuliah, organisasi, pekerjaan, keluarga, dan kehidupan sosial.\n\n

                Tanpa perencanaan yang baik, pekerjaan dapat menumpuk sehingga menyebabkan stres dan menurunnya produktivitas.\n\n

                Salah satu cara mengelola waktu adalah dengan membuat jadwal harian atau mingguan. Tuliskan kegiatan yang harus dilakukan dan tentukan prioritas berdasarkan tingkat kepentingannya.\n\n

                Hindari kebiasaan menunda pekerjaan. Menyelesaikan tugas sedikit demi sedikit akan terasa lebih ringan dibandingkan mengerjakan semuanya mendekati batas waktu.\n\n

                Mahasiswa juga perlu memahami bahwa istirahat merupakan bagian dari produktivitas. Tubuh dan pikiran membutuhkan waktu untuk memulihkan energi.",


                'created_at'=>now(),

                'updated_at'=>now()

            ],






            // =====================================
            // AKADEMIK 3
            // =====================================


            [

                'title'=>'Menghadapi Tekanan Nilai dan Ujian',

                'category'=>'Akademik',

                'author'=>'Tim SiSehat Mahasiswa',

                'read_time'=>'7 menit',

                'excerpt'=>'Tekanan mendapatkan nilai tinggi dapat mempengaruhi kondisi mental mahasiswa. Kenali cara menghadapi tekanan akademik.',


                'content'=>
                "Nilai merupakan salah satu bagian dari proses pendidikan, tetapi bukan satu-satunya ukuran kemampuan seseorang.\n\n

                Banyak mahasiswa merasa takut gagal ketika menghadapi ujian atau mendapatkan hasil yang tidak sesuai harapan.\n\n

                Perasaan kecewa adalah hal yang wajar, tetapi mahasiswa perlu belajar melihat kegagalan sebagai proses pembelajaran.\n\n

                Fokuslah pada perkembangan diri, bukan hanya membandingkan pencapaian dengan orang lain.\n\n

                Persiapan ujian yang baik dapat dilakukan dengan belajar secara bertahap, membuat catatan, berdiskusi, dan menjaga pola tidur.\n\n

                Kesehatan mental tetap harus menjadi prioritas karena pikiran yang sehat membantu proses belajar menjadi lebih efektif.",


                'created_at'=>now(),

                'updated_at'=>now()

            ],






            // =====================================
            // AKADEMIK 4
            // =====================================


            [

                'title'=>'Mengenali Burnout Akademik pada Mahasiswa',

                'category'=>'Akademik',

                'author'=>'Tim SiSehat Mahasiswa',

                'read_time'=>'9 menit',

                'excerpt'=>'Burnout akademik dapat membuat mahasiswa kehilangan energi, motivasi, dan minat dalam menjalani perkuliahan.',


                'content'=>
                "Burnout akademik adalah kondisi kelelahan mental dan emosional akibat tekanan akademik yang berlangsung terus menerus.\n\n

                Mahasiswa yang mengalami burnout biasanya merasa sangat lelah, kehilangan semangat belajar, sulit fokus, dan merasa pekerjaan akademik tidak memiliki arti.\n\n

                Penyebab burnout dapat berasal dari beban tugas yang berlebihan, kurangnya waktu istirahat, tekanan lingkungan, maupun ekspektasi yang terlalu tinggi terhadap diri sendiri.\n\n

                Pencegahan burnout dapat dilakukan dengan mengatur keseimbangan antara belajar dan kehidupan pribadi.\n\n

                Luangkan waktu untuk melakukan aktivitas yang menyenangkan, menjaga kesehatan fisik, dan berbicara dengan orang yang dipercaya ketika mengalami tekanan.\n\n

                Meminta bantuan bukan berarti gagal. Justru menunjukkan bahwa seseorang peduli terhadap dirinya sendiri.",


                'created_at'=>now(),

                'updated_at'=>now()

            ],





            // =====================================
            // AKADEMIK 5
            // =====================================


            [

                'title'=>'Strategi Belajar Sehat dan Efektif',

                'category'=>'Akademik',

                'author'=>'Tim SiSehat Mahasiswa',

                'read_time'=>'8 menit',

                'excerpt'=>'Belajar efektif tidak hanya membutuhkan waktu lama, tetapi membutuhkan strategi yang tepat.',


                'content'=>
                "Setiap mahasiswa memiliki cara belajar yang berbeda. Oleh karena itu penting menemukan metode belajar yang sesuai dengan kebutuhan pribadi.\n\n

                Belajar efektif dapat dilakukan dengan membuat tujuan belajar yang jelas sebelum memulai kegiatan.\n\n

                Gunakan metode seperti membuat rangkuman, latihan soal, diskusi kelompok, atau menjelaskan kembali materi yang telah dipelajari.\n\n

                Lingkungan belajar juga mempengaruhi konsentrasi. Pilih tempat yang nyaman dan minim gangguan.\n\n

                Jangan melupakan kebutuhan dasar seperti makan dengan baik, tidur cukup, dan melakukan aktivitas fisik.\n\n

                Dengan strategi belajar yang sehat, mahasiswa dapat meningkatkan kemampuan akademik sekaligus menjaga kesehatan mental.",


                'created_at'=>now(),

                'updated_at'=>now()

            ],

// =====================================
// EKONOMI 1
// =====================================

[

'title'=>'Mengelola Keuangan Mahasiswa dengan Bijak',

'category'=>'Ekonomi',

'author'=>'Tim SiSehat Mahasiswa',

'read_time'=>'8 menit',

'excerpt'=>'Kemampuan mengatur keuangan membantu mahasiswa memenuhi kebutuhan tanpa mengalami tekanan finansial yang berlebihan.',


'content'=>
"Masalah keuangan merupakan salah satu faktor yang dapat mempengaruhi kesehatan mental mahasiswa.

Banyak mahasiswa harus mengatur berbagai kebutuhan seperti biaya makan, transportasi, kebutuhan kuliah, tempat tinggal, hingga kebutuhan pribadi.

Tanpa pengelolaan yang baik, kondisi keuangan dapat menyebabkan rasa cemas dan tekanan.

Langkah pertama dalam mengatur keuangan adalah mengetahui pemasukan dan pengeluaran setiap bulan.

Buatlah daftar kebutuhan utama dan bedakan antara kebutuhan dengan keinginan.

Mahasiswa dapat menggunakan metode sederhana seperti membuat anggaran mingguan agar pengeluaran lebih mudah dikontrol.

Selain itu, hindari kebiasaan membeli sesuatu secara impulsif hanya karena mengikuti tren.

Membangun kebiasaan finansial yang sehat sejak masa kuliah dapat membantu mahasiswa menjadi lebih mandiri dan bertanggung jawab.

Mengelola uang bukan berarti membatasi diri secara berlebihan, tetapi memahami prioritas agar kehidupan berjalan lebih seimbang.",


'created_at'=>now(),

'updated_at'=>now()

],



// =====================================
// EKONOMI 2
// =====================================


[

'title'=>'Dampak Masalah Finansial terhadap Kesehatan Mental Mahasiswa',

'category'=>'Ekonomi',

'author'=>'Tim SiSehat Mahasiswa',

'read_time'=>'9 menit',

'excerpt'=>'Masalah ekonomi dapat memberikan tekanan psikologis sehingga penting bagi mahasiswa memahami hubungan antara kondisi finansial dan kesehatan mental.',


'content'=>
"Masalah finansial tidak hanya berdampak pada kondisi ekonomi seseorang, tetapi juga dapat mempengaruhi kesehatan mental.

Mahasiswa yang mengalami kesulitan keuangan dapat merasa khawatir, takut, kehilangan fokus belajar, bahkan mengalami gangguan tidur.

Tekanan tersebut dapat muncul ketika seseorang merasa tidak mampu memenuhi kebutuhan atau membandingkan kondisi dirinya dengan orang lain.

Penting untuk memahami bahwa setiap mahasiswa memiliki kondisi ekonomi yang berbeda.

Ketika mengalami masalah finansial, langkah pertama yang dapat dilakukan adalah mengidentifikasi masalah secara jelas.

Buat perencanaan keuangan, cari informasi mengenai bantuan pendidikan, beasiswa, atau layanan kampus yang tersedia.

Selain itu, jangan menyimpan masalah sendirian.

Berbicara dengan orang terpercaya dapat membantu mengurangi beban pikiran.

Kesehatan mental dan kondisi finansial saling berhubungan sehingga keduanya perlu mendapatkan perhatian.",


'created_at'=>now(),

'updated_at'=>now()

],




// =====================================
// EKONOMI 3
// =====================================


[

'title'=>'Cara Membuat Anggaran Bulanan untuk Mahasiswa',

'category'=>'Ekonomi',

'author'=>'Tim SiSehat Mahasiswa',

'read_time'=>'7 menit',

'excerpt'=>'Anggaran sederhana dapat membantu mahasiswa mengontrol pengeluaran dan menghindari masalah keuangan.',


'content'=>
"Membuat anggaran bulanan merupakan kebiasaan sederhana yang memiliki banyak manfaat.

Dengan anggaran, mahasiswa dapat mengetahui ke mana uang digunakan setiap bulan.

Mulailah dengan mencatat seluruh pemasukan seperti uang saku, pendapatan pekerjaan sampingan, atau bantuan pendidikan.

Setelah itu, catat kebutuhan utama seperti makanan, transportasi, internet, buku, dan biaya kuliah.

Pisahkan juga dana untuk kebutuhan darurat.

Kesalahan yang sering terjadi adalah menghabiskan uang terlebih dahulu kemudian baru memikirkan kebutuhan lainnya.

Dengan membuat rencana sejak awal, mahasiswa dapat mengambil keputusan finansial dengan lebih baik.

Anggaran bukan aturan yang membatasi kebebasan, tetapi alat untuk membantu mencapai tujuan.

Kebiasaan mengatur uang sejak kuliah dapat menjadi bekal penting untuk masa depan.",


'created_at'=>now(),

'updated_at'=>now()

],




// =====================================
// EKONOMI 4
// =====================================


[

'title'=>'Mengatasi Kecemasan Karena Masalah Biaya Kuliah',

'category'=>'Ekonomi',

'author'=>'Tim SiSehat Mahasiswa',

'read_time'=>'8 menit',

'excerpt'=>'Kekhawatiran mengenai biaya pendidikan dapat menjadi sumber stres. Kenali cara mengelola kecemasan tersebut.',


'content'=>
"Biaya pendidikan merupakan salah satu hal yang sering menjadi perhatian mahasiswa.

Kekhawatiran mengenai pembayaran kuliah, kebutuhan akademik, atau biaya hidup dapat menimbulkan tekanan.

Ketika mengalami kondisi tersebut, penting untuk tidak langsung menyalahkan diri sendiri.

Cobalah memahami situasi secara rasional dan mencari solusi yang tersedia.

Mahasiswa dapat mencari informasi mengenai beasiswa, program bantuan pendidikan, atau kesempatan kerja yang sesuai.

Selain solusi finansial, menjaga kondisi mental juga penting.

Lakukan aktivitas yang membantu mengurangi stres seperti berolahraga, berbicara dengan teman, atau melakukan kegiatan yang menyenangkan.

Masalah ekonomi dapat terasa berat, tetapi dengan perencanaan dan dukungan yang tepat, mahasiswa dapat melewatinya.",


'created_at'=>now(),

'updated_at'=>now()

],




// =====================================
// EKONOMI 5
// =====================================


[

'title'=>'Pentingnya Literasi Keuangan bagi Mahasiswa',

'category'=>'Ekonomi',

'author'=>'Tim SiSehat Mahasiswa',

'read_time'=>'8 menit',

'excerpt'=>'Literasi keuangan membantu mahasiswa membuat keputusan ekonomi yang lebih baik dan bertanggung jawab.',


'content'=>
"Literasi keuangan adalah kemampuan memahami dan mengelola berbagai aspek keuangan dalam kehidupan sehari-hari.

Bagi mahasiswa, kemampuan ini sangat penting karena masa kuliah merupakan tahap awal belajar mandiri.

Mahasiswa yang memiliki literasi keuangan baik akan lebih mampu membuat keputusan mengenai penggunaan uang.

Contohnya adalah memahami kebutuhan, menghindari hutang yang tidak diperlukan, dan mempersiapkan dana untuk kebutuhan penting.

Kurangnya pemahaman finansial dapat menyebabkan pengeluaran tidak terkontrol dan meningkatkan risiko stres.

Belajar mengenai keuangan tidak harus dimulai dari hal besar.

Kebiasaan sederhana seperti mencatat pengeluaran, membuat target tabungan, dan mengevaluasi kebiasaan belanja sudah merupakan langkah positif.

Dengan kemampuan finansial yang baik, mahasiswa dapat menjalani kehidupan kampus dengan lebih tenang dan percaya diri.",


'created_at'=>now(),

'updated_at'=>now()

],
// =====================================
// LINGKUNGAN 1
// =====================================

[

'title'=>'Membangun Lingkungan Kampus yang Sehat',

'category'=>'Lingkungan',

'author'=>'Tim SiSehat Mahasiswa',

'read_time'=>'8 menit',

'excerpt'=>'Lingkungan kampus yang sehat dapat mendukung perkembangan akademik dan kesehatan mental mahasiswa.',


'content'=>
"Lingkungan memiliki pengaruh besar terhadap kehidupan mahasiswa.

Kampus bukan hanya tempat untuk belajar, tetapi juga tempat membangun hubungan sosial dan mengembangkan diri.

Lingkungan kampus yang positif dapat membantu mahasiswa merasa aman, nyaman, dan memiliki dukungan ketika menghadapi masalah.

Sebaliknya, lingkungan yang penuh tekanan dapat meningkatkan risiko stres dan masalah psikologis.

Mahasiswa dapat ikut menciptakan lingkungan sehat dengan menghargai orang lain, menjaga komunikasi yang baik, dan berpartisipasi dalam kegiatan positif.

Hal sederhana seperti membantu teman, mendengarkan orang lain, dan menghindari perilaku negatif dapat memberikan dampak besar.

Lingkungan yang sehat dibangun melalui kerja sama seluruh anggota kampus.

Ketika mahasiswa merasa diterima dan didukung, proses belajar juga dapat berjalan lebih optimal.",


'created_at'=>now(),

'updated_at'=>now()

],




// =====================================
// LINGKUNGAN 2
// =====================================


[

'title'=>'Menghadapi Toxic Relationship di Lingkungan Kampus',

'category'=>'Lingkungan',

'author'=>'Tim SiSehat Mahasiswa',

'read_time'=>'9 menit',

'excerpt'=>'Hubungan yang tidak sehat dapat mempengaruhi kepercayaan diri dan kondisi mental mahasiswa.',


'content'=>
"Hubungan sosial merupakan bagian penting dalam kehidupan mahasiswa.

Teman, pasangan, dan lingkungan sekitar dapat memberikan dukungan emosional.

Namun, tidak semua hubungan memberikan dampak positif.

Toxic relationship adalah hubungan yang membuat seseorang merasa tertekan, tidak dihargai, dikendalikan, atau terus merasa bersalah.

Beberapa tanda hubungan tidak sehat antara lain komunikasi yang buruk, kurangnya rasa hormat, manipulasi, dan membuat seseorang kehilangan kepercayaan diri.

Mahasiswa perlu memahami bahwa hubungan yang baik seharusnya memberikan rasa aman dan saling menghargai.

Jika berada dalam hubungan yang tidak sehat, cobalah berbicara secara terbuka atau mencari dukungan dari orang terpercaya.

Menjaga kesehatan mental juga berarti menjaga hubungan yang memberikan pengaruh positif dalam kehidupan.",


'created_at'=>now(),

'updated_at'=>now()

],




// =====================================
// LINGKUNGAN 3
// =====================================


[

'title'=>'Pentingnya Dukungan Sosial bagi Kesehatan Mental Mahasiswa',

'category'=>'Lingkungan',

'author'=>'Tim SiSehat Mahasiswa',

'read_time'=>'8 menit',

'excerpt'=>'Dukungan dari lingkungan sekitar membantu mahasiswa menghadapi tekanan dan tantangan kehidupan perkuliahan.',


'content'=>
"Dukungan sosial merupakan salah satu faktor penting dalam menjaga kesehatan mental.

Mahasiswa yang memiliki hubungan positif dengan orang lain biasanya lebih mampu menghadapi tekanan.

Dukungan dapat berasal dari keluarga, teman, dosen, organisasi mahasiswa, maupun komunitas.

Terkadang seseorang hanya membutuhkan tempat untuk bercerita dan merasa didengarkan.

Jangan menunggu masalah menjadi terlalu berat sebelum mencari bantuan.

Membangun hubungan yang sehat dapat dilakukan dengan menjaga komunikasi, menghargai perbedaan, dan memberikan dukungan kepada orang lain.

Lingkungan yang saling mendukung dapat menciptakan suasana kampus yang lebih nyaman.

Setiap mahasiswa memiliki peran dalam menciptakan budaya peduli terhadap kesehatan mental.",


'created_at'=>now(),

'updated_at'=>now()

],




// =====================================
// LINGKUNGAN 4
// =====================================


[

'title'=>'Mengatasi Bullying di Lingkungan Kampus',

'category'=>'Lingkungan',

'author'=>'Tim SiSehat Mahasiswa',

'read_time'=>'9 menit',

'excerpt'=>'Bullying dapat memberikan dampak serius terhadap kesehatan mental mahasiswa sehingga perlu dicegah bersama.',


'content'=>
"Bullying merupakan perilaku yang dilakukan secara sengaja untuk menyakiti, merendahkan, atau memberikan tekanan kepada orang lain.

Meskipun sering dianggap sebagai candaan, tindakan tertentu dapat memberikan dampak besar bagi korban.

Bullying dapat terjadi dalam berbagai bentuk seperti ucapan yang menyakitkan, penghinaan, pengucilan sosial, maupun tindakan melalui media digital.

Dampaknya dapat berupa rasa takut, kehilangan kepercayaan diri, stres, bahkan gangguan kesehatan mental.

Pencegahan bullying membutuhkan kesadaran bersama.

Mahasiswa dapat berperan dengan tidak ikut melakukan bullying, mendukung korban, dan melaporkan tindakan yang merugikan.

Kampus yang aman adalah lingkungan yang menghargai setiap individu tanpa melihat perbedaan latar belakang.

Sikap saling menghormati menjadi dasar terciptanya lingkungan pendidikan yang sehat.",


'created_at'=>now(),

'updated_at'=>now()

],




// =====================================
// LINGKUNGAN 5
// =====================================


[

'title'=>'Membangun Relasi Positif dan Sehat di Kampus',

'category'=>'Lingkungan',

'author'=>'Tim SiSehat Mahasiswa',

'read_time'=>'8 menit',

'excerpt'=>'Relasi positif membantu mahasiswa berkembang secara akademik maupun emosional.',


'content'=>
"Masa kuliah merupakan kesempatan untuk membangun berbagai hubungan sosial.

Relasi yang sehat dapat memberikan dukungan, motivasi, dan pengalaman berharga.

Hubungan positif dibangun melalui komunikasi yang baik, rasa saling menghargai, dan kepercayaan.

Mahasiswa dapat memulai dengan menjadi pendengar yang baik dan menghormati pendapat orang lain.

Selain membangun hubungan dengan teman, penting juga menjaga hubungan profesional dengan dosen dan lingkungan akademik.

Relasi yang sehat bukan berarti selalu memiliki pendapat yang sama, tetapi mampu menghargai perbedaan.

Dengan lingkungan sosial yang positif, mahasiswa dapat merasa lebih nyaman menjalani proses perkuliahan.

Kesehatan mental akan lebih terjaga ketika seseorang memiliki hubungan yang memberikan rasa aman dan dukungan.",


'created_at'=>now(),

'updated_at'=>now()

],
        ]);

    }

}
