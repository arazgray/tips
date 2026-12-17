<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

    <div class="navbar navbar-fixed" role="navigation">
      <div class="container">
        <div class="navbar-header">
             <form id="subscription" class="input-group" method="post" action="<?php echo esc_url( add_query_arg( 'na', 's', home_url( '/' ) ) ); ?>">
                <input class="form-control" type="email" name="ne" placeholder="<?php esc_attr_e( 'Email newsletter', 'tips' ); ?>" aria-label="<?php esc_attr_e( 'Email newsletter', 'tips' ); ?>" required <?php disabled( ! class_exists( 'Newsletter' ) ); ?>>
                <button class="btn glyphicon glyphicon-envelope" type="submit" aria-label="<?php esc_attr_e( 'Email newsletter', 'tips' ); ?>" <?php disabled( ! class_exists( 'Newsletter' ) ); ?>></button>
            </form>
        </div>
         <div id="socials" class="input-group">
           <a href="https://facebook.com/csstipsir" id="sc-fb" class="btn" aria-label="<?php esc_attr_e( 'Facebook', 'tips' ); ?>"><i class="fa fa-facebook" aria-hidden="true"></i></a>
           <a href="https://twitter.com/csstipsir" id="sc-tw" class="btn" aria-label="<?php esc_attr_e( 'X', 'tips' ); ?>"><i class="fa fa-twitter" aria-hidden="true"></i></a>
           <a href="<?php echo esc_url( get_feed_link() ); ?>" id="sc-plus" class="btn" aria-label="<?php esc_attr_e( 'RSS feed', 'tips' ); ?>"><i class="fa fa-rss" aria-hidden="true"></i></a>
        </div>
      </div>
    </div>


    <div class="jumbotron">
      <div class="container" id="header">
        <h1><?php
            if ( is_rtl() ) {
                echo esc_html( get_bloginfo( 'name' ) === 'CSS Tips' ? 'نکات کاربردی در طراحی' : get_bloginfo( 'name' ) );
            } else {
                bloginfo( 'name' );
            }
        ?> <span><?php esc_html_e( 'User interfaces', 'tips' ); ?></span></h1>
        <p><?php bloginfo('description'); ?></p>
        <form id="searchbox" class="input-group input-group-lg" role="search" action="<?php echo esc_url( home_url() ); ?>">
            <input class="form-control" type="text" name="s" placeholder="<?php esc_attr_e( 'Search for a keyword', 'tips' ); ?>" aria-label="<?php esc_attr_e( 'Search', 'tips' ); ?>">
            <button class="btn-lg glyphicon glyphicon-search" type="submit" aria-label="<?php esc_attr_e( 'Search', 'tips' ); ?>"></button>
        </form>
      </div>
    </div>
