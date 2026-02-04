<?php 
get_header(); ?>

<style>
</style>
<main>
  <video autoplay controls style="position: fixed; top: 0; left: 0; width: 1920px; height: 1080px;">
    <source src='<?php echo '"'.get_theme_file_uri().'/img/offblack.webm"' ?>' type='video/webm'>
    <p>O vídeo não é suportado.</p>
  </video>
  <div id="stage" class="carousel slide carousel-fade" data-bs-pause="false">

    <div class="carousel-inner" role="listbox">
      <div class="text-center simplays">
        <p class="mt-auto mx-auto">
          <img src="<?php echo get_template_directory_uri().'/img/simplays.svg'; ?>"><br />
          <a href="#" class="btn-play" title="<?php _e('Tocar todos os slides','pmi'); ?>"><i class="fa-solid fa-play"></i></a></p>
        <p class="copy text-white mt-auto mb-3">2024 - <?php echo date("Y"); ?> &copy; Disaine/Simplays. Todos os direitos reservados.</p>
      </div>

      <script>
        jQuery(".btn-play").click(function () {
          var playid = jQuery(this).attr('id');
          jQuery().loadslide(playid);
          jQuery('body').fullScreen(true);
          jQuery('body').attr('oncontextmenu', 'return false');
        });
      </script>

    </div>
    <span class="mod"></span>
  </div>
</main>

<?php get_footer(); ?>