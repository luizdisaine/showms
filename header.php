<!doctype html>
<html lang="pt_BR">

<head>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta charset="<?php bloginfo( 'charset' ); ?>" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
  <?php wp_head(  );
    $posts = get_posts();
    if ($posts) {
      preload();
    }
    ?>
  
</head>

<body <?php body_class( 'simplays' ); ?> oncontextmenu=”return false;” >