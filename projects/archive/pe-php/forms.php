<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Forms</title>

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

		h3.attention-voice {
			text-decoration: underline solid var(--ok-lightblue);
			text-underline-offset: 0.25em;
		}

		body {
			/*background-color: var(--off-white);*/
			padding: var(--gutter);
		}

		section.practice {
			border: 2px dashed var(--off-black);
			padding: var(--small-gutter);

			&:nth-of-type(2) {
				border: 2px dashed var(--ok-lightblue);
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

		.myForm button {
			padding: var(--tiny-gutter);
			cursor: pointer;
		}
	</style>
</head>
<body>
	<?php 
		// $stuff = $_POST;
		// var_dump($stuff);

		$name = "";
		$movie = "";
		$age = 0;

		if ( isset($_POST["submmitted"]) ) {
			// echo "{$_POST["name"]} ({$_POST["age"]}) loves the movie {$_POST["movie"]}";
			if ( isset($_POST["name"])) {
				$name = $_POST["name"];
			}
			if ( isset($_POST["movie"])) {
				$movie = $_POST["movie"];
			}
			if ( isset($_POST["age"])) {
				// $age = number_format($_POST["age"]);
				$age = intval($_POST["age"]);
			}
			echo "<p class='calm-voice'>$name (age: $age) loves the movie $movie</p>";
		}
	?>

	<section class="practice">
		<!-- form video practice -->
		<h2 class="loud-voice">Practice Form</h2>
		<form method="POST" class="myForm">
			<div class="field">
				<label class="direction-voice">Name</label>
				<input type="text" class="calm-voice" name="name" value='<?=$name?>'>
			</div>

			<div class="field">
				<label class="direction-voice">Age</label>
				<input type="number" class="calm-voice" name="age" value='<?=$age?>' min='0'>
			</div>

			<div class="field">
				<label class="direction-voice">Favorite Movie</label>
				<input type="text" class="calm-voice" name="movie" value='<?=$movie?>'>
			</div>
		
			<button type="submit" name="submmitted" class="direction-voice">Submit</button>
		</form>
	</section>


	<h2 class="loud-voice">Pseudocode -> Code</h2>
	<section class="practice">
		<?php  
			$e1Name = "";
			$e2Input = ""; 
			$e3Author = "";
			$e3Quote = "";

			if ( isset($_POST["e1Submmitted"]) ) {
				if ( isset($_POST["e1Name"])) {
					$e1Name = $_POST["e1Name"];
				}
				echo "<p class='quiet-voice special'>Hello, $e1Name, nice to meet you!</p>";
			}

			if ( isset($_POST["e2Submmitted"]) ) {
				if ( isset($_POST["e2Input"])) {
					$e2Input = $_POST["e2Input"];
				}
				$count = strlen($e2Input);
				echo "<p class='quiet-voice special'> $e2Input has $count characters.</p>";
			}

			if ( isset($_POST["e3Submmitted"]) ) {
				if ( isset($_POST["e3Quote"]) && isset($_POST["e3Author"])) {
					$e3Quote = $_POST["e3Quote"];
					$e3Author = $_POST["e3Author"];
				}
				echo "<p class='quiet-voice special'> $e3Author said \"$e3Quote.\"</p>";
			}
		?>

		<!-- exercise 1 -->
		<form method="POST" class="myForm">
			<h3 class="attention-voice">Saying Hello</h3>

			<div class="field">
				<label class="direction-voice">Name</label>
				<input type="text" class="calm-voice" name="e1Name" value='<?=$e1Name?>'>
			</div>

			<button type="submit" name="e1Submmitted" class="direction-voice">Submit</button>
		</form>

		<!-- exercise 2 -->
		<form method="POST" class="myForm">
			<h3 class="attention-voice">Counting Characters</h3>

			<div class="field">
				<label class="direction-voice">Input String</label>
				<input type="text" class="calm-voice" name="e2Input" value='<?=$e2Input?>'>
			</div>

			<button type="submit" name="e2Submmitted" class="direction-voice">Submit</button>
		</form>

		<!-- exercise 3 -->
		<form method="POST" class="myForm">
			<h3 class="attention-voice">Printing Quotes</h3>

			<div class="field">
				<label class="direction-voice">Quote</label>
				<input type="text" class="calm-voice" name="e3Quote" value='<?=$e3Quote?>' placeholder='You know nothing, Jon Snow'>
			</div>

			<div class="field">
				<label class="direction-voice">Author</label>
				<input type="text" class="calm-voice" name="e3Author" value='<?=$e3Author?>' placeholder='Ygritte'>
			</div>

			<button type="submit" name="e3Submmitted" class="direction-voice">Submit</button>
		</form>
	</section>
</body>
</html>





