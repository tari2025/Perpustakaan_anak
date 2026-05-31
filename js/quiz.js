// Wonderland Kids Library - Quiz
function jawabQuiz(benar) {
    if (benar) {
        addPoints(10, "Quiz");
        speakText("Jawabanmu benar! Hebat!");
    } else {
        speakText("Coba lagi ya!");
    }
}