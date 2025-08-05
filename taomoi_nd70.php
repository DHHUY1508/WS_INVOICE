<?php
error_reporting(E_ALL);
ini_set('display_errors', true);
ini_set('display_startup_errors', true);
$test = '<?xml version="1.0" encoding="utf-8"?>
<soap:Envelope xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xmlns:xsd="http://www.w3.org/2001/XMLSchema" xmlns:soap="http://schemas.xmlsoap.org/soap/envelope/">
  <soap:Body>
    <ImportInvByPattern  xmlns="http://tempuri.org/">
	  <Account>94057_ntxhuong</Account>
      <ACpass>94057_BVaA@</ACpass>
      <xmlInvData><![CDATA[
		<Invoices>
			<Inv>
			<key>stg_test_999999</key> 
			<Invoice>
				<CusCode>999999</CusCode> <!-- Mã KH-->
				<CusName>VNPT STG</CusName> <!-- Tên đơn vị-->
				<Buyer>stg</Buyer> <!-- tên Kh-->
				<CusAddress>stg</CusAddress>  <!-- Địa chỉ KH-->
				<CusPhone/><CusTaxCode/> <!-- MST Khách hàng-->
				<PaymentMethod>TM/CK</PaymentMethod> <!-- Hình thức thanh toán-->
				<KindOfService/>
				<CusBankNo></CusBankNo>
				<Products>
					<Product>
						<ProdName>SP 0707</ProdName> <!-- tên hàng hóa-->
						<ProdUnit>cái</ProdUnit> <!-- đơn vi tính-->
						<ProdQuantity>2</ProdQuantity> <!--số lượng-->
						<ProdPrice>20000</ProdPrice><!-- đơn giá-->
						<Total>40000</Total> <!-- Thành tiền trước thuế theo vs5-->
						<Amount>44000</Amount>
						<IsSum>0</IsSum> 
					</Product>	
				</Products>
				<VATAmount>4000</VATAmount> <!-- Tiền thuế-->
				<VATRate>5</VATRate> <!-- Thuế suất-->
				<Total>40000</Total> <!-- Thành tiền chưa thuế-->
				<Amount>44000</Amount> <!-- Thành tiền sau thuế-->
				<AmountInWords>Năm mươi hai nghìn tám trăm</AmountInWords><!-- Số tiền bằng chữ-->
				<Extra9>Nhân viên phát hành</Extra9>
				<Extra></Extra>
				<ArisingDate></ArisingDate> <!-- Ngày hóa đơn-->
				<PaymentStatus>1</PaymentStatus> <!-- Trạng thái thanh toán 1: thanh toán, 0 chưa thanh toán-->
			</Invoice>
			</Inv>
		</Invoices>
		]]>
	  </xmlInvData>
      <username>adminstgservice</username>
      <password>JOYbOY@1508</password>
	  <pattern>2/001</pattern>
      <serial>C25TYY</serial>
      <convert>1</convert>
    </ImportInvByPattern >
  </soap:Body>
</soap:Envelope>';
//Change this variables.
$location_URL = 'https://bvck27thang2-tt78admin.vnpt-invoice.com.vn/PublishService.asmx';
$action_URL = 'http://tempuri.org/ImportInvByPattern';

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