function getLocation() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(position => {
                const latitude = position.coords.latitude;
                const longitude = position.coords.longitude;

                // Redirect the user to /home with latitude and longitude as GET parameters
                window.location.href = `/home?latitude=${latitude}&longitude=${longitude}`;
            });
        } else {
            alert('La géolocalisation n\'est pas prise en charge par ce navigateur.');
        }
}

window.onload = () => {
    getLocation();
}

document.getElementById('share-location').addEventListener('click', () => {
    getLocation();
});