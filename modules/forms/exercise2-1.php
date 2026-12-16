<?php 
	$name = "Tahir";

	if ( isset($_POST["submitted"]) ) {
		$name = htmlspecialchars(trim($_POST["name"])); 
	}

	if ( isset($_POST["clear"]) ) {
		$name = "";
	}
?>

<!-- Chapter 2 Exercise 1: Saying Hello -->
<form-wrapper class="slim">
	<div class="output">
		<?php if ( isset($name) && $name !== '' ) { ?>

		<p class='calm-voice special'>Hello, <?=$name?>, nice to meet you!</p>
		
		<?php } ?>

		<picture class="img-container">
			<div class="theface"></div>
		</picture>
	</div>

	<form method="POST" class="myForm">
		<div class="field">
			<label class="direction-voice">Name</label>
			<input type="text" class="calm-voice" name="name" value='<?=$name?>'>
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



