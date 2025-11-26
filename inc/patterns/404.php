<?php
/**
 * A 404 page
 *
 * @package Bookstore
 */

return array(
	'title'      => __( '404', 'bookstore' ),
	'categories' => array( 'bookstore' ),
	'inserter'   => false,
	'content'    => '<!-- wp:heading {"textAlign":"center","level":1,"fontSize":"medium"} -->
<h1 class="has-text-align-center has-medium-font-size" id="oops-that-page-can-t-be-found">' . esc_html__( "Oops! That page can&rsquo;t be found.", "bookstore" ) . '</h1>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>' . esc_html__( "It looks like nothing was found at this location. Maybe try a search?", "bookstore" ) . '</p>
<!-- /wp:paragraph -->',
);
