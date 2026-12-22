(function () {
    'use strict';

    // Confirm before any destructive form.
    document.querySelectorAll('form[data-confirm]').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            if (!window.confirm(form.getAttribute('data-confirm'))) {
                e.preventDefault();
            }
        });
    });

    // List view: instant search + category filter.
    var rows = document.querySelectorAll('#rows tr');
    if (rows.length) {
        var search = document.getElementById('search');
        var chips = document.querySelectorAll('#chips .chip');
        var empty = document.getElementById('no-match');
        var category = '';

        var apply = function () {
            var q = search.value.trim().toLowerCase();
            var shown = 0;
            rows.forEach(function (row) {
                var ok = (!category || row.dataset.cat === category) && (!q || row.dataset.title.indexOf(q) !== -1);
                row.hidden = !ok;
                if (ok) shown++;
            });
            empty.hidden = shown !== 0;
        };

        search.addEventListener('input', apply);
        chips.forEach(function (chip) {
            chip.addEventListener('click', function () {
                chips.forEach(function (c) { c.classList.remove('is-active'); });
                chip.classList.add('is-active');
                category = chip.dataset.cat;
                apply();
            });
        });
    }

    // Editor view.
    var form = document.getElementById('editor-form');
    if (form && window.tinymce) {
        var dirty = false;
        var submitting = false;

        // Send an image to upload.php; calls done(url) or fail(message).
        var csrf = document.querySelector('meta[name="csrf-token"]').content;
        var upload = function (file, name, done, fail) {
            var data = new FormData();
            data.append('csrf', csrf);
            data.append('file', file, name);
            fetch('upload.php', { method: 'POST', body: data, credentials: 'same-origin' })
                .then(function (r) { return r.json(); })
                .then(function (json) { json.location ? done(json.location) : fail(json.error || '上傳失敗'); })
                .catch(function () { fail('上傳失敗，請檢查網路後再試一次'); });
        };

        tinymce.init({
            selector: '#content',
            language: 'zh_TW',
            language_url: '../tinymce/js/tinymce/langs/zh_TW.js',
            height: 460,
            plugins: 'link lists image table code paste autolink fullscreen charmap media',
            toolbar: 'undo redo | bold italic underline | alignleft aligncenter alignright | bullist numlist | link image media table | code fullscreen',
            relative_urls: false,
            convert_urls: false,
            image_dimensions: false,
            // Images pasted or dragged into the text are uploaded too.
            paste_data_images: true,
            images_upload_handler: function (blobInfo, success, failure) {
                upload(blobInfo.blob(), blobInfo.filename(), success, failure);
            },
            // The "browse" button in the image dialog: pick a photo, upload it, fill in its URL.
            file_picker_types: 'image',
            file_picker_callback: function (callback) {
                var input = document.createElement('input');
                input.type = 'file';
                input.accept = 'image/*';
                input.onchange = function () {
                    var file = input.files[0];
                    if (!file) return;
                    upload(file, file.name, function (url) { callback(url, { alt: '' }); }, function (msg) { alert(msg); });
                };
                input.click();
            },
            setup: function (editor) {
                editor.on('change keyup', function () { dirty = true; });
            }
        });

        form.addEventListener('input', function () { dirty = true; });
        form.addEventListener('submit', function () {
            submitting = true;
            tinymce.triggerSave();
        });
        window.addEventListener('beforeunload', function (e) {
            if (dirty && !submitting) {
                e.preventDefault();
                e.returnValue = '';
            }
        });
    }
})();
