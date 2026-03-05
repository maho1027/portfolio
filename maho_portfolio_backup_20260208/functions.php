<?php
/**
 * カスタム投稿タイプ「制作実績 (Works)」を登録する設定
 */
function create_post_type_works() {
    register_post_type( 'works', // 投稿タイプの名前
        array(
            'label' => '制作実績', // 管理画面の表示名
            'public' => true, // 管理画面に表示するか
            'has_archive' => true, // 一覧ページを持つか
            'menu_position' => 5, // メニューの位置
            'show_in_rest' => true, // 新エディタを使うか
            'supports' => array( 'title', 'editor', 'thumbnail', 'excerpt' ), // 使える機能
        )
    );
}
add_action( 'init', 'create_post_type_works' );


/**
 * アイキャッチ画像の有効化
 */
function my_theme_setup() {
    add_theme_support( 'post-thumbnails' );
}
add_action( 'after_setup_theme', 'my_theme_setup' );


/**
 * CSS（style.css）の読み込み
 */
function my_theme_enqueue() {
    wp_enqueue_style( 'main-style', get_stylesheet_uri() );
}
add_action( 'wp_enqueue_scripts', 'my_theme_enqueue' );


/**
 * Googleフォント（Montserrat）の読み込み
 */
function my_google_fonts() {
    wp_enqueue_style( 
        'google-fonts-montserrat', 
        'https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap', 
        array(), 
        null 
    );
}
add_action( 'wp_enqueue_scripts', 'my_google_fonts' );


/**
 * JavaScript（jQueryとmain.js）の読み込み
 */
function my_theme_scripts() {
    // WordPress標準のjQueryを読み込む
    wp_enqueue_script( 'jquery' );

    // さっき作った main.js を読み込む
    wp_enqueue_script( 
        'main-script', 
        get_template_directory_uri() . '/js/main.js', 
        array( 'jquery' ), // 「jQueryが動いた後に実行してね」という指定
        null, 
        true // 「footerの直前で読み込んでね」という指定
    );
}
add_action( 'wp_enqueue_scripts', 'my_theme_scripts' );
?>