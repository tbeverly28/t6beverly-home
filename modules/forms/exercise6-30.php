<?php 
	$max = "5";

	if ( isset($_POST["submitted"]) ) {
		$max = intval($_POST["mySelect"]); 
	}
?>

<!-- Chapter 6 Exercise 30: Multiplication Table -->
<form method="POST" class="myForm">
	<div class="field">
		<label for="baseNumber" class="direction-voice">Choose a base number</label>

		<select name="mySelect" id="baseNumber" class="calm-voice">
			<option hidden>Options 0 to 12</option>

			<?php for ($base = 0; $base <= 12; $base++) { ?>
				<option value="<?=$base?>" class="calm-voice">
					<?=$base?>
				</option>
			<?php	} ?>
		</select>
	</div>

	<a href="form-garden/e4p?id=<?=$id?>" class="direction-voice reset">Reset</a>

	<button type="submit" name="submitted" class="direction-voice">Submit</button>
</form>

<div class="output">
	<h3 class="attention-voice">output</h3>

	<p class="calm-voice">Base Number = <?=$max?></p>

	<!-- dynamic styling? please don't stone me for this. account for leftmost column and 0 start-->
	<style> tr { grid-column: span <?=$max + 2?>;} </style>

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
</div>