<h2><?php echo $text_credit_card; ?></h2>

<div id="payment">
<form action="index.php?route=payment/ykb_pos/send" method="post">
  <table id ="form" class="form">
    <tr>
      <td width="17"><?php echo $entry_cc_owner; ?></td>
      <td width="170"><input type="text" name="cc_owner" value="" />	  </td>
      <td width="274" rowspan="4" valign="top"><?php echo $taksit?> </td>
    </tr>
    <tr>
      <td><?php echo $entry_cc_number; ?></td>
      <td><input type="text" name="ccno" value="" /></td>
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
      <td valign="top"><input name="cvv" type="text" /></td>
    </tr>
  </table>
  <div class="buttons">
  <div class="right">
   <input name="anahtar" value="<?php echo $anahtar; ?>" type="hidden" />
  <input class="button" type="submit" value="<?php echo $button_confirm; ?>" /></div>
</div>
</form>
</div>

