<?php

function preload() {
  $slidefiles= new WP_Query('post_type=post&post_status=publish');
        while ($slidefiles->have_posts()) { $slidefiles->the_post();
          //$video_ext = "avi mp4 mov ogv webM webm";
          $image_ext = "png jpg webP webp";
          $file = get_field('media_file');
          $file_url = $file['url'];
          $mime = wp_check_filetype($file['filename']);
          $file_ext = $mime['ext'];  
        
        if ( strpos($image_ext, $file_ext) !== false) {
            printf('<link rel="preload" href="%s" as="image"/>',$file_url);
        } 
      }
    }
?>