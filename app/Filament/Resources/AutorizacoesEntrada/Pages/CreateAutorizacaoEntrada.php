<?php

namespace App\Filament\Resources\AutorizacoesEntrada\Pages;

use App\Filament\Resources\AutorizacoesEntrada\AutorizacaoEntradaResource;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateAutorizacaoEntrada extends CreateRecord
{
    protected static string $resource = AutorizacaoEntradaResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        abort_unless(Auth::user()?->isAdmin() || Auth::user()?->isSecretario(), 403);

        $data['criado_por'] = Auth::id();

        return $data;
    }

    protected function afterCreate(): void
    {
        $aluno = $this->record->aluno()->with('turma')->first();
        $diretorProfessorId = $aluno?->turma?->diretor_turma_id;

        if (! $diretorProfessorId) {
            return;
        }

        $diretor = User::query()
            ->where('role', 'professor_dt')
            ->where('professor_id', $diretorProfessorId)
            ->first();

        if (! $diretor) {
            return;
        }

        Notification::make()
            ->title('Nova autorização de entrada')
            ->body("{$aluno->nome} — {$aluno->turma->serie} - {$aluno->turma->curso}")
            ->actions([
                Action::make('consultar')
                    ->label('Consultar autorizações')
                    ->url(AutorizacaoEntradaResource::getUrl('index')),
            ])
            ->sendToDatabase($diretor);
    }
}
