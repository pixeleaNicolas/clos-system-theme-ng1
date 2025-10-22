<?php
/**
 * @package WordPress
 * @subpackage ng1

 */
 show_admin_bar(false);

include("widget.php");
include("pixelea-menu-builder.php");
include("post_type/offres-emplois.php");

// -----------------------------------------------------------------------------
// LIMITATION REST API
// -----------------------------------------------------------------------------
/*add_filter('rest_authentication_errors', 'secure_api');

public function secure_api( $result ) {
    if ( ! empty( $result ) ) {
        return $result;
    }
    if ( ! is_user_logged_in() ) {
        return new WP_Error( 'rest_not_logged_in', 'You are not currently logged in.', array( 'status' => 401 ) );
    }
    return $result;
  }
*/
/* ------------------------------------------
   LIMITATION LMRPC
------------------------------------------ */
/*add_filter( 'xmlrpc_enabled', '__return_false' );
remove_action( 'wp_head', 'rsd_link' );*/
	// Theme setup
	// --------------------------------------------------
	function pixelea_setup() {
		register_nav_menu('main', __('Main menu', 'Menu principal'));
	}

// REMOVE WP EMOJI
remove_action('wp_head', 'print_emoji_detection_script', 7);
remove_action('wp_print_styles', 'print_emoji_styles');

remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
remove_action( 'admin_print_styles', 'print_emoji_styles' );

// -----------------------------------------------------------------------------
// Sidebar
// -----------------------------------------------------------------------------
add_action( 'widgets_init', 'theme_slug_widgets_init' );
function theme_slug_widgets_init() {
    register_sidebar( array(
        'name' => __( 'Sidebar Principal', 'theme-pixelea' ),
        'id' => 'sidebar-1',
        'description' => __( 'Widgets in this area will be shown on all posts and pages.', 'theme-pixelea' ),
        'before_widget' => '<li id="%1$s" class="widget %2$s">',
	'after_widget'  => '</li>',
	'before_title'  => '<h2 class="widgettitle">',
	'after_title'   => '</h2>',
    ) );
}

	// -----------------------------------------------------------------------------
	// Ajout des style généraux dans l'éditeur
	// -----------------------------------------------------------------------------

	function wpdocs_theme_add_editor_styles() {
	    add_editor_style( 'editor-style.css' );
	}
	add_action( 'admin_init', 'wpdocs_theme_add_editor_styles' );

	/* ------------------------------------------
	   POST TYPE PRODUIT  suppresion de produits dans l'url
	------------------------------------------ */
/*	function clossystem_remove_cpt_slug($post_link, $post, $leavename) {
		if ('produits' != $post->post_type || 'publish' != $post->post_status) {
			return $post_link;
		}
		$post_link = str_replace( '/' . $post->post_type . '/', '/', $post_link );
		return $post_link;
	}

	add_filter('post_type_link', 'clossystem_remove_cpt_slug', 0, 3);
	apply_filters( 'post_link', 'clossystem_remove_cpt_slug',0,3 );

	function clossystem_parse_request_trick($query) {
		if (! $query->is_main_query())
		return;

		if (2 != count($query->query) || ! isset($query->query['page'])) {
			return;
		}

		if (! empty( $query->query['name'])) {
			$query->set('post_type', array('post', 'produits', 'page'));
		}
	}

	add_action('pre_get_posts', 'clossystem_parse_request_trick');*/
	/* ------------------------------------------
	   SCRIPT
	------------------------------------------ */
	// JS attachments
	// --------------------------------------------------
	function ng1_scripts_styles() {
/*		wp_register_script( 'isotop-js', 'https://unpkg.com/isotope-layout@3.0.4/dist/isotope.pkgd.min.js' ,  array('jquery'), '2.2.2', false );
		wp_enqueue_script( 'isotop-js' );
		wp_register_script( 'packery-js', get_stylesheet_directory_uri().'/assets/js/packery.js'  ,  array('jquery'), '2.2.2', false );
		wp_enqueue_script( 'packery-js' );*/
		wp_register_script( 'function-js',get_stylesheet_directory_uri().'/assets/js/functions.js' ,  array('jquery'), '1.0.0', true );
		wp_enqueue_script( 'function-js' );
		wp_register_script( 'slick-js','//cdn.jsdelivr.net/jquery.slick/1.6.0/slick.min.js' ,  array('jquery'), '1.0.0',false );
		wp_enqueue_script( 'slick-js' );

		wp_enqueue_style(  'slick-css','//cdn.jsdelivr.net/jquery.slick/1.6.0/slick.css' );

	//	wp_enqueue_style(  'style-custom', get_stylesheet_directory_uri().'/style-custom.css' );
/*		wp_register_script( 'leaflet',get_stylesheet_directory_uri().'/assets/js/leaflet.js' ,  array('jquery'), '1.0.0', false );
		wp_enqueue_script( 'leaflet' );*/
	}
	add_action( 'wp_enqueue_scripts', 'ng1_scripts_styles' );


	/* ------------------------------------------
	   LIST CHILD PAGES
	------------------------------------------ */
	function wpb_list_child_pages() {

		global $post;

/*		$includechildren= array();
		$children = get_children( );

		foreach ($children as $child) {
			array_push($includechildren, $child->ID);
			$subchildren=get_children($child->ID);
			foreach ($subchildren as $subchild) {
				array_push($includechildren, $subchild->ID);
			}

		}*/

		$ancestors= get_post_ancestors( $post );
		$lastancestors =end (  $ancestors );


		 $parent= $post->post_parent;
		//var_dump($post);
		//echo implode(", ",$includechildren);
		if ($parent==0){
			$args3 = array(
				'container'		=> '',
				'depth'       =>0,
				'post_type' =>'produits',
				'sort_column' => 'menu_order, post_title',
				'menu_class'  => 'menu-lateral',
				'child_of'	=>$post->ID,
				//'include'     => $includechildren,
				'include'     => '',
				'exclude'     => '',
				'echo'        => true,
				'show_home'   => false,
				'link_before' => '',
				'link_after'  => '',
				'post_status' => 'publish',
				);
		}else{
			$args3 = array(
				'container'		=> '',
				'depth'       =>-1,
				'post_type' =>'produits',
				'sort_column' => 'menu_order, post_title',
				'menu_class'  => 'menu-lateral',
				'parent'	=>$lastancestors,
				//'include'     => $includechildren,
				'include'     => '',
				'exclude'     => '',
				'echo'        => true,
				'show_home'   => false,
				'link_before' => '',
				'link_after'  => '',
				'post_status' => 'publish',
				);
		}
			return wp_page_menu( $args3 );

	}

	/* ------------------------------------------
	   gestion des Couleurs, AJAX
	------------------------------------------ */

	add_action( 'admin_footer', 'my_action_javascript' ); // Write our JS below here

	function my_action_javascript() { ?>
		<script type="text/javascript" >
		jQuery(document).ready(function($) {

			var data = {
				'action': 'my_action',
				'whatever': 1234
			};

			// since 2.8 ajaxurl is always defined in the admin header and points to admin-ajax.php
			jQuery.post(ajaxurl, data, function(response) {
				console.log('Got this from the server: ' + response);
			});
		});
		</script> <?php
	}


