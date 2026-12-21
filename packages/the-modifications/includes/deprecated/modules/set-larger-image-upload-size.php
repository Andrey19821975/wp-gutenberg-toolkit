<?php
add_filter( 'max_srcset_image_width', 'the_modifications_get_image_max_width' );
add_filter( 'big_image_size_threshold', 'the_modifications_get_image_max_width' );
