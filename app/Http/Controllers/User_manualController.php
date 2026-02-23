<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class User_manualController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    // public function __construct()
    // {
    //     $this->middleware('auth');
    // }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\View\View
     */
    public function index($data)
    {
        if ($data['user_login']['idroles'] == "admins") {
            $data['pdf_file'] = 'USER MANUAL MASTER MATERIAL.pdf';
        } else 
        if ($data['user_login']['idroles'] == "msjits") {
            $data['pdf_file'] = 'USER MANUAL MASTER MATERIAL IT.pdf';
        } else 
        if ($data['user_login']['idroles'] == "qcntrl") {
            $data['pdf_file'] = 'USER MANUAL MASTER MATERIAL QC.pdf';
        } else 
        if ($data['user_login']['idroles'] == "userss") {
            $data['pdf_file'] = 'USER MANUAL MASTER MATERIAL USER.pdf';
        }
        return view($data['url'], $data);
    }
}
