<?php
defined( 'ABSPATH' ) || exit;
/* Blog list, archives and search results. */
get_header();
$title = is_search() ? 'Search: ' . get_search_query( false ) : ( is_archive() ? wp_strip_all_tags( get_the_archive_title() ) : 'Blogs' );
?>
<main class="eb">
	<div class="eb-panel m-slide">
		<h1 class="m-text-3" data-motion="streak"><?php echo esc_html( $title ); ?></h1>
		<?php if ( have_posts() ) : ?>
		<div class="eb-grid" data-motion="rise" data-enter="92%" data-items=":scope > *">
			<?php while ( have_posts() ) : the_post(); ?>
			<article <?php post_class( 'eb-card' ); ?>>
				<a href="<?php the_permalink(); ?>">
					<?php if ( has_post_thumbnail() && ! post_password_required() ) : ?>
					<div class="eb-pic"><div data-motion="focus"><?php the_post_thumbnail( 'medium_large', array( 'alt' => '' ) ); ?></div></div>
					<?php endif; ?>
					<p class="eb-date m-text-4"><?php echo esc_html( get_the_date() ); ?></p>
					<h2 class="m-text-6"><?php the_title(); ?></h2>
					<p class="m-text"><?php echo esc_html( get_the_excerpt() ); ?></p>
				</a>
			</article>
			<?php endwhile; ?>
		</div>
		<?php the_posts_pagination( array( 'prev_text' => 'Newer', 'next_text' => 'Older' ) ); ?>
		<?php else : ?>
		<p class="m-text-5">Nothing published here yet.</p>
		<?php endif; ?>
	</div>
</main>
<?php
get_footer();
