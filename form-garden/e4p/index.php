<!doctype html>
<html lang="en">
	<head>
		<title>Forms - Exercises for Programmers</title>
		<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&icon_names=waving_hand,elderly,percent,check_circle,calendar_month,speed_2x,counter_8,filter_alt,search,find_replace" />

		<?php
			include('../../site-head.php');
			require '../e4pexercises.php';

			$currentId = $_GET['id'] ?? null;
			$failed = false;
			$errorMsg = "";
			$submitted = isset($_POST['submitted']);
			$cleared = isset($_POST['clear']);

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

			function isAnagram($word1, $word2) {
				$word1 = strtolower($word1);
				$word2 = strtolower($word2);
				// count_chars automatically sorts map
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
				// preg_match('/^[A-z]{2,}$/',$name) <- no. 
				// https://stackoverflow.com/a/2385811 for all my X Æ A-12 out there 
				return $name !== '' && strlen($name) >= 2;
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

			function setState($active, $status) {
				if ($active) {
					return $status;
				}
			}

			if ($currentId !== null && isset($exercises[$currentId])) {
				$currentId = intval($currentId);
				$exercise = $exercises[$currentId];
				$subtitle = "E4P Chapter: " . $exercise['chapter'] . " Exercise " . $exercise['number'];
				$title = trim($exercise['name']);
				$desc = $exercise['description'];
				$wide = $exercise['wide'];

				// echo "ALL EXERCISES";
				// var_dump($exercises);
				// echo "<br><br>CURRENT EXERCISE";
				// var_dump($exercise);
		?>

		<section class="page-header">
			<inner-column class="snatched">
				<div class="headers">
					<h2 class="special calm-voice"><?=$subtitle?></h2>
					<h1 class="loud-voice"><?=$title?></h1>
				</div>	

				<div class="body-text">
					<p class="calm-voice"><?=$desc?></p>
				</div>
			</inner-column>
		</section>
		
		<main class="page-content">
			<section class="page-section">
				<inner-column class="snatched">
					<form-wrapper class="<?=$wide ? 'wide' : 'slim'?>">
						<?php include ROOT_PATH . "/modules/forms/exercise{$exercise['chapter']}-{$exercise['number']}.php"; ?>

						<?php include('../more-forms.php')?>
					</form-wrapper>
				</inner-column>
			</section>
		</main>

		<?php } else { ?>
			<section class="page-header">
				<inner-column class="snatched">
					<div class="headers">
						<h2 class="special">error 404</h2>
						<h1 class="title">exercise not found</h1>
					</div>	
				</inner-column>
			</section>

		<!-- site footer -->
		<?php } include(ROOT_PATH . '/site-footer.php') ?>	