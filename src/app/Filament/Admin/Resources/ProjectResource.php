<?php

namespace App\Filament\Admin\Resources;

use App\Models\Project;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use App\Filament\Admin\Resources\ProjectResource\Pages;

class ProjectResource extends Resource
{
    protected static ?string $model = Project::class;

    protected static ?string $navigationIcon = 'heroicon-o-folder';

    protected static ?string $navigationGroup = 'Portfolio';

    protected static ?string $navigationLabel = 'Projects';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
            TextInput::make('title')
                ->required(),

            TextInput::make('slug')
                ->required(),

            FileUpload::make('thumbnail')
                ->image()
                ->directory('projects'),

            TextInput::make('tech_stack')
                ->required(),

            Select::make('status')
                ->options([
                    'Planning' => 'Planning',
                    'Development' => 'Development',
                    'Completed' => 'Completed',
                ])
                ->required(),

            RichEditor::make('description')
                ->required()
                ->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('title')
                ->searchable(),

            TextColumn::make('tech_stack'),

            TextColumn::make('status')
                ->badge(),

            TextColumn::make('created_at')
                ->dateTime(),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProjects::route('/'),
            'create' => Pages\CreateProject::route('/create'),
            'edit' => Pages\EditProject::route('/{record}/edit'),
        ];
    }
}