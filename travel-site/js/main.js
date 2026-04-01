let allTours = [];

function loadTours() {
    const container = document.getElementById('tours-container');
    if (!container) return;
    container.innerHTML = '<p>Загрузка...</p>';
    fetch('/api/get_tours.php')
        .then(res => res.json())
        .then(tours => {
            allTours = tours;
            displayTours(tours);
        })
        .catch(err => {
            container.innerHTML = '<p>Ошибка загрузки данных</p>';
            console.error(err);
        });
}

function displayTours(tours) {
    const container = document.getElementById('tours-container');
    if (!container) return;
    container.innerHTML = '';
    if (tours.length === 0) {
        container.innerHTML = '<p>Ничего не найдено</p>';
        return;
    }
    tours.forEach(tour => {
        const card = document.createElement('div');
        card.className = 'tour-card';
        card.setAttribute('data-id', tour.id);
        card.innerHTML = `
            <img src="${tour.image}" alt="${tour.title}">
            <h3>${tour.title}</h3>
            <p>${tour.location}</p>
            <p class="price">${tour.price} руб.</p>
        `;
        card.addEventListener('click', () => showTourDetails(tour.id));
        container.appendChild(card);
    });
}

function showTourDetails(id) {
    fetch(`/api/get_tour.php?id=${id}`)
        .then(res => res.json())
        .then(tour => {
            const modal = document.getElementById('tour-modal');
            const content = document.getElementById('modal-content');
            content.innerHTML = `
                <h2>${tour.title}</h2>
                <img src="${tour.image}" alt="${tour.title}">
                <p><strong>Локация:</strong> ${tour.location}</p>
                <p><strong>Длительность:</strong> ${tour.duration} дней</p>
                <p><strong>Цена:</strong> ${tour.price} руб.</p>
                <p>${tour.description}</p>
                <button id="close-modal">Закрыть</button>
            `;
            modal.style.display = 'block';
            document.querySelector('.modal-overlay').style.display = 'block';
            document.getElementById('close-modal').onclick = () => closeModal();
        })
        .catch(err => console.error(err));
}

function closeModal() {
    document.getElementById('tour-modal').style.display = 'none';
    document.querySelector('.modal-overlay').style.display = 'none';
}

// Поиск
const searchInput = document.getElementById('search-input');
if (searchInput) {
    searchInput.addEventListener('input', function() {
        const query = this.value.toLowerCase().trim();
        if (query === '') {
            displayTours(allTours);
            return;
        }
        const filtered = allTours.filter(tour => 
            tour.title.toLowerCase().includes(query) || 
            tour.location.toLowerCase().includes(query)
        );
        displayTours(filtered);
    });
}

document.addEventListener('click', function(e) {
    if (e.target.classList && e.target.classList.contains('modal-overlay')) {
        closeModal();
    }
});

loadTours();