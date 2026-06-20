<?php
class ControllerPaymentYkbPos  extends Controller {
	protected function index() {
		$this->language->load('payment/ykb_pos');
		$this->load->model('checkout/order');
		$order_info = $this->model_checkout_order->getOrder($this->session->data['order_id']);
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
		
		//aylar MM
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

		for ($i = $date; $i < $date +11; $i++) {
			$this->data['yillar'][] = array(
				'text'  => $i,
				'value' =>$i, 
			);
		}
	//taksit tablosu 
		$tutar = $this->currency->format($order_info['total'], FALSE, FALSE, TRUE);
		$html='<div>';
		$html.='<div class="taksitpesin_odeme"><div class="sol"><strong>'.$this->data['taksit'].'</strong></div><div class="sol"><strong>'.$this->data['taksit_tutari']. '</strong></div><div class="sag"><strong>'.$this->data['toplam_tutar']. '</strong></div></div>';
		$html.='<div class="taksitpesin_odeme"><input id="taksitno" name="taksitno" type="radio" value="1" checked>'.$this->data['tekcekim'].' <div class="sag" align="center"><strong>'.$tutar.'</strong></div></div>';
		//$html.='</tr>';
		for ($i=2; $i<=24; $i++)
		{
			if ($this->config->get("ykb_pos_taksit_$i")<>"-")
			{
				//$taksitler[$i]=$this->config->get("garanti_pos_taksit_$i");
				if ($this->config->get("ykb_pos_taksit_$i")=="0")
				{
					$html.='<div class="taksitpesin_odeme">';
					$html.='<div class="sol"><input id ="taksitno" name="taksitno" type="radio" value="'.$i.'">'.$i.' '.$this->data['taksit'].'</div>';
					$html.='<div class="sol">'. $this->currency->format(round(($order_info['total']/$i),2), FALSE, FALSE, TRUE) .'</div>';
					$html.='<div class="sag" align="center"><strong>'.$tutar .'</strong></div>';
					$html.='</div>';
				}
				else
				{
					$komisyon=$this->config->get("ykb_pos_taksit_$i");
					$sontutar = $order_info['total'] * (100+$komisyon)/100;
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
		$this->data['taksit']=$html;
	//taksit tablosu /
	$this->data['anahtar']=$this->formsec('ykbpos');
		
	//metot
		$s3d=$this->config->get('ykb_pos_3d_durumu');
		if ($s3d=='1')
		{
			//templates 3d
			if (file_exists(DIR_TEMPLATE . $this->config->get('config_template') . '/template/payment/ykb_pos.tpl')) {
				$this->template = $this->config->get('config_template') . '/template/payment/ykb_pos.tpl';
			} else {
				$this->template = 'default/template/payment/ykb_pos.tpl';
			}	
			$this->render();
		}
		else
		{
			//templates normal
			if (file_exists(DIR_TEMPLATE . $this->config->get('config_template') . '/template/payment/ykb_pos_cc.tpl')) {
				$this->template = $this->config->get('config_template') . '/template/payment/ykb_pos_cc.tpl';
			} else {
				$this->template = 'default/template/payment/ykb_pos_cc.tpl';
			}	
			$this->render();
		}		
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
	
	//3d tds için send -1
	public function send()
	{
	
			if (!$this->kontrolformsec('ykbpos')) 
			{
			$this->redirect($this->url->link('checkout/checkout'));
			exit;
			}		
			//YKB POS TR KARAKTER HATASI COZUMU..
			header('Content-Type: text/html; charset=UTF-8');
			$this->language->load('payment/ykb_pos');
			$this->load->model('checkout/order');
			
			
			
			require_once('catalog/controller/payment/ykb/Moduler/posnet_util.php');
			require_once('catalog/controller/payment/ykb/Posnet Modules/Posnet OOS/posnet_oos.php');
			
			define('MID', $this->config->get('ykb_pos_mid'));
			define('TID', $this->config->get('ykb_pos_tid'));
			define('POSNETID', $this->config->get('ykb_pos_posnetid'));
			define('ENCKEY', $this->config->get('ykb_pos_sifre'));
			if ($this->config->get('ykb_pos_aktif')=='0') //gercek o.
			{
				define('OOS_TDS_SERVICE_URL', 'https://www.posnet.ykb.com/3DSWebService/YKBPaymentService');
				define('XML_SERVICE_URL', 'https://www.posnet.ykb.com/PosnetWebService/XML');
			}
			else
			{
				define('OOS_TDS_SERVICE_URL', 'http://setmpos.ykb.com/3DSWebService/YKBPaymentService');
				define('XML_SERVICE_URL', 'http://setmpos.ykb.com/PosnetWebService/XML');
			
			}
			define('MERCHANT_INIT_URL',  HTTPS_SERVER . 'index.php?route=checkout/checkout');
			define('MERCHANT_RETURN_URL',  HTTPS_SERVER . 'index.php?route=payment/ykb_pos/sonuc');
			define('USEMCRYPTLIBRARY', false);
			define('OPEN_NEW_WINDOW', '0');
			define('TD_SECURE_CHECK', true);
			define('TD_SECURE_CHECK_MASK', '1:2:4');
			
			$taksitvar=false;
			$order_info = $this->model_checkout_order->getOrder($this->session->data['order_id']);
			if ($_POST['taksitno']==1)
			{
				$toplam=$order_info['total'];
			}
			else
				{
					$taksitno=$_POST['taksitno'];
					$taksitvar=true;
					$komisyon=$this->config->get("ykb_pos_taksit_$taksitno");
					
	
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
			
			$mid = MID;
			$tid = TID;
			$posnetid = POSNETID;
			$ykbOOSURL = OOS_TDS_SERVICE_URL;
			$xmlServiceURL = XML_SERVICE_URL;
			$openANewWindow = OPEN_NEW_WINDOW;   
			//***************degisecek
			$posnetoosresp_return_url= HTTPS_SERVER . 'index.php?route=payment/ykb_pos/rec';
			
			//SIP.NO HAZIRLA
			
			$eklenecek=false;
			$ks=strlen($order_info['order_id']);
			for ($i=1; $i<=16-$ks;$i++)
			{
				$eklenecek.="0";
			}
			$xid="YKB_$eklenecek".$order_info['order_id']."";
			if ($taksitvar)
			$instnumber= $taksitno; //Taksit 
			else
			$instnumber = ""; //taksit
			
			$amount = $toplam; //tutar
			$currencycode = "TL";
			$custName = $this->request->post['cc_owner'];
			$trantype = "Sale";
			$vftCode = "K001";
		
			$strExpire_m = $this->request->post['cardexpiredatemonth'];
			$strExpire_y =$this->request->post['cardexpiredateyear'];
			$ccno = $this->request->post['ccno'];
			$expdate = $strExpire_y.$strExpire_m;
			$cvc = $this->request->post['cvv'];
			
			$posnetOOS = new PosnetOOS;
		
			$posnetOOS->SetPosnetID($posnetid);
			$posnetOOS->SetMid($mid);
			$posnetOOS->SetTid($tid);
		
			//XML Servisi için
			$posnetOOS->SetURL($xmlServiceURL);
			
			
			if(!$posnetOOS->CreateTranRequestDatas($custName,$amount,$currencycode,$instnumber,$xid,$trantype,$ccno,$expdate,$cvc))
			{
				echo("<html>");
				echo("PosnetData'lari olusturulamadi.<br>".
							"Data1 = ".$posnetOOS->GetData1()."<br>".
							"Data2 = ".$posnetOOS->GetData2()."<br>".
							"XML Response Data = ".$posnetOOS->GetResponseXMLData()
					);
				echo("Error Code : ".$posnetOOS->GetResponseCode());
				echo("<br>");
				echo("Error Text : ".$posnetOOS->GetResponseText());
				echo("</html>");
				return;
			}
			
			$this->data['posnetData']=$posnetOOS->GetData1();
			$this->data['posnetData2']=$posnetOOS->GetData2();
			$this->data['digest']=$posnetOOS->GetSign();
			$this->data['mid']=$mid;
			$this->data['posnetID']=$posnetid ;
			$this->data['vftCode']=$vftCode ;
			$this->data['merchantReturnURL']=$posnetoosresp_return_url;
			$this->data['instnumber']=$instnumber;
			$this->data['xid']=$xid;
			$this->data['tutar']=currencyFormat($amount, $currencycode, true);
			$this->data['ykbOOSURL']=$ykbOOSURL;
			
			
			if (file_exists(DIR_TEMPLATE . $this->config->get('config_template') . '/template/payment/ykb_pos_2.tpl')) {
				$this->template = $this->config->get('config_template') . '/template/payment/ykb_pos_2.tpl';
			} else {
				$this->template = 'default/template/payment/ykb_pos_2.tpl';
			}
		
		$this->children = array(
				'common/column_left',
				'common/column_right',
				'common/content_top',
				'common/content_bottom',
				'common/footer',
				'common/header'
			);
			
			$this->response->setOutput($this->render());
	
	} //send
	
	
//response 3. adim
	public function rec()
	
	{
			//YKB POS TR KARAKTER HATASI COZUMU..
			header('Content-Type: text/html; charset=UTF-8');
			
			$this->language->load('payment/ykb_pos');
	
			require_once('catalog/controller/payment/ykb/Moduler/posnet_util.php');
			require_once('catalog/controller/payment/ykb/Posnet Modules/Posnet OOS/posnet_oos.php');
			
			define('MID', $this->config->get('ykb_pos_mid'));
			define('TID', $this->config->get('ykb_pos_tid'));
			define('POSNETID', $this->config->get('ykb_pos_posnetid'));
			define('ENCKEY', $this->config->get('ykb_pos_sifre'));
			if ($this->config->get('ykb_pos_aktif')=='0') //gercek o.
			{
				define('OOS_TDS_SERVICE_URL', 'https://www.posnet.ykb.com/3DSWebService/YKBPaymentService');
				define('XML_SERVICE_URL', 'https://www.posnet.ykb.com/PosnetWebService/XML');
			}
			else
			{
				define('OOS_TDS_SERVICE_URL', 'http://setmpos.ykb.com/3DSWebService/YKBPaymentService');
				define('XML_SERVICE_URL', 'http://setmpos.ykb.com/PosnetWebService/XML');
			
			}
			define('MERCHANT_INIT_URL',  HTTPS_SERVER . 'index.php?route=checkout/checkout');
			define('MERCHANT_RETURN_URL',  HTTPS_SERVER . 'index.php?route=payment/ykb_pos/sonuc');
			define('USEMCRYPTLIBRARY', false);
			define('OPEN_NEW_WINDOW', '0');
			define('TD_SECURE_CHECK', true);
			define('TD_SECURE_CHECK_MASK', '1:2:4');
			
			$posnetOOS = new PosnetOOS();
			//$posnetOOS->SetDebugLevel(1);
			$posnetOOS->SetMid(MID);
			$posnetOOS->SetTid(TID);
			$posnetOOS->SetURL(XML_SERVICE_URL);
			$posnetOOS->SetKey(ENCKEY);
			$merchantPacket = $this->request->post['MerchantPacket'];
			$bankPacket = $this->request->post['BankPacket'];
			$sign = $this->request->post['Sign'];
			$tranType = $this->request->post['TranType'];
			//form gönderilmisse
			if(isset($_GET['cctran'])== "1")
			{
				
				if (array_key_exists("WPAmount", $_POST)) {
					$WPAmount = convertYTLToYKR($_POST['WPAmount']);
					$posnetOOS->SetPointAmount($WPAmount);
				}
			
				$tempXid = $this->request->post['XID'];
				$tempAmount = $this->request->post['Amount'];
				$tempCurrency = $this->request->post['Currency'];
			
				echo("<html>");
				echo("<head>");
				echo("<META HTTP-EQUIV=\"Content-Type\" content=\"text/html; charset=Windows-1254\">");
				echo("<script language=\"JavaScript\">");
				echo("function submitForm(form) {");
				echo("form.submit();");
				echo("}");
				echo("</script>");
				echo("<title>YKB - POSNET Redirector</title></head>");
				echo("<body bgcolor=\"#02014E\" OnLoad=\"submitForm(document.form2);\" >");
				if(!$posnetOOS->ConnectAndDoTDSTransaction($merchantPacket,
					$bankPacket,
					$sign
				 ))
				{
					//echo("Y?lem gerçekle?tirilemedi.<br>");
					echo("Hata : ".$posnetOOS->GetLastErrorMessage());
				}
				echo(" 	<form name=\"form2\" method=\"post\" action=\"".MERCHANT_RETURN_URL."\" >");
				echo("   <input type=\"hidden\" name=\"XID\" value=\"".$tempXid."\">");
				echo("   <input type=\"hidden\" name=\"Amount\" value=\"".$tempAmount."\">");
				echo("   <input type=\"hidden\" name=\"WPAmount\" value=\"".$WPAmount."\">");
				echo("   <input type=\"hidden\" name=\"Currency\" value=\"".$tempCurrency."\">");
				echo("   <input type=\"hidden\" name=\"ApprovedCode\" value=\"".$posnetOOS->GetApprovedCode()."\">");
				echo("   <input type=\"hidden\" name=\"AuthCode\" value=\"".$posnetOOS->GetAuthcode()."\">");
				echo("   <input type=\"hidden\" name=\"HostLogKey\" value=\"".$posnetOOS->GetHostlogkey()."\">");
				echo("   <input type=\"hidden\" name=\"RespCode\" value=\"".$posnetOOS->GetResponseCode()."\">");
				echo("   <input type=\"hidden\" name=\"RespText\" value=\"".$posnetOOS->GetResponseText()."\">");
				echo("   <input type=\"hidden\" name=\"Point\" value=\"".$posnetOOS->GetPoint()."\">");
				echo("   <input type=\"hidden\" name=\"PointAmount\" value=\"".$posnetOOS->GetPointAmount()."\">");
				echo("   <input type=\"hidden\" name=\"TotalPoint\" value=\"".$posnetOOS->GetTotalPoint()."\">");
				echo("   <input type=\"hidden\" name=\"TotalPointAmount\" value=\"".$posnetOOS->GetTotalPointAmount()."\">");
				echo("   <input type=\"hidden\" name=\"InstallmentNumber\" value=\"".$posnetOOS->GetInstalmentNumber()."\">");
				echo("   <input type=\"hidden\" name=\"InstallmentAmount\" value=\"".$posnetOOS->GetInstalmentAmount()."\">");
				echo("   <input type=\"hidden\" name=\"VftAmount\" value=\"".$posnetOOS->GetVftAmount()."\">");
				echo("   <input type=\"hidden\" name=\"VftDayCount\" value=\"".$posnetOOS->GetVftDayCount()."\">");
				echo(" </form>");
				echo(" </body>");
				echo(" </html>");
				return;
			}
			else
			{
				if(!$posnetOOS->CheckAndResolveMerchantData($merchantPacket,
					$bankPacket,
					$sign
					 ))
				{
					echo("Merchant DatasI çözümlenemedi.<br>");
					echo("Hata : ".$posnetOOS->GetLastErrorMessage());
				}
				else
				{
					if($posnetOOS->GetTotalPoint() == "-1") {
						$formatedTotalPoint = "";
						$formatedTotalPointAmount = "";
					}
					else {
						$formatedTotalPoint = $posnetOOS->GetTotalPoint();
						if(strlen($formatedTotalPoint) > 0)
							$formatedTotalPoint = (int)$formatedTotalPoint;
						$formatedTotalPointAmount = currencyFormat($posnetOOS->GetTotalPointAmount(), $posnetOOS->GetCurrency(), true);
					}
				}
				
				$ykrAvailablePointAmount = (int)$posnetOOS->GetTotalPointAmount();
				$ykrTranAmount = (int)$posnetOOS->GetAmount();
			}
			$this->data['MerchantPacket']=$merchantPacket;
			$this->data['BankPacket']=$bankPacket ;
			$this->data['Sign']=$sign ;
			$this->data['XID']=$posnetOOS->GetXid();
			$this->data['Amount']=$posnetOOS->GetAmount();
			$this->data['Currency']=$posnetOOS->GetCurrency();
			$this->data['tutar']=currencyFormat($posnetOOS->GetAmount(), $posnetOOS->GetCurrency(), true);
			$this->data['hatamesaji']=$posnetOOS->GetLastErrorMessage();
			$this->data['MDStatus']=$posnetOOS->GetTDSMDStatus();
			$this->data['STXStatus']=$posnetOOS->GetTDSTXStatus();
			$this->data['ErrorMessage']=$posnetOOS->GetTDSMDErrorMessage();
						
			//.............
			if(isset($_GET['cctran']) == null) { 
			 if(threeDSecureCheck($posnetOOS->GetTDSMDStatus())) { 
			  
              $this->data['sonuc']= $this->language->get('txt_dogrulama_ok');
              } else { 
              $this->data['sonuc']= $this->language->get('txt_dogrulama_cik');
             } } 
			
			if(threeDSecureCheck($posnetOOS->GetTDSMDStatus()))
			$this->data['okbuton']='<input name="imageField" type="image" src="catalog/controller/payment/ykb/Moduler/images/button_onayla.gif" width="67" height="20" border="0" id="Onayla" onClick="document.formResp.submit();">';
			 
			if (file_exists(DIR_TEMPLATE . $this->config->get('config_template') . '/template/payment/ykb_pos_3.tpl')) {
				$this->template = $this->config->get('config_template') . '/template/payment/ykb_pos_3.tpl';
			} else {
				$this->template = 'default/template/payment/ykb_pos_3.tpl';
			}
		
		
		$this->children = array(
				'common/column_left',
				'common/column_right',
				'common/content_top',
				'common/content_bottom',
				'common/footer',
				'common/header'
			);
			
			$this->response->setOutput($this->render());
			
	
	} //rec
	
	public function sonuc()
	{
		$this->language->load('payment/ykb_pos');
		 
		 /*
		 foreach($_POST as $formfield => $value) 
            { 
                echo("<b>".$formfield."</b> : ".$value);
                echo("<br><br>");   
            } 
		*/
		if ($this->request->post['ApprovedCode']==0 || $this->request->post['ApprovedCode']==2)
		{
			$h=$this->language->get('text_basarisiz');
			$h.='Hata : ';
			$h.=$_POST['RespText'];
			$_SESSION['hata'] = $h;
			$this->redirect($this->url->link('checkout/checkout'));
		}
		else if ($this->request->post['ApprovedCode']==1)
		{
				$this->load->model('checkout/order');
				$this->model_checkout_order->confirm($this->session->data['order_id'], $this->config->get('config_order_status_id'));
				header('Location: '.HTTPS_SERVER . 'index.php?route=checkout/success');		
		
		}

	}
	
	public function send_cc()
	{
			//NORMAL ODEME
			//YKB POS TR KARAKTER HATASI COZUMU..
			//header('Content-Type: text/html; charset=UTF-8');
			$this->language->load('payment/ykb_pos');
			$this->load->model('checkout/order');
			$order_info = $this->model_checkout_order->getOrder($this->session->data['order_id']);

			require_once('catalog/controller/payment/ykb/Posnet Modules_cc/Posnet XML/posnet.php');
			
			define('MID', $this->config->get('ykb_pos_mid'));
			define('TID', $this->config->get('ykb_pos_tid'));
			define('POSNETID', $this->config->get('ykb_pos_posnetid'));
			define('ENCKEY', $this->config->get('ykb_pos_sifre'));
			if ($this->config->get('ykb_pos_aktif')=='0') //gercek ortam /test ortami
			{
				define('OOS_TDS_SERVICE_URL', 'https://www.posnet.ykb.com/3DSWebService/YKBPaymentService');
				define('XML_SERVICE_URL', 'https://www.posnet.ykb.com/PosnetWebService/XML');
			}
			else
			{
				define('OOS_TDS_SERVICE_URL', 'http://setmpos.ykb.com/3DSWebService/YKBPaymentService');
				define('XML_SERVICE_URL', 'http://setmpos.ykb.com/PosnetWebService/XML');
			
			}
			
			$strExpire_m = $this->request->post['cardexpiredatemonth'];
			$strExpire_y =$this->request->post['cardexpiredateyear'];
			$expdate = $strExpire_y.$strExpire_m;
			$eklenecek=false;
			$ks=strlen($order_info['order_id']);
			for ($i=1; $i<=20-$ks;$i++)
			{
				$eklenecek.="0";
			}
			$xid="YKB_$eklenecek".$order_info['order_id']."";
			
			$taksitvar=false;
			if ($_POST['taksitno']==1)
			{
				$toplam=$order_info['total'];
			}
			else
				{
					$taksitno=$_POST['taksitno'];
					$taksitvar=true;
					$komisyon=$this->config->get("ykb_pos_taksit_$taksitno");
					
	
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
			
			$hostname = XML_SERVICE_URL;
			$mid = MID;
			$tid = TID;
			$hostname = XML_SERVICE_URL;
			$trantype = 'Sale';
			$ccno = $_POST['ccno'];
			$expdate = $expdate;
			$cvc = $_POST['cvv'];
			$orderid = $xid;
			$amount = $toplam;
			$wpamount = "";
			$currencycode = "YT";
			if ($taksitvar)
			$instnumber= $taksitno; 
			else
			$instnumber = ""; 
			$multpoint = "";
			$extpoint = "";
			$hostlogkey = "";
			$authcode = "";
			$vftcode = "";
			$koicode = "";
		
			$posnet = new Posnet;
			$posnet->UseOpenssl();
			$posnet->SetURL($hostname);
			$posnet->SetMid($mid);
			$posnet->SetTid($tid);
			$posnet->SetKOICode($koicode);
			 
			if ($trantype == "Auth") {
				$posnet->DoAuthTran(
				$ccno,
					$expdate, // Ex : 0703 - Format : YYMM
				$cvc,
					$orderid,
					$amount, // Ex : 1500->15.00 YTL
				$currencycode, // Ex : YT
				$instnumber // Ex : 05
				);
			}
			else if ($trantype == "Sale") {
				$posnet->DoSaleTran(
				$ccno,
					$expdate, // Ex : 0703 - Format : YYMM
				$cvc,
					$orderid,
					$amount, // Ex : 1500->15.00 YTL
				$currencycode, // Ex : YT
				$instnumber // Ex : 05
				);
			}
			else if ($trantype == "SaleWP") {
				$posnet->DoSaleWPTran(
				$ccno,
					$expdate, // Ex : 0703 - Format : YYMM
				$cvc,
					$orderid,
					$amount, // Ex : 1500->15.00 YTL
					$wpamount, // Ex : 1500->15.00 YTL            
				$currencycode, // Ex : YT
				$instnumber // Ex : 05
				);
			}
			else if ($trantype == "Capture") {
				$posnet->DoCaptTran(
				$hostlogkey,
					$authcode,
					$amount,
					$currencycode, // Ex :YT
				$instnumber // Ex : 05
				);
			}
			else if ($trantype == "AuthRev") {
				$posnet->DoAuthReverseTran(
				$hostlogkey,
					$authcode );
			}
			else if ($trantype == "SaleRev") {
				$posnet->DoSaleReverseTran(
				$hostlogkey,
					$authcode );
			}
			else if ($trantype == "CaptureRev") {
				$posnet->DoCaptReverseTran(
				$hostlogkey,
					$authcode );
			}
			else if ($trantype == "Return") {
				$posnet->DoReturnTran(
					$hostlogkey,
					$amount,
					$currencycode // Ex :YT
				);
			}
			else if ($trantype == "PNTU") {
				$posnet->DoPointUsageTran(
				$ccno,
					$expdate, // Ex : 0703 - Format : YYMM
				$orderid,
					$amount, // Ex : 1500->15.00 YTL
				$currencycode // Ex : YT
				);
			}
			else if ($trantype == "PNTV") {
				$posnet->DoPointReverseTran(
				$hostlogkey);
			}
			else if ($trantype == "PNTR") {
				$posnet->DoPointReturnTran(
					$hostlogkey,
					$wpamount,
					$currencycode // Ex :YT
				);
			}
			else if ($trantype == "PNTI") {
				$posnet->DoPointInquiryTran(
				$ccno,
					$expdate // Ex : 0703 - Format : YYMM
				);
			}
			// VFT Transactions
			else if ($trantype == "VFTI") {
				$posnet->DoVFTInquiry(
				$ccno,
					$amount, // Ex : 1500->15.00 YTL
				$instnumber, // Ex : 05
				$vftcode );
			}
			else if ($trantype == "VFTS") {
				$posnet->DoVFTSale(
				$ccno,
					$expdate, // Ex : 0703 - Format : YYMM
				$cvc,
					$orderid,
					$amount, // Ex : 1500->15.00 YTL
				$currencycode, // Ex : YT
				$instnumber, // Ex : 05
				$vftcode );
			}
			else if ($trantype == "VFTR") {
				$posnet->DoVFTSaleReverse(
				$hostlogkey,
					$authcode );
			}
			// KOI Transactions
			else if ($trantype == "KOIInq") {
				$posnet->DoKOIInquiry($ccno);
			}
			else
				$json['error'] ="Bilgiler Hatali";
			
			 $onaykodu=$posnet->GetApprovedCode();
			
			 if ($onaykodu=="0")
			 {
			 	$h=$this->language->get('text_basarisiz');
				$h.="Hata : ";
				$h.=htmlspecialchars($posnet->GetResponseText());
				$json['error'] = $h;
			 }
			 else if ($onaykodu=="1")
			 {
				$this->model_checkout_order->confirm($this->session->data['order_id'], $this->config->get('config_order_status_id'));
				$json['bilgi'] = "Tamam";
				$json['success'] = $this->url->link('checkout/success', '', 'SSL');
			 }
			 
			  else if ($onaykodu=="2")
			 {
			 	
				$h=$this->language->get('text_basarisiz');
				$h.="Hata : ";
				$h.=htmlspecialchars($posnet->GetResponseText());
				$json['error'] = $h;
			 }
			
			$this->load->library('json');
			$this->response->setOutput(Json::encode($json));
	
	} //send_cc

	


	
}
?>