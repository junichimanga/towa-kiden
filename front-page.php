<?php get_header(); ?>

<!-- ===============================
     HERO — 空撮動画
================================ -->
<section class="hero">
  <div class="hero__video-wrap">
    <?php
    // 管理画面のカスタムフィールド（hero_video_url）に動画URLを入れる運用
    $video_url = get_theme_mod( 'hero_video_url', '' );
    if ( $video_url ) : ?>
      <video class="hero__video" autoplay muted loop playsinline>
        <source src="<?php echo esc_url( $video_url ); ?>" type="video/mp4">
      </video>
    <?php else : ?>
      <!-- 動画未設定時は背景画像にフォールバック -->
      <?php
      $front_page_id = (int) get_option( 'page_on_front' );
      if ( $front_page_id && has_post_thumbnail( $front_page_id ) ) :
          echo get_the_post_thumbnail( $front_page_id, 'full', [ 'class' => 'hero__fallback-img', 'alt' => '' ] );
      endif;
      ?>
    <?php endif; ?>
    <div class="hero__overlay"></div>
  </div>

  <div class="hero__content">
    <p class="hero__catch">確かな技術で、<br>社会インフラを支える。</p>
    <p class="hero__sub">東和機電工業株式会社</p>
    <a href="<?php echo esc_url( home_url( '/recruit/' ) ); ?>" class="hero__recruit-btn">採用情報を見る</a>
  </div>

  <!-- トンネルフレーム SVG（動画の上に重ねてコンクリート壁＋アーチ枠を描く） -->
  <svg class="hero__tunnel-frame" viewBox="0 0 1440 900" preserveAspectRatio="xMidYMid slice"
       aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg">
    <defs>
      <!-- アーチ開口部を「くり抜き」マスク -->
      <mask id="tunnel-wall-mask">
        <rect width="1440" height="900" fill="white"/>
        <!-- アーチ形の穴（cubic bezier でなだらかな半円アーチ） -->
        <path d="M 210,920 L 210,400 C 210,70 1230,70 1230,400 L 1230,920 Z" fill="black"/>
      </mask>
      <!-- コンクリートグリッドパターン -->
      <pattern id="concrete-grid" width="120" height="120" patternUnits="userSpaceOnUse">
        <rect width="120" height="120" fill="#111"/>
        <line x1="0" y1="0" x2="120" y2="0"   stroke="rgba(255,255,255,0.04)" stroke-width="1"/>
        <line x1="0" y1="0" x2="0"   y2="120" stroke="rgba(255,255,255,0.03)" stroke-width="1"/>
      </pattern>
    </defs>

    <!-- コンクリート壁（アーチ以外の部分） -->
    <rect width="1440" height="900" fill="url(#concrete-grid)" mask="url(#tunnel-wall-mask)"/>

    <!-- 壁の内側に暗さのグラデーション（奥行き感） -->
    <rect width="1440" height="900" fill="rgba(0,0,0,0.45)" mask="url(#tunnel-wall-mask)"/>

    <!-- アーチの枠線（ゴールド） -->
    <path d="M 210,920 L 210,400 C 210,70 1230,70 1230,400 L 1230,920"
          fill="none" stroke="rgba(200,168,75,0.55)" stroke-width="3"/>
    <!-- アーチの内側グロー -->
    <path d="M 210,920 L 210,400 C 210,70 1230,70 1230,400 L 1230,920"
          fill="none" stroke="rgba(200,168,75,0.12)" stroke-width="28"/>
    <!-- アーチ頂点付近の明かり（トンネル照明イメージ） -->
    <ellipse cx="720" cy="120" rx="180" ry="60"
             fill="rgba(212,148,74,0.07)" filter="url(#glow-filter)"/>

    <!-- グロー用フィルター -->
    <defs>
      <filter id="glow-filter" x="-50%" y="-50%" width="200%" height="200%">
        <feGaussianBlur stdDeviation="20" result="blur"/>
        <feMerge><feMergeNode in="blur"/><feMergeNode in="SourceGraphic"/></feMerge>
      </filter>
    </defs>
  </svg>

  <div class="hero__scroll" aria-hidden="true">
    <span>SCROLL</span>
    <span class="hero__scroll-line"></span>
  </div>
</section>

<!-- ===============================
     経営理念 セクション
