<?php 
	$input = "test";

	if ( isset($_POST["submitted"]) ) {
		$input = htmlspecialchars($_POST["input"]); 
	}

	if ( isset($_POST["clear"]) ) {
		$input = "";
	}
?>

<!-- Chapter 2 Exercise 2: Counting Characters -->
<form-wrapper class="slim">
	<div class="output">
		<?php
			if ( isset($input) && $input !== '' ) { 
				$count = strlen($input);
		?>

		<p class='calm-voice special'>"<?=$input?>" has <?=$count?> characters.</p>

		<?php } ?>

		<picture class="img-container">
			<div class="theface"></div>
		</picture>
	</div>

	<form method="POST" class="myForm">
		<div class="field">
			<label class="direction-voice">Input String</label>
			<input type="text" class="calm-voice" name="input" value='<?=$input?>'>
		</div>

		<div class="controls">
			<?php if ( isset($_POST["submitted"]) ) { ?>
				<p class="calm-voice confirmation">Submitted!</p>
			<? } ?>
			
			<button type="submit" name="clear" class="direction-voice">Clear</button>

			<button type="submit" name="submitted" class="direction-voice submit">Submit</button>
		</div>
	</form>
</form-wrapper>


