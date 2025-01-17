<?php
/* 
	Add the custom image size for the theme
*/
if ( function_exists ( 'add_image_size' ) ) :
	// example below
	add_image_size( 'prod-thumb', 540, 540, true );
endif;