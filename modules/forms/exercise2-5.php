<?php 
	$num1 = 23;
	$num2 = 0;

	if ( isset($_POST["submitted"]) ) {
		$num1 = $_POST["num1"];
		$num2 = $_POST["num2"];
	}
?>

<!-- Chapter 2 Exercise 5: Simple Math -->
<form method="POST" class="myForm">
	<div class="field">
		<label class="direction-voice">Number 1</label>
		<input type="number" class="calm-voice" name="num1" value='<?=$num1?>' max='100' placeholder='100 Max'>
	</div>

	<div class="field">
		<label class="direction-voice">Number 2</label>
		<input type="number" class="calm-voice" name="num2" value='<?=$num2?>' max='100' placeholder='100 Max'>
	</div>

	<a href="form-garden/e4p?id=<?=$id?>" class="direction-voice reset">Reset</a>

	<button type="submit" name="submitted" class="direction-voice">Submit</button>
</form>

<div class="output">
	<h3 class="attention-voice">output</h3>
	<?php 
		if ( isset($num1) && isset($num2) ) { 
			$num1 = floatval($num1);
			$num2 = floatval($num2); 
	?>

	<p class='calm-voice special'><?=$num1?> + <?=$num2?> = <?=add($num1, $num2)?></p>
	<p class='calm-voice special'><?=$num1?> - <?=$num2?> = <?=sub($num1, $num2)?></p>
	<p class='calm-voice special'><?=$num1?> * <?=$num2?> = <?=mult($num1, $num2)?></p>
	<p class='calm-voice special'><?=$num1?> / <?=$num2?> = <?=div($num1, $num2)?></p>

	<?php } ?>
</div>