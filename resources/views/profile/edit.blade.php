@extends('layouts.dashboard')


@section('content')


<div class="profile-container">



    <div class="profile-card">



        <div class="profile-header">


            <div class="profile-avatar">

                {{ strtoupper(substr(Auth::user()->name,0,1)) }}

            </div>



            <div>


                <h2>

                    {{ Auth::user()->name }}

                </h2>


                <p>

                    {{ Auth::user()->email }}

                </p>


            </div>



        </div>





        <div class="profile-section">


            <h3>

                Informasi Profil

            </h3>



            @include(
                'profile.partials.update-profile-information-form'
            )


        </div>






        <div class="profile-section">


            <h3>

                Ubah Password

            </h3>



            @include(
                'profile.partials.update-password-form'
            )


        </div>






        <div class="profile-section danger">


            <h3>

                Hapus Akun

            </h3>



            @include(
                'profile.partials.delete-user-form'
            )


        </div>



    </div>



</div>



@endsection