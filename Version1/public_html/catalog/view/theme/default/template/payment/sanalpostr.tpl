<div class="content">
<form name="payform" id="payform">
<table width='100%' border='0' cellpadding='0' cellspacing='0'>
    <tr>
        <td width='315'><img src='sanalpostr/front/3d_secure_logo.png' alt='3dsecure'/>&nbsp;<img src='sanalpostr/front/visa3d.png' alt='visa3d' />&nbsp;<img src='sanalpostr/front/mc_securecode.png' alt='mcsecurecode' /></td>
    </tr>
</table>
<br>
<table width='100%' border='0' cellpadding='0' cellspacing='0'>
    <tr>
        <td width='450' align='left' valign='top'>
        <table width='450'>
            <tr>
                <td width='165' valign='top'><span style='font:Arial; font-size:11px; font-weight:bold;'><?php echo $text_choose_card; ?></span></td>
                <td width='285'><?php echo $banks; ?></td>
            </tr>
            <tr>
                <td style='font:Arial; font-size:11px; font-weight:bold;'><?php echo $text_card_owner; ?></td>
                <td><input type='text' name='cc_name' id='cc_name' size='15' value='' style='text-transform:uppercase;' autocomplete='off' /></td>
            </tr>          
            <tr>
                <td style='font:Arial; font-size:11px; font-weight:bold;'><?php echo $text_card_number; ?></td>
                <td><input type='text' name='cc_ccno1' id='cc_ccno1' size='2' value='' maxlength='4' onkeyup='goNext(this.value,"cc_ccno2");' autocomplete='off'>&nbsp;<input type='text' name='cc_ccno2' id='cc_ccno2' size='2' value='' maxlength='4' onkeyup='goNext(this.value,"cc_ccno3");' autocomplete='off'>&nbsp;<input type='text' name='cc_ccno3' id='cc_ccno3' size='2' value='' maxlength='4' onkeyup='goNext(this.value.toString(),"cc_ccno4");' autocomplete='off'>&nbsp;<input type='text' name='cc_ccno4' id='cc_ccno4' size='2' value='' maxlength='4' autocomplete='off'></td>
            </tr>
            <tr>
                <td style='font:Arial; font-size:11px; font-weight:bold;'><?php echo $text_card_code; ?></td>
                <td><input type='text' name='cc_cvv2' id='cc_cvv2' size='4' value='' maxlength='3' autocomplete='off'/></td>
            </tr>
            <tr>
                <td style='font:Arial; font-size:11px; font-weight:bold;'><?php echo $text_card_expire; ?></td>
                <td>
                	<select name='cc_ccexpm' id='cc_ccexpm'><option value='' selected='selected'></option><?php echo $exp_months; ?></select>&nbsp;<select name='cc_ccexpy' id='cc_ccexpy'><option value='' selected='selected'></option><?php  echo $exp_years; ?></select>
                </td>
            </tr>
            <tr>
                <td style='font:Arial; font-size:11px; font-weight:bold;'><?php echo $text_card_type; ?></td>
                <td>
                    <select name='cc_cctype' id='cc_cctype'>
                        <option value=''></option>
                        <option value='1'>Visa</option>
                        <option value='2'>MasterCard</option>
                    </select>            
                </td>
            </tr>
            <tr>
                <td valign='top' style='font:Arial; font-size:11px; font-weight:bold;'><?php echo $text_total; ?></td>
                <td style='font-weight:bold; color:#990000'><span id='TotalAmount'><?php  echo $amount; ?></span>&nbsp;TL<br><span id='is_info' style='font-size:9px; display:none;'></span></td>
            </tr>
            <tr>
                <input type='hidden' name='oid' id='oid' value='<?php echo $oid; ?>' />
                <input type='hidden' name='orgTotal' id='orgTotal' value='<?php  echo $amount; ?>' />
                <input type='hidden' name='inst' id='inst' value='' />
                <input type='hidden' name='rate' id='rate' value='' />
				<input type='hidden' name='rateamt' id='rateamt' value='' />
				<input type='hidden' name='code' id='code' value='' />
				<input type='hidden' name='newTotal' id='newTotal' value='<?php  echo $amount; ?>'/>
				<input type='hidden' name='xid' id='xid' value='<?php  echo $xid; ?>'/>
				<input type='hidden' name='postType' id='postType' value=''/>
				<input type='hidden' name='payresult' id='payresult' value=''/>
				<input type='hidden' name='customer_name' value='<?php  echo $customer_name; ?>'/>
				<input type='hidden' name='customer_email' value='<?php  echo $customer_email; ?>'/>
				<input type='hidden' id="curr_code" name='curr_code' value='<?php  echo $curr_code; ?>'/>
				<input type='hidden' id="curr_sym_pos" name='curr_sym_pos' value='<?php  echo $curr_sym_pos; ?>'/>
				<input type='hidden' id="curr_sym" name='curr_sym' value='<?php  echo $curr_sym; ?>'/>				
            </tr>
            <tr>
                <td>&nbsp;</td>
                <td ><input type='button' name='button' id='button' value='&Ouml;deme Yap' onClick='payNow();' style='cursor:pointer;'/></td>
            </tr>
            <tr>
                <td height='28' align='left' valign='top'><img src='sanalpostr/front/loading.gif' style='display:none;' id='loading'></td>
                <td><img height='28' width='1' border="0" src='sanalpostr/front/space.gif'/></td>
            </tr>
        </table>
    </td>
    <td align='left' valign='top'>
    	<div id='is' style='display:none; vertical-align:top;'></div>
    </td>
</tr>
</table>
<div id='result' style='display:none;'></div>
<script type="text/javascript" src="sanalpostr/insts/js/jquery.js" ></script>
<script type="text/javascript" src="sanalpostr/front/payment.js" ></script>
</form>
</div>