@extends('layouts.dashboard')

@section('content')

<div class="container-fluid">

    <div class="card shadow-lg border-0 rounded-4 mb-4">

        <div class="card-body text-center p-5">

            <h2 class="fw-bold mb-3">
                📊 Hasil Skrining Kesehatan Mental
            </h2>

            @if($result->risk_level == 'Rendah')

                <span class="badge bg-success fs-5 px-4 py-3">
                    🟢 RISIKO RENDAH
                </span>

            @elseif($result->risk_level == 'Sedang')

                <span class="badge bg-warning text-dark fs-5 px-4 py-3">
                    🟡 RISIKO SEDANG
                </span>

            @else

                <span class="badge bg-danger fs-5 px-4 py-3">
                    🔴 RISIKO TINGGI
                </span>

            @endif


            <h1 class="display-1 fw-bold mt-4 mb-2">

                {{ number_format($result->percentage,0) }}%

            </h1>

            <p class="text-muted">

                Persentase Tingkat Risiko

            </p>

            <div class="progress mt-4"
                 style="height:30px;border-radius:20px;">

                <div
                    class="progress-bar

                    @if($result->risk_level=='Rendah')
                        bg-success
                    @elseif($result->risk_level=='Sedang')
                        bg-warning
                    @else
                        bg-danger
                    @endif"

                    role="progressbar"

                    style="width:{{ $result->percentage }}%">

                    {{ number_format($result->percentage,0) }}%

                </div>

            </div>

        </div>

    </div>



    <div class="row">

        <div class="col-md-4 mb-4">

            <div class="card shadow border-0 rounded-4">

                <div class="card-body text-center">

                    <h4>📚 Akademik</h4>

                    <h1 class="display-5 fw-bold">

                        {{ $result->academic }}

                    </h1>

                    <p>dari 5 Pertanyaan</p>

                    <div class="progress">

                        <div class="progress-bar bg-primary"

                             style="width:{{ ($result->academic/5)*100 }}%">

                        </div>

                    </div>

                </div>

            </div>

        </div>



        <div class="col-md-4 mb-4">

            <div class="card shadow border-0 rounded-4">

                <div class="card-body text-center">

                    <h4>💰 Ekonomi</h4>

                    <h1 class="display-5 fw-bold">

                        {{ $result->economy }}

                    </h1>

                    <p>dari 5 Pertanyaan</p>

                    <div class="progress">

                        <div class="progress-bar bg-warning"

                             style="width:{{ ($result->economy/5)*100 }}%">

                        </div>

                    </div>

                </div>

            </div>

        </div>



        <div class="col-md-4 mb-4">

            <div class="card shadow border-0 rounded-4">

                <div class="card-body text-center">

                    <h4>🌎 Lingkungan</h4>

                    <h1 class="display-5 fw-bold">

                        {{ $result->environment }}

                    </h1>

                    <p>dari 5 Pertanyaan</p>

                    <div class="progress">

                        <div class="progress-bar bg-success"

                             style="width:{{ ($result->environment/5)*100 }}%">

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>



    <div class="card shadow border-0 rounded-4 mt-4">

        <div class="card-body">

            <h3 class="mb-4">

                💡 Rekomendasi

            </h3>

            @if($result->risk_level=="Rendah")

                <div class="alert alert-success">

                    <ul class="mb-0">

                        <li>Pertahankan pola hidup sehat.</li>

                        <li>Tetap menjaga waktu istirahat.</li>

                        <li>Terus membangun hubungan sosial yang baik.</li>

                        <li>Lakukan aktivitas yang membuat Anda bahagia.</li>

                    </ul>

                </div>

            @elseif($result->risk_level=="Sedang")

                <div class="alert alert-warning">

                    <ul class="mb-0">

                        <li>Kurangi tekanan akademik yang berlebihan.</li>

                        <li>Atur jadwal belajar dan waktu istirahat.</li>

                        <li>Ceritakan masalah kepada orang terpercaya.</li>

                        <li>Mulailah berkonsultasi bila diperlukan.</li>

                    </ul>

                </div>

            @else

                <div class="alert alert-danger">

                    <ul class="mb-0">

                        <li>Segera lakukan konsultasi dengan konselor kampus.</li>

                        <li>Jangan memendam masalah sendirian.</li>

                        <li>Hubungi keluarga atau teman dekat.</li>

                        <li>Istirahat yang cukup dan kurangi tekanan berlebih.</li>

                    </ul>

                </div>

            @endif

        </div>

    </div>



    <div class="text-center mt-5 mb-5">

        <a href="{{ route('screening.index') }}"
           class="btn btn-success btn-lg me-3">

            🔄 Isi Skrining Lagi

        </a>

        <a href="{{ route('dashboard') }}"
           class="btn btn-primary btn-lg">

            🏠 Dashboard

        </a>

    </div>

</div>

@endsection