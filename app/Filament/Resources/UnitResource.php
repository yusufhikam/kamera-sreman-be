<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UnitResource\Pages;
use App\Filament\Resources\UnitResource\RelationManagers;
use App\Models\Camera;
use App\Models\Unit;
use Filament\Forms;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class UnitResource extends Resource
{
    protected static ?string $model = Unit::class;

    protected static ?string $navigationIcon = 'heroicon-s-camera';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('name')
                ->required()
                ->maxLength(255),
                Select::make('brand_id')
                ->relationship('brand', 'name')
                ->required()
                ->rules(['exists:brands,id'])
                ->searchable()
                ->preload(),
                Select::make('category_id')
                ->relationship('category', 'name', fn($query) => $query->whereNotNull('parent_id')->orderBy('name', 'asc'))
                ->required()
                ->rules(['exists:categories,id'])
                ->searchable()
                ->preload()
                ->getOptionLabelFromRecordUsing(function ($record){
                    $parent = $record->parent;

                    if($parent) return "{$parent->name} > {$record->name}";

                    return $record->name;
                }),
                TextInput::make('price_per_day')
                ->required()
                ->numeric()
                ->prefix('IDR'),
                TextInput::make('late_fee_amount_per_day')
                ->label('Denda per hari')
                ->required()
                ->numeric()
                ->prefix('IDR'),
                TextInput::make('stock')
                ->label('Unit Stock')
                ->required()
                ->numeric()
                ->suffix('Unit'),
                Select::make('terms_and_conditions_id')
                ->label('Terms & Conditions')
                ->relationship('termsConditions', 'title')
                ->searchable()
                ->preload(),
                MarkdownEditor::make('description')
                ->required()
                ->toolbarButtons([
                    'bold',
                    'italic',
                    'bulletList',
                    'link',
                    'redo',
                    'undo',
                ])->columnSpan('full'),
                Repeater::make('kelengkapan')
                ->schema([
                    TextInput::make('name')
                    ->label('Item Kelengkapan')
                ])
                ->columns(1)
                ->defaultItems(1)
                ->addActionLabel('Tambah Kelengkapan'),
                Repeater::make('photos')
                        ->relationship()
                        ->schema([
                            FileUpload::make('path')
                            ->required()
                            ->directory('unit-photos')
                            ->image()
                            ->maxSize(2048)
                ])
                ->columns(1)
                ->addActionLabel('Tambah Photo')

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('brand.name')
                ->sortable()
                ->searchable(),
                TextColumn::make('name')
                ->label('Camera Type')
                ->sortable()
                ->searchable()
                ->getStateUsing(fn($record) => "{$record->name} ( {$record->category->name} )"),
                TextColumn::make('price_per_day')
                ->sortable()
                ->numeric(locale: 'id-ID')
                ->money('IDR' ),
                TextColumn::make('stock')
                ->label('Unit Stock'),
                IconColumn::make('is_ready')
                ->boolean()
                ->label('Availability')
                ->trueIcon('heroicon-s-check-badge')
                ->falseIcon('heroicon-s-x-circle'),
            ])
            ->filters([
                Tables\Filters\TrashedFilter::make(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
                Tables\Actions\ForceDeleteAction::make(),
                Tables\Actions\RestoreAction::make(),])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    Tables\Actions\ForceDeleteBulkAction::make(),
                    Tables\Actions\RestoreBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUnits::route('/'),
            'create' => Pages\CreateUnit::route('/create'),
            'edit' => Pages\EditUnit::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}