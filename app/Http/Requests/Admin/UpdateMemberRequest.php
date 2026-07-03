<?php
namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMemberRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'group_id'     => 'required|exists:groups,id',
            'company_id'   => 'required|exists:companies,id',
        ];
    }
}
