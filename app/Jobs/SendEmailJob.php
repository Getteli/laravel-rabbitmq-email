<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\Email;
use Illuminate\Support\Facades\Mail;

class SendEmailJob implements ShouldQueue
{
    use InteractsWithQueue, Queueable, SerializesModels;

    protected $email;

    public function __construct(Email $email)
    {
        $this->email = $email;
    }

    public function handle()
    {
        Mail::raw('Enviado via RabbitMQ + Laravel', function ($message) {
            $message->to($this->email->email)
                    ->subject('Teste de Fila');
        });

        // Marca o email como enviado
        $this->email->update(['sent' => true]);
    }
}
