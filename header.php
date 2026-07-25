<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>さわやか歯科クリニック | 虎ノ門駅直結・地域密着型の歯科医院</title>
  <link rel="stylesheet" href="<?php echo esc_url(get_stylesheet_uri()); ?>">
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@400;500;700&display=swap" rel="stylesheet">
  <?php wp_head(); ?>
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
          <li><a href="<?php echo esc_url(home_url('/')) . '#concept'; ?>">当院について</a></li>
          <li><a href="<?php echo esc_url(home_url('/service/')); ?>">診療科目</a></li>
          <li><a href="<?php echo esc_url(home_url('/features/')); ?>">当院の特徴</a></li>
          <li><a href="<?php echo esc_url(home_url('/staff/')); ?>">医院紹介・スタッフ紹介</a></li>
          <li><a href="<?php echo esc_url(home_url('/access/')); ?>">アクセス</a></li>
          <li><a href="<?php echo esc_url(home_url('/blog/')); ?>">ブログ</a></li>
        </ul>
      </nav>
    </div>
  </header>
  <!-- ヘッダーここまで -->