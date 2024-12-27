function sendLocation() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(position => {
                const latitude = position.coords.latitude;
                const longitude = position.coords.longitude;

                // Sent coords with a POST HTTP request and refresh the page
                fetch('/home', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({ latitude, longitude }),
                })
                    .then(response => {
                        if (response.ok) {
                            console.log('Coordonnées envoyées avec succès.');
                            window.location.reload();
                        } else {
                            console.error('Erreur lors de l\'envoi des coordonnées.');
                        }
                    })
                    .catch(error => {
                        console.error('Erreur réseau :', error);
                    });
            });
        } else {
            alert('La géolocalisation n\'est pas prise en charge par ce navigateur.');
        }
}

document.getElementById('share-location').addEventListener('click', () => {
    sendLocation();
});