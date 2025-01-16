const addFav = async (id,route) => {
    const response = await fetch(route+'/favoris/add', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: new URLSearchParams({id: id})
    });

    if (response.ok) {
        let element = document.getElementById(`item-${id}`);
        let button = element.querySelector('.add-button')
        button.classList.replace('add-button', 'remove-button');
        button.classList.replace('bx-star', 'bxs-star');
        button.onclick = removeFav(id, route);
    }
};

const removeFav = async (id,route) => {
    const response = await fetch(route+'/favoris/remove', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: new URLSearchParams({id: id})
    });

    if (response.ok) {
        let element = document.getElementById(`item-${id}`);
        let button = element.querySelector('.remove-button')
        button.classList.replace('remove-button', 'add-button');
        button.classList.replace('bxs-star', 'bx-star');
        button.onclick = addFav(id, route);
    }
};