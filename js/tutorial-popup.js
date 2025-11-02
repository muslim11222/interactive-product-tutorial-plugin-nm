jQuery(document).ready(function($) {
    // টিউটোরিয়াল বক্স দেখাও
    $('#ipt-tutorial-box').fadeIn();

    // Close বাটন
    $('#ipt-close-btn').on('click', function() {
        $('#ipt-tutorial-box').fadeOut();
        $('#ipt-modal-overlay').hide();
        $('#ipt-video-iframe').attr('src', ''); // Clear iframe src
    });

    // Close Video Modal
    $('#ipt-close-video').on('click', function() {
        $('#ipt-modal-overlay').fadeOut();
        $('#ipt-video-iframe').attr('src', ''); // Clear iframe src
    });

    // View Video বাটন
    $('#ipt-view-video-btn').on('click', function() {
        var videoUrl = $(this).data('video');
        

        if (!videoUrl) {
            console.error('No video URL provided.');
            alert('ভিডিও URL সেট করা হয়নি।');
            return;
        }

        // Check if it's a YouTube URL
        if (videoUrl.includes('youtube.com') || videoUrl.includes('youtu.be')) {
            // Convert to embed URL
            var embedUrl = videoUrl.replace('watch?v=', 'embed/').replace('youtu.be/', 'youtube.com/embed/');
            console.log('Converted to embed URL:', embedUrl);
            $('#ipt-video-iframe').attr('src', embedUrl);
        } else {
            // For direct video files, use video element
            $('#ipt-video source').attr('src', videoUrl);
            console.log('Video source set to:', videoUrl);

            var videoElement = $('#ipt-video')[0];
            videoElement.load();
            console.log('Video load() called.');

            // Add error event listener
            videoElement.addEventListener('error', function(e) {
                console.error('Video error:', e);
                alert('ভিডিও লোড করতে সমস্যা হয়েছে। URL চেক করুন।');
            });

            // Attempt to play
            videoElement.play().then(function() {
                console.log('Video play() succeeded.');
            }).catch(function(error) {
                console.error('Video play() failed:', error);
                alert('ভিডিও প্লে করতে সমস্যা হয়েছে। ব্রাউজার সেটিংস চেক করুন।');
            });
        }

        $('#ipt-modal-overlay').fadeIn();
    });
});
