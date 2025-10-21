<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserPreferenceResource;
use App\Models\UserPreference;
use Illuminate\Http\Request;

class UserPreferenceController extends Controller
{
    public function update(Request $request, int $user)
    {
        $data = $request->validate([
            'selected_data_source_ids' => ['sometimes','array'],
            'selected_data_source_ids.*' => ['integer','min:1'],
            'selected_source_ids' => ['sometimes','array'],
            'selected_source_ids.*' => ['integer','min:1'],
            'selected_authors' => ['sometimes','array'],
            'selected_authors.*' => ['string','max:120'],
            'selected_categories' => ['sometimes','array'],
            'selected_categories.*' => ['string','max:120'],
        ]);

        $prefs = UserPreference::firstOrCreate(['user_id' => $user]);
        $prefs->fill($data)->save();

        return UserPreferenceResource::make($prefs->fresh());
    }
}
