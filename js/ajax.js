var $ = jQuery.noConflict();
var timer; // Global timer variable for single slide checking
var $carousel; // Global carousel reference

jQuery.fn.exists = function (callback) {
  var args = [].slice.call(arguments, 1);
  if (this.length) {
    callback.call(this, args);
  }
  return this;
};

// Checa se tá offline
Offline.options = {
  // to check the connection status immediatly on page load.
  checkOnLoad: false,

  // to monitor AJAX requests to check connection.
  interceptRequests: true,

  // to automatically retest periodically when the connection is down (set to false to disable).
  reconnect: {
    // delay time in seconds to wait before rechecking.
    initialDelay: 3,

    // wait time in seconds between retries.
    delay: 10
  },

  // to store and attempt to remake requests which failed while the connection was down.
  requests: true
};

//Checa novos slides
jQuery.fn.checknew = function (prevMod) {
  // Só checa novos slides se estiver online
  if (Offline.state === 'down') {
    // Se estiver offline, apenas continua o ciclo do carousel
    $carousel.carousel('cycle');
    return;
  }
  
  jQuery.ajax({
    url: ajax_post.ajaxurl,
    type: 'POST',
    data: {
      'action': 'get_last',
      'prevmod': prevMod,
    },
    datatype: JSON
  }).done(function (last) {
    var last = jQuery.parseJSON(last);
    var ids = (last.ids);
    var newlast = (last.mod);
    var slides = (last.slides);
    
    //Se as datas forem diferentes, joga os slides fora e carrega os novos
    if (newlast !== prevMod) {
      jQuery.each(ids, function (index, value) {
        jQuery('#' + value).remove();
      });
      $container.prepend(slides);
      $span.empty().html(newlast);
    }

    //Checa se 0 está entre as ids e remove se estiver
    if (jQuery.inArray('0', ids) !== -1) {
      jQuery('#0').remove();
    }

    
    let totalItems = jQuery('.carousel-item').length;
    if (totalItems > 1) {
      if (typeof timer !== 'undefined') {
        jQuery().killtimer();
      }
      // Remove loop attribute when transitioning from single to multiple slides
      jQuery('.active video').removeAttr('loop');
      if(jQuery('.active').length == 0) {
        jQuery('.carousel-item:nth-child(1)').addClass('active');
      }
      jQuery('.active video').initVideo().unmuteVideo().playVideo();
    } else {
      jQuery('.active video').attr('loop', 'true');
      jQuery().checkone();
    }
  }).fail(function() {
    // Em caso de falha na requisição, continua tocando os slides existentes
    $carousel.carousel('cycle');
  }).always(function () {
    $carousel.carousel('cycle');
  });
}

// Carregar o slideshow
jQuery.fn.loadslide = function () {
  var lastmod;
  $carousel = jQuery('#stage');
  $container = jQuery('.carousel-inner');
  $first = jQuery('.carousel-item:child(1)');
  $container.empty().removeClass('simplays').addClass('loading');
  $span = jQuery('span.mod');
  jQuery.ajax({
    url: ajax_post.ajaxurl,
    type: 'POST',
    data: {
      'action': 'get_the_content',
    },
    datatype: JSON
  }).done(function (response) {
    var data = jQuery.parseJSON(response);
    var orientacao = data.orientacao;
    lastmod = data.last;
    if(orientacao == '270deg') {
      $carousel.addClass('counterclockwise');
    } 
    if (orientacao == '90deg') {
      $carousel.addClass('clockwise');
    }
    $container.empty().removeClass('loading').append(data.slides);
    $span.empty().html(lastmod);
    $first = jQuery('.carousel-item:nth-child(1)');
    $first.addClass('active');
    jQuery('video').initVideo();
    jQuery('.active video').playVideo();
    let totalItems = jQuery('.carousel-item').length;
    if (totalItems == 1) {
      jQuery().checkone();
      jQuery('.active video').attr('loop', 'true');
    } else {
      $carousel.carousel('cycle');
    }
  });
}

// Iniciar o timer, se houver apenas um slide
jQuery.fn.checkone = function () {
  var interval = jQuery('.carousel-item').attr('data-bs-interval');
      var timer = setInterval(function(){
        var prevMod = jQuery('span.mod').text();
        jQuery().checknew(prevMod);
      },interval);
    }

// Matar o timer
jQuery.fn.killtimer = function () {
  jQuery('.active video').removeAttr('loop');
  jQuery('#0').remove();
  clearInterval(timer);
}


// Script to check if the carousel has finished
jQuery(document).ready(function(){
  jQuery('#stage').on('slid.bs.carousel', function() {
  
    $videos = jQuery('#stage video');
    
    jQuery.each($videos,function(){
      $videos.stopVideo().muteVideo();
    });
  
    jQuery('.active video').initVideo().unmuteVideo().playVideo();
  
    let totalItems = jQuery('.carousel-item').length;
    let currentIndex = jQuery('div.active').index() + 1;
    if (currentIndex == totalItems) {
      var slTime = jQuery('div.active').attr('data-bs-interval');
      var timeout = setTimeout(function(){
        // Se estiver offline, apenas reinicia o carousel sem pausar
        if (Offline.state === 'down') {
          jQuery('#stage').carousel(0); // Volta para o primeiro slide
        } else {
          jQuery('#stage').carousel('pause');
          var prevMod = jQuery('span.mod').text();
          jQuery().checknew(prevMod);
        }
      }, slTime);
    }
  });
});

// Timer global para o bgvid
var bgvidTimer;

jQuery.fn.videoInterval = function() {
  // Limpa o timer anterior se existir
  if (typeof bgvidTimer !== 'undefined') {
    clearInterval(bgvidTimer);
  }
  
  // Toca o vídeo imediatamente
  jQuery('#bgvid').playVideo();
  
  // Configura intervalo para tocar a cada 5 minutos (300000ms)
  // Isso mantém a TV ativa sem sobrecarregar o sistema
  bgvidTimer = setInterval(function(){
    var bgvideo = document.getElementById('bgvid');
    if (bgvideo) {
      // Verifica se o vídeo está pausado e toca novamente
      if (bgvideo.paused) {
        jQuery('#bgvid').playVideo();
      }
      // Garante que está no loop
      if (!bgvideo.loop) {
        bgvideo.loop = true;
      }
    }
  }, 300000); // 5 minutos
}