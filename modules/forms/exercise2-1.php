<?php 
	$name = "Visitor";

	if ( isset($_POST["clear"]) ) {
		$name = "";
	}

	if ( $submitted && isset($name) ) {
		$name = htmlspecialchars( trim($_POST["name"]) ); 
		// unset($_POST["clear"]);
	}
?>

<!-- Chapter 2 Exercise 1: Saying Hello -->
<output>
	<div class="theface"></div>

	<?php if ($name !== '') { ?>
	<p class='calm-voice special'>Thank you for gracing us with your prescence, <?=$name?>. Nice to meet you.</p>
	<?php } else {
		$failed = true;
		$errorMsg = "Name must be non-empty.";
	} ?>
</output>

<form method="POST" class="myForm">
	<div class="field">
		<!-- https://design-system.service.gov.uk/components/text-input/ -->
		<h2><label for="e1Name" class="direction-voice singular">Enter a name</label></h2>
		<input id="e1Name" type="text" class="calm-voice" name="name" value='<?=$name?>'>
	</div>

	<?php require('../controls.php')?>
</form>