<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<?php echo $header; ?><?php echo $column_left; ?><?php echo $column_right; ?>
<div id="content"><?php echo $content_top; ?>
<FORM name="formName" method="post" action="<?php echo $ykbOOSURL; ?>">
<INPUT name="posnetData" type="hidden" id="posnetData" value="<? echo $posnetData; ?>">
<INPUT name="posnetData2" type="hidden" id="posnetData2" value="<? echo $posnetData2; ?>">
<INPUT name="digest" type="hidden" id="sign" value="<? echo $digest; ?>">
<INPUT name="mid" type="hidden" id="mid" value="<? echo $mid; ?>">
<INPUT name="posnetID" type="hidden" id="posnetID" value="<? echo $posnetID; ?>">
<INPUT name="vftCode" type="hidden" id="vftCode" value="<? echo $vftCode; ?>">
<INPUT name="lang" type="hidden" id="lang" value="tr">
<INPUT name="url" type="hidden" id="url">
<INPUT name="merchantReturnURL" type="hidden" id="merchantReturnURL" value="<? echo $merchantReturnURL; ?>">

<BR>      
<BR>      
<BR>      
<CENTER>
    <TABLE width="599" height="322" border="0" cellpadding="0" cellspacing="0">
      <TBODY>
	  <TR> 
          <TD width="172" height="59" align="center" valign="middle" background="catalog/controller/payment/ykb/Moduler/images/top_left.gif"> 
            <p>&nbsp;</p></TD>
          <TD width="255" height="59" align="center" valign="middle" background="catalog/controller/payment/ykb/Moduler/images/top_middle.gif">&nbsp;</TD>
          <TD width="167" height="59" align="center" valign="middle" background="catalog/controller/payment/ykb/Moduler/images/top_right.gif">&nbsp;</TD>
          <TD width="5" align="center" valign="middle">&nbsp;</TD>
        </TR>
        <TR> 
          <td colspan="3" align="center" valign="middle" background="catalog/controller/payment/ykb/Moduler/images/middle.gif"> 
            <h4>YKB Posnet 3D-Secure sistemine 
              <br>
              yönlenmek için lütfen aşağıdaki linke tıklayınız </h4></td>
          <td width="5" height="87" align="center" valign="middle">&nbsp;</td>
        </TR>
        <TR> 
          <td height="60" colspan="3" align="center" valign="middle" background="catalog/controller/payment/ykb/Moduler/images/middle.gif"> 
            <table width="260" height="48" border="0" cellpadding="0" cellspacing="0">
<tr> 
                <td width="110" height="24"> 
<h5>Tutar : <br>
                  </h5></td>
                <td width="150" height="24">
                  <h5>&nbsp;<? echo $tutar; ?></h5></td>
              </tr>
              <tr> 
                <td height="24"> <h5>Taksit Sayısı</h5></td>
                <td height="24"> <h5>&nbsp;<? echo $instnumber; ?></h5></td>
              </tr>
              <tr> 
                <td width="93" height="24"><h5>Sipariş No : </h5></td>
                <td width="143" height="24"><h5>&nbsp;<? echo $xid; ?></h5></td>
              </tr>
            </table></td>
          <td width="5" height="60" align="center" valign="middle">&nbsp;</td>
        </TR>
        <TR> 
          <td height="38" colspan="3" align="center" valign="bottom" background="catalog/controller/payment/ykb/Moduler/images/middle.gif"> 
            <input name="imageField" type="image" src="catalog/controller/payment/ykb/Moduler/images/button_onayla.gif" width="67" height="20" border="0"
			onClick="javascript:document.form.submit();">
			
            &nbsp; <a href="<?php echo(MERCHANT_INIT_URL);?>"> <img src="catalog/controller/payment/ykb/Moduler/images/button_iptal.gif" width="67" height="20" border="0"/> 
            </a> </td>
          <td width="5" height="38" align="center" valign="middle">&nbsp;</td>
        </TR>
        <TR> 
          <td width="172" height="43" background="catalog/controller/payment/ykb/Moduler/images/bottom_left.gif">&nbsp;</td>
          <td width="255" height="43" background="catalog/controller/payment/ykb/Moduler/images/bottom_middle.gif">&nbsp;</td>
          <td width="167" height="43" background="catalog/controller/payment/ykb/Moduler/images/bottom_right.gif">&nbsp;</td>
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

