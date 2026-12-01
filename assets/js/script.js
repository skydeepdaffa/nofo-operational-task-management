// Konfirmasi sebelum menghapus/membatalkan data
function confirmDelete(pesan) {
    return confirm(pesan || "Apakah Anda yakin ingin menghapus data ini?");
}

// Otomatis sembunyikan alert setelah 4 detik
document.addEventListener("DOMContentLoaded", function () {
    const alerts = document.querySelectorAll(".alert");
    alerts.forEach(function (alert) {
        setTimeout(function () {
            alert.style.transition = "opacity 0.5s ease";
            alert.style.opacity = "0";
            setTimeout(() => alert.remove(), 500);
        }, 4000);
    });
});