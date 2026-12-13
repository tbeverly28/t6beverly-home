<!doctype html>
<html lang="en">
	<head>
		<title>Form Garden</title>
		<meta name="description" content="Tahir's form garden">
		<link rel="stylesheet" href="styles/modules.css">

		<?php 
			include('../site-head.php');
			require 'e4pexercises.php';
		?>

		<section class="page-header">
			<inner-column class="medium">
				<h1 class="title">Form Garden</h1>
			</inner-column>
		</section>

		<main class="page-content form-garden">
			<section class="page-section megalist">
				<inner-column class="medium">
					<h2 class="loud-voice">exercises for programmers</h2>

					<ul>
						<?php
						
							foreach ($exercises as $id => $exercise) { 
								$name = trim($exercise['name']);
							?>

							<li>
								<a href="form-garden/e4p?id=<?=$id?>" class="direction-voice special block" target="_blank">
									<?=$name?>
								</a>
							</li>
						<?php }?>
					</ul>
				</inner-column>
			</section>
		</main>
		
		<!-- site footer -->
		<?php include(ROOT_PATH . '/site-footer.php')?>		