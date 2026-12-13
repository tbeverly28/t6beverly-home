<!doctype html>
<html lang="en">
	<head>
		<title>Forms - Exercises for Programmers</title>

		<?php
			include('../../site-head.php');
			require '../e4pexercises.php';

			$id = $_GET['id'] ?? null;
			$subtitle = "error";
			$title = "exercise not found";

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

			if ($id !== null && isset($exercises[$id])) {
				$exercise = $exercises[$id];
				$subtitle = "E4P Chapter: " . $exercise['chapter'] . " Exercise " . $exercise['number'];
				$title = trim($exercise['name']);
		?>

		<section class="page-header">
			<inner-column class="small">
				<div class="headers">
					<h2 class="special"><?=$subtitle?></h2>
					<h1 class="title"><?=$title?></h1>
				</div>	
			</inner-column>
		</section>
		
		<main class="page-content">
			<section class="page-section">
				<inner-column class="small">
					<?php include ROOT_PATH . "/modules/forms/exercise{$exercise['chapter']}-{$exercise['number']}.php"; ?>
				</inner-column>
			</section>
		</main>

		<?php } else { ?>
			<section class="page-header">
				<inner-column class="small">
					<div class="headers">
						<h2 class="special"><?=$subtitle?></h2>
						<h1 class="title"><?=$title?></h1>
					</div>	
				</inner-column>
			</section>

		<!-- site footer -->
		<?php } include(ROOT_PATH . '/site-footer.php') ?>	