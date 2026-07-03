<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    
    public function index()
    {
        return view('user.home');
    }

    public function contact()
    {
        return view('user.contact');
    }

    public function about()
    {
        return view('user.about');
    }    
    
    public function privacy_policy()
    {
        return view('user.privacy_policy');
    }
    public function terms_and_conditions()
    {
        return view('user.terms_and_conditions');
    }    
    public function shipping_policy()
    {
        return view('user.shipping_policy');
    }    
    public function cancel_and_refund()
    {
        return view('user.cancel_and_refund');
    }    
}
