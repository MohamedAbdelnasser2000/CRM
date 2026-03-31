<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PayMobService
{
protected$apiKey;
protected$integrationId;
protected$iframeId;

public function __construct()
{
$this->apiKey=config('services.paymob.api_key');
$this->integrationId=config('services.paymob.integration_id');
$this->iframeId=config('services.paymob.iframe_id');
}

public function authenticate()
{
$response=Http::post('https://accept.paymobsolutions.com/api/auth/tokens',[
'api_key'=>$this->apiKey
]);

if(!$response->successful()){
thrownew\Exception('PayMobAuthError:'.$response->body());
}

return$response->json('token');
}

public function createOrder($token,$amount,$currency='EGP')
{
$response=Http::post('https://accept.paymobsolutions.com/api/ecommerce/orders',[
'auth_token'=>$token,
'delivery_needed'=>false,
'amount_cents'=>intval(round($amount*100)),
'currency'=>$currency,
'items'=>[]
]);

if(!$response->successful()){
thrownew\Exception('PayMobCreateOrderError:'.$response->body());
}

return$response->json('id');
}

public function getPaymentKey($token,$amount,$orderId,$billingData,$redirectUrl,$callbackUrl=null,$currency='EGP')
{
$payload=[
'auth_token'=>$token,
'amount_cents'=>intval(round($amount*100)),
'expiration'=>36000,
'order_id'=>$orderId,
'billing_data'=>$billingData,
'currency'=>$currency,
'integration_id'=>$this->integrationId,
'redirect_url'=>$redirectUrl,
];

if($callbackUrl){
$payload['callback_url']=$callbackUrl;
}

$response=Http::post('https://accept.paymobsolutions.com/api/acceptance/payment_keys',$payload);

Log::info('PayMobPaymentKeyRequest:',$payload);
Log::info('PayMobPaymentKeyResponse:',$response->json());

if(!$response->successful()){
thrownew\Exception('PayMobPaymentKeyError:'.$response->body());
}

return$response->json('token');
}

public function getPaymentUrl($paymentToken)
{
return"https://accept.paymobsolutions.com/api/acceptance/iframes/{$this->iframeId}?payment_token={$paymentToken}";
}
}