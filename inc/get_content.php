<?php 

function slideContent() {
    $order=0;
  while ($query->have_posts()) : $query->the_post();
    $interval = get_field('duracao');
    $file = get_field('media_file');
    $file_url = $file['url'];
    $mime = wp_check_filetype($file['filename']);
    $file_ext = $mime['ext'];
    $slide_title = get_the_title();
  
    if ( $order==0 && strpos($video_ext, $file_ext) !== false) {
      $slide = sprintf("<div class='carousel-item active' data-bs-interval='%u000'><video playsinline autoplay muted src='%s' type='video/%s' alt='%s'></video></div>",$interval,$file_url,$file_ext,$slide_title);
      } elseif ( $order==0 && strpos($image_ext, $file_ext) !== false) {
      $slide = sprintf("<div class='carousel-item active' data-bs-interval='%u000'><img src='%s' class='w-100 d-block' alt='%s'></div>",$interval,$file_url,$slide_title);
    } elseif ( $order!=0 && strpos($video_ext, $file_ext) !== false) {
      $slide = sprintf("<div class='carousel-item' data-bs-interval='%u000'><video playsinline autoplay muted src='%s' type='video/%s' alt='%s'></video></div>",$interval,$file_url,$file_ext,$slide_title);
    } elseif ( $order!=0 && strpos($image_ext, $file_ext) !== false) {
      $slide = sprintf("<div class='carousel-item' data-bs-interval='%u000'><img src='%s' class='w-100 d-block' alt='%s'></div>",$interval,$file_url,$slide_title);
    }

    $order++;
    array_push($slides,$slide);
    endwhile;
    $data['slides'] = $slides;
    $data['last'] = $lastmod;
    $data['number'] = $numberOfPosts;
    echo json_encode($data);
    exit;
    die();
}