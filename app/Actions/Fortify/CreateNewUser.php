<?php

namespace App\Actions\Fortify;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Laravel\Fortify\Contracts\CreatesNewUsers;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules;

    /**
     * Validate and create a newly registered user.
     *
     * @param  array<string, string>  $input
     */
    public function create(array $input): User
    {
        Validator::make($input, [
            'prenom' => ['required', 'string', 'max:255'],
            'nom' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique(User::class),
            ],
            'password' => $this->passwordRules(),
        ], ['nom.required' => 'Le champ nom est obligatoire.',
            'nom.max' => 'Le champ nom ne peut pas dépasser :max caractères.',
            'prenom.max' => 'Le champ prénom ne peut pas dépasser :max caractères.',
            'prenom.required' => 'Le champ prénom est obligatoire.',
                'email.required' => 'Le champ email est obligatoire.',
                'email.email' => "Le champ email doit être une adresse email valide.",
                'email.unique' => "L'adresse email est déjà utilisée.",
                'password.required' => 'Le champ mot de passe est obligatoire.',
                'password.min' => 'Le mot de passe doit contenir au moins :min caractères.',
                'password.confirmed' => 'Le mot de passe et la confirmation doivent être identiques.',
            ])->validate();

        return User::create([
            'name' => Str::of(strtolower($input['prenom']) . ' ' . strtolower($input['nom']))->title(),
            'email' => $input['email'],
            'password' => Hash::make($input['password']),
        ]);
    }
}
