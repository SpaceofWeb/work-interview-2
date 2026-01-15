<?php

namespace App\Http\Requests;

use App\Enums\RelationMorphNames;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCommentRequest extends FormRequest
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
            'message' => 'required|min:3|max:512',
            'commentable_id' => 'required|integer|min:1',
            'commentable_type' => [
                'required',
                Rule::enum(RelationMorphNames::class)
                    ->only([RelationMorphNames::NEWS, RelationMorphNames::VIDEO]),
            ],
            'parent_comment_id' => 'nullable|exists:comments,id',
            'user_id' => 'required|exists:users,id',
        ];
    }
}
