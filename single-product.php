<?php
/**
 * 製品詳細（single-product.php）
 * 技術詳細は single-technology.php として別途作成
 */
get_header();

$is_technology = ( get_post_type() === 'technology' );
$archive_url   = $is_technology ? home_url( '/technologies/' ) : home_url( '/products/' );
$archive_label = $is_technology ? '技術' : '製品';
?>

<div class="page-hero">
  <div class="page-hero__inner">
    <h1 class="page-hero__title"><?php the_title(); ?></h1>
    <nav class="breadcrumb" aria-label="パンくずリスト">
      <ol class="breadcrumb__list">
        <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">HOME</a></li>
        <li><a href="<?php echo esc_url( $archive_url ); ?>"><?php echo esc_html( $archive_label ); ?></a></li>
        <li aria-current="page"><?php the_title(); ?></li>
      </ol>
    </nav>
  </div>
</div>

<div class="page-content">
  <div class="page-content__inner">
    <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>

      <article class="single-product">
        <?php if ( has_post_thumbnail() ) : ?>
          <div class="single-product__thumbnail">
            <?php the_post_thumbnail( 'large', [ 'alt' => get_the_title() ] ); ?>
          </div>
        <?php endif; ?>

        <div class="single-product__body">
          <h1 class="single-product__title"><?php the_title(); ?></h1>
          <div class="single-product__content">
            <?php the_content(); ?>
          </div>

          <!-- 関連製品・技術 -->
          <div class="single-product__related">
            <h2>関連する<?php echo esc_html( $archive_label ); ?></h2>
            <?php
            $related = new WP_Query( [
                'post_type'      => get_post_type(),
                'posts_per_page' => 3,
                'post__not_in'   => [ get_the_ID() ],
                'orderby'        => 'rand',
            ] );
            if ( $related->have_posts() ) : ?>
              <div class="related-grid">
                <?php while ( $related->have_posts() ) : $related->the_post(); ?>
                  <a href="<?php the_permalink(); ?>" class="product-card product-card--small">
                    <?php if ( has_post_thumbnail() ) : ?>
                      <div class="product-card__img"><?php the_post_thumbnail( 'thumbnail', [ 'alt' => '' ] ); ?></div>
                    <?php endif; ?>
                    <div class="product-card__body">
                      <h3 class="product-card__title"><?php the_title(); ?></h3>
                    </div>
                  </a>
                <?php endwhile; wp_reset_postdata(); ?>
              </div>
            <?php endif; ?>
          </div>

          <div class="single-product__back">
            <a href="<?php echo esc_url( $archive_url ); ?>" class="btn btn--outline">&larr; <?php echo esc_html( $archive_label ); ?>一覧に戻る</a>
          </div>
        </div>
      </article>

    <?php endwhile; endif; ?>
  </div>
</div>

<?php get_footer(); ?>
