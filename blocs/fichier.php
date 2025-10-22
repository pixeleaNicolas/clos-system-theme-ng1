<?php 	extract($blocs[$index]); ?>
<div class="files-uploads">
<?php foreach ($fichiers as $item): ?>
	<?php extract($item); ?>
		<a target="_blank" href="<?php echo $fichier['url']; ?>" title="Télécharger la fiche : <?php echo $fichier['title']; ?>"><span class="ion-android-upload"></span><strong>Voir la fiche</strong><br> <?php echo $fichier['title']; ?></a>
<?php endforeach ?>

</div>

