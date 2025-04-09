<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use DB;
use File;
class CreatexmlController extends Controller
{
    public function index()
    {
        $crntdate=date('Y-m-d');
        $myArray =[]; 
        $jobs =DB::table('jobposts')
                ->select('jobposts.slug')
                ->where('closing_date', '>=', $crntdate)
                ->get();
                
                $array = json_decode(json_encode($jobs), true);
                // $strval=array();
                foreach($array as $dataarr)
                {
                   $strval[]="https://indevjobs.org/jobs/".$dataarr['slug'];
                }
                // print_r($strval);
                // die();
                $contents='';
                foreach ($strval as $animal) {
                    $contents .= $animal.PHP_EOL;
                }

                File::put('public/xmlfiles/jobs.txt', $contents, true);
              
    }
        
}