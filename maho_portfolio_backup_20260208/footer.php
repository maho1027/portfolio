<footer class="footer">
        <div class="container">
            <div class="footer-logo">Lapport Design</div>
            
            <nav>
                <ul class="footer-nav">
                    <li><a href="<?php echo home_url(); ?>#concept">Concept</a></li>
                    <li><a href="<?php echo home_url(); ?>#works">Works</a></li>
                    <li><a href="<?php echo home_url(); ?>#about">About</a></li>
                    <li><a href="<?php echo home_url(); ?>#contact">Contact</a></li>
                </ul>
            </nav>

            <small class="copyright">&copy; 2026 Lapport Design</small>       
        </div>
            <a href="#" id="page-top">
            <i class="fa-solid fa-chevron-up"></i>
            </a>
    </footer>


    <?php wp_footer(); ?>
    
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    
    <script src="<?php echo get_template_directory_uri(); ?>/js/main.js"></script>
   <script>
document.addEventListener('DOMContentLoaded', function() {
    
    // 要素を取得
    const burgerBtn = document.querySelector('.burger-btn');
    const nav = document.querySelector('nav');
    const body = document.querySelector('body');
    const header = document.querySelector('header');

    // 1. ハンバーガーボタンのクリック処理
    if (burgerBtn) {
        burgerBtn.addEventListener('click', function() {
            // ここにあった alert を削除しました！
            this.classList.toggle('close'); // ボタンを×にする
            if(nav) nav.classList.toggle('slide-in'); // メニューを出す
            if(body) body.classList.toggle('noscroll'); // 背景固定
        });
    }

    // 2. メニュー内のリンクをクリックしたら閉じる処理
    const navLinks = document.querySelectorAll('nav a');
    navLinks.forEach(function(link) {
        link.addEventListener('click', function() {
            if(burgerBtn) burgerBtn.classList.remove('close');
            if(nav) nav.classList.remove('slide-in');
            if(body) body.classList.remove('noscroll');
        });
    });

    // 3. スクロールしたらヘッダーのデザインを変える処理
    window.addEventListener('scroll', function() {
        if (window.scrollY > 100) {
            if(header) header.classList.add('scrolled');
        } else {
            if(header) header.classList.remove('scrolled');
        }
    });

});
</script>

<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<script>
const swiper = new Swiper('.hero-swiper', {
  loop: true,           // くるくるループさせる
  effect: 'fade',       // ふわっと切り替わる（フェード）
  speed: 2000,          // 2秒かけて切り替わる
  autoplay: {
    delay: 4000,        // 4秒ごとに自動で動く
    disableOnInteraction: false,
  },
});
</script>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <script>
    // ★牛乳石鹸風！無限ループ設定★
    const worksSwiper = new Swiper('.works-swiper', {
        loop: true, // 無限ループさせる
        slidesPerView: 'auto', // カードの幅に合わせて自動で並べる
        centeredSlides: true, // 真ん中からスタート
        speed: 6000, // 流れるスピード（数字が大きいほどゆっくり。6000くらいが心地いい）
        allowTouchMove: false, // 手で止められないようにする（完全に流しっぱなしにする場合）
        // ※もし手でスワイプさせたいなら allowTouchMove: true にしてください
        
        autoplay: {
            delay: 0, // 止まらずに動き続ける
            disableOnInteraction: false, // 何かしても止めない
        },
    });
    </script>
    <script>
        // 監視する要素（js-fadeクラスがついているもの）を取得
        const fadeTargets = document.querySelectorAll('.js-fade');

        // 監視の設定（画面の少し手前で反応させる）
        const fadeObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    // 画面に入ったらクラスを追加して表示させる
                    entry.target.classList.add('in-view');
                    // 一度表示したら監視をやめる（何度もフワフワさせないため）
                    fadeObserver.unobserve(entry.target);
                }
            });
        }, { rootMargin: '0px 0px -100px 0px' }); // 画面の下から100px入ったら発火

        // 全てのターゲットを監視スタート
        fadeTargets.forEach(target => {
            fadeObserver.observe(target);
        });
    </script>
    <div id="mouse-stalker"></div>

    <script>
        const stalker = document.getElementById('mouse-stalker');
        let hovFlag = false; // リンクに乗ってるかどうかの旗

        // マウスが動いた時の処理
        document.addEventListener('mousemove', function (e) {
            // ストーカーをマウスの位置に持ってくる（translateで移動）
            // ※「translate(-50%, -50%)」は、ボールの中心をマウスに合わせるため
            stalker.style.transform = 'translate(' + e.clientX + 'px, ' + e.clientY + 'px) translate(-50%, -50%)';
        });

        // リンク（aタグ）やボタンに乗った時の処理
        const linkElem = document.querySelectorAll('a, button, input[type="submit"]');
        for (let i = 0; i < linkElem.length; i++) {
            // マウスが乗った時
            linkElem[i].addEventListener('mouseover', function (e) {
                stalker.classList.add('is-hovering');
            });
            // マウスが離れた時
            linkElem[i].addEventListener('mouseout', function (e) {
                stalker.classList.remove('is-hovering');
            });
        }
    </script>
</body>
</body>
</html>