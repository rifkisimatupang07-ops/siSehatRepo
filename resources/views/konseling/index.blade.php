@extends('layouts.dashboard')


@section('content')


<div class="chat-container">


    <div class="chat-header">


        <div class="chat-profile">


            <div class="chat-avatar">

                <i class="bi bi-person-heart"></i>

            </div>



            <div>


                <h4>
                    Konselor SiSehat
                </h4>



                <small class="online-status">

                    <i class="bi bi-circle-fill"></i>

                    Online

                </small>


            </div>


        </div>


    </div>




    <div class="chat-body" id="chatBody">



        @if($messages->count() == 0)


            <div class="bot-message">


                <div class="bubble">


                    Halo 👋


                    <br><br>


                    Selamat datang di layanan Konseling SiSehat Mahasiswa.


                    <br><br>


                    Silakan ceritakan apa yang sedang Anda rasakan hari ini.


                    <div class="time">

                        {{ now()->timezone('Asia/Jakarta')->format('H:i') }} WIB

                    </div>


                </div>


            </div>


        @endif





        @foreach($messages as $message)



            @if($message->sender == 'user')


                <div class="user-message">


                    <div class="bubble">


                        {{ $message->message }}


                        <div class="time">

                            {{ $message->created_at->timezone('Asia/Jakarta')->format('H:i') }} WIB

                        </div>


                    </div>


                </div>



            @else



                <div class="bot-message">


                    <div class="bubble">


                        {{ $message->message }}


                        <div class="time">

                            {{ $message->created_at->timezone('Asia/Jakarta')->format('H:i') }} WIB

                        </div>


                    </div>


                </div>



            @endif



        @endforeach



    </div>





    <div id="typingBox" class="typing-box" style="display:none;">


        <div class="bubble">


            <div class="typing-animation">

                Konselor sedang mengetik
                <span>.</span>
                <span>.</span>
                <span>.</span>

            </div>


        </div>


    </div>






    <form

        action="{{ route('consultation.send') }}"

        method="POST"

        id="chatForm"

        class="chat-footer">


        @csrf



        <input


            type="text"


            name="message"


            id="message"


            placeholder="Tulis pesan..."


            autocomplete="off"


            required>



        <button type="submit">


            <i class="bi bi-send-fill"></i>


        </button>



    </form>



</div>



@endsection