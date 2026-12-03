<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Arrays Objects HSL</title>

	<style>
		:root {
			--huge-font: 128px;
			--extralarge-font: 48px;
			--large-font: 32px;
			--medium-font: 20px;
			--normal-font: 16px;
			--small-font: 14px;
			--tiny-font: 12px;

			--alien-green: hsl(114, 100%, 60%);
		}

		body {
			background-color: #141414;
			color: #f9f9f9;
			padding: 16px;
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
			font-size: clamp(var(--small-font), 4vw, var(--medium-font));
			font-weight: 500;
			color: var(--alien-green);
		}

		.value {
			text-decoration: underline solid var(--alien-green);
			text-underline-offset: 0.25em;
			/*color: #141414;*/
		}

		a {
			text-decoration: none;
			color: #f9f9f9;
		}
	</style>
</head>
<body>
	<?php 
		$alienCountries = ["US", "UK"];
		$alienGenres = ["horror", "sci-fi", "thriller"];
		$alienSubgenres = ["science-fiction-horror", "slasher", "lovecraftian", "monsters"];
		$alienFranchise = ["Alien", "Aliens", "Alien 3", "Alien Resurrection", "Prometheus", "Alien: Covenant", "Alien: Romulus", "Alien vs. Predator", "Alien vs. Predator: Requiem", "Alien: Containment", "Alien: Specimen", "Alien: Night Shift", "Alien: Ore", "Alien: Harvest", "Alien: Alone", "Alien: Earth"];
		$alienSimilar = ["Event Horizon", "The Thing", "Jaws", "Annihilation", "The Descent"];
		$alienWhereToWatch = ["Prime Video", "Apple TV", "Fandango"];
		$alienCast = [
			"Sigourney Weaver" => "Ripley",
			"Tom Skerritt" => "Dallas",
			"Veronica Cartwright" => "Lambert",
			"Harry Dean Stanton" => "Brett",
			"John Hurt" => "Kane",
			"Ian Holm" => "Ash",
			"Yaphet Kotto" => "Parker",
			"Bolaji Badejo" => "The Alien",
			"Helen Horton" => "The Mother"
		];
		$alienRatings = [
			"rot-tom-tomatometer" => 93.0,
			"rot-tom-popcornmeter" => 94.0,
			"metacritic-universal" => 89.0,
			"metacritic-user" => 8.9,
			"IMDB" => 8.4
		];
		$alienDirector = ["Ridley Scott"];
		$alienWriter = ["Dan O'Bannon", "Ronald Shusett"];
		$alienProducer = ["Gordon Caroll", "David Giler", "Walter Hill", "20th Century Fox"];
		$alienDistributor = ["20th Century Fox"];
		$alienRelease = "1979-05-25";

		// https://www.php.net/manual/en/function.date.php
		// Y -> year, F -> full month, j -> day of the month
		$media = [
			"title" => "Alien",
			"type" => "Movie",
			"trailer-id" => "jQ5lPt9edzQ",
			"description" => "In deep space, the crew of the commercial starship Nostromo is awakened from their cryo-sleep capsules halfway through their journey home to investigate a distress call from an alien vessel. The terror begins when the crew encounters a nest of eggs inside the alien ship. An organism from inside an egg leaps out and attaches itself to one of the crew, causing him to fall into a coma.",
			"pg-rating" => "R",
			"language" => "English",
			"runtime" => 116,
			"release-year" => date('F j, Y', strtotime($alienRelease)),
			"country" => $alienCountries,
			"genre" => $alienGenres,
			"sub-genre" => $alienSubgenres,
			"in-franchise" => $alienFranchise,
			"cast" => $alienCast,
			"ratings" => $alienRatings,
			"where-to-watch" => $alienWhereToWatch,
			"director" => $alienDirector,
			"writer" => $alienWriter,
			"producer" => $alienProducer,
			"distributor" => $alienDistributor
		];
	?>

	<p class="special">Presenting...</p>
	<h1 class="title value"><?=$media["title"]?></h1>
	<p class="quiet-voice">Values retrieved from the $media associative array are underlined like <span class="value">this</span>.</p>

	<section>
		<p class="calm-voice">
			<span class="value"><?=$media["title"]?></span> is a rated <span class="value"><?=$media["pg-rating"]?></span> <span class="value"><?=$media["type"]?></span> released <span class="value"><?=$media["release-year"]?></span> in the <span class="value"><?=$media["country"][0]?></span> and <span class="value"><?=$media["country"][1]?></span>. You can watch it in <span class="value"><?=$media["language"]?></span>. It is a <span class="value"><?=$media["runtime"]?></span> minute film directed by <span class="value"><?=$media["director"][0]?></span>. 
		</p>

		<p class="calm-voice value">
			<?=$media["description"]?>		
		</p>

		<p class="quiet-voice">Check out the trailer here:</p>
		<?php 
			echo "<a href=\"https://www.youtube.com/watch?v=" 
			. $media["trailer-id"] 
			. "\" class=\"direction-voice\" target=\"_blank\">youtube.com/watch?v=<span class=\"value\">" 
			. $media["trailer-id"] 
			. "</span></a>";
		?>
	</section>

	<section>
		<h2 class="loud-voice">All information about <span class="value"><?=$media["title"]?></span> here</h2>
		<pre><?php print_r($media); ?></pre>
	</section>
</body>
</html>