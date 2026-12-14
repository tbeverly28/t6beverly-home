<?php 
	$name = "Tahir";

	if ( isset($_POST["submitted"]) ) {
		$name = htmlspecialchars(trim($_POST["name"])); 
	}
?>

<!-- Chapter 2 Exercise 1: Saying Hello -->
<form method="POST" class="myForm">
	<div class="field">
		<label class="direction-voice">Name</label>
		<input type="text" class="calm-voice" name="name" value='<?=$name?>'>
	</div>

	<a href="form-garden/e4p?id=<?=$id?>" class="direction-voice reset">Reset</a>

	<button type="submit" name="submitted" class="direction-voice">Submit</button>
</form>

<div class="output">
	<h3 class="attention-voice">output</h3>
	<?php if ( isset($name) && $name !== '' ) { ?>

	<p class='calm-voice special'>Hello, <?=$name?>, nice to meet you!</p>
	
	<?php } ?>
</div>