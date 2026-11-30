<?php
defined( 'ABSPATH' ) || exit;
/* Blog posts and ordinary pages. */
get_header();
the_post();
?>
<main class="eb">
	<article <?php post_class( 'eb-panel eb-post m-slide' ); ?>>
		<?php if ( is_single() ) : ?>
		<p class="m-text-4 eb-date"><a class="m-link" href="<?php echo esc_url( edish_blog_url() ); ?>">Blogs</a> &middot; <?php echo esc_html( get_the_date() ); ?></p>
		<?php endif; ?>
		<h1 class="m-text-7" data-motion="streak"><?php the_title(); ?></h1>
		<?php if ( has_post_thumbnail() && ! post_password_required() ) : ?>
		<div class="eb-pic"><div data-motion="focus"><?php the_post_thumbnail( 'large' ); ?></div></div>
		<?php endif; ?>
		<?php /* One inner block: staggering every paragraph would hide the end of long posts. */ ?>
		<div class="eb-content" data-motion="rise" data-enter="98%" data-items=":scope > *"><div>
			<?php the_content(); ?>
			<?php wp_link_pages(); ?>
		</div></div>
		<?php if ( is_single() ) { the_category( ', ' ); } ?>
	</article>
</main>
<?php
get_footer();
