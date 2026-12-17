    <footer id="footer">
      <div class="container">

          <div class="row widget-area">
            <?php dynamic_sidebar( 'footer' ); ?>
            <?php
            /* translators: %s: Current year. */
            printf( esc_html__( 'Copyright © %s. All rights reserved.', 'tips' ), esc_html( wp_date( 'Y' ) ) );
            ?><br>
            <?php esc_html_e( 'Design:', 'tips' ); ?> <a href="https://arazgray.com/"><?php esc_html_e( 'Araz Gray', 'tips' ); ?></a>
            </div>
          </div>
    </footer>







    <?php wp_footer(); ?>
</body>
</html>
