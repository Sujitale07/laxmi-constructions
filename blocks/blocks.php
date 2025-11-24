<?php
/**
 * Register ACF blocks.
 *
 * @package Custom
 */
add_action('acf/init', 'my_acf_init');
function my_acf_init() {
    
    // check function exists
    if( function_exists('acf_register_block') ) {
        
        acf_register_block(array(
            'name'              => 'hero-slider',
            'title'             => __('Hero Slider'),
            'description'       => __('A custom Slider block.'),
            'render_callback'   => 'my_acf_block_render_callback',
            'category'          => 'formatting',
            'icon'              => 'paperclip',
            'keywords'          => array( 'slider', 'hero', 'custom' ),
        ));

        // Homepage About us Section
        acf_register_block(array(
            'name'              => 'about-us-section',
            'title'             => __('Hero About Us'),
            'description'       => __('A custom Hero About Us block.'),
            'render_callback'   => 'my_acf_block_render_callback',
            'category'          => 'formatting',
            'icon'              => 'paperclip',
            'keywords'          => array( 'about us', 'hero', 'custom' ),
        ));

        // Homepage About us Section
        acf_register_block(array(
            'name'              => 'project-showcase',
            'title'             => __('Hero Project Showcase'),
            'description'       => __('A custom Hero Project Showcase block.'),
            'render_callback'   => 'my_acf_block_render_callback',
            'category'          => 'formatting',
            'icon'              => 'paperclip',
            'keywords'          => array( 'Project Showcase', 'hero', 'custom' ),
        ));


        acf_register_block(array(
            'name'              => 'our-sector',
            'title'             => __('Our Sector Showcase'),
            'description'       => __('A custom Our Sector Showcase block.'),
            'render_callback'   => 'my_acf_block_render_callback',
            'category'          => 'formatting',
            'icon'              => 'paperclip',
            'keywords'          => array( 'Our Sector', 'hero', 'custom' ),
        ));


        acf_register_block(array(
            'name'              => 'our-way',
            'title'             => __('Our Way '),
            'description'       => __('A custom Way block.'),
            'render_callback'   => 'my_acf_block_render_callback',
            'category'          => 'formatting',
            'icon'              => 'paperclip',
            'keywords'          => array( 'Our Way', 'hero', 'custom' ),
        ));

        acf_register_block(array(
            'name'              => 'our-services',
            'title'             => __('Our Services '),
            'description'       => __('A custom Our Services block.'),
            'render_callback'   => 'my_acf_block_render_callback',
            'category'          => 'formatting',
            'icon'              => 'paperclip',
            'keywords'          => array( 'Our Services', 'hero', 'custom' ),
        ));
      
    }
}

function my_acf_block_render_callback( $block ) {
    
    // convert name ("acf/testimonial") into path friendly slug ("testimonial")
    $slug = str_replace('acf/', '', $block['name']);
    
    // include a template part from within the "template-parts/block" folder
    if( file_exists( get_theme_file_path("/blocks/lc-{$slug}/template.php") ) ) {
        include( get_theme_file_path("/blocks/lc-{$slug}/template.php") );
    }
}

?>
