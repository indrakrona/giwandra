<?php

namespace App\Filament\Resources\ContactMessages\Tables;

use App\Models\ContactMessage;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class ContactMessagesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('name')->searchable()->weight(fn (ContactMessage $r) => $r->read_at ? 'normal' : 'bold'),
                TextColumn::make('email')->searchable()->copyable(),
                TextColumn::make('topic')->badge(),
                TextColumn::make('message')->limit(60)->color('gray'),
                TextColumn::make('created_at')->label('Received')->since()->sortable(),
            ])
            ->filters([TernaryFilter::make('read_at')->label('Read')->nullable()])
            ->recordActions([
                ViewAction::make()->after(fn (ContactMessage $r) => $r->read_at ?: $r->update(['read_at' => now()])),
                Action::make('reply')->icon('heroicon-o-envelope')->url(fn (ContactMessage $r) => 'mailto:'.$r->email.'?subject='.rawurlencode('Re: your message to Giwandra Capital')),
            ])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }
}
