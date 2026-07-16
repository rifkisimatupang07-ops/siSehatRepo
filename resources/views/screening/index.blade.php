@extends('layouts.dashboard')


@section('content')


<div class="container">


    <div class="card shadow-sm border-0 rounded-4">


        <div class="card-body p-5">



            {{-- ==========================
                HALAMAN AWAL SKRINING
            =========================== --}}


            @if(!$started)


                <div class="text-center">


                    <div style="font-size:70px;">
                        🧠
                    </div>



                    <h2 class="fw-bold mb-3">

                        Mulai Skrining Kesehatan Mental

                    </h2>




                    <p class="text-muted">

                        Skrining ini membantu mengenali kondisi kesehatan mental mahasiswa berdasarkan kondisi dalam dua minggu terakhir.

                    </p>



                    <p class="text-muted">

                        Jawablah setiap pertanyaan dengan jujur agar hasil yang diberikan lebih sesuai.

                    </p>




                    <div class="mt-4">


                        <span class="badge bg-primary px-3 py-2">

                            15 Pertanyaan

                        </span>



                        <span class="badge bg-success px-3 py-2">

                            3-5 Menit

                        </span>


                    </div>





                    <a href="{{ route('screening.index',['start'=>1]) }}"

                       class="btn btn-primary btn-lg mt-4 px-5 rounded-pill">


                        Mulai Skrining


                    </a>



                </div>






            {{-- ==========================
                FORM PERTANYAAN
            =========================== --}}


            @else



                {{-- DEBUG JUMLAH PERTANYAAN --}}

                <h5 class="text-danger mb-3">

                    Jumlah Pertanyaan:
                    {{ count($questions ?? []) }}

                </h5>





                <h2 class="mb-2">

                    🧠 Skrining Kesehatan Mental

                </h2>




                <p class="text-muted mb-5">

                    Jawablah seluruh pertanyaan sesuai kondisi Anda dalam dua minggu terakhir.

                </p>






                <form action="{{ route('screening.store') }}" method="POST">


                    @csrf






                    @foreach($questions as $index=>$question)




                        <div class="mb-4">



                            <h6 class="fw-bold text-primary">

                                Pertanyaan {{ $index + 1 }}

                            </h6>




                            <small class="text-muted">

                                Kategori:
                                {{ $question->category }}

                            </small>





                            <p class="mt-2">

                                {{ $question->question }}

                            </p>







                            <div class="form-check">


                                <input

                                    class="form-check-input"

                                    type="radio"

                                    name="question_{{ $question->id }}"

                                    value="1"

                                    required
                                >



                                <label class="form-check-label">

                                    Ya

                                </label>


                            </div>








                            <div class="form-check">


                                <input

                                    class="form-check-input"

                                    type="radio"

                                    name="question_{{ $question->id }}"

                                    value="0"

                                >



                                <label class="form-check-label">

                                    Tidak

                                </label>



                            </div>





                        </div>




                        <hr>




                    @endforeach







                    @if(count($questions ?? []) > 0)



                        <button class="btn btn-primary btn-lg rounded-pill px-5">


                            Simpan Skrining


                        </button>




                    @else



                        <div class="alert alert-warning">


                            Data pertanyaan skrining belum tersedia.


                        </div>



                    @endif





                </form>





            @endif





        </div>


    </div>


</div>



@endsection