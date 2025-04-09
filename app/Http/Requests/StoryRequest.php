<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoryRequest extends FormRequest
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
     * @return array
     */
    public function rules()
    {
        return [
            'title' => 'required',
            'brief_intro' => 'required',
            'description' => 'required',
            'author_id' => 'required',
            'story_cat' => 'required|array|min:1',
            'story_tag' => 'required|array|min:1',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ];
    }

    public function messages()
{
    return [
        'title.required' => 'Story title is required',
        'description.required' => 'Job description is required',
        'brief_intro.required' => 'Brief Intro is required',
        'author_id.required' => 'Please Select an Author',
        'story_cat.required' => 'Please select atleast one Category',
        'story_tag.required' => 'Please select atleast one Tag',
    ];
}
}
