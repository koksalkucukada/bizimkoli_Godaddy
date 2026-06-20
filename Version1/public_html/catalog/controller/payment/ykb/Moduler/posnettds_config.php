<?php
    /*
     * posnetoos_config.php
     *
     */

    /**
     * @package posnet oos
     */

   //Configuration parameters
    define('MID', '6720007373');
    define('TID', '67186555');
    define('POSNETID', '13021');
    define('ENCKEY', '32,86,39,56,83,101,28,38');
    
    //Posnet Sistemi ile ilgili parametreler
    
    //OOS/TDS sisteminin web adresi
    define('OOS_TDS_SERVICE_URL', 'https://www.posnet.ykb.com/3DSWebService/YKBPaymentService');
    //Posnet XML Servisinin web adresi
    define('XML_SERVICE_URL', 'https://www.posnet.ykb.com/PosnetWebService/XML');
    
    //Üye Ýþyeri sayfasý baþlangýç web adresi (hata durumunda bu sayfaya dönülür.)
    define('MERCHANT_INIT_URL', 'http://212.175.100.141/ykb/merchant_islem_sonu.php');
	
    //Üye Ýþyeri dönüþ sayfasýnýn web adresi
    define('MERCHANT_RETURN_URL', 'http://212.175.100.141/ykb/merchant_islem_sonu.php');
    
    //Þifreleme için PHP MCrypt modülünü kullan
	define('USEMCRYPTLIBRARY', false);
    define('OPEN_NEW_WINDOW', '0');
    
    //3D-Secure kontrolleri
    define('TD_SECURE_CHECK', true);
    define('TD_SECURE_CHECK_MASK', '1:2:4');
?>