$(function() {
    // Detect AI
    $('#detect-form').on('submit', function(e) {
        e.preventDefault();
        const text = $('#detect-text').val();
        if (!text) return alert('Please enter text.');
        $.ajax({
            url: '/api/detect',
            method: 'POST',
            headers: { 'Authorization': localStorage.getItem('api_key') ? 'Bearer ' + localStorage.getItem('api_key') : '' },
            contentType: 'application/json',
            data: JSON.stringify({ text }),
            success: function(res) {
                $('#detect-result').html('<pre>' + JSON.stringify(res.data, null, 2) + '</pre>');
            },
            error: function(xhr) {
                $('#detect-result').text(xhr.responseJSON?.error || 'Error');
            }
        });
    });
    // Humanize
    $('#humanize-form').on('submit', function(e) {
        e.preventDefault();
        const text = $('#humanize-text').val();
        const level = $('#humanize-level').val();
        if (!text) return alert('Please enter text.');
        $.ajax({
            url: '/api/humanize',
            method: 'POST',
            headers: { 'Authorization': localStorage.getItem('api_key') ? 'Bearer ' + localStorage.getItem('api_key') : '' },
            contentType: 'application/json',
            data: JSON.stringify({ text, level }),
            success: function(res) {
                $('#humanize-result').html('<pre>' + JSON.stringify(res.data, null, 2) + '</pre>');
            },
            error: function(xhr) {
                $('#humanize-result').text(xhr.responseJSON?.error || 'Error');
            }
        });
    });
    // API Key Management
    function loadApiKeys() {
        $.ajax({
            url: '/api/dev/api-keys',
            method: 'GET',
            success: function(res) {
                const keys = res.api_keys || [];
                $('#api-key-list').empty();
                keys.forEach(k => {
                    $('#api-key-list').append('<li>' + k.key_name + ' <code>' + k.api_key_preview + '</code></li>');
                });
            }
        });
    }
    $('#create-api-key').on('click', function() {
        $.ajax({
            url: '/api/dev/api-keys',
            method: 'POST',
            contentType: 'application/json',
            data: JSON.stringify({ key_name: 'My Key' }),
            success: function(res) {
                localStorage.setItem('api_key', res.api_key);
                loadApiKeys();
                alert('API Key created and set!');
            }
        });
    });
    loadApiKeys();
});
