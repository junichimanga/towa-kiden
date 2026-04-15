<?php
/**
 * 製品・技術一覧（archive-product.php）
 * /products/ へのアクセスで表示。製品グリッド＋技術グリッドを1ページに統合。
 */
get_header(); ?>

<div class="page-hero">
  <div class="page-hero__inner">
    <h1 class="page-hero__title">製品・技術</h1>
    <nav class="breadcrumb" aria-label="パンくずリスト">
      <ol class="breadcrumb__list">
        <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">HOME</a></li>
        <li aria-current="page">製品・技術</li>
      </ol>
    </nav>
  </div>
</div>

<div class="page-content">
  <div class="page-content__inner">

    <!-- ===== 製品一覧 ===== -->
    <section class="products-section" id="products">
      <div class="section__header">
        <span class="section__label">PRODUCTS</span>
        <h2 class="section__title">製品</h2>
      </div>

      <div class="archive-grid">
        <?php
        $products = new WP_Query( [
            'post_type'      => 'product',
            'posts_per_page' => -1,
            'orderby'        => 'menu_order',
            'order'          => 'ASC',
        ] );
        if ( $products->have_posts() ) :
            while ( $products->have_posts() ) : $products->the_post(); ?>
              <a href="<?php the_permalink(); ?>" class="product-card">
                <?php if ( has_post_thumbnail() ) : ?>
                  <div class="product-card__img"><?php the_post_thumbnail( 'medium_large', [ 'alt' => '' ] ); ?></div>
                <?php endif; ?>
                <div class="product-card__body">
                  <h3 class="product-card__title"><?php the_title(); ?></h3>
                  <p class="product-card__excerpt"><?php echo wp_trim_words( get_the_excerpt(), 40 ); ?></p>
                  <span class="product-card__more">詳しく見る &rarr;</span>
                </div>
              </a>
            <?php endwhile;
            wp_reset_postdata();
        else : ?>
          <p class="placeholder-note">製品を登録してください（管理画面 → 製品 → 新規追加）</p>
        <?php endif; ?>
      </div>
    </section>

    <!-- ===== 技術一覧 ===== -->
    <section class="products-section products-section--technology" id="technologies">
      <div class="section__header">
        <span class="section__label">TECHNOLOGY</span>
        <h2 class="section__title">技術</h2>
      </div>

      <div class="archive-grid">
        <?php
        $technologies = new WP_Query( [
            'post_type'      => 'technology',
            'posts_per_page' => -1,
            'orderby'        => 'menu_order',
            'order'          => 'ASC',
        ] );
        if ( $technologies->have_posts() ) :
            while ( $technologies->have_posts() ) : $technologies->the_post(); ?>
              <a href="<?php the_permalink(); ?>" class="product-card">
                <?php if ( has_post_thumbnail() ) : ?>
                  <div class="product-card__img"><?php the_post_thumbnail( 'medium_large', [ 'alt' => '' ] ); ?></div>
                <?php endif; ?>
                <div class="product-card__body">
                  <h3 class="product-card__title"><?php the_title(); ?></h3>
                  <p class="product-card__excerpt"><?php echo wp_trim_words( get_the_excerpt(), 40 ); ?></p>
                  <span class="product-card__more">詳しく見る &rarr;</span>
                </div>
              </a>
            <?php endwhile;
            wp_reset_postdata();
        else : ?>
          <p class="placeholder-note">技術を登録してください（管理画面 → 技術 → 新規追加）</p>
        <?php endif; ?>
      </div>
    </section>

  </div>
</div>

<?php get_footer(); ?>
