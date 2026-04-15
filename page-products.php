<?php
/**
 * Template Name: 製品・技術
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

    <!-- ===== 製品一覧（グリッド・写真メイン） ===== -->
    <section class="pt-section" id="products">
      <div class="pt-section__header">
        <span class="section__label">PRODUCTS</span>
        <h2 class="pt-section__title">製品</h2>
        <p class="pt-section__desc">製品写真をキャプションで補足。各製品の詳細ページへ遷移できます。</p>
      </div>

      <div class="products-grid">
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
                  <p class="product-card__excerpt"><?php echo wp_trim_words( get_the_excerpt(), 30 ); ?></p>
                  <span class="product-card__more">詳しく見る &rarr;</span>
                </div>
              </a>
            <?php endwhile;
            wp_reset_postdata();
        else : ?>
          <p class="placeholder-note">製品を追加してください（管理画面 → 製品 → 製品を追加）</p>
        <?php endif; ?>
      </div>
    </section>

    <hr class="pt-divider">

    <!-- ===== 技術紹介（リスト形式・バイブレーター詳細付き） ===== -->
    <section class="pt-section" id="technologies">
      <div class="pt-section__header">
        <span class="section__label">TECHNOLOGY</span>
        <h2 class="pt-section__title">技術紹介</h2>
        <p class="pt-section__desc">7種の技術をご紹介します。各技術の詳細ページへ遷移できます。</p>
      </div>

      <div class="tech-list">
        <?php
        $technologies = new WP_Query( [
            'post_type'      => 'technology',
            'posts_per_page' => -1,
            'orderby'        => 'menu_order',
            'order'          => 'ASC',
        ] );
        if ( $technologies->have_posts() ) :
            while ( $technologies->have_posts() ) : $technologies->the_post(); ?>
              <a href="<?php the_permalink(); ?>" class="tech-card">
                <?php if ( has_post_thumbnail() ) : ?>
                  <div class="tech-card__img"><?php the_post_thumbnail( 'medium', [ 'alt' => '' ] ); ?></div>
                <?php endif; ?>
                <div class="tech-card__body">
                  <h3 class="tech-card__title"><?php the_title(); ?></h3>
                  <p class="tech-card__excerpt"><?php echo wp_trim_words( get_the_excerpt(), 40 ); ?></p>
                  <span class="tech-card__more">詳しく見る &rarr;</span>
                </div>
              </a>
            <?php endwhile;
            wp_reset_postdata();
        else :
            // CPT未登録の場合は固定リストを表示（ダミー）
            $tech_items = [
                '引抜バイブレーター',
                '伸縮バイブレーター（高周波・油圧式）',
                '配管切換装置（ローターバルブ）',
                '余浄水排出妻板（バイブレーター挿入孔付）',
                'ラップ側押上防止装置',
                'ケレン装置',
                '自動スライド式剥離剤塗布装置',
            ];
            echo '<ul class="tech-placeholder-list">';
            foreach ( $tech_items as $item ) {
                echo '<li>' . esc_html( $item ) . '</li>';
            }
            echo '</ul>';
            echo '<p class="placeholder-note" style="margin-top:16px;">技術を追加してください（管理画面 → 技術 → 技術を追加）</p>';
        endif;
        ?>
      </div>
    </section>

    <!-- ===== お問い合わせへの誘導 ===== -->
    <div class="pt-contact-cta">
      <p>製品・技術に関するお問い合わせはこちら</p>
      <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn btn--primary">お問い合わせ</a>
    </div>

  </div>
</div>

<?php get_footer(); ?>
