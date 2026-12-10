<!-- Anagram checker (C5 -> E24) Pseudocode
		Retrieve the first input string and store it in var1
		Retrieve the second input string and store it in var2
		Check isAnagram(var1 and var2)
			Create mappings of the # of character appearances foreach character in var1 and var2
			Check if mappings are equivalent
				Iterate through map 1 and check if the # of characters match for each
					If the ith character of map 1 does not have the same value in map 2 or is not present in map 2 -> isNOTAnagram -->

<!-- Validating Inputs (C5 -> E27)
		first, second name: min 2 characters, required
		id: two characters, hyphen, 4 numbers (AA-1234)
		zip: must be a number (min 5 characters)

		first, second name: [A-z]{2,}
		id: [A-Z]{2}-[0-9]{4}
		zip: [0-9]{5} -->
<style>
	@import 'reset.css';
	@import url('https://fonts.googleapis.com/css2?family=DM+Mono:ital,wght@0,300;0,400;0,500;1,300;1,400;1,500&family=DM+Sans:ital,opsz,wght@0,9..40,100..1000;1,9..40,100..1000&display=swap');

	:root {
		/* my colors */
		--off-white: #f9f9f9;
		--off-black: #141414;
		--ok-lightblue: #59A3E0;
		--ok-lightgreen: #A2CC7A;
		--ok-green: #6A9E6E;
		--ok-forestgreen: #128086;
		--grayish: #828282;
		--alien-green: hsl(114, 100%, 60%);
		/* old colors */
		--darthvaderBlack: #272329;
		--shaleBrown: #4A4142;
		--portabelloBrown: #967862;
		--horseradish: #E4E0C2;

		/* font sizes*/
		--huge-font: 128px;
		--extralarge-font: 48px;
		--large-font: 32px;
		--medium-font: 20px;
		--normal-font: 16px;
		--small-font: 14px;
		--tiny-font: 12px;

		/* spacing */
		--max-gutter: 128px;
		--huge-gutter: 64px;
		--large-gutter: 32px;
		--gutter: 16px;
		--small-gutter: 10px;
		--tiny-gutter: 5px;
		--reading-height: 1.5;
	}

	.title {
		font-family: "DM Sans", sans-serif;
		font-size: clamp(var(--large-font), 10vw, var(--huge-font));
		font-weight: 900;
		text-transform: uppercase;
	}

	.loud-voice {
		font-family: "DM Sans", sans-serif;
		font-size: clamp(var(--medium-font), 6vw, var(--extralarge-font));
		font-weight: 700;
	}

	.attention-voice {
		font-family: "DM Sans", sans-serif;
		font-size: clamp(var(--medium-font), 8vw, var(--large-font));
		font-weight: 700;
	}

	.direction-voice {
		font-family: "DM Sans", sans-serif;
		font-size: clamp(var(--small-font), 4vw, var(--medium-font));
		font-weight: 700;
	}

	.calm-voice {
		font-family: "DM Sans", sans-serif;
		font-size: clamp(var(--small-font), 4vw, var(--normal-font));
		font-weight: 300;
		max-width: 72ch;
		line-height: 1.5;
	}

	.quiet-voice {
		font-family: "DM Sans", sans-serif;
		font-size: clamp(var(--tiny-font), 4vw, var(--small-font));
		line-height: var(--reading-height);
		font-weight: 300;
	}

	.special {
		font-family: "DM Mono", monospace;
		font-weight: 500;
		color: var(--ok-forestgreen);
	}

	section.practice {
		border: 2px dashed #141414;
		padding: var(--small-gutter);
		margin: var(--gutter);

		&:not(.main) {
			display: none;
		}	
	}

	form {
		display: flex;
		flex-direction: column;
		gap: var(--gutter);

		+ form {
			padding-top: var(--large-gutter);
		}
	}

	.field {
		display: flex;
		flex-direction: column;
		gap: var(--tiny-gutter);
	}

	label {
		display: flex;
		flex-direction: row;
		gap: var(--tiny-gutter);
		align-items: center;
	}

	.myForm button {
		padding: var(--tiny-gutter);
		cursor: pointer;
		width: fit-content;
	}

	picture {
		display: block;
	}

	img {
		display: block;
		width: 100%;
		height: auto;
	}

	student-card {
		display: grid;
		grid-template-columns: auto 1fr;
		grid-template-rows: auto auto 1fr;
		gap: var(--tiny-gutter);
		padding: 0 var(--small-gutter) var(--small-gutter) var(--small-gutter);
		width: 200px;
		height: 330px;
		box-shadow: 1px 1px 2px rgb(0, 0, 0, 0.3);
		border-radius: 8px;
		background-color: var(--off-white);
		margin: var(--small-gutter);

		h4.calm-voice {
			grid-column: span 2;
			background-color: #1C1917;
			color: var(--off-white);
			margin: 0;
			text-align: center;
			padding: var(--small-gutter) var(--small-gutter) 0 var(--small-gutter);
			font-weight: 500;
			margin-bottom: var(--small-gutter);
		}

		.issue-date {
			grid-column: 1;
			writing-mode: sideways-lr;
		}

		.img-container {
			grid-column: 2;
			aspect-ratio: 1;
			overflow: hidden;
			border: 3px solid #fb64b6;

			img {
				object-fit: cover;
				object-position: center;
				height: 100%;
			}
		}

		.info {
			grid-column: 2;
			h3 {
				text-transform: capitalize;
			}
		}

		&.back {
			display: flex;
			flex-direction: column;
			background-color: #fb64b6;
			padding: var(--small-gutter);

			.special.quiet-voice {
				color: #fb64b6;
			}

			.quiet-voice {
				color: #fff;
			}
		}

		ul {
			display: flex;
			flex-direction: column;
			gap: var(--gutter);
			background-color: #1c1917;
			padding: var(--small-gutter);
			height: 100%;
			overflow-y: scroll;
			scrollbar-width: none;
			-ms-overflow-style: none; 

			&::-webkit-scrollbar {
				display: none;
			}

			li {
				display: flex;
				flex-direction: column;

				.value {
					overflow-wrap: break-word;
					width: 100%;
				}
			}
		}
	}
