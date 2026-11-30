<?php

namespace App\Http\Controllers;

use App\Models\AutorizacaoEntrada;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AutorizacaoEntradaController extends Controller
{
    public function selecionarLote(Request $request)
    {
        $user = $request->user();
        abort_unless($user && ($user->isAdmin() || $user->isSecretario() || $user->isProfessorDt()), 403);

        $autorizacoes = AutorizacaoEntrada::query()
            ->visivelPara($user)
            ->with(['aluno.turma'])
            ->orderByDesc('data_autorizacao')
            ->orderByDesc('id')
            ->get();

        return view('autorizacoes-entrada.selecionar-impressao', compact('autorizacoes'));
    }

    public function imprimir(Request $request, AutorizacaoEntrada $autorizacaoEntrada)
    {
        $user = $request->user();
        abort_unless($user && ($user->isAdmin() || $user->isSecretario() || $user->isProfessorDt()), 403);
        abort_unless($autorizacaoEntrada->podeSerVistaPor($user), 403);

        $autorizacaoEntrada->load(['aluno.turma', 'criadoPor']);

        return view('autorizacoes-entrada.imprimir', [
            'autorizacao' => $autorizacaoEntrada,
        ]);
    }

    public function imprimirLote(Request $request)
    {
        $user = $request->user();
        abort_unless($user && ($user->isAdmin() || $user->isSecretario() || $user->isProfessorDt()), 403);

        $validated = Validator::make($request->query(), [
            'ids' => ['required', 'array', 'min:2', 'max:4'],
            'ids.*' => ['required', 'integer', 'distinct'],
        ])->validate();

        $ids = array_map('intval', $validated['ids']);
        $porId = AutorizacaoEntrada::query()
            ->visivelPara($user)
            ->whereIn('id', $ids)
            ->with(['aluno.turma', 'criadoPor'])
            ->get()
            ->keyBy('id');

        abort_unless($porId->count() === count($ids), 403);

        $autorizacoes = collect($ids)->map(fn (int $id) => $porId->get($id));

        return view('autorizacoes-entrada.imprimir-lote', compact('autorizacoes'));
    }
}
