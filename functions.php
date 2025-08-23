<?php
// ...existing code...
// Carga de scripts y estilos
function cgrya_enqueue_scripts() {
    wp_enqueue_style('cgrya-style', get_stylesheet_uri());
    // Asegúrate de compilar main.scss a main.css en /assets/css/
    wp_enqueue_style('cgrya-main', get_template_directory_uri() . '/assets/css/main.css', array(), filemtime(get_template_directory() . '/assets/css/main.css'));
    wp_enqueue_script('cgrya-main', get_template_directory_uri() . '/assets/js/main.js', array('jquery'), null, true);
  // Cargar servicios.css solo en la plantilla page-servicios.php
  if (is_page_template('page-servicios.php')) {
    wp_enqueue_style('cgrya-servicios', get_template_directory_uri() . '/assets/css/servicios.css', array(), filemtime(get_template_directory() . '/assets/css/servicios.css'));
  }
  if (is_page_template('page-nosotros.php')) {
    wp_enqueue_style('cgrya-nosotros', get_template_directory_uri() . '/assets/css/nosotros.css', array(), filemtime(get_template_directory() . '/assets/css/nosotros.css'));
  }
}
add_action('wp_enqueue_scripts', 'cgrya_enqueue_scripts');
// ...existing code...


// Soporte para logo personalizado
add_theme_support( 'custom-logo' );

// Registrar menú personalizado
function register_nav() {
  register_nav_menus( array(
    'main-menu' => __( 'Menú Principal', 'cgrya' ),
  ));
}
add_action( 'after_setup_theme', 'register_nav' );


function cgrya_register_footer_widgets() {
  for ( $i = 1; $i <= 4; $i++ ) {
    register_sidebar( array(
      'name'          => __( "Footer $i", 'cgrya' ),
      'id'            => "footer-$i",
      'description'   => __( "Área del widget Footer $i", 'cgrya' ),
      'before_widget' => '<div class="footer-widget">',
      'after_widget'  => '</div>',
      'before_title'  => '<h4 class="widget-title">',
      'after_title'   => '</h4>',
    ) );
  }
}
add_action( 'widgets_init', 'cgrya_register_footer_widgets' );


add_action('customize_register', function(WP_Customize_Manager $wp_customize) {
  $wp_customize->add_section('cgrya_branding', [
    'title'       => __('Branding del sitio', 'cgrya'),
    'priority'    => 30,
    'description' => __('Configura variaciones del logotipo.', 'cgrya'),
  ]);

  $wp_customize->add_setting('cgrya_white_logo', [
    'type'              => 'theme_mod',
    'sanitize_callback' => 'absint', // guardamos ID del adjunto
  ]);

  $wp_customize->add_control(new WP_Customize_Media_Control(
    $wp_customize,
    'cgrya_white_logo',
    [
      'label'       => __('Logo versión blanca', 'cgrya'),
      'section'     => 'cgrya_branding',
      'mime_type'   => 'image',
      'description' => __('Se usará como variante del logotipo, por ejemplo sobre fondos oscuros.', 'cgrya'),
    ]
  ));
});

// Helper para obtener la URL del logo blanco
function cgrya_get_white_logo_url() {
  $id = (int) get_theme_mod('cgrya_white_logo');
  if ($id) {
    $url = wp_get_attachment_image_url($id, 'full');
    if ($url) {
      return $url;
    }
  }
  return '';
}