<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PostRequest extends FormRequest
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
            "message" => ["sometimes", "string", "min:3", "max:255"],
            "categories" => ["sometimes", "array"],
            "categories.*" => ["string"],
            "category" => ["sometimes", "string"],
            'medias' => ["sometimes", "array"],
            "medias.*" => ["file", "mimes:jpg,png,jpeg,gif", "max:10240"] // 10 MB
        ];
    }
}
