<?php

namespace App\Http\Controllers;

use App\Support\AchievementService;
use Illuminate\Http\Request;

class AchievementController extends Controller
{
    public function index(Request $request)
    {
        $achievements = AchievementService::forUser($request->user());

        return view('achievements.index', $achievements);
    }
}
