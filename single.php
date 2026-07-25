<?php get_header(); ?>

<main class="main-content">
  <div class="page-header">
    <div class="container">
      <h1>ブログ詳細</h1>
      <p>Blog Detail</p>
    </div>
  </div>

  <div class="container blog-page-container">
    <div class="blog-card">
      <?php if (have_posts()) : while (have_posts()) : the_post(); ?>

          <div class="blog-meta">
            <?php
            $category = get_the_category();
            if (!empty($category)) {
              echo '<span class="blog-category">' . esc_html($category[0]->name) . '</span>';
            }
            ?>
            <span class="blog-date"><?php echo get_the_date('Y.m.d'); ?></span>
          </div>

          <h1 class="blog-title"><?php the_title(); ?></h1>

          <div class="blog-content">
            <?php the_content(); ?>
          </div>

          <!-- ▼ ここに本文の下一番最後の部分としてアイキャッチ画像を追加 ▼ -->
          <?php if (has_post_thumbnail()) : ?>
            <div class="blog-thumbnail-bottom" style="margin-top: 30px;">
              <?php the_post_thumbnail('large'); ?>
            </div>
          <?php endif; ?>

      <?php endwhile;
      endif; ?>
    </div>
  </div>
</main>

<?php get_footer(); ?>