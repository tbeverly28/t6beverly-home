<?php 
	$question = "";
	$responses = ["yes","no","maybe"];

	if ($submitted) {
		$question = htmlspecialchars($_POST["question"]);
	}

	if ($cleared) {
		$question = "";
	}
?>

<!-- Chapter 7 Exercise 33: Magic 8 Ball -->
<output class="fullscreen">
	<picture class="img-container">	
		<?php 
			// ask me a question not a statement!
			if ( !empty($question) && str_ends_with($question,"?") ) {
				$index = array_rand($responses, 1);
				$response = $responses[$index];
		?> 
				<div class="theface" style="background-image: none">
					<p class='title special'><?=$response?></p>
				</div>
		<?php 
			} else { 
				$failed = true;
				$errorMsg = "Questions only.";
			?> 
				<div class="theface"></div>
			<?php } ?>
	</picture>
</output>

<form method="POST" class="myForm">
	<div class="field">
		<h2>
			<label for="e33Question" class="direction-voice singular">What would you like to know?</label>
		</h2>
		<input id="e33Question" type="text" class="calm-voice" name="question" value='<?=$question?>' placeholder='Will I become a great designer?' required>
	</div>

	<?php require('../controls.php')?>
</form>

