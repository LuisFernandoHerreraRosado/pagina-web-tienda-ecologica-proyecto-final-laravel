<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        return view('contacto');
    }

    public function send(Request $request)
    {
        return redirect()->back()->with('success', 'Mensaje enviado correctamente. Nos contactaremos pronto.');
    }
}
