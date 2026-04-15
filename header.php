<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- トンネルローダー（D案：パースライン収束型） -->
<div id="tunnel-loader" aria-hidden="true">

  <svg class="tl-svg" viewBox="0 0 1920 1080" preserveAspectRatio="xMidYMid slice"
       xmlns="http://www.w3.org/2000/svg">
    <defs>
      <radialGradient id="tl-radial" cx="50%" cy="30%" r="50%">
        <stop offset="0%"   stop-color="#fffde0" stop-opacity="1"/>
        <stop offset="35%"  stop-color="#d4944a" stop-opacity="0.65"/>
        <stop offset="100%" stop-color="#c8a84b" stop-opacity="0"/>
      </radialGradient>
      <filter id="tl-softblur" x="-60%" y="-60%" width="220%" height="220%">
        <feGaussianBlur stdDeviation="22"/>
      </filter>
      <filter id="tl-lineglow" x="-20%" y="-20%" width="140%" height="140%">
        <feGaussianBlur stdDeviation="3" result="b"/>
        <feMerge><feMergeNode in="b"/><feMergeNode in="SourceGraphic"/></feMerge>
      </filter>
    </defs>

    <!-- ── パース放射線（消失点 960,320 から全方向へ） ── -->
    <line class="tl-ray" x1="960" y1="320" x2="0"    y2="0"    style="animation-delay:.00s"/>
    <line class="tl-ray" x1="960" y1="320" x2="480"  y2="0"    style="animation-delay:.04s"/>
    <line class="tl-ray" x1="960" y1="320" x2="960"  y2="0"    style="animation-delay:.08s"/>
    <line class="tl-ray" x1="960" y1="320" x2="1440" y2="0"    style="animation-delay:.05s"/>
    <line class="tl-ray" x1="960" y1="320" x2="1920" y2="0"    style="animation-delay:.02s"/>
    <line class="tl-ray" x1="960" y1="320" x2="1920" y2="270"  style="animation-delay:.11s"/>
    <line class="tl-ray" x1="960" y1="320" x2="1920" y2="540"  style="animation-delay:.09s"/>
    <line class="tl-ray" x1="960" y1="320" x2="1920" y2="810"  style="animation-delay:.13s"/>
    <line class="tl-ray" x1="960" y1="320" x2="1920" y2="1080" style="animation-delay:.17s"/>
    <line class="tl-ray" x1="960" y1="320" x2="1440" y2="1080" style="animation-delay:.15s"/>
    <line class="tl-ray" x1="960" y1="320" x2="960"  y2="1080" style="animation-delay:.19s"/>
    <line class="tl-ray" x1="960" y1="320" x2="480"  y2="1080" style="animation-delay:.17s"/>
    <line class="tl-ray" x1="960" y1="320" x2="0"    y2="1080" style="animation-delay:.15s"/>
    <line class="tl-ray" x1="960" y1="320" x2="0"    y2="810"  style="animation-delay:.13s"/>
    <line class="tl-ray" x1="960" y1="320" x2="0"    y2="540"  style="animation-delay:.09s"/>
    <line class="tl-ray" x1="960" y1="320" x2="0"    y2="270"  style="animation-delay:.07s"/>

    <!-- ── トンネルアーチ（奥=小 → 手前=大 の順に描画） ── -->
    <path class="tl-arch" pathLength="1"
          d="M 860,1200 L 860,360 C 860,295 1060,295 1060,360 L 1060,1200"
          stroke="rgba(200,168,75,0.10)" stroke-width="1"   style="animation-delay:.30s"/>
    <path class="tl-arch" pathLength="1"
          d="M 720,1200 L 720,400 C 720,225 1200,225 1200,400 L 1200,1200"
          stroke="rgba(200,168,75,0.16)" stroke-width="1"   style="animation-delay:.45s"/>
    <path class="tl-arch" pathLength="1"
          d="M 540,1200 L 540,460 C 540,145 1380,145 1380,460 L 1380,1200"
          stroke="rgba(200,168,75,0.28)" stroke-width="1.5" style="animation-delay:.60s"/>
    <!-- メインアーチ（最手前） -->
    <path class="tl-arch" pathLength="1"
          d="M 360,1200 L 360,500 C 360,75 1560,75 1560,500 L 1560,1200"
          stroke="rgba(200,168,75,0.65)" stroke-width="2"
          filter="url(#tl-lineglow)"    style="animation-delay:.75s"/>
    <!-- メインアーチのグロー -->
    <path class="tl-arch" pathLength="1"
          d="M 360,1200 L 360,500 C 360,75 1560,75 1560,500 L 1560,1200"
          stroke="rgba(200,168,75,0.10)" stroke-width="32"  style="animation-delay:.75s"/>

    <!-- ── トンネル奥の環境光 ── -->
    <ellipse class="tl-ambient" cx="960" cy="260" rx="380" ry="260"
             fill="url(#tl-radial)" filter="url(#tl-softblur)"/>

    <!-- ── 消失点の輝点 ── -->
    <circle class="tl-dot" cx="960" cy="320" r="4" fill="#fffde0"/>
  </svg>

  <!-- ブランドテキスト -->
  <div class="tl-brand">
    <span class="tl-brand__name">東和機電工業</span>
    <span class="tl-brand__en">TOWA KIDENTOU</span>
  </div>

  <!-- フラッシュ演出 -->
  <div class="tl-flash"></div>

</div>

<header class="site-header">
  <div class="site-header__inner">

    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-header__logo" aria-label="<?php bloginfo( 'name' ); ?> トップへ">
      <?php
      // ロゴ画像が設定されていれば表示、なければテキスト
      if ( has_custom_logo() ) :
          the_custom_logo();
      else :
      ?>
        <span class="site-header__logo-text"><?php bloginfo( 'name' ); ?></span>
      <?php endif; ?>
    </a>

    <button class="site-header__hamburger" aria-label="メニューを開く" aria-expanded="false" aria-controls="global-nav">
      <span></span><span></span><span></span>
    </button>

    <nav class="global-nav" id="global-nav" aria-label="グローバルナビゲーション">
      <?php
      wp_nav_menu( [
          'theme_location' => 'global',
          'container'      => false,
          'menu_class'     => 'global-nav__list',
          'fallback_cb'    => function () {
              echo '<ul class="global-nav__list">
                <li><a href="' . esc_url( home_url( '/company/' ) ) . '">会社概要</a></li>
                <li><a href="' . esc_url( home_url( '/products/' ) ) . '">製品・技術</a></li>
                <li><a href="' . esc_url( home_url( '/achievements/' ) ) . '">実績紹介</a></li>
                <li><a href="' . esc_url( home_url( '/recruit/' ) ) . '">採用情報</a></li>
                <li><a href="' . esc_url( home_url( '/contact/' ) ) . '" class="is-contact">お問い合わせ</a></li>
              </ul>';
          },
      ] );
      ?>
    </nav>

  </div>
</header>

<main class="site-main" id="main">
