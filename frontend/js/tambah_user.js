(function () {
    var p = document.getElementById('password'), bar = document.getElementById('strength');
    document.getElementById('togglePass').addEventListener('click', function () {
        var show = p.type === 'password';
        p.type = show ? 'text' : 'password';
        this.innerHTML = '<i class="fa-regular ' + (show ? 'fa-eye-slash' : 'fa-eye') + '"></i>';
    });
    p.addEventListener('input', function () {
        var v = p.value, s = 0;
        if (v.length >= 8) s++;
        if (/[A-Z]/.test(v) && /[a-z]/.test(v)) s++;
        if (/\d/.test(v)) s++;
        if (/[^A-Za-z0-9]/.test(v)) s++;
        bar.className = 'strength' + (v ? ' s' + Math.max(s, 1) : '');
    });
})();
