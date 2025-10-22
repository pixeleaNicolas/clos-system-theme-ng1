<?php
//===============================================================================================================================
//===============================================================================================================================
// POST TYPE : offes emplois
//===============================================================================================================================
//===============================================================================================================================

function cptui_register_offes_emploi() {

	/**
	 * Post Type: offes emplois.
	 */

	$labels = array(
		"name" => __( "Page sans permalien", "custom-post-type-ui" ),
		"singular_name" => __( "offe emploi", "custom-post-type-ui" ),
		"menu_name" => __( "Offres d'emploi", "custom-post-type-ui" ),
		"all_items" => __( "Toutes les offres", "custom-post-type-ui" ),
		"add_new" => __( "Ajouter", "custom-post-type-ui" ),
		"add_new_item" => __( "Ajouter", "custom-post-type-ui" ),
		"edit_item" => __( "Modifier", "custom-post-type-ui" ),
		"new_item" => __( "Nouveau", "custom-post-type-ui" ),
		"view_item" => __( "Voir l'offe", "custom-post-type-ui" ),
		"view_items" => __( "Voir toutes les offes", "custom-post-type-ui" ),
		"search_items" => __( "Rechercher un élément", "custom-post-type-ui" ),
		"not_found" => __( "Aucune offe", "custom-post-type-ui" ),
		"not_found_in_trash" => __( "Aucun élément dans la corbeille", "custom-post-type-ui" ),
	);

	$args = array(
		"label" => __( "offes emploi", "custom-post-type-ui" ),
		"labels" => $labels,
		"description" => "",
		"public" => false,
		"publicly_queryable" => true,
		"show_ui" => true,
		"delete_with_user" => false,
		"show_in_rest" => true,
		"rest_base" => "",
		"rest_controller_class" => "WP_REST_Posts_Controller",
		"has_archive" => false,
		"show_in_menu" => true,
		"show_in_nav_menus" => false,
		"exclude_from_search" => false,
		"capability_type" => "post",
		"map_meta_cap" => true,
		"hierarchical" => false,
		"rewrite" => false,
		"query_var" => true,
		"menu_position" => 1,
		'revisions' =>true,
		"menu_icon" => "dashicons-feedback",
		//"supports" => array( 'title','page-attributes', 'editor', 'author', 'thumbnail', 'excerpt', 'trackbacks', 'custom-fields', 'comments', 'revisions', 'post-formats' ),
		"supports" => array( "title", "revisions", 'thumbnail' ),
	);

	register_post_type( "offesemplois", $args );
}

add_action( 'init', 'cptui_register_offes_emploi' );


 ?>