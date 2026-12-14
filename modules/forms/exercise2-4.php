<?php 
	$noun = "cactus";
	$verb = "plays";
	$adj = "orange";
	$adverb = "quickly";
	$template = 1;

	if ( isset($_POST["submitted"]) ) {
		$noun = htmlspecialchars(trim($_POST["noun"]));
		$verb = htmlspecialchars(trim($_POST["verb"]));
		$adj = htmlspecialchars(trim($_POST["adj"]));
		$adverb = htmlspecialchars(trim($_POST["adverb"]));
		$template = intval($_POST["template"]);
	}
?>

<!-- Chapter 2 Exercise 4: MadLib -->
<form method="POST" class="myForm">
	<div class="field">
		<label class="direction-voice">Singular noun</label>
		<input type="text" class="calm-voice" name="noun" value='<?=$noun?>'>
	</div>

	<div class="field">
		<label class="direction-voice">Present-tense verb</label>
		<input type="text" class="calm-voice" name="verb" value='<?=$verb?>'>
	</div>

	<div class="field">
		<label class="direction-voice">Adjective</label>
		<input type="text" class="calm-voice" name="adj" value='<?=$adj?>'>
	</div>

	<div class="field">
		<label class="direction-voice">Adverb</label>
		<input type="text" class="calm-voice" name="adverb" value='<?=$adverb?>'>
	</div>

	<div class="field">
		<label class="direction-voice">Choose a template</label>
		<input type="number" class="calm-voice" name="template" value='<?=$template?>' min='1' max='4'>
	</div>

	<a href="form-garden/e4p?id=<?=$id?>" class="direction-voice reset">Reset</a>

	<button type="submit" name="submitted" class="direction-voice">Submit</button>
</form>

<div class="output">
	<h3 class="attention-voice">output</h3>
	<?php 
		if ( ($noun !== '') && ($verb !== '') && ($adj !== '') && ($adverb !== '') ) {
			switch ($template) {
				case 1:
	?>
	<p class='calm-voice special'>Every morning, a/an <?=$noun?> <?=$adverb?> <?=$verb?> right onto my <?=$adj?> kitchen counter.</p>

	<?php break; case 2: ?>
	<p class='calm-voice special'>Before I could take a bit, a/an <?=$adj?> <?=$noun?> <?=$adverb?> <?=$verb?> onto my plate.</p>

	<?php break; case 3: ?>
	<p class='calm-voice special'>During my presentation, a/an <?=$adj?> <?=$noun?> <?=$adverb?> <?=$verb?> across the conference room table.</p>

	<?php break; case 4: ?>
	<p class='calm-voice special'>At midnight, a/an <?=$adj?> <?=$noun?> <?=$adverb?> <?=$verb?> outside my bedroom window.</p>

	<?php } } ?>
</div>