<?php

namespace App\Filament\Resources\PointShopItemResource\Api\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreatePointShopItemRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
			'item_name' => 'required',
			'item_type' => 'required',
			'cost' => 'required',
			'image_url' => 'required',
			'is_available' => 'required'
		];
    }
}
