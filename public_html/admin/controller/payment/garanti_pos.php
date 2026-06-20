<?php 
class ControllerPaymentGarantiPos extends Controller {
	private $error = array(); 

	public function index() {
		$this->load->language('payment/garanti_pos');

		$this->document->setTitle($this->language->get('heading_title'));
		
		$this->load->model('setting/setting');
			
		if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validate()) {
			$this->model_setting_setting->editSetting('garanti_pos', $this->request->post);				
			
			$this->session->data['success'] = $this->language->get('text_success');

			$this->redirect($this->url->link('extension/payment', 'token=' . $this->session->data['token'], 'SSL'));
		}

		$this->data['heading_title'] = $this->language->get('heading_title');
		$this->data['lbl_terminal_id'] = $this->language->get('lbl_terminal_id');
		$this->data['lbl_uye_isyeri'] = $this->language->get('lbl_uye_isyeri');
		$this->data['lbl_3d_sifre'] = $this->language->get('lbl_3d_sifre');
		$this->data['lbl_parola'] = $this->language->get('lbl_parola');
		$this->data['lbl_durum'] = $this->language->get('lbl_durum');
		$this->data['lbl_sort_order'] = $this->language->get('lbl_sort_order');
		$this->data['lbl_3d_durumu'] = $this->language->get('lbl_3d_durumu');
		$this->data['lbl_taksit'] = $this->language->get('lbl_taksit');
		
		$this->data['text_enabled'] = $this->language->get('text_enabled');
		$this->data['text_disabled'] = $this->language->get('text_disabled');
		$this->data['entry_sort_order'] = $this->language->get('entry_sort_order');
		$this->data['button_save'] = $this->language->get('button_save');
		$this->data['button_cancel'] = $this->language->get('button_cancel');
		$this->data['tab_general'] = $this->language->get('tab_general');

 		if (isset($this->error['warning'])) {
			$this->data['error_terminal_id'] = $this->error['warning'];
		} else {
			$this->data['error_warning'] = '';
		}

 		if (isset($this->error['terminal_id'])) {
			$this->data['error_terminal_id'] = $this->error['terminal_id'];
		} else {
			$this->data['error_terminal_id'] = '';
		}

 		if (isset($this->error['uye_isyeri'])) {
			$this->data['error_uye_isyeri'] = $this->error['uye_isyeri'];
		} else {
			$this->data['error_uye_isyeri'] = '';
		}

 		if (isset($this->error['3d_sifre'])) {
			$this->data['error_3d_sifre'] = $this->error['3d_sifre'];
		} else {
			$this->data['error_3d_sifre'] = '';
		}
		
	
		if (isset($this->error['parola'])) {
			$this->data['error_parola'] = $this->error['parola'];
		} else {
			$this->data['error_parola'] = '';
		}
		
		
  		$this->data['breadcrumbs'] = array();

   		$this->data['breadcrumbs'][] = array(
       		'text'      => $this->language->get('text_home'),
			'href'      => $this->url->link('common/home', 'token=' . $this->session->data['token'], 'SSL'),
      		'separator' => false
   		);

   		$this->data['breadcrumbs'][] = array(
       		'text'      => $this->language->get('text_payment'),
			'href'      => $this->url->link('extension/payment', 'token=' . $this->session->data['token'], 'SSL'),
      		'separator' => ' :: '
   		);

   		$this->data['breadcrumbs'][] = array(
       		'text'      => $this->language->get('heading_title'),
			'href'      => $this->url->link('payment/garanti_pos', 'token=' . $this->session->data['token'], 'SSL'),
      		'separator' => ' :: '
   		);
				
		$this->data['action'] = $this->url->link('payment/garanti_pos', 'token=' . $this->session->data['token'], 'SSL');
		
		$this->data['cancel'] = $this->url->link('extension/payment', 'token=' . $this->session->data['token'], 'SSL');
		
