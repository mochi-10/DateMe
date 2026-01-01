<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct()
    {
        $this->middleware('auth')->except(['login', 'register']);
    }
    
    /**
     * Show the login form.
     *
     * @return \Illuminate\View\View
     */
    public function login()
    {
        return view('auth.login');
    }
    
    /**
     * Show the registration form.
     *
     * @return \Illuminate\View\View
     */
    public function register()
    {
        return view('auth.register');
    }

    /**
     * Show the application dashboard.
     */
    public function index(): View
    {
        return view('welcome');
    }

    public function about(): View
    {
        return view('about.manageAbout');
    }

    public function contact(): View
    {
        return view('contact.manageContact');
    }

    public function details(): View
    {
        return view('details.manageDetails');
    }

    public function gallery(): View
    {
        return view('gallery.manageGallery');
    }

    public function faqs(): View
    {
        return view('faqs.manageFaqs');
    }

    public function sign_up(): View
    {
        return view('auth.register');
    }

    public function sign_in(): View
    {
        return view('auth.login');
    }

}
