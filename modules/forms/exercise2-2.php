<?php 
	$text = "test";

	if ($submitted) {
		$text = htmlspecialchars(trim($_POST["text"])); 
	}

	if ($cleared) {
		$text = "";
	}
?>

<!-- Chapter 2 Exercise 2: Counting Characters -->
<form method="POST" class="myForm">
	<div class="field">
		<h2><label for="e4Text" class="direction-voice singular">Enter text</label></h2>
		<input id="e4Text" type="text" class="calm-voice" name="text" value='<?=$text?>'>
	</div>

	<?php require('../controls.php')?>
</form>

<output>
	<div class="theface"></div>

	<?php
		if ( isset($text) && $text !== '' ) { 
			$count = strlen($text);
	?>

	<p class='calm-voice special'>"<?=$text?>" contains <?=$count?> characters. Thank you ࿐ ࿔*:･ﾟ</p>

	<?php } else {
		$failed = true;
		$errorMsg = "Text must be non-empty.";
	}?>
</output>


