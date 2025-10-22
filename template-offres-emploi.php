<?php
/*
Template Name: Offres d'emploi
*/
?>
<?php get_header(); ?>
<?php
$args = array(
	'post_type' => 'offesemplois',
	'posts_per_page' => -1,
);
$query = new WP_Query($args); ?>

	<?php $bandeau = get_field('bandeau',get_the_ID()); ?>
		<div class="bandeau-2020" style="background-image: url(<?php echo $bandeau['url']; ?>)">
			<img src="<?php echo $bandeau['url']; ?>" alt="<?php echo $bandeau['alt']; ?>">
			<div class="bandeau-2020__centerTitle">
				<h1><?php echo $titre = get_field('Title',get_the_ID()); ?></h1>
			</div>
		</div>

<div id="content" class="page-emploi-content">
	<div class="page-emploi-content__left">
	<div class="block-emploi">
		<h2 class="page-emploi-content__titles page-emploi-content__titles_noafter">Les offres d'emploi Closystem</h2>
		<?php if($query->have_posts()) : ?>

			<div class="block-emploi__items" id="post-<?php the_ID(); ?>">
				<?php while($query->have_posts()) : $query->the_post(); ?>
						<?php
						$fields= get_fields(get_the_ID());
						extract($fields);
						?>
					<div class="block-emploi__item isClose jsClassToggle">
						<div class="block-emploi__title jsToggle">
							<h2><?php the_title(); ?></h2>
							<?php if ($type): ?>
								<div class="block-emploi__type"><?php echo $type; ?> </div>
							<?php endif ?>
							<?php if ($duree): ?>
								<div class="block-emploi__duree">- <?php echo $duree; ?> </div>
							<?php endif ?>
							<div class="block-emploi__toggle"><span class="ion-ios-arrow-right jsPictoToggle block-emploi__picto"></span></div>
						</div>
						<div class="block-emploi__itemContent jsContent">

							<div class="block-emploi__itemIcons">
							<?php if ($type): ?>
								<div class="block-emploi_badgeIcon block-emploi__type"><span class="block-emploi__icon ion-ios-bookmarks-outline"></span><?php echo $type; ?> </div>
							<?php endif ?>
															<?php if ($ville): ?>
								<div class="block-emploi_badgeIcon block-emploi__ville"><span class="block-emploi__icon ion-ios-location-outline"></span><?php echo $ville; ?> </div>
							<?php endif ?>
							<?php if ($debut): ?>
								<div class="block-emploi_badgeIcon block-emploi__debut"><span class="block-emploi__icon ion-ios-calendar-outline"></span><?php echo $debut; ?></div>
							<?php endif ?>
							</div>
							<?php /*if ($ref): ?>
								<div class="block-emploi__ref"><?php echo $ref; ?> </div>
							<?php endif; */ ?>

							<h3>Poste</h3>
							<?php if ($desc): ?>
								<div class="block-emploi__poste"><?php echo $desc; ?> </div>
							<?php endif ?>
							<h3>Profil recherché</h3>
							<?php if ($profil): ?>
								<div class="block-emploi__profil"><?php echo $profil; ?> </div>
							<?php endif ?>
							<div class="block-btn block-btn_small jsAddTitleToForm" data-form="<?php the_title(); ?>">Je postule</div>
						</div>
					</div>
				<?php endwhile; ?>
			</div>
			<?php wp_reset_postdata(); endif; ?>

		</div>
	</div>
	<div class="page-emploi-content__right">
		<h2 class="page-emploi-content__titles">Présentation de l'équipe</h2>
		<div class="page-emploi-content__txt"><?php echo $content_equipet = get_field('content_equipe',get_the_ID()); ?></div>
		<?php $video = get_field('video',get_the_ID()); ?>
		<?php if (!empty($video)): ?>
			<div class="video-responsive">
				<?php echo $video; ?>
			</div>
		<?php endif ?>
		<h2 class="page-emploi-content__titles">Faites partie <br>de l'équipe Closystem</h2>
		<div class="page-emploi-content__txt"><?php echo $content_equipet = get_field('content_candidature',get_the_ID()); ?></div>
		<div class="block-btn jsAddTitleToForm" data-form="Candidature spontanée">Candidature spontanée</div>

	</div>
</div>
<div class="page-emploi-formulaire popup-formulaire__container jsClassToggle isClose">
	<div class="popup-formulaire__inner">
		<div class="closePopupJs popup-formulaire__close">
			<span class="ion-ios-close-outline"></span>
		</div>
		<?php echo do_shortcode('[contact-form-7 id="1490" title="Formulaire de candidature"]', false ); ?>
	</div>

</div>
<script>
	(function($){
		$('.jsToggle').on('click',  function(event) {
			$(this).find('.jsPictoToggle').toggleClass('ion-ios-arrow-right').toggleClass('ion-ios-arrow-down');
			$(this).closest('.jsClassToggle').toggleClass('isClose isOpen');
			event.preventDefault();
			/* Act on the event */
		});
		$('.closePopupJs').on('click', function(event) {
			$(this).closest('.jsClassToggle').toggleClass('isClose isOpen');
			event.preventDefault();
			/* Act on the event */
		});
		$(".jsAddTitleToForm").on('click',  function(event) {
			$text= $(this).data('form');
			$('input[name="poste"]').val($text).prop('readonly', true);
			$('.popup-formulaire__container').toggleClass('isClose isOpen');
			event.preventDefault();
			/* Act on the event */
		});
	})(jQuery);
</script>
	<?php get_footer(); ?>