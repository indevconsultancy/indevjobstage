<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use DB;
use File;
class CrtfndxmlController extends Controller
{
    public function index()
    {
        $crntdate=date('Y-m-d');
        $myArray =[]; 
        $jobs =DB::table('fundings')
                ->select('fundings.slug')
                ->where('closing_date', '>=', $crntdate)
                ->get();
                
                $array = json_decode(json_encode($jobs), true);
               foreach($array as $row)
                {
                  $strval[]= "https://indevjobs.org/funding-opportunity/".$row['slug'];
                }
                $contents='';
                foreach ($strval as $animal) {
                    $contents .= $animal.PHP_EOL;
                }

                File::put('public/xmlfiles/funding.txt', $contents, true);
    }
        
}