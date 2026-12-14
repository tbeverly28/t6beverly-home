<?php 
	$first = "Tahir";
	$last = "Beverly";
	$empID = "TB-5678";
	$zip = "1";

	if ( isset($_POST["submitted"]) ) {
		$first = htmlspecialchars(trim($_POST["first"]));
		$last = htmlspecialchars(trim($_POST["last"]));
		$empID = htmlspecialchars(trim($_POST["empID"]));
		$zip = htmlspecialchars(trim($_POST["zip"]));
	}
?>

<!-- Chapter 5 Exercise 27: Anagram Checker -->
<form method="POST" class="myForm">
	<div class="field">
		<label class="direction-voice">
			First Name 
			<span class="quiet-voice special">(Minimum 2 Letters)</span>
		</label>

		<input type="text" class="calm-voice" name="first" value='<?=$first?>' required>
	</div>

	<div class="field">
		<label class="direction-voice">
			Last Name 
			<span class="quiet-voice special">(Minimum 2 Letters)</span>
		</label>

		<input type="text" class="calm-voice" name="last" value='<?=$last?>' required>
	</div>

	<div class="field">
		<label class="direction-voice">
			Employee ID 
			<abbr class="quiet-voice special" title="2 Uppercase Letters, Hyphen, 4 Numbers">(AA-1234)</abbr>
		</label>
		
		<input type="text" class="calm-voice" name="empID" maxLength="7" value='<?=$empID?>' required>
	</div>

	<div class="field">
		<label class="direction-voice">
			ZIP Code 
			<span class="quiet-voice special">(5 Numbers)</span>
		</label>

		<input type="text" class="calm-voice" name="zip" maxLength="5" value='<?=$zip?>' required>
	</div>

	<a href="form-garden/e4p?id=<?=$id?>" class="direction-voice reset">Reset</a>

	<button type="submit" name="submitted" class="direction-voice">Submit</button>
</form>

<div class="output">
	<h3 class="attention-voice">output</h3>

	<!-- using inline ternary op for this -->
	<div>
		<p class='calm-voice special'><?=isValidName($first) ? "First name is valid" : "First name is invalid"?></p>
		<p class='calm-voice special'><?=isValidName($last) ? "Last name is valid" : "Last name is invalid"?></p>
		<p class='calm-voice special'><?=isValidEmployeeID($empID) ? "Employee ID is valid" : "Employee ID is invalid"?></p>
		<p class='calm-voice special'><?=isValidZip($zip) ? "ZIP Code is valid" : "ZIP Code is invalid"?></p>
	</div>
</div>