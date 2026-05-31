// Wonderland Kids Library - Baca Buku
function bacaBuku(judul) {
    speakText(`Membuka buku ${judul}`);
    addPoints(5, `membuka buku ${judul}`);
}

function nextPage() {
    speakText("Halaman selanjutnya");
}

function prevPage() {
    speakText("Halaman sebelumnya");
}