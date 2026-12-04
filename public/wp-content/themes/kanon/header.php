<?php
/**
 * Шапка сайта
 *
 * @package WordPress
 * @subpackage Kanon
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

$c = kanon_contacts();
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
  <?php require 'templates/meta-properties.php' ?>
  <?php // require 'templates/favicons.php' ?>
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header">
  <div class="container">
    <div class="site-header__top">
      <a href="<?= esc_url( home_url( '/' ) ) ?>" class="site-brand" aria-label="КАНОН - юридическая компания">
        <span class="site-brand__mark"><img src="<?= kanon_img( 'logo.jpg' ) ?>" alt=""></span>
        <span class="site-brand__text">
          <span class="site-brand__name">КАНОН</span>
          <span class="site-brand__sub">юридическая компания</span>
        </span>
      </a>

      <div class="site-contacts">
        <a href="<?= esc_attr( $c['phone_link'] ) ?>" class="site-contacts__phone" rel="nofollow">
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6.6 10.8a15.1 15.1 0 0 0 6.6 6.6l2.2-2.2a1 1 0 0 1 1-.25 11.4 11.4 0 0 0 3.6.57 1 1 0 0 1 1 1V20a1 1 0 0 1-1 1A17 17 0 0 1 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.45.57 3.57a1 1 0 0 1-.25 1z"/></svg>
          <?= esc_html( $c['phone'] ) ?>
        </a>
        <a href="mailto:<?= esc_attr( $c['email'] ) ?>">
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 4H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2zm0 4-8 5-8-5V6l8 5 8-5z"/></svg>
          <?= esc_html( $c['email'] ) ?>
        </a>
      </div>

      <button type="button" class="nav-toggle" aria-expanded="false" aria-controls="site-nav" aria-label="Меню">
        <span></span><span></span><span></span>
      </button>
    </div>
  </div>

  <nav class="site-nav" id="site-nav" aria-label="Основное меню">
    <div class="container">
      <ul class="site-nav__list">
        <li><a href="/urist">Юристы</a></li>
        <li><a href="/advokat/">Адвокаты</a></li>
        <li><a href="/contacts/">Контакты</a></li>
      </ul>
      <div class="site-nav__contacts">
        <a href="<?= esc_attr( $c['phone_link'] ) ?>" rel="nofollow"><?= esc_html( $c['phone'] ) ?></a>
        <a href="mailto:<?= esc_attr( $c['email'] ) ?>"><?= esc_html( $c['email'] ) ?></a>
      </div>
    </div>
  </nav>
</header>
