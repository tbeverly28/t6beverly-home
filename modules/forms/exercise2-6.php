<?php 
	$age = 23;
	$retire = 23;

	if ( isset($_POST["submitted"]) ) {
		$age = $_POST["age"];
		$retire = $_POST["retire"];
	}
?>

<!-- Chapter 2 Exercise 6: Simple Math -->
<form method="POST" class="myForm">
	<div class="field">
		<label class="direction-voice">Current Age</label>
		<input type="number" class="calm-voice" name="age" value='<?=$age?>' min='0'>
	</div>

	<div class="field">
		<label class="direction-voice">Desired Retirement Age</label>
		<input type="number" class="calm-voice" name="retire" value='<?=$retire?>' min='0'>
	</div>

	<a href="form-garden/e4p?id=<?=$id?>" class="direction-voice reset">Reset</a>

	<button type="submit" name="submitted" class="direction-voice">Submit</button>
</form>

<div class="output">
	<h3 class="attention-voice">output</h3>
	<?php
		if ( isset($age) && isset($retire) ) {
			$diff = $retire - $age;
			if ($diff <= 0) {
	?>

	<p class='calm-voice special'>At age <?=$age?>, you can already retire.</p>

	<?php 
		} else {
			$currentYear = date("Y");
			$retireYear = $currentYear + $diff; 
	?>

	<p class='calm-voice special'>The year is <?=$currentYear?>. A zombie apocalypse will arrive in <?=$retireYear?>, the year you retire.</p>

	<?php } } ?>
</div>