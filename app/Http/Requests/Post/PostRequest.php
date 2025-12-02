<?php

namespace App\Http\Requests\Post;

use Illuminate\Foundation\Http\FormRequest;

class PostRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return auth()->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        if ($this->method() === 'POST') {
            return [
                'title'        => 'required|string|max:255',
                'content'      => 'required|string',
                'image'        => 'nullable|image|mimes:jpg,png,jpeg,gif,webp|max:2048',
            ];
        } elseif ($this->method() === 'PUT') {
            return [
                'title'        => 'required|string|max:255',
                'content'      => 'required|string',
                'image'        => 'nullable|image|mimes:jpg,png,jpeg,gif,webp|max:2048',
            ];
        }

        return [];
    }
}
