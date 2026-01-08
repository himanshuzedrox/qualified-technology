<?php

namespace App\Http\Requests\Item;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\File;

class UpdateItemRequest extends FormRequest
{
    /**
     * User authorization to make this request.
     */
    public function authorize(): bool
    {
        $item = $this->route('item');

        return auth()->user()->hasRole('super-admin') || auth()->id() === $item->created_by;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', File::image()->max(2048)],
            'remove_image' => ['nullable', 'boolean'],
        ];
    }
}
