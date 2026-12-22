<!-- WIDER -->
<?php
	$replacement = "";
	$search = "serene";
	$replace = "chaotic";
	$subject = "The word serene will be replaced with chaotic. Serene SeRene serene SERENE";

	if ($submitted) {
		$search = htmlspecialchars(trim($_POST["search"]));
		$replace = htmlspecialchars(trim($_POST["replace"]));
		$subject = htmlspecialchars(trim($_POST["subject"]));
	}

	if ($cleared) {
		$search = "";
		$replace = "";
		$subject = "";
	}
?>

<!-- Chapter 8 Exercise 45: Word Finder -->
<form method="POST" class="myForm" id="e45Form">
	<div class="field">
		<label for="e45Subject" class="direction-voice">Enter text</label>
		<textarea id="e45Subject" type="text" class="calm-voice" name="subject" required><?=$subject?></textarea>
	</div>

	<div class="stretchy-wrapper">
		<div class="field">
			<label for="e45Search" class="direction-voice">To replace</label>
			<input id="e45Search" type="text" class="calm-voice" name="search" value='<?=$search?>' required>
		</div>

		<div class="field">
			<label for="e45Replace" class="direction-voice">Replacement</label>
			<input id="e45Replace" type="text" class="calm-voice" name="replace" value='<?=$replace?>'>
		</div>
	</div>

	<?php require('../controls.php')?>
</form>

<output>
	<div class="theface"></div>

	<?php 
		if ($search == "" || $subject == "") {
			$failed = true;
			$errorMsg = "The text to be searched and phrase to be replaced cannot be empty.";
		} else { 
			$replacement = str_replace(strtolower($search),strtolower($replace),strtolower($subject));
		?>
			<h3 class="attention-voice">replaced text</h3>

			<p class="calm-voice special"><?=$replacement?></p>
	<?php } ?>
</output>