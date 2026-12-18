<!doctype html>
<html lang="en">
	<head>
		<?php require '../config.php'; ?>
		<!-- layout garden does not follow the rules -->
		<title>Layout Garden</title>
		<meta name="description" content="Tahir's layout garden">
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<meta property="og:image" content="//peprojects.dev/t6beverly/assets/images/meta-share.png">
		
		<!-- styles -->
		<link rel="stylesheet" href="../styles/styles.css">
		<!-- specific to the layout garden -->
		<link rel="stylesheet" href="../layout-garden/styles/modules.css">
		<link rel="stylesheet" href="../layout-garden/styles/layout-garden.css">
		<!-- font apis -->
		<link rel="preconnect" href="https://fonts.googleapis.com">
		<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
		<!-- DM Sans, Mono -->
		<link href="https://fonts.googleapis.com/css2?family=DM+Mono:ital,wght@0,300;0,400;0,500;1,300;1,400;1,500&family=DM+Sans:ital,opsz,wght@0,9..40,100..1000;1,9..40,100..1000&display=swap" rel="stylesheet">
	</head>
	<body>
		<header class="site-header">
			<a href="#page-content" class="skip-link direction-voice">Skip to content</a>
			
			<nav class="site-nav">
				<ul>
					<li>
						<a class="logo block" href="">
							<picture class="img-container">	
								<img src="../assets/images/meta-share.png" alt="smile">
							</picture>
						</a>
					</li>

					<li>
						<ul class="menu">
							<li aria-label="menu item 1">
								<a class="direction-voice block" href="../about">About</a>
							</li>

							<li aria-label="menu item 2">
								<a class="direction-voice block" href="#">Layout Garden</a>
							</li>

							<li aria-label="menu item 3">
								<a class="direction-voice block" href="../form-garden">Form Garden</a>
							</li>

							<li aria-label="menu item 4">
								<a class="direction-voice block" href="../projects">Projects</a>
							</li>
							
							<li aria-label="link to footer menu" class="icon-wrapper">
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
				<div class="headers">
					<h2 class="special">Responsive</h2>
					<h1 class="title">Layout Garden</h1>
				</div>	
			</inner-column>
		</section>

		<main class="page-content layout-garden">
			<section class="page-section">
				<!-- all the layouts -->
				<!-- change section to article? -->
				<ul>
					<li><?php include(ROOT_PATH . '/modules/layouts/layout-01.php')?></li>
					<li><?php include(ROOT_PATH . '/modules/layouts/layout-02.php')?></li>
					<li><?php include(ROOT_PATH . '/modules/layouts/layout-03.php')?></li>
					<li><?php include(ROOT_PATH . '/modules/layouts/layout-04.php')?></li>
					<li><?php include(ROOT_PATH . '/modules/layouts/layout-05.php')?></li>
					<li><?php include(ROOT_PATH . '/modules/layouts/layout-06.php')?></li>
					<li><?php include(ROOT_PATH . '/modules/layouts/layout-07.php')?></li>
					<li><?php include(ROOT_PATH . '/modules/layouts/layout-08.php')?></li>
					<li><?php include(ROOT_PATH . '/modules/layouts/layout-09.php')?></li>
					<li><?php include(ROOT_PATH . '/modules/layouts/layout-10.php')?></li>
					<li><?php include(ROOT_PATH . '/modules/layouts/layout-11.php')?></li>
					<li><?php include(ROOT_PATH . '/modules/layouts/layout-12.php')?></li>
					<li><?php include(ROOT_PATH . '/modules/layouts/layout-13.php')?></li>
					<li><?php include(ROOT_PATH . '/modules/layouts/layout-14.php')?></li>
					<li><?php include(ROOT_PATH . '/modules/layouts/layout-15.php')?></li>
					<!-- layout-16,-17,-18 -->
				</ul>
			</section>
		</main>
		
		<!-- site footer -->
		<footer class="site-footer">
			<inner-column class="large">
				<section class="interactive-box">
					<div class="thesis">
						<h3 class="direction-voice">User Interaction:</h4>
						<ul class="keypoints">
							<li><button class="special direction-voice" id="ts-simple">simple</button></li>
							<li><button class="special direction-voice" id="ts-exciting">exciting</button></li>
							<li><button class="special direction-voice" id="ts-memorable">memorable</button></li>
						</ul>
					</div>

					<picture class="img-container">
						<div class="theface" aria-hidden="true"></div>
					</picture>
				</section>

				<nav class="footer-nav" id="footer-nav">
					<ul class="menu">
						<li aria-label="menu item 1">
							<a class="direction-voice block" href="../about">About</a>
						</li>

						<li aria-label="menu item 2">
							<a class="direction-voice block" href="#">Layout Garden</a>
						</li>

						<li aria-label="menu item 3">
							<a class="direction-voice block" href="../form-garden">Form Garden</a>
						</li>

						<li aria-label="menu item 4">
							<a class="direction-voice block" href="../projects">Projects</a>
						</li>
					</ul>
				</nav>

				<ul class="external-links">
					<li>
						<a href="mailto:tahir.beverly03@gmail.com" target="_blank" class="img-container" aria-label="gmail">
							<img src="../assets/images/email.png" alt="envelope icon">
						</a>
					</li>
					<li>
						<a href="https://www.linkedin.com/in/tahir-beverly-73495920b/" target="_blank" class="img-container" aria-label="linked in">
							<img src="../assets/images/linkedin.png" alt="i n">
						</a>
					</li>
					<li>
						<a href="https://github.com/tbeverly28" target="_blank" class="img-container" aria-label="github">
							<img src="../assets/images/github.png" alt="cat icon">
						</a>
					</li>
					<li>
						<a href="https://wesandersonfan.substack.com/" target="_blank" class="img-container" aria-label="substack blog">
							<img src="../assets/images/substack.png" alt="bookmark icon">
						</a>
					</li>
				</ul>

				<p class='quiet-voice'>Last updated: <?=date("F, d Y", filemtime($_SERVER['SCRIPT_FILENAME']))?> </p>

				<p class='quiet-voice'>&copy; <?=date("Y")?> Tahir Beverly</p>
			</inner-column>	
		</footer>
	</body>
</html>