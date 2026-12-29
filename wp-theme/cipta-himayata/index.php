<?php
/**
 * Main fallback template.
 */
if ( is_front_page() ) {
	get_template_part( 'front-page' );
} else {
	get_template_part( 'home' );
}
