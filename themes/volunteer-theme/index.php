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

  <form method="get" class="itinerary-filters" action="">
    <input type="text" name="s" placeholder="Search itinerary..." value="<?php echo get_search_query(); ?>">

    <?php
    $categories = get_terms(array('taxonomy' => 'itinerary_category', 'hide_empty' => false));
    ?>
    <select name="itinerary_category">
      <option value="">All Categories</option>
      <?php foreach ($categories as $cat): ?>
      <option value="<?php echo esc_attr($cat->slug); ?>" 
      <?php selected(isset($_GET['itinerary_category']) ? $_GET['itinerary_category'] : '', $cat->slug); ?>>
          <?php echo $cat->name; ?>
        </option>
      <?php endforeach; ?>
    </select>

    <?php
    $regions = get_terms(array('taxonomy' => 'itinerary_region', 'hide_empty' => false));
    ?>
    <select name="itinerary_region">
      <option value="">All Regions</option>
      <?php foreach ($regions as $region): ?>
      <option value="<?php echo esc_attr($region->slug); ?>" 
      <?php selected(isset($_GET['itinerary_region']) ? $_GET['itinerary_region'] : '', $region->slug); ?>>
          <?php echo $region->name; ?>
        </option>
      <?php endforeach; ?>
    </select>

    <button type="submit">Filter</button>
  </form>


  <?php
$args = array(
  'post_type' => 'itinerary_day',
  'posts_per_page' => -1,
  'meta_key' => 'day_number',
  'orderby' => 'meta_value_num',
  'order' => 'ASC',
);

if (!empty($_GET['s'])) {
  $args['s'] = sanitize_text_field($_GET['s']);
}

if (!empty($_GET['itinerary_category'])) {
  $args['tax_query'][] = array(
    'taxonomy' => 'itinerary_category',
    'field'    => 'slug',
    'terms'    => sanitize_text_field($_GET['itinerary_category']),
  );
}

if (!empty($_GET['itinerary_region'])) {
  $args['tax_query'][] = array(
    'taxonomy' => 'itinerary_region',
    'field'    => 'slug',
    'terms'    => sanitize_text_field($_GET['itinerary_region']),
  );
}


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
