<?php 
	$num = 5;

	if ($cleared) {
		$num = "";
	}

	if ($submitted) {
		$num = $_POST['num'];
	}
?>

<!-- Chapter 4 Exercise 21: Numbers to Names -->
<output>
	<div class="theface"></div>

	<?php 
			// https://www.php.net/manual/en/function.mktime.php
			if ( isset($num) && $num >= 1 && $num <= 12) {
				$num = intval($num);
				$date = date("F", mktime(0, 0, 0, $num, 5)); ?>

			<p class="calm-voice special"><?=$num?>'s Corresponding Month</p>
			<h3 class='attention-voice'><?=$date?></h3>
			<?php } else {
				$failed = true;
				$errorMsg = "Number out of range.";
			} ?>
</output>

<form method="POST" class="myForm">
	<div class="field">
		<h2>	
			<label for="e21Num" class="direction-voice singular">
				Enter a number <span class="quiet-voice special">(1 to 12)</span>
			</label>
		</h2>
		<input id="e21Num" type="number" class="calm-voice" name="num" value='<?=$num?>' step='1' min='1' max='12'>
	</div>

	<?php require('../controls.php')?>
</form>