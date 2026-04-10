<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Admin CMS DPMPTSP' }}</title>
    <link href="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.snow.css" rel="stylesheet">
    <style>
        :root {
            --navy: #0c1c3d;
            --navy-soft: #132957;
            --green: #00b43c;
            --cream: #f4f7fb;
            --text: #15243c;
            --muted: #6f8093;
            --white: #fff;
            --border: rgba(15, 35, 70, .12);
            --danger: #c94141;
            --warning: #efb93f;
        }
        * { box-sizing: border-box; }
        body { margin: 0; font-family: Arial, sans-serif; background: var(--cream); color: var(--text); }
        a { color: inherit; text-decoration: none; }
        .admin-shell { display: grid; grid-template-columns: 270px 1fr; min-height: 100vh; }
        .sidebar { background: linear-gradient(180deg, var(--navy), var(--navy-soft)); color: rgba(255,255,255,.84); padding: 28px 20px; }
        .sidebar h1 { margin: 0 0 6px; font-size: 22px; color: #fff; }
        .sidebar p { margin: 0 0 26px; color: rgba(255,255,255,.62); line-height: 1.7; font-size: 14px; }
        .sidebar nav a { display: block; padding: 12px 14px; border-radius: 12px; font-weight: 700; margin-bottom: 8px; }
        .sidebar nav a:hover, .sidebar nav a.active { background: rgba(255,255,255,.1); color: #fff; }
        .main { padding: 26px; }
        .topbar { display: flex; justify-content: space-between; align-items: center; gap: 20px; margin-bottom: 24px; }
        .topbar h2 { margin: 0; font-size: 28px; color: var(--navy); }
        .topbar p { margin: 6px 0 0; color: var(--muted); }
        .button, button { border: 0; border-radius: 12px; padding: 12px 18px; font-weight: 700; cursor: pointer; background: var(--navy); color: #fff; }
        .button.secondary { background: #dfe7f4; color: var(--navy); }
        .button.green { background: var(--green); color: #06240d; }
        .button.danger { background: var(--danger); }
        .panel { background: var(--white); border: 1px solid var(--border); border-radius: 22px; box-shadow: 0 16px 45px rgba(15,25,60,.06); padding: 24px; }
        .panel + .panel { margin-top: 24px; }
        .grid-4 { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 18px; }
        .stat-card { padding: 22px; border-radius: 20px; color: #fff; background: linear-gradient(145deg, var(--navy), #173572); }
        .stat-card strong { display: block; font-size: 34px; margin-bottom: 8px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 14px 12px; border-bottom: 1px solid var(--border); text-align: left; vertical-align: top; }
        th { font-size: 12px; text-transform: uppercase; letter-spacing: .08em; color: var(--muted); }
        .table-actions { display: flex; gap: 8px; flex-wrap: wrap; }
        .badge { display: inline-flex; padding: 6px 10px; border-radius: 999px; font-size: 12px; font-weight: 700; }
        .badge.success { background: #e7f8ee; color: #0d6d32; }
        .badge.muted { background: #edf1f7; color: #6d7d8f; }
        .badge.warn { background: #fff5da; color: #8a6800; }
        .form-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 18px; }
        .field { display: grid; gap: 8px; margin-bottom: 18px; }
        .field label { font-size: 14px; font-weight: 700; color: var(--navy); }
        .field input, .field select, .field textarea { width: 100%; border: 1px solid var(--border); border-radius: 14px; padding: 13px 14px; font: inherit; background: #fff; }
        .field textarea { min-height: 140px; resize: vertical; }
        .quill-wrapper { border: 1px solid var(--border); border-radius: 14px; overflow: hidden; background: #fff; }
        .quill-wrapper .ql-toolbar.ql-snow { border: 0; border-bottom: 1px solid var(--border); background: #edf2fa; }
        .quill-wrapper .ql-toolbar .ql-formats { margin-right: 12px; }
        .quill-wrapper .ql-container.ql-snow { border: 0; font: inherit; }
        .quill-wrapper .ql-editor { min-height: 220px; padding: 14px; line-height: 1.6; font-family: Arial, sans-serif; color: var(--text); }
        .quill-wrapper .ql-editor.ql-blank::before { color: var(--muted); font-style: normal; }
        .quill-wrapper .ql-editor > *:first-child { margin-top: 0; }
        .quill-wrapper .ql-editor > *:last-child { margin-bottom: 0; }
        .quill-wrapper .ql-editor p,
        .quill-wrapper .ql-editor ul,
        .quill-wrapper .ql-editor ol,
        .quill-wrapper .ql-editor blockquote { margin: 0 0 10px; }
        .quill-wrapper .ql-editor h2,
        .quill-wrapper .ql-editor h3,
        .quill-wrapper .ql-editor h4 { margin: 0 0 12px; line-height: 1.35; }
        .quill-wrapper .ql-editor li + li { margin-top: 4px; }
        .quill-wrapper .ql-editor ul,
        .quill-wrapper .ql-editor ol { padding-left: 22px; }
        .quill-wrapper .ql-editor blockquote { padding-left: 12px; border-left: 3px solid var(--border); color: var(--muted); }
        .helper { color: var(--muted); font-size: 13px; line-height: 1.6; }
        .alert { margin-bottom: 18px; padding: 14px 16px; border-radius: 14px; font-weight: 600; }
        .alert.success { background: #e6f7ed; color: #0a6d32; }
        .alert.error { background: #ffe9e9; color: #983434; }
        .login-wrap { min-height: 100vh; display: grid; place-items: center; background: radial-gradient(circle at top left, rgba(0,180,60,.12), transparent 30%), linear-gradient(160deg, #edf2fb, #f8fafc); }
        .login-card { width: min(460px, calc(100% - 32px)); background: #fff; border-radius: 26px; padding: 28px; border: 1px solid var(--border); box-shadow: 0 30px 70px rgba(15,25,60,.1); }
        .login-card h1 { margin: 0 0 10px; color: var(--navy); }
        .login-card p { margin: 0 0 24px; color: var(--muted); line-height: 1.7; }
        @media (max-width: 1024px) {
            .admin-shell { grid-template-columns: 1fr; }
            .grid-4, .form-grid { grid-template-columns: 1fr 1fr; }
        }
        @media (max-width: 720px) {
            .main { padding: 18px; }
            .grid-4, .form-grid { grid-template-columns: 1fr; }
            .topbar { flex-direction: column; align-items: flex-start; }
        }
    </style>
</head>
<body>
    @yield('body')
    <script src="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.js"></script>
    <script>
        function normalizeEditorHtml(html) {
            var wrapper = document.createElement('div');
            wrapper.innerHTML = html;

            wrapper.querySelectorAll('b').forEach(function (node) {
                var strong = document.createElement('strong');
                strong.innerHTML = node.innerHTML;
                node.replaceWith(strong);
            });

            wrapper.querySelectorAll('i').forEach(function (node) {
                var em = document.createElement('em');
                em.innerHTML = node.innerHTML;
                node.replaceWith(em);
            });

            wrapper.querySelectorAll('span').forEach(function (node) {
                var fontWeight = node.style.fontWeight;
                var fontStyle = node.style.fontStyle;
                var replacement = node;

                if (fontWeight === 'bold' || parseInt(fontWeight || '0', 10) >= 600) {
                    var strong = document.createElement('strong');
                    strong.innerHTML = replacement.innerHTML;
                    replacement = strong;
                }

                if (fontStyle === 'italic') {
                    var em = document.createElement('em');
                    em.innerHTML = replacement.innerHTML;
                    replacement = em;
                }

                if (replacement !== node) {
                    node.replaceWith(replacement);
                    return;
                }

                if (!node.getAttribute('style') && node.attributes.length === 0) {
                    node.replaceWith(document.createTextNode(node.textContent || ''));
                }
            });

            return wrapper.innerHTML;
        }

        document.querySelectorAll('[data-quill-editor]').forEach(function (container) {
            var target = document.getElementById(container.dataset.quillEditor);
            if (!target || typeof Quill === 'undefined') return;

            var quill = new Quill(container, {
                theme: 'snow',
                placeholder: 'Tulis konten di sini...',
                modules: {
                    toolbar: [
                        [{ header: [2, 3, 4, false] }],
                        ['bold', 'italic'],
                        [{ list: 'bullet' }, { list: 'ordered' }],
                        ['blockquote', 'link'],
                        ['clean']
                    ]
                }
            });

            if ((target.value || '').trim() !== '') {
                quill.clipboard.dangerouslyPasteHTML(target.value);
            }

            container.closest('form')?.addEventListener('submit', function () {
                var html = typeof quill.getSemanticHTML === 'function'
                    ? quill.getSemanticHTML()
                    : quill.root.innerHTML;

                target.value = normalizeEditorHtml(html);
            });
        });

        document.querySelectorAll('[data-menu-type]').forEach(function (select) {
            var sync = function () {
                var wrapper = select.closest('form');
                wrapper.querySelectorAll('[data-when-type]').forEach(function (group) {
                    group.style.display = group.dataset.whenType === select.value ? 'grid' : 'none';
                });
            };
            select.addEventListener('change', sync);
            sync();
        });

        document.querySelectorAll('[data-lockout-alert]').forEach(function (alert) {
            var seconds = parseInt(alert.dataset.lockoutSeconds || '0', 10);
            var target = alert.querySelector('[data-lockout-text]');

            if (!target || Number.isNaN(seconds) || seconds <= 0) {
                return;
            }

            var render = function () {
                var minutes = Math.floor(seconds / 60);
                var remainingSeconds = seconds % 60;
                target.textContent = minutes + ' menit ' + remainingSeconds + ' detik';
            };

            render();

            var timer = window.setInterval(function () {
                seconds -= 1;

                if (seconds <= 0) {
                    target.textContent = '0 menit 0 detik';
                    window.clearInterval(timer);
                    return;
                }

                render();
            }, 1000);
        });
    </script>
</body>
</html>
