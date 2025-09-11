<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function showForm()
    {
        // 問い合わせフォームを表示
        return view('contact');
    }
}
