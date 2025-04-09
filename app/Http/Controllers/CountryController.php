<?php

namespace App\Http\Controllers;

use App\Models\Country;
use Illuminate\Http\Request;
use App\Models\State;
use DB;

class CountryController extends Controller
{
  /**
   * Display a listing of the resource.
   *
   * @return \Illuminate\Http\Response
   */
  public function index()
  {
    //
  }

  /**
   * Show the form for creating a new resource.
   *
   * @return \Illuminate\Http\Response
   */
  public function create()
  {
    //
  }

  /**
   * Store a newly created resource in storage.
   *
   * @param  \Illuminate\Http\Request  $request
   * @return \Illuminate\Http\Response
   */
  public function store(Request $request)
  {
    //
  }

  /**
   * Display the specified resource.
   *
   * @param  \App\Models\Country  $country
   * @return \Illuminate\Http\Response
   */
  public function show(Country $country)
  {
    //
  }

  /**
   * Show the form for editing the specified resource.
   *
   * @param  \App\Models\Country  $country
   * @return \Illuminate\Http\Response
   */
  public function edit(Country $country)
  {
    //
  }

  /**
   * Update the specified resource in storage.
   *
   * @param  \Illuminate\Http\Request  $request
   * @param  \App\Models\Country  $country
   * @return \Illuminate\Http\Response
   */
  public function update(Request $request, Country $country)
  {
    //
  }

  /**
   * Remove the specified resource from storage.
   *
   * @param  \App\Models\Country  $country
   * @return \Illuminate\Http\Response
   */
  public function destroy(Country $country)
  {
    //
  }
  public function getCountryStateList(Request $request)
  {


    $ssstate = $request->ssstate;
    $country_idd = $request->id;

    $stateArr = DB::select(DB::raw("select name as name,id from states where country_id IN(" . $country_idd . ") and status='1' group by name"));
    //dd($stateArr);
    // $stateArr = State::orderBy('name')->where('status','=','1')->where(['country_id'=>$request->id])->get();
    // $stateArr = State::orderBy('name')->distinct('name')->where('status','=','1')->where(['country_id'=>$request->id])->get(['name']);
    $output = '<option value="">Choose a City</option>';
    foreach ($stateArr as $state) {
      $sel = '';
      if ($state->id == $ssstate) {
        $sel = 'selected';
      }
      $output .= "<option value='" . $state->id . "' $sel  >$state->name</option>";
    }
    return $output;
  }

  public function getCountryStatedate(Request $request)
  {

    $ssstate = $request->ssstate;
    $country_idd = $request->country_id;
    $stateArr = DB::table('states')
      ->select('name', 'id', 'country_id')
      ->where('country_id', $country_idd)
      ->where('status', 1)
      ->groupBy('name')
      ->get();

    $output = '<option value="" selected disabled>Select State/ Province</option>';
    foreach ($stateArr as $state) {
      $sel = $ssstate == $state->id ? 'selected' : '';
      $output .= "<option value='" . $state->id . "' $sel>$state->name</option>";
    }
    return $output;
  }

  public function getCountryStatedatechecck(Request $request)
  {

    $ssstate = $request->ssstate;
    $country_idd = $request->country_id;
    $stateArr = DB::table('states')
      ->select('name', 'id', 'country_id')
      ->where('country_id', $country_idd)
      ->where('status', 1)
      ->groupBy('name')
      ->orderBy('name', 'asc')->get();

    $output = '<li> <input id="selectAll" type="checkbox"> <label for="selectAll">Select All</label></li>';
    foreach ($stateArr as $state) {
      $sel = $ssstate == $state->id ? 'checked' : '';
      $output .= '<div class="col-md-6">
                    <li><input type="checkbox" id="state_id" name="state_id[]" value="' . $state->id . '" ' . $sel . ' /> <label style="font-weight: 500; font-size: 13px;" for="' . $state->id . '">' . $state->name . '</label></li>
                  </div>';
    } ?>
    <script>
      $("#selectAll").click(function() {
        $("ul input[type=checkbox]").prop("checked", $(this).prop("checked"));
      });

      $("ul input[type=checkbox]").click(function() {
        if (!$(this).prop("checked")) {
          $("#selectAll").prop("checked", false);
        }
      });
    </script>
<?php
    return $output;
  }


  public function getCountryStateListarr(Request $request)
  {
    // dd($request->id);
    // $ids = explode(',',$request->id);

    $stateArr = State::where('status', '=', '1')->whereIn('country_id', $request->id)->get();
    $output = '';
    foreach ($stateArr as $state) {
      $output .= "<option value='" . $state->id . "'>$state->name</option>";
    }
    return $output;
  }
}
