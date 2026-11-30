<?php

namespace App\Filament\Resources\AutorizacoesEntrada\Pages;

use App\Filament\Resources\AutorizacoesEntrada\AutorizacaoEntradaResource;
use Filament\Actions\Action;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditAutorizacaoEntrada extends EditRecord
{
    protected static string $resource = AutorizacaoEntradaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('imprimir')
                ->label('Imprimir autorização')
                ->icon('heroicon-o-printer')
                ->url(fn (): string => route('autorizacoes-entrada.imprimir', $this->record))
                ->openUrlInNewTab(),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        abort_unless(Auth::user()?->isSecretario(), 403);

        $data['criado_por'] = $this->record->criado_por;

        return $data;
    }
}
