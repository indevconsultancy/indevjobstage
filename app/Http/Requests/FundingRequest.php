<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class FundingRequest extends FormRequest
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
      'agency_id' => 'required_without:org_name',
      'description' => 'required',
      'theme_id' => 'required',
      'work_id' => 'required',
      'country_id' => 'required',
      'state_id' => 'required',
      'sector' => 'required|array|min:1',
      'closing_date' => 'required',
      'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
      'tender_source_id' => 'required'
    ];
  }

  public function messages()
  {
    return [
      'title.required' => 'Funding title is required',
      'agency_id.required'  => 'Please Select an Agency',
      'description.required' => 'Funding description is required',
      'country_id.required' => 'Please Select a Country',
      'state_id.required' => 'Please Select a State',
      'sector.required' => 'Please Select a Sector',
      'theme_id.required' => 'Please Select a Thematic Area',
      'work_id.required' => 'Type of work is required',
      'closing_date.required' => 'Last Date is required',
      'tender_source_id.required' => 'Tender Source is required'
    ];
  }
}
