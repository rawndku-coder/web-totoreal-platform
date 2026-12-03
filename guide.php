<?php
/** Language guide pages (children of the Tutorials page). Loaded by template_include in functions.php */
get_header();
get_template_part( 'template-parts/guides/' . get_post_field( 'post_name' ) );
get_footer();
