<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class JobRequest extends FormRequest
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
            'organisation_id' => 'required_without:org_name',
            'description' => 'required',
            'closing_date' => 'required|date',
            'job_type' => 'required',
            'country_id' => 'required_without:c_id',
            'state_id' => 'required_without:state_name',
            'experiance_id' => 'required',
            'email_for_cv' => 'required_without:url_for_cv',
            'url_for_cv' => 'required_without:email_for_cv',
'skill_set' => 'required|array|min:1',
'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ];
    }

    public function messages()
{
    return [
        'title.required' => 'Job title is required',
        'organisation_id.required'  => 'Please Select an Organization',
        'description.required' => 'Job description is required',
        'closing_date.required' => 'Job Closing Date is required',
        'job_type.required' => 'Job Type is required',
        'country_id.required' => 'Please Select a Country',
        'state_id.required' => 'Please Select a State',
        'experiance_id.required' => 'Please Select minimum Experiance',
        'jobposition_id.required' => 'Job position is required',
        'email_for_cv.required' => 'Please Enter Email or url for apply',
        'url_for_cv.required' => 'Please Enter Email or url for apply',
        'skill_set.required' => 'Please select atleast one Skill set',
    ];
}
}
