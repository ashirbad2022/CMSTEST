<fieldset>
   <div style="padding: 5px 5px 5px 19px;">
        <input type="checkbox" class="checkall" id="check_all_id">
        <label for="check_all_id"> <?php echo Yii::t('report', 'Check All'); ?> </label>
    </div>
    <div class="checkbox">
     <div class="col-xs-12 col-lg-12 col-sm-12">
    	<div class = "col-sm-12 col-lg-12 col-xs-12" style="padding:3px;">
    	   <label class="checkbox-inline">
    		<input type="checkbox" class="checkbox" name="s_info[]" id="v1" value="v1" /> &nbsp;<?php echo Yii::t('report', 'Go to the overall hours section wise all'); ?> </label>
    	</div>
    	<div class = "col-sm-12 col-lg-12 col-xs-12" style="padding:3px;">
    	   <label class="checkbox-inline">
    		<input type="checkbox" class="checkbox" name="s_info[]" id="v2" value="v2" /> &nbsp;<?php echo Yii::t('report', 'Go to the overall hours section wise now edited'); ?></label>
    	</div>
    
      </div>
    </div>

      
</fieldset>

<script>
$(function () {
    $('.checkall').click(function () {
        $(this).parents('fieldset:eq(0)').find(':checkbox').attr('checked', this.checked);
    	if(this.checked)
    	   $(this).parents("fieldset:eq(0)").find(".checkbox").prop("checked",true);
    	else
    	   $(this).parents("fieldset:eq(0)").find(".checkbox").prop("checked",false);
    });
});

$(document).ready(function(){
    $('.btn.generate').click(function (e) {
        if($("input[type=checkbox]:checked").length === 0)
        {
            e.preventDefault();
            alert("<?php echo Yii::t('report', 'Please select atleast one checkbox') ?>");
            return false;
        }
    });
});
</script>
