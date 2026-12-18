<!-- WIDER-->
<?php 
	$noun = "cactus";
	$verb = "plays";
	$adj = "orange";
	$adverb = "quickly";
	$tempNumber = 0;
	// needs to be set before loading
	$_POST['tempNumber'] = $tempNumber;
	$templates = ["kitchen", "restaurant", "presentation", "bedroom"];

	if ($submitted) {
		$noun = htmlspecialchars(trim($_POST["noun"]));
		$verb = htmlspecialchars(trim($_POST["verb"]));
		$adj = htmlspecialchars(trim($_POST["adj"]));
		$adverb = htmlspecialchars(trim($_POST["adverb"]));
		$tempNumber = intval($_POST["tempNumber"]);
	}

	if ($cleared) {
		$noun = "";
		$verb = "";
		$adj = "";
		$adverb = "";
	}
?>

<!-- Chapter 2 Exercise 4: MadLib -->
<output>
	<div class="theface"></div>
	
	<?php 
		if (($noun !== '') && ($verb !== '') && ($adj !== '') && ($adverb !== '')) {
			switch ($tempNumber) {
				case 0:
	?>
	<p class='calm-voice special'>Every morning, a/an <?=$noun?> <?=$adverb?> <?=$verb?> right onto my <?=$adj?> kitchen counter.</p>

	<?php break; case 1: ?>
	<p class='calm-voice special'>The <?=$adj?> restaurant downtown <?=$verb?> <?=$noun?> <?=$adverb?>.</p>

	<?php break; case 2: ?>
	<p class='calm-voice special'>During my presentation, a/an <?=$adj?> <?=$noun?> <?=$adverb?> <?=$verb?> across the conference room table.</p>

	<?php break; case 3: ?>
	<p class='calm-voice special'>At midnight, a/an <?=$adj?> <?=$noun?> <?=$adverb?> <?=$verb?> outside my bedroom window.</p>

	<?php } 
	} else {
		$failed = true;
		$errorMsg = "All fields must be non-empty.";
	} ?>
</output>

<form method="POST" class="myForm" id="e4Form">
	<div class="field">
		<label for="e4Noun" class="direction-voice">
			Noun
			<span class="quiet-voice special">(Singular)</span>
		</label>
		<input id="e4Noun" type="text" class="calm-voice" name="noun" value='<?=$noun?>'>
	</div>

	<div class="field">
		<label for="e4Verb" class="direction-voice">
			Verb
			<span class="quiet-voice special">(Present-tense)</span>
		</label>
		<input id="e4Verb" type="text" class="calm-voice" name="verb" value='<?=$verb?>'>
	</div>

	<div class="field">
		<label for="e4Adj" class="direction-voice">Adjective</label>
		<input id="e4Adj" type="text" class="calm-voice" name="adj" value='<?=$adj?>'>
	</div>

	<div class="field">
		<label for="e4Adverb" class="direction-voice">Adverb</label>
		<input id="e4Adverb" type="text" class="calm-voice" name="adverb" value='<?=$adverb?>'>
	</div>

	<div class="stretchy-wrapper">	
		<fieldset class="field">
			<legend class="direction-voice">Choose a template</legend>
			<ol class="options-list">	
				<?php 
					for($i=0; $i < 4; $i++) {
						$name = $templates[$i];
				?>
					<li class="option">
						<label for="e4<?=$name?>" class="calm-voice">
							<input 
								id="e4<?=$name?>" 
								type="radio" 
								name="tempNumber"  
								value="<?=$i?>"
								<?=setState( isset($_POST['tempNumber']) && $_POST['tempNumber'] == $i, 'checked')?>>
							<?=$name?>		
						</label>
					</li>
				<?php }?>
			</ol>	
		</fieldset>

		<button type="submit" name="submitted" class="submit direction-voice">Submit</button>
	</div>
	
	<?php 
	if ($submitted) {
		if ($failed) { ?>
		<p class="direction-voice submitFail">Error!</p>		
	<?php } else { ?>
		<p class="direction-voice submitSuccess">Submitted!</p>
	<?php } 
	} ?>

	<button type="submit" name="clear" class="clear direction-voice">Clear</button>

	<?php if ($submitted && $failed) { ?>
		<p class="direction-voice formError"><?=$errorMsg?></p>
	<?php } ?>
</form>


