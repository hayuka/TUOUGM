<?php get_header();?>

<main id="swup" class="main_wrap transition-fade">

<?php if (have_posts()) : ?>
<?php while (have_posts()) : the_post(); ?>

<?php
$press_article_parent_id = wp_get_post_parent_id( get_the_ID() );
$press_article_parent = $press_article_parent_id ? get_post( $press_article_parent_id ) : null;
$is_press_article = $press_article_parent && 'press' === $press_article_parent->post_name;
?>
<?php if ( $is_press_article ) : ?>
<article class="press-article">
<h1 class="press-article__title"><?php echo esc_html( get_the_title() ); ?></h1>
<?php endif; ?>
<?php the_content(); ?>
<?php if ( $is_press_article ) : ?>
</article>
<?php endif; ?>
<?php endwhile; ?>
<?php endif; ?>
<?php wp_reset_postdata(); wp_reset_query(); ?>

</main>

<?php get_footer();?>
