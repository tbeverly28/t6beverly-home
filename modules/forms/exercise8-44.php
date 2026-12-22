<?php 
	$teams = [
		"hawks" => [
			"founded" => 1949,
			"city" => "atlanta",
			"conference" => 1
		],
		"celtics" => [
			"founded" => 1946,
			"city" => "boston",
			"conference" => 1
		],
		"nets" => [
			"founded" => 1967,
			"city" => "brooklyn",
			"conference" => 1
		],
		"hornets" => [
			"founded" => 1988,
			"city" => "charlotte",
			"conference" => 1
		],
		"bulls" => [
			"founded" => 1966,
			"city" => "chicago",
			"conference" => 1
		],
		"cavaliers" => [
			"founded" => 1970,
			"city" => "cleveland",
			"conference" => 1
		],
		"mavericks" => [
			"founded" => 1980,
			"city" => "dallas",
			"conference" => 0
		],
		"nuggets" => [
			"founded" => 1967,
			"city" => "denver",
			"conference" => 0
		],
		"pistons" => [
			"founded" => 1948,
			"city" => "detroit",
			"conference" => 1
		],
		"warriors" => [
			"founded" => 1946,
			"city" => "golden state",
			"conference" => 0
		],
		"rockets" => [
			"founded" => 1967,
			"city" => "houston",
			"conference" => 0
		],
		"pacers" => [
			"founded" => 1967,
			"city" => "indiana",
			"conference" => 1
		],
		"clippers" => [
			"founded" => 1970,
			"city" => "los angeles",
			"conference" => 0
		],
		"lakers" => [
			"founded" => 1948,
			"city" => "los angeles",
			"conference" => 0
		],
		"grizzlies" => [
			"founded" => 1995,
			"city" => "memphis",
			"conference" => 0
		],
		"heat" => [
			"founded" => 1988,
			"city" => "miami",
			"conference" => 1
		],
		"bucks" => [
			"founded" => 1968,
			"city" => "milwaukee",
			"conference" => 1
		],
		"timberwolves" => [
			"founded" => 1989,
			"city" => "minnesota",
			"conference" => 1
		],
		"pelicans" => [
			"founded" => 2002,
			"city" => "new orleans",
			"conference" => 0
		],
		"knicks" => [
			"founded" => 1946,
			"city" => "new york",
			"conference" => 1
		],
		"thunder" => [
			"founded" => 1967,
			"city" => "oklahoma city",
			"conference" => 0
		],
		"magic" => [
			"founded" => 1989,
			"city" => "orlando",
			"conference" => 1
		],
		"76ers" => [
			"founded" => 1949,
			"city" => "philadelphia",
			"conference" => 1
		],
		"suns" => [
			"founded" => 1968,
			"city" => "phoenix",
			"conference" => 0
		],
		"trail blazers" => [
			"founded" => 1970,
			"city" => "portland",
			"conference" => 0
		],
		"kings" => [
			"founded" => 1948,
			"city" => "sacramento",
			"conference" => 0
		],
		"spurs" => [
			"founded" => 1967,
			"city" => "san antonio",
			"conference" => 0
		],
		"raptors" => [
			"founded" => 1995,
			"city" => "toronto",
			"conference" => 1
		],
		"jazz" => [
			"founded" => 1974,
			"city" => "utah",
			"conference" => 0
		],
		"wizards" => [
			"founded" => 1961,
			"city" => "washington",
			"conference" => 1
		],
	];

	$query = "sPurs";
	$queryLower = "spurs";

	if ($cleared) {
		$query = "";
		$queryLower = "";
	}

	if ($submitted) {
		$query = htmlspecialchars(trim($_POST["query"])); 
		$queryLower = strtolower($query);
	}
?>

<!-- Chapter 8 Exercise 44: Product/Team Search -->
<output>
	<div class="theface"></div>

	<?php 
		if ( isset($query) && array_key_exists($queryLower, $teams) ) { 
			$team = $teams[$queryLower]; ?>
			<p class="attention-voice"><?=$team['city']?></h3>
			<p class="attention-voice"><?=$queryLower?></p>
			<p class="calm-voice special">Founded: <?=$team['founded']?></p>
			<p class="calm-voice special">Conference: 
				<?=$team['conference'] == 0 ? 'West' : 'East'?>
			</p>
			<?php if ($queryLower == 'spurs') {?>
				<p class="calm-voice special">WEMVP!</p>
	<?php } 
		} else {
			$failed = true;
			$errorMsg = "Team not found.";
		} ?>
</output>

<form method="POST" class="myForm">
	<div class="field">
		<h2>
			<label for="e44Query" class="direction-voice singular">Search a team name</label>
		</h2>
		
		<input id="e44Query" type="search" class="calm-voice" name="query" value='<?=$query?>'>
	</div>

	<?php require('../controls.php')?>
</form>