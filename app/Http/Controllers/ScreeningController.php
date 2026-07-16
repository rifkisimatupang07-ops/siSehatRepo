<?php

namespace App\Http\Controllers;


use App\Models\ScreeningAnswer;
use App\Models\ScreeningQuestion;
use App\Models\ScreeningResult;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;



class ScreeningController extends Controller
{


    /**
     * Halaman awal skrining
     */
    public function index(Request $request)
    {


        /*
        |--------------------------------------------------------------------------
        | Tampilan awal sebelum mulai skrining
        |--------------------------------------------------------------------------
        */


        if(!$request->start){


            return view('screening.index',[

                'started'=>false

            ]);


        }




        /*
        |--------------------------------------------------------------------------
        | Setelah klik Mulai Skrining
        |--------------------------------------------------------------------------
        */


        $questions = ScreeningQuestion::orderBy('id')
            ->get();



        return view('screening.index',[

            'questions'=>$questions,

            'started'=>true

        ]);



    }







    /**
     * Menyimpan jawaban skrining
     */
    public function store(Request $request)
    {


        $userId = Auth::id();




        /*
        |--------------------------------------------------------------------------
        | Hapus jawaban lama user
        |--------------------------------------------------------------------------
        */


        ScreeningAnswer::where(

            'user_id',

            $userId

        )->delete();





        $academic = 0;

        $economy = 0;

        $environment = 0;





        /*
        |--------------------------------------------------------------------------
        | Hitung skor berdasarkan kategori
        |--------------------------------------------------------------------------
        */


        $questions = ScreeningQuestion::all();



        foreach($questions as $question){



            $answer = (int) $request->input(

                'question_'.$question->id

            );





            ScreeningAnswer::create([


                'user_id'=>$userId,


                'question_id'=>$question->id,


                'answer'=>$answer



            ]);







            if($question->category == 'Akademik'){


                $academic += $answer;


            }




            if($question->category == 'Ekonomi'){


                $economy += $answer;


            }




            if($question->category == 'Lingkungan'){


                $environment += $answer;


            }



        }







        /*
        |--------------------------------------------------------------------------
        | Total skor
        |--------------------------------------------------------------------------
        */


        $total = $academic + $economy + $environment;



        $percentage = ($total / 15) * 100;







        /*
        |--------------------------------------------------------------------------
        | Kategori risiko
        |--------------------------------------------------------------------------
        */


        if($percentage <= 30){


            $risk = "Rendah";


        }
        elseif($percentage <=60){


            $risk = "Sedang";


        }
        else{


            $risk = "Tinggi";


        }







        /*
        |--------------------------------------------------------------------------
        | Simpan hasil
        |--------------------------------------------------------------------------
        */


        ScreeningResult::updateOrCreate(


            [

                'user_id'=>$userId

            ],



            [

                'academic'=>$academic,

                'economy'=>$economy,

                'environment'=>$environment,

                'total_score'=>$total,

                'percentage'=>$percentage,

                'risk_level'=>$risk


            ]



        );








        return redirect()->route('screening.result');



    }








    /**
     * Halaman hasil skrining
     */
    public function result()
    {


        $result = ScreeningResult::where(

            'user_id',

            Auth::id()

        )->first();





        return view('screening.result',[

            'result'=>$result

        ]);



    }



}