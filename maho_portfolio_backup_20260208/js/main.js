/* ==================================================
   1. ハンバーガーメニューの開閉（ここが消えてました！）
   ================================================== */
document.addEventListener('DOMContentLoaded', function() {
    const burgerBtn = document.querySelector('.burger-btn');
    const nav = document.querySelector('nav');
    const navLinks = document.querySelectorAll('nav ul li a');

    // ボタンを押したら開け閉めする
    if (burgerBtn && nav) {
        burgerBtn.addEventListener('click', function() {
            this.classList.toggle('close');
            nav.classList.toggle('slide-in');
        });
    }

    // メニュー内のリンクを押したら自動で閉じる
    navLinks.forEach(function(link) {
        link.addEventListener('click', function() {
            burgerBtn.classList.remove('close');
            nav.classList.remove('slide-in');
        });
    });
});

/* ==================================================
   2. ローディング画面の制御（黄色い幕）
   ================================================== */
window.addEventListener('load', function() {
    const loading = document.getElementById('loading');
    
    // 要素があれば実行
    if (loading) {
        setTimeout(function() {
            loading.classList.add('loaded');
        }, 800);
    }
});

/* ==================================================
   3. スクロール連動アニメーション（フワッと表示）
   ================================================== */
document.addEventListener("DOMContentLoaded", function() {
    const targets = document.querySelectorAll(
        '.section-title, .concept-lead, .concept-text, .works-item, .profile-circle, .about-text, .skills-title, .skills-list, .contact-message, .contact-btn'
    );

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('in-view');
                observer.unobserve(entry.target);
            }
        });
    }, { rootMargin: "0px 0px -100px 0px" });

    targets.forEach(target => {
        target.classList.add('js-fade');
        observer.observe(target);
    });
});

/* ==================================================
   4. ロゴや#リンクをクリックした時の「ぬるっと」移動
   ================================================== */
document.addEventListener('click', function(e) {
    const targetAnchor = e.target.closest('a');
    if (!targetAnchor) return;

    const href = targetAnchor.getAttribute('href');
    
    // ページ内リンク(#) または トップページへのリンクの場合
    if (href && (href.includes('#') || href === window.location.origin || href === '/')) {
        // 別ページへのリンクなら何もしない（WordPressの管理画面リンクなど）
        const currentPath = window.location.pathname.replace(/\/$/, "");
        const targetPath = targetAnchor.pathname.replace(/\/$/, "");
        
        if (currentPath === targetPath) {
             e.preventDefault();
             
             // #top や href="#" なら一番上へ
             if (href.endsWith('#') || href.endsWith('#top')) {
                 window.scrollTo({ top: 0, behavior: 'smooth' });
                 return;
             }

             // #concept などのIDリンクへ移動
             const hash = targetAnchor.hash;
             const targetElement = document.querySelector(hash);
             if (targetElement) {
                 const headerHeight = 80; // ヘッダーの高さ分ずらす
                 const elementPosition = targetElement.getBoundingClientRect().top + window.scrollY;
                 window.scrollTo({
                     top: elementPosition - headerHeight,
                     behavior: 'smooth'
                 });
             }
        }
    }
});

/* ==================================================
   5. クリック時の波紋エフェクト（黄色く弾ける）
   ================================================== */
document.addEventListener('click', function(e) {
    const ripple = document.createElement('div');
    ripple.classList.add('ripple');
    document.body.appendChild(ripple);

    const size = 100;
    ripple.style.width = size + 'px';
    ripple.style.height = size + 'px';
    ripple.style.left = (e.pageX - size / 2) + 'px';
    ripple.style.top = (e.pageY - size / 2) + 'px';

    ripple.addEventListener('animationend', function() {
        ripple.remove();
    });
});

/* ==================================================
   6. Topに戻るボタンの制御
   ================================================== */
document.addEventListener('DOMContentLoaded', function() {
    const pageTopBtn = document.getElementById('page-top');

    if (pageTopBtn) {
        window.addEventListener('scroll', function() {
            if (window.scrollY > 300) {
                pageTopBtn.classList.add('show');
            } else {
                pageTopBtn.classList.remove('show');
            }
        });

        pageTopBtn.addEventListener('click', function(e) {
            e.preventDefault();
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    }
});