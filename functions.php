<?php
/**
 * 東和機電工業テーマ functions.php
 */

defined( 'ABSPATH' ) || exit;

// カスタム投稿タイプ読み込み
require_once get_template_directory() . '/inc/custom-post-types.php';

/**
 * テーマセットアップ
 */
add_action( 'after_setup_theme', function () {
    // タイトルタグをWordPressに管理させる
    add_theme_support( 'title-tag' );
    // アイキャッチ画像
    add_theme_support( 'post-thumbnails' );
    // HTML5マークアップ
    add_theme_support( 'html5', [ 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ] );

    // ナビゲーションメニュー登録
    register_nav_menus( [
        'global' => 'グローバルナビゲーション',
        'footer' => 'フッターナビゲーション',
    ] );
} );

/**
 * スタイル・スクリプト読み込み
 */
add_action( 'wp_enqueue_scripts', function () {
    $ver = wp_get_theme()->get( 'Version' );

    wp_enqueue_style(
        'towa-main',
        get_template_directory_uri() . '/assets/css/main.css',
        [],
        $ver
    );

    wp_enqueue_script(
        'towa-main',
        get_template_directory_uri() . '/assets/js/main.js',
        [],
        $ver,
        true // フッターに読み込み
    );
} );

/**
 * 管理画面カラムに製品・技術のカテゴリを表示（任意）
 */
add_filter( 'use_block_editor_for_post_type', function ( $use, $post_type ) {
    // カスタム投稿タイプではクラシックエディタを使う場合はここで false を返す
    // $no_block = [ 'product', 'technology', 'achievement' ];
    // if ( in_array( $post_type, $no_block ) ) return false;
    return $use;
}, 10, 2 );
