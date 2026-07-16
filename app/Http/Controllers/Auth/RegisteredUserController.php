<?php

namespace App\Http\Controllers\Auth;


use App\Http\Controllers\Controller;

use App\Models\User;

use Illuminate\Auth\Events\Registered;

use Illuminate\Http\RedirectResponse;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;

use Illuminate\Support\Facades\Hash;

use Illuminate\Validation\Rules;

use Illuminate\View\View;



class RegisteredUserController extends Controller
{


    /**
     * Menampilkan halaman register
     */
    public function create(): View
    {
        return view('auth.register');
    }





    /**
     * Menyimpan user baru
     */
    public function store(Request $request): RedirectResponse
    {


        $request->validate([


            'name' => [
                'required',
                'string',
                'max:255'
            ],



            'nim' => [
                'required',
                'string',
                'max:50',
                'unique:users,nim'
            ],




            'prodi' => [
                'required',
                'string',
                'max:255'
            ],




            'semester' => [
                'required',
                'integer',
                'min:1',
                'max:14'
            ],




            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                'unique:users,email'
            ],




            'password' => [
                'required',
                'confirmed',
                Rules\Password::defaults(),
            ],



        ]);






        $user = User::create([



            'name' => $request->name,



            'nim' => $request->nim,



            'prodi' => $request->prodi,



            'semester' => $request->semester,



            'email' => $request->email,



            'password' => Hash::make($request->password),



        ]);







        event(new Registered($user));





        Auth::login($user);





        return redirect(route('dashboard'));

    }


}