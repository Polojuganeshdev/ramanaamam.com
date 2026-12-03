playBtn = document.getElementById('audioPlayBtn');
ramaAudio = document.getElementById('audio')
isPlaying = false;

ramaButton = document.getElementById("rama-btn");

ramaButton.addEventListener("click", playMusic);

function playMusic(){
    playBtn.className = 'playing';
    ramaAudio.play();
}

playBtn.addEventListener('click', playAudio)

function playAudio(){
    isPlaying ? ramaAudio.pause() : ramaAudio.play();
    if (playBtn.className === 'playing') {
        playBtn.className = "paused"
        ramaAudio.pause();
    }else{
        playBtn.className = 'playing'
        ramaAudio.play();
    }
}

ramaAudio.onplaying = function(){
    isPlaying = true
    console.log("Playing")
}

ramaAudio.onpause = function(){
    isPlaying = false
}