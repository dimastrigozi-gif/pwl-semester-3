<?php

namespace App\Modules\Registrations\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreRegistrationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'team_name' => 'required|string|max:255',
            'captain_name' => 'required|string|max:255',
            'game_id' => 'required|string|max:255',
            'payment_type' => 'required|string|in:qris,bank',
            'account_detail' => 'required|string|max:255',
        ];
    }
}
