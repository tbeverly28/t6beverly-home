<div class="more-forms">
	<h3 class="direction-voice">more forms</h3>

	<ol class="form-links">
		<?php
			foreach ($exercises as $id => $exercise) { 
				$name = trim($exercise['name']);
				$icon = $exercise['icon'];
			?>

			<li>
				<a href="form-garden/e4p?id=<?=$id?>" class="icon form-icon
					<?php if (str_starts_with($icon, '@') && $id = $currentId) { ?>
						material-symbols-outlined"><?=substr($icon,1)?>
					<?php } elseif ($id = $currentId) { ?>
						selected"><?=$icon?>
					<?php } else { echo $icon; }?>
				</a>
			</li>
	</ol>

	<a href="form-garden">
			<svg viewBox="0 0 24 24" >
				<!--Boxicons v4.0.0 https://boxicons.com | License  https://docs.boxicons.com/free-->
		<path d="M13 7.74c0-.42-.52-.65-.84-.36L7 12l5.16 4.62c.32.29.84.06.84-.36V13h8v-2h-8z"></path><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2v-4h-2v4H5V5h14v4h2V5c0-1.1-.9-2-2-2"></path>
		</svg>
	</a>
	
</div>