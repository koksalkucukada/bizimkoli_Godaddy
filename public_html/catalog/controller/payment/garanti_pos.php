<?php
class ControllerPaymentGarantiPos  extends Controller {
	protected function index() {
		$this->language->load('payment/garanti_pos');
		$this->load->model('checkout/order');
				
		$this->data['text_credit_card'] = $this->language->get('text_credit_card');
		$this->data['text_wait'] = $this->language->get('text_wait');
		$this->data['entry_cc_owner'] = $this->language->get('entry_cc_owner');
		$this->data['entry_cc_number'] = $this->language->get('entry_cc_number');
		$this->data['entry_cc_expire_date'] = $this->language->get('entry_cc_expire_date');
		$this->data['entry_cc_cvv2'] = $this->language->get('entry_cc_cvv2');
		$this->data['button_confirm'] = $this->language->get('button_confirm');
		$this->data['kartbasarisiz'] = $this->language->get('text_basarisiz');
		$this->data['tekcekim'] = $this->language->get('lbl_tekcekim');
		$this->data['taksit'] = $this->language->get('lbl_taksit');
		$this->data['taksit_tutari'] = $this->language->get('lbl_taksit_tutari');
		$this->data['toplam_tutar'] = $this->language->get('lbl_toplam');
		$_SESSION['seckey']=microtime();
		$this->data['sec_key'] = $_SESSION['seckey'];
		$order_info = $this->model_checkout_order->getOrder($this->session->data['order_id']);

		$tutar = $this->currency->format($order_info['total'], FALSE, FALSE, TRUE);
		
		$html='<div>';
		$html.='<div class="taksitpesin_odeme"><div class="sol"><strong>'.$this->data['taksit'].'</strong></div><div class="sol"><strong>'.$this->data['taksit_tutari']. '</strong></div><div class="sag"><strong>'.$this->data['toplam_tutar']. '</strong></div></div>';
		$html.='<div class="taksitpesin_odeme"><input id="taksitno" name="taksitno" type="radio" value="1" checked>'.$this->data['tekcekim'].' <div class="sag" align="center"><strong>'.$tutar.'</strong></div></div>';
		//$html.='</tr>';
		for ($i=2; $i<=24; $i++)
		{
			if ($this->config->get("garanti_pos_taksit_$i")<>"-")
			{
				//$taksitler[$i]=$this->config->get("garanti_pos_taksit_$i");
				if ($this->config->get("garanti_pos_taksit_$i")=="0")
				{
					$html.='<div class="taksitpesin_odeme">';
					$html.='<div class="sol"><input id ="taksitno" name="taksitno" type="radio" value="'.$i.'">'.$i.' '.$this->data['taksit'].'</div>';
					$html.='<div class="sol">'. $this->currency->format(round(($order_info['total']/$i),2), FALSE, FALSE, TRUE) .'</div>';
					$html.='<div class="sag" align="center"><strong>'.$tutar .'</strong></div>';
					$html.='</div>';
				}
				else
				{
					$komisyon=$this->config->get("garanti_pos_taksit_$i");
					$sontutar = $order_info['total'] * (100+$komisyon)/100;
					//$sontutar=$this->config->get("garanti_pos_taksit_$i")*$tutar;
					//$sontutaryazi=$this->currency->format($sontutar,false,false,TRUE);
					$sontutaryazi = $this->currency->format($sontutar, FALSE, FALSE, TRUE);
					$html.='<div class="taksitvade_odeme">';
					$html.='<div class="sol"><input id ="taksitno" name="taksitno" type="radio" value="'.$i.'">'.$i.' '.$this->data['taksit'].'</div>';
					$html.='<div class="sol">'.$this->currency->format(round(($sontutar/$i),2), FALSE, FALSE, TRUE).'</div>';
					$html.='<div class="sag" align="center"><strong>'.$sontutaryazi.'</strong></div>';
					$html.='</div>';
				}
			}
		}
		$html.='</div>';
		/*
		$html='<table>';
		$html.='<tr class="odemebaslik"><td><strong>'.$this->data['taksit'].'</strong></td><td><strong>'.$this->data['taksit_tutari']. '</strong></td><td><strong>'.$this->data['toplam_tutar']. '</strong></td></tr>';
		$html.='<tr class="odemepesin"><td colspan="3"><input id="taksitno" name="taksitno" type="radio" value="1" checked>'.$this->data['tekcekim'].' '.$tutar.'</td>';
		$html.='</tr>';
		for ($i=2; $i<=24; $i++)
		{
			if ($this->config->get("garanti_pos_taksit_$i")<>"-")
			{
				//$taksitler[$i]=$this->config->get("garanti_pos_taksit_$i");
				if ($this->config->get("garanti_pos_taksit_$i")=="0")
				{
					$html.='<tr class="odemepesin"><td><input id ="taksitno" name="taksitno" type="radio" value="'.$i.'">'.$i.' '.$this->data['taksit'].'</td>';
					$html.='<td>'. $this->currency->format(round(($order_info['total']/$i),2), FALSE, FALSE, TRUE) .'</td>';
					$html.='<td><strong>'.$tutar .'</strong></td></tr>';
				}
				else
				{
					$komisyon=$this->config->get("garanti_pos_taksit_$i");
					$sontutar = $order_info['total'] * (100+$komisyon)/100;
					//$sontutar=$this->config->get("garanti_pos_taksit_$i")*$tutar;
					//$sontutaryazi=$this->currency->format($sontutar,false,false,TRUE);
					$sontutaryazi = $this->currency->format($sontutar, FALSE, FALSE, TRUE);
					
					$html.='<tr class="odemevade"><td><input id ="taksitno" name="taksitno" type="radio" value="'.$i.'">'.$i.' '.$this->data['taksit'].'</td>';
					$html.='<td>'.$this->currency->format(round(($sontutar/$i),2), FALSE, FALSE, TRUE).'</td>';
					$html.='<td><strong>'.$sontutaryazi.'</strong></td></tr>';
				}
			}
		}
		$html.='</table>';*/
		$this->data['taksit']=$html;
		$this->data['months'] = array();
		
		for ($i = 1; $i <= 12; $i++) {
			$mon = sprintf('%02d', $i);
			$this->data['months'][] = array(
				//'text'  => strftime('%B', mktime(0, 0, 0, $i, 1, 2000)), 
				'text'  => $mon,
				'value' => $mon
			);
		}
		//YY YILLARI YAZ
		$date=date('y');
		//form guvenligi
		$this->data['anahtar']=$this->formsec('gpos');

		for ($i = $date; $i < $date +11; $i++) {
			$this->data['yillar'][] = array(
				'text'  => $i,
				'value' =>$i, 
			);
		}
		if (file_exists(DIR_TEMPLATE . $this->config->get('config_template') . '/template/payment/garanti_pos.tpl')) {
			$this->template = $this->config->get('config_template') . '/template/payment/garanti_pos.tpl';
		} else {
			$this->template = 'default/template/payment/garanti_pos.tpl';
		}	
		
		$this->render();		
	}
	
	
	function formsec($form) {
        $anahtar = md5(uniqid(microtime(), true));  
        $_SESSION[$form.'_anahtar'] = $anahtar; 
        return $anahtar;
	}
	
