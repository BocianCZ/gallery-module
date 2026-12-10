<?php

namespace Modules\Gallery\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateGalleryRequest extends FormRequest
{
    public function rules()
    {
        return [
            'name' => 'required',
            'system_name' => 'required',
            'folder_id' => ['nullable', 'integer', Rule::exists('media__files', 'id')->where('is_folder', 1)],
            'include_subfolders' => 'boolean',
        ];
    }

    public function authorize()
    {
        return true;
    }

    public function messages()
    {
        return [];
    }
}
