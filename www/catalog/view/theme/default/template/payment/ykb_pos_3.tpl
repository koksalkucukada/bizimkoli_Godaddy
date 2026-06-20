<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<?php echo $header; ?><?php echo $column_left; ?><?php echo $column_right; ?>
<div id="content"><?php echo $content_top; ?>
<FORM name="formResp" method="post" action="index.php?route=payment/ykb_pos/rec&cctran=1">
<INPUT name="MerchantPacket" type="hidden" value="<? echo($MerchantPacket); ?>">
<INPUT name="BankPacket" type="hidden" value="<? echo($BankPacket); ?>">
<INPUT name="Sign" type="hidden" value="<? echo($Sign); ?>">
<INPUT name="XID" type="hidden" value="<? echo($XID); ?>">
<INPUT name="Amount" type="hidden" value="<? echo($Amount); ?>">
<INPUT name="Currency" type="hidden" value="<? echo($Currency); ?>">
     
<CENTER>
    <TABLE width="599" border="0" cellpadding="0" cellspacing="0">
      <TBODY>
	  
        <TR> 
          <TD width="172" height="59" align="center" valign="middle" background="catalog/controller/payment/ykb/Moduler/images/top_left.gif"> 
            <p>&nbsp;</p></TD>
          <TD width="255" align="center" valign="middle" background="catalog/controller/payment/ykb/Moduler/images/top_middle.gif">&nbsp;</TD>
          <TD width="167" align="center" valign="middle" background="catalog/controller/payment/ykb/Moduler/images/top_right.gif">&nbsp;</TD>
          <TD width="5" align="center" valign="middle">&nbsp;</TD>
        </TR>
        <TR> 
          <td height="83" colspan="3" align="center" valign="middle" background="catalog/controller/payment/ykb/Moduler/images/middle.gif"> 
            <h4> 
             <?php echo $sonuc; ?>
            </h4></td>
          <td width="5" height="6" align="center" valign="middle">&nbsp;</td>
        </TR>
        <TR> 
          <td height="90" colspan="3" align="center" valign="middle" background="catalog/controller/payment/ykb/Moduler/images/middle.gif"> 
<table width="260" height="48" border="0" cellpadding="0" cellspacing="0">
              <tr> 
                <td width="90" height="25"><h5>Sipariş No </h5></td>
                <td width="169" height="25"><h5>&nbsp;<? echo($XID);?></h5></td>
              </tr>
              <tr> 
                <td width="90" height="25"> <h5>Tutar : <br>
                  </h5></td>
                <td width="169" height="25"><h5>&nbsp;<? echo $tutar; ?></h5></td>
              </tr>
              <tr> 
                <td width="90" height="25"><h5>Hata Mesajı : </h5></td>
                <td width="169" height="25"><h5>&nbsp;<? echo($hatamesaji);?></h5></td>
              </tr>
            </table>
          </td>
          <td width="5" height="6" align="center" valign="middle">&nbsp;</td>
        </TR>
        
       
        <TR> 
          <td height="135" colspan="3" align="center" valign="middle" background="catalog/controller/payment/ykb/Moduler/images/middle.gif"> 
            <table width="64%" border="0" cellspacing="0" cellpadding="0">
              <tr> 
                <td align="center" valign="middle"> <fieldset
					style="border: 1px solid #000000;">
                  <legend><font
					style="font-size:12px; color:#ff0000"> <B><font
					face="Arial, Helvetica, sans-serif">3D-Secure Bilgileri</font></B></font> 
                  </legend>
                  <table width="348" height="48" border="0" cellpadding="0" cellspacing="0">
                    <tr> 
                      <td width="100" height="25"><h5><strong>Onay Statüsü : </strong></h5></td>
                      <td width="248" height="25"><h5>&nbsp;<? echo($MDStatus);?></h5></td>
                    </tr>
                    <tr> 
                      <td width="100" height="25"> <h5><strong> Hata Kodu :</strong> 
                          <br>
                        </h5></td>
                      <td width="248" height="25"><h5>&nbsp;<? echo($STXStatus);?></h5></td>
                    </tr>
                    <tr> 
                      <td width="100" height="25"><h5><strong>Hata Mesajı :</strong></h5></td>
                      <td width="248" height="25"><h5>&nbsp;<? echo($ErrorMessage);?></h5></td>
                    </tr>
                  </table>
                  </fieldset></td>
              </tr>
            </table></td>
          <td width="5" height="135" align="center" valign="middle">&nbsp;</td>
        </TR>
       
        <TR> 
          <td height="38" colspan="3" align="center" valign="bottom" background="images/middle.gif"> 
            <?php echo $okbuton; ?>
            <a href="<?php echo(MERCHANT_INIT_URL);?>">
			<img src="catalog/controller/payment/ykb/Moduler/images/button_iptal.gif" width="67" height="20" border="0"/>
			</a> 
		  </td>
          <td width="5" height="38" align="center" valign="middle">&nbsp;</td>
        </TR>
        <TR> 
          <td height="43" align="center" valign="middle" background="images/bottom_left.gif">&nbsp;</td>
          <td height="43" align="center" valign="middle" background="images/bottom_middle.gif">&nbsp;</td>
          <td height="43" align="center" valign="middle" background="images/bottom_right.gif">&nbsp;</td>
          <td width="5" height="43" align="center" valign="middle">&nbsp;</td>
        </TR>
        <TR> 
          <TD height="35" colspan="3" align="center" valign="middle"><img src="catalog/controller/payment/ykb/Moduler/images/ykblogo.gif" width="115" height="17"></TD>
          <TD width="5" align="center" valign="middle">&nbsp;</TD>
        </TR>
      </TBODY>
    </TABLE>
</CENTER>
</FORM>
  <?php echo $content_bottom; ?></div>
<?php echo $footer; ?>

