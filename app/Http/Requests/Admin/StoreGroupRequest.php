<?php
namespace App\Http\Requests\Admin;
use Illuminate\Foundation\Http\FormRequest;

class StoreGroupRequest extends FormRequest
{
    public function rules(): array
    { 
        return [
            'name'          => 'required|string|max:255',            
            'area'          => 'nullable|string|max:255',
            'pincode'       => 'nullable|string|max:10',
            'category'      => 'nullable|string|max:255',
            'status'        => 'boolean',
            'group_logo'    => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ];
    }
    public function authorize(): bool { return true; }
}
