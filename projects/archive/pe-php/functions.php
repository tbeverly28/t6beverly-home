<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Functions</title>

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
			font-size: clamp(var(--small-font), 4vw, var(--medium-font));
			font-weight: 500;
			color: var(--ok-lightblue);
		}

		h1, h2, h3 {
			padding-block: var(--gutter);
		}

		body {
			background-color: var(--off-white);
		}

		section.practice {
			border: 2px dashed #141414;
			padding: var(--small-gutter);
			margin: var(--gutter);
		}

		.monsters {
			display: flex;
			flex-direction: column;
			gap: var(--large-gutter);

			> li {
				border: 5px solid var(--ok-lightblue);
				padding: var(--small-gutter);
			}
		}
	</style>
</head>
<body>
	<section class="practice">
		<!-- functions video practice -->
		<?php 
			function monsterConstructor($id, $name, $origin, $favoriteThing) {
				$monster = [
					"id" => $id,
					"name" => $name,
					"orgin" => $origin,
					"favoriteThing" => $favoriteThing,
				];
				return $monster;
			}

			$dracula = monsterConstructor(1897, "Count Dracula", "Bram Stoker's Dracula", "Blood");
			$zombie = monsterConstructor(1968, "Zombie", "Haitian folklore", "Brains");
			$mummy = monsterConstructor(1999, "The Mummy", "Ancient Egypt", "Tombs");

			$monsters = [$dracula, $zombie, $mummy];
		?>

		<ul class="monsters">
			<?php foreach ($monsters as $m) { ?>
			<li>
				<h2 class="loud-voice"> <?=$m["name"]?> </h2>
				<ul>
					<?php 
						foreach ($m as $k => $v) { 
							echo "<li class=\"calm-voice\">" . $v . "</li>";
						}
					?>
				</ul>
			</li>
			<?php } ?>
		</ul>	
	</section>

	<section class="practice">
		<!-- "Some PHP exercises timer-style" -->
		<!-- PHP Array basics and some “loops” -->
		<h2 class="loud-voice">Basics</h2>
		<?php 
			$x = "test";
			echo $x;

			$num = 23;
			$f1 = "Andy";
			$f2 = "Nai";
			echo $num . $f1 . $f2;
			// secret string interpolation technique
			echo "$num $f1 $f2";
		?>
		<p class="calm-voice"><?=$num . $f1 . $f2?></p>
		
		<h2 class="loud-voice">Arrays</h2>
		<?php 
			$nums = [5, 2, 20, 199, 1899];
			$anime = ["GTO", "Perfect Blue", "Death Note", "NHK"];
			$slamDunk = ["Mitsui", 14, true, 4, "Sakuragi"];
		?>
		<p class="calm-voice"><?=$nums[3]?></p>
		<p class="calm-voice"><?=$anime[1]?></p>
		<p class="calm-voice"><?=$slamDunk[0]?></p>
		
		<ul>
			<?php foreach ($nums as $n) { ?>
			<?="<li>" . $n . "</li>"?>
			<?php } ?>
		</ul>
		<ul>
			<?php foreach ($anime as $name) { ?>
			<?="<li>" . $name . "</li>"?>
			<?php } ?>
		</ul>
		<ul>
			<?php foreach ($slamDunk as $item) { ?>
			<?="<li>" . $item . "</li>"?>
			<?php } ?>
		</ul>

		<p class="special">Printing 0 to 19...</p>
		<?php for ($i = 0; $i < 20; $i++) { echo $i . " "; } ?>

		<h3 class="attention-voice">More Favorites</h3>
		<!-- favorites -->
		<?php 
			$bands = ["Deftones","Red Hot Chilli Peppers","Sade","Paramore","Bôa", "The Cardigans"];
			$numbers = [7, 333, 23, 50, 99, 9, 404, 16];
		?>
		<!-- loop bands -->
		<ul>
			<?php foreach ($bands as $name) { ?>
			<?="<li class=\"calm-voice\">" . $name . " is pretty cool</li>"?>
			<?php } ?>
		</ul>

		<!-- loop favorite #s -->
		<ul>
			<?php foreach ($numbers as $n) { ?>
			<?="<li class=\"calm-voice\">" . $n . "</li>"?>
			<?php } ?>
		</ul>

		<!-- loop to 34, only echo #s != 12, 17, 23 -->
		<?php 
			for ($i = 1; $i <= 34; $i++) { 
				if (($i != 12) and ($i != 17) and ($i != 23)) {
					echo $i . " ";
				}
			}
		?>

		<!-- loop fav #s under 20 -->
		<ul>
			<?php 
				foreach ($numbers as $n) { 
					if ($n < 20) {
						echo "<li class=\"calm-voice\">" . $n . "</li>";
					}
				}
			?>
		</ul>
	</section>
</body>
</html>





