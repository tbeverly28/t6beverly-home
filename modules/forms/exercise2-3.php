<?php 
	$quote = "";
	$author = "";

	if ( isset($_POST["submitted"]) ) {
		$quote = htmlspecialchars($_POST["quote"]); 
		$author = htmlspecialchars($_POST["author"]); 
	}
?>

<!-- Chapter 2 Exercise 3: Printing Quotes -->
<form method="POST" class="myForm">
	<div class="field">
		<label class="direction-voice">Quote</label>
		<input type="text" class="calm-voice" name="quote" value='<?=$quote?>' placeholder='You know nothing, Jon Snow' required>
	</div>

	<div class="field">
		<label class="direction-voice">Author</label>
		<input type="text" class="calm-voice" name="author" value='<?=$author?>' placeholder='Ygritte'>
	</div>

	<a href="form-garden/e4p?id=<?=$id?>" class="direction-voice reset">Reset</a>

	<button type="submit" name="submitted" class="direction-voice">Submit</button>
</form>

<div class="output">
	<h3 class="attention-voice">output</h3>
	<?php if ( (isset($quote) && $quote !== '') && (isset($author) && $author !== '') ) { ?>

	<p class='calm-voice special'><?=$author?> said "<?=$quote?>".</p>


	<?php } elseif ( isset($quote) && $quote !== '' ) { ?>

	<p class='calm-voice special'>Anonymous said "<?=$quote?>".</p>

	<?php } ?>
</div>