@extends('layouts.dashboard')


@section('content')



<!-- ==========================
WELCOME MAHASISWA
========================== -->


<div class="welcome-card">


    <div>


        <h1>
            Halo, {{ $user->name }} 👋
        </h1>



        <p>

            Selamat datang di 
            <strong>SiSehat Mahasiswa</strong>.

            <br>

            Platform kesehatan mental mahasiswa
            untuk melakukan skrining,
            konsultasi, dan mendapatkan edukasi kesehatan.

        </p>




        <div style="margin-top:20px">


            <p>

                <strong>
                    NIM :
                </strong>

                {{ $user->nim ?? '-' }}


                <br>


                <strong>
                    Program Studi :
                </strong>

                {{ $user->prodi ?? '-' }}



                <br>


                <strong>
                    Semester :
                </strong>

                {{ $user->semester ?? '-' }}



            </p>


        </div>



    </div>





    <a href="{{ $result 
            ? route('screening.result') 
            : route('screening.index') }}"
       class="btn-primary">


        <i class="bi bi-clipboard2-pulse"></i>


        {{ $result 
            ? 'Lihat Hasil Skrining' 
            : 'Mulai Skrining' }}


    </a>




</div>







<!-- ==========================
INFORMASI UTAMA
========================== -->


<div class="dashboard-grid">





    <!-- STATUS SKRINING -->

    <div class="info-card">


        <i class="bi bi-clipboard-check"></i>



        <h4>
            Status Skrining
        </h4>




        @if($result)


            <h2>
                Selesai
            </h2>


            <p>
                Anda sudah melakukan skrining kesehatan mental.
            </p>



        @else


            <h2>
                Belum
            </h2>


            <p>
                Silakan lakukan skrining terlebih dahulu.
            </p>



        @endif



    </div>








    <!-- HASIL RISIKO -->

    <div class="info-card">


        <i class="bi bi-bar-chart-line"></i>



        <h4>
            Tingkat Risiko
        </h4>




        @if($result)



            <h2>
                {{ $result->risk_level }}
            </h2>


            <p>

                Skor:
                {{ number_format($result->percentage,0) }}%

            </p>



        @else



            <h2>
                -
            </h2>


            <p>
                Belum ada hasil analisis.
            </p>



        @endif



    </div>









    <!-- KONSELING -->


    <div class="info-card">


        <i class="bi bi-chat-dots"></i>



        <h4>
            Konseling
        </h4>




        @if($consultation)



            <h2>
                Aktif
            </h2>


            <p>
                Konsultasi sedang berjalan.
            </p>




        @else



            <h2>
                0
            </h2>


            <p>
                Belum ada konsultasi.
            </p>



        @endif



    </div>





</div>










<!-- ==========================
PROGRESS
========================== -->


<div class="progress-card">


    <div class="progress-header">


        <h3>
            Progress Skrining
        </h3>



        <span>


            {{ $result 
                ? number_format($result->percentage,0) 
                : 0 }}%



        </span>


    </div>





    <div class="progress">


        <div
            class="progress-fill"
            style="width:
            {{ $result ? $result->percentage : 0 }}%;">

        </div>


    </div>



</div>









<!-- ==========================
MENU CEPAT
========================== -->


<h2 class="section-title">

    Menu Cepat

</h2>





<div class="menu-grid">





    <!-- SKRINING -->

    <a href="{{ route('screening.index') }}"
       class="menu-card">


        <i class="bi bi-clipboard2-pulse"></i>


        <h3>
            Skrining
        </h3>


        <p>
            Isi kuesioner kesehatan mental.
        </p>



    </a>









    <!-- HASIL -->

    <a href="{{ route('screening.result') }}"
       class="menu-card">


        <i class="bi bi-bar-chart"></i>


        <h3>
            Hasil Skrining
        </h3>


        <p>
            Lihat hasil analisis kondisi Anda.
        </p>



    </a>









    <!-- KONSELING -->


    <a href="{{ route('consultation.index') }}"
       class="menu-card">


        <i class="bi bi-chat-square-dots"></i>


        <h3>
            Konseling
        </h3>


        <p>
            Konsultasi dengan konselor.
        </p>



    </a>









    <!-- ARTIKEL -->


    <a href="{{ route('article.index') }}"
       class="menu-card">


        <i class="bi bi-journal-text"></i>


        <h3>
            Artikel Edukasi
        </h3>


        <p>
            Baca informasi kesehatan mental mahasiswa.
        </p>



    </a>









    <!-- PROFIL -->


    <a href="{{ route('profile.edit') }}"
       class="menu-card">


        <i class="bi bi-person-circle"></i>


        <h3>
            Profil
        </h3>


        <p>
            Kelola data mahasiswa.
        </p>



    </a>






</div>





@endsection