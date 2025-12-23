<?php
/*
Template Name: Resource Center Categories
*/

remove_action( 'genesis_loop', 'genesis_do_loop' );
add_action( 'genesis_loop', 'custom_genesis_standard_loop' );

remove_action( 'genesis_after_content', 'genesis_get_sidebar' );


function custom_genesis_standard_loop() {

	printf( '<section class="subpage-container"><div class="wrap">' );

		echo '<div class="three-fourths first"><h2>Browse By Topic</h2>';

		//* Use old loop hook structure if not supporting HTML5
		if ( ! genesis_html5() ) {
			genesis_legacy_loop();
			return;
		}

		if ( have_posts() ) :

			do_action( 'genesis_before_while' );
			while ( have_posts() ) : the_post();

				do_action( 'genesis_before_entry' );

				$args = array(
       'type'                     => 'resource_center',
       'child_of'                 => 0,
       'parent'                   => '',
       'orderby'                  => 'name',
       'order'                    => 'ASC',
       'hide_empty'               => 1,
       'hierarchical'             => 1,
       'taxonomy'                 => 'resource_center_category',
       'pad_counts'               => false );
       $categories = get_categories($args);
       echo '<ul>';

       foreach ($categories as $category) {
         $url = get_term_link($category);?>
          <li><a href="<?php echo $url;?>"><?php echo $category->name; ?></a></li>
         <?php
       }
       echo '</ul>';

				do_action( 'genesis_after_entry' );

			endwhile; //* end of one post
			do_action( 'genesis_after_endwhile' );

		else : //* if no posts exist
			do_action( 'genesis_loop_else' );
		endif; //* end loop

		echo '</div>';

		echo '<div class="one-fourth sidebar sidebar-alt widget-area">'; 
			dynamic_sidebar( 'resource-sidebar' );
		echo '</div>';

	echo '</div></section>';

}
//* Remove edit link
add_filter( 'genesis_edit_post_link' , '__return_false' );
genesis();