<?php

namespace App\Http\Controllers;

use App\Services\CorreioLoja;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Mail\Message;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;
use Throwable;

class ContactoController extends Controller
{
    public function create(): View
    {
        return view('loja.contactos');
    }

    public function store(Request $pedido): RedirectResponse
    {
        $destino = config('sole.contacto_email');
        abort_unless(CorreioLoja::disponivel() && is_string($destino) && filter_var($destino, FILTER_VALIDATE_EMAIL), 404);

        $dados = $pedido->validate([
            'nome' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'email', 'max:254'],
            'mensagem' => ['required', 'string', 'min:10', 'max:3000'],
        ]);

        try {
            Mail::raw("Nome: {$dados['nome']}\nEmail: {$dados['email']}\n\n{$dados['mensagem']}", function (Message $mensagem) use ($destino, $dados): void {
                $mensagem->to($destino)->replyTo($dados['email'])->subject('Contacto recebido pela SOLE');
            });
        } catch (Throwable $erro) {
            Log::warning('Falha no envio do formulário de contacto.', ['tipo_erro' => $erro::class]);

            return back()->withInput()->with('erro', 'Não foi possível enviar a mensagem. Tente novamente mais tarde.');
        }

        return to_route('contactos')->with('sucesso', config('mail.default') === 'log'
            ? 'Mensagem registada em modo de demonstração.'
            : 'Obrigado. A sua mensagem foi enviada.');
    }
}
