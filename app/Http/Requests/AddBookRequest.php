<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class AddBookRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'string|required',
            'price' => 'integer|required',
            'auther_id' => 'required|exists:authers,id',
            'quantity' => 'integer|required',
            'description' => 'nullable|string|max:255',
            'categories' => ['required', 'array'],
            'categories.*' => ['exists:categories,id'],
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120'

        ];
    }
}
