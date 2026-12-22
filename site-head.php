	<!-- https://perpetual.education/resources/relative-paths-with-php-projects/ -->
	<?php 
		require 'config.php'; 
		date_default_timezone_set('America/New_York');
	?>
	<base href="<?=BASE_URL?>">

	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta property="og:image" content="//peprojects.dev/t6beverly/assets/images/meta-share.png">

	<!-- styles -->
	<!-- now works because of BASE_URL -->
	<link rel="stylesheet" href="styles/styles.css">

	<!-- font apis -->
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<!-- DM Sans, Mono -->
	<link href="https://fonts.googleapis.com/css2?family=DM+Mono:ital,wght@0,300;0,400;0,500;1,300;1,400;1,500&family=DM+Sans:ital,opsz,wght@0,9..40,100..1000;1,9..40,100..1000&display=swap" rel="stylesheet">
</head>
<body>
	<header class="site-header">
		<a href="<?=$_SERVER['SCRIPT_NAME'] . "#page-content"?>" class="skip-link direction-voice">Skip to content</a>
		
		<nav class="site-nav">
			<ul>
				<li>
					<a class="logo block" href="" aria-label="return to homepage">
						<picture class="img-container">	
							<img src="assets/images/meta-share.png" alt="robot smiling">
						</picture>
					</a>
				</li>

				<li>
					<ul class="menu">
						<li aria-label="menu item 1">
							<a class="direction-voice block" href="about">About</a>
						</li>

						<li aria-label="menu item 2">
							<a class="direction-voice block" href="layout-garden">Layout Garden</a>
						</li>

						<li aria-label="menu item 3">
							<a class="direction-voice block" href="form-garden">Form Garden</a>
						</li>

						<li aria-label="menu item 4">
							<a class="direction-voice block" href="projects">Projects</a>
						</li>

						<li aria-label="link to footer menu" class="icon-wrapper">	
							<a href="<?=$_SERVER['SCRIPT_NAME'] . "#footer-nav"?>">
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