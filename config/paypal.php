<?php
return array(
/** set your paypal credential **/
'client_id' =>'Af1I6a7ZIdi6IcGQ8stgl67OJXz0WjiKosYDlKP4jeroFrWX7gLEkyl6ea75OOWMloGsJ3I1s3isUwEJ',
'secret' => 'EGLS10rjx6-bU8VZUeaivFd8vG6Qd2b2D_ccB2LB5n9mMmEzJjz6QgzJsT-0AEQ-SF_JxsVSdbgFtvps',
/**
* SDK configuration 
*/
'settings' => array(
    /**
    * Available option 'sandbox' or 'live'
    */
    'mode' => 'sandbox',
    /**
    * Specify the max request time in seconds
    */
    'http.ConnectionTimeOut' => 1000,
    /**
    * Whether want to log to a file
    */
    'log.LogEnabled' => true,
    /**
    * Specify the file that want to write on
    */
    'log.FileName' => storage_path() . '/logs/paypal.log',
    /**
    * Available option 'FINE', 'INFO', 'WARN' or 'ERROR'
    *
    * Logging is most verbose in the 'FINE' level and decreases as you
    * proceed towards ERROR
    */
    'log.LogLevel' => 'FINE'
    ),
);

