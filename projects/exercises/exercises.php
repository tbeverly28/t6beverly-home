<?php
	$exercises = [
		[
			"id" => null,
			"name" => "Basics, Madlibs Challenge",
			"category" => "php practice",
			"date" => "2026-12-01",
			"languages" => ["HTML","CSS","PHP"],
			"desc" => null,
			"path" => "pe-php/basics-madlibs.php"
		],
		[
			"id" => null,
			"name" => "Control flow - Conditional Logic",
			"category" => "php practice",
			"date" => "2026-12-01",
			"languages" => ["HTML","CSS","PHP"],
			"desc" => null,
			"path" => "pe-php/control-flow.php"
		],
		[
			"id" => null,
			"name" => "Arrays, Objects, HSL",
			"category" => "php practice",
			"date" => "2026-12-02",
			"languages" => ["HTML","CSS","PHP"],
			"desc" => null,
			"path" => "pe-php/arrays-objects-hsl.php"
		],
		[
			"id" => null,
			"name" => "Monster objects",
			"category" => "php practice",
			"date" => "2026-12-03",
			"languages" => ["HTML","CSS","PHP"],
			"desc" => null,
			"path" => "pe-php/monsters.php"
		],
		[
			"id" => null,
			"name" => "Functions + more",
			"category" => "php practice",
			"date" => "2026-12-03",
			"languages" => ["HTML","CSS","PHP"],
			"desc" => null,
			"path" => "pe-php/functions.php"
		],
		[
			"id" => null,
			"name" => "Learning forms",
			"category" => "php practice",
			"date" => "2026-12-05",
			"languages" => ["HTML","CSS","PHP"],
			"desc" => null,
			"path" => "pe-php/forms.php"
		],
		[
			"id" => null,
			"name" => "Even more practice",
			"category" => "php practice",
			"date" => "2026-12-06",
			"languages" => ["HTML","CSS","PHP"],
			"desc" => "more forms",
			"path" => "pe-php/practice3x.php"
		],
		[
			"id" => null,
			"name" => "practice x1000",
			"category" => "php practice",
			"date" => "2026-12-09",
			"languages" => ["HTML","CSS","PHP"],
			"desc" => "creating an id card with some cumulative knowledge",
			"path" => "pe-php/practice-once-more.php"
		]
	];

	function isWebUrl ($path) {
		return str_starts_with($path,'http');
	}
?>

<section class="page-section megalist">
	<inner-column class="medium">
		<h2 class="loud-voice">Current Exercises</h1>
		<ol>
			<?php
			
				foreach ($exercises as $project) { 
					$id = $project["id"];
					$name = "<p><span class='cat'>{$project['category']}</span>: {$project['name']}</p>";
					if ( strtolower($project["category"]) === 'codepen' || isWebUrl($project['path']) ) {
						$path = $project["path"];
					} else {
						$path = "projects/exercises/{$project['path']}"; 
					}
				?>

				<li>
					<a href="<?=$path?>" id="ap<?=$id?>" class="direction-voice special block" target="_blank">
						<?=$name?>
						<time datetime="<?=$project["date"]?>">
							<?=date('Y-m-d',strtotime($project["date"]))?> 
						</time>
					</a>
				</li>
				
			<?php }?>
		</ol>
	</inner-column>
</section>