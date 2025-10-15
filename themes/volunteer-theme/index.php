<?php get_header(); ?>

<section class="cta-section">
  <div class="cta-content">
    <h2 class="cta-title">Make a difference. Build community. Come home changed.</h2>
    <p class="cta-subtitle">
      Support communities who’ve endured unthinkable loss and ongoing conflict. 
      You’ll help rebuild, form deep connections, and walk away with a sense of purpose you’ll carry forever.
    </p>
    <a href="#" class="cta-button">View Trips</a>
  </div>

  <div class="cta-note">
    <p>Please note: This is a sample itinerary. Actual activities, locations, and timing will vary based on your trip organizer, placement, and current conditions on the ground.</p>
    <p>Refer to your Trip Organizer for your final itinerary, which is updated daily in coordination with local security and logistical teams.</p>
  </div>
</section>


<main class="itinerary-container">

  <?php
  $args = array(
    'post_type' => 'itinerary_day',
    'posts_per_page' => -1,
    'meta_key' => 'day_number',
    'orderby' => 'meta_value_num',
    'order' => 'ASC'
  );

  $days = new WP_Query($args);

  if ($days->have_posts()) :
    while ($days->have_posts()) : $days->the_post();

      $day_number = get_field('day_number');
      $day_title = get_field('day_title');
      $day_summary = get_field('day_summary');
      $day_image = get_field('day_image');
  ?>

<section class="itinerary-day">
  <div class="day-header">
    <div class="day-label">
      <span>Day <?php echo esc_html($day_number); ?></span>
    </div>
    <?php if ($day_image): ?>
      <div class="day-image">
        <img src="<?php echo esc_url($day_image['url']); ?>" alt="<?php echo esc_attr($day_title); ?>">
      </div>
    <?php endif; ?>
  </div>

  <div class="day-info">
    <h2 class="day-title"><?php echo esc_html($day_title); ?></h2>
    <p class="day-summary"><?php echo esc_html($day_summary); ?></p>
  </div>
</section>


  <?php
    endwhile;
    wp_reset_postdata();
  else :
    echo '<p>No itinerary days found.</p>';
  endif;
  ?>

</main>

<section class="final-cta">
  <p class="program-note">
    Programs are either 8 or 14 days. 14 Day programs follow the same structure for the two weeks.
  </p>

  <h3 class="journey-title">
    Ready to go? Start your journey now:
  </h3>

  <a href="#" class="apply-button">Apply Now</a>
</section>


<?php get_footer(); ?>