	function kontrolformsec($form) {

		if(!isset($_SESSION[$form.'_anahtar'])) {
					return false;
		}
	
		if(!isset($_POST['anahtar'])) {
					return false;
		}
	
		if ($_SESSION[$form.'_anahtar'] !== $_POST['anahtar']) {
					return false;
		}
	
			return true;
	}
	
	
	public function send() {
	
		if (!$this->kontrolformsec('gpos')) 
		{
		$this->redirect($this->url->link('checkout/checkout'));
		exit;
		}		
		
		$taksitvar=false;
		$this->load->model('checkout/order');
		
		$_SESSION['secr']=md5($this->config->get('garanti_pos_sifre'));
		
		$this->language->load('payment/garanti_pos');
		$order_info = $this->model_checkout_order->getOrder($this->session->data['order_id']);
		
		if ($_POST['taksitno']==1)
			{
				$toplam=$order_info['total'];
			}
		else
			{
				$taksitno=$_POST['taksitno'];
				$taksitvar=true;
				$komisyon=$this->config->get("garanti_pos_taksit_$taksitno");
				

					if ((int)$komisyon>0)
					{
						$toplam= $order_info['total'] * (100+$komisyon)/100;
					}
					else
					{
						$toplam = $order_info['total'] * (100)/100;
						
					}
			}
		
		$toplam = $this->currency->format($toplam, 'TRY', FALSE, FALSE);
		$toplam=str_replace('.', '', $toplam);
		//3d aktif mi
		$s3d=$this->config->get('garanti_pos_3d_durumu');
		
		if ($s3d=='1')
		{
			
			$strMode = "PROD";
			$strApiVersion = "v0.01";
			$strTerminalProvUserID = "PROVAUT";
			$strType = "sales";
			$strAmount =  (int)$toplam; 
			$strCurrencyCode = "949";
			if ($taksitvar)
			$strInstallmentCount= $taksitno; //Taksit 
			else
			$strInstallmentCount = ""; 
			$strTerminalUserID = $this->config->get('config_name');
			$strOrderID = (int)$order_info['order_id'];
			$strCustomeripaddress = $this->request->server['REMOTE_ADDR'];
			$strcustomeremailaddress = $this->config->get('config_email');
			$strTerminalID = $this->config->get('garanti_pos_terminal_id');
			$strTerminalID_ = "0".$this->config->get('garanti_pos_terminal_id'); 
			$strTerminalMerchantID = $this->config->get('garanti_pos_uye_isyeri');
			$strStoreKey = $this->config->get('garanti_pos_sifre');
			$strProvisionPassword = $this->config->get('garanti_pos_parola');
			$strSuccessURL = HTTPS_SERVER . 'index.php?route=payment/garanti_pos/basarili';
			$strErrorURL = HTTPS_SERVER . 'index.php?route=payment/garanti_pos/basarisiz';
			$SecurityData = strtoupper(sha1($strProvisionPassword.$strTerminalID_));
			$HashData = strtoupper(sha1($strTerminalID.$strOrderID.$strAmount.$strSuccessURL.$strErrorURL.$strType.$strInstallmentCount.$strStoreKey.$SecurityData));
			
			$strNumber = $this->request->post['cardnumber'];
			$strExpire_m = $this->request->post['cardexpiredatemonth'];
			$strExpire_y =$this->request->post['cardexpiredateyear'];
			$strCVV2 = $this->request->post['cardcvv2'];
			
			$formu='<form id="pos_form" action="https://sanalposprov.garanti.com.tr/servlet/gt3dengine" method="post">';
			//$formu="<form id=\"pos_form\" action=\"http://127.0.0.1/test.php\" method=\"post\">";
			$formu.='<input type="hidden" name="secure3dsecuritylevel" value="3D_PAY" />';
			$formu.='<input type="hidden" name="mode" value="'.$strMode.'"" />';
			$formu.='<input type="hidden" name="apiversion" value="'.$strApiVersion.'" />';
			$formu.='<input type="hidden" name="terminalprovuserid" value="'.$strTerminalProvUserID.'" />';
			$formu.='<input type="hidden" name="terminaluserid" value="'.$strTerminalUserID.'" />';
			$formu.='<input type="hidden" name="terminalmerchantid" value="'.$strTerminalMerchantID.'" />';
			$formu.='<input type="hidden" name="txntype" value="'.$strType.'" />';
			$formu.='<input type="hidden" name="txnamount" value="'.$strAmount.'" />';
			$formu.='<input type="hidden" name="txncurrencycode" value="'.$strCurrencyCode.'" />';
			$formu.='<input type="hidden" name="txninstallmentcount" value="'. $strInstallmentCount.'" />';
			$formu.='<input type="hidden" name="orderid" value="'.$strOrderID.'" />';
			$formu.='<input type="hidden" name="terminalid" value="'.$strTerminalID.'" />';
			$formu.='<input type="hidden" name="successurl" value="'. $strSuccessURL.'" />';
			$formu.='<input type="hidden" name="errorurl" value="'.$strErrorURL.'" />';
			$formu.='<input type="hidden" name="customeripaddress" value="'. $strCustomeripaddress.'" />';
			$formu.='<input type="hidden" name="cardnumber" value="'.$strNumber.'" />';
			$formu.='<input type="hidden" name="cardexpiredatemonth" value="'.$strExpire_m.'" />';
			$formu.='<input type="hidden" name="cardexpiredateyear" value="'.$strExpire_y.'" />';
			$formu.='<input type="hidden" name="cardcvv2" value="'.$strCVV2.'"/>';
			$formu.=' <input type="hidden" name="customeremailaddress" value="'.$strcustomeremailaddress.'" />';
			$formu.=' <input type="hidden" name="secure3dhash" value="'.$HashData.'" />';
			
			$formu.=' </form>';
			$json['formolustur'] = $formu;
			$this->load->library('json');
			$this->response->setOutput(Json::encode($json));
		}
		else
		{
			
			//ccpay
			$strMode = "PROD";
			$strVersion = "v0.01";
			$strTerminalID = $this->config->get('garanti_pos_terminal_id');
			$strTerminalID_ = "0".$this->config->get('garanti_pos_terminal_id');
			$strProvUserID = "PROVAUT";
			$strProvisionPassword = $this->config->get('garanti_pos_parola');
			$strUserID = $this->config->get('config_name');
			$strMerchantID = $this->config->get('garanti_pos_uye_isyeri');
			$strIPAddress =$this->request->server['REMOTE_ADDR'];
			$strEmailAddress = $this->config->get('config_email');
			$strOrderID = (int)$order_info['order_id'];
			if ($taksitvar)
			$strInstallmentCnt = $taksitno; //Taksit 
			else
			$strInstallmentCnt = "";  
			
			$strNumber = $this->request->post['cardnumber'];
			$strExpireDate = $this->request->post['cardexpiredatemonth'].$this->request->post['cardexpiredateyear'];
			$strCVV2 = $this->request->post['cardcvv2'];
			$strAmount = (int)$toplam;
			$strType = "sales";
			$strCurrencyCode = "949";
			$strCardholderPresentCode = "0";
			$strMotoInd = "N";
			$strHostAddress = "https://sanalposprov.garanti.com.tr/VPServlet";
			$SecurityData = strtoupper(sha1($strProvisionPassword.$strTerminalID_));
			$HashData = strtoupper(sha1($strOrderID.$strTerminalID.$strNumber.$strAmount.$SecurityData));
			 $xml= "<?xml version=\"1.0\" encoding=\"UTF-8\"?>
			<GVPSRequest>
			<Mode>$strMode</Mode><Version>$strVersion</Version>
			<Terminal><ProvUserID>$strProvUserID</ProvUserID><HashData>$HashData</HashData><UserID>$strUserID</UserID><ID>$strTerminalID</ID><MerchantID>$strMerchantID</MerchantID></Terminal>
			<Customer><IPAddress>$strIPAddress</IPAddress><EmailAddress>$strEmailAddress</EmailAddress></Customer>
			<Card><Number>$strNumber</Number><ExpireDate>$strExpireDate</ExpireDate><CVV2>$strCVV2</CVV2></Card>
			<Order><OrderID>$strOrderID</OrderID><GroupID></GroupID><AddressList><Address><Type>S</Type><Name></Name><LastName></LastName><Company></Company><Text></Text><District></District><City></City><PostalCode></PostalCode><Country></Country><PhoneNumber></PhoneNumber></Address></AddressList></Order><Transaction><Type>$strType</Type><InstallmentCnt>$strInstallmentCnt</InstallmentCnt><Amount>$strAmount</Amount><CurrencyCode>$strCurrencyCode</CurrencyCode><CardholderPresentCode>$strCardholderPresentCode</CardholderPresentCode><MotoInd>$strMotoInd</MotoInd><Description></Description><OriginalRetrefNum></OriginalRetrefNum></Transaction>
			</GVPSRequest>";
	   
			$ch=curl_init();
			curl_setopt($ch, CURLOPT_URL, $strHostAddress);
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
			curl_setopt($ch, CURLOPT_POST, 1) ;
			curl_setopt($ch, CURLOPT_POSTFIELDS, "data=".$xml);
			curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
			curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
			$results = curl_exec($ch);
			curl_close($ch);
	
			$xml_parser = xml_parser_create();
			xml_parse_into_struct($xml_parser,$results,$vals,$index);
			xml_parser_free($xml_parser);
		 
			$strReasonCodeValue = $vals[$index['REASONCODE'][0]]['value'];
			
			if($strReasonCodeValue == "00")
			{ 
				$this->model_checkout_order->confirm($this->session->data['order_id'], $this->config->get('config_order_status_id'));
				//$message = $results;
				//$this->model_checkout_order->update($this->session->data['order_id'], $this->config->get('garanti_pos_order_status_id'), $message, false);
				$json['success'] = $this->url->link('checkout/success', '', 'SSL');
				
			} else {
				$h=$this->language->get('text_basarisiz');
				$h.=$results;
				$json['error'] = $h;
			}
						
			$this->load->library('json');
			$this->response->setOutput(Json::encode($json));
		
		}
		
	}
	
