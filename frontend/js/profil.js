    (function () {
        var foto = document.getElementById('foto');
        foto.addEventListener('change', function () {
            var f = foto.files[0], thumb = document.getElementById('photoThumb'),
                hint = document.getElementById('photoHint'), drop = document.getElementById('photoDrop');
            hint.textContent = ''; hint.className = 'hint';
            if (!f) { thumb.innerHTML = '<i class="fa-solid fa-camera"></i>'; drop.classList.remove('has-file'); return; }
            document.getElementById('photoName').textContent = f.name;
            drop.classList.add('has-file');
            if (f.size > 2 * 1024 * 1024) { hint.textContent = 'Ukuran file lebih dari 2 MB.'; hint.className = 'hint bad'; }
            var r = new FileReader();
            r.onload = function (e) { thumb.innerHTML = '<img alt="" src="' + e.target.result + '">'; };
            r.readAsDataURL(f);
        });

        var baru = document.getElementById('password_baru'), konf = document.getElementById('konfirmasi_password'),
            bar = document.getElementById('strength'), match = document.getElementById('matchHint');
        baru.addEventListener('input', function () {
            var v = baru.value, s = 0;
            if (v.length >= 8) s++;
            if (/[A-Z]/.test(v) && /[a-z]/.test(v)) s++;
            if (/\d/.test(v)) s++;
            if (/[^A-Za-z0-9]/.test(v)) s++;
            bar.className = 'strength' + (v ? ' s' + Math.max(s, 1) : '');
            checkMatch();
        });
        konf.addEventListener('input', checkMatch);
        function checkMatch() {
            if (!konf.value) { match.textContent = ''; match.className = 'hint'; return; }
            var ok = konf.value === baru.value;
            match.textContent = ok ? 'Password cocok.' : 'Password belum sama.';
            match.className = 'hint ' + (ok ? 'good' : 'bad');
        }
    })();
