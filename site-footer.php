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
					</ul>
				</nav>

				<ul class="external-links">
					<li>
						<a href="mailto:tahir.beverly03@gmail.com" target="_blank" class="img-container" aria-label="gmail">
							<img src="assets/images/email.png" alt="envelope icon">
						</a>
					</li>
					<li>
						<a href="https://www.linkedin.com/in/tahir-beverly-73495920b/" target="_blank" class="img-container" aria-label="linked in">
							<img src="assets/images/linkedin.png" alt="i n">
						</a>
					</li>
					<li>
						<a href="https://github.com/tbeverly28" target="_blank" class="img-container" aria-label="github">
							<img src="assets/images/github.png" alt="cat icon">
						</a>
					</li>
					<li>
						<a href="https://wesandersonfan.substack.com/" target="_blank" class="img-container" aria-label="substack blog">
							<img src="assets/images/substack.png" alt="bookmark icon">
						</a>
					</li>
				</ul>

				<!-- <p class='quiet-voice'>Last updated: <?=date("F, d Y", filemtime($_SERVER['SCRIPT_FILENAME']))?> </p> -->
				<?php 
					date_default_timezone_set('America/New_York');
					echo $_SERVER['SCRIPT_FILENAME']; 
				?>

				<p class='quiet-voice'>&copy; <?=date("Y")?> Tahir Beverly</p>
			</inner-column>	
		</footer>
	</body>
</html>