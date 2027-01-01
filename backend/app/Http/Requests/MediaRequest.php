<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MediaRequest extends FormRequest {
    public function authorize(): bool { return true; }
    public function rules(): array {
        $req = $this->isMethod('post') ? 'required' : 'sometimes';
        return [
            'title' => [$req, 'string', 'max:255', Rule::unique('media')->ignore($this->route('media'))],
            'type' => [$req, 'in:anime,manga,drama'],
            'genre' => [$req, 'string', 'max:100'],
            'aura' => [$req, 'in:High Energy,Melancholy,Binge Mode'],
            'description' => ['nullable', 'string'],
            'file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }
}
