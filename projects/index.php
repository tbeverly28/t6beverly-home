<!doctype html>
<html lang="en">
	<head>
		<title>Projects</title>
		<meta name="description" content="Tahir's current projects and learning archive">

		<?php include('../site-head.php')?>

		<section class="page-header">
			<inner-column class="medium">
				<h1 class="title">Projects</h1>
			</inner-column>
		</section>
		
		<main class="page-content projects">
			<section class="page-section projects-list">
				<inner-column class="medium">
					<ul class="infinite-grid">
						<!-- add jacksonassociates -->
						<!-- Busy B's Bookkeeping -->
						<li>
							<?php include(ROOT_PATH . '/modules/components/doubleheader-bbb.php')?>
						</li>
						<!-- Choose Your Own Adventure: Horror -->
						<li>
							<?php include(ROOT_PATH . '/modules/components/doubleheader-horror.php')?>
						</li>
						<!-- 30day graphics challenge -->
						<li>
							<?php include(ROOT_PATH . '/modules/components/doubleheader-graphics.php')?>
						</li>
					</ul>
				</inner-column>
			</section>
			
			<?php include('exercises/exercises.php')?>

			<?php include('archive/archive.php')?>
		</main>
		
		<!-- site footer -->
		<?php include(ROOT_PATH . '/site-footer.php')?>	