<?php

namespace App\Http\Controllers;
// use Srmklive\PayPal\Services\PayPal as PayPalClient;

use Illuminate\Http\Request;
use Omnipay\Omnipay;

class PaymentController extends Controller
{
    private $gateway;

    public function __construct(){
        $this->gateway = Omnipay::create('PayPal_Rest');
        $this->gateway->setClientId(env('PAYPAL_CLIENT_ID'));
        $this->gateway->setSecret(env('PAYPAL_CLIENT_SECRET'));
        $this->gateway->setTestMode(true);
    }  

   // public function pay(Request $request)
    public function pay(Request $request)
    {
       // $provider = new PayPalClient([]);
       // $token = $provider->getAccessToken();
       // $provider->setAccessToken($token);
       // dd($provider);

        try {

            $response = $this->gateway->purchase(array(
                'amount' => $request->amount,
                'currency' => env('PAYPAL_CURRENCY'),
                'returnUrl' => url('job-thank-you'),
                'cancelUrl' => url('error')
            ))->send();

            if($response->isRedirect())
            {
                //sleep(50);
                $response->redirect();
            }
            else
            {
                //sleep(50);
                return $response->getMessage();
            }
        } catch (\Throwable $h) {
            return $h->getMessage();
        }
    }

    public function success(Request $request)
    {
       if($request->input('paymentId') &&  $request->input('PayerId')){
        $transaction = $this->gateway->completePurchase(array(
         'payer_id' => $request->input('PayerId'),
         'transactionReference' => $request->input('paymentId')
        ));

        $response = $transaction->send();
        if($response->isSuccessful()){
            $arr = $response->getData();

            $payment = new Payment();
            $payment->payment_id = $arr['id'];
            $payment->payer_id = $arr['payer']['payer_info']['payer_id'];
            $payment->payer_emial = $arr['payer']['payer_info']['email'];
            $payment->amount = $arr['transactions']['0']['amount']['total'];
            $payment->currency = env('PAYPAL_CURRENCY');
            $payment->amount = $arr['state'];
            
            $payment->save();

            return "Payment is success. Your Transaction Id id: ". $arr[id];
            
        }
        else
        {
            return $response->getMessage();
        }
       }
       else
       {
        return "Payment decliend";
       }
    }


    public function error(){
        return 'user decliend the payment';
    }
}
