<?php get_header(); ?>
<?php $titre= get_field('titre') ?>


<div id="content"  >

<?php include('include/slider-principal.php') ?>
<?php if ($titre): ?>
	<div class="titre">
		<h1><?php echo $titre ?></h1>
	</div>
<?php endif ?>



	<?php if(have_posts()) : ?>
		<div class="post" id="post-<?php the_ID(); ?>">
		<?php while(have_posts()) : the_post(); ?>
			<div class="wp">
				<?php the_content() ?>
			</div>

			<?php
	 		include('blocs/rooter.php');
	 		?>

		<?php endwhile; ?>
		</div>
	<?php endif; ?>
</div>
<?php get_footer(); ?>