<?php
/**
 * Theme language and direction, independent of the dashboard.
 *
 * Each theme ships this file so it can be installed on its own.
 */
defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'Araz_Gray_Theme_Language', false ) ) {
    final class Araz_Gray_Theme_Language {
        private const LANGUAGES = array(
            'en_US' => array( 'English', 'en_US', 'en-US', 'ltr' ),
            'fa_IR' => array( 'فارسی', 'fa_IR', 'fa-IR', 'rtl' ),
            'tr_TR' => array( 'Türkçe', 'tr_TR', 'tr-TR', 'ltr' ),
            'azj'   => array( 'Azerbaijani', 'az', 'azj', 'ltr' ),
            'azb'   => array( 'آذربایجان تۆرکجه‌سی', 'azb', 'azb', 'rtl' ),
        );

        public static function register( string $theme, string $directory, string $existing_group = '' ): void {
            if ( realpath( get_template_directory() ) !== realpath( $directory ) ) {
                return;
            }

            $option = self::option_name( $theme );
            $group  = $existing_group ?: $theme . '_theme_settings';

            add_action( 'admin_init', static function () use ( $option, $group, $theme ) {
                register_setting( $group, $option, array(
                    'type'              => 'string',
                    'default'           => '',
                    'sanitize_callback' => static function ( $value ) use ( $option, $theme ) {
                        if ( '' === $value || ( is_string( $value ) && isset( self::LANGUAGES[ $value ] ) ) ) {
                            return $value;
                        }
                        add_settings_error( $option, 'invalid_theme_language', __( 'Select a valid theme language.', $theme ) );
                        return get_option( $option, '' );
                    },
                ) );
            } );

            if ( ! $existing_group ) {
                add_action( 'admin_menu', static function () use ( $group, $theme ) {
                    $title = __( 'Theme Settings', $theme );
                    add_theme_page( $title, $title, 'manage_options', $theme . '-settings', static function () use ( $group, $theme, $title ) {
                        if ( ! current_user_can( 'manage_options' ) ) {
                            return;
                        }
                        ?>
                        <div class="wrap">
                            <h1><?php echo esc_html( $title ); ?></h1>
                            <?php settings_errors(); ?>
                            <form method="post" action="options.php">
                                <?php settings_fields( $group ); ?>
                                <table class="form-table" role="presentation">
                                    <?php self::render_row( $theme ); ?>
                                </table>
                                <?php submit_button(); ?>
                            </form>
                        </div>
                        <?php
                    } );
                } );
            }

            // Runs for public templates and feeds, not for admin, REST, or cron.
            add_action( 'template_redirect', static function () use ( $theme, $directory, $option ) {
                $language = get_option( $option, '' );
                if ( is_string( $language ) && isset( self::LANGUAGES[ $language ] ) ) {
                    self::apply_language( $theme, $directory, $language );
                } elseif ( 'azb' === determine_locale() ) {
                    self::enqueue_azb_style( $theme );
                }
            }, 0 );
        }

        public static function render_row( string $theme ): void {
            $option   = self::option_name( $theme );
            $selected = get_option( $option, '' );
            ?>
            <tr>
                <th scope="row"><label for="<?php echo esc_attr( $option ); ?>"><?php esc_html_e( 'Theme Language', $theme ); ?></label></th>
                <td>
                    <select id="<?php echo esc_attr( $option ); ?>" name="<?php echo esc_attr( $option ); ?>" aria-describedby="<?php echo esc_attr( $option . '-description' ); ?>">
                        <option value="" <?php selected( $selected, '' ); ?>><?php esc_html_e( 'Use WordPress Site Language', $theme ); ?></option>
                        <?php foreach ( self::LANGUAGES as $value => list( $label, , $lang, $dir ) ) : ?>
                            <option value="<?php echo esc_attr( $value ); ?>" lang="<?php echo esc_attr( 'azj' === $value ? 'en' : $lang ); ?>" dir="<?php echo esc_attr( $dir ); ?>" <?php selected( $selected, $value ); ?>><?php echo esc_html( $label ); ?></option>
                        <?php endforeach; ?>
                    </select>
                    <p class="description" id="<?php echo esc_attr( $option . '-description' ); ?>"><?php esc_html_e( 'Changes the public theme interface and text direction. The dashboard and your content are not changed.', $theme ); ?></p>
                </td>
            </tr>
            <?php
        }

        private static function option_name( string $theme ): string {
            return $theme . '_theme_language';
        }

        private static function apply_language( string $theme, string $directory, string $language ): void {
            list( , $locale, $lang, $direction ) = self::LANGUAGES[ $language ];
            $fallback = false;

            if ( determine_locale() !== $locale && ! switch_to_locale( $locale ) ) {
                // Core's switcher requires an installed WordPress language pack.
                $fallback = true;
                $select_locale = static fn() => $locale;
                add_filter( 'locale', $select_locale, 9 );
                add_filter( 'determine_locale', $select_locale, 9 );
                load_default_textdomain( $locale );
            }

            // Keep a small core front-end catalog for sites without the WordPress pack.
            if ( 'en_US' !== $locale ) {
                load_textdomain( 'default', $directory . "/languages/frontend/$locale.mo", $locale );
            }

            // The theme's own translations ship with it, even without core packs.
            unload_textdomain( $theme, true );
            if ( 'en_US' !== $locale ) {
                load_textdomain( $theme, $directory . "/languages/$locale.mo", $locale );
            }

            // WordPress uses "az" for its pack; the public language tag is "azj".
            add_filter( 'gettext_default', static function ( $translated, $text ) use ( $lang, $locale ) {
                return 'html_lang_attribute' === $text && $locale === determine_locale() ? $lang : $translated;
            }, 10, 2 );

            $GLOBALS['wp_locale'] = new WP_Locale();
            $GLOBALS['wp_locale']->text_direction = $direction;
            if ( isset( $GLOBALS['wp_styles'] ) ) {
                $GLOBALS['wp_styles']->text_direction = $direction;
            }

            if ( $fallback ) {
                do_action( 'change_locale', $locale );
            }

            if ( 'azb' === $language ) {
                self::enqueue_azb_style( $theme );
            }
        }

        private static function enqueue_azb_style( string $theme ): void {
            add_action( 'wp_enqueue_scripts', static function () use ( $theme ) {
                wp_enqueue_style(
                    $theme . '-azb',
                    get_template_directory_uri() . '/languages/azb.css',
                    array( $theme . '-layout' ),
                    wp_get_theme( get_template() )->get( 'Version' )
                );
            }, 20 );
        }
    }
}
