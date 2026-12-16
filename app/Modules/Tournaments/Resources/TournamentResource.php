<?php

namespace App\Modules\Tournaments\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class TournamentResource extends JsonResource
{
    public function toArray($request): array
    {
        return $this->resource->toArray();
    }
}
