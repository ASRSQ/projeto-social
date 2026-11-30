<?php

namespace App\Filament\Resources\AutorizacoesEntrada\Pages;

use App\Filament\Resources\AutorizacoesEntrada\AutorizacaoEntradaResource;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Support\Facades\Auth;

class ListAutorizacoesEntrada extends ListRecords
{
    protected static string $resource = AutorizacaoEntradaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('imprimirMaisDeUma')
                ->label('Imprimir até 4 por folha')
                ->icon('heroicon-o-printer')
                ->url(route('autorizacoes-entrada.selecionar-lote'))
                ->visible(fn (): bool => ! Auth::user()?->isAluno()),
            CreateAction::make()
                ->label('Nova autorização')
                ->visible(fn (): bool => Auth::user()?->isAdmin() || Auth::user()?->isSecretario()),
        ];
    }
}
