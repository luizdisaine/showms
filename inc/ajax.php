<?php
function ajax_get_last() {
  $last = array();
  $slides = array();
  $ids = array();
  $video_ext = "avi mp4 mov ogv webM webm";
  $image_ext = "png jpg webP webp";
  $ultimadata = date('Y-m-d H:i:s', strtotime($_POST['prevmod']));
  $new = array(    
    'post_type' => 'post',
    'post_status' => 'publish',
  );

  $newposts = new WP_query($new);

  if ($newposts->have_posts()) { 
  while ($newposts->have_posts( )){  $newposts->the_post();
    $post_time = get_post_modified_time('Y-m-d H:i:s',true);
    $id = get_the_ID();
    $interval = get_field('duracao');
    $file = get_field('media_file');
    $file_url = $file['url'];
    $mime = wp_check_filetype($file['filename']);
    $file_ext = $mime['ext'];
    $slide_title = get_the_title();
    if ($post_time >= $ultimadata) {
      if ( strpos($video_ext, $file_ext) !== false) {
        $slide = sprintf("<div class='carousel-item' id='%s' data-bs-interval='%u000'><video preload='auto' alt='%s'><source src='%s' type='video/%s'><p>O vídeo não é suportado.</p></video></div>",$id,$interval,$slide_title,$file_url,$file_ext);
      } elseif ( strpos($image_ext, $file_ext) !== false) {
        $slide = sprintf("<div class='carousel-item image' id='%s' data-bs-interval='%u000'><img src='%s' class='w-100 d-block' alt='%s'></div>",$id,$interval,$file_url,$slide_title);
      }

      array_push($ids,$id);
      array_push($slides,$slide);
      wp_reset_postdata();
    }
  }
  } else {
    $slide = "<div class='carousel-item active' id='0' data-bs-interval='5000'><p>Ainda não há slides neste stream.</p></div>";
    array_push($slides,$slide);
  }

  $delargs = array(
    'post_type' => 'post',
    'post_status' => array('pending','draft','trash'),
    'order' => 'DESC',
  );
  $deleted = new WP_Query($delargs);

  while ($deleted->have_posts()) { $deleted->the_post();
    $del = get_the_ID();
    array_push($ids,$del);
    wp_reset_postdata();
  }

  $trashmod = '';
  if (!empty($ids)) {
    $trashmod = get_post_modified_time('Y-m-d H:i:s', false, $ids[count($ids)-1]);
  }
  $modified = get_lastpostmodified('blog','post');

  if($trashmod && $trashmod > $modified) {
    $modified = $trashmod;
  }

  $last['ids'] = $ids;
  $last['mod'] = $modified;
  $last['slides'] = $slides;
  echo json_encode($last);
  die();
}
add_action( 'wp_ajax_get_last', 'ajax_get_last' );
add_action( 'wp_ajax_nopriv_get_last', 'ajax_get_last' );


// Function Call by the AJAX request from portfolio posts on homepage
function ajax_get_the_content() {
  $sl_args = array(
    'post_type' => 'post',
    'post_status' => 'publish',
  );
  
  $query = new WP_Query($sl_args);
  $data = array();
  $slides = array();
  $video_ext = "avi mp4 mov ogv webM webm";
  $image_ext = "png jpg webP webp";
  $modified = get_lastpostmodified('blog','post');
  $orientacao = get_field('orientacao','options');
  if ($query->have_posts()) {
  while ($query->have_posts()) : $query->the_post();
    $id = get_the_ID();
    $interval = get_field('duracao');
    $file = get_field('media_file');
    $file_url = $file['url'];
    $mime = wp_check_filetype($file['filename']);
    $file_ext = $mime['ext'];
    $slide_title = get_the_title();
  
    if (strpos($video_ext, $file_ext) !== false) {
      $slide = sprintf("<div class='carousel-item' id='%s' data-bs-interval='%u000'><video preload='auto' alt='%s'><source src='%s' type='video/%s'><p>O vídeo não é suportado.</p></video></div>",$id,$interval,$slide_title,$file_url,$file_ext);
    } elseif (strpos($image_ext, $file_ext) !== false) {
      $slide = sprintf("<div class='carousel-item image' id='%s' data-bs-interval='%u000'><img src='%s' class='w-100 d-block' alt='%s'></div>",$id,$interval,$file_url,$slide_title);
    }
    array_push($slides,$slide);
    wp_reset_postdata();
    endwhile;
  } else {
    $slide = "<div class='carousel-item' id='0' data-bs-interval='5000'><p>Ainda não há slides neste stream.</p></div>";
    array_push($slides,$slide);
  }
    $data['slides'] = $slides;
    $data['last'] = $modified;
    $data['orientacao'] = $orientacao;
    echo json_encode($data);
    exit;
    die();
}
add_action( 'wp_ajax_get_the_content', 'ajax_get_the_content' );
add_action( 'wp_ajax_nopriv_get_the_content', 'ajax_get_the_content' );

function ajax_get_rssfeed() {
  $rss = fetch_feed('https://www.simplays.com/feed/');
  $maxitems = 0;
  if (!is_wp_error($rss)) {
    $maxitems = $rss->get_item_quantity(5);
    $rss_items = $rss->get_items(0, $maxitems);
  }
  $rss_data = array();
  $rss_data['maxitems'] = $maxitems;
  $rss_data['items'] = array();
  if ($maxitems == 0) {
    $rss_data['items'][] = '<li>'.__('Não há itens para mostrar','pmi').'</li>';
  } else {
    foreach ($rss_items as $item) {
      $rss_data['items'][] = '<li><a href="'.esc_url($item->get_permalink()).'" title="'.__('Publicado em ','pmi').$item->get_date('j F Y | g:i a').'">'.esc_html($item->get_title()).'</a></li>';
    }
  }
  echo json_encode($rss_data);
  die();
}
add_action( 'wp_ajax_get_rssfeed', 'ajax_get_rssfeed' );
add_action( 'wp_ajax_nopriv_get_rssfeed', 'ajax_get_rssfeed' );