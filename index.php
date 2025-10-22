<?php get_header(); ?>
<?php echo get_option('theme_show_projet'); ?>
<div id="content" class="wp">
	<?php if(have_posts()) : ?>
		<div class="post" id="post-<?php the_ID(); ?>">
		<?php while(have_posts()) : the_post(); ?>

			<?php the_title(); ?>
			<?php the_permalink(); ?>
			<?php the_content(); ?>

		<?php endwhile; ?>
		</div>
	<?php endif; ?>
</div>
<?php get_footer(); ?>