================================ -->
<section class="section section--philosophy">
  <div class="section__inner">
    <div class="section__header">
      <span class="section__label">PHILOSOPHY</span>
      <h2 class="section__title">経営理念</h2>
    </div>

    <div class="philosophy-diagram">
      <!-- QCD＋αの図解：3つの円が重なるイメージ -->
      <div class="philosophy-diagram__circles">
        <div class="philosophy-circle philosophy-circle--q">
          <span class="philosophy-circle__letter">Q</span>
          <span class="philosophy-circle__label">Quality<br>品質</span>
        </div>
        <div class="philosophy-circle philosophy-circle--c">
          <span class="philosophy-circle__letter">C</span>
          <span class="philosophy-circle__label">Cost<br>コスト</span>
        </div>
        <div class="philosophy-circle philosophy-circle--d">
          <span class="philosophy-circle__letter">D</span>
          <span class="philosophy-circle__label">Delivery<br>納期</span>
        </div>
      </div>
      <div class="philosophy-diagram__text">
        <!-- TODO: 社長と共同作成後にテキストを入れる -->
        <p>品質・コスト・納期、三つの軸を高次元で両立させることが私たちの使命です。</p>
      </div>
    </div>

    <div class="section__more">
      <a href="<?php echo esc_url( home_url( '/company/' ) ); ?>" class="btn btn--outline">会社概要を見る</a>
    </div>
  </div>
</section>

<!-- ===============================
     製品・技術 スライドショー
================================ -->
<section class="section section--products">
  <div class="section__inner">
    <div class="section__header">
      <span class="section__label">PRODUCTS &amp; TECHNOLOGY</span>
      <h2 class="section__title">製品・技術</h2>
    </div>

    <div class="product-slider" id="product-slider" aria-label="製品スライドショー">
      <div class="product-slider__track" id="product-slider-track">
        <?php
        $products = new WP_Query( [
            'post_type'      => 'product',
            'posts_per_page' => 6,
            'orderby'        => 'menu_order',
            'order'          => 'ASC',
        ] );
        if ( $products->have_posts() ) :
            while ( $products->have_posts() ) : $products->the_post(); ?>
              <a href="<?php the_permalink(); ?>" class="product-slider__item">
                <?php if ( has_post_thumbnail() ) : ?>
                  <div class="product-slider__img"><?php the_post_thumbnail( 'medium_large', [ 'alt' => '' ] ); ?></div>
                <?php endif; ?>
                <div class="product-slider__caption">
                  <span class="product-slider__type">製品</span>
                  <h3 class="product-slider__title"><?php the_title(); ?></h3>
                </div>
              </a>
            <?php endwhile;
            wp_reset_postdata();
        endif;
        ?>
      </div>

      <button class="product-slider__prev" aria-label="前へ">&#8592;</button>
      <button class="product-slider__next" aria-label="次へ">&#8594;</button>

      <div class="product-slider__dots" id="product-slider-dots"></div>
    </div>

    <div class="section__more">
      <a href="<?php echo esc_url( home_url( '/products/' ) ); ?>" class="btn btn--outline">製品・技術一覧を見る</a>
    </div>
  </div>
</section>

<!-- ===============================
     実績 セクション
================================ -->
<section class="section section--achievements section--dark">
  <div class="section__inner">
    <div class="section__header">
      <span class="section__label">ACHIEVEMENTS</span>
      <h2 class="section__title">実績紹介</h2>
      <p class="section__desc">全国各地のトンネル・インフラ工事に納品実績があります。</p>
    </div>

    <div class="achievements-map__placeholder" aria-label="日本地図 納品実績マップ">
      <!-- TODO: SVG日本地図 or Leaflet.js -->
      <p>日本地図（納品実績プロット）</p>
    </div>

    <div class="section__more">
      <a href="<?php echo esc_url( home_url( '/achievements/' ) ); ?>" class="btn btn--white">実績一覧を見る</a>
    </div>
  </div>
</section>

<!-- ===============================
     採用情報 セクション
================================ -->
<section class="section section--recruit">
  <div class="section__inner recruit-top-block">

    <div class="recruit-top-block__img">
      <?php
      // staffのアイキャッチ or 固定画像
      $recruit_img = get_theme_mod( 'recruit_top_image', '' );
      if ( $recruit_img ) :
          echo '<img src="' . esc_url( $recruit_img ) . '" alt="東和機電工業のものづくり">';
      endif;
      ?>
    </div>

    <div class="recruit-top-block__body">
      <span class="section__label">RECRUIT</span>
      <h2 class="section__title" style="text-align:left;">東和機電工業の<br>ものづくり</h2>
      <ul class="recruit-top-block__list">
        <li>仕事の流れ</li>
        <li>特徴・強み</li>
        <li>インタビュー</li>
      </ul>
      <a href="<?php echo esc_url( home_url( '/recruit/' ) ); ?>" class="btn btn--primary">採用情報を見る</a>
    </div>

  </div>
</section>

<!-- ===============================
     お問い合わせ
================================ -->
<section class="section section--contact section--dark">
  <div class="section__inner" style="text-align:center;">
    <span class="section__label">CONTACT</span>
    <h2 class="section__title">お問い合わせ</h2>
    <p class="section__desc" style="margin-bottom:32px;">製品・技術に関するご質問、採用に関するお問い合わせはこちら</p>
    <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn btn--white">お問い合わせはこちら</a>
  </div>
</section>

<?php get_footer(); ?>
