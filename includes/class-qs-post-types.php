<?php

class QS_Post_Types {

	public function register_post_types() {
		$labels = array(
			'name'                  => _x( 'Quote Requests', 'Post Type General Name', 'quote-system' ),
			'singular_name'         => _x( 'Quote Request', 'Post Type Singular Name', 'quote-system' ),
			'menu_name'             => __( 'Quote Requests', 'quote-system' ),
			'name_admin_bar'        => __( 'Quote Request', 'quote-system' ),
			'archives'              => __( 'Item Archives', 'quote-system' ),
			'attributes'            => __( 'Item Attributes', 'quote-system' ),
			'parent_item_colon'     => __( 'Parent Item:', 'quote-system' ),
			'all_items'             => __( 'All Quotes', 'quote-system' ),
			'add_new_item'          => __( 'Add New Quote', 'quote-system' ),
			'add_new'               => __( 'Add New', 'quote-system' ),
			'new_item'              => __( 'New Item', 'quote-system' ),
			'edit_item'             => __( 'Edit Item', 'quote-system' ),
			'update_item'           => __( 'Update Item', 'quote-system' ),
			'view_item'             => __( 'View Item', 'quote-system' ),
			'view_items'            => __( 'View Items', 'quote-system' ),
			'search_items'          => __( 'Search Item', 'quote-system' ),
			'not_found'             => __( 'Not found', 'quote-system' ),
			'not_found_in_trash'    => __( 'Not found in Trash', 'quote-system' ),
			'featured_image'        => __( 'Featured Image', 'quote-system' ),
			'set_featured_image'    => __( 'Set featured image', 'quote-system' ),
			'remove_featured_image' => __( 'Remove featured image', 'quote-system' ),
			'use_featured_image'    => __( 'Use as featured image', 'quote-system' ),
			'insert_into_item'      => __( 'Insert into item', 'quote-system' ),
			'uploaded_to_this_item' => __( 'Uploaded to this item', 'quote-system' ),
			'items_list'            => __( 'Items list', 'quote-system' ),
			'items_list_navigation' => __( 'Items list navigation', 'quote-system' ),
			'filter_items_list'     => __( 'Filter items list', 'quote-system' ),
		);
		$args = array(
			'label'                 => __( 'Quote Request', 'quote-system' ),
			'description'           => __( 'Quote Requests from Users', 'quote-system' ),
			'labels'                => $labels,
			'supports'              => array( 'title', 'editor' ), // Title will be "Quote #ID - User Name"
			'hierarchical'          => false,
			'public'                => false, // Not public on frontend as single post
			'show_ui'               => true,
			'show_in_menu'          => true,
			'menu_position'         => 5,
			'menu_icon'             => 'dashicons-format-status',
			'show_in_admin_bar'     => true,
			'show_in_nav_menus'     => false,
			'can_export'            => true,
			'has_archive'           => false,
			'exclude_from_search'   => true,
			'publicly_queryable'    => false,
			'capability_type'       => 'post',
		);
		register_post_type( 'quote_request', $args );
	}
}
