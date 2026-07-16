<x-guest-layout>

    <form method="POST" action="{{ route('register') }}">

        @csrf


        <!-- Nama Lengkap -->
        <div>

            <x-input-label 
                for="name" 
                :value="__('Nama Lengkap')" 
            />

            <x-text-input 
                id="name"
                class="block mt-1 w-full"
                type="text"
                name="name"
                :value="old('name')"
                required
                autofocus
                autocomplete="name"
            />

            <x-input-error 
                :messages="$errors->get('name')" 
                class="mt-2" 
            />

        </div>




        <!-- NIM -->
        <div class="mt-4">

            <x-input-label 
                for="nim" 
                :value="__('NIM')" 
            />

            <x-text-input 
                id="nim"
                class="block mt-1 w-full"
                type="text"
                name="nim"
                :value="old('nim')"
                required
            />

            <x-input-error 
                :messages="$errors->get('nim')" 
                class="mt-2" 
            />

        </div>





        <!-- Program Studi -->
        <div class="mt-4">

            <x-input-label 
                for="prodi" 
                :value="__('Program Studi')" 
            />


            <x-text-input 
                id="prodi"
                class="block mt-1 w-full"
                type="text"
                name="prodi"
                :value="old('prodi')"
                required
            />


            <x-input-error 
                :messages="$errors->get('prodi')" 
                class="mt-2" 
            />

        </div>






        <!-- Semester -->
        <div class="mt-4">

            <x-input-label 
                for="semester" 
                :value="__('Semester')" 
            />


            <select 
                id="semester"
                name="semester"
                class="block mt-1 w-full border-gray-300 rounded-md shadow-sm"
                required
            >

                <option value="">
                    Pilih Semester
                </option>


                @for($i = 1; $i <= 14; $i++)

                    <option 
                        value="{{ $i }}"
                        {{ old('semester') == $i ? 'selected' : '' }}
                    >
                        Semester {{ $i }}
                    </option>

                @endfor


            </select>



            <x-input-error 
                :messages="$errors->get('semester')" 
                class="mt-2" 
            />


        </div>








        <!-- Email -->
        <div class="mt-4">

            <x-input-label 
                for="email" 
                :value="__('Email')" 
            />


            <x-text-input 
                id="email"
                class="block mt-1 w-full"
                type="email"
                name="email"
                :value="old('email')"
                required
                autocomplete="username"
            />


            <x-input-error 
                :messages="$errors->get('email')" 
                class="mt-2" 
            />

        </div>








        <!-- Password -->
        <div class="mt-4">


            <x-input-label 
                for="password" 
                :value="__('Password')" 
            />



            <x-text-input 
                id="password"
                class="block mt-1 w-full"
                type="password"
                name="password"
                required
                autocomplete="new-password"
            />



            <x-input-error 
                :messages="$errors->get('password')" 
                class="mt-2" 
            />


        </div>









        <!-- Konfirmasi Password -->
        <div class="mt-4">


            <x-input-label 
                for="password_confirmation" 
                :value="__('Konfirmasi Password')" 
            />



            <x-text-input 
                id="password_confirmation"
                class="block mt-1 w-full"
                type="password"
                name="password_confirmation"
                required
                autocomplete="new-password"
            />



            <x-input-error 
                :messages="$errors->get('password_confirmation')" 
                class="mt-2" 
            />


        </div>







        <div class="flex items-center justify-end mt-4">


            <a 
                class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                href="{{ route('login') }}"
            >

                {{ __('Sudah terdaftar?') }}

            </a>




            <x-primary-button class="ms-4">

                {{ __('Daftar') }}

            </x-primary-button>



        </div>


    </form>


</x-guest-layout>