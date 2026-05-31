// Wonderland Kids Library - Tebak Suara
function tebakSuara(benar) {
    if (benar) {
        addPoints(10, "Tebak Suara");
        speakText("Tebakanmu benar! Pintar!");
    } else {
        speakText("Ayo coba lagi!");
    }
}