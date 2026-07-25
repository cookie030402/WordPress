<?php
/*
Template Name: スタッフ紹介
*/
get_header(); ?>

<main class="main-content">
  <!-- ページヘッダー -->
  <div class="page-header">
    <div class="container">
      <h1>医院紹介・スタッフ紹介</h1>
      <p>Staff Introduction</p>
    </div>
  </div>

  <div class="container staff-page-container">

    <!-- 院長挨拶セクション -->
    <section class="director-message-section">
      <h2 class="sec-title">院長挨拶</h2>
      <div class="director-box">
        <div class="director-text">
          <h3>地域の皆様に愛されるクリニックを目指して</h3>
          <p>
            みなさま、こんにちは。<br>
            「さわやか歯科クリニック」院長の松本 貴子です。<br>
            当院は、小さなお子さまからご年配の方まで、安心して通える歯科クリニックを目指しています。<br>
            歯医者に苦手意識を持つ方にも、やさしく丁寧な治療を提供し、リラックスできる環境を整えています。痛みを抑えた治療やわかりやすい説明を心がけ、不安なく通えるよう努めています。
          </p>
          <p>
            また、歯の健康は全身の健康につながるため、治療だけでなく予防歯科にも力を入れています。定期検診やクリーニングを通じて、みなさまの大切な歯を守り続けるお手伝いをしていきます。<br>
            地域のみなさまにとって、「ここなら安心して通える」と思っていただけるクリニックを目指し、スタッフ一同、努力してまいります。どうぞよろしくお願いいたします。
          </p>
          <p class="director-name">院長：<strong>松本 貴子</strong> <span class="kana">（まつもと たかこ）</span></p>
        </div>
        <div class="director-img">
          <img src="<?php echo esc_url(get_template_directory_uri()); ?>/img/doctor2_matsumoto.jpg" alt="院長 松本貴子">
        </div>
      </div>
    </section>

    <!-- スタッフ紹介セクション -->
    <section class="staff-list-section">
      <h2 class="sec-title">スタッフ紹介</h2>
      <p class="sec-sub">患者さんの笑顔をサポートするスタッフたちです</p>

      <div class="staff-grid">

        <!-- スタッフ1: 松本 貴子 -->
        <div class="staff-card">
          <div class="staff-img-box">
            <img src="<?php echo esc_url(get_template_directory_uri()); ?>/img/doctor2_matsumoto.jpg" alt="松本 貴子">
          </div>
          <div class="staff-info">
            <h3>松本 貴子 <span class="staff-kana">まつもと たかこ</span></h3>
            <p class="staff-role">院長 / 歯科医師</p>
            <p class="staff-comment">
              患者さん一人ひとりに寄り添い、安心して通える歯科医院を目指しています。痛みの少ない治療と、わかりやすい説明を心がけ、地域の皆さまのお口の健康をサポートいたします。歯医者が苦手な方も、リラックスできるよう丁寧に対応いたしますので、どうぞ安心してご来院ください。
            </p>
            <ul class="staff-data">
              <li><span>得意な治療:</span> むし歯治療・予防歯科・小児歯科</li>
              <li><span>趣味:</span> 旅行・読書・カフェ巡り</li>
            </ul>
          </div>
        </div>

        <!-- スタッフ2: 田中 健吾 (写真変更: doctor1_tanaka.jpg) -->
        <div class="staff-card">
          <div class="staff-img-box">
            <img src="<?php echo esc_url(get_template_directory_uri()); ?>/img/doctor1_tanaka.jpg" alt="田中 健吾" onerror="this.src='<?php echo esc_url(get_template_directory_uri()); ?>/img/doctor2_matsumoto.jpg';">
          </div>
          <div class="staff-info">
            <h3>田中 健吾 <span class="staff-kana">たなか けんご</span></h3>
            <p class="staff-role">歯科医師</p>
            <p class="staff-comment">
              お口の健康は、全身の健康にも大きく関わっています。患者さんが長く健康な歯を維持できるよう、最適な治療とアドバイスを提供いたします。治療に対する不安や疑問があれば、何でもお気軽にご相談ください。
            </p>
            <ul class="staff-data">
              <li><span>得意な治療:</span> 口腔外科・親知らずの抜歯・歯周病治療</li>
              <li><span>趣味:</span> ランニング・映画鑑賞・登山</li>
            </ul>
          </div>
        </div>

        <!-- スタッフ3: 鈴木 由佳 (写真変更: staff1suzuki.jpg) -->
        <div class="staff-card">
          <div class="staff-img-box">
            <img src="<?php echo esc_url(get_template_directory_uri()); ?>/img/staff1suzuki.jpg" alt="鈴木 由佳" onerror="this.src='<?php echo esc_url(get_template_directory_uri()); ?>/img/doctor2_matsumoto.jpg';">
          </div>
          <div class="staff-info">
            <h3>鈴木 由佳 <span class="staff-kana">すずき ゆか</span></h3>
            <p class="staff-role">歯科衛生士</p>
            <p class="staff-comment">
              患者さんのお口の健康を守るため、クリーニングや予防ケアを担当しています。歯磨きのコツや、デンタルフロスの使い方など、日々のケアについてもお伝えしていますので、お気軽にご相談ください。
            </p>
            <ul class="staff-data">
              <li><span>得意な分野:</span> クリーニング・ホワイトニング・歯磨き指導</li>
              <li><span>趣味:</span> ヨガ・お菓子作り・音楽鑑賞</li>
            </ul>
          </div>
        </div>

      </div>
    </section>

  </div>
</main>

<?php get_footer(); ?>