<?php

namespace App\Modules\Organizers\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validasi penyimpanan Room ID dan password pertandingan.
 */
class UpdateMatchRoomRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'room_id' => 'nullable|string|max:255',
            'room_password' => 'nullable|string|max:255',
        ];
    }
}
