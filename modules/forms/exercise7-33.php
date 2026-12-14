<?php 
	$question = "";
	$responses = ["yes","no","maybe"];

	if ( isset($_POST["submitted"]) ) {
		$question = htmlspecialchars($_POST["question"]);
	}
?>

<!-- Chapter 7 Exercise 33: Magic 8 Ball -->
<form method="POST" class="myForm">
	<div class="field">
		<label for="e33Question" class="direction-voice">What would you like to know?</label>

		<input id="e33Question" type="text" class="calm-voice" name="question" value='<?=$question?>' placeholder='Will I become a great designer?' required>
	</div>

	<a href="form-garden/e4p?id=<?=$id?>" class="direction-voice reset">Reset</a>

	<button type="submit" name="submitted" class="direction-voice">Submit</button>
</form>

<div class="output">
	<picture class="img-container">	
		<?php 
			// ask me a question not a statement!
			if ( !empty($question) && str_ends_with($question,"?") ) {
				$index = array_rand($responses, 1);
				$response = $responses[$index];
		?> 
				<div class="theface" style="background-image: none">
					<p class='title special'><?=$response?></p>
		<?php 
			} else { ?> 
				<div class="theface">
			<?php } ?>
				</div>
	</picture>
</div>