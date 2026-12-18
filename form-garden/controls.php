<fieldset class="controls">
	<?php 
	if ($submitted) {
		if ($failed) { ?>
		<p class="direction-voice submitFail">Error!</p>		
	<?php } else { ?>
		<p class="direction-voice submitSuccess">Submitted!</p>
	<?php } 
	} ?>
	
	<button type="submit" name="submitted" class="submit direction-voice">Submit</button>

	<!-- clear goes second to prevent "enter" key submission -->
	<button type="submit" name="clear" class="clear direction-voice">Clear</button>
</fieldset>

<?php if ($submitted && $failed) { ?>
	<p class="direction-voice formError"><?=$errorMsg?></p>
<?php } ?>