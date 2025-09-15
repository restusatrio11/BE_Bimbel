<?php

namespace App\Filament\Resources\ForumThreadResource\Api\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateForumThreadRequest extends FormRequest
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
			'title' => 'required',
			'user_id' => 'required',
			'category_id' => 'required',
			'content' => 'required|string',
			'is_pinned' => 'required',
			'is_locked' => 'required'
		];
    }
}
