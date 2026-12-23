<?php
/**
 * Theme functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package Blank Theme
 *
 *  1. print_func.php - Функции для форматирования вывода данных
 *  4. Вывод меню get_menu()
 *  5. Вывод мета тегов
 *      5.1 get_title_meta_tag
 *      5.2 get_meta_description
 *      5.3 get_meta_keywords
 *  6. Редирект для постоянных ссылок на файлы
 *  7. Функция is_tree() для определения является ли страница дочерней у заданной
 */
defined( 'ABSPATH' ) || exit;

$includes = array(
  '/includes/print_func.php',          // Функции для форматирования вывода данных
  '/includes/meta-tags-functions.php',
  '/includes/theme_class.php',

  // SHORTCODES
  '/shortcodes/srtcd-tmp.php',
);
foreach ($includes as $file){
  require_once get_template_directory() . $file;
}

/**
 * @var $args - Начальные параметры для темы
 */
$args = array(
  // Собирается webpack-ом (npm run build) из src/sass и src/index.js
  'styles' => array(
    array( 'handle' => 'styles', 'src' => 'css/styles.css?' . filemtime( get_template_directory() . '/css/styles.css' ), 'deps' => array() ),
  ),
  'scripts' => array(
    array( 'handle' => 'script', 'src' => 'js/scripts.js?' . filemtime( get_template_directory() . '/js/scripts.js' ), 'deps' => array() ),
  ),
  'nav_menus' => array(
    'header_menu' => __( 'Верхнее меню' ),
    'footer_menu' => __( 'Меню в подвале' ),
  ),
  'widgets' => array(
    array(
      'id'            => 'search_widget',
      'name'          => 'Поиск',
      'description'   => 'Перетащите сюда виджет поиска, чтобы добавить его в шапку.',
    ),
  ),
);
$theme = new Theme_Class( $args );

/**
 * Контакты компании (шапка, подвал, кнопки).
 * TODO: уточнить ссылку на Max (сейчас - ссылка по номеру телефона).
 */
function kanon_contacts() {
  return array(
    'phone'         => '8 999 515 55 58',
    'phone_link'    => 'tel:+79995155558',
    'email'         => 'kanonspb@list.ru',
    'address'       => 'Санкт-Петербург, ул. Восстания 13',
    'max'           => 'https://max.ru/u/79995155558',
    'telegram'      => 'https://t.me/+79995155558',
  );
}

/** Подключаем шрифты и иконки-картинки темы */
function kanon_img( $file ) {
  return esc_url( get_template_directory_uri() . '/img/' . $file );
}

/* Подключение скриптов в хуки */
//add_action( 'init', function(){
//  wp_register_script( 'slick', get_template_directory_uri() . '/js/assets/slick.min.js', array('jquery'), '', true );
//} );

/** Верхнее меню: класс и кнопка раскрытия для пунктов с подменю (их ждут стили и js/menu.js) */
add_filter( 'nav_menu_css_class', function( $classes, $item, $args ) {
  if ( 'header_menu' === $args->theme_location && in_array( 'menu-item-has-children', $classes, true ) ) {
    $classes[] = 'has-sub';
  }
  return $classes;
}, 10, 3 );

add_filter( 'walker_nav_menu_start_el', function( $output, $item, $depth, $args ) {
  if ( 'header_menu' === $args->theme_location && in_array( 'menu-item-has-children', (array) $item->classes, true ) && 0 === $depth ) {
    $output .= '<button type="button" class="sub-toggle" aria-expanded="false" aria-label="Открыть подменю"></button>';
  }
  return $output;
}, 10, 4 );

// Удаляет слово Архив из заголовка Рубрики
add_filter( 'get_the_archive_title', function( $title ){
  return preg_replace('~^[^:]+: ~', '', $title );
});


// Для того, чтобы вывести script.js как ES модуль - type="module"
add_filter('script_loader_tag', 'add_type_attribute' , 10, 3);
function add_type_attribute($tag, $handle, $src) {
  if ( 'script' !== $handle ) {
    return $tag;
  }

  $tag = '<script type="module" src="' . esc_url( $src ) . '"></script>';
  return $tag;
}
