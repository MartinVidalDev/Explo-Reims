let LeafIcon = L.Icon.extend({
    options: {
        shadowUrl: 'images/map_pins/marker-shadow.png', // URL de l'ombre
        iconSize:     [64, 64],
        shadowSize:   [64, 64],
        iconAnchor:   [22, 94],
        shadowAnchor: [7, 98],
        popupAnchor:  [-3, -76]
    }
});

export { LeafIcon };