</style>

<?php 
	date_default_timezone_set('America/New_York');

	function isAnagram($word1, $word2) {
		// charcount automatically sorts map
		$charcount1 = count_chars($word1, 1);
		$charcount2 = count_chars($word2, 1);

		foreach ($charcount1 as $char => $count) {
			if ( !array_key_exists($char, $charcount2) || $count !== $charcount2[$char]) {
				return false;
			}
		}
		return true;
	}

	function isValidName($name) {
		return preg_match('/^[A-z]{2,}$/',$name);
	}

	function isValidEmployeeID($id) {
		return preg_match('/^[A-Z]{2}-\d{4}$/',$id);
	}

	function isValidZip($zip) {
		return preg_match('/^\d{5}$/',$zip);
	}

	function isValidDOB($dob) {
		return preg_match('/^\d{4}-(0[1-9]|1[0-2])-(0[1-9]|[12][0-9]|3[01])$/',$dob);
	}

	function isValidStudent($first, $last, $dob) {
		$result = true;

		if ( !isValidName($first) ) {
			echo "$first is not a valid first name.<br>";
			$result &= false;
		}

		if ( !isValidName($last) ) {
			echo "$last is not a valid last name.<br>";	
			$result &= false;
		} 

		if ( !isValidDOB($dob) ) {
			echo "$dob is not a valid date of birth.<br>";	
			$result &= false;
		}

		return $result;
	}

	function generateUsername($first, $last, $dob) {
		$existingUsernames = ["n1tomomi", "t8hisanobu", "t9hiyoharu"];

		$month = date("n", strtotime($dob));
		$user = strtolower(substr($first, 0, 1)) . $month . strtolower($last);
		
		while (in_array($user, $existingUsernames)) {
			$month .= random_int(0,9);
			$user = strtolower(substr($first, 0, 1)) . $month . strtolower($last);
		}

		// ideally would array_push($user, $existingUsernames)
		return $user;
	}

	function generateID() {
		$existingIds = [1, 2, 3];

		$newID = $existingIds[count($existingIds) - 1] + 1;
		$newIDStr = (string) $newID;
		$newIDLength = 8 - strlen($newIDStr);
		$formattedID = str_pad($newIDStr, $newIDLength, "0", STR_PAD_LEFT);
		// echo "NEW ID: $newID, FORMATTED ID: $formattedID <br>";

		// ideally would array_push($newID, $existingIds)
		return $formattedID;
	}

	function generatePassword() {
		$chars = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
		$newPass = $chars[random_int(11,27)] . $chars[random_int(11,27)];

		for ($i = 0; $i < 14; $i++) {
			$randomIndex = random_int(0, strlen($chars) - 1);
			$newPass .= $chars[$randomIndex];
		}

		return $newPass;
	}

	function generateEmail($user) {
		return $user . "@perpetual.education";
	}

	if ( isset($_POST["e24submitted"]) ) {
		$word1 = $_POST["word1"];
		$word2 = $_POST["word2"];

		if ( isAnagram($word1, $word2) ) {
			echo "$word1 and $word2 are anagrams.";
		} else {
			echo "$word1 and $word2 are not anagrams.";
		}	
	}

	if ( isset($_POST["e27submitted"]) ) {
		$first = $_POST["first"];
		$last = $_POST["last"];
		$empID = $_POST["empID"];
		$zip = $_POST["zip"];

		if ( isValidName($first)) {
			echo "\"$first\" is a valid first name.<br>";
		} else {
			echo "\"$first\" is not a valid last name.<br>";
		}

		if ( isValidName($last)) {
			echo "\"$last\" is a valid last name.<br>";
		} else {
			echo "\"$last\" is not a valid last name.<br>";
		}

		if ( isValidEmployeeID($empID) ) {
			echo "$empID is a valid employee id.<br>";
		} else {
			echo "$empID is not a valid employee id.<br>";
		}

		if ( isValidZip($zip) ) {
			echo "$zip is a valid zip code.<br>";
		} else {
			echo "$zip is not a valid zip code.<br>";
		}
	}
	
	$password = generatePassword();

	$student = [
		"first" => "Jane",
		"last" => "Doe",
		"dob" => "2000-01-01",
		"id" => "00000004",
		"username" => "j1doe",
		"password" => $password,
		"email" => "j1doe@perpetual.education"
	];
