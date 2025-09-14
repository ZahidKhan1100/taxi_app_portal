<?php

namespace App\Livewire\Cars;

use App\Models\CarType;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Illuminate\Contracts\View\View;
use Livewire\Component;
use Filament\Tables\Actions\EditAction;

class CarTypes extends Component implements HasForms, HasTable
{
    use InteractsWithForms;
    use InteractsWithTable;

    public function table(Table $table): Table
    {
        return $table->query(CarType::query())
            ->columns([
                //
                TextColumn::make('id')->label('ID')->sortable()->searchable(),
                TextColumn::make('name')->label('Name')->sortable()->searchable(),
                // base_fare
                TextColumn::make('base_fare')->label('Base Fare')->money('usd', true)->sortable()->searchable(),
                // per_km_rate
                TextColumn::make('per_km_rate')->label('Per Km Rate')->money('usd', true)->sortable()->searchable(),
                // per_minute_rate
                TextColumn::make('per_minute_rate')->label('Per Minute Rate')->money('usd', true)->sortable()->searchable(),

            ])->
            headerActions([
                //
                \Filament\Tables\Actions\Action::make('create')
                    ->label('Add Car Type')
                    ->action(function () {
                        $this->form->fill();
                        $this->dispatchBrowserEvent('open-modal', ['modal' => 'create-car-type']);
                    })
                    ->form([
                        \Filament\Forms\Components\TextInput::make('name')
                            ->required()
                            ->maxLength(255),
                        \Filament\Forms\Components\TextInput::make('base_fare')
                            ->label('Base Fare (USD)')
                            ->numeric()
                            ->required(),
                        \Filament\Forms\Components\TextInput::make('per_km_rate')
                            ->label('Per Km Rate (USD)')
                            ->numeric()
                            ->required(),
                        \Filament\Forms\Components\TextInput::make('per_minute_rate')
                            ->label('Per Minute Rate (USD)')
                            ->numeric()
                            ->required(),
                    ])
                    ->modalWidth('md')
                    ->modalHeading('Create Car Type')
                    ->action(function (array $data) {
                        CarType::create($data);
                    }),
            ])->actions([
                EditAction::make()
                    ->label('Edit')
                    ->form([
                        \Filament\Forms\Components\TextInput::make('name')
                            ->required()
                            ->maxLength(255),
                        \Filament\Forms\Components\TextInput::make('base_fare')
                            ->label('Base Fare (USD)')
                            ->numeric()
                            ->required(),
                        \Filament\Forms\Components\TextInput::make('per_km_rate')
                            ->label('Per Km Rate (USD)')
                            ->numeric()
                            ->required(),
                        \Filament\Forms\Components\TextInput::make('per_minute_rate')
                            ->label('Per Minute Rate (USD)')
                            ->numeric()
                            ->required(),
                    ])
                    ->modalWidth('md')
                    ->modalHeading('Edit Car Type')
                    ->action(function (CarType $record, array $data) {
                        $record->update($data);
                    }),
            ]);
    }

    public function render(): View
    {
        return view('livewire.cars.car-types');
    }
}
