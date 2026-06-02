<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        $checkpoint = "You reached the home controller successfully!";
        
        // 🎯 Add this line here to trigger the debugger
        dd($checkpoint); 

        return view('welcome_message');
    }
}