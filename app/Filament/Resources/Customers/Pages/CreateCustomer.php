<?php

namespace App\Filament\Resources\Customers\Pages;

use App\Filament\Resources\Customers\CustomerResource;
use App\Models\Customer;
use Filament\Resources\Pages\CreateRecord;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Wizard\Step;
use Illuminate\Support\Str;

class CreateCustomer extends CreateRecord
{

    use CreateRecord\Concerns\HasWizard;

    protected static string $resource = CustomerResource::class;


    protected function getSteps(): array
    {
        return [
            Step::make('Name')
                ->description('Give the category a clear and unique name')
                ->schema([
                    TextInput::make('name')
                        ->required()
                        ->live()
                        ->afterStateUpdated(fn($state, callable $set) => $set('slug', Str::slug($state))),
                    TextInput::make('slug')
                        ->disabled()
                        ->required()
                        ->unique(Customer::class, 'slug', fn($record) => $record),
                ]),
            Step::make('Description')
                ->description('Add some extra details')
                ->schema([
                    MarkdownEditor::make('description')
                        ->columnSpan('full'),
                ]),
            Step::make('Visibility')
                ->description('Control who can view it')
                ->schema([
                    Toggle::make('is_visible')
                        ->label('Visible to customers.')
                        ->default(true),
                ]),
        ];
    }

    public function hasSkippableSteps(): bool
    {
        return true;
    }
}
