<?php 
	$quote = "";
	$author = "";
	$responses = ["Noted", "How profound", "Interesting"];
	$index = array_rand($responses, 1);
	$response = $responses[$index];

	if ($submitted) {
		$quote = htmlspecialchars(trim($_POST["quote"])); 
		$author = htmlspecialchars(trim($_POST["author"])); 
	}

	if ($cleared) {
		$quote = "";
		$author = "";
	}
?>

<!-- Chapter 2 Exercise 3: Printing Quotes -->
<output class="fullscreen">
	<picture class="img-container">	
		<?php if ( (isset($quote) && $quote !== '') && (isset($author) && $author !== '') ) { ?>
			<div class="theface" style="background-image: none">
				<p class='calm-voice special'><?=$author?> said "<?=$quote?>"...<?=$response?></p>
			</div>
		
		<?php } elseif ( isset($quote) && $quote !== '' ) { ?>
			<div class="theface" style="background-image: none">
				<p class='calm-voice special'>Anonymous said "<?=$quote?>"...<?=$response?></p>
			</div>

		<?php 
			} else { 
				$failed = true;
				$errorMsg = "Quote must be non-empty."; ?> 
				<div class="theface"></div>
			<?php } ?>
	</picture>
</output>

<form method="POST" class="myForm">
	<div class="field">
		<label for="e3Quote" class="direction-voice">Enter a quote</label>
		<input id="e3Quote" type="text" class="calm-voice" name="quote" value='<?=$quote?>' placeholder='You know nothing, Jon Snow' required>
	</div>

	<div class="field">
		<label for="e3Author" class="direction-voice">Enter an author</label>
		<input id="e3Author" type="text" class="calm-voice" name="author" value='<?=$author?>' placeholder='Ygritte'>
	</div>

	<?php require('../controls.php')?>
</form>


