<?php 
	$quote = "";
	$author = "";

	if ( isset($_POST["submitted"]) ) {
		$quote = htmlspecialchars($_POST["quote"]); 
		$author = htmlspecialchars($_POST["author"]); 
	}

	if ( isset($_POST["clear"]) ) {
		$quote = "";
		$author = "";
	}
?>

<!-- Chapter 2 Exercise 3: Printing Quotes -->
<form-wrapper class="slim">
	<div class="output">
		<?php if ( (isset($quote) && $quote !== '') && (isset($author) && $author !== '') ) { ?>

		<p class='calm-voice special'><?=$author?> said "<?=$quote?>".</p>


		<?php } elseif ( isset($quote) && $quote !== '' ) { ?>

		<p class='calm-voice special'>Anonymous said "<?=$quote?>".</p>

		<?php } ?>

		<picture class="img-container">
			<div class="theface"></div>
		</picture>
	</div>

	<form method="POST" class="myForm">
		<div class="field">
			<label class="direction-voice">Quote</label>
			<input type="text" class="calm-voice" name="quote" value='<?=$quote?>' placeholder='You know nothing, Jon Snow' required>
		</div>

		<div class="field">
			<label class="direction-voice">Author</label>
			<input type="text" class="calm-voice" name="author" value='<?=$author?>' placeholder='Ygritte'>
		</div>

		<div class="controls">
			<?php if ( isset($_POST["submitted"]) ) { ?>
				<p class="calm-voice confirmation">Submitted!</p>
			<? } ?>
			
			<button type="submit" name="clear" class="direction-voice">Clear</button>

			<button type="submit" name="submitted" class="direction-voice submit">Submit</button>
		</div>
	</form>
</form-wrapper>


