<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\File;

class ArticleRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        $rules = [
            'article_title' => [
                'required',
                Rule::unique('articles', 'article_title')->whereNull('deleted_at'),
            ],
            'content' => ['required'],
            'article_type' => ['required'],
            'navigation_link' => ['nullable', 'regex:/^(https?:\/\/)?([\da-z\.-]+)\.([a-z\.]{2,6})([\/\w \.-]*)*\/?$/'],
            'tags' => ['required', 'max:180'],
            'keywords' => ['required', 'max:180'],
            'article_format' => ['required'],
            'target_location' => ['required', 'array'],
            'media.*' => [
                'nullable',
                'required_if:article_format,2',
                File::types(['mp3', 'wav', 'jpg', 'png', 'webp'])
            ],
            'media_link.*' => ['nullable', 'array', 'required_if:article_format,3', 'regex:/^(https?:\/\/)?([\da-z\.-]+)\.([a-z\.]{2,6})([\/\w \.-]*)*\/?$/'],
            'media_type.*' => ['nullable', 'array', 'required_if:article_format,3'],
        ];

        if ($this->route()->article) {
            $rules['article_title'] = ['required',
                Rule::unique('articles', 'article_title')->ignore($this->route()->article, 'article_id')->whereNull('deleted_at'),
            ];
            $rules['media.*'] = ['nullable', File::types(['mp3', 'wav', 'jpg', 'png', 'webp'])];
        }
        return $rules;
    }
}