<?php get_header(); ?>
<div class="shell layout">

	<main id="main" tabindex="-1">
		<?php if ( is_archive() ) : ?>
			<header class="listing">
				<?php the_archive_title( '<h1>', '</h1>' ); ?>
				<?php the_archive_description(); ?>
			</header>
		<?php elseif ( is_search() ) : ?>
			<h1 class="listing">
				<?php
				/* translators: %s: The visitor's search term. */
				printf( esc_html__( 'Search results for: %s', 'tips' ), '<bdi>' . esc_html( get_search_query( false ) ) . '</bdi>' );
				?>
			</h1>
		<?php elseif ( is_home() && ! is_front_page() ) : ?>
			<h1 class="listing"><?php single_post_title(); ?></h1>
		<?php endif; ?>

		<?php if ( have_posts() ) : ?>
			<div class="entries">
				<?php while ( have_posts() ) : ?>
					<?php the_post(); ?>
					<?php get_template_part( 'entry' ); ?>
					<?php if ( is_singular() && ( comments_open() || get_comments_number() ) ) : ?>
						<?php comments_template(); ?>
					<?php endif; ?>
				<?php endwhile; ?>
			</div>
			<?php the_posts_pagination(); ?>
		<?php else : ?>
			<div class="empty">
				<?php if ( is_404() ) : ?>
					<h1><?php esc_html_e( 'Page not found', 'tips' ); ?></h1>
				<?php endif; ?>
				<p><?php esc_html_e( 'Nothing found. Try searching for something else.', 'tips' ); ?></p>
				<?php get_search_form(); ?>
			</div>
		<?php endif; ?>
	</main>

</div>
<?php get_footer(); ?>
