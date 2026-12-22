<div class="more-forms">
	<h2 class="direction-voice">more forms</h2>
	<!-- needs a skip link -->

	<ol class="form-links">
		<?php
		foreach ($exercises as $id => $currentExercise) { 
			$name = trim($currentExercise['name']);
			$icon = $currentExercise['icon'];
		?>

		<li>
			<a href="form-garden/e4p?id=<?=$id?>" class="form-link" aria-label="<?=$name . 'form'?>">
			<?php if (str_starts_with($icon, '@') && $id === $currentId) { ?>
				<span class="icon material-symbols-outlined selected"><?=substr($icon,1)?></span>
				
			<?php } elseif (str_starts_with($icon, '@')) { ?>
				<span class="icon material-symbols-outlined"><?=substr($icon,1)?></span>

			<?php } elseif ($id === $currentId) { ?>
				<span class="icon direction-voice selected"><?=$icon?></span>

			<?php } else { ?>
				<span class="icon direction-voice"><?=$icon?></span>

			<?php } ?>
			</a>
		</li>	
		<?php } ?>	
	</ol>

	<a href="form-garden" class="go-back icon" aria-label="return to form garden">
		<!--Boxicons v4.0.0 https://boxicons.com | License  https://docs.boxicons.com/free-->
		<svg viewBox="0 0 24 24" >
			<path fill="currentColor" d="M14.76 6.18 8 12l6.76 5.82c.48.42 1.24.08 1.24-.56V6.74c0-.63-.76-.97-1.24-.56"></path>
		</svg>
	</a>
</div>