

<?php 	extract($blocs[$index]); ?>

<?php

switch ($type) {
	case '0':
		$type='avec_bordures';
		break;
	case '1':
		$type='sans_bordures';
		break;
	default:
		$type='avec_bordures';
		break;
} ?>
<div class="column2 <?php echo $type; ?>">
	<div class="left">
		<h2><?php echo $titre; ?></h2>
		<div class="content">
		<?php echo $contenu; ?>
		</div>
	</div>
	<div class="right">
		<?php if ($use_galerie): ?>
			<div class="slides">

			<?php foreach ($vignettes as $image): ?>
			<figure>

					<?php echo wp_get_attachment_image($image['id'], array("400","300"), false, '' ); ?>
								<?php if ($image['caption'] !=""): ?>
					<figcaption>	<?php echo $image['caption'] ?></figcaption>
					<?php endif ?>
			</figure>

			<?php endforeach ?>



			</div>
			<div class="footer-slider">
				<div class="inner-control">
						<div class="slick-prev"><span class="ion-ios-arrow-left"></span></div>
						<div class="slick-next"><span class="ion-ios-arrow-right"></span></div>
				</div>
			</div>
			<script>
	(function($){
		$(document).ready(function() {

			$('.id-<?php echo $index;  ?> .slides').slick({
				dots: false,
				Arrow: false,
				prevArrow: false,
				nextArrow: false,
				responsive: true,
				infinite: true,
	mobileFirst:true,
	  			//centerMode: true,
	  			//autoplay:true,

			});


			$('.id-<?php echo $index;  ?> .inner-control .slick-prev').on('click', function(event) {
			   $(' .id-<?php echo $index;  ?> .slides').slick('slickPrev');

			});
			$(' .id-<?php echo $index;  ?> .inner-control .slick-next').on('click', function(event) {
			   $('.id-<?php echo $index;  ?> .slides').slick('slickNext');

			});

		});
	})(jQuery);
			</script>
		<?php else: ?>
			<figure>
			<img src="<?php echo $vignette['url'] ?>" alt="<?php echo $vignette['alt'] ?>	">
					<?php if ($vignette['caption'] !=""): ?>
					<figcaption><?php echo $vignette['caption'] ?></figcaption>
					<?php endif ?>
			</figure>
		<?php endif ?>
	</div>
	<?php if ($fichiers): ?>
		<div class="files-uploads">
		<?php foreach ($fichiers as $item): ?>
			<?php extract($item); ?>
				<a target="_blank" href="<?php echo $fichier['url']; ?>" title="Télécharger la fiche : <?php echo $fichier['title']; ?>"><span class="ion-android-upload"></span><strong>Voir la fiche</strong><br> <?php echo $fichier['title']; ?></a>
		<?php endforeach ?>

		</div>

	<?php endif ?>
</div>