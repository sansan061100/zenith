<?php

namespace App\Filament\Pages;

use App\Models\Account;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Pages\Tenancy\RegisterTenant;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class RegisterAccount extends RegisterTenant
{
    public static function getLabel(): string
    {
        return 'Register Account';
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                TextInput::make('name')
                    ->label('Account Name')
                    ->required()
                    ->maxLength(255),
                TextInput::make('slug')
                    ->label('Account Slug')
                    ->unique(Account::class, 'slug')
                    ->maxLength(255)
                    ->helperText('Leave blank to auto-generate from name'),
                Textarea::make('description')
                    ->label('Description')
                    ->rows(3),
            ]);
    }

    protected function handleRegistration(array $data): Model
    {
        $account = Account::create($data);
        
        $account->users()->attach(Auth::id(), [
            'role' => 'admin',
        ]);

        return $account;
    }
}
