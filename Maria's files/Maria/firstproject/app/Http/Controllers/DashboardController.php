<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $profile = Profile::firstOrCreate(['user_id' => Auth::id()]);
        $profile->load('educations', 'skills', 'workExperiences');

        return view('dashboard.index', compact('profile'));
    }
}
