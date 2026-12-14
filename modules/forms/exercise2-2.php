<?php 
	$input = "test";

	if ( isset($_POST["submitted"]) ) {
		$input = htmlspecialchars($_POST["input"]); 
	}
?>

<!-- Chapter 2 Exercise 2: Counting Characters -->
<form method="POST" class="myForm">
	<div class="field">
		<label class="direction-voice">Input String</label>
		<input type="text" class="calm-voice" name="input" value='<?=$input?>'>
	</div>

	<a href="form-garden/e4p?id=<?=$id?>" class="direction-voice reset">Reset</a>

	<button type="submit" name="submitted" class="direction-voice">Submit</button>
</form>

<div class="output">
	<h3 class="attention-voice">output</h3>
	<?php
		if ( isset($input) && $input !== '' ) { 
			$count = strlen($input);
	?>

	<p class='calm-voice special'>"<?=$input?>" has <?=$count?> characters.</p>

	<?php } ?>
</div>