<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>More Practice</title>

	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=DM+Mono:ital,wght@0,300;0,400;0,500;1,300;1,400;1,500&family=DM+Sans:ital,opsz,wght@0,9..40,100..1000;1,9..40,100..1000&display=swap" rel="stylesheet">

	<link rel="stylesheet" href="reset.css">
	<style>
		* {
			box-sizing: border-box;
		}

		:root {
			/* my colors */
			--off-white: #f9f9f9;
			--off-black: #141414;
			--ok-lightblue: #59A3E0;
			--ok-lightgreen: #A2CC7A;
			--ok-green: #6A9E6E;
			--ok-forestgreen: #128086;
			--grayish: #828282;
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

		/* text styles */
		.title {
			font-family: "DM Sans", sans-serif;
			font-size: clamp(var(--large-font), 10vw, var(--huge-font));
			font-weight: 900;
			color: var(--off-black);
			text-transform: uppercase;
		}

		.loud-voice {
			font-family: "DM Sans", sans-serif;
			font-size: clamp(var(--medium-font), 6vw, var(--extralarge-font));
			font-weight: 700;
			color: var(--off-black);
		}

		.attention-voice {
			font-family: "DM Sans", sans-serif;
			font-size: clamp(var(--medium-font), 8vw, var(--large-font));
			font-weight: 700;
			color: var(--off-black);
		}

		.direction-voice {
			font-family: "DM Sans", sans-serif;
			font-size: clamp(var(--small-font), 4vw, var(--medium-font));
			font-weight: 700;
			color: var(--off-black);
		}

		.calm-voice {
			font-family: "DM Sans", sans-serif;
			font-size: clamp(var(--small-font), 4vw, var(--normal-font));
			font-weight: 300;
			line-height: var(--reading-height);
			color: var(--off-black);
		}

		.quiet-voice {
			font-family: "DM Sans", sans-serif;
			font-size: clamp(var(--tiny-font), 4vw, var(--small-font));
			line-height: var(--reading-height);
			font-weight: 300;
			color: var(--off-black);
		}

		.special {
			font-family: "DM Mono", monospace;
			font-size: 1em;
			font-weight: 500;
			color: var(--ok-lightblue);
		}

		h1, h2, h3 {
			padding-block: var(--gutter);
		}

		section.practice:not(.main) {
			border: 2px dashed var(--off-black);
			padding: var(--small-gutter);
			margin-top: var(--huge-gutter);
		}

		form {
			display: flex;
			flex-direction: column;
			gap: var(--large-gutter);

			&:has(.exercise) {
				display: grid;
				grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
			}
		}

		.field + .field {
			padding-top: var(--small-gutter);
		}

		.output {
			background-color: var(--off-black);
			padding: var(--tiny-gutter);
			margin-top: var(--gutter);
		}

		.exercise {
			border: 3px solid var(--ok-lightblue);
			padding: var(--small-gutter);
		}

		.field {
			display: flex;
			flex-direction: column;
			gap: var(--tiny-gutter);
		}

		.myForm button {
			padding: var(--tiny-gutter);
			cursor: pointer;
			border-radius: 8px;
			background-color: var(--ok-lightblue);
			border: none;
			height: fit-content;
			align-self: end;
		}

		@media (min-width: 600px) {
			body {
				padding: var(--gutter);
			}
		}
	</style>
</head>
<body>
	<?php
		$e1Name = "";
		$e2Input = "";
		$e3Quote = "";
		$e3Author = "";
		$e4Noun = "cactus";
		$e4Verb = "plays";
		$e4Adj = "orange";
		$e4Adverb = "quickly";
		$e4Template = 1;
		$e5Num1 = 0;
		$e5Num2 = 0;
		$e6Age = 0;
		$e6Retire = 0;

		if ( isset($_POST["submitted"]) ) {
			$e1Name = $_POST["e1Name"];
			$e2Input = $_POST["e2Input"];
			$e3Quote = $_POST["e3Quote"];
			$e3Author = $_POST["e3Author"];
			$e4Noun = $_POST["e4Noun"];
			$e4Verb = $_POST["e4Verb"];
			$e4Adj = $_POST["e4Adj"];
			$e4Adverb = $_POST["e4Adverb"];
			$e4Template = intval($_POST["e4Template"]);
			$e5Num1 = $_POST["e5Num1"];
			$e5Num2 = $_POST["e5Num2"];
			$e6Age = $_POST["e6Age"];
			$e6Retire = $_POST["e6Retire"];
		}	

		function add($num1, $num2) {
			return $num1 + $num2;
		}

		function mult($num1, $num2) {
			return $num1 * $num2;
		}

		function sub($num1, $num2) {
			return $num1 - $num2;
		}

		function div($num1, $num2) {
			$result = 0;
			try {
				$result = $num1 / $num2;
			} catch (DivisionByZeroError $e) {
				return "DIV BY 0 ERROR";
			}
			return $result;
		}
	?>


	<a href="?" class="calm-voice">Reset</a>

	<section class="practice main">
		<form method="POST" class="myForm">
			<!-- Chapter 2 Exercise 1: Saying Hello -->
			<section class="exercise">
				<h3 class="attention-voice">Saying Hello</h3>

				<div class="field">
					<label class="direction-voice">Name</label>
					<input type="text" class="calm-voice" name="e1Name" value='<?=$e1Name?>'>
				</div>
			</section>

			<!-- Chapter 2 Exercise 2: Counting Characters -->
			<section class="exercise">
				<h3 class="attention-voice">Counting Characters</h3>

				<div class="field">
					<label class="direction-voice">Input String</label>
					<input type="text" class="calm-voice" name="e2Input" value='<?=$e2Input?>'>
				</div>
			</section>

			<!-- Chapter 2 Exercise 3: Printing Quotes -->
			<section class="exercise">
				<h3 class="attention-voice">Printing Quotes</h3>

				<div class="field">
					<label class="direction-voice">Quote</label>
					<input type="text" class="calm-voice" name="e3Quote" value='<?=$e3Quote?>' placeholder='You know nothing, Jon Snow'>
				</div>

				<div class="field">
					<label class="direction-voice">Author</label>
					<input type="text" class="calm-voice" name="e3Author" value='<?=$e3Author?>' placeholder='Ygritte'>
				</div>
			</section>

			<!-- Chapter 2 Exercise 4: MadLib -->
			<section class="exercise">
				<h3 class="attention-voice">MadLib</h3>

				<div class="field">
					<label class="direction-voice">Singular Noun</label>
					<input type="text" class="calm-voice" name="e4Noun" value='<?=$e4Noun?>'>
				</div>

				<div class="field">
					<label class="direction-voice">Present-tense Verb</label>
					<input type="text" class="calm-voice" name="e4Verb" value='<?=$e4Verb?>'>
				</div>

				<div class="field">
					<label class="direction-voice">Adjective</label>
					<input type="text" class="calm-voice" name="e4Adj" value='<?=$e4Adj?>'>
				</div>

				<div class="field">
					<label class="direction-voice">Adverb</label>
					<input type="text" class="calm-voice" name="e4Adverb" value='<?=$e4Adverb?>'>
				</div>

				<div class="field">
					<label class="direction-voice">Choose a template</label>
					<input type="number" class="calm-voice" name="e4Template" value='<?=$e4Template?>' min='1' max='4'>
				</div>
			</section>

			<!-- Chapter 2 Exercise 5: Simple Math -->
			<section class="exercise">
				<h3 class="attention-voice">Simple Math</h3>

				<div class="field">
					<label class="direction-voice">Number 1</label>
					<input type="number" class="calm-voice" name="e5Num1" value='<?=$e5Num1?>' max='100' placeholder='100 Max'>
				</div>

				<div class="field">
					<label class="direction-voice">Number 2</label>
					<input type="number" class="calm-voice" name="e5Num2" value='<?=$e5Num2?>' max='100' placeholder='100 Max'>
				</div>
			</section>


			<!-- Chapter 2 Exercise 6: Simple Math -->
			<section class="exercise">
				<h3 class="attention-voice">Retirement Calculator</h3>

				<div class="field">
					<label class="direction-voice">Current Age</label>
					<input type="number" class="calm-voice" name="e6Age" value='<?=$e6Age?>' min='0'>
				</div>

				<div class="field">
					<label class="direction-voice">Desired Retirement Age</label>
					<input type="number" class="calm-voice" name="e6Retire" value='<?=$e6Retire?>' min='0'>
				</div>
			</section>

			<button type="submit" name="submitted" class="direction-voice">Submit</button>
		</form>

		<div class="output">
			<h3 class="attention-voice" style="color:var(--off-white);">output</h3>
			<?php 
				if ( isset($e1Name) && $e1Name !== '' ) { 
					echo "<p class='quiet-voice special'>Hello, $e1Name, nice to meet you!</p>";
				}

				if ( isset($e2Input) && $e2Input !== '' ) { 
					$count = strlen($e2Input);
					echo "<p class='quiet-voice special'>$e2Input has $count characters.</p>";
				}

				if ( (isset($e3Quote) && $e3Quote !== '') && (isset($e3Author) && $e3Author !== '') ) { 
					echo "<p class='quiet-voice special'> $e3Author said \"$e3Quote\".</p>";
				} elseif ( isset($e3Quote) && $e3Quote !== '' ) {
					echo "<p class='quiet-voice special'> Anonymous said \"$e3Quote\".</p>";
				}

				$e4Condition1 = $e4Noun !== '';
				$e4Condition2 = $e4Verb !== '';
				$e4Condition3 = $e4Adj !== '';
				$e4Condition4 = $e4Adverb !== '';

				if ( $e4Condition1 && $e4Condition2 && $e4Condition3 && $e4Condition4 ) {
					switch ($e4Template) {
						case 1:
							echo "<p class='quiet-voice special'>Every morning, a/an $e4Noun $e4Adverb $e4Verb right into my $e4Adj kitchen counter.</p>";
							break;
						case 2:
							echo "<p class='quiet-voice special'>Before I could take a bit, a/an $e4Adj $e4Noun $e4Adverb $e4Verb onto my plate.$</p>";
							break;
						case 3:
							echo "<p class='quiet-voice special'>During my presentation, a/an $e4Adj $e4Noun $e4Adverb $e4Verb across the conference room table.</p>";
							break;
						case 4:
							echo "<p class='quiet-voice special'>At midnight, a/an $e4Adj $e4Noun $e4Adverb $e4Verb outside my bedroom window.</p>";
							break;
					}
				}

				if ( isset($e5Num1) && isset($e5Num2) ) { 
					$e5Num1 = floatval($e5Num1);
					$e5Num2 = floatval($e5Num2);

					echo "<p class='quiet-voice special'> $e5Num1 + $e5Num2 = " . add($e5Num1, $e5Num2) . 
					"</p><p class='quiet-voice special'> $e5Num1 - $e5Num2 = " . sub($e5Num1, $e5Num2) . 
					"</p><p class='quiet-voice special'> $e5Num1 * $e5Num2 = " . mult($e5Num1, $e5Num2) . 
					"</p><p class='quiet-voice special'> $e5Num1 / $e5Num2 = " . div($e5Num1, $e5Num2) . "</p>";
				}

				if ( isset($e6Age) && isset($e6Retire) ) {
					$diff = $e6Retire - $e6Age;
					if ($diff <= 0) {
						echo "<p class='quiet-voice special'>At age $e6Age, you can already retire.</p>";
					} else {
						$currentYear = date("Y");
						$retireYear = $currentYear + $diff;
						echo "<p class='quiet-voice special'>It's $currentYear, so you can retire in $retireYear.</p>";
					}
				}
			?>
		</div>
	</section>

	<?php 
		$width = 2;
		$height = 2;
		$sqft = 0;
		$message = "";

		if ( isset($_POST["submittedSQFT"]) ) {
			$width = $_POST["width"];
			$height = $_POST["height"];
		}

		$sqft = $width * $height;
		$message = "Your room is $sqft square feet.";
	?>

	<section class="practice">
		<!-- ? - beginning of a query string -->
		<h2 class="loud-voice">Square Footage</h2>

		<form method="POST">
			<div class="field">
				<label for="w">Width</label>
				<input type="number" id="w" name='width' value='<?=$width?>' max='0' required>
			</div>

			<div class="field">
				<label for="h">Height</label>
				<input type="number" id="h" name='height' value='<?=$height?>' max='0' 
					step='0.1' required>
			</div>

			<button type='submit' name='submittedSQFT'>Submit</button>
		</form>

		<!-- i don't think this if statement is doing anything since $message is never empty -->
		<?php if ( !empty($message) ) { ?>
			<p class="calm-voice"><?=$message?></p>
		<?php } ?>
	</section>
</body>
</html>





