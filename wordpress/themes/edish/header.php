<?php defined( 'ABSPATH' ) || exit; ?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php
get_template_part( 'parts/head-links' );
get_template_part( is_front_page() ? 'parts/styles-front' : 'parts/styles-shared' );
get_template_part( 'parts/motion-gate' );
wp_head();
?>
</head>
<body <?php body_class(); ?>>
<?php
wp_body_open();
get_template_part( 'parts/site-header' );
