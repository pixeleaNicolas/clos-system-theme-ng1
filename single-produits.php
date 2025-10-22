<?php get_header(); ?>

<?php
$parent= $post->post_parent;
?>
<?php if ($parent==0): ?>

<?php 		$category_name = get_field("category_name");
		if ($category_name) {
			echo $category_name;
		} ?>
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
						<?php echo wp_get_attachment_image( $img['id'], array("400","300"), false, '' ); ?>
					<?php else: ?>
						<img src="<?php echo get_template_directory_uri(); ?>/assets/img/noimg.png" alt="Aucune image">
			           <?php endif ?>
			           		<figcaption>
			           			<h2><?php echo get_the_title();?></h2>

			           		</figcaption>
			           </figure>


			           </a>

			        </div>

			    <?php endwhile; ?>
	</div>
		<div class="txt-cloture">
			<?php endif; wp_reset_query(); ?>

			<?php 		$texte = get_field("texte");
					if ($texte) {
						echo $texte;
					} ?>
		</div>





<?php else: ?>
		<div class="single-produits" >
		<?php
		$last_parent_id=get_post_ancestors(get_the_ID());
		$last_parent=end($last_parent_id);
		$parent=reset($last_parent_id);
		$parent_url= get_the_permalink($parent);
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
		<div class="bandeau" style="background-image: url(<?php echo $bandeau['url']; ?>)">
			<img src="<?php echo $bandeau['url']; ?>" alt="<?php echo $bandeau['alt']; ?>">
			<div class="wp">
			<div class="parent_title <?php echo $color_title; ?> ">
			<?php $custom_title = get_the_title($last_parent)." | ". get_the_title();	 ?>
				<h1><?php echo apply_filters('custom_product_name_h1', $custom_title); ?></h1>
				<a class="precedent" href="../"><span class="ion-ios-arrow-thin-left"></span></a>
			</div>
			</div>
		</div>
		<div class="wp">
		<aside>

		<?php
		$args2 = array(
			'post_parent' => get_the_ID(),
		);


		?>

		<?php
		echo wpb_list_child_pages();
		?>
		</aside>
		<div id="content-withaside">
			<?php if(have_posts()) : ?>
				<div class="post" id="post-<?php the_ID(); ?>">
				<?php while(have_posts()) : the_post(); ?>

					<h2><?php the_title(); ?></h2>


								<?php
			 		include('blocs/rooter.php');
			 		?>
				<h3>CONTACTEZ CLOSYSTEM</h3>
				<?php echo do_shortcode( '[contact-form-7 id="1394" title="Mini-Formulaire"]', false );?>

				<?php endwhile; ?>
				</div>
			<?php endif; ?>
		</div>
		</div>
		</div>
		<script>
		(function($){
		/*	$('.menu-lateral .current_page_parent').each(function( index ) {
		 		$class = $( this ).attr('class');
		 		$class= "."+$class.replace(/ /g,".");
				$( this ).append($('.menu-principal '+$class+">ul").clone());

		 		console.log($class);
			})

		$class="";*/


		$('.menu-lateral li.page_item').each(function( index ) {
			$class = $( this ).attr('class');
			$class= "."+ $class.replace(/ /g,".");
			console.log($class);
			$( this ).html($('.menu-principal '+$class).html());
		});
		$('.menu-lateral .children').parent().addClass('page_item_has_children');
		$(document).ready(function() {
			$('input[name="your-choix"]').val($('aside .current_page_item a').text());
		});




		})(jQuery);

		</script>

<?php endif ?>
<?php get_footer(); ?>