		if (isset($this->request->post['garanti_pos_terminal_id'])) {
			$this->data['garanti_pos_terminal_id'] = $this->request->post['garanti_pos_terminal_id'];
		} else {
			$this->data['garanti_pos_terminal_id'] = $this->config->get('garanti_pos_terminal_id');
		}
	
		if (isset($this->request->post['garanti_pos_uye_isyeri'])) {
			$this->data['garanti_pos_uye_isyeri'] = $this->request->post['garanti_pos_uye_isyeri'];
		} else {
			$this->data['garanti_pos_uye_isyeri'] = $this->config->get('garanti_pos_uye_isyeri');
		}
		
		if (isset($this->request->post['garanti_pos_sifre'])) {
			$this->data['garanti_pos_sifre'] = $this->request->post['garanti_pos_sifre'];
		} else {
			$this->data['garanti_pos_sifre'] = $this->config->get('garanti_pos_sifre');
		}

		if (isset($this->request->post['garanti_pos_parola'])) {
			$this->data['garanti_pos_parola'] = $this->request->post['garanti_pos_parola'];
		} else {
			$this->data['garanti_pos_parola'] = $this->config->get('garanti_pos_parola');
		}
		
		if (isset($this->request->post['garanti_pos_3d_durumu'])) {
			$this->data['garanti_pos_3d_durumu'] = $this->request->post['garanti_pos_3d_durumu'];
		} else {
			$this->data['garanti_pos_3d_durumu'] = $this->config->get('garanti_pos_3d_durumu');
		}
		
		if (isset($this->request->post['garanti_pos_taksit_1'])) {
			$this->data['garanti_pos_taksit_1'] = $this->request->post['garanti_pos_taksit_1'];
		} else {
			if  ($this->config->get('garanti_pos_taksit_1') || $this->config->get('garanti_pos_taksit_1')=="0" )
			$this->data['garanti_pos_taksit_1'] = $this->config->get('garanti_pos_taksit_1');
			else
			$this->data['garanti_pos_taksit_1']="-";
		}
		
