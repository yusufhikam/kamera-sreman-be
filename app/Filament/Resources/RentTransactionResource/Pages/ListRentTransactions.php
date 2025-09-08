<?php

namespace App\Filament\Resources\RentTransactionResource\Pages;

use App\Filament\Resources\RentTransactionResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListRentTransactions extends ListRecords
{
    protected static string $resource = RentTransactionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
