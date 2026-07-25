<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>さわやか歯科クリニック | 虎ノ門駅直結・地域密着型の歯科医院</title>
    <link rel="stylesheet" href="<?php echo esc_url(get_stylesheet_uri()); ?>">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@400;500;700&display=swap" rel="stylesheet">
</head>

<body>

    <!-- ヘッダーここから -->
    <header class="header">
        <div class="header-inner">
            <div class="logo">
                <a href="<?php echo esc_url(home_url('/')); ?>">
                    <img src="<?php echo esc_url(get_template_directory_uri()); ?>/img/logo2.svg" alt="<?php bloginfo('name'); ?>">
                </a>
            </div>
            <div class="header-contact">
                <span class="tel-number">📞 03-XXXX-XXXX</span>
                <span class="access-text">東京メトロ 虎ノ門駅より直結・徒歩1分</span>
            </div>
            <nav class="nav">
                <ul>
                    <li><a href="#concept">当院について</a></li>
                    <li><a href="#service">診療科目</a></li>
                    <li><a href="#features">当院の特徴</a></li>
                    <li><a href="<?php echo esc_url(home_url('/staff/')); ?>">医院紹介・スタッフ紹介</a></li>
                    <li><a href="#access">アクセス</a></li>
                    <li><a href="<?php echo esc_url(home_url('/blog/')); ?>">ブログ</a></li>
                </ul>
            </nav>
        </div>
    </header>
    <!-- ヘッダーここまで -->

    <!-- 固定サイド予約ボタンここから -->
    <div class="fixed-cta">
        <a href="#contact" class="cta-reservation">WEB予約</a>
    </div>
    <!-- 固定サイド予約ボタンここまで -->

    <!-- メインビジュアルここから -->
    <section class="main-visual">
        <div class="mv-content">
            <h1>地域の皆様が安心して通える<br>家族みんなのための歯科医院</h1>
            <p>小さなお子さまからご年配の方まで、笑顔で通える環境づくりを大切にしています。</p>
            <div class="mv-buttons">
                <a href="#contact" class="btn btn-primary">オンライン予約はこちら</a>
            </div>
        </div>
    </section>
    <!-- メインビジュアルここまで -->

    <!-- インフォメーション・診療時間ここから-->
    <section class="info-section">
        <div class="container">
            <div class="info-box">
                <h2>BLOG</h2>
                <ul class="news-list">
                    <?php
                    $blog_query = new WP_Query(array(
                        'post_type' => 'post',
                        'posts_per_page' => 3,
                    ));
                    if ($blog_query->have_posts()) :
                        while ($blog_query->have_posts()) : $blog_query->the_post();
                    ?>
                            <li>
                                <span><?php echo get_the_date('Y.m.d'); ?></span>
                                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                            </li>
                        <?php
                        endwhile;
                        wp_reset_postdata();
                    else :
                        ?>
                        <li><span>-</span>ブログ記事はまだありません。</li>
                    <?php endif; ?>
                </ul>
            </div>
            <div class="schedule-box">
                <h2>診療時間・カレンダー</h2>
                <table class="cal-table">
                    <tr>
                        <th>時間</th>
                        <th>月</th>
                        <th>火</th>
                        <th>水</th>
                        <th>木</th>
                        <th>金</th>
                        <th>土</th>
                        <th class="sun">日</th>
                    </tr>
                    <tr>
                        <td>9:30-13:00</td>
                        <td>〇</td>
                        <td>〇</td>
                        <td>-</td>
                        <td>〇</td>
                        <td>〇</td>
                        <td>〇</td>
                        <td class="sun">-</td>
                    </tr>
                    <tr>
                        <td>14:00-18:30</td>
                        <td>〇</td>
                        <td>〇</td>
                        <td>-</td>
                        <td>〇</td>
                        <td>〇</td>
                        <td>-</td>
                        <td class="sun">-</td>
                    </tr>
                </table>
                <p class="schedule-note">※休診日：水曜日・日曜日・祝日（土曜日は午前のみ）</p>
            </div>
        </div>
    </section>
    <!-- インフォメーション・診療時間ここまで -->

    <!-- コンセプト & 大切にしていることここから -->
    <section id="concept" class="concept-section">
        <div class="container">
            <h2 class="sec-title">当院のコンセプト</h2>
            <p class="sec-sub">地域の皆様が安心して通える、家族みんなのための歯科医院</p>
            <div class="concept-intro">
                <p>当院は、小さなお子さまからご年配の方まで、どなたでも安心して通える歯科クリニックを目指しています。単に「治療をする」のではなく、患者さんの不安を和らげ、笑顔で通えることを大切にし、最新の設備とやさしい診療でサポートしていきます。</p>
            </div>
            <div class="policy-grid">
                <div class="policy-card">
                    <h3>01. 痛みの少ないやさしい治療</h3>
                    <p>麻酔の工夫や最新の技術を取り入れ、痛みを最小限に抑えた治療を心がけています。歯医者が苦手な方も、安心して通っていただけるよう配慮しています。</p>
                </div>
                <div class="policy-card">
                    <h3>02. お口の健康を守る予防歯科</h3>
                    <p>「痛くなったら行く」のではなく、むし歯や歯周病を防ぐ予防ケアを大切にしています。定期検診・クリーニングで、大切な歯を一生涯守ります。</p>
                </div>
                <div class="policy-card">
                    <h3>03. 清潔で最新の設備</h3>
                    <p>患者さんが安心して治療を受けられるよう、徹底した衛生管理と最新の歯科医療機器を導入。快適な環境で、質の高い治療を提供します。</p>
                </div>
            </div>
        </div>
    </section>
    <!-- コンセプト & 大切にしていることここまで -->

    <!-- 診療科目ここから -->
    <section id="service" class="service-section">
        <div class="container">
            <h2 class="sec-title">診療科目</h2>
            <p class="sec-sub">患者さん一人ひとりに合わせた丁寧な歯科治療</p>
            <div class="service-grid-detailed">
                <div class="service-item">
                    <h3>一般歯科</h3>
                    <p>むし歯や歯周病の治療を行い、患者さんの健康な歯を守るための基本的なケアを提供します。痛みを抑えた治療を心がけ、できるだけ歯を残す治療を大切にしています。</p>
                    <ul>
                        <li>むし歯の治療・詰め物・かぶせ物</li>
                        <li>歯周病の治療・歯石除去</li>
                        <li>神経の治療（根管治療）</li>
                    </ul>
                </div>
                <div class="service-item">
                    <h3>小児歯科</h3>
                    <p>お子さまの歯の健康を守るために、むし歯の予防と治療を中心に、楽しく通える歯医者を目指しています。初めての歯医者さんでも安心できるよう、やさしく丁寧な対応を心がけています。</p>
                    <ul>
                        <li>乳歯のむし歯治療</li>
                        <li>シーラント（むし歯予防処置）</li>
                        <li>フッ素塗布・歯磨き指導</li>
                    </ul>
                </div>
                <div class="service-item">
                    <h3>口腔外科</h3>
                    <p>親知らずの抜歯や顎関節症など、お口の中の外科的な治療を専門的に行います。痛みや負担の少ない治療を心がけ、患者さん一人ひとりに合わせた適切な治療を提供します。</p>
                    <ul>
                        <li>親知らずの抜歯</li>
                        <li>顎関節症の治療</li>
                        <li>口内炎・粘膜疾患の診療</li>
                    </ul>
                </div>
                <div class="service-item">
                    <h3>予防歯科</h3>
                    <p>「痛くなってから行く」のではなく、むし歯や歯周病を防ぐことを目的とした診療です。定期的な検診とクリーニングで、お口の健康を長く保ちましょう。</p>
                    <ul>
                        <li>定期検診・クリーニング（PMTC）</li>
                        <li>フッ素塗布で歯を強くする</li>
                        <li>歯周病の予防と早期発見</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
    <!-- 診療科目ここまで -->

    <!-- 当院の特徴ここから -->
    <section id="features" class="features-section">
        <div class="container">
            <h2 class="sec-title">当院の特徴</h2>
            <p class="sec-sub">通いやすさと安心の環境づくり</p>
            <div class="features-flex">
                <div class="feature-box">
                    <h3>清潔で快適な診療環境</h3>
                    <p>患者さんに安心して治療を受けていただけるよう、衛生管理を徹底し、最新の滅菌システムを導入。院内は明るく、清潔感のある快適な空間づくりを心がけています。</p>
                </div>
                <div class="feature-box">
                    <h3>小さなお子さまからご年配の方まで</h3>
                    <p>お子さまが楽しく通えるように、キッズスペースを完備。また、ご年配の方やお身体が不自由な方にも安心してご来院いただけるよう、バリアフリー設計になっています。</p>
                </div>
            </div>
        </div>
    </section>
    <!-- 当院の特徴ここまで -->

    <!-- 医院紹介・院長挨拶ここから -->
    <section id="clinic" class="clinic-section">
        <div class="container">
            <h2 class="sec-title">医院紹介・院長挨拶</h2>
            <div class="clinic-content">
                <div class="clinic-text">
                    <h3>地域の皆様に愛されるクリニックを目指して</h3>
                    <p>みなさま、こんにちは。
                        「さわやか歯科クリニック」院長の松本 貴子です。
                        当院は、小さなお子さまからご年配の方まで、安心して通える歯科クリニック を目指しています。
                        歯医者に苦手意識を持つ方にも、やさしく丁寧な治療 を提供し、リラックスできる環境を整えています。痛みを抑えた治療 や わかりやすい説明 を心がけ、不安なく通えるよう努めています。
                        また、歯の健康は全身の健康につながる ため、治療だけでなく 予防歯科 にも力を入れています。定期検診やクリーニングを通じて、みなさまの大切な歯を守り続けるお手伝いをしていきます。
                        地域のみなさまにとって、「ここなら安心して通える」 と思っていただけるクリニックを目指し、スタッフ一同、努力してまいります。どうぞよろしくお願いいたします。
                    </p>
                </div>
                <div class="clinic-img">
                    <img src="<?php echo esc_url(get_template_directory_uri()); ?>/img/doctor2_matsumoto.jpg" alt="院長 松本貴子">
                </div>
            </div>
        </div>
    </section>
    <!-- 医院紹介・院長挨拶ここまで -->

    <!-- アクセスここから -->
    <section id="access" class="access-section">
        <div class="container">
            <h2 class="sec-title">アクセス・医院情報</h2>
            <div class="access-wrapper">
                <div class="access-info">
                    <table>
                        <tr>
                            <th>住所</th>
                            <td>〒105-0001<br>東京都港区虎ノ門１丁目３−１</td>
                        </tr>
                        <tr>
                            <th>アクセス</th>
                            <td>東京メトロ 虎ノ門駅より直結・徒歩1分</td>
                        </tr>
                        <tr>
                            <th>駐車場</th>
                            <td>駐車場はないので、近隣のコインパーキングをご利用ください</td>
                        </tr>
                    </table>
                </div>
                <div class="access-map">
                    <!-- Googleマップ埋め込み（虎ノ門1-3-1周辺） -->
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3241.4!2d139.748!3d35.67!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMzXCsDQwJzEyLjAiTiAxMznCsDQ0JzUyLjAiRQ!5e0!3m2!1sja!2sjp!4v1!" width="100%" height="300" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                </div>
            </div>
        </div>
    </section>
    <!-- アクセスここまで -->

    <!-- お問い合わせ・WEB予約フォームここから -->
    <section id="contact" class="contact-section">
        <div class="container">
            <h2 class="sec-title">WEB予約・お問い合わせ</h2>
            <p class="sec-sub">初診のご相談・ご予約はこちらからお気軽にどうぞ</p>
            <form class="contact-form">
                <div class="form-group">
                    <label>お名前 <span class="required">必須</span></label>
                    <input type="text" placeholder="例：山田 太郎">
                </div>
                <div class="form-group">
                    <label>お電話番号 <span class="required">必須</span></label>
                    <input type="tel" placeholder="例：03-0000-0000">
                </div>
                <div class="form-group">
                    <label>メールアドレス <span class="required">必須</span></label>
                    <input type="email" placeholder="例：example@email.com">
                </div>
                <div class="form-group">
                    <label>ご希望の診療科目 <span class="required">必須</span></label>
                    <select>
                        <option>選択してください</option>
                        <option>一般歯科</option>
                        <option>小児歯科</option>
                        <option>口腔外科</option>
                        <option>予防歯科</option>
                        <option>その他・ご相談</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>ご相談内容・ご希望日時</label>
                    <textarea rows="4" placeholder="ご自由にお書きください"></textarea>
                </div>
                <div class="form-submit">
                    <button type="submit" class="btn btn-primary">送信する</button>
                </div>
            </form>
        </div>
    </section>
    <!-- お問い合わせ・WEB予約フォームここまで -->

    <!-- フッターここから -->
    <footer class="footer">
        <p>&copy; 2026 さわやか歯科クリニック All Rights Reserved.</p>
    </footer>
    <!-- フッターここまで -->

</body>

</html>