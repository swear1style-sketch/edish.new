<?php
defined( 'ABSPATH' ) || exit;
get_template_part( 'parts/site-footer' );
if ( is_front_page() ) {
	get_template_part( 'parts/scripts-front' );
} else {
	get_template_part( 'parts/scripts-nav' );
	get_template_part( 'parts/scripts-motion' );
}
wp_footer();
?>
</body>
</html>
