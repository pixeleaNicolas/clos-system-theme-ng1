<?php
/*
Template Name: Mur d'images des sous produits
Template Post Type: produits
*/

get_header(); ?>

<?php
/* ------------------------------------------
   SI il n'y a pas de parent
   ------------------------------------------ */
   $parent= $post->post_parent;
   ?>
   <div class="single-produits" >
   	<?php
   	$last_parent_id=get_post_ancestors(get_the_ID());
   	$last_parent=end($last_parent_id);
   	$parent=reset($last_parent_id);

   	$bandeau = get_field('bandeau',get_the_ID());
   	$color_title = get_field('color_title',get_the_ID());
   	if(!$bandeau){
   		$bandeau = get_field('bandeau',$parent);
   		$color_title = get_field('color_title',$parent);
   		if(!$bandeau){
   			$bandeau = get_field('bandeau',$last_parent);
   			$color_title = get_field('color_title',$last_parent);
   			if(!$bandeau){
   				$color_title="grey";
   				$bandeau = get_field('bandeau','297');
   			}
   		}
   	}


   	?>


   	<div class="bandeau">
   		<img src="<?php echo $bandeau['url']; ?>" alt="<?php echo $bandeau['alt']; ?>">
   		<div class="wp">
   			<div class="parent_title <?php echo $color_title; ?> ">
   				<!--<div class="style-h1"><?php echo get_the_title(); ?></div >-->
               <h1><?php echo get_the_title(); ?></h1>
   			</div>
   		</div>
   	</div>

   </div>

	<br><br>

   <div class="mur-images" >
   	<?php

   	$args = array(
   		'post_type'      => 'produits',
   		'posts_per_page' => -1,
   		'post_parent'    => get_the_ID(),
   		'order'          => 'ASC',
   		'orderby'        => 'menu_order'
   	);


   	$parent = new WP_Query( $args );

   	if ( $parent->have_posts() ) : ?>

   		<?php while ( $parent->have_posts() ) : $parent->the_post(); ?>
   			<?php
   			$img=get_field("vignette",get_the_ID());

   			?>
   			<div id="parent-<?php the_ID(); ?>" class="vignette">

   				<a href="<?php the_permalink(); ?>" title="<?php the_title(); ?>">
   					<div class="btop"></div>
   					<div class="bbottom"></div>
   					<div class="bleft"></div>
   					<div class="bright"></div>
   					<figure>
   						<?php if ($img): ?>
   							<img src="<?php echo $img["url"]; ?>" alt="<?php echo $img['alt'] ?>">
   						<?php endif ?>
   						<figcaption>
   							<h2><?php echo get_the_title(); ?></h2>
   						</figcaption>
   					</figure>


   				</a>

   			</div>

   		<?php endwhile; ?>

   	<?php endif; wp_reset_query(); ?>


   </div>
	<br>
   <div class="texte-desc">
   	<br>
   	<div class="wp">
   		<?php  $texte_description = get_field('texte_description');
   		echo $texte_description;?>
   	</div>
   	<br>
   </div>





   <?php get_footer(); ?>