<?php echo $header; ?>
<?php if ($error_warning) { ?>
<div class="warning"><?php echo $error_warning; ?></div>
<?php } ?>
<div class="box">
  <div class="left"></div>
  <div class="right"></div>
  <div class="heading">
    <h1><img src="view/image/payment.png" alt="" /> <?php echo $heading_title; ?></h1>
    <div class="buttons"><a onclick="$('#form').submit();" class="button"><span><?php echo $button_save; ?></span></a><a onclick="location='<?php echo $cancel; ?>';" class="button"><span><?php echo $button_cancel; ?></span></a></div>
  </div>
  <div class="content">
    <form action="<?php echo $action; ?>" method="post" enctype="multipart/form-data" id="form">
      <table class="form">
		<?php 
		if (!empty($banks)) {
			foreach($banks as $code => $arr) { ?>
			<tr>
			  <td><?php echo $banks[$code]['img']; ?></td>
			  <td></td>
			</tr>
			<?php if (isset($banks[$code]['entry_storecode'])) { ?>
			<tr>			
			  <td><?php echo $banks[$code]['entry_storecode']; ?></td>
			  <td><input type="text" name="sanalpostr_<?php echo $code; ?>_storecode" value="<?php echo $banks[$code]['storecode']; ?>" />
				<?php if (isset($banks[$code]['error_storecode'])) { ?>
				<span class="error"><?php echo $banks[$code]['error_storecode']; ?></span>
				<?php } ?></td>
			</tr>
			<?php } ?>
			<?php if (isset($banks[$code]['entry_terminalid'])) { ?>
			<tr>			
			  <td><?php echo $banks[$code]['entry_terminalid']; ?></td>
			  <td><input type="text" name="sanalpostr_<?php echo $code; ?>_terminalid" value="<?php echo $banks[$code]['terminalid']; ?>" />
				<?php if (isset($banks[$code]['error_terminalid'])) { ?>
				<span class="error"><?php echo $banks[$code]['error_terminalid']; ?></span>
				<?php } ?></td>
			</tr>
			<?php } ?>
			<?php if (isset($banks[$code]['entry_terminaluserid'])) { ?>
			<tr>			
			  <td><?php echo $banks[$code]['entry_terminaluserid']; ?></td>
			  <td><input type="text" name="sanalpostr_<?php echo $code; ?>_terminaluserid" value="<?php echo $banks[$code]['terminaluserid']; ?>" />
				<?php if (isset($banks[$code]['error_terminaluserid'])) { ?>
				<span class="error"><?php echo $banks[$code]['error_terminaluserid']; ?></span>
				<?php } ?></td>
			</tr>
			<?php } ?>				
			<?php if (isset($banks[$code]['entry_posnet_mid'])) { ?>
			<tr>			
			  <td><?php echo $banks[$code]['entry_posnet_mid']; ?></td>
			  <td><input type="text" name="sanalpostr_<?php echo $code; ?>_posnet_mid" value="<?php echo $banks[$code]['posnet_mid']; ?>" />
				<?php if (isset($banks[$code]['error_posnet_mid'])) { ?>
				<span class="error"><?php echo $banks[$code]['error_posnet_mid']; ?></span>
				<?php } ?></td>
			</tr>
			<?php } ?>
			<?php if (isset($banks[$code]['entry_posnet_tid'])) { ?>
			<tr>			
			  <td><?php echo $banks[$code]['entry_posnet_tid']; ?></td>
			  <td><input type="text" name="sanalpostr_<?php echo $code; ?>_posnet_tid" value="<?php echo $banks[$code]['posnet_tid']; ?>" />
				<?php if (isset($banks[$code]['error_posnet_tid'])) { ?>
				<span class="error"><?php echo $banks[$code]['error_posnet_tid']; ?></span>
				<?php } ?></td>
			</tr>
			<?php } ?>
			<?php if (isset($banks[$code]['entry_posnet_no'])) { ?>
			<tr>			
			  <td><?php echo $banks[$code]['entry_posnet_no']; ?></td>
			  <td><input type="text" name="sanalpostr_<?php echo $code; ?>_posnet_no" value="<?php echo $banks[$code]['posnet_no']; ?>" />
				<?php if (isset($banks[$code]['error_posnet_no'])) { ?>
				<span class="error"><?php echo $banks[$code]['error_posnet_no']; ?></span>
				<?php } ?></td>
			</tr>
			<?php } ?>
			<?php if (isset($banks[$code]['entry_pos_no'])) { ?>
			<tr>			
			  <td><?php echo $banks[$code]['entry_pos_no']; ?></td>
			  <td><input type="text" name="sanalpostr_<?php echo $code; ?>_pos_no" value="<?php echo $banks[$code]['pos_no']; ?>" />
				<?php if (isset($banks[$code]['error_pos_no'])) { ?>
				<span class="error"><?php echo $banks[$code]['error_pos_no']; ?></span>
				<?php } ?></td>
			</tr>
			<?php } ?>	
			<?php if (isset($banks[$code]['entry_xcip'])) { ?>
			<tr>			
			  <td><?php echo $banks[$code]['entry_xcip']; ?></td>
			  <td><input type="text" name="sanalpostr_<?php echo $code; ?>_xcip" value="<?php echo $banks[$code]['xcip']; ?>" />
				<?php if (isset($banks[$code]['error_xcip'])) { ?>
				<span class="error"><?php echo $banks[$code]['error_xcip']; ?></span>
				<?php } ?></td>
			</tr>
			<?php } ?>
			<?php if (isset($banks[$code]['entry_protocol'])) { ?>
			<tr>			
			  <td><?php echo $banks[$code]['entry_protocol']; ?></td>
			  <td><input type="text" name="sanalpostr_<?php echo $code; ?>_protocol" value="<?php echo $banks[$code]['protocol']; ?>" />
				<?php if (isset($banks[$code]['error_protocol'])) { ?>
				<span class="error"><?php echo $banks[$code]['error_protocol']; ?></span>
				<?php } ?></td>
			</tr>
			<?php } ?>			
			<?php if (isset($banks[$code]['entry_username'])) { ?>
			<tr>
			  <td><?php echo $banks[$code]['entry_username'] ?></td>
			  <td><input type="text" name="sanalpostr_<?php echo $code; ?>_username" value="<?php echo $banks[$code]['username']; ?>" />
				<?php if (isset($banks[$code]['error_username'])) { ?>
				<span class="error"><?php echo $banks[$code]['error_username']; ?></span>
				<?php } ?></td>
			</tr>
			<?php } ?>
			<?php if (isset($banks[$code]['entry_password'])) { ?>
			<tr>
			  <td><?php echo $banks[$code]['entry_password'] ?></td>
			  <td><input type="password" name="sanalpostr_<?php echo $code; ?>_password" value="<?php echo $banks[$code]['password']; ?>" />
				<?php if (isset($banks[$code]['error_password'])) { ?>
				<span class="error"><?php echo $banks[$code]['error_password']; ?></span>
				<?php } ?></td>
			</tr>
			<?php } ?>
			<?php if (isset($banks[$code]['entry_tdkey'])) { ?>
			<tr>
			  <td><?php echo $banks[$code]['entry_tdkey'] ?></td>
			  <td><input type="password" name="sanalpostr_<?php echo $code; ?>_tdkey" value="<?php echo $banks[$code]['tdkey']; ?>" />
				<?php if (isset($banks[$code]['error_tdkey'])) { ?>
				<span class="error"><?php echo $banks[$code]['error_tdkey']; ?></span>
				<?php } ?></td>
			</tr>
			<?php } ?>
			<tr>
			  <td>&nbsp;</td>
			  <td>&nbsp;</td>
			</tr>			
		<?php }
		}
		?>
        <tr>
          <td colspan="2">
            <div><?php echo $text_bankpanel_title; ?></div>
            <div>
                <iframe id=myframe name="myframe" src="../sanalpostr/insts/index.php" scrolling="yes" marginwidth="0" marginheight="0" frameborder="0" style="overflow:visible; width:100%; height:370px;"></iframe>
            </div>
          </td>
        </tr>       
        <tr>
            <td><?php echo $entry_order_status; ?></td>
            <td><select name="sanalpostr_order_status_id">
                <?php foreach ($order_statuses as $order_status) { ?>
                <?php if ($order_status['order_status_id'] == $sanalpostr_order_status_id) { ?>
                <option value="<?php echo $order_status['order_status_id']; ?>" selected="selected"><?php echo $order_status['name']; ?></option>
                <?php } else { ?>
                <option value="<?php echo $order_status['order_status_id']; ?>"><?php echo $order_status['name']; ?></option>
                <?php } ?>
                <?php } ?>
              </select></td>
        </tr>
        <tr>
          <td><?php echo $entry_geo_zone; ?></td>
          <td><select name="sanalpostr_geo_zone_id">
              <option value="0"><?php echo $text_all_zones; ?></option>
              <?php foreach ($geo_zones as $geo_zone) { ?>
              <?php if ($geo_zone['geo_zone_id'] == $sanalpostr_geo_zone_id) { ?>
              <option value="<?php echo $geo_zone['geo_zone_id']; ?>" selected="selected"><?php echo $geo_zone['name']; ?></option>
              <?php } else { ?>
              <option value="<?php echo $geo_zone['geo_zone_id']; ?>"><?php echo $geo_zone['name']; ?></option>
              <?php } ?>
              <?php } ?>
            </select></td>
        </tr>
          <tr>
            <td><?php echo $entry_status; ?></td>
            <td><select name="sanalpostr_status">
                <?php if ($sanalpostr_status) { ?>
                <option value="1" selected="selected"><?php echo $text_enabled; ?></option>
                <option value="0"><?php echo $text_disabled; ?></option>
                <?php } else { ?>
                <option value="1"><?php echo $text_enabled; ?></option>
                <option value="0" selected="selected"><?php echo $text_disabled; ?></option>
                <?php } ?>
              </select></td>
          </tr>
          <tr>
            <td><?php echo $entry_sort_order; ?></td>
            <td><input type="text" name="sanalpostr_sort_order" value="<?php echo $sanalpostr_sort_order; ?>" size="1" /></td>
          </tr>
      </table>
    </form>
  </div>
</div>
<?php echo $footer; ?>