<?php
/** Fallback template. The home page uses front-page.php. */
get_header();
?>
<main style="position:relative;z-index:2;max-width:820px;margin:0 auto;padding:120px 20px 60px">
<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
  <article class="panel" style="margin-bottom:24px">
    <h1 style="font-size:32px;max-width:none"><?php the_title(); ?></h1>
    <?php the_content(); ?>
  </article>
<?php endwhile; endif; ?>
</main>
<?php get_footer(); ?>
