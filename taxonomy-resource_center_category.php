<?php

remove_action( 'genesis_before_loop', 'genesis_do_date_archive_title' );


remove_action( 'genesis_loop', 'genesis_do_loop' );
add_action( 'genesis_loop', 'custom_genesis_standard_loop' );

remove_action( 'genesis_after_content', 'genesis_get_sidebar' );


function custom_genesis_standard_loop() {

	printf( '<section class="subpage-container"><div class="wrap">' );

		echo '<div class="three-fourths first">'; ?>


    <?php

		if ( have_posts() ) : ?>

            <table width="100%" border="0" cellspacing="5" cellpadding="5">
            <thead>
            <tr>
                <th>Title</th>
                <th>Creator</th>
            </tr>
            </thead>
            <tbody>


        <?php

			do_action( 'genesis_before_while' );
			while ( have_posts() ) : the_post();

				do_action( 'genesis_before_entry' );

			    ?>

                    <tr>
                      <td><a href="<?php the_permalink() ?>"><?php the_title() ?></a></td>
                      <td><?php the_field('resource_center_author'); ?></td>
                    </tr>

                <?php

				do_action( 'genesis_after_entry' );

			endwhile; //* end of one post

            echo '</tbody></table>';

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