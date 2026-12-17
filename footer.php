    <footer id="footer">
      <div class="container">

          <div class="row widget-area">
            <?php if ( ! dynamic_sidebar( 'footer' ) ) : ?>
            <?php endif; // end sidebar widget area ?>
                 کپی‌رایت &copy; <?php echo Date('Y'); ?> - تمامی حقوق محفوظ است.<br>
                طراحی: <a href="https://arazgray.com/">آراز غلامی</a>
            </div>
          </div>
      </div>
    </footer>







    <?php wp_footer(); ?>
</body>
</html>
