<?php

namespace App\Filament\Resources;

use App\Filament\Resources\OrderResource\Pages;
use App\Filament\Resources\OrderResource\RelationManagers;
use App\Models\Order;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                //
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                // 1. Order ID
                Tables\Columns\TextColumn::make('id')
                    ->label('Order #')
                    ->sortable(),

                // 2. Customer Name (Magic yahan hai: 'user.name')
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Customer')
                    ->searchable() // Search bhi kar sakoge
                    ->sortable(),

                // 3. Total Price
                Tables\Columns\TextColumn::make('grand_total')
                    ->money('PKR') // Currency symbol
                    ->label('Total Price'),

                // 4. Status (Rang biranga badge)
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'new' => 'info',       // Blue
                        'processing' => 'warning', // Yellow
                        'shipped' => 'primary', // Indigo
                        'delivered' => 'success', // Green
                        'cancelled' => 'danger',  // Red
                        default => 'gray',
                    }),

                // 5. Date
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->label('Order Date'),
            ])
            ->filters([
                // Filters baad mein add karenge
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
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
            'index' => Pages\ListOrders::route('/'),
            'create' => Pages\CreateOrder::route('/create'),
            'edit' => Pages\EditOrder::route('/{record}/edit'),
        ];
    }
}