		if (isset($this->request->post['garanti_pos_taksit_2'])) {
			$this->data['garanti_pos_taksit_2'] = $this->request->post['garanti_pos_taksit_2'];
		} else {
			if  ($this->config->get('garanti_pos_taksit_2')  || $this->config->get('garanti_pos_taksit_2')=="0")
			$this->data['garanti_pos_taksit_2'] = $this->config->get('garanti_pos_taksit_2');
			else
			$this->data['garanti_pos_taksit_2']="-";
		}
		if (isset($this->request->post['garanti_pos_taksit_3'])) {
			$this->data['garanti_pos_taksit_3'] = $this->request->post['garanti_pos_taksit_3'];
		} else {
			if  ($this->config->get('garanti_pos_taksit_3')  || $this->config->get('garanti_pos_taksit_3')=="0")
			$this->data['garanti_pos_taksit_3'] = $this->config->get('garanti_pos_taksit_3');
			else
			$this->data['garanti_pos_taksit_3']="-";
		}
		if (isset($this->request->post['garanti_pos_taksit_4'])) {
			$this->data['garanti_pos_taksit_4'] = $this->request->post['garanti_pos_taksit_4'];
		} else {
			if  ($this->config->get('garanti_pos_taksit_4')  || $this->config->get('garanti_pos_taksit_4')=="0")
			$this->data['garanti_pos_taksit_4'] = $this->config->get('garanti_pos_taksit_4');
			else
			$this->data['garanti_pos_taksit_4']="-";;
		}
		if (isset($this->request->post['garanti_pos_taksit_5'])) {
			$this->data['garanti_pos_taksit_5'] = $this->request->post['garanti_pos_taksit_5'];
		} else {
			if  ($this->config->get('garanti_pos_taksit_5') || $this->config->get('garanti_pos_taksit_5')=="0")
			$this->data['garanti_pos_taksit_5'] = $this->config->get('garanti_pos_taksit_5');
			else
			$this->data['garanti_pos_taksit_5']="-";
		}
		if (isset($this->request->post['garanti_pos_taksit_6'])) {
			$this->data['garanti_pos_taksit_6'] = $this->request->post['garanti_pos_taksit_6'];
		} else {
			if  ($this->config->get('garanti_pos_taksit_6')  || $this->config->get('garanti_pos_taksit_6')=="0")
			$this->data['garanti_pos_taksit_6'] = $this->config->get('garanti_pos_taksit_6');
			else
			$this->data['garanti_pos_taksit_6']="-";
		}
		if (isset($this->request->post['garanti_pos_taksit_7'])) {
			$this->data['garanti_pos_taksit_7'] = $this->request->post['garanti_pos_taksit_7'];
		} else {
			if  ($this->config->get('garanti_pos_taksit_7') || $this->config->get('garanti_pos_taksit_7')=="0")
			$this->data['garanti_pos_taksit_7'] = $this->config->get('garanti_pos_taksit_7');
			else
			$this->data['garanti_pos_taksit_7']="-";
		}
		if (isset($this->request->post['garanti_pos_taksit_8'])) {
			$this->data['garanti_pos_taksit_8'] = $this->request->post['garanti_pos_taksit_8'];
		} else {
			if  ($this->config->get('garanti_pos_taksit_8') || $this->config->get('garanti_pos_taksit_8')=="0")
			$this->data['garanti_pos_taksit_8'] = $this->config->get('garanti_pos_taksit_8');
			else
			$this->data['garanti_pos_taksit_8']="-";
		}
		if (isset($this->request->post['garanti_pos_taksit_9'])) {
			$this->data['garanti_pos_taksit_9'] = $this->request->post['garanti_pos_taksit_9'];
		} else {
			if  ($this->config->get('garanti_pos_taksit_9')  || $this->config->get('garanti_pos_taksit_9')=="0")
			$this->data['garanti_pos_taksit_9'] = $this->config->get('garanti_pos_taksit_9');
			else
			$this->data['garanti_pos_taksit_9']="-";
			
		}
		if (isset($this->request->post['garanti_pos_taksit_10'])) {
			$this->data['garanti_pos_taksit_10'] = $this->request->post['garanti_pos_taksit_10'];
		} else {
			if  ($this->config->get('garanti_pos_taksit_10') || $this->config->get('garanti_pos_taksit_10')=="0")
			$this->data['garanti_pos_taksit_10'] = $this->config->get('garanti_pos_taksit_10');
			else
			$this->data['garanti_pos_taksit_10']="-";
		}
		if (isset($this->request->post['garanti_pos_taksit_11'])) {
			$this->data['garanti_pos_taksit_11'] = $this->request->post['garanti_pos_taksit_11'];
		} else {
			if  ($this->config->get('garanti_pos_taksit_11') || $this->config->get('garanti_pos_taksit_11')=="0")
			$this->data['garanti_pos_taksit_11'] = $this->config->get('garanti_pos_taksit_11');
			else
			$this->data['garanti_pos_taksit_11']="-";
		}
		if (isset($this->request->post['garanti_pos_taksit_12'])) {
			$this->data['garanti_pos_taksit_12'] = $this->request->post['garanti_pos_taksit_12'];
		} else {
			if  ($this->config->get('garanti_pos_taksit_12') || $this->config->get('garanti_pos_taksit_12')=="0")
			$this->data['garanti_pos_taksit_12'] = $this->config->get('garanti_pos_taksit_12');
			else
			$this->data['garanti_pos_taksit_12']="-";
		}
		if (isset($this->request->post['garanti_pos_taksit_13'])) {
			$this->data['garanti_pos_taksit_13'] = $this->request->post['garanti_pos_taksit_13'];
		} else {
			if  ($this->config->get('garanti_pos_taksit_13')  || $this->config->get('garanti_pos_taksit_103')=="0")
			$this->data['garanti_pos_taksit_13'] = $this->config->get('garanti_pos_taksit_13');
			else
			$this->data['garanti_pos_taksit_13']="-";
		}
		if (isset($this->request->post['garanti_pos_taksit_14'])) {
			$this->data['garanti_pos_taksit_14'] = $this->request->post['garanti_pos_taksit_14'];
		} else {
			if  ($this->config->get('garanti_pos_taksit_14') || $this->config->get('garanti_pos_taksit_14')=="0")
			$this->data['garanti_pos_taksit_14'] = $this->config->get('garanti_pos_taksit_14');
			else
			$this->data['garanti_pos_taksit_14']="-";
		}
		if (isset($this->request->post['garanti_pos_taksit_15'])) {
			$this->data['garanti_pos_taksit_15'] = $this->request->post['garanti_pos_taksit_15'];
		} else {
			if  ($this->config->get('garanti_pos_taksit_10') || $this->config->get('garanti_pos_taksit_15')=="0")
			$this->data['garanti_pos_taksit_15'] = $this->config->get('garanti_pos_taksit_15');
			else
			$this->data['garanti_pos_taksit_15']="-";
		}
		if (isset($this->request->post['garanti_pos_taksit_16'])) {
			$this->data['garanti_pos_taksit_16'] = $this->request->post['garanti_pos_taksit_16'];
		} else {
			if  ($this->config->get('garanti_pos_taksit_16')  || $this->config->get('garanti_pos_taksit_16')=="0")
			$this->data['garanti_pos_taksit_16'] = $this->config->get('garanti_pos_taksit_16');
			else
			$this->data['garanti_pos_taksit_16']="-";
		}
		if (isset($this->request->post['garanti_pos_taksit_17'])) {
			$this->data['garanti_pos_taksit_17'] = $this->request->post['garanti_pos_taksit_17'];
		} else {
			if  ($this->config->get('garanti_pos_taksit_17') || $this->config->get('garanti_pos_taksit_17')=="0")
			$this->data['garanti_pos_taksit_17'] = $this->config->get('garanti_pos_taksit_17');
			else
			$this->data['garanti_pos_taksit_17']="-";
		}
		if (isset($this->request->post['garanti_pos_taksit_18'])) {
			$this->data['garanti_pos_taksit_18'] = $this->request->post['garanti_pos_taksit_18'];
		} else {
			if  ($this->config->get('garanti_pos_taksit_18') || $this->config->get('garanti_pos_taksit_18')=="0")
			$this->data['garanti_pos_taksit_18'] = $this->config->get('garanti_pos_taksit_18');
			else
			$this->data['garanti_pos_taksit_18']="-";
		}
		if (isset($this->request->post['garanti_pos_taksit_19'])) {
			$this->data['garanti_pos_taksit_19'] = $this->request->post['garanti_pos_taksit_19'];
		} else {
			if  ($this->config->get('garanti_pos_taksit_19') || $this->config->get('garanti_pos_taksit_19')=="0")
			$this->data['garanti_pos_taksit_19'] = $this->config->get('garanti_pos_taksit_19');
			else
			$this->data['garanti_pos_taksit_19']="-";
		}
		if (isset($this->request->post['garanti_pos_taksit_20'])) {
			$this->data['garanti_pos_taksit_20'] = $this->request->post['garanti_pos_taksit_20'];
		} else {
			if  ($this->config->get('garanti_pos_taksit_20')  || $this->config->get('garanti_pos_taksit_20')=="0")
			$this->data['garanti_pos_taksit_20'] = $this->config->get('garanti_pos_taksit_20');
			else
			$this->data['garanti_pos_taksit_20']="-";
		}
		if (isset($this->request->post['garanti_pos_taksit_21'])) {
			$this->data['garanti_pos_taksit_21'] = $this->request->post['garanti_pos_taksit_21'];
		} else {
			if  ($this->config->get('garanti_pos_taksit_20') || $this->config->get('garanti_pos_taksit_21')=="0")
			$this->data['garanti_pos_taksit_21'] = $this->config->get('garanti_pos_taksit_21');
			else
			$this->data['garanti_pos_taksit_21']="-";;
		}
		if (isset($this->request->post['garanti_pos_taksit_22'])) {
			$this->data['garanti_pos_taksit_22'] = $this->request->post['garanti_pos_taksit_22'];
		} else {
			if  ($this->config->get('garanti_pos_taksit_22') || $this->config->get('garanti_pos_taksit_22')=="0")
			$this->data['garanti_pos_taksit_22'] = $this->config->get('garanti_pos_taksit_22');
			else
			$this->data['garanti_pos_taksit_22']="-";;
		}
		if (isset($this->request->post['garanti_pos_taksit_23'])) {
			$this->data['garanti_pos_taksit_23'] = $this->request->post['garanti_pos_taksit_23'];
		} else {
			if  ($this->config->get('garanti_pos_taksit_23') || $this->config->get('garanti_pos_taksit_23')=="0")
			$this->data['garanti_pos_taksit_23'] = $this->config->get('garanti_pos_taksit_23');
			else
			$this->data['garanti_pos_taksit_23']="-";;
		}
		if (isset($this->request->post['garanti_pos_taksit_24'])) {
			$this->data['garanti_pos_taksit_24'] = $this->request->post['garanti_pos_taksit_24'];
		} else {
			if  ($this->config->get('garanti_pos_taksit_24') || $this->config->get('garanti_pos_taksit_24')=="0")
			$this->data['garanti_pos_taksit_24'] = $this->config->get('garanti_pos_taksit_24');
			else
			$this->data['garanti_pos_taksit_24']="-";;
		}
		
		

