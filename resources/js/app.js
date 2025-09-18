import './bootstrap';
import.meta.glob(["../images/**"]);
import 'bootstrap-icons/font/bootstrap-icons.css';

document.addEventListener('DOMContentLoaded', function() {
    const openCameraButton = document.getElementById('openCamera');
    const video = document.getElementById('video');
    const canvas = document.getElementById('canvas');
    const output = document.getElementById('output');
    const evidenceInput = document.createElement('input');
    evidenceInput.type = 'hidden';
    evidenceInput.name = 'evidence';
    document.querySelector('form').appendChild(evidenceInput);

    if (openCameraButton) {
        openCameraButton.addEventListener('click', function() {
            navigator.mediaDevices.getUserMedia({ video: true })
                .then(function(stream) {
                    video.srcObject = stream;
                    video.style.display = 'block';
                    video.play();
                })
                .catch(function(err) {
                    console.error('Error accessing camera: ', err);
                });
        });

        video.addEventListener('click', function() {
            const context = canvas.getContext('2d');
            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;
            context.drawImage(video, 0, 0, canvas.width, canvas.height);
            const dataURL = canvas.toDataURL('image/png');
            output.src = dataURL;
            output.style.display = 'block';
            video.style.display = 'none';

            // Simpan data URL ke input tersembunyi
            evidenceInput.value = dataURL;
        });

        // Stop the video stream when the modal is closed
        document.querySelector('.btn-close').addEventListener('click', function() {
            const stream = video.srcObject;
            if (stream) {
                const tracks = stream.getTracks();
                tracks.forEach(function(track) {
                    track.stop();
                });
            }
            video.srcObject = null;
        });
    }

    document.querySelector('form').addEventListener('submit', function(event) {
        console.log('Form is being submitted');
        console.log('Evidence:', evidenceInput.value);
    });


    function setCurrentDateTime() {
        const now = new Date();
        const date = now.toISOString().split('T')[0];
        const time = now.toTimeString().split(' ')[0].substring(0, 5);

        const dateInput = document.getElementById('date');
        const timeInput = document.getElementById('time');

        if (dateInput) {
            dateInput.value = date;
        }
        if (timeInput) {
            timeInput.value = time;
        }
    }

    setCurrentDateTime();
});
