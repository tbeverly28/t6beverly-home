<?php 
	$principal = 1500;
	$interest = 4.3;
	$years = 4;

	if ($submitted) {
		$principal = $_POST["principal"];
		$interest = $_POST["interest"];
		$years = $_POST['years'];
	}

	if ($cleared) {
		$principal = "";
		$interest = "";
		$years = "";
	}
?>

<!-- Chapter 3 Exercise 12: Simple Interest -->
<output>
	<div class="theface"></div>
	<?php 
		if ( $principal > 0 && $years > 0 ) { 
			$principal = floatval($principal);
			$interest = floatval($interest); 
			$years = intval($years);
			$amount = $principal * (1 + ($interest / 100)  * $years);
	?>

	<p class="calm-voice special">After <?=$years?> years at <?=$interest?>%, the investment will be worth $<?=$amount?>.</p>

	<?php } else {
		$failed = true;
		$errorMsg = "Principal amount and years must be > 0.";
	}?>
</output>

<form method="POST" class="myForm">
	<div class="field">
		<label for="e12Principal" class="direction-voice">
			Enter principal amount
			<span class="quiet-voice special">(Initial Amount)</span>
		</label>
		<input id="e12Principal" type="number" class="calm-voice" name="principal" value='<?=$principal?>' min='0' step='0.01' inputmode='decimal'>
	</div>

	<div class="field">
		<label for="e12Interest" class="direction-voice">
			Enter interest rate 
			<span class="quiet-voice special">(Annual)</span>
		</label>
		<input id="e12Interest" type="number" class="calm-voice" name="interest" value='<?=$interest?>' step = '0.01' inputmode='decimal'>
	</div>

	<div class="field">
		<label for="e12Years" class="direction-voice">
			Enter years
			<span class="quiet-voice special">(Number of years invested)</span>
		</label>
		<input id="e12Years" type="number" class="calm-voice" name="years" value='<?=$years?>' min='0' inputmode='numeric'>
	</div>

	<?php require('../controls.php')?>
</form>