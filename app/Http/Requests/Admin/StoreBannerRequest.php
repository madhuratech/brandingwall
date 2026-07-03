<?php
namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreBannerRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'title'      => 'nullable|string|max:255',
            'link'       => 'nullable|url|max:2048',
            'image'      => 'required|image|max:2048',   // ≤2 MB, jpeg/png/webp…
            'status'     => 'boolean',
             'type'      => 'required|in:pagewise,locationwise',
            'locations' => 'nullable|array'
        ];
    }
}