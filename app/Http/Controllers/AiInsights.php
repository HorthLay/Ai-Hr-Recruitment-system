<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AiInsights extends Controller
{
    public function index()
    {
        return view('tabs.ai-insights.index');
    }
}
