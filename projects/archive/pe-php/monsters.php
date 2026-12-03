<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Monsters</title>

	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Darumadrop+One&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

	<style>
		:root {
			--huge-font: 128px;
			--extralarge-font: 48px;
			--large-font: 32px;
			--medium-font: 20px;
			--normal-font: 16px;
			--small-font: 14px;
			--tiny-font: 12px;
		}

		body {
			margin: 0;
			padding: 0;
		}

		picture.img-container {
			display: block;
			border-radius: 50%;
			overflow: hidden;
		}

		img {
			display: block;
			width: 100%;
			aspect-ratio: 1;
			height: auto;
			object-fit: cover;
			object-position: center;
		}

		section.adoption-service {
			min-height: 80vh;

			.loud-voice {
				font-family: "Darumadrop One", sans-serif;
				font-size: clamp(var(--medium-font), 6vw, var(--extralarge-font));
			}

			.direction-voice {
				font-family: "Poppins", sans-serif;
				font-size: clamp(var(--small-font), 4vw, var(--medium-font));
				font-weight: 700;
			}

			.calm-voice {
				font-family: "Poppins", sans-serif;
				font-size: clamp(var(--small-font), 4vw, var(--normal-font));
				font-weight: 400;
				max-width: 72ch;
				line-height: 1.5;
				text-transform: capitalize;
			}
		}

		ul.monsters {
			display: grid;
			grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
			gap: 32px;
			

			li.monster {
				display: flex;
				flex-direction: column;
				gap: 16px;
				border-radius: 16px;
				padding: 10px;

				ul.facts {
					display: flex;
					flex-direction: column;
					gap: 8px;
				}
			}

		}

		section.practice {
			border: 2px dashed #141414;
			padding: 14px;
		}
	</style>
</head>
<body>
	<section class="adoption-service">
		<?php 
			$fruits = ["bananas", "oranges", "blueberries", "watermelon", "grapes", "limes", "cherries"];

			$monster1 = [
				"id" => 0,
				"name" => "Mr Banana",
				"fav-food" => $fruits[0],
				"age" => 7,
				"adopted" => false,
				"image-file" => "mr-banana.jpg", 
				"primary-color" => "yellow",
				"secondary-color" => "red"
			];

			$monster2 = [
				"id" => 1,
				"name" => "Orangina",
				"fav-food" => $fruits[1],
				"age" => 3,
				"adopted" => true,
				"image-file" => "orangina.jpg", 
				"primary-color" => "orange",
				"secondary-color" => "yellow"
			];

			$monster3 = [
				"id" => 2,
				"name" => "Miss Reads-A-Lot",
				"fav-food" => $fruits[2],
				"age" => 6,
				"adopted" => false,
				"image-file" => "miss-reads-a-lot.jpg",
				"primary-color" => "blue",
				"secondary-color" => "purple" 
			];

			$monster4 = [
				"id" => 3,
				"name" => "Fragoo",
				"fav-food" => $fruits[3],
				"age" => 7,
				"adopted" => false,
				"image-file" => "fragoo.jpg",
				"primary-color" => "crimson",
				"secondary-color" => "lightpink" 
			];

			$monster5 = [
				"id" => 4,
				"name" => "Shadow",
				"fav-food" => $fruits[4],
				"age" => 9,
				"adopted" => true,
				"image-file" => "shadow.jpg",
				"primary-color" => "purple",
				"secondary-color" => "greenyellow" 
			];

			$monster6 = [
				"id" => 5,
				"name" => "Lima Bean",
				"fav-food" => $fruits[5],
				"age" => 2,
				"adopted" => false,
				"image-file" => "limabean.jpg",
				"primary-color" => "limegreen",
				"secondary-color" => "blue" 
			];

			$monster7 = [
				"id" => 6,
				"name" => "Codey",
				"fav-food" => $fruits[6],
				"age" => 6,
				"adopted" => false,
				"image-file" => "codey.jpg", 
				"primary-color" => "red",
				"secondary-color" => "pink"
			];

			$monsters = [$monster1, $monster2, $monster3, $monster4, $monster5, $monster6, $monster7];
		?>

		<ul class="monsters">
			<?php
				foreach ($monsters as $monster) {
					echo "<li class=\"monster\" style=\"background-color:" . $monster["primary-color"] 
						. "\" id=\"" . $monster["id"] . "\">
						<h2 class=\"loud-voice\">Hi! I'm " . $monster["name"] . "!</h2>";

					echo "<picture class=\"img-container\"><img src=\"assets/portraits/" . $monster["image-file"]
						. "\"></picture>";
					
					echo "<ul class=\"facts calm-voice\">"; 
					foreach ($monster as $key => $value) {
						if ($key === "adopted" && !$value) {
							echo "<li>Available for Adoption? <span>No</span></li>";
						} elseif ($key === "adopted" && $value) {
							echo "<li>Available for Adoption? <span>Yes</span></li>";
						} else {
							echo "<li>" . $key . "<span> " . $value .  "</span></li>";
						}
					}
					echo "</ul>";


					echo "</li>";
				}
			?>
		</ul>
	</section>

	<section class="practice">
		<!-- video practice -->
		<?php 
			$arr = ["one", 1, "three", "cat", true, false];
			$monster = [
				"id" => 1954,
				"name" => "Godzilla",
				"fav-food" => "nuclear energy",
				"age" => 72,
				"adopted" => false
			];

			$monster2 = [
				"id" => 1933,
				"name" => "King Kong",
				"fav-food" => "plants",
				"age" => 93,
				"adopted" => true
			];

			$monster3 = [
				"id" => 1964,
				"name" => "King Ghidorah",
				"fav-food" => "electricity",
				"age" => 62,
				"adopted" => false
			];

			echo $arr[2];
			echo "I have " . $arr[0] . " " . $arr[3] . "!"; 
			echo "<p id=\"" . $monster["id"] . "\">" . $monster["name"] . "'s favorite food is " . $monster["fav-food"] . ". It is " . $monster["age"] . " years old.</p>";
		?>

		<ul>
			<?php 
				foreach ($arr as $item) {
					echo "<li>" . $item .  "</li>";
				}
			?>
		</ul>


		<?php
			$monsters = [$monster, $monster2, $monster3];
			foreach ($monsters as $monster) {
				echo "<h2>I am " . $monster["name"] . "</h2>";

				echo "<p>About me:</p><ul>";
				foreach ($monster as $key => $value) {
					if ($key === "adopted" && !$value) {
						echo "<li>" . $key . " : false</li>";
					} elseif ($key === "adopted" && $value) {
						echo "<li>" . $key . " : true</li>";
					} else {
						echo "<li>" . $key . " : " . $value .  "</li>";
					}
				}
				echo "</ul>";
			}
		?>
	</section>

	
</body>
</html>





