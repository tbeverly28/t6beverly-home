<?php 
	$age = 23;
	$retire = 23;
	$zodiacs = ["rat","ox","tiger","rabbit","dragon","snake","horse","goat","monkey","rooster","dog","pig"];
	$zodiac = "";
	$agesSet = isset($age) && isset($retire);

	if ($submitted) {
		$age = intval($_POST["age"]);
		$retire = intval($_POST["retire"]);
	}

	if ($cleared) {
		$age = "";
		$retire = "";
	}
?>

<!-- Chapter 2 Exercise 6: Retirement Calculator-->
<output>
	<div class="theface"></div>
	
	<!-- the nested loops were getting hella confusing with the other syntax I was using -->
	<?php
		if ( $agesSet && $age >= 0 && $retire >= 0 ) {
			$diff = $retire - $age;

			if ($diff <= 0) { 
				echo "<p class='calm-voice special'>At age $age, you can already retire. Enjoy!</p>";
			} else {
				$currentYear = date("Y");
				$retireYear = $currentYear + $diff;
				// https://www.trip.com/blog/chinese-zodiac-years/
				$index = ($retireYear - 1900) % 12; 
				$zodiac = $zodiacs[$index]; 

				echo "<p class='calm-voice special'>You can retire in $retireYear, year of the $zodiac. ࿐ ࿔*:･ﾟ</p>";
			}
		} else { 
			$failed = true;
			$errorMsg = "Ages must be >= 0."; 
		} 
	?>
</output>

<form method="POST" class="myForm">
	<div class="field">
		<label for="e6Current" class="direction-voice">Enter your current age</label>
		<input id="e6Current" type="number" class="calm-voice" name="age" value='<?=$age?>' min='0' inputmode='numeric'>
	</div>

	<div class="field">
		<label for="e6Retire" class="direction-voice">Enter your desired retirement age</label>
		<input id="e6Retire" type="number" class="calm-voice" name="retire" value='<?=$retire?>' min='0' inputmode='numeric'>
	</div>

	<?php require('../controls.php')?>
</form>

