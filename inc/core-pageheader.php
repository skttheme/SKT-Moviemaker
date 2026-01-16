<?php if(is_page()){ ?>
<?php
$hidepageheader = get_theme_mod('hide_header_image');
?>

<?php 
if( $hidepageheader == '') {
?>
<div class="inner_header_banner_full">
<div class="inner_header_banner">
<?php
if (has_post_thumbnail()){ ?>
  <div class="page_head">
    <?php the_post_thumbnail(); ?>
    <div class="cattitle_wrap">
        <div class="container">
        	<h1><?php the_title(); ?></h1>
        </div>
    </div>
  </div>
  <div class="bottomdivider"></div>
  <?php } else { ?> 
  <div class="page_head">  
    <img src="<?php echo esc_url(get_theme_mod('page_header_image', get_stylesheet_directory_uri().'/images/title_bar_bg.jpg')); ?>">   
    <div class="cattitle_wrap">
        <div class="container">
        	<h1><?php the_title(); ?></h1>
        </div>
    </div>
  </div> 
  <div class="bottomdivider"></div>
  <?php } ?>
</div>  
</div>
<?php } ?>
<?php } ?>

<?php if (is_single()) {?>
<?php
$hidepostheader = get_theme_mod('hide_post_header_image');
?>
<?php 
if( $hidepostheader == '') {
?>
<div class="inner_header_banner_full">
<div class="inner_header_banner">
<?php
if (has_post_thumbnail()){ ?>
  <div class="page_head">
    <?php the_post_thumbnail(); ?>
    <div class="cattitle_wrap">
        <div class="container">
        	<h1><?php the_title(); ?></h1>
        </div>
    </div>
  </div>
  <div class="bottomdivider"></div>
  <?php } else { ?>
  <div class="page_head">
   <img src="<?php echo esc_url(get_theme_mod('post_header_image', get_stylesheet_directory_uri().'/images/title_bar_bg.jpg')); ?>">   
    <div class="cattitle_wrap">
        <div class="container">
        	<h1><?php the_title(); ?></h1>
        </div>
    </div>
  </div>
  <div class="bottomdivider"></div>
  <?php } ?>
</div>  
</div>
<?php } ?>
<?php } ?>


<?php if (is_category() || is_archive()) { ?>
<?php
$hidepostheader = get_theme_mod('hide_post_header_image');
?>
<?php 
if( $hidepostheader == '') {
?>
<div class="inner_header_banner_full">
<div class="inner_header_banner">
  <div class="page_head">
    <img src="<?php echo esc_url(get_theme_mod('post_header_image', get_stylesheet_directory_uri().'/images/title_bar_bg.jpg')); ?>">  
    <div class="cattitle_wrap">
    <?php if ( class_exists( 'WooCommerce' ) ) {
		if(is_shop()) {
			?><h1><?php woocommerce_page_title(); ?></h1><?php
		}else{
		?><h1><?php the_archive_title(); ?></h1><?php	
		}
	}else{ ?>
    <h1><?php the_archive_title(); ?></h1>
    <?php } ?>	
      </div>
  </div>
  <div class="bottomdivider"></div>
</div> 
</div> 
<?php } ?>
<?php } ?>