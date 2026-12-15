<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#fff5fa">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<canvas id="bg" aria-hidden="true"></canvas>
<div class="shade"></div>

<header>
  <a class="brand" href="#top"><?php echo esc_html( neurocare_opt( 'doctor_name' ) ); ?></a>
  <nav>
    <a href="#who">Who we are</a>
    <a href="#care">Our care</a>
    <a href="#why">Why choose us</a>
    <a href="#testimonials">Testimonials</a>
    <a href="#appointment">Book a visit</a>
  </nav>
</header>
