<?php 
	$word1 = "You";
	$word2 = "I";

	if ( isset($_POST["submitted"]) ) {
		$word1 = htmlspecialchars(trim($_POST["word1"]));
		$word2 = htmlspecialchars(trim($_POST["word2"]));
	}
?>

<!-- Chapter 5 Exercise 27: Anagram Checker -->
<form method="POST" class="myForm">
	<div class="field">
		<label class="direction-voice">Word 1</label>
		<input type="text" class="calm-voice" name="word1" value='<?=$word1?>' required>
	</div>

	<div class="field">
		<label class="direction-voice">Word 2</label>
		<input type="text" class="calm-voice" name="word2" value='<?=$word2?>' required>
	</div>

	<a href="form-garden/e4p?id=<?=$id?>" class="direction-voice reset">Reset</a>

	<button type="submit" name="submitted" class="direction-voice">Submit</button>
</form>

<div class="output">
	<h3 class="attention-voice">output</h3>
	<?php if ( isAnagram($word1, $word2) ) { ?>

	<p class='calm-voice special'><?=$word1?> and <?=$word2?> are anagrams.</p>

	<?php } else { ?>

	<p class='calm-voice special'><?=$word1?> and <?=$word2?> are not anagrams.</p>

	<?php } ?>
</div>