?>

<a href="?">reset</a>

<section class="practice main">
	<form method="POST" class="myForm">
		<div class="field">
			<label class="direction-voice">
				First Name 
				<span class="quiet-voice special">(Minimum 2 Letter)</span>
			</label>

			<input type="text" class="calm-voice" name="studentFirst" required>
		</div>

		<div class="field">
			<label class="direction-voice">
				Last Name 
				<span class="quiet-voice special">(Minimum 2 Letter)</span>
			</label>

			<input type="text" class="calm-voice" name="studentLast" required>
		</div>

		<div class="field">
			<label class="direction-voice">
				<abbr title="Date of Birth">DOB</abbr>
			</label>
			
			<input type="date" class="calm-voice" name="studentDOB" min='1900-01-01' required>
		</div>

		<div class="field">
			<label class="direction-voice">Password</label>
			<input type="password" class="calm-voice" name="studentPass">
		</div>

		<button type="submit" name="submitted" class="direction-voice">Submit</button>
	</form>

	<?php 
		if ( isset($_POST["submitted"]) ) {
			if ( isValidStudent($_POST["studentFirst"], $_POST["studentLast"], $_POST["studentDOB"]) ) {
				echo "<br>Valid data entered<br>";
				$student["first"] = $_POST["studentFirst"];
				$student["last"] = $_POST["studentLast"];
				$student["dob"] = $_POST["studentDOB"];
				$student["id"] = generateID();
				$student["username"] = generateUsername($student["first"], $student["last"], $student["dob"]);

				if ( isset($_POST["studentPass"]) && ($_POST["studentPass"] !== "")) {
					$student["password"] = $_POST["studentPass"];
				}

				$student["email"] = generateEmail($student["username"]);
			} else {
				echo "Student info inValid, presenting an example card...<br>";
			}
	?>

	<student-card class="front">	
		<h4 class="calm-voice">Perpetual Education</h4>

		<p class="quiet-voice issue-date">Issued <?=date('F n, Y')?></p>

		<picture class="img-container">
			<img src="https://peprojects.dev/images/portrait.jpg" alt="">
		</picture>

		<div class="info">
			<h3 class="attention-voice"><?="{$student['first']} {$student['last']}"?></h3>
			<p class="calm-voice">ID# <?=$student['id']?></p>
		</div>
	</student-card>

	<student-card class="back">	
		<ul>
			<li class="quiet-voice email">
				<span class="special quiet-voice">Email</span>
				<span class="value"><?=$student['email']?></span>
			</li>
			<li class="quiet-voice">
				<span class="special quiet-voice">Username</span>
				<span class="value"><?=$student['username']?></span>
			</li>
			<li class="quiet-voice">
				<span class="special quiet-voice">Password</span>
				<span class="value"><?=$student['password']?></span>
			</li>
		</ul>
	</student-card>

	<?php 
			var_dump($student);
		}
	?>
</section>


<section class="practice">
	<h2 class="loud-voice">Anagram Checker</h2>
	<form method="POST" class="myForm">
		<div class="field">
			<label class="direction-voice">Word 1</label>
			<input type="text" class="calm-voice" name="word1" required>
		</div>

		<div class="field">
			<label class="direction-voice">Word 2</label>
			<input type="text" class="calm-voice" name="word2" required>
		</div>

		<button type="submit" name="e24submitted" class="direction-voice">Submit</button>
	</form>
</section>

<section class="practice">
	<h2 class="loud-voice">Validating Inputs</h2>

	<form method="POST" class="myForm">
		<div class="field">
			<label class="direction-voice">
				First Name 
				<span class="quiet-voice special">(Minimum 2 Letter)</span>
			</label>

			<input type="text" class="calm-voice" name="first" required>
		</div>

		<div class="field">
			<label class="direction-voice">
				Last Name 
				<span class="quiet-voice special">(Minimum 2 Letter)</span>
			</label>

			<input type="text" class="calm-voice" name="last" required>
		</div>

		<div class="field">
			<label class="direction-voice">
				Employee ID 
				<abbr class="quiet-voice special" title="2 Uppercase Letters, Hyphen, 4 Numbers">(AA-1234)</abbr>
			</label>
			
			<input type="text" class="calm-voice" name="empID" maxLength="7" required>
		</div>

		<div class="field">
			<label class="direction-voice">
				ZIP code 
				<span class="quiet-voice special">(5 Numbers)</span>
			</label>
			<input type="text" class="calm-voice" name="zip" maxLength="5" required>
		</div>

		<button type="submit" name="e27submitted" class="direction-voice">Submit</button>
	</form>
</section>