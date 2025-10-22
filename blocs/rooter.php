<?php
$blocs=	get_field('bloc_contenu');

if ($blocs) :
$index = 0;
?>


<div class="items wp">
<?php
	foreach ($blocs as $bloc) {
		$type= $bloc["acf_fc_layout"];

		$layout=$type.".php";
		echo "<div class='bloc-".$type." id-".$index."'>";
		include($layout);
		echo "</div>";

		$index++;
	}

?>
</div>
<?php else : ?>
	<?php the_content(); ?>
<?php endif; ?>