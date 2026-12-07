<script>
/* Theme: saved choice wins, otherwise follow the OS setting (light if unknown).
   Runs before first paint so there is no light/dark flash. */
(function () {
    try {
        var t = localStorage.getItem('theme');
        if (!t && window.matchMedia && matchMedia('(prefers-color-scheme: dark)').matches) { t = 'dark'; }
        if (t === 'dark') { document.documentElement.setAttribute('data-theme', 'dark'); }
    } catch (e) {}
})();
</script>
