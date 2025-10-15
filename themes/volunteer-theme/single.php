<?php get_header(); ?>

<main class="container" style="max-width: 800px; margin: 0 auto; padding: 40px 20px;">

  <?php
  if (have_posts()) :
    while (have_posts()) : the_post();

      $day_number = get_field('day_number');
      $day_title = get_field('day_title');
      $day_summary = get_field('day_summary');
      $day_image = get_field('day_image');
  ?>
      <article class="itinerary-single">
        <?php if ($day_image): ?>
          <img src="<?php echo esc_url($day_image['url']); ?>" alt="<?php echo esc_attr($day_image['alt']); ?>" style="width:100%; border-radius:10px; margin-bottom:20px;">
        <?php endif; ?>

        <h1>Day <?php echo esc_html($day_number); ?> – <?php echo esc_html($day_title); ?></h1>
        <p><?php echo esc_html($day_summary); ?></p>

        <a href="<?php echo esc_url(home_url('/')); ?>" style="display:inline-block; margin-top:30px;">← Back to Itinerary</a>
      </article>

  <?php
    endwhile;
  else :
    echo '<p>No itinerary details found.</p>';
  endif;
  ?>

</main>

<?php get_footer(); ?>
