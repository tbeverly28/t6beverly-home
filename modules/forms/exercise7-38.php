<!-- WIDER -->
<?php
	// try these with different languages? 

	//https://stackoverflow.com/questions/1499862/can-you-store-a-function-in-a-php-array
	// I need an extra input for these that are initially disabled
	// 'contains' => 'str_contains',
	// 'minLen' => function($str, $length) { return strlen($str) >= $length; },
	// 'maxLen' => function($str, $length) { return strlen($str) <= $length; },
	// 'startsWith' => function($str, $substr) { return str_starts_with($str, $substr); },
	// 'endsWith' => function($str, $substr) { return str_ends_with($str, $substr); }
	$filters = [
		[
			'name' => 'Alphabetic', 
			'function' => 'ctype_alpha'
		],
		[
			'name' => 'Numeric', 
			'function' => 'is_numeric'
		],
		[
			'name' => 'Uppercase', 
			'function' => 'ctype_upper'
		],
		[
			'name' => 'Lowercase', 
			'function' => 'ctype_lower'
		]
	];
	
	$strings = "7 ALIEN fantasticMRFox perfect-blue oceans 11 \$oundofMetal TEXASCHAINSAW2 hEreditary the-substance sorryTObotherYou GETOUT High&Low logan ParaNorman ALIEN5 bottlerocket";
	
	if ($submitted) {
		$strings = htmlspecialchars(trim($_POST["strings"]));
	}

	if ($cleared) {
		$strings = "";
	}
?>

<!-- Chapter 7 Exercise 38: Filter Strings -->
<form method="POST" class="myForm" id="e38Form">
	<div class="field">
		<label for="e38Strings" class="direction-voice">Enter text</label>
		<textarea id="e38Strings" type="text" class="calm-voice" name="strings" required><?=$strings?></textarea>
	</div>

	<fieldset class="field">
		<legend class="direction-voice">Filters</legend>
		<ol class="options-list">	
			<?php 
				foreach($filters as $filter) {
					$name = $filter['name'];
			?>
				<li class="option">
					<label for="e38<?=$name?>" class="calm-voice">
						<input 
							id="e38<?=$name?>" 
							type="checkbox" 
							name="<?=$name?>"  
							value="<?=$name?>"
							<?=setState( isset($_POST[$name]), 'checked' )?>>

						only <?=$name?>		
					</label>
				</li>
			<?php }?>
		</ol>	
	</fieldset>

	<?php require('../controls.php')?>
</form>

<output>
	<div class="theface"></div>

	<?php 
		if ($strings == "") {
			$failed = true;
			$errorMsg = "Text area must not be empty.";
		} else { ?>
			<h3 class="attention-voice">filtered output</h3>
			<?php
				$stringList = explode(" ",$strings);

				foreach ($filters as $filter) {
					$name = $filter['name'];
					$function = $filter['function'];

					if (array_key_exists($name, $_POST)) {
						$stringList = array_filter($stringList, $function);
					} 
				}
			?>
			<p class="calm-voice special"><?=implode(" ", $stringList)?></p>
		<?php } ?>
</output>

