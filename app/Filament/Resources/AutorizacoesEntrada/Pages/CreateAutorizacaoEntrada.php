<?php

namespace App\Filament\Resources\AutorizacoesEntrada\Pages;

use App\Filament\Resources\AutorizacoesEntrada\AutorizacaoEntradaResource;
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
        $this->record->loadMissing('aluno.turma');
        $aluno = $this->record->aluno;
        $turma = $aluno?->turma;
        $diretor = $turma?->usuarioDiretorTurma;

        if (! $diretor) {
            return;
        }

        Notification::make()
            ->title('Nova autorização de entrada')
            ->body("Autorização de entrada — Turma {$turma->serie} - {$turma->curso} — {$this->record->data_autorizacao?->format('d/m/Y')}.")
            ->actions([
                Action::make('visualizar')
                    ->label('Visualizar autorização')
                    ->url(route('autorizacoes-entrada.imprimir', $this->record)),
            ])
            ->sendToDatabase($diretor, isEventDispatched: true);
    }
}
