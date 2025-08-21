<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;
use App\Enums\PostStatus;

class PostUpdateRequest extends FormRequest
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
            'title' => 'required|string|max:255',
            'body' => 'required|string',
            'status' => ['required', new Enum(PostStatus::class)],
            'tags' => 'nullable|string',
            'images.*' => 'nullable|image|max:2048',
            'existing_image_ids' => 'nullable|array',
            'existing_image_ids.*' => 'exists:post_images,id',
        ];
    }
}