		$this->load->model('localisation/order_status');
		
		$this->data['order_statuses'] = $this->model_localisation_order_status->getOrderStatuses();
		
		if (isset($this->request->post['garanti_pos_geo_zone_id'])) {
			$this->data['garanti_pos_geo_zone_id'] = $this->request->post['garanti_pos_geo_zone_id'];
		} else {
			$this->data['garanti_pos_geo_zone_id'] = $this->config->get('garanti_pos_geo_zone_id'); 
		} 
		
		$this->load->model('localisation/geo_zone');
										
		$this->data['geo_zones'] = $this->model_localisation_geo_zone->getGeoZones();
		
		if (isset($this->request->post['garanti_pos_status'])) {
			$this->data['garanti_pos_status'] = $this->request->post['garanti_pos_status'];
		} else {
			$this->data['garanti_pos_status'] = $this->config->get('garanti_pos_status');
		}
		
		if (isset($this->request->post['garanti_pos_sort_order'])) {
			$this->data['garanti_pos_sort_order'] = $this->request->post['garanti_pos_sort_order'];
		} else {
			$this->data['garanti_pos_sort_order'] = $this->config->get('garanti_pos_sort_order');
		}

		$this->template = 'payment/garanti_pos.tpl';
		$this->children = array(
			'common/header',
			'common/footer',
		);
				
		$this->response->setOutput($this->render());
	}

	private function validate() {
		if (!$this->user->hasPermission('modify', 'payment/garanti_pos')) {
			$this->error['warning'] = $this->language->get('error_permission');
		}
		
		if (!$this->request->post['garanti_pos_terminal_id']) {
			$this->error['terminal_id'] = $this->language->get('error_terminal_id');
		}

		if (!$this->request->post['garanti_pos_uye_isyeri']) {
			$this->error['uye_isyeri'] = $this->language->get('error_uye_isyeri');
		}

		
		if (!$this->request->post['garanti_pos_parola']) {
			$this->error['parola'] = $this->language->get('error_parola');
		}
		
		if (!$this->error) {
			return true;
		} else {
			return false;
		}	
	}
}
?>