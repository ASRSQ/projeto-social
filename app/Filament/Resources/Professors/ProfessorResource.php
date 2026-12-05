<?php

namespace App\Filament\Resources\Professors;

use App\Filament\Resources\Professors\Pages;
use App\Models\Professor;
use App\Models\Turma;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class ProfessorResource extends Resource
{
    protected static string|\UnitEnum|null $navigationGroup = 'Gestão escolar';

    protected static ?int $navigationSort = 2;

    protected static ?string $model = Professor::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-user-group';

    protected static ?string $navigationLabel = 'Professores';

    protected static ?string $modelLabel = 'Professor';

    protected static ?string $pluralModelLabel = 'Professores';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Dados do professor')->columnSpanFull()->columns(2)->schema([
                    Forms\Components\TextInput::make('nome')
                        ->label('Nome')
                        ->required()
                        ->maxLength(255),
                ]),
                Section::make('Vínculos escolares')->columnSpanFull()->columns(2)->schema([
                    Forms\Components\Select::make('disciplinas')
                        ->label('Disciplinas')
                        ->relationship('disciplinas', 'nome')
                        ->multiple()
                        ->searchable()
                        ->preload()
                        ->required(),

                    Forms\Components\Select::make('turmas')
                        ->label('Turmas')
                        ->relationship('turmas', 'curso')
                        ->multiple()
                        ->searchable(['curso', 'serie'])
                        ->preload()
                        ->required()
                        ->getOptionLabelFromRecordUsing(
                            fn (Turma $record): string =>
                                "{$record->serie} - {$record->curso}"
                        ),
                ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->stackedOnMobile()
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('ID')
                    ->sortable(),

                Tables\Columns\TextColumn::make('nome')
                    ->label('Nome')
                    ->formatStateUsing(function (string $state, Professor $record): string {
                        $turmasComoDiretor = $record->turmasComoDiretor
                            ->map(fn (Turma $turma): string => "DT da {$turma->serie} série de {$turma->curso}")
                            ->all();

                        return $turmasComoDiretor === []
                            ? $state
                            : $state.' - '.implode(', ', $turmasComoDiretor);
                    })
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('disciplinas.nome')
                    ->label('Disciplinas')
                    ->badge(),

                Tables\Columns\TextColumn::make('turmas')
                    ->label('Turmas')
                    ->badge()
                    ->getStateUsing(function (Professor $record): array {
                        return $record->turmas
                            ->map(
                                fn (Turma $turma) =>
                                    "{$turma->serie} - {$turma->curso}"
                            )
                            ->toArray();
                    }),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Criado em')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
            ])
            ->actions([
                Actions\EditAction::make(),
            ])
            ->toolbarActions([
                Actions\BulkActionGroup::make([
                    Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with(['turmas', 'turmasComoDiretor']);
    }

    public static function canViewAny(): bool { return Auth::user()?->isAdmin() ?? false; }
    public static function canCreate(): bool { return Auth::user()?->isAdmin() ?? false; }
    public static function canEdit(Model $record): bool { return Auth::user()?->isAdmin() ?? false; }
    public static function canDelete(Model $record): bool { return Auth::user()?->isAdmin() ?? false; }
    public static function canDeleteAny(): bool { return Auth::user()?->isAdmin() ?? false; }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProfessors::route('/'),
            'create' => Pages\CreateProfessor::route('/create'),
            'edit' => Pages\EditProfessor::route('/{record}/edit'),
        ];
    }
}
