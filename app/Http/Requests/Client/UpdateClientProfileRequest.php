<?php

namespace App\Http\Requests\Client;

use Illuminate\Foundation\Http\FormRequest;
use App\Http\Requests\Request;

class UpdateClientProfileRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'id_card' => 'nullable|image|mimes:png,jpg,jpeg,svg,gif|max:1536',
            'first_name' => 'required|string|min:2|max:191',
            'last_name' => 'required|string|min:2|max:191',
            'birth_day' => 'required',
            'mobile' => 'required',
            'street_address' => 'required|string|min:5|max:191',
            'state' => 'required|string|min:2|max:191',
            'post_code' => 'required|string|min:2|max:191',
            'city' => 'required|string|min:2|max:191',
            'country' => 'required',
            
        ];
    }
}
