<?php
error_reporting(E_ALL);
ini_set('display_errors', true);
ini_set('display_startup_errors', true);
$test = '<?xml version="1.0" encoding="utf-8"?>
<soap:Envelope xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xmlns:xsd="http://www.w3.org/2001/XMLSchema" xmlns:soap="http://schemas.xmlsoap.org/soap/envelope/">
  <soap:Body>
    <listInvFromNoToNo xmlns="http://tempuri.org/">
	  <invFromNo>999</invFromNo>
      <invToNo>1000</invToNo>
      <invPattern>1/001</invPattern>
      <invSerial>C25MPD</invSerial>
      <userName>getxml</userName>
      <userPass>VNPT@123@123vnp</userPass>
	</listInvFromNoToNo>
  </soap:Body>
</soap:Envelope>';
//Change this variables.
$location_URL = 'https://2200775015-tt78admin.vnpt-invoice.com.vn/PortalService.asmx';
$action_URL = 'http://tempuri.org/listInvFromNoToNo';

$client = new SoapClient(null, array(
'location' => $location_URL,
'uri'      => "",
'trace'    => 1,
));

try{
$order_return = $client->__doRequest($test,$location_URL,$action_URL,1);
	
    echo $order_return;



}catch (SoapFault $exception){
var_dump(get_class($exception));
var_dump($exception);
}

?>