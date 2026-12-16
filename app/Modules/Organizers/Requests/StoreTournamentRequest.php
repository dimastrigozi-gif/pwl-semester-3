<?php

namespace App\Modules\Organizers\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validasi data turnamen yang dibuat penyelenggara.
 */
class StoreTournamentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'custom_banner_description' => 'nullable|string',
            'custom_banner_reference' => 'nullable|file|image|max:2048',
            'game' => 'required|in:mlbb,valorant,efootball',
            'game_mode' => 'nullable|string|max:50',
            'bracket_format' => 'nullable|in:single_elimination,double_elimination',
            'quota' => 'required|in:8,16',
            'price' => 'nullable|integer|min:0',
            'start_date' => 'nullable|date',
            'payment_method' => 'required|in:dana,ovo,gopay,shopeepay,linkaja,bca,bri,bni,mandiri,bsi,cimb_niaga',
            'payment_account' => 'required|string|max:255',
            'paket' => 'nullable|in:reguler,promosi,premium',
        ];
    }
}
