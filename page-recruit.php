<?php
/**
 * Template Name: 採用情報
 */
get_header(); ?>

<div class="page-hero page-hero--recruit">
  <div class="page-hero__inner">
    <h1 class="page-hero__title">採用情報</h1>
    <p class="page-hero__catch">あなたの力で、社会を支えるインフラをつくろう。</p>
    <nav class="breadcrumb" aria-label="パンくずリスト">
      <ol class="breadcrumb__list">
        <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">HOME</a></li>
        <li aria-current="page">採用情報</li>
      </ol>
    </nav>
  </div>
</div>

<div class="page-content">
  <div class="page-content__inner">

    <!-- ===== MVV（ミッション・ビジョン・バリュー） ===== -->
    <section class="recruit-section">
      <div class="mvv">
        <div class="mvv__item">
          <span class="mvv__label">Mission</span>
          <h2 class="mvv__title">存在意義</h2>
          <!-- TODO: 大岩さん素案→社長確認後に差し替え -->
          <p class="mvv__desc placeholder-note" style="font-size:.85rem;">ミッション（存在意義）を入れる</p>
        </div>
        <div class="mvv__item">
          <span class="mvv__label">Vision</span>
          <h2 class="mvv__title">未来像</h2>
          <p class="mvv__desc placeholder-note" style="font-size:.85rem;">ビジョン（未来像）を入れる</p>
        </div>
        <div class="mvv__item">
          <span class="mvv__label">Value</span>
          <h2 class="mvv__title">価値観</h2>
          <p class="mvv__desc placeholder-note" style="font-size:.85rem;">バリュー（価値観）を入れる</p>
        </div>
      </div>
    </section>

    <!-- ===== 東和機電工業のものづくり ===== -->
    <section class="recruit-section">
      <div class="section__header" style="text-align:left;">
        <span class="section__label">OUR WORK</span>
        <h2 class="section__title">東和機電工業のものづくり</h2>
        <p class="section__desc">高校生でもわかるように、噛み砕いて仕事を伝えます。</p>
      </div>

      <!-- 仕事の流れ -->
      <div class="work-flow">
        <h3 class="work-flow__title">仕事の流れ</h3>
        <ol class="work-flow__list">
          <li class="work-flow__item">
            <span class="work-flow__num">01</span>
            <div>
              <strong>受注・設計</strong>
              <p><!-- TODO --></p>
            </div>
          </li>
          <li class="work-flow__item">
            <span class="work-flow__num">02</span>
            <div>
              <strong>製作・加工</strong>
              <p><!-- TODO --></p>
            </div>
          </li>
          <li class="work-flow__item">
            <span class="work-flow__num">03</span>
            <div>
              <strong>納品・工事</strong>
              <p><!-- TODO --></p>
            </div>
          </li>
          <li class="work-flow__item">
            <span class="work-flow__num">04</span>
            <div>
              <strong>アフターサポート</strong>
              <p><!-- TODO --></p>
            </div>
          </li>
        </ol>
      </div>
    </section>

    <!-- ===== スタッフインタビュー ===== -->
    <section class="recruit-section">
      <div class="section__header" style="text-align:left;">
        <span class="section__label">STAFF INTERVIEW</span>
        <h2 class="section__title">スタッフインタビュー</h2>
      </div>

      <div class="staff-grid">
        <?php
        $staffs = new WP_Query( [
            'post_type'      => 'staff',
            'posts_per_page' => -1,
            'orderby'        => 'menu_order',
            'order'          => 'ASC',
        ] );
        if ( $staffs->have_posts() ) :
            while ( $staffs->have_posts() ) : $staffs->the_post();
                $dept      = get_post_meta( get_the_ID(), 'department', true );
                $video_url = get_post_meta( get_the_ID(), 'video_url', true );
                ?>
                <div class="staff-card staff-card--full">
                  <?php if ( has_post_thumbnail() ) : ?>
                    <div class="staff-card__img"><?php the_post_thumbnail( 'medium_large', [ 'alt' => '' ] ); ?></div>
                  <?php endif; ?>
                  <div class="staff-card__body">
                    <?php if ( $dept ) : ?>
                      <span class="staff-card__dept"><?php echo esc_html( $dept ); ?></span>
                    <?php endif; ?>
                    <h3 class="staff-card__name"><?php the_title(); ?></h3>
                    <div class="staff-card__content"><?php the_content(); ?></div>
                    <?php if ( $video_url ) : ?>
                      <div class="staff-card__video-wrap">
                        <a href="<?php echo esc_url( $video_url ); ?>" class="btn btn--outline btn--video" target="_blank" rel="noopener">
                          動画インタビューを見る &#9654;
                        </a>
                      </div>
                    <?php endif; ?>
                  </div>
                </div>
            <?php endwhile;
            wp_reset_postdata();
        else : ?>
          <p class="placeholder-note">スタッフを追加してください（管理画面 → スタッフ → スタッフを追加）</p>
        <?php endif; ?>
      </div>
    </section>

    <!-- ===== 募集要項 + Air work リンク ===== -->
    <section class="recruit-section">
      <h2 class="recruit-section__title">募集要項</h2>
      <table class="recruit-table">
        <tbody>
          <tr><th>募集職種</th><td><!-- TODO --></td></tr>
          <tr><th>雇用形態</th><td>正社員（高校新卒歓迎）</td></tr>
          <tr><th>給与</th><td><!-- TODO --></td></tr>
          <tr><th>勤務地</th><td>岐阜県<!-- TODO: 住所 --></td></tr>
          <tr><th>勤務時間</th><td><!-- TODO --></td></tr>
          <tr><th>休日・休暇</th><td><!-- TODO --></td></tr>
          <tr><th>福利厚生</th><td><!-- TODO --></td></tr>
          <tr><th>選考フロー</th><td><!-- TODO --></td></tr>
        </tbody>
      </table>

      <!-- Air work 採用管理へのリンク -->
      <div class="airwork-link">
        <p>詳細な募集情報・エントリーはAir workからご確認ください。</p>
        <a href="<?php echo esc_url( get_theme_mod( 'airwork_url', '#' ) ); ?>" class="btn btn--primary btn--large" target="_blank" rel="noopener">
          募集情報はこちら（Air work）
        </a>
      </div>
    </section>

    <!-- ===== 職場見学・お問い合わせ ===== -->
    <section class="recruit-section recruit-section--visit">
      <h2 class="recruit-section__title">職場見学</h2>
      <p>実際の工場・職場をご覧になりたい方は、お気軽にお問い合わせください。</p>
      <a href="<?php echo esc_url( home_url( '/contact/?type=visit' ) ); ?>" class="btn btn--outline">職場見学のお問い合わせ</a>
    </section>

    <!-- ===== SNS リンク ===== -->
    <?php
    $instagram = get_theme_mod( 'recruit_instagram_url', '' );
    $twitter   = get_theme_mod( 'recruit_twitter_url', '' );
    if ( $instagram || $twitter ) : ?>
      <section class="recruit-section recruit-section--sns">
        <h2 class="recruit-section__title">SNS</h2>
        <div class="sns-links">
          <?php if ( $instagram ) : ?>
            <a href="<?php echo esc_url( $instagram ); ?>" class="sns-link sns-link--instagram" target="_blank" rel="noopener">
              Instagram
            </a>
          <?php endif; ?>
          <?php if ( $twitter ) : ?>
            <a href="<?php echo esc_url( $twitter ); ?>" class="sns-link sns-link--twitter" target="_blank" rel="noopener">
              X (Twitter)
            </a>
          <?php endif; ?>
        </div>
      </section>
    <?php endif; ?>

  </div>
</div>

<?php get_footer(); ?>
