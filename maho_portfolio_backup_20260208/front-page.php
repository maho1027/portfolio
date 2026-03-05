<?php get_header(); ?>

<main>

    <div class="hero-wrapper">
        
        <div class="slider-box">
            <div class="slide-item" style="background-image: url('<?php echo get_template_directory_uri(); ?>/images/slide1.jpg');"></div>
            <div class="slide-item" style="background-image: url('<?php echo get_template_directory_uri(); ?>/images/slide2.jpg');"></div>
            <div class="slide-item" style="background-image: url('<?php echo get_template_directory_uri(); ?>/images/slide3.jpg');"></div>
        </div>

        <div class="hero-content">
            <img src="<?php echo get_template_directory_uri(); ?>/images/logo2.png" alt="Logo" class="hero-top-logo">
            <h1 class="main-title">MAHO ODA</h1>
            <p class="sub-title">Web Developer Portfolio</p>
            <span class="sub-title-en">Make simple, Make smile.</span>
        </div>

        <div class="ticker-wrap">
            <div class="ticker">
                <div class="ticker-item">HTML / CSS / JavaScript / WordPress / PHP / Design / </div>
                <div class="ticker-item">HTML / CSS / JavaScript / WordPress / PHP / Design / </div>
                <div class="ticker-item">HTML / CSS / JavaScript / WordPress / PHP / Design / </div>
                <div class="ticker-item">HTML / CSS / JavaScript / WordPress / PHP / Design / </div>
            </div>
        </div>

    </div>
    

    <div class="container" id="concept">
        <section class="concept-section section">
            <h2 class="section-title js-fade">Concept<span class="ja-title">想い</span></h2>
            <div class="concept-content">
                <h3 class="concept-lead js-fade">「信頼」と「貢献」で、<br>あなたの船出を支える港でありたい。</h3>
                <p class="concept-text js-fade">
                    屋号である「Lapport（ラポート）」は、心理学用語の「Rapport（信頼）」と、<br class="pc-only">
                    フランス語の「L'apport（貢献）」を掛け合わせた造語です。
                </p>
                <p class="concept-text js-fade">
                    Webサイト制作は、ビジネスという大海原への「船出」です。<br>
                    誰でも最初は不安なもの。だからこそ、私はただ作るだけでなく、<br class="pc-only">
                    <strong>「安心して帰ってこられる港（Port）」</strong>のような存在でありたいと考えています。
                </p>
                <p class="concept-text js-fade">
                    7年間の介護職で培った「言葉にならない想いを汲み取る力」で、<br class="pc-only">
                    あなたのビジネスの想いを丁寧にヒアリング。<br>
                    その想いを「カタチ」にし、未来へと帆走らせるお手伝いをします。
                </p>
            </div>
        </section>
    </div>

