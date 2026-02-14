<?php

namespace App\Http\Controllers;

use App\Models\SubscriptionPlan;

class HomeController extends Controller
{
    public function index()
    {
        return view('public.home');
    }

    public function plans()
    {
        $plans = SubscriptionPlan::where('is_active', true)->orderBy('price_sdg')->get();
        return view('public.plans', compact('plans'));
    }

    public function faq()
    {
        return view('public.faq');
    }

    public function contact()
    {
        return view('public.contact');
    }

    public function privacy()
    {
        return view('public.privacy');
    }

    public function terms()
    {
        return view('public.terms');
    }
}
