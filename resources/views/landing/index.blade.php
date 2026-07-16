<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SiSehat Mahasiswa</title>

    @vite([
        'resources/css/app.css',
        'resources/css/landing.css',
        'resources/js/app.js'
    ])

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

</head>

<body>

@include('partials.navbar')

<main>

    {{-- HERO --}}
    <section class="hero">

        <div class="container hero-container">

            <div class="hero-left">

                <div class="badge">
                    💡 PORTAL DETEKSI DINI & KONSELING KAMPUS
                </div>

                <h1>
                    Peduli Kesehatan Mentalmu,
                    <br>
                    Dukung Kelancaran Kuliahmu!
                </h1>

                <p>
                    SiSehat Mahasiswa merupakan platform skrining kesehatan mental
                    yang membantu mahasiswa mengenali kondisi psikologis sejak dini
                    secara aman, cepat, dan berbasis data.
                </p>

                <a href="{{ route('register') }}" class="hero-button">
                    Daftar Akun & Mulai Skrining
                </a>

            </div>

            <div class="hero-right">

                <div class="card">
                    <h2>🛡️ 100% Aman & Rahasia</h2>
                    <p>Seluruh data mahasiswa dienkripsi dan hanya dapat diakses oleh sistem.</p>
                </div>

                <div class="card">
                    <h2>📊 Analisis Berbasis Data</h2>
                    <p>Hasil skrining disajikan dalam bentuk persentase risiko beserta rekomendasi.</p>
                </div>

                <div class="card">
                    <h2>💬 Terhubung Konselor</h2>
                    <p>Konsultasi dengan konselor kampus dapat dilakukan secara mudah.</p>
                </div>

            </div>

        </div>

    </section>


    {{-- MENGAPA MEMILIH --}}
    <section class="about">

        <div class="container about-container">

            <div class="about-left">

                <span class="section-badge">
                    MENGAPA MEMILIH SISEHAT MAHASISWA
                </span>

                <h2>
                    Platform Skrining Kesehatan Mental
                    <br>
                    Khusus Mahasiswa Perguruan Tinggi
                </h2>

                <p class="section-desc">
                    SiSehat Mahasiswa dikembangkan sebagai media skrining awal
                    untuk membantu mahasiswa mengenali kondisi kesehatan mental
                    secara mandiri, cepat, aman, dan rahasia sebelum melakukan
                    konsultasi lebih lanjut.
                </p>

                <div class="feature-item">
                    <div class="icon">🧠</div>
                    <div>
                        <h3>Skrining Mandiri</h3>
                        <p>
                            Mahasiswa dapat melakukan skrining melalui 15 pertanyaan
                            berdasarkan aspek akademik, ekonomi, dan lingkungan sosial.
                        </p>
                    </div>
                </div>

                <div class="feature-item">
                    <div class="icon">📊</div>
                    <div>
                        <h3>Analisis Otomatis</h3>
                        <p>
                            Sistem menampilkan hasil dalam bentuk persentase risiko
                            sehingga mudah dipahami.
                        </p>
                    </div>
                </div>

                <div class="feature-item">
                    <div class="icon">🔒</div>
                    <div>
                        <h3>Privasi Terlindungi</h3>
                        <p>
                            Seluruh data pengguna disimpan dengan standar keamanan
                            yang tinggi.
                        </p>
                    </div>
                </div>

                <div class="feature-item">
                    <div class="icon">💬</div>
                    <div>
                        <h3>Konsultasi Digital</h3>
                        <p>
                            Setelah skrining selesai, mahasiswa dapat memperoleh
                            edukasi dan melakukan konsultasi dengan konselor kampus.
                        </p>
                    </div>
                </div>

            </div>


            <div class="about-right">   

                <div class="stat-card">
                    <h2>97%</h2>
                    <span>Tingkat Akurasi Skrining</span>
                </div>

                <div class="stat-card">
                    <h2>24 Jam</h2>
                    <span>Layanan Konsultasi Digital</span>
                </div>

                <div class="stat-card">
                    <h2>100%</h2>
                    <span>Privasi & Keamanan Data</span>
                </div>

            </div>

        </div>

    </section>

</main>

@include('partials.footer')

</body>

</html>