<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
class StoreAnimeRequest extends FormRequest
{
    public function authorize(): bool { return true; }
    public function rules(): array
    {
        if ($this->isMethod('POST')) return [
            'external_id'=>'nullable|string|max:40|unique:animes,external_id', 'title'=>'required|string|max:180',
            'creator'=>'nullable|string|max:120', 'episodes'=>'nullable|integer|min:0', 'genre'=>'nullable|string|max:180',
            'score'=>'nullable|numeric|min:0|max:10', 'year'=>'nullable|integer|min:1900|max:2100',
            'image_url'=>'nullable|url|max:2048', 'mal_url'=>'nullable|url|max:2048'
        ];
        return [
            'external_id'=>'sometimes|nullable|string|max:40|unique:animes,external_id,'.$this->route('anime')?->id,
            'title'=>'sometimes|required|string|max:180','creator'=>'sometimes|nullable|string|max:120',
            'episodes'=>'sometimes|nullable|integer|min:0','genre'=>'sometimes|nullable|string|max:180',
            'score'=>'sometimes|nullable|numeric|min:0|max:10','year'=>'sometimes|nullable|integer|min:1900|max:2100',
            'image_url'=>'sometimes|nullable|url|max:2048','mal_url'=>'sometimes|nullable|url|max:2048'
        ];
    }
}
