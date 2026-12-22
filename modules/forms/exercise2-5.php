<?php 
	$num1 = 23;
	$num2 = 0;

	if ($submitted) {
		$num1 = $_POST["num1"];
		$num2 = $_POST["num2"];
	}

	if ($cleared) {
		$num1 = "";
		$num2 = "";
	}
?>

<!-- Chapter 2 Exercise 5: Simple Math -->
<output>
	<div class="theface"></div>
	
	<?php 
		if ( isset($num1) && isset($num2) ) { 
			$num1 = floatval($num1);
			$num2 = floatval($num2); 
	?>

	<h3 class="attention-voice">results</h3>
	<p class="calm-voice special">Here are the results of each operation...</p>

	<p class='calm-voice special'><?=$num1?> + <?=$num2?> = <?=add($num1, $num2)?></p>
	<p class='calm-voice special'><?=$num1?> - <?=$num2?> = <?=sub($num1, $num2)?></p>
	<p class='calm-voice special'><?=$num1?> * <?=$num2?> = <?=mult($num1, $num2)?></p>
	<p class='calm-voice special'><?=$num1?> / <?=$num2?> = <?=div($num1, $num2)?></p>

	<?php } else {
		$failed = true;
		$errorMsg = "1 or more numbers must be entered.";
	} ?>
</output>

<form method="POST" class="myForm">
	<div class="field">
		<label for="e5Num1" class="direction-voice">
			Enter first number
			<span class="quiet-voice special">(100 Max)</span>
		</label>
		<input id="e5Num1" type="number" class="calm-voice" name="num1" value='<?=$num1?>' step='0.01' max='100' inputmode='decimal'>
	</div>

	<div class="field">
		<label for="e5Num2" class="direction-voice">
			Enter second number
			<span class="quiet-voice special">(100 Max)</span>
		</label>
		<input id="e5Num2" type="number" class="calm-voice" name="num2" value='<?=$num2?>' step='0.01' max='100' inputmode='decimal'>
	</div>

	<?php require('../controls.php')?>
</form>