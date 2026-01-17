jQuery(document).ready(function ($) {
    $('#ai-spark-summarize-btn').on('click', function (e) {
        e.preventDefault();

        var $btn = $(this);
        var $loader = $('#ai-spark-loader');
        var $result = $('#ai-spark-summary-result');
        var $text = $('#ai-spark-summary-text');

        var content = '';
        var language = $('#ai-spark-language').val();
        if (language === 'No Translation (English)') language = '';

        if (typeof wp !== 'undefined' && wp.data && wp.data.select('core/editor')) {
            // Gutenberg
            content = wp.data.select('core/editor').getEditedPostContent();
        } else if (typeof tinymce !== 'undefined' && tinymce.get('content')) {
            // Classic Editor
            content = tinymce.get('content').getContent();
        } else {
            // Fallback for plain textarea
            content = $('#content').val();
        }

        if (!content) {
            alert('Please add some content to the post first.');
            return;
        }

        $btn.prop('disabled', true);
        $loader.show();
        $result.hide();

        $.post(ai_spark_params.ajax_url, {
            action: 'test_ai_summary', // Reusing the same handler for now
            text: content,
            target_language: language,
            nonce: ai_spark_params.nonce
        }, function (response) {
            $loader.hide();
            $btn.prop('disabled', false);

            if (response.success) {
                $text.html(response.data);
                $result.fadeIn();
            } else {
                alert('Error: ' + response.data);
            }
        });
    });
});
