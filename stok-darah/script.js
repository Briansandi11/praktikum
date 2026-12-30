/* ==========================================================
   Sistem Stok Darah — script.js
   JavaScript hanya untuk kenyamanan tampilan.
   Penyimpanan data dikerjakan PHP.
   ========================================================== */

// 1. Minta konfirmasi sebelum data dihapus
document.querySelectorAll(".form-hapus").forEach((form) => {
  form.addEventListener("submit", (e) => {
    if (!confirm("Hapus data ini? Tindakan ini tidak bisa dibatalkan.")) {
      e.preventDefault(); // batal kirim form
    }
  });
});

// 2. Filter golongan dan pilih bulan langsung diterapkan saat diubah
document.querySelectorAll("[data-otomatis]").forEach((el) => {
  el.addEventListener("change", () => el.form.submit());
});

// 3. Pesan sukses hilang sendiri setelah 4 detik
const pesanSukses = document.querySelector(".notif.sukses");

if (pesanSukses) {
  setTimeout(() => pesanSukses.remove(), 4000);
}
