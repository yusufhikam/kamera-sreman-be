<?php

namespace App\Filament\Resources\RentTransactionResource\Pages;

use App\Filament\Resources\RentTransactionResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditRentTransaction extends EditRecord
{
    protected static string $resource = RentTransactionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
