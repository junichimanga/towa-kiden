<?php
/**
 * カスタム投稿タイプ・タクソノミー定義
 */

defined( 'ABSPATH' ) || exit;

add_action( 'init', function () {

    /* ------------------------------------------------
     * 製品 (product)
     * ------------------------------------------------ */
    register_post_type( 'product', [
        'labels' => [
            'name'               => '製品',
            'singular_name'      => '製品',
            'add_new'            => '製品を追加',
            'add_new_item'       => '新しい製品を追加',
            'edit_item'          => '製品を編集',
            'all_items'          => '製品一覧',
        ],
        'public'            => true,
        'show_in_rest'      => true, // ブロックエディタ対応
        'supports'          => [ 'title', 'editor', 'thumbnail', 'excerpt' ],
        'menu_icon'         => 'dashicons-hammer',
        'has_archive'       => true,
        'rewrite'           => [ 'slug' => 'products' ],
        'menu_position'     => 5,
    ] );

    /* ------------------------------------------------
     * 技術 (technology)
     * ------------------------------------------------ */
    register_post_type( 'technology', [
        'labels' => [
            'name'               => '技術',
            'singular_name'      => '技術',
            'add_new'            => '技術を追加',
            'add_new_item'       => '新しい技術を追加',
            'edit_item'          => '技術を編集',
            'all_items'          => '技術一覧',
        ],
        'public'            => true,
        'show_in_rest'      => true,
        'supports'          => [ 'title', 'editor', 'thumbnail', 'excerpt' ],
        'menu_icon'         => 'dashicons-admin-tools',
        'has_archive'       => true,
        'rewrite'           => [ 'slug' => 'technologies' ],
        'menu_position'     => 6,
    ] );

    /* ------------------------------------------------
     * 実績 (achievement)
     * ------------------------------------------------ */
    register_post_type( 'achievement', [
        'labels' => [
            'name'               => '実績',
            'singular_name'      => '実績',
            'add_new'            => '実績を追加',
            'add_new_item'       => '新しい実績を追加',
            'edit_item'          => '実績を編集',
            'all_items'          => '実績一覧',
        ],
        'public'            => true,
        'show_in_rest'      => true,
        'supports'          => [ 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields' ],
        'menu_icon'         => 'dashicons-location-alt', // 地図ピン
        'has_archive'       => false, // /achievements/ は固定ページで管理するため無効化
        'rewrite'           => [ 'slug' => 'achievements' ],
        'menu_position'     => 7,
    ] );

    /* ------------------------------------------------
     * 実績カテゴリ（都道府県・トンネル種別など）
     * ------------------------------------------------ */
    register_taxonomy( 'achievement_area', 'achievement', [
        'labels' => [
            'name'          => '実績エリア',
            'singular_name' => '実績エリア',
            'add_new_item'  => 'エリアを追加',
        ],
        'public'            => true,
        'show_in_rest'      => true,
        'hierarchical'      => true, // カテゴリ型
        'rewrite'           => [ 'slug' => 'achievement-area' ],
    ] );

    /* ------------------------------------------------
     * 取引先 (client) — ロゴスライダー用
     * ------------------------------------------------ */
    register_post_type( 'client', [
        'labels' => [
            'name'          => '取引先',
            'singular_name' => '取引先',
            'add_new'       => '取引先を追加',
            'all_items'     => '取引先一覧',
        ],
        'public'            => false,
        'show_ui'           => true, // 管理画面には表示
        'show_in_rest'      => true,
        'supports'          => [ 'title', 'thumbnail' ], // タイトル=社名、サムネイル=ロゴ
        'menu_icon'         => 'dashicons-building',
        'menu_position'     => 8,
    ] );

    /* ------------------------------------------------
     * スタッフ (staff) — 採用ページ 部署紹介用
     * ------------------------------------------------ */
    register_post_type( 'staff', [
        'labels' => [
            'name'          => 'スタッフ',
            'singular_name' => 'スタッフ',
            'add_new'       => 'スタッフを追加',
            'all_items'     => 'スタッフ一覧',
        ],
        'public'            => false,
        'show_ui'           => true,
        'show_in_rest'      => true,
        'supports'          => [ 'title', 'editor', 'thumbnail', 'custom-fields' ],
        'menu_icon'         => 'dashicons-groups',
        'menu_position'     => 9,
    ] );

    // パーマリンク更新（本番では管理画面から行う）
    // flush_rewrite_rules();
} );
