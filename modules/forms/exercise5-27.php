<!-- WIDER -->
<?php 
	$first = "Tahir";
	$last = "Beverly";
	$empID = "TB-5678";
	$zip = "10101";

	if ($submitted) {
		$first = htmlspecialchars(trim($_POST["first"]));
		$last = htmlspecialchars(trim($_POST["last"]));
		$empID = htmlspecialchars(trim($_POST["empID"]));
		$zip = htmlspecialchars(trim($_POST["zip"]));
	}

	if ($cleared) {
		$first = "";
		$last = "";
		$empID = "";
		$zip = "";
	}
?>

<!-- Chapter 5 Exercise 27: Validating Inputs -->
<output>
	<div class="theface"></div>

	<?php 
		if (isValidName($first)) {
			echo "<p class='calm-voice special'>First name is valid</p>"; 
		} else {
			$failed = true;
			$errorMsg .= "First name is invalid.<br>";
		}

		if (isValidName($last)) {
			echo "<p class='calm-voice special'>Last name is valid</p>"; 
		} else {
			$failed = true;
			$errorMsg .= "Last name is invalid.<br>";
		}

		if (isValidEmployeeID($empID)) {
			echo "<p class='calm-voice special'>Employee ID is valid</p>"; 
		} else {
			$failed = true;
			$errorMsg .= "Employee ID is invalid.<br>";
		}

		if (isValidZip($zip)) {
			echo "<p class='calm-voice special'>ZIP code is valid</p>"; 
		} else {
			$failed = true;
			$errorMsg .= "ZIP code is invalid.<br>";
		}
	?>
</output>

<form method="POST" class="myForm wider" id="e27Form">
	<div class="field">
		<label for="e27First" class="direction-voice">
			First Name 
			<span class="quiet-voice special">(Minimum 2 Letters)</span>
		</label>

		<input id="e27First" type="text" class="calm-voice" name="first" value='<?=$first?>' required>
	</div>

	<div class="field">
		<label for="e27Last" class="direction-voice">
			Last Name 
			<span class="quiet-voice special">(Minimum 2 Letters)</span>
		</label>

		<input id="e27Last" type="text" class="calm-voice" name="last" value='<?=$last?>' required>
	</div>

	<div class="field">
		<label for="e27Id" class="direction-voice">
			Employee ID 
			<abbr class="quiet-voice special" title="2 Uppercase Letters, Hyphen, 4 Numbers">(AA-1234)</abbr>
		</label>
		
		<input id="e27Id" type="text" class="calm-voice" name="empID" maxLength="7" value='<?=$empID?>' required>
	</div>

	<div class="field">
		<label for="e27Zip" class="direction-voice">
			ZIP Code 
			<span class="quiet-voice special">(5 Numbers)</span>
		</label>

		<input id="e27Zip" type="text" class="calm-voice" name="zip" maxLength="5" value='<?=$zip?>' required>
	</div>

	<?php require('../controls.php')?>
</form>

