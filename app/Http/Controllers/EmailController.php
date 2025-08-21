<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Email;
use App\Jobs\SendEmailJob;

class EmailController extends Controller
{
    public function index()
    {
        return view('welcome');
    }

    public function store(Request $request)
    {
        $request->validate([
            'emails' => 'required|string',
        ]);

        $emails = explode(',', $request->input('emails'));

        foreach ($emails as $email) {
            $email = trim($email);

            // Salva no banco de dados
            $emailModel = Email::create(['email' => $email]);

            // Envia para a fila RabbitMQ
            dispatch(new SendEmailJob($emailModel));
        }

        return redirect()->back()->with('success', 'Emails adicionados à fila!');
    }
}
