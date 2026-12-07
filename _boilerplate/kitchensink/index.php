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

				.colors ul {
					display: flex;
					flex-direction: column;
					gap: var(--small-gutter);

					+ ul {
						padding-top: var(--large-gutter);
					}

					li {
						width: 100%;
						padding: 20px;

						&.primary {
							background-color: var(--accent-secondary);
						}

						&.secondary {
							background-color: var(--accent-tertiary);
						}
					}

					&#main li.primary {
						border: 1px solid red;
						background-color: var(--fill-primary);
					}
					&#main li.secondary {
						border: 1px solid red;
						background-color: var(--fill-secondary);
					}
					&#main li.accent {
						border: 1px solid red;
						background-color: var(--accent-primary);
					}

					&#winter {
						--accent-secondary: var(--shaleBrown);
						--accent-tertiary: var(--portabelloBrown);
					}

					&#spring {
						--accent-secondary: #ff8fab;
						--accent-tertiary: #ffc2d1;
					}

					&#summer {
						--accent-secondary: var(--ok-green);
						--accent-tertiary: var(--ok-lightgreen);
					}

					&#fall {
						--accent-secondary: #ad2e24;
						--accent-tertiary: #ea8c55;
					}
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
					<!-- text styles -->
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

					<!-- paragraphs -->
					<section class="page-section">
						<p class="calm-voice" style='padding-bottom: var(--large-gutter);'>Solo paragraph. Proin fames magna leo laoreet elit nulla semper curabitur. Commodo pellentesque fermentum lectus dignissim habitasse suspendisse eros praesent. Arcu nullam natoque aenean senectus tortor metus ornare libero aenean semper facilisi convallis. Habitant dui aliquam viverra risus tristique consectetur ridiculus phasellus porta.</p>

						<div class="body-text">	
							<p class="calm-voice">Body-text paragraph 1. Imperdiet congue sed at nisl praesent nisl netus. Arcu consequat massa lectus tristique viverra habitasse ridiculus iaculis euismod. Risus eleifend nibh accumsan suscipit interdum risus aenean. Aenean tempus eu pharetra; velit est ultricies lacus quisque hac sagittis integer fames. Tempus tristique facilisi, ornare nullam hendrerit duis. Orci blandit tempus fermentum volutpat morbi porta neque.</p>

							<p class="calm-voice">Body-text paragraph 2. Montes morbi quis senectus; curabitur euismod aliquam. Lorem egestas facilisis nibh phasellus pulvinar sodales justo cursus suscipit diam sed. Lacinia hendrerit faucibus tempus ullamcorper cursus fusce in enim nibh mollis id praesent. Aenean sollicitudin quisque aenean lobortis tellus pellentesque. Purus senectus quam nulla vivamus mauris hac convallis non sit aliquet interdum vel. Urna lectus neque vehicula eget maecenas dolor tellus. Fringilla curabitur posuere sapien in a imperdiet volutpat erat integer bibendum habitasse. Senectus leo cum tristique proin congue elit lobortis.</p>
						</div>
					</section>

					<!-- colors -->
					<section class="page-section colors">
						<!-- test seasonal colors with php -->
						<ul id="main">
							<li class="primary"></li>
							<li class="secondary"></li>
							<li class="accent"></li>
						</ul>

						<ul id="winter">
							<li class="primary"></li>
							<li class="secondary"></li>
						</ul>

						<ul id="spring">
							<li class="primary"></li>
							<li class="secondary"></li>
						</ul>

						<ul id="summer">
							<li class="primary"></li>
							<li class="secondary"></li>
						</ul>

						<ul id="fall">
							<li class="primary"></li>
							<li class="secondary"></li>
						</ul>
					</section>

					<!-- php testing -->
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

					<!-- add archive class -->
					<section class="page-section archive">
						<?php
							$archiveProjects = [
								[
									"id" => 1,
									"name" => "archived person site v1",
									"category" => "my site",
									"date" => "2026-10-27",
									"languages" => ["HTML", "CSS", "PHP"],
									"desc" => "site prepared for my layout garden v1 with better planned styling than v1",
									"path" => "mysite-v2"
								],
								[
									"id" => 2,
									"name" => "NOT Universal Orlando",
									"category" => "challenge",
									"date" => "2026-08-19",
									"languages" => ["HTML", "CSS"],
									"desc" => "4-page linked website",
									"path" => "challenges/1"
								],
								[
									"id" => 3,
									"name" => "dopehats",
									"category" => "challenge",
									"date" => "2026-09-28",
									"languages" => ["HTML", "CSS"],
									"desc" => "super ultra responsive layout",
									"path" => "challenges/2"
								],
								[
									"id" => 4,
									"name" => "Styling Fundamentals",
									"category" => "codepen",
									"date" => "2026-09-01",
									"languages" => ["HTML", "CSS"],
									"desc" => "module 5",
									"path" => "https://codepen.io/collection/ZQvegd?grid_type=GRID"
								],
								[
									"id" => 5,
									"name" => "Sprint",
									"category" => "codepen",
									"date" => "2026-09-10",
									"languages" => ["HTML", "CSS"],
									"desc" => "module 6",
									"path" => "https://codepen.io/collection/PoQWpE?grid_type=GRID"
								],
								[
									"id" => 6,
									"name" => "Advanced Layout and Effects",
									"category" => "codepen",
									"date" => "2026-09-17",
									"languages" => ["HTML", "CSS"],
									"desc" => "module 7",
									"path" => "https://codepen.io/collection/OyQWpd?grid_type=GRID"
								],
								[
									"id" => 7,
									"name" => "Layout Garden",
									"category" => "codepen",
									"date" => "2026-10-02",
									"languages" => ["HTML", "CSS"],
									"desc" => "module 8",
									"path" => "https://codepen.io/collection/ojZWJe?grid_type=GRID"
								],
								[
									"id" => 8,
									"name" => "Blade Runner Test",
									"category" => "css practice",
									"date" => "2026-08-30",
									"languages" => ["HTML", "CSS"],
									"desc" => "using jump links",
									"path" => "css-practice1.html"
								],
								[
									"id" => 9,
									"name" => "iframe",
									"category" => "css practice",
									"date" => "2026-08-30",
									"languages" => ["HTML"],
									"desc" => "seo hates iframes!",
									"path" => "css-practice2.html"
								],
								[
									"id" => 10,
									"name" => "version 0",
									"category" => "favorites",
									"date" => "2026-08-11",
									"languages" => ["HTML"],
									"desc" => "initial favorite things doc with user-agent styling",
									"path" => "favorites/favorite-thing-v0.html"
								],
								[
									"id" => 11,
									"name" => "version 1",
									"category" => "favorites",
									"date" => "2026-08-12",
									"languages" => ["HTML"],
									"desc" => "version 0 with extra content",
									"path" => "favorites/favorite-thing-v1.html"
								],
								[
									"id" => 12,
									"name" => "version 2",
									"category" => "favorites",
									"date" => "2026-09-04",
									"languages" => ["HTML","CSS"],
									"desc" => "version 1 styled to look like Google Docs",
									"path" => "favorites/favorite-thing-v2.html"
								],
								[
									"id" => 13,
									"name" => "version 3",
									"category" => "favorites",
									"date" => "2026-09-19",
									"languages" => ["HTML","CSS"],
									"desc" => "version 2 with colors and such",
									"path" => "favorites/favorite-thing-v3.html"
								],
								[
									"id" => 14,
									"name" => "grids",
									"category" => "css practice",
									"date" => "2026-10-11",
									"languages" => ["HTML","CSS"],
									"desc" => "learning CSS grid",
									"path" => "grid-practice"
								],
								[
									"id" => 15,
									"name" => "First exercise",
									"category" => "html practice",
									"date" => "2026-08-11",
									"languages" => ["HTML"],
									"desc" => null,
									"path" => "html-practice1.html"
								],
								[
									"id" => 16,
									"name" => "DMC GameInformer article",
									"category" => "html practice",
									"date" => "2026-08-14",
									"languages" => ["HTML", "CSS"],
									"desc" => "attempting to recreate an article layout",
									"path" => "html-practice2.html"
								],
								[
									"id" => 17,
									"name" => "version 1",
									"category" => "html practice",
									"date" => "2026-08-11",
									"languages" => ["HTML"],
									"desc" => "first homepage",
									"path" => "index-v1.html"
								],
								[
									"id" => 18,
									"name" => "version 2",
									"category" => "html practice",
									"date" => "2026-08-16",
									"languages" => ["HTML"],
									"desc" => "second homepage",
									"path" => "index-v2.html"
								],
								[
									"id" => 19,
									"name" => "version 1",
									"category" => "layout garden",
									"date" => "2026-10-27",
									"languages" => ["HTML","CSS","PHP"],
									"desc" => "trying to recreate a bunch of layouts, learning new CSS techniques",
									"path" => "layout-gardenv1"
								],
								[
									"id" => 20,
									"name" => "linked site",
									"category" => "html practice",
									"date" => "2026-08-12",
									"languages" => ["HTML"],
									"desc" => "first try making external links",
									"path" => "linkedv1/welcome.html"
								],
								[
									"id" => 21,
									"name" => "Basics, Madlibs Challenge",
									"category" => "php practice",
									"date" => "2026-12-01",
									"languages" => ["HTML","CSS","PHP"],
									"desc" => null,
									"path" => "pe-php/basics-madlibs.php"
								],
								[
									"id" => 22,
									"name" => "Control flow - Conditional Logic",
									"category" => "php practice",
									"date" => "2026-12-01",
									"languages" => ["HTML","CSS","PHP"],
									"desc" => null,
									"path" => "pe-php/control-flow.php"
								],
								[
									"id" => 23,
									"name" => "Arrays, Objects, HSL",
									"category" => "php practice",
									"date" => "2026-12-02",
									"languages" => ["HTML","CSS","PHP"],
									"desc" => null,
									"path" => "pe-php/arrays-objects-hsl.php"
								],
								[
									"id" => 24,
									"name" => "Monster objects",
									"category" => "php practice",
									"date" => "2026-12-03",
									"languages" => ["HTML","CSS","PHP"],
									"desc" => null,
									"path" => "pe-php/monsters.php"
								],
								[
									"id" => 25,
									"name" => "Functions + more",
									"category" => "php practice",
									"date" => "2026-12-03",
									"languages" => ["HTML","CSS","PHP"],
									"desc" => null,
									"path" => "pe-php/functions.php"
								],
								[
									"id" => 26,
									"name" => "Learning forms",
									"category" => "php practice",
									"date" => "2026-12-05",
									"languages" => ["HTML","CSS","PHP"],
									"desc" => null,
									"path" => "pe-php/forms.php"
								],
								[
									"id" => 27,
									"name" => "Even more practice",
									"category" => "php practice",
									"date" => "2026-12-06",
									"languages" => ["HTML","CSS","PHP"],
									"desc" => "more forms",
									"path" => "pe-php/practice3x.php"
								],
								[
									"id" => 28,
									"name" => "Codepen",
									"category" => "research & destroy",
									"date" => "2026-09-24",
									"languages" => ["HTML","CSS"],
									"desc" => "partially complete replicating pixartprinting blog",
									"path" => "https://codepen.io/Tahir-Beverly/pen/jEBqVKR"
								],
								[
									"id" => 29,
									"name" => "99.999999999% Completion",
									"category" => "research & destroy",
									"date" => "2026-10-30",
									"languages" => ["HTML","CSS"],
									"desc" => "missing some front-end functionality",
									"path" => "research-destroy"
								],
								[
									"id" => 30,
									"name" => "Even more practice",
									"category" => "research & employ",
									"date" => "2026-11-13",
									"languages" => ["HTML","CSS"],
									"desc" => "checking out actual sites to replicate spacing ratios",
									"path" => "research-employ"
								],
								[
									"id" => 31,
									"name" => "Busy B's Bookkeeping v1",
									"category" => "small business sprint",
									"date" => "2026-09-24",
									"languages" => ["HTML","CSS"],
									"desc" => "4 day business sprint",
									"path" => "busy-b-bookkeeping-v1"
								],
								[
									"id" => 32,
									"name" => "version 1",
									"category" => "web portal",
									"date" => "2026-08-13",
									"languages" => ["HTML"],
									"desc" => "list of personal bookmarks",
									"path" => "portal/web-portal-v1.html"
								],
								[
									"id" => 33,
									"name" => "version 2",
									"category" => "web portal",
									"date" => "2026-09-03",
									"languages" => ["HTML","CSS"],
									"desc" => "list of personal bookmarks stylized",
									"path" => "portal/"
								]
							];

							function isWebUrl ($path) {
								return str_starts_with($path,'http');
							}
						?>

						<!-- https://www.php.net/manual/en/function.strtotime.php -->
						<ol>
							<?php
								foreach ($archiveProjects as $project) { 
									$id = $project["id"];
									$name = "<p><span class='cat'>{$project['category']}</span>: {$project['name']}</p>";
									if ( strtolower($project["category"]) === 'codepen' || isWebUrl($project['path']) ) {
										$path = $project["path"];
									} else {
										$path = "archive/{$project['path']}"; 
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
						
					</section>
				</inner-column>
			</main>

			<!-- site footer -->
			<?php include('../../site-footer.php')?>	
