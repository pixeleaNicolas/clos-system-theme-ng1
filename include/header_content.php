
<div class="top">
	<div class="wp">
		<div class="green"><a href="https://www.closystem.com/restauration-renovation/">REPARATION ET REMPLACEMENT</a></div>
		<div class="offres-emploi"><a href="/les-offres-demploi-closystem">Offres d'emplois</a></div>
		<div class="tel"><span class="ion-ios-telephone-outline"></span>02 31 15 51 31</div>
		<a href="/contact"><span class="ion-ios-email-outline"></span>Demander un devis !</a>
	</div>
</div>
<div class="toggle-menu">
	<span class="ion-navicon"></span>
	<span class="ion-ios-close-empty"></span>
</div>
<?php
	$parent= $post->post_parent;
	$args3 = array(
		'container'		=> '',
		'depth'       => 0,
		'post_type' =>'produits',
		'sort_column' => 'menu_order, post_title',
		'menu_class'  => 'menu-principal',
		'include'     => '',
		'exclude'     => '',
		'echo'        => 0,
		'show_home'   => true,
		'link_before' => '',
		'link_after'  => '');
	?>
	<?php  ?>

<div class="menu-principal-fixed">
<div class="wrap-wrap menu-clone-js">
	<?php /* ?>
		<ul >
		<?php echo wp_page_menu_without_ul($args3); ?>
		<li><a href="<?php echo get_permalink(647); ?>">Fournisseurs</a></li>
		<li><a href="https://www.closystem.com/contact/">Contact</a></li>
		</ul>
		<?php */ ?>
	</div>
</div>
<div class="menu-mobile">
	<?php
	$parent= $post->post_parent;

	$args2 = array(
		'container'		=> false,
		'depth'       => 1,
		'post_type' =>'produits',
		'sort_column' => 'menu_order, post_title',
		'menu_class'  => 'menu-mobile-wrapper',
		'include'     => '',
		'exclude'     => '',
		'echo'        => 0,
		'show_home'   => true,
		'link_before' => '',
		'link_after'  => '');

	?>
	<div class="menu-mobile-wrapper menu-clone-js">
<?php 	/* ?>
<!-- 	<ul>
		<?php echo wp_page_menu_without_ul($args2); ?>
	<li><a href="<?php the_permalink(647);  ?>">Fournisseurs</a></li>
	<li><a href="https://www.closystem.com/contact/">Contact</a></li>
	</ul> -->
<?php */ ?>
	</div>
	<div class="toggle-menu">
		<span class="ion-navicon"></span>
		<span class="ion-ios-close-empty"></span>
	</div>
</div>

<div class="wrapper-menu wp" style="max-width:1680px !important;">
	<div class="logo">
	        <a href="/" class="logo">
	          <img src="<?php  echo get_template_directory_uri();  ?>/assets/img/logo.svg" alt="">
	        </a>
	</div>


<?php if (!is_404()): ?>


<?php

	$parent= $post->post_parent;

	$args3 = array(
		'container'		=> '',
		'depth'       => 2,
		'post_type' =>'produits',
		'sort_column' => 'menu_order, post_title',
		'menu_class'  => 'menu-principal',
		'include'     => '',
		'exclude'     => '',
		'echo'        => 0,
		'show_home'   => true,
		'link_before' => '',
		'link_after'  => '');

	?>
	<?php  ?>
	<div class="menu-principal">
		<ul class="menu-items-js">
		<?php echo wp_page_menu_without_ul($args3); ?>
		<li><a href="<?php echo get_permalink(647); ?>">Fournisseurs</a></li>
		<li><a href="https://www.closystem.com/contact/">Contact</a></li>
		</ul>
	</div>

	<?php endif ?>
</div>
<div class="aftermenu"></div>
<script>
	(function($){
 // Ensure the DOM is fully loaded
 $(document).ready(function() {
        // Ensure all elements like images are fully loaded
        $(window).on('load', function() {
            // Clone the menu items
            let cloned = $('.menu-items-js').clone(true);
            // Remove children elements
            cloned.find(".children").remove();
            // Append the cloned menu to the desired container
            $('.menu-clone-js').html(cloned);
        });
    });
	})(jQuery);
</script>