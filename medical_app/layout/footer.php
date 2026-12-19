<footer class="main-footer d-flex justify-content-between">

    <div>
        <strong>
            User :
            <?= htmlspecialchars($_SESSION['nama_pegawai'] ?? 'Guest'); ?>
            (<?= htmlspecialchars($_SESSION['id_user'] ?? '-'); ?>)
        </strong>
        &nbsp; | &nbsp;
        IP :
        <?= htmlspecialchars($_SERVER['REMOTE_ADDR'] ?? '-'); ?>
    </div>
    <div id="clock"></div>

</footer>

<script>
function updateClock() {
    const now = new Date();
    const options = {
        weekday: 'long',
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit'
    };
    document.getElementById('clock').textContent =
        now.toLocaleString('id-ID', options);
}

updateClock();
setInterval(updateClock, 1000);
</script>