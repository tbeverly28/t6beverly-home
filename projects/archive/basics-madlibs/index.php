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

	echo "<h1 style='font-size:64px; font-weight: bold; font-family: sans-serif'>MADLIB</h1>";
	
	echo "<p>Today, every student has a computer small enough to fit into their " . $noun . ". You can solve any math problem by simply pushing the computer's little " . $pluralNoun1 . ". </p>";
	echo "<p>Computers can add, multiply, divide, and " . $verb1 . ". They can also " . $verb2 . " better than a human.</p>";
	echo "<p>Some computers have their own $bodyPlural. Others have an $adjective1 screen that shows all kinds of $pluralNoun2 and $adjective2 figures</p>";
?>