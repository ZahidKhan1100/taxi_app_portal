<?php

namespace App\Livewire\Users;

use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Illuminate\Contracts\View\View;
use Livewire\Component;
use App\Models\User;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;

class Users extends Component implements HasForms, HasTable
{
    use InteractsWithForms;
    use InteractsWithTable;

    public function table(Table $table): Table {
        return $table->query(User::query()->where('role', '!=', 'admin'))
            ->columns([
                //
                TextColumn::make('id')->label('ID')->sortable()->searchable(),
                TextColumn::make('name')->label('Name')->sortable()->searchable(),
                TextColumn::make('email')->icon('heroicon-m-envelope')
                    ->iconColor('primary')->copyable()
                    ->copyMessage('Email address copied')
                    ->copyMessageDuration(1500),
                TextColumn::make('role')->label('Role')->sortable()->searchable(),
                TextColumn::make('created_at')->label('Created At')->dateTime()->sortable()->searchable(),
                TextColumn::make('updated_at')->label('Updated At')->dateTime()->sortable()->searchable(),
            ])
            ->filters([
                //

            ])
            ->actions([
                //
            ])
            ->bulkActions([
                //
            ]);
    }

    public function render(): View
    {
        return view('livewire.users.users');
    }
}
