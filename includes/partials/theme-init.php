<script>
/* Theme: light by default; dark only if the visitor chose it with the toggle.
   Runs before first paint so there is no light/dark flash. */
(function () {
    document.documentElement.classList.add('js'); // lets CSS collapse panels only when JS can reopen them
    try {
        var t = localStorage.getItem('theme');
        if (t === 'dark') { document.documentElement.setAttribute('data-theme', 'dark'); }
    } catch (e) {}
})();
</script>
