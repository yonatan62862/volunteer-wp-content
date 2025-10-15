<?php
/**
 * Template part for displaying day card
 */

$day_number  = get_query_var('day_number');
$day_title   = get_query_var('day_title');
$day_summary = get_query_var('day_summary');
$day_image   = get_query_var('day_image');
?>

<article class="day-card" data-day="<?php echo esc_attr($day_number); ?>">
    
    <div class="day-card__badge">
        <span class="day-label"><?php _e('Day', 'volunteer-theme'); ?></span>
        <span class="day-number"><?php echo esc_html($day_number); ?></span>
    </div>
    
    <div class="day-card__content">
        
        <?php if ($day_image) : ?>
            <div class="day-card__image">
                <img src="<?php echo esc_url($day_image['sizes']['day-image'] ?? $day_image['url']); ?>" 
                     alt="<?php echo esc_attr($day_image['alt'] ?: $day_title); ?>"
                     loading="lazy">
            </div>
        <?php endif; ?>
        
        <div class="day-card__info">
            
            <?php if ($day_title) : ?>
                <h2 class="day-card__title">
                    <?php echo esc_html($day_title); ?>
                </h2>
            <?php endif; ?>
            
            <?php if ($day_summary) : ?>
                <div class="day-card__summary">
                    <?php echo volunteer_sanitize_output($day_summary); ?>
                </div>
            <?php endif; ?>
            
        </div>
        
    </div>
    
</article>