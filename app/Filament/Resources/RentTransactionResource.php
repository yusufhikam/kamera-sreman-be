<?php

namespace App\Filament\Resources;

use button;
use Filament\Forms;
use App\Models\Rent;
use App\Models\Unit;
use Filament\Tables;
use Filament\Forms\Form;
use App\Mail\InvoiceMail;
use Filament\Tables\Table;
use App\Models\RentTransaction;
use Filament\Resources\Resource;
use Illuminate\Support\HtmlString;
use Filament\Tables\Actions\Action;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ViewColumn;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\Layout\Split;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\RentTransactionResource\Pages;
use App\Filament\Resources\RentTransactionResource\RelationManagers;
use Illuminate\Support\Facades\Mail;

class RentTransactionResource extends Resource
{
    protected static ?string $model = Rent::class;

    public static function canCreate(): bool{
        return false;
    }



    protected static ?string $navigationLabel = 'Rent Transactions';

    protected static ?string $navigationIcon = 'heroicon-o-credit-card';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                    ViewColumn::make('user')
                    ->label('Customer')
                    ->searchable(query: function ($query, $search){
                        $query->whereHas('user', function ($q) use ($search){
                            $q->where('name', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%")
                                ->orWhere('phone', 'like', "%{$search}%");
                        });
                    })
                    ->view('tables.columns.rent-transactions.customer'),
                    ViewColumn::make('rentItems.unit')
                    ->label('Unit')
                    ->searchable(query: function ($query, $search){
                        $query->whereHas('rentItems.unit', function ($q) use ($search){
                            $q->where('name', 'like', "%{$search}%");
                        });
                    })
                    ->view('tables.columns.rent-transactions.unit'),
                    TextColumn::make('start_date')
                    ->label('Start Date')
                    ->date('d/m/Y')
                    ->searchable(),
                    TextColumn::make('end_date')
                    ->label('End Date')
                    ->date('d/m/Y')
                    ->searchable(),
                    TextColumn::make('total_price')
                    ->label('Total Pembayaran')
                    ->money(locale: 'id-ID', currency: 'IDR', )
                    ->searchable(),
                    TextColumn::make('payment_method')
                    ->label('Metode Pembayaran')
                    ->searchable()
                    ->getStateUsing(function ($record){
                        return $record->payment_method === 'bank_transfer' ? 'BANK TRANSFER' : 'CASH';
                    })
                    ->badge()
                    ->color(fn($state) => $state === 'BANK TRANSFER' ? 'success' : 'info'),
                    TextColumn::make('jaminan')
                    ->searchable(),
                    Textcolumn::make('rent_status')
                    ->label('Status Sewa')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->formatStateUsing(function ($state){
                        if($state === 'pending') return 'PENDING';
                        if($state === 'active') return 'ACTIVE';
                        if($state === 'canceled') return 'CANCELED';
                        if($state === 'done') return 'DONE';
                    })
                    ->color(function ($state){
                        if($state === 'pending') return 'primary';
                        if($state === 'active') return 'success';
                        if($state === 'canceled') return 'danger';
                        if($state === 'done') return 'info';
                    }),
                    TextColumn::make('payment_status')
                    ->label('Status Pembayaran')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->formatStateUsing(function ($state) {
                        if($state === 'pending') return 'PENDING';
                        if($state === 'confirmed') return 'CONFIRMED';
                        if($state === 'waiting_confirmation') return 'WAITING CONFIRMATION';
                        if($state === 'paid') return 'PAID';
                        if($state === 'failed') return 'FAILED';
                    })
                    ->color(function ($state){
                        if($state === 'pending') return 'primary';
                        if($state === 'confirmed') return 'success';
                        if($state === 'waiting_confirmation') return 'warning';
                        if($state === 'paid') return 'info';
                        if($state === 'failed') return 'danger';
                    }),
                    ImageColumn::make('payment_proof')
                    ->label('Bukti Pembayaran')
                    ->url(fn($record) => $record->payment_proof ? asset('storage/'.$record->payment_proof) : null, true)
                    ->square()
                    ->size(60)
                    // ->modal(function )
                    ->visibility('public')
            ])->defaultSort('updated_at', 'desc')
            ->filters([
                SelectFilter::make('rent_status')
                            ->label('Status Sewa')
                            ->options([
                                'pending' => 'Pending',
                                'active' => 'Active',
                                'canceled' => 'Canceled',
                                'done' => 'Done'
                            ])
                            ->searchable()
                            ->preload(),
                SelectFilter::make('payment_status')
                            ->label('Status Pembayaran')
                            ->options([
                                'pending' => 'Pending',
                                'confirmed' => 'Confirmed',
                                'waiting_confirmation' => 'Waiting Confirmation',
                                'paid' => 'Paid',
                                'failed' => 'Failed'
                            ])
                            ->searchable()
                            ->preload(),
                            
                
            ])
            ->actions([
                //todo : APPROVE jika payment_method === bank_transfer
                Action::make('approve-bankPayment')
                        ->label('Approve')
                        ->button()
                        ->color('success')
                        ->icon('heroicon-o-check')
                        ->requiresConfirmation()
                        ->action(function ($record){
                            $record->update([
                                'payment_status' => 'paid',
                                'rent_status' => 'active'
                            ]);

                             // **TODO: update stock unit
                            foreach($record->rentItems as $item){
                                $unit = $item->unit;

                                if($unit){
                                    $unit->stock = max($unit->stock -= 1, 0);
                                    if($unit->stock <= 0){
                                        $unit->is_ready = false;
                                    }

                                    $unit->save();
                                }
                            }

                            Notification::make()
                                        ->title('Pembayaran Berhasil Dikonfirmasi')
                                        // ->bo
                                        ->success()
                                        ->send();

                            // todo: kirim email ke customer
                            Mail::to($record->user->email)->send( new InvoiceMail($record));
                        })
                        ->visible(fn ($record) => $record->payment_method === 'bank_transfer' && $record->payment_status === 'waiting_confirmation'),
                // todo: REJECT jika payment_method === bank_transfer
                Action::make('reject')
                        ->label('Reject')
                        ->button()
                        ->color('danger')
                        ->icon('heroicon-o-x-mark')
                        ->requiresConfirmation()
                        ->action(function ($record){
                            $record->update([
                                'payment_status' => 'failed', // ? jika bukti pembayaran invalid
                                'rent_status' => 'pending' // ? mengirim warning ke customer untuk melakukan pembayaran ulang
                            ]);


                            Notification::make()
                                        ->title('Pembayaran Tidak Valid. Customer otomatis akan melakukan pembayaran ulang')
                                        ->danger()
                                        ->send();
                        })
                        ->visible(function ($record){
                            return $record->payment_method === 'bank_transfer' && $record->payment_status === 'waiting_confirmation';
                        }),
                // todo: tandai SELESAI jika unit sudah dikembalikan
                Tables\Actions\Action::make('done')
                                        ->label('Done')
                                        ->color('success')
                                        ->button()
                                        ->icon('heroicon-o-check')
                                        ->requiresConfirmation()
                                        ->action(function ($record){
                                            $record->update([
                                                'rent_status' => 'done'
                                            ]);
                                            
                                            $unit = Unit::find($record->rentItems->first()->unit_id);

                                            
                                            $unit->update([
                                                'stock' => $unit->stock += 1,
                                                'is_ready' => $unit->stock > 0 ? true : false
                                            ]);


                                            Notification::make()
                                                        ->title('Unit telah dikembalikan. Sewa Selesai')
                                                        ->success()
                                                        ->send();   
                                        })
                                        ->visible(function ($record){
                                            return $record->rent_status === 'active';
                                        }),
                // todo: APPROVE jika payment_method === cash
                Tables\Actions\Action::make('approve-cashPayment')
                                        ->label('Approve')
                                        ->button()
                                        ->color('success')
                                        ->icon('heroicon-o-check')
                                        ->requiresConfirmation()
                                        ->action(function ($record){
                                            $record->update([
                                                'payment_status' => 'paid',
                                                'rent_status' => 'active'
                                            ]);

                                            Notification::make()
                                                        ->title('Pembayaran Berhasil Dikonfirmasi')
                                                        ->success()
                                                        ->send();
                                        })
                                        ->visible(function ($record){
                                            return $record->payment_method === 'cash' && $record->payment_status === 'confirmed';
                                        })
                
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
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
            'index' => Pages\ListRentTransactions::route('/'),
            'create' => Pages\CreateRentTransaction::route('/create'),
            'edit' => Pages\EditRentTransaction::route('/{record}/edit'),
        ];
    }
}