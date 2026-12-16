<article id="post-<?php the_ID(); ?>" <?php post_class( 'entry' ); ?>>
	<?php if ( has_post_thumbnail() && ! post_password_required() && ! is_search() ) : ?>
		<figure class="featured">
			<?php the_post_thumbnail( 'large' ); ?>
			<?php if ( is_singular() && get_the_post_thumbnail_caption() ) : ?>
				<figcaption dir="auto"><?php echo esc_html( get_the_post_thumbnail_caption() ); ?></figcaption>
			<?php endif; ?>
		</figure>
	<?php endif; ?>
	<header class="entry-header" dir="auto">
		<?php $title = get_the_title() ?: __( 'Untitled', 'tips' ); ?>
		<?php if ( is_singular() ) : ?>
			<h1 class="entry-title"><?php echo esc_html( $title ); ?></h1>
		<?php else : ?>
			<h2 class="entry-title"><a href="<?php the_permalink(); ?>"><?php echo esc_html( $title ); ?></a></h2>
		<?php endif; ?>
		<?php if ( 'post' === get_post_type() ) : ?>
			<div class="entry-meta">
				<span class="entry-author"><?php the_author_posts_link(); ?></span>
				<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>">
					<span class="date-day"><?php echo esc_html( get_the_date( 'j' ) ); ?></span>
					<span class="date-month"><?php echo esc_html( get_the_date( 'F Y' ) ); ?></span>
				</time>
			</div>
		<?php endif; ?>
	</header>
	<div class="entry-content" dir="auto">
		<?php
		if ( is_attachment() && wp_attachment_is_image() ) {
			echo wp_get_attachment_image( get_the_ID(), 'large' );
		}
		if ( is_search() ) {
			the_excerpt();
		} else {
			the_content( esc_html__( 'Continue reading', 'tips' ) );
			wp_link_pages();
		}
		?>
	</div>
	<?php if ( 'post' === get_post_type() ) : ?>
		<footer class="entry-links">
			<span class="entry-categories"><?php the_category( ', ' ); ?></span>
			<?php the_tags( '<span class="entry-tags">', ' ', '</span>' ); ?>

		</footer>
	<?php endif; ?>
	<?php edit_post_link(); ?>
</article>
