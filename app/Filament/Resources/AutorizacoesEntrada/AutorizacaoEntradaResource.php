<?php

namespace App\Filament\Resources\AutorizacoesEntrada;

use App\Filament\Resources\AutorizacoesEntrada\Pages\CreateAutorizacaoEntrada;
use App\Filament\Resources\AutorizacoesEntrada\Pages\EditAutorizacaoEntrada;
use App\Filament\Resources\AutorizacoesEntrada\Pages\ListAutorizacoesEntrada;
use App\Models\AutorizacaoEntrada;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TimePicker;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class AutorizacaoEntradaResource extends Resource
{
    protected static string|\UnitEnum|null $navigationGroup = 'Registros escolares';

    protected static ?string $model = AutorizacaoEntrada::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-arrow-right-start-on-rectangle';

    protected static ?string $navigationLabel = 'Autorizações de entrada';

    protected static ?string $modelLabel = 'Autorização de entrada';

    protected static ?string $pluralModelLabel = 'Autorizações de entrada';

    protected static ?int $navigationSort = 6;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Aluno e autorização')
                ->description('Registre a entrada autorizada após as 7h. A série e o curso são obtidos do cadastro do aluno.')
                ->columns(2)
                ->schema([
                    Select::make('aluno_id')
                        ->label('Aluno(a)')
                        ->relationship('aluno', 'nome', modifyQueryUsing: fn (Builder $query) => $query->orderBy('nome'))
                        ->searchable(['nome', 'matricula'])
                        ->preload()
                        ->placeholder('Selecione um aluno...')
                        ->searchPrompt('Digite para buscar um aluno...')
                        ->noSearchResultsMessage('Nenhum aluno encontrado.')
                        ->required()
                        ->live(),
                    \Filament\Forms\Components\Placeholder::make('turma')
                        ->label('Série e curso')
                        ->content(function (Get $get): string {
                            $aluno = \App\Models\Aluno::query()->with('turma')->find($get('aluno_id'));

                            return $aluno?->turma
                                ? "{$aluno->turma->serie} — {$aluno->turma->curso}"
                                : 'Selecione um aluno para consultar a turma.';
                        }),
                    TimePicker::make('hora_chegada')
                        ->label('Hora da chegada')
                        ->seconds(false)
                        ->required(),
                    Textarea::make('motivo_atraso')
                        ->label('Motivo do atraso')
                        ->rows(3)
                        ->required()
                        ->maxLength(2000)
                        ->columnSpanFull(),
                    DatePicker::make('data_autorizacao')
                        ->label('Data da autorização')
                        ->default(today())
                        ->native(false)
                        ->displayFormat('d/m/Y')
                        ->required(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->stackedOnMobile()
            ->columns([
                Tables\Columns\TextColumn::make('aluno.nome')
                    ->label('Aluno(a)')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('aluno.turma.serie')
                    ->label('Série')
                    ->sortable(),
                Tables\Columns\TextColumn::make('aluno.turma.curso')
                    ->label('Curso')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('data_autorizacao')
                    ->label('Data')
                    ->date('d/m/Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('hora_chegada')
                    ->label('Chegada')
                    ->time('H:i'),
                Tables\Columns\TextColumn::make('motivo_atraso')
                    ->label('Motivo do atraso')
                    ->searchable()
                    ->wrap()
                    ->limit(70),
                Tables\Columns\TextColumn::make('criadoPor.name')
                    ->label('Registrada por')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('data_autorizacao', 'desc')
            ->recordActions([
                Action::make('imprimir')
                    ->label('Imprimir')
                    ->icon('heroicon-o-printer')
                    ->url(fn (AutorizacaoEntrada $record): string => route('autorizacoes-entrada.imprimir', $record))
                    ->openUrlInNewTab()
                    ->visible(fn (): bool => ! Auth::user()?->isAluno()),
                EditAction::make()
                    ->visible(fn (): bool => Auth::user()?->isSecretario() ?? false),
            ]);
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->visivelPara(Auth::user())
            ->with(['aluno.turma', 'criadoPor']);
    }

    public static function canViewAny(): bool
    {
        $user = Auth::user();

        return $user?->isAdmin() || $user?->isSecretario() || $user?->isProfessorDt() || $user?->isAluno();
    }

    public static function canCreate(): bool
    {
        $user = Auth::user();

        return $user?->isAdmin() || $user?->isSecretario();
    }

    public static function canEdit(Model $record): bool
    {
        return Auth::user()?->isSecretario() ?? false;
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function canDeleteAny(): bool
    {
        return false;
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAutorizacoesEntrada::route('/'),
            'create' => CreateAutorizacaoEntrada::route('/create'),
            'edit' => EditAutorizacaoEntrada::route('/{record}/edit'),
        ];
    }
}
