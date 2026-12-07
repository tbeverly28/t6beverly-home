<!doctype html>
<html lang="en">
	<head>
		<title>Kitchen Sink and Testing Grounds</title>

			<meta charset="UTF-8">
			<meta name="viewport" content="width=device-width, initial-scale=1">
			<meta charset="UTF-8">
			<meta name="viewport" content="width=device-width, initial-scale=1">
			<meta property="og:image" content="//peprojects.dev/t6beverly/assets/images/meta-share.png">
			
			<!-- styles -->
			<link rel="stylesheet" href="/t6beverly/styles/styles.css">
			<!-- font apis -->
			<link rel="preconnect" href="https://fonts.googleapis.com">
			<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
			<!-- DM Sans, Mono -->
			<link href="https://fonts.googleapis.com/css2?family=DM+Mono:ital,wght@0,300;0,400;0,500;1,300;1,400;1,500&family=DM+Sans:ital,opsz,wght@0,9..40,100..1000;1,9..40,100..1000&display=swap" rel="stylesheet">

			<style>	
				.page-content .page-section {
					min-height: 0;
				}
			</style>
		</head>
		<body>
			<header class="site-header">
				<a href="#page-content" class="skip-link direction-voice">Skip to content</a>
				
				<nav class="site-nav">
					<ul>
						<li>
							<a class="logo block" href="/t6beverly">
								<picture class="img-container">	
									<img src="/t6beverly/assets/images/meta-share.png" alt="smile">
								</picture>
							</a>
						</li>

						<li>
							<ul class="menu">
								<li aria-label="menu item 1">
									<a class="direction-voice block" href="/t6beverly/about">About</a>
								</li>

								<li aria-label="menu item 2">
									<a class="direction-voice block" href="/t6beverly/layout-garden">Layout Garden</a>
								</li>

								<li aria-label="menu item 3">
									<a class="direction-voice block" href="/t6beverly/projects">Projects</a>
								</li>

								<li aria-label="link to footer menu" class="icon">
									<a href="#footer-nav">
										<svg class="icon" viewBox="0 0 24 24">
											<path d="M3,18V16H21v2H3Zm0-5V11H21v2H3ZM3,8V6H21V8H3Z"/>
										</svg>
									</a>
								</li>
							</ul>
						</li>
					</ul>
				</nav>
			</header>

			<section class="page-header">
				<inner-column class="medium">
					<h1 class="title">Kitchen Sink</h1>
				</inner-column>
			</section>

			<main class="page-content">
				<inner-column class="small">
					<section class="page-section">
						<h2 class="title">Title</h1>
						<h3 class="loud-voice">Loud Voice</h2>
						<h4 class="attention-voice">Attention Voice</h3>
						<p class="direction-voice">Direction Voice</p>
						<p class="calm-voice">Calm Voice</p>
						<p class="quiet-voice">Quiet Voice</p>
						<p class="direction-voice special">Special Direction Voice</p>
						<p class="calm-voice special">Special Calm Voice</p>
						<p class="quiet-voice special">Special Quiet Voice</p>
					</section>

					<section class="page-section">
						<p class="calm-voice" style='padding-bottom: var(--large-gutter);'>Solo paragraph. Proin fames magna leo laoreet elit nulla semper curabitur. Commodo pellentesque fermentum lectus dignissim habitasse suspendisse eros praesent. Arcu nullam natoque aenean senectus tortor metus ornare libero aenean semper facilisi convallis. Habitant dui aliquam viverra risus tristique consectetur ridiculus phasellus porta.</p>

						<div class="body-text">	
							<p class="calm-voice">Body-text paragraph 1. Imperdiet congue sed at nisl praesent nisl netus. Arcu consequat massa lectus tristique viverra habitasse ridiculus iaculis euismod. Risus eleifend nibh accumsan suscipit interdum risus aenean. Aenean tempus eu pharetra; velit est ultricies lacus quisque hac sagittis integer fames. Tempus tristique facilisi, ornare nullam hendrerit duis. Orci blandit tempus fermentum volutpat morbi porta neque.</p>

							<p class="calm-voice">Body-text paragraph 2. Montes morbi quis senectus; curabitur euismod aliquam. Lorem egestas facilisis nibh phasellus pulvinar sodales justo cursus suscipit diam sed. Lacinia hendrerit faucibus tempus ullamcorper cursus fusce in enim nibh mollis id praesent. Aenean sollicitudin quisque aenean lobortis tellus pellentesque. Purus senectus quam nulla vivamus mauris hac convallis non sit aliquet interdum vel. Urna lectus neque vehicula eget maecenas dolor tellus. Fringilla curabitur posuere sapien in a imperdiet volutpat erat integer bibendum habitasse. Senectus leo cum tristique proin congue elit lobortis.</p>
						</div>
					</section>

					<section class="page-section">	
						<?php
							date_default_timezone_set('America/New_York');
							echo date("Y-m-d H:i:s");
							$currentHour = date('H');
							if ($currentHour > 17) {
								echo "<p>nighttime</p>";
							} else {
								echo "<p>daytime</p>";
							}

							// getlastmod() is for "last modification of the main script of execution."
							echo $_SERVER['SCRIPT_FILENAME'];
							echo filemtime($_SERVER['SCRIPT_FILENAME']);
							echo "<p class='quiet-voice'>Last updated: " . date ("F, d Y", filemtime($_SERVER['SCRIPT_FILENAME'])) . "</p>";
						?>
					</section>
				</inner-column>
			</main>

			<!-- site footer -->
			<?php include('../../site-footer.php')?>	
