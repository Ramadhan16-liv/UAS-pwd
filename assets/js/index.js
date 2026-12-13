// Estimasi harga hanya untuk membantu pengunjung. Total sebenarnya dihitung ulang oleh PHP.
document.addEventListener("DOMContentLoaded", function () {
    const konser = document.getElementById("id_konser");
    const kategori = document.getElementById("kategori");
    const jumlah = document.getElementById("jumlah");
    const output = document.getElementById("teksTotalHarga");

    function hitungTotal() {
        if (!konser || !kategori || !jumlah || !output) return;
        const option = konser.options[konser.selectedIndex];
        const key = kategori.value;
        const harga = parseFloat(option ? option.dataset[key] : 0);
        const qty = Math.min(5, Math.max(1, parseInt(jumlah.value || "1", 10)));
        if (!harga || !konser.value) { output.textContent = "Pilih konser"; return; }
        output.textContent = new Intl.NumberFormat("id-ID", {
            style: "currency", currency: "IDR", maximumFractionDigits: 0
        }).format(harga * qty);
    }
    [konser, kategori, jumlah].forEach(el => el && el.addEventListener("change", hitungTotal));
    jumlah && jumlah.addEventListener("input", hitungTotal);
    hitungTotal();
});
