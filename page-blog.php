<?php
/*
Template Name: ブログ一覧
*/
get_header(); ?>

<main class="main-content">
  <!-- ページヘッダー -->
  <div class="page-header">
    <div class="container">
      <h1>ブログ</h1>
      <p>Blog</p>
    </div>
  </div>

  <div class="container blog-page-container">
    <div class="blog-list">

      <?php
      // 投稿（ブログ）の記事を自動で取得する設定
      $args = array(
        'post_type' => 'post',
        'posts_per_page' => -1, // すべての記事を表示
      );
      $blog_query = new WP_Query($args);

      if ($blog_query->have_posts()) :
        while ($blog_query->have_posts()) : $blog_query->the_post();
          // カテゴリー情報の取得
          $category = get_the_category();
          $category_name = !empty($category) ? $category[0]->name : '';
      ?>

          <!-- 記事カード -->
          <article class="blog-card">
            <!-- アイキャッチ画像の表示 -->
            <?php if (has_post_thumbnail()) : ?>
              <div class="blog-thumbnail">
                <a href="<?php the_permalink(); ?>">
                  <?php the_post_thumbnail('large'); ?>
                </a>
              </div>
            <?php endif; ?>
            <div class="blog-meta">
              <?php if ($category_name) : ?>
                <span class="blog-category"><?php echo esc_html($category_name); ?></span>
              <?php endif; ?>
              <span class="blog-date"><?php echo get_the_date('Y.m.d'); ?></span>
            </div>

            <!-- タイトル（クリックすると個別詳細ページに飛ぶ） -->
            <h2 class="blog-title">
              <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
            </h2>

            <div class="blog-content">
              <?php
              // 抜粋文または本文の冒頭を表示
              the_excerpt();
              ?>
            </div>

            <div class="blog-readmore">
              <a href="<?php the_permalink(); ?>" class="readmore-btn">続きを読む &raquo;</a>
            </div>
          </article>

        <?php
        endwhile;
        wp_reset_postdata();
      else :
        ?>
        <p>現在、投稿された記事はありません。</p>
      <?php endif; ?>

    </div>
  </div>
</main>

<?php get_footer(); ?>