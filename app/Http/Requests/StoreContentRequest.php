<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
class StoreContentRequest extends FormRequest
{
 public function authorize(): bool { return true; }
 public function rules(): array {
  $update=$this->isMethod('PUT') || $this->isMethod('PATCH');
  $required=$update?'sometimes|required':'required';
  return [
   'media_type'=>($update?'sometimes|':'').'required|in:anime,manga,manhwa,manhua,comic,light_novel,donghua',
   'title'=>$required.'|string|max:180','synopsis'=>'nullable|string|max:5000','creator'=>'nullable|string|max:120',
   'genres'=>'nullable|array|max:8','genres.*'=>'string|max:40','episodes'=>'nullable|integer|min:0|max:10000',
   'chapters'=>'nullable|integer|min:0|max:100000','status'=>'nullable|in:ongoing,completed,hiatus,upcoming',
   'score'=>'nullable|numeric|min:0|max:10','release_year'=>'nullable|integer|min:1900|max:2100',
   'external_url'=>'nullable|url|max:2048','cover'=>'sometimes|nullable|image|mimes:jpg,jpeg,png,webp|max:5120'
  ];
 }
}
