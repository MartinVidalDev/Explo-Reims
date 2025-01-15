const removeItinerary = async (itinerary) => {
    const response = await fetch('/itinerary/delete', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: new URLSearchParams({itinerary: itinerary })
    });

    if(response.ok) {
        let element = document.getElementById(`item-${itinerary}`);
        element.remove();
    }
};
