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
	$myFilters = [];

	if ( isset($_POST["submitted"]) ) {
		$strings = htmlspecialchars(trim($_POST["strings"]));
	}
?>

<!-- Chapter 7 Exercise 38: Filter Strings -->
<form method="POST" class="myForm">
	<div class="field">
		<label for="e33Strings" class="direction-voice">Enter a group of strings, separated by spaces</label>
		<input id="e33Strings" type="text" class="calm-voice" name="strings" value='<?=$strings?>' required>
	</div>

	<div class="field">
		<label class="direction-voice">Filters</label>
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
							<?=setState( isset($_POST[$name]) )?>>

						only <?=$name?>		
					</label>
				</li>
			<?php }?>
		</ol>	
	</div>

	<a href="form-garden/e4p?id=<?=$id?>" class="direction-voice reset">Reset</a>

	<button type="submit" name="submitted" class="direction-voice">Submit</button>
</form>

<div class="output">
	<div>	
		<h3 class="attention-voice">your string</h3>
		<p class="calm-voice special" style="color:var(--grayish);"><?=$strings?></p>
	</div>
	
	<div>	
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
	</div>
</div>