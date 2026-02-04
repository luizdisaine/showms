$videoload = jQuery("active video");
$videoload.on('loadeddata', function() {
    // Video is loaded and ready to play
    console.log("Video is loaded!");
});