<div class="container" id="works">
        <section class="works-section section">
            <h2 class="section-title js-fade">Works<span class="ja-title">制作実績</span></h2>
            
            <div class="works-slider-wrap js-fade">
                <div class="swiper works-swiper">
                    <div class="swiper-wrapper">
                        <?php
                        $args = array(
                            'post_type'      => 'works',
                            'posts_per_page' => -1, // 全件表示
                            'order'          => 'DESC'
                        );
                        $the_query = new WP_Query( $args );

                        if ( $the_query->have_posts() ) :
                            // ★無限ループ対策：記事数が少ない場合はコピーして増やす
                            $posts = $the_query->posts;
                            if (count($posts) < 6) {
                                $original_posts = $posts;
                                while (count($posts) < 6) {
                                    $posts = array_merge($posts, $original_posts);
                                }
                            }

                            // ループ開始
                            foreach ( $posts as $post ) : setup_postdata( $post );
                        ?>

                        <div class="swiper-slide works-slide-item">
                            <div class="works-item-inner">
                                <div class="works-thumbnail">
                                    <?php if ( has_post_thumbnail() ) : ?>
                                        <?php the_post_thumbnail('large'); ?>
                                    <?php else: ?>
                                        <img src="<?php echo get_template_directory_uri(); ?>/images/no-image.jpg" alt="No Image">
                                    <?php endif; ?>
                                </div>

                                <h3 class="works-title"><?php the_title(); ?></h3>
                                
                                <div class="works-tags">
                                    <?php 
                                        $tools = get_field('works_tools');
                                        if( $tools ): 
                                            if( is_array($tools) ) { $tags = $tools; } else { $tags = preg_split('/[\s,]+/', $tools); }
                                            foreach($tags as $tag): if(!empty($tag)): 
                                    ?>
                                        <span class="mini-tag"><?php echo esc_html($tag); ?></span>
                                    <?php endif; endforeach; endif; ?>
                                </div>

                                <div class="works-btn-mini">
                                    <?php 
                                        $url = get_field('works_url');
                                        $img_url = get_the_post_thumbnail_url(get_the_ID(), 'full'); // 元画像のURLを取得
                                        
                                        if( $url ): 
                                    ?>
                                        <a href="<?php echo esc_url($url); ?>" target="_blank">
                                            View Site <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                        </a>
                                    <?php elseif( $img_url ): ?>
                                        <a href="<?php echo esc_url($img_url); ?>" class="lightbox-link" target="_blank">
                                            View Image <i class="fa-solid fa-magnifying-glass-plus"></i>
                                        </a>
                                    <?php endif; ?>
                                </div>

                            </div>
                        </div>

                        <?php endforeach; wp_reset_postdata(); ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

        </section>
    </div>

    <div class="container" id="about">
        <section class="about-section section">
            <h2 class="section-title js-fade">About Me<span class="ja-title">私について</span></h2>
            <div class="about-content">
                <div class="about-image">
                    <div class="profile-circle js-fade"></div>
                </div>
                <div class="about-text js-fade">
                    <h3>想いを「カタチ」にするWebデザイナー<br>織田 真帆</h3>
                    <p>
                         はじめまして、Webデザイナーの織田真帆です。<br>
                        18歳から7年間、介護の現場で働き、「相手の言葉にならない想いを汲み取ること」を大切にしてきました。
                    </p>
                    <p>
                        「Webサイトを作りたい」という言葉の奥にある、「集客したい」「想いを届けたい」という本当の願い。<br>
                         その想いに寄り添い、デザインとコーディングの力で目に見える「カタチ」にすることが私の仕事です。
                    </p>
                </div>
            </div>

<div class="skills-container js-fade">
                <h4 class="skills-title">SKILLS</h4>
                <div class="skills-list">
                    
                    <div class="skill-item">
                        <i class="fa-brands fa-figma"></i>
                        <p class="skill-name">Figma</p>
                        <p class="skill-desc">Webデザイン制作</p>
                        <div class="skill-bar-wrap">
                            <div class="skill-bar" style="width: 90%;"></div>
                        </div>
                    </div>

                    <div class="skill-item">
                        <i class="fa-solid fa-wand-magic-sparkles"></i>
                        <p class="skill-name">Photoshop</p>
                        <p class="skill-desc">画像加工・編集</p>
                        <div class="skill-bar-wrap">
                            <div class="skill-bar" style="width: 80%;"></div>
                        </div>
                    </div>

                    <div class="skill-item">
                        <i class="fa-brands fa-html5"></i>
                        <p class="skill-name">HTML / CSS</p>
                        <p class="skill-desc">コーディング</p>
                        <div class="skill-bar-wrap">
                            <div class="skill-bar" style="width: 95%;"></div>
                        </div>
                    </div>

                    <div class="skill-item">
                        <i class="fa-brands fa-js"></i>
                        <p class="skill-name">JavaScript</p>
                        <p class="skill-desc">アニメーション</p>
                        <div class="skill-bar-wrap">
                            <div class="skill-bar" style="width: 70%;"></div>
                        </div>
                    </div>

                    <div class="skill-item">
                        <i class="fa-brands fa-php"></i>
                        <p class="skill-name">PHP</p>
                        <p class="skill-desc">カスタマイズ</p>
                        <div class="skill-bar-wrap">
                            <div class="skill-bar" style="width: 60%;"></div>
                        </div>
                    </div>

                    <div class="skill-item">
                        <i class="fa-brands fa-wordpress"></i>
                        <p class="skill-name">WordPress</p>
                        <p class="skill-desc">構築・運用</p>
                        <div class="skill-bar-wrap">
                            <div class="skill-bar" style="width: 90%;"></div>
                        </div>
                    </div>

                </div>
             </div>
                  
    <div class="container" id="contact">
        <section class="contact-section section js-fade">
            <h2 class="section-title">Contact<span class="ja-title">お問い合わせ</span></h2>
            <p class="contact-message">
                Web制作のご依頼・ご相談など、お気軽にお問い合わせください。<br>
                24時間以内に返信いたします。
            </p>
            <div class="contact-button-area">
                <a href="<?php echo home_url('/contact/'); ?>" class="contact-btn">
                    お問い合わせはこちら
                </a>
            </div>
        </section>
    </div>

</main>

<?php get_footer(); ?>