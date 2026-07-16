<?php

namespace App\Http\Controllers;

use App\Models\Consultation;
use App\Models\ScreeningResult;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $result = ScreeningResult::where(
            'user_id',
            $user->id
        )->first();

        $consultation = Consultation::where(
            'user_id',
            $user->id
        )->first();

        return view('dashboard.index', compact(
            'user',
            'result',
            'consultation'
        ));
    }
}