<?php

namespace App\Filament\Auth;

use App\Models\User;
use Filament\Auth\Pages\Register as BaseRegister;
use Filament\Schemas\Components\Component;

class Register extends BaseRegister
{
    protected function getEmailFormComponent(): Component
    {
        return parent::getEmailFormComponent()
            ->mutateStateForValidationUsing(fn (?string $state): ?string => $state === null ? null : User::normalizeEmail($state));
    }
}
