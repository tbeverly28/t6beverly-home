<?php 
	$word1 = "You";
	$word2 = "I";

	if ($submitted) {
		$word1 = htmlspecialchars(trim($_POST["word1"]));
		$word2 = htmlspecialchars(trim($_POST["word2"]));
	}

	if ($cleared) {
		$word1 = "";
		$word2 = "";
	}
?>

<!-- Chapter 5 Exercise 27: Anagram Checker -->
<form method="POST" class="myForm">
	<div class="field">
		<label for="e24Word1" class="direction-voice">Enter your first word</label>
		<input id="e24Word1" type="text" class="calm-voice" name="word1" value='<?=$word1?>' required>
	</div>

	<div class="field">
		<label for="e24Word2" class="direction-voice">Enter your second word</label>
		<input id="e24Word2" type="text" class="calm-voice" name="word2" value='<?=$word2?>' required>
	</div>

	<?php require('../controls.php')?>
</form>

<output>
	<div class="theface"></div>
	
	<?php 
		if ($word1 == "" || $word2 == "" ) {
			$failed = true;
			$errorMsg = "Words must be non-empty.";
		} elseif ( isAnagram($word1, $word2) ) { 
	?>
			<p class='calm-voice special'><?=$word1?> and <?=$word2?> are anagrams.</p>
	<?php } else { ?>
			<p class='calm-voice special'><?=$word1?> and <?=$word2?> are not anagrams.</p>
	<?php } ?>
</output>

