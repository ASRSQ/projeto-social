<?php

namespace App\Filament\Resources\Ocorrencias\Pages;

use App\Filament\Resources\Ocorrencias\OcorrenciaResource;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;

class CreateOcorrencia extends CreateRecord
{
    protected static string $resource = OcorrenciaResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        OcorrenciaResource::assertUserCanSave($data);
        return $data;
    }

    protected function afterCreate(): void
    {
        $this->record->loadMissing(['turma.diretorTurma', 'aluno']);
        $diretor = $this->record->turma?->usuarioDiretorTurma;

        if (! $diretor) {
            return;
        }

        Notification::make()
            ->title('Nova ocorrência para analisar')
            ->body("Ocorrência — Turma {$this->record->turma->serie} - {$this->record->turma->curso} — {$this->record->data_ocorrido?->format('d/m/Y')}. Direcionamento do DT pendente.")
            ->actions([
                Action::make('visualizar')->label('Visualizar ocorrência')
                    ->url(OcorrenciaResource::getUrl('view', ['record' => $this->record])),
            ])
            ->sendToDatabase($diretor, isEventDispatched: true);
    }
}
