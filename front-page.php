<?php 
get_header(); ?>
<main>
  <video autoplay muted loop id="bgvid" class="btn-play">
    <source src="<?php echo get_stylesheet_directory_uri().'/img/offline.webm'; ?>" type='video/webm'>
  </video>
  <div id="stage" class="carousel slide carousel-fade" data-bs-pause="false">
    <div class="carousel-inner" role="listbox">
      <a href="#" class="btn-play" title="<?php _e('Tocar todos os slides','pmi'); ?>">
      <div class="text-center showms">
          <img src="<?php echo get_template_directory_uri().'/img/showms.svg'; ?>"><br />
          <span class="text-white"><?php _e('Clique na tela para tocar todos os slides','pmi'); ?><i class="fa-solid fa-play"></i></span><p class="copy text-white">2024 - <?php echo date("Y"); ?> &copy; Prefeitura de Itabirito. Todos os direitos reservados.</p>
      </div>
      </a>

      <script>
        jQuery(".btn-play").click(function () {
          var playid = jQuery(this).attr('id');
          jQuery().loadslide(playid);
          jQuery().videoInterval();
          jQuery('body').fullScreen(true);
          jQuery('body').attr('oncontextmenu', 'return false');
        });
      </script>

    </div>
    <span class="mod"></span>
  </div>
</main>

<?php get_footer(); ?>