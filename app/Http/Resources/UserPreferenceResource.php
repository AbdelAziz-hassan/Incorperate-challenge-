<?php
namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class UserPreferenceResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'user_id'                  => $this->user_id,
            'selected_data_source_ids' => $this->selected_data_source_ids,
            'selected_source_ids'      => $this->selected_source_ids,
            'selected_authors'         => $this->selected_authors,
            'selected_categories'      => $this->selected_categories,
            'updated_at'               => $this->updated_at?->toIso8601String(),
        ];
    }
}