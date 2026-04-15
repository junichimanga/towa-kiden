<?php
/**
 * index.php — WordPressのフォールバックテンプレート
 * 基本的にはfront-page.php等が優先されるため、このファイルが直接使われることは少ない
 */
get_header(); ?>

<div class="page-content">
  <div class="page-content__inner">
    <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
      <article>
        <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
        <?php the_excerpt(); ?>
      </article>
    <?php endwhile;
      the_posts_pagination();
    else : ?>
      <p>記事が見つかりませんでした。</p>
    <?php endif; ?>
  </div>
</div>

<?php get_footer(); ?>
