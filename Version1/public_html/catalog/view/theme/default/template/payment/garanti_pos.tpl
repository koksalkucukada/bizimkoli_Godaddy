<h2><?php echo $text_credit_card; ?></h2>
<div id="payment">
<form>
  <table id ="form" class="form">
    <tr>
      <td width="17"><?php echo $entry_cc_owner; ?></td>
      <td width="170"><input type="text" name="cc_owner" value="" />	  </td>
      <td width="274" rowspan="4" valign="top"><?php echo $taksit;?><br>
      </td>
    </tr>
    <tr>
      <td><?php echo $entry_cc_number; ?></td>
      <td><input type="text" name="cardnumber" value="" /></td>
    </tr>
    <tr>
      <td><?php echo $entry_cc_expire_date; ?></td>
      <td>
	    <select name="cardexpiredatemonth">
          <?php foreach ($months as $month) { ?>
          <option value="<?php echo $month['value']; ?>"><?php echo $month['text']; ?></option>
          <?php } ?>
        </select>
	  	  
	     <select name="cardexpiredateyear">
          <?php foreach ($yillar as $year) { ?>
          <option value="<?php echo $year['value']; ?>">20<?php echo $year['text']; ?></option>
          <?php } ?>
        </select>
	  </td>
    </tr>
    <tr>
      <td valign="top"><?php echo $entry_cc_cvv2; ?></td>
      <td valign="top"><input name="cardcvv2" type="text" />
	  <input name="anahtar" value="<?php echo $anahtar; ?>" type="hidden" /></td>
	 
    </tr>
  </table>
</form>
</div>
<div class="buttons">
  <div class="right"><a id="gonderbakalim" class="button"><span><?php echo $button_confirm; ?></span></a></div>
</div>
<script type="text/javascript"><!--
$('#gonderbakalim').bind('click', function() {
	$.ajax({
		type: 'POST',
		url: 'index.php?route=payment/garanti_pos/send',
		data: $("form").serialize(),
		dataType: 'json',		
		beforeSend: function() {
			$('#gonderbakalim').attr('disabled', true);
			
			$('#payment').before('<div class="attention"><img src="catalog/view/theme/default/image/loading.gif" alt="" /> <?php echo $text_wait; ?></div>');
		},
		success: function(json) {
			if (json['error']) {
				alert(json['error']);
				$('#gonderbakalim').attr('disabled', false);
			}
			
			if (json['success']) {
				location = json['success'];
			}
			
			$('.attention').remove();
						
			if (json['formolustur']) {
			   $('#payment').before('<div class="attention"><img src="catalog/view/theme/default/image/loading.gif" alt="" /> <?php echo $text_wait; ?></div>');
				$('body').append(json['formolustur']);
				$('#pos_form').submit();
			}
		}
	});
});
//--></script>