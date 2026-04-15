<?php
/**
 * 技術アーカイブ（archive-technology.php）
 * /technologies/ へのアクセスを /products/ にリダイレクト
 */
wp_redirect( esc_url( home_url( '/products/#technologies' ) ), 301 );
exit;
