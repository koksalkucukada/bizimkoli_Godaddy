<?php echo $header; ?>
<div id="content">
  <div class="breadcrumb">
    <?php foreach ($breadcrumbs as $breadcrumb) { ?>
    <?php echo $breadcrumb['separator']; ?><a href="<?php echo $breadcrumb['href']; ?>"><?php echo $breadcrumb['text']; ?></a>
    <?php } ?>
  </div>
  <?php if ($error_warning) { ?>
  <div class="warning"><?php echo $error_warning; ?></div>
  <?php } ?>
  <div class="box">
    <div class="heading">
      <h1><img src="view/image/payment.png" alt="" /> <?php echo $heading_title; ?></h1>
      <div class="buttons"><a onclick="$('#form').submit();" class="button"><span><?php echo $button_save; ?></span></a><a onclick="location = '<?php echo $cancel; ?>';" class="button"><span><?php echo $button_cancel; ?></span></a></div>
    </div>
    <div class="content">
      <form action="<?php echo $action; ?>" method="post" enctype="multipart/form-data" id="form">
        <table class="form">
         
          <tr>
            <td><?php echo $lbl_durum; ?></td>
            <td><select name="ykb_pos_status">
                <?php if ($ykb_pos_status) { ?>
                <option value="1" selected="selected"><?php echo $text_enabled; ?></option>
                <option value="0"><?php echo $text_disabled; ?></option>
                <?php } else { ?>
                <option value="1"><?php echo $text_enabled; ?></option>
                <option value="0" selected="selected"><?php echo $text_disabled; ?></option>
                <?php } ?>
              </select></td>
          </tr>
		    <tr>
            <td><?php echo $lbl_aktif; ?></td>
            <td><select name="ykb_pos_aktif">
                <?php if ($ykb_pos_aktif) { ?>
                <option value="1" selected="selected"><?php echo $lbl_test; ?></option>
                <option value="0"><?php echo $lbl_gercek; ?></option>
                <?php } else { ?>
                <option value="1"><?php echo $lbl_test; ?></option>
                <option value="0" selected="selected"><?php echo $lbl_gercek; ?></option>
                <?php } ?>
              </select>
			 
			  </td>
          </tr>
		  
		   <tr>
            <td><span class="required">*</span> <?php echo $lbl_mid; ?></td>
            <td><input type="text" name="ykb_pos_mid" value="<?php echo $ykb_pos_mid; ?>" />
              <?php if ($error_mid) { ?>
              <span class="error"><?php echo $error_mid; ?></span>
              <?php } ?></td>
          </tr>
		  
		   <tr>
            <td><span class="required">*</span> <?php echo $lbl_tid; ?></td>
            <td><input type="text" name="ykb_pos_tid" value="<?php echo $ykb_pos_tid; ?>" />
              <?php if ($error_tid) { ?>
              <span class="error"><?php echo $error_tid; ?></span>
              <?php } ?></td>
          </tr>
		  
		   <tr>
            <td><?php echo $lbl_posnetid; ?></td>
            <td><input type="text" name="ykb_pos_posnetid" value="<?php echo $ykb_pos_posnetid; ?>" />
              </td>
          </tr>
		  
		    <tr>
            <td><?php echo $lbl_3d_durumu; ?></td>
            <td><select name="ykb_pos_3d_durumu">
                <?php if ($ykb_pos_3d_durumu) { ?>
                <option value="1" selected="selected"><?php echo $text_enabled; ?></option>
                <option value="0"><?php echo $text_disabled; ?></option>
                <?php } else { ?>
                <option value="1"><?php echo $text_enabled; ?></option>
                <option value="0" selected="selected"><?php echo $text_disabled; ?></option>
                <?php } ?>
              </select>
			  &nbsp;  &nbsp; 
			  <?php echo $lbl_3d_sifre; ?>
			  <input type="text" name="ykb_pos_sifre" value="<?php echo $ykb_pos_sifre; ?>" />
			  </td>
          </tr>
		  
		  
		  
          <tr>
            <td><?php echo $lbl_sort_order; ?></td>
            <td><input type="text" name="ykb_pos_sort_order" value="<?php echo $ykb_pos_sort_order; ?>" size="1" /></td>
          </tr>
		  
		  
          <tr>
            <td><?php echo $lbl_taksit; ?>&nbsp;</td>
            <td>
			1.
			 <input type="text" name="ykb_pos_taksit_1" value="<?php echo $ykb_pos_taksit_1; ?>" size="1" />
			2.
			<input type="text" name="ykb_pos_taksit_2" value="<?php echo $ykb_pos_taksit_2; ?>" size="1" />
			3.
			<input type="text" name="ykb_pos_taksit_3" value="<?php echo $ykb_pos_taksit_3; ?>" size="1" />
			4.
			<input type="text" name="ykb_pos_taksit_4" value="<?php echo $ykb_pos_taksit_4; ?>" size="1" />
			5.
			<input type="text" name="ykb_pos_taksit_5" value="<?php echo $ykb_pos_taksit_5; ?>" size="1" />
			6.
			<input type="text" name="ykb_pos_taksit_6" value="<?php echo $ykb_pos_taksit_6; ?>" size="1" />
			7.
			<input type="text" name="ykb_pos_taksit_7" value="<?php echo $ykb_pos_taksit_7; ?>" size="1" />
			8.
			<input type="text" name="ykb_pos_taksit_8" value="<?php echo $ykb_pos_taksit_8; ?>" size="1" />
			9.
			<input type="text" name="ykb_pos_taksit_9" value="<?php echo $ykb_pos_taksit_9; ?>" size="1" />
			10.
			<input type="text" name="ykb_pos_taksit_10" value="<?php echo $ykb_pos_taksit_10; ?>" size="1" />
			11.
			<input type="text" name="ykb_pos_taksit_11" value="<?php echo $ykb_pos_taksit_11; ?>" size="1" />
			12.
			<input type="text" name="ykb_pos_taksit_12" value="<?php echo $ykb_pos_taksit_12; ?>" size="1" />
			<br />
			<br />
			13.
			<input type="text" name="ykb_pos_taksit_13" value="<?php echo $ykb_pos_taksit_13; ?>" size="1" />
			14.
			<input type="text" name="ykb_pos_taksit_14" value="<?php echo $ykb_pos_taksit_14; ?>" size="1" />
			15.
			<input type="text" name="ykb_pos_taksit_15" value="<?php echo $ykb_pos_taksit_15; ?>" size="1" />
			16.
			<input type="text" name="ykb_pos_taksit_16" value="<?php echo $ykb_pos_taksit_16; ?>" size="1" />
			17.
			<input type="text" name="ykb_pos_taksit_17" value="<?php echo $ykb_pos_taksit_17; ?>" size="1" />
			18.
			<input type="text" name="ykb_pos_taksit_18" value="<?php echo $ykb_pos_taksit_18; ?>" size="1" />
			19.
			<input type="text" name="ykb_pos_taksit_19" value="<?php echo $ykb_pos_taksit_19; ?>" size="1" />
			20.
			<input type="text" name="ykb_pos_taksit_20" value="<?php echo $ykb_pos_taksit_20; ?>" size="1" />
			21.
			<input type="text" name="ykb_pos_taksit_21" value="<?php echo $ykb_pos_taksit_21; ?>" size="1" />
			22.
			<input type="text" name="ykb_pos_taksit_22" value="<?php echo $ykb_pos_taksit_22; ?>" size="1" />
			23.
			<input type="text" name="ykb_pos_taksit_23" value="<?php echo $ykb_pos_taksit_23; ?>" size="1" />
			24.
			<input type="text" name="ykb_pos_taksit_24" value="<?php echo $ykb_pos_taksit_24; ?>" size="1" />
			</td>
          </tr>
        </table>
      </form>
    </div>
  </div>
</div>
<?php echo $footer; ?> 