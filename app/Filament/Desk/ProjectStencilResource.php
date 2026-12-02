<?php

namespace App\Filament\Desk;

use App\Filament\Desk\ProjectStencilResource\Pages;
use App\Models\ProjectStencil;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ProjectStencilResource extends Resource
{
    protected static ?string $model = ProjectStencil::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-duplicate';

    protected static ?string $navigationLabel = 'Templates';

    protected static ?string $modelLabel = 'Project Templates';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('name')->label('Template')->required()->maxLength(180),
                Forms\Components\Textarea::make('steps')->label('Steps')->rows(4)->columnSpanFull(),
                Forms\Components\TextInput::make('typical_days')->label('Typical days')->numeric(),
                Forms\Components\Toggle::make('active')->label('Active'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->label('Template')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('steps')->label('Steps')->limit(40)->toggleable(),
                Tables\Columns\TextColumn::make('typical_days')->label('Typical days')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('active')->label('Active')->boolean(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRecords::route('/'),
            'create' => Pages\CreateRecord::route('/create'),
            'edit' => Pages\EditRecord::route('/{record}/edit'),
        ];
    }
}
