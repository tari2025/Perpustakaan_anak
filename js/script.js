// Wonderland Kids Library - Audio Features
let currentAudio = null;

function playAudio(audioUrl) {
    if (currentAudio) {
        currentAudio.pause();
    }
    currentAudio = new Audio(audioUrl);
    currentAudio.play();
}

function stopAudio() {
    if (currentAudio) {
        currentAudio.pause();
        currentAudio.currentTime = 0;
    }
}