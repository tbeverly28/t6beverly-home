<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Control Flow</title>

	<style>	
		code {
			font-size: 1rem;
		}

		pre {
			background-color: #14141f;
			color: limegreen;
		}

		.variables {
			font-size: 1.5rem;
			font-weight: bold;
			span {
				color: #59A3E0;
			}
		}

		p.multi-level {
			background-color: #59A3E0;
		}
	</style>
</head>
	<body>
		<a href="basics-madlibs.php">I AM THE REFERRER! CLICK ME!</a>
		<h1>Control Flow - Conditional Logic</h1>
		
		<?php
			$storageSize = 500;

			$smallBookSize = 1;
			$smallBookCount = 200;
			
			$largeBookSize = 5;
			$largeBookCount = 119;
		?>

		<h2>Variables</h2>
		<ul class="variables">	
			<li>storageSize = <span><?=$storageSize?></span></li>
			<li>smallBookSize = <span><?=$smallBookSize?></span></li>
			<li>smallBookCount = <span><?=$smallBookCount?></span></li>
			<li>largeBookSize = <span><?=$largeBookSize?></span></li>
			<li>largeBookCount = <span><?=$largeBookCount?></span></li>
		</ul>

		<h2>Example 1 - Small books</h2>
		<code>
			<pre>
$smallBookSize = 1;
$smallBookCount = 200;

if ($smallBookCount * $smallBookSize <= $storageSize) {
	echo "Your entire small book collection will fit in storage";
} else {
	echo "You have too many small books." . ($storageSize / $smallBookSize) . " is the max.";
}</pre>

			<p>
				result: 
				<?php 
					if ($smallBookCount * $smallBookSize <= $storageSize) {
						echo "<mark>Your entire small book collection will fit in storage.</mark>";
					} else {
						echo "<mark>You have too many small books. " . ($storageSize / $smallBookSize) . " is the max.</mark>";
					}
				?>
			</p>
		</code>

		<h2>Example 2 - Large books</h2>
		<code>
			<pre>
$largeBookSize = 5;
$largeBookCount = 119;

if ($largeBookCount * $largeBookSize <= $storageSize) {
	echo "Your entire large book collection will fit in storage";
} else {
	echo "You have too many large books." . ($storageSize / $largeBookSize) . " is the max."
}</pre>

			<p>
				result: 
				<?php 
					if ($largeBookCount * $largeBookSize <= $storageSize) {
						echo "<mark>Your entire large book collection will fit in storage.</mark>";
					} else {
						echo "<mark>You have too many large books. " . ($storageSize / $largeBookSize) . " is the max.</mark>";
					}
				?>
			</p>
		</code>

		<h2>Example 3 - Small and Large books</h2>
		<code>
			<pre>
$prioSmall = true;
$totalLargeBook = $largeBookCount * $largeBookSize;
$totalSmallBook = $smallBookCount * $smallBookSize; 

if ($totalSmallBook + $totalLargeBook <= $storageSize) {
	echo "Your entire book collection will fit in storage.";
} elseif (($totalSmallBook <= $storageSize) and $prioSmall) {
	echo "You can fit all your books in storage if you remove " . ($largeBookCount - (($storageSize - $totalSmallBook) / $largeBookSize)) . " large books.";
} elseif (($totalLargeBook <= $storageSize) and !$prioSmall) {
	echo "You can fit all your books in storage if you remove " . ($smallBookCount - (($storageSize - $totalLargeBook) / $smallBookSize)) . " small books.";
} else {
	echo "You have way too many books. Buy another bookcase!";
}</pre>

			<p>
				result: 
				<?php
				   $prioSmall = true;
				   $totalLargeBook = $largeBookCount * $largeBookSize;
					$totalSmallBook = $smallBookCount * $smallBookSize; 
					if ($totalSmallBook + $totalLargeBook <= $storageSize) {
						echo "<mark>Your entire book collection will fit in storage.</mark>";
					} elseif (($totalSmallBook <= $storageSize) and $prioSmall) {
						echo "<mark>You can fit all your books in storage if you remove " . ($largeBookCount - (($storageSize - $totalSmallBook) / $largeBookSize)) . " large books.";
					} elseif (($totalLargeBook <= $storageSize) and !$prioSmall) {
						echo "<mark>You can fit all your books in storage if you remove " . ($smallBookCount - (($storageSize - $totalLargeBook) / $smallBookSize)) . " small books.";
					} else {
						echo "<mark>You have way too many books. Buy another bookcase!</mark>";
					}
				?>
			</p>
		</code>

		<h2>Example 4 - Bookworm Club (Nesting)</h2>
		<code>
			<pre>
$totalBooks = $smallBookCount + $largeBookCount;
if ($totalBooks > 0) {
	echo "You have level 1 access to the bookroom club (1 book minimum).";
	if ($totalBooks >= 40) {
		echo "You also have level 2 access. (40 book min.).";
		if ($totalBooks >= 100) {
			echo "You also have level 3 access. (100 book min.).";
			if ($totalBooks >= 200) {
				echo "You also have level level 4 access. (200 book min.).";
				if ($totalBooks >= 400) {
					echo "Velma who? You're the true bookroom. Max level access.";
				}
			}
		}
	} 
} else {
	echo "No posers alowed. Go pick up a book dude.";
}</pre>
			<p class="multi-level">
				result: 
				<?php
				   $totalBooks = $smallBookCount + $largeBookCount;
					if ($totalBooks > 0) {
						echo "You have level 1 access to the bookroom club (1 book minimum).<br>";
						if ($totalBooks >= 40) {
							echo "You also have level 2 access. (40 book min.).<br>";
							if ($totalBooks >= 100) {
								echo "You also have level 3 access. (100 book min.).<br>";
								if ($totalBooks >= 200) {
									echo "You also have level level 4 access. (200 book min.).<br>";
									if ($totalBooks >= 400) {
										echo "Velma who? You're the true bookroom. Max level access. (400 book min.)";
									}
								}
							}
						} 
					} else {
						echo "No posers alowed. Go pick up a book dude.";
					}
				?>
			</p>
		</code>
	</body>
</html>