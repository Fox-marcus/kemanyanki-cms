<?php
namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StorePageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('pages.create');
    }

    public function rules(): array
    {
        return [
            'template' => ['required', 'string', 'max:50'],
            'workflow_status' => ['required', 'in:draft,published'],
            'is_homepage' => ['nullable', 'boolean'],
            'display_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],

            'title.en' => ['required', 'string', 'max:255'],
            'title.sw' => ['required', 'string', 'max:255'],
            'slug.en' => ['nullable', 'string', 'max:255'],
            'slug.sw' => ['nullable', 'string', 'max:255'],
            'excerpt.en' => ['nullable', 'string', 'max:500'],
            'excerpt.sw' => ['nullable', 'string', 'max:500'],
            'content.en' => ['nullable', 'string'],
            'content.sw' => ['nullable', 'string'],
            'seo_title.en' => ['nullable', 'string', 'max:255'],
            'seo_title.sw' => ['nullable', 'string', 'max:255'],
            'seo_description.en' => ['nullable', 'string', 'max:500'],
            'seo_description.sw' => ['nullable', 'string', 'max:500'],
        ];
    }
}