<?php
/**
 * Template Name: 実績紹介
 */
get_header(); ?>

<div class="page-hero">
  <div class="page-hero__inner">
    <h1 class="page-hero__title">実績紹介</h1>
    <nav class="breadcrumb" aria-label="パンくずリスト">
      <ol class="breadcrumb__list">
        <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">HOME</a></li>
        <li aria-current="page">実績紹介</li>
      </ol>
    </nav>
  </div>
</div>

<div class="page-content">
  <div class="page-content__inner">

    <!-- ===== 日本地図 ===== -->
    <section class="achievements-section">
      <h2 class="achievements-section__title">全国の納品実績</h2>
      <p class="achievements-section__desc">主なエリアが伝わるように、全国の納品実績をマップで表示します。</p>

      <div class="japan-map-wrap">
        <div class="japan-map" id="japan-map" aria-label="日本地図 納品実績マップ">
          <!--
            実装方針（要確定）：
            A) SVGベースの静的日本地図＋CSSで九州エリアをハイライト
            B) Leaflet.js（OpenStreetMap）でカスタムピン
            → まずはSVG静的案でプロトタイプ作成予定
          -->
          <div class="japan-map__placeholder">
            <p>日本地図マップ（納品実績プロット）<br>
            <small>※ SVGまたはLeaflet.jsで実装予定</small></p>
          </div>
        </div>
      </div>
    </section>

    <!-- ===== 九州新幹線の実績 ===== -->
    <section class="achievements-section achievements-section--featured">
      <h2 class="achievements-section__title">九州新幹線の実績</h2>
      <p class="achievements-section__desc">九州新幹線の整備に携わった主要な実績をまとめています。</p>

      <div class="featured-achievements">
        <?php
        $kyushu = new WP_Query( [
            'post_type'      => 'achievement',
            'posts_per_page' => -1,
            'tax_query'      => [
                [
                    'taxonomy' => 'achievement_area',
                    'field'    => 'slug',
                    'terms'    => 'kyushu', // 管理画面で「九州」エリアを slug: kyushu で登録
                ],
            ],
            'orderby'        => 'menu_order',
            'order'          => 'ASC',
        ] );

        if ( $kyushu->have_posts() ) :
            while ( $kyushu->have_posts() ) : $kyushu->the_post(); ?>
              <div class="achievement-featured-card">
                <?php if ( has_post_thumbnail() ) : ?>
                  <div class="achievement-featured-card__img"><?php the_post_thumbnail( 'medium_large', [ 'alt' => '' ] ); ?></div>
                <?php endif; ?>
                <div class="achievement-featured-card__body">
                  <h3 class="achievement-featured-card__title"><?php the_title(); ?></h3>
                  <div class="achievement-featured-card__content"><?php the_excerpt(); ?></div>
                </div>
              </div>
            <?php endwhile;
            wp_reset_postdata();
        else :
            // ダミーデータ（CPT未登録時の表示）
            $kyushu_data = [
                [ 'name' => '鹿児島トンネル（1063m）', 'area' => '鹿児島県' ],
                [ 'name' => '宇宙トンネル（1421m）他', 'area' => '宮崎県' ],
                [ 'name' => '天草トンネル（1085m）',   'area' => '熊本県' ],
                [ 'name' => '国見4号トンネル（566m）他', 'area' => '長崎県' ],
                [ 'name' => '一ツ葉トンネル（931m）他', 'area' => '大分県' ],
                [ 'name' => '本城トンネル（1236m）他', 'area' => '福岡県' ],
                [ 'name' => '和田トンネル（4工区）他',  'area' => 'その他' ],
            ];
            echo '<div class="achievements-placeholder-list">';
            echo '<table class="achievements-table"><thead><tr><th>案件名</th><th>エリア</th></tr></thead><tbody>';
            foreach ( $kyushu_data as $d ) {
                echo '<tr><td>' . esc_html( $d['name'] ) . '</td><td>' . esc_html( $d['area'] ) . '</td></tr>';
            }
            echo '</tbody></table>';
            echo '<p class="placeholder-note" style="margin-top:16px;">実績CPTに九州エリアのデータを登録してください</p>';
            echo '</div>';
        endif;
        ?>
      </div>

      <!-- 現地写真（要検討：実際の写真が入ったら差し替え） -->
      <div class="achievements-photos">
        <p class="achievements-photos__label">現地写真（トンネル）</p>
        <div class="achievements-photos__grid">
          <!-- TODO: 実際の写真に差し替え -->
          <div class="achievements-photos__placeholder">写真①</div>
          <div class="achievements-photos__placeholder">写真②</div>
          <div class="achievements-photos__placeholder">写真③</div>
        </div>
      </div>
    </section>

    <!-- ===== 取引先ロゴ スライダー ===== -->
    <section class="achievements-section">
      <h2 class="achievements-section__title">主な取引先</h2>
      <div class="client-slider" id="client-slider">
        <?php
        $clients = new WP_Query( [
            'post_type'      => 'client',
            'posts_per_page' => -1,
            'orderby'        => 'menu_order',
            'order'          => 'ASC',
        ] );
        if ( $clients->have_posts() ) :
            while ( $clients->have_posts() ) : $clients->the_post(); ?>
              <div class="client-slider__item">
                <?php if ( has_post_thumbnail() ) : the_post_thumbnail( 'medium', [ 'alt' => get_the_title() ] ); endif; ?>
              </div>
            <?php endwhile;
            wp_reset_postdata();
        endif;
        ?>
      </div>
    </section>

    <!-- ===== 実績一覧テーブル ===== -->
    <section class="achievements-section">
      <h2 class="achievements-section__title">実績一覧</h2>
      <div class="achievements-table-wrap">
        <table class="achievements-table">
          <thead>
            <tr>
              <th>案件名</th>
              <th>エリア</th>
              <th>概要</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $all = new WP_Query( [
                'post_type'      => 'achievement',
                'posts_per_page' => -1,
                'orderby'        => 'menu_order',
                'order'          => 'ASC',
            ] );
            if ( $all->have_posts() ) :
                while ( $all->have_posts() ) : $all->the_post();
                    $areas = get_the_terms( get_the_ID(), 'achievement_area' );
                    $area_names = $areas ? implode( '・', wp_list_pluck( $areas, 'name' ) ) : '—';
                    ?>
                    <tr>
                      <td><?php the_title(); ?></td>
                      <td><?php echo esc_html( $area_names ); ?></td>
                      <td><?php echo wp_trim_words( get_the_excerpt(), 25 ); ?></td>
                    </tr>
                <?php endwhile;
                wp_reset_postdata();
            else : ?>
              <tr><td colspan="3" style="text-align:center; padding:32px; color:#666;">実績データを登録してください</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </section>

  </div>
</div>

<?php get_footer(); ?>
