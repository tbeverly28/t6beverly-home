<?php 
	$max = 5;
	$_POST['mySelect'] = $max;

	if ($submitted) {
		$max = intval($_POST["mySelect"]); 
	}

	if ($cleared) {
		$max = 0; 
		unset($_POST['mySelect']);
	}	
?>

<!-- Chapter 6 Exercise 30: Multiplication Table -->
<output class="fullscreen">
	<?php 
		if ($max < 0 || $max > 12) {
			$failed = true;
			$errorMsg = "Base number is not within range.";
	} else { ?>

	<h3 class="attention-voice">Base Number = <?=$max?></h3>

	<!-- dynamic styling? please don't stone me for this. account for leftmost column and 0 start-->
	<style> tr { grid-column: span <?=$max + 2?>; } </style>
	<table class="simple-grid">
		<tbody>
			<tr>
				<td></td>
				<?php for ($i = 0; $i <= $max; $i++) { ?>
					<td class="quiet-voice special"><?=$i?></td>
				<?php } ?>
			</tr>

			<?php for ($i = 0; $i <= $max; $i++) { ?>
			<tr>
				<td class="quiet-voice special"><?=$i?></td>

				<?php for ($j = 0; $j <= $max; $j++) { ?>
					<td class="quiet-voice special"><?=$i * $j?></td>
				<?php } ?>
			</tr>
			<?php } ?>
		</tbody>
	</table>
	<?php } ?>
</output>

<form method="POST" class="myForm">
	<div class="field">
		<h2><label for="baseNumber" class="direction-voice singular">Choose a base number</label></h2>

		<select name="mySelect" id="baseNumber" class="calm-voice">
			<option hidden>Options 0 to 12</option>

			<?php for ($base = 0; $base <= 12; $base++) { ?>
				<option 
					value="<?=$base?>"
					class="calm-voice" 
					<?=setState(isset($_POST['mySelect']) && $_POST['mySelect'] == $base,'selected')?>
				>
					<?=$base?>
				</option>
			<?php	} ?>
		</select>
	</div>

	<?php require('../controls.php')?>
</form>