	public function basarili() {
			$this->load->model('checkout/order');
			$this->language->load('payment/garanti_pos');
			$mdStatus = $_POST["mdstatus"];
			$siparisid = $_POST["oid"];
			
			
			//hash data ile bilgilerin bankadan geldigini kontol et..
				$strType = $this->request->post['txntype'];
				$strAmount =  $this->request->post['txnamount'];
				$strInstallmentCount = $this->request->post['txninstallmentcount']; 
				$strOrderID = $this->request->post['oid']; 
				$strTerminalID_ = "0".$this->config->get('garanti_pos_terminal_id'); 
				$strTerminalID = $this->config->get('garanti_pos_terminal_id');
				$strStoreKey = $this->config->get('garanti_pos_sifre');
				$strProvisionPassword = $this->config->get('garanti_pos_parola');
				$strSuccessURL = HTTPS_SERVER . 'index.php?route=payment/garanti_pos/basarili';
				$strErrorURL = HTTPS_SERVER . 'index.php?route=payment/garanti_pos/basarisiz';
				$SecurityData = strtoupper(sha1($strProvisionPassword.$strTerminalID_));
				$HashData = strtoupper(sha1($strTerminalID.$strOrderID.$strAmount.$strSuccessURL.$strErrorURL.$strType.$strInstallmentCount.$strStoreKey.$SecurityData));
			
			if ($this->request->post['secure3dhash']<>$HashData)
			{
			$h=$HashData;
			$_SESSION['hata'] = $h;
			unset($_SESSION['secr']);
			$this->redirect($this->url->link('checkout/checkout'));
			exit;
			}
			
			
			
			if ($_SESSION['secr']<>md5($this->config->get('garanti_pos_sifre')))
			{
				$h="Guvenlik Hatasi";
				$_SESSION['hata'] = $h;
				$this->redirect($this->url->link('checkout/checkout'));
				exit;
			}
			
		if($mdStatus == 1 || $mdStatus == 2 || $mdStatus == 3 || $mdStatus == 4){
				$this->model_checkout_order->confirm($this->session->data['order_id'], $this->config->get('config_order_status_id'));
				//$message = "";
				//$this->model_checkout_order->update($this->session->data['order_id'], $this->config->get('garanti_pos_order_status_id'), $message, false);	
				unset($_SESSION['secr']);	
				header('Location: '.HTTPS_SERVER . 'index.php?route=checkout/success');		
		}
		else
		{
			$_SESSION['hata'] = $this->language->get('text_basarisiz');
			unset($_SESSION['secr']);	
			header('Location: '.HTTPS_SERVER . 'index.php?route=checkout/checkout');		
		}
		
			
	}
	
	public function basarisiz() {
		$this->language->load('payment/garanti_pos');
		
		$strMDStatus = $_POST["mdstatus"];
		$h=$this->language->get('text_basarisiz');
		$h.= "Hata : ";
		if($strMDStatus == 1){
		$h.= "Tam DoGrulama";
		}if($strMDStatus == 2){
		$h.=  "Kart Sahibi veya bankasi sisteme kayitli degil";
		}if($strMDStatus == 3){
		$h.=  "Kartin bankasi sisteme kayitli dešil";
		}if($strMDStatus == 4){
		$h.=  "Došrulama denemesi, kart sahibi sisteme daha sonra kayzt olmayz seemiž";
		}if($strMDStatus == 5){
		$h.=  "Dogrulama Yapilamiyor";
		}if($strMDStatus == 7){
		$h.=  "Sistem Hatasi";
		}if($strMDStatus == 8){
		$h.=  "Bilinmeyen Kart No";
		}if($strMDStatus == 0){
		$h.=  "Dogrulama Basarisiz, 3-D Secure imzasi gecersiz.";
		}
		
		$_SESSION['hata'] = $h;
		unset($_SESSION['secr']);
		$this->redirect($this->url->link('checkout/checkout'));
	}
	
	
}
?>