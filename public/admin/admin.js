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
    if (form) {
        var message = document.getElementById('editor-message');
        var saveButton = form.querySelector('[type=submit]');
        var say = function (text) {
            message.textContent = text;
            message.hidden = !text;
        };

        // The school's proxy answers some requests with "421" before they reach the site
        // (see README, "Admin editor"). Nothing was processed then, so asking again is safe.
        // After a long pause the session is gone; the answer then holds a new token to use.
        var post = function (url, data, tries) {
            return fetch(url, { method: 'POST', body: data }).then(function (r) {
                return r.status === 421 && tries > 1 ? post(url, data, tries - 1) : r.json();
            }).then(function (json) {
                if (!json.csrf || tries <= 1) return json;
                form.elements.csrf.value = json.csrf;
                data.set('csrf', json.csrf);
                return post(url, data, tries - 1);
            });
        };

        // Phone photos are far bigger than the page needs: scale them to 1920px (as JPEG).
        // This also applies the photo's rotation. GIFs stay as they are; they may move.
        var shrink = function (file) {
            if (file.type === 'image/gif') return Promise.resolve(file);
            return createImageBitmap(file).then(function (image) {
                var scale = Math.min(1, 1920 / Math.max(image.width, image.height));
                if (scale === 1 && file.size < 1000000) return file;
                var canvas = document.createElement('canvas');
                canvas.width = Math.round(image.width * scale);
                canvas.height = Math.round(image.height * scale);
                var context = canvas.getContext('2d');
                context.fillStyle = '#fff'; // JPEG has no transparency
                context.fillRect(0, 0, canvas.width, canvas.height);
                context.drawImage(image, 0, 0, canvas.width, canvas.height);
                return new Promise(function (done) { canvas.toBlob(done, 'image/jpeg', 0.85); });
            }, function () {
                throw new Error('無法讀取這張照片。請改用 JPG 或 PNG（iPhone 的 HEIC 照片要先轉成 JPG）');
            });
        };

        // Send an image to upload.php; the promise gives its URL.
        var upload = function (file, name) {
            return shrink(file).then(function (small) {
                var data = new FormData();
                data.append('csrf', form.elements.csrf.value);
                data.append('file', small, name);
                return post('upload.php', data, 6).catch(function () {
                    throw new Error('照片上傳失敗，請檢查網路後再試一次');
                });
            }).then(function (json) {
                if (!json.location) throw new Error(json.error);
                return json.location;
            });
        };

        // Photos that would be missing from the saved post, now or later.
        var checkPhotos = function (html) {
            new DOMParser().parseFromString(html, 'text/html').querySelectorAll('img').forEach(function (img) {
                var src = img.getAttribute('src') || '';
                if (/^(data|blob|file):/.test(src)) {
                    throw new Error('有照片還沒上傳成功，請刪掉那張照片再放一次');
                }
                if (new URL(src, location.href).origin !== location.origin) {
                    throw new Error('有照片是從別的網站貼過來的，以後可能會消失。請先存到電腦，再用圖片按鈕上傳');
                }
            });
        };

        // ---- Draft: what is typed is kept in this browser until it is saved. ----
        var fields = ['heading', 'date', 'category_id', 'content'];
        var draftKey = 'draft-' + form.elements.id.value;
        var editor = null;
        var read = function () {
            if (editor) editor.save(); // copies the editor's text into the form
            var values = {};
            fields.forEach(function (f) { values[f] = form.elements[f].value; });
            return values;
        };
        var saved = JSON.stringify(read());
        var isDirty = function () { return JSON.stringify(read()) !== saved; };
        var keepDraft = function () {
            try {
                if (isDirty()) localStorage.setItem(draftKey, JSON.stringify(read()));
            } catch (e) { /* storage full or turned off: no draft */ }
        };

        var draft = JSON.parse(localStorage.getItem(draftKey) || 'null');
        var draftBar = document.getElementById('draft-bar');
        if (draft && JSON.stringify(draft) !== saved) draftBar.hidden = false;
        document.getElementById('draft-restore').addEventListener('click', function () {
            fields.forEach(function (f) { form.elements[f].value = draft[f]; });
            if (editor) editor.setContent(draft.content);
            draftBar.hidden = true;
        });
        document.getElementById('draft-discard').addEventListener('click', function () {
            localStorage.removeItem(draftKey);
            draftBar.hidden = true;
        });
        // Not while an older draft is still waiting for an answer: that would replace it.
        setInterval(function () { if (draftBar.hidden) keepDraft(); }, 2000);

        // ---- Save without leaving the page, so a failure never loses the text. ----
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            saveButton.disabled = true;
            say('儲存中…');
            Promise.resolve(editor && editor.uploadImages()).then(function () {
                keepDraft();
                checkPhotos(read().content);
                var data = new FormData(form);
                data.append('ajax', '1');
                return post('./', data, 6).catch(function () {
                    throw new Error('儲存失敗，內容還在這個頁面上。請檢查網路後再按一次儲存');
                });
            }).then(function (json) {
                if (json.error) throw new Error(json.error);
                localStorage.removeItem(draftKey);
                saved = JSON.stringify(read());
                location.href = './';
            }).catch(function (error) {
                say(error.message);
                saveButton.disabled = false;
            });
        });
        window.addEventListener('beforeunload', function (e) {
            if (isDirty()) e.preventDefault();
        });

        // ---- The text editor. Until it is ready, the plain text box stays usable. ----
        var startEditor = function () {
            tinymce.init({
                selector: '#content',
                license_key: 'gpl',
                promotion: false,
                language: 'zh-TW',
                height: 520,
                plugins: 'autolink charmap code fullscreen image link lists media table',
                toolbar: 'undo redo | bold italic underline | alignleft aligncenter alignright | bullist numlist | link image media table | code fullscreen',
                convert_urls: false,
                image_dimensions: false,
                // Images pasted or dragged into the text are uploaded too.
                images_upload_handler: function (blobInfo) { return upload(blobInfo.blob(), blobInfo.filename()); },
                // The "browse" button in the image dialog: pick a photo, upload it, fill in its URL.
                file_picker_types: 'image',
                file_picker_callback: function (callback) {
                    var input = document.createElement('input');
                    input.type = 'file';
                    input.accept = 'image/*';
                    input.onchange = function () {
                        var file = input.files[0];
                        if (!file) return;
                        upload(file, file.name).then(function (url) { callback(url, { alt: '' }); }, function (error) { alert(error.message); });
                    };
                    input.click();
                },
                init_instance_callback: function (ed) {
                    var untouched = !isDirty();
                    editor = ed;
                    if (untouched) saved = JSON.stringify(read()); // the editor tidies the HTML a little
                }
            });
        };
        var loadEditor = function (tries) {
            var script = document.createElement('script');
            script.src = form.dataset.editor + '&try=' + tries;
            script.onload = startEditor;
            script.onerror = function () {
                tries > 1 ? loadEditor(tries - 1) : say('編輯器載入失敗，請重新整理頁面再試一次。');
            };
            document.head.appendChild(script);
        };
        loadEditor(6);
    }
})();
