<?php get_header(); ?>
<div id="content"  >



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