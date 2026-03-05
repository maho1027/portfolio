<?php get_header(); ?>

<main style="text-align: center; padding: 100px 20px; min-height: 60vh;">
    <div style="font-size: 80px; color: #ddd; margin-bottom: 20px;">
        <i class="fa-regular fa-face-confused"></i>
    </div>

    <h1 style="font-size: 24px; color: #333; margin-bottom: 20px;">ページが見つかりません</h1>
    <p style="margin-bottom: 40px;">
        お探しのページは移動または削除された可能性があります。<br>
        URLをご確認いただくか、トップページへお戻りください。
    </p>

    <a href="<?php echo home_url(); ?>" style="
        display: inline-block;
        padding: 15px 40px;
        background-color: #81D4FA; 
        color: #fff;
        border-radius: 50px;
        font-weight: bold;
        text-decoration: none;
        transition: opacity 0.3s;
    ">トップページに戻る</a>

</main>

<?php get_footer(); ?>