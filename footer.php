</main><!-- /#main -->

<footer class="site-footer">
  <div class="site-footer__inner">

    <div class="site-footer__brand">
      <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-footer__logo">
        <?php bloginfo( 'name' ); ?>
      </a>
      <p class="site-footer__tagline">確かな技術で、社会インフラを支える。</p>
    </div>

    <nav class="site-footer__nav" aria-label="フッターナビゲーション">
      <?php
      wp_nav_menu( [
          'theme_location' => 'footer',
          'container'      => false,
          'menu_class'     => 'site-footer__nav-list',
          'fallback_cb'    => function () {
              echo '<ul class="site-footer__nav-list">
                <li><a href="' . esc_url( home_url( '/company/' ) ) . '">会社概要</a></li>
                <li><a href="' . esc_url( home_url( '/products/' ) ) . '">製品・技術</a></li>
                <li><a href="' . esc_url( home_url( '/achievements/' ) ) . '">実績紹介</a></li>
                <li><a href="' . esc_url( home_url( '/recruit/' ) ) . '">採用情報</a></li>
                <li><a href="' . esc_url( home_url( '/contact/' ) ) . '">お問い合わせ</a></li>
              </ul>';
          },
      ] );
      ?>
    </nav>

    <div class="site-footer__info">
      <address class="site-footer__address">
        〒000-0000 岐阜県×× 東和機電工業株式会社<br>
        TEL: 000-000-0000
      </address>
    </div>

  </div>

  <div class="site-footer__copyright">
    <p>&copy; <?php echo gmdate( 'Y' ); ?> 東和機電工業株式会社 All Rights Reserved.</p>
  </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
