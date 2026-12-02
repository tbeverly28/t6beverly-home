<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Basics + Madlibs</title>

	<style>
		h1 {
			font-size:64px; 
			font-weight: bold; 
			font-family: sans-serif;
		}

		span {
			background-color: #59A3E0;
			/*color: #f9f9f9;*/
		}
	</style>
</head>
	<body>
		<?php
			echo "Tahir";

			echo 23;

			echo "<p>Tahir is</p>";

			echo "<p>" . 23 . "</p>";

			echo "<p>May " . 2000 + 26 . "</p>";

			echo "<p>I graduated from " . "UMD.</p>";

			echo "Like every " . 10 + 10 . "-something year old," . " I'm still trying to figure out my place in the world.";

			$special = "good design";
			echo "...and " . $special . "..." . $special . $special . $special . "!";

			$url = "https://perpetual.education/";
			$fontSize = 30;

			// + styling!
			echo "<a href=\"" . $url . "\" style='display: block; font-size:" . $fontSize . "px' target='_blank'>" 
			. "Perpetual Education Link" . "</a>";
		?>

		<h1>MADLIB</h1>

		<!-- MADLIB -->
		<?php 
			$noun = "shirt";
			$pluralNoun1 = "screens";
			$pluralNoun2 = "pants";
			$verb1 = "explode";
			$verb2 = "dance";
			$bodyPlural = "organs";
			$adjective1 = "explosive";
			$adjective2 = "divine";
			
			echo "<p>Today, every student has a computer small enough to fit into their <mark contenteditable='true'>" . $noun . "</mark>. You can solve any math problem by simply pushing the computer's little <mark contenteditable='true'>" . $pluralNoun1 . "</mark>. </p>";
		?>

		<p>
			Computers can add, multiply, divide, and <?="<mark contenteditable='true'>" . $verb1 . "</mark>"?>. They can also <?="<mark contenteditable='true'>" . $verb2 . "</mark>"?> better than a human.
		</p>

		<p>
			Some computers have their own <?php echo "<span>" . $bodyPlural . "</span>"?>. Others have an <?php echo "<span>" . $adjective1 . "</span>" ?> screen that shows all kinds of <?php echo "<span>" . $pluralNoun2 . "</span>"?> and <?php echo "<span>" . $adjective2 . "</span>" ?> figures.
		</p>


		<!-- testing server communication -->
		<ul>
			<!-- "The filename of the currently executing script, relative to the doc root" -->
			<li>PHP Self?: <?=$_SERVER['PHP_SELF']?></li>
			<li>HTTP Referrer: <?=$_SERVER['HTTP_REFERER']?></li>
			<li>HTTP Accepted Language(s): <?=$_SERVER['HTTP_ACCEPT_LANGUAGE']?></li>
			<li>HTTP Host: <?=$_SERVER['HTTP_HOST']?></li>
			<li>Check if control flow file exists: <?=file_exists('control-flow.php')?></li>
			<li>Check if yo.txt exists: <?=file_exists('yo.txt')?></li>
			<li>Uri Request: <?=$_SERVER['REQUEST_URI']?></li>
			<li>PHP Version: <?=PHP_VERSION?></li>
		</ul>
	</body>
</html>



