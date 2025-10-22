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


<?php

// $args = array(
//   'post_type' => 'attachment',
//   'numberposts' => -1,
//   'post_status' => null,
//  );
//
//  $attachments = get_posts( $args );
//     if ( $attachments ) {
//        foreach ( $attachments as $attachment ) {
//           echo $attachment->ID;
//
//           $my_image_title =  $attachment->post_title ;
//			$my_image_title = preg_replace( '%\s*[-_\s]+\s*%', ' ', $attachment->post_title );
//
//			$my_image_title = ucwords( strtolower( $my_image_title ) );
//
//
//			echo $my_image_title = "Closystem : ". $my_image_title;
//			update_post_meta(  $attachment->ID, '_wp_attachment_image_alt', $my_image_title );
//          }
//     }
 ?>