<?php

namespace App\Filament\Resources\Clients\Schemas;

use Filament\Forms\Components\TextInput;
<<<<<<< Updated upstream
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SelectInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use App\Models\User;
=======
use Filament\Schemas\Schema;
>>>>>>> Stashed changes

class ClientForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('first_name')
                    ->required(),
                TextInput::make('last_name')
                    ->required(),
<<<<<<< Updated upstream
                TextInput::make('email')->unique(ignoreRecord: false)
=======
                TextInput::make('email')
>>>>>>> Stashed changes
                    ->label('Email address')
                    ->email()
                    ->required(),
                TextInput::make('phone')
                    ->tel()
                    ->default(null),
                TextInput::make('address')
<<<<<<< Updated upstream
                    ->default(null)
                    ->required(),
                TextInput::make('city')
                    ->default(null)
                    ->required(),
                TextInput::make('postal_code')
                    ->default(null)
                    ->required(),
                TextInput::make('state')
                    ->default(null),
                Select::make('country')
                    ->default(null)
                    ->searchable()
                    ->options([
        'NL' => 'Netherlands',
        'BE' => 'Belgium',
        'DE' => 'Germany',
        'FR' => 'France',
        'GB' => 'United Kingdom',
        'US' => 'United States',
                    ])
    ->label('Country'),

                Toggle::make('is_company')
                    ->default(null)
                    ->live()
                    ->label('is a Company')
                    ->onColor('success')
                    ->offColor('danger')
                    , 
                     TextInput::make('company')
                    ->default(null)
                    ->hidden(fn (callable $get) => ! $get('is_company'))
                //     ->afterStateHydrated(function (Set $set, Get $get) {
                //     if (strlen($get('company'))) {
                //         $set('is_company', true);
                //     }
                // })
                ,
                TextInput::make('vat_number')
                    ->default(null)
                    ->hidden(fn (callable $get) => ! $get('is_company')),
=======
                    ->default(null),
                TextInput::make('city')
                    ->default(null),
                TextInput::make('postal_code')
                    ->default(null),
                TextInput::make('state')
                    ->default(null),
                TextInput::make('country')
                    ->default(null),
                TextInput::make('company')
                    ->default(null),
                TextInput::make('vat_number')
                    ->default(null),
>>>>>>> Stashed changes
            ]);
    }
}
