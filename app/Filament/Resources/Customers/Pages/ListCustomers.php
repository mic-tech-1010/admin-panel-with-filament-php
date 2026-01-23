<?php

namespace App\Filament\Resources\Customers\Pages;

use App\Filament\Resources\Customers\CustomerResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;
use App\Models\Customer;

class ListCustomers extends ListRecords
{
    protected static string $resource = CustomerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }


    public function getTabs(): array
    {
        return [
            'all' => Tab::make() ->icon('heroicon-m-user-group')->badge(Customer::query()->where('name', 'test customer')->count()),
            'active' => Tab::make()
                ->modifyQueryUsing(fn(Builder $query) => $query->where('name', 'test customer')),
            'inactive' => Tab::make()
                ->modifyQueryUsing(fn(Builder $query) => $query->where('name', '!=', 'test customer' )),
        ];
    }
}
