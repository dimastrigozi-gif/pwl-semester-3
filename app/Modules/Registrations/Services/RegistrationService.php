<?php

namespace App\Modules\Registrations\Services;

use App\Modules\Authentication\Models\User;
use App\Modules\Registrations\Models\Registration;
use App\Modules\Tournaments\Models\Tournament;

class RegistrationService
{
    public function create(User $user, Tournament $tournament, array $data, string $whatsapp = '-'): Registration
    {
        return Registration::create([
            'tournament_id' => $tournament->id,
            'user_id' => $user->id,
            'team_name' => $data['team_name'],
            'captain_name' => $data['captain_name'],
            'game_id' => $data['game_id'],
            'whatsapp' => $whatsapp,
            'payment_type' => $data['payment_type'],
            'account_detail' => $data['account_detail'],
            'amount' => $tournament->price,
            'status' => 'pending',
        ]);
    }
}