function wp_page_menu_without_ul($args){
	 $menu_with_ul=wp_page_menu($args);
	 preg_match("/(<ul>)(.*)(<\/ul>)/", $menu_with_ul,$menu_without_ul);
	 return $menu_without_ul[2];
}



/* Automatically set the image Title, Alt-Text, Caption & Description upon upload
-----------------------------------------------------------------------*/

add_action( 'add_attachment', 'my_set_image_meta_upon_image_upload' );

function my_set_image_meta_upon_image_upload( $post_ID ) {
// Check if uploaded file is an image, else do nothing
if ( wp_attachment_is_image( $post_ID ) ) {
$my_image_title = get_post( $post_ID )->post_title;
// Sanitize the title: remove hyphens, underscores & extra
// spaces:
$my_image_title = preg_replace( '%\s*[-_\s]+\s*%', ' ',
$my_image_title );
// Sanitize the title: capitalize first letter of every word
// (other letters lower case):
$my_image_title = ucwords( strtolower( $my_image_title ) );
// Create an array with the image meta (Title, Caption,
// Description) to be updated
// Note: comment out the Excerpt/Caption or Content/Description
// lines if not needed
$my_image_meta = array(
// Specify the image (ID) to be updated
'ID' => $post_ID,
// Set image Title to sanitized title
'post_title' => $my_image_title,
// Set image Caption (Excerpt) to sanitized title
'post_excerpt' => $my_image_title,
// Set image Description (Content) to sanitized title
'post_content' => $my_image_title,
);

// Set the image Alt-Text
update_post_meta( $post_ID, '_wp_attachment_image_alt',
$my_image_title );
// Set the image meta (e.g. Title, Excerpt, Content)
wp_update_post( $my_image_meta );
}
}



function callback($buffer) {
	/* modify buffer here, and then return the updated code*/

	$title='';
	$res = preg_match('/<title>(.*?)<\/title>/', $buffer, $title_matches);

	if ($res) {
		/*Clean up title: remove EOL's and excessive whitespace.*/

		$title = preg_replace('/\s+/', ' ', $title_matches[1]);
		$title = trim($title);
	}

	preg_match_all('/<img (.*?)\/>/', $buffer, $images);
	if(!is_null($images)) {
		foreach($images[1] as $index => $value) {
			preg_match('/alt="(.*?)"/', $value, $img);
			preg_match('/alt=\'(.*?)\'/', $value, $img2);
			if(!is_null($images)) {
				if((!isset($img[1]) || $img[1] == '') || (!isset($img2[1]) || $img2[1] == '')) {
					$new_img = str_replace('<img', '<img alt="'.$title.'"', $images[0][$index]);
					$buffer = str_replace($images[0][$index], $new_img, $buffer);
				}
			}
		}
	}

return $buffer;
}

function buffer_start() { ob_start(); }

function buffer_end() { echo callback(ob_get_clean()); }
add_action('wp', 'buffer_start', 0);
add_action('wp_footer', 'buffer_end');

function custom_modify_contact_title($title) {
    if ( $title === 'clôture | Clôtures lisses béton') {
        // Remplacez "Contact" par "Contactez nous"
        $title = 'Clôtures en Lisses Béton';
    }

    return $title;
}

add_filter('custom_product_name_h1', 'custom_modify_contact_title');

// Bug Wordpress 6.7 taille images 
// se voit avec Slick Slider
// https://core.trac.wordpress.org/ticket/61847#comment:23


add_filter(
	'wp_content_img_tag',
	static function ( $image ) {
			return str_replace( ' sizes="auto, ', ' sizes="', $image );
	}
);
add_filter(
	'wp_get_attachment_image_attributes',
	static function ( $attr ) {
			if ( isset( $attr['sizes'] ) ) {
					$attr['sizes'] = preg_replace( '/^auto, /', '', $attr['sizes'] );
			}
			return $attr;
	}
);