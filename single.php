<?php get_header(); ?>
    <div class="container" id="content">
    <?php if ( have_posts() ) : ?>
      <?php while ( have_posts() ) : the_post(); ?>
        <article <?php post_class( 'row' ); ?> id="post-<?php the_ID(); ?>">
            <div id="title" class="col-md-2">
                <a href="<?php the_permalink() ?>" class="post-titles"><h2><?php the_title(); ?></h2></a>
                <span id="share" class="btn-group">
                  <a href="<?php echo esc_url( 'https://www.facebook.com/sharer/sharer.php?u=' . rawurlencode( get_permalink() ) ); ?>" aria-label="<?php esc_attr_e( 'Facebook', 'tips' ); ?>"  id="sc-fb" class="btn"><i class="fa fa-facebook"></i></a>
                  <a href="<?php echo esc_url( 'https://twitter.com/intent/tweet?url=' . rawurlencode( get_permalink() ) ); ?>" aria-label="<?php esc_attr_e( 'X', 'tips' ); ?>"  id="sc-tw" type="button" class="btn"><i class="fa fa-twitter"></i></a>
                  <a href="<?php echo esc_url( 'mailto:?body=' . rawurlencode( get_permalink() ) ); ?>" aria-label="<?php esc_attr_e( 'Email', 'tips' ); ?>"  id="sc-plus" type="button" class="btn"><i class="fa fa-google-plus"></i></a>
               </span>
            </div>
            <div id="context" class="col-md-10 entry">
                <?php the_content(); ?>
                <?php wp_link_pages('before=<br>صفحه‌ها:&after=&next_or_number=number&pagelink=%'); ?>
                <!-- Tags -->
                <ul id="tags">
                <?php the_tags('<li class="fa fa-slack"><span>','</span></li><li class="fa fa-slack"><span>','</span></li>'); ?>
            </div>
        </article>
        <?php if ( comments_open() || get_comments_number() ) comments_template(); ?>
      <?php endwhile; ?>
        <span id="content-navlinks">
         <?php posts_nav_link(' ', __( 'Newer posts', 'tips' ), ' '); ?><br>
         <?php posts_nav_link(' ', ' ', __( 'Older posts', 'tips' )); ?>
        </span>
      <?php else : ?>
           <span id="no-post">
              <h2><?php esc_html_e( '404 — Page not found.', 'tips' ); ?><br><span><?php esc_html_e( 'The page may be gone or the link may be wrong.', 'tips' ); ?></span></h2><br>
           </span>
       <?php endif; ?>
    </div> <!-- /container -->
<?php get_footer(); ?>
