<?php
// Load header from parent theme
get_header();
?>

<!-- Announcement Bar Section -->
<?php if (get_field('announcement_text')): ?>
  <div class="announcement-bar">
    <?php echo esc_html(get_field('announcement_text')); ?>
  </div>
<?php endif; ?>

<!-- Hero Banner Section -->
<?php
$image = get_field('banner_image');
?>
<div class="hero-banner">
  <?php if ($image): ?>
    <img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt']); ?>" />
  <?php endif; ?>
  <h1><?php the_field('banner_heading'); ?></h1>
  <p><?php the_field('banner_subheading'); ?></p>
  <a href="<?php the_field('banner_button_link'); ?>">
    <?php the_field('banner_button_text'); ?>
  </a>
</div>

<!-- Brand Logos Section (multiple image fields for free ACF version) -->
<div class="brand-logos">
  <?php for ($i = 1; $i <= 4; $i++): ?>
    <?php $logo = get_field('brand_logo_' . $i); ?>
    <?php if ($logo): ?>
      <img src="<?php echo esc_url($logo['url']); ?>" alt="Brand Logo <?php echo $i; ?>" />
    <?php endif; ?>
  <?php endfor; ?>
</div>

<!-- New Arrivals Section -->
<div class="new-arrivals">
  <?php 
  for ($i = 1; $i <= 2; $i++) {
    $product = get_field('new_arrival_' . $i); 
    if ($product):
      echo '<div class="arrival-card">';
      // Product image
      echo get_the_post_thumbnail($product, 'medium');
      // Product title/name
      echo '<h3>' . get_the_title($product) . '</h3>';
      // Product short description (excerpt)
      echo '<p>' . get_post_field('post_excerpt', $product) . '</p>';
      // Product price (WooCommerce function)
      $price = get_post_meta($product->ID, '_price', true);
      if ($price) {
        if (function_exists('wc_price')) {
          echo '<p>' . wc_price($price) . '</p>';
        } else {
          echo '<p>₹' . $price . '</p>';
        }
      }
      // Product link button
      echo '<a href="' . get_permalink($product) . '" class="btn">View Product</a>';

      echo '</div>'; // End product card
    endif; 
  }
  ?>
</div>

<?php
// Load footer from parent theme
get_footer();
?>
