function getDurationFromUrl(fileUrl) {
    var video = document.createElement('video');
    video.preload = 'metadata';
    video.src = fileUrl;

    video.onloadedmetadata = function () {
        var slidetime = Math.floor(video.duration, 'seconds');
        console.log(slidetime);
        var elem = document.querySelector('input[type="number"]');
        var range = document.querySelector('input[type="range"]');
        range.value = slidetime;
        elem.value = slidetime;
    };
}

jQuery('input[data-name="id"]').on('change', function(){
    var filetypes = ["avi", "mp4", "mov", "ogv", "webM", "webm"];
    var fileUrl = jQuery('a[data-name="filename"]').attr('href');
    var ext = fileUrl.split('.').pop();
   if(jQuery.inArray(ext, filetypes) !== -1) {
    getDurationFromUrl(fileUrl);
   }
});    