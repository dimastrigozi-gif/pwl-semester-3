<?php

namespace App\Modules\Organizers\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validasi laporan pemenang pertandingan dari penyelenggara.
 */
class ReportWinnerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'winner_id' => 'required|integer',
        ];
    }
}
