let map = L.map('map').setView([49.25, 4.0333], 13);

let Jawg_Streets = L.tileLayer('https://tile.jawg.io/jawg-streets/{z}/{x}/{y}{r}.png?access-token={accessToken}', {
    attribution: '<a href="https://jawg.io" title="Tiles Courtesy of Jawg Maps" target="_blank">&copy; <b>Jawg</b>Maps</a> &copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
    minZoom: 0,
    maxZoom: 40,
    accessToken: 'uEbi9BXnUOY9p9bOMfqbunp6uai7xWz7CLzv4v75m1OlbAjXuM38PjGDD6uUJcGF'
});

Jawg_Streets.addTo(map);