<?php

namespace App\Http\Controllers;


use App\Models\Consultation;

use App\Models\ConsultationMessage;

use App\Services\ChatbotService;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;



class ConsultationController extends Controller
{


    public function index()
    {

        $consultation = Consultation::firstOrCreate(

            [
                'user_id' => Auth::id()
            ],

            [
                'status' => 'Aktif'
            ]

        );



        $messages = ConsultationMessage::where(

            'consultation_id',

            $consultation->id

        )
        ->orderBy('created_at','asc')
        ->get();



        return view(

            'konseling.index',

            compact(

                'consultation',

                'messages'

            )

        );

    }




    public function send(Request $request)
    {


        $request->validate([

            'message'=>'required|string'

        ]);



        $consultation = Consultation::firstOrCreate(

            [

                'user_id'=>Auth::id()

            ],

            [

                'status'=>'Aktif'

            ]

        );




        $userMessage = ConsultationMessage::create([


            'consultation_id'=>$consultation->id,


            'sender'=>'user',


            'message'=>$request->message


        ]);





        $chatbot = new ChatbotService();



        $reply = $chatbot->reply(

            $request->message

        );





        $botMessage = ConsultationMessage::create([


            'consultation_id'=>$consultation->id,


            'sender'=>'bot',


            'message'=>$reply


        ]);





        return response()->json([


            'success'=>true,


            'user'=>$userMessage,


            'bot'=>$botMessage


        ]);



    }



}