function loadTours() {
    fetch('/admin/api/get_tours.php')
        .then(res => res.json())
        .then(tours => {
            const container = document.getElementById('toursList');
            if (!container) return;
            container.innerHTML = '';
            tours.forEach(tour => {
                const div = document.createElement('div');
                div.className = 'admin-tour';
                div.innerHTML = `
                    <strong>${tour.title}</strong> - ${tour.location}<br>
                    <button class="btn" onclick="editTour(${tour.id})">Редактировать</button>
                    <button class="btn btn-danger" onclick="deleteTour(${tour.id})">Удалить</button>
                    <hr>
                `;
                container.appendChild(div);
            });
        });
}

function deleteTour(id) {
    if (confirm('Удалить тур?')) {
        fetch('/admin/api/delete_tour.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: 'id=' + id
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) loadTours();
            else alert('Ошибка');
        });
    }
}

function editTour(id) {
    fetch('/admin/api/get_tours.php')
        .then(res => res.json())
        .then(tours => {
            const tour = tours.find(t => t.id == id);
            if (tour) {
                document.getElementById('tourId').value = tour.id;
                document.getElementById('tourTitle').value = tour.title;
                document.getElementById('tourLocation').value = tour.location;
                document.getElementById('tourDuration').value = tour.duration;
                document.getElementById('tourPrice').value = tour.price;
                document.getElementById('tourDescription').value = tour.description;
                showModal('tourModal');
            }
        });
}

const tourForm = document.getElementById('tourForm');
if (tourForm) {
    tourForm.addEventListener('submit', e => {
        e.preventDefault();
        const id = document.getElementById('tourId').value;
        const formData = new FormData();
        formData.append('title', document.getElementById('tourTitle').value);
        formData.append('location', document.getElementById('tourLocation').value);
        formData.append('duration', document.getElementById('tourDuration').value);
        formData.append('price', document.getElementById('tourPrice').value);
        formData.append('description', document.getElementById('tourDescription').value);
        const imageFile = document.getElementById('tourImage').files[0];
        if (imageFile) formData.append('image', imageFile);
        if (id) {
            formData.append('id', id);
            fetch('/admin/api/edit_tour.php', { method: 'POST', body: formData })
                .then(res => res.json())
                .then(data => {
                    if (data.success) { hideModal('tourModal'); loadTours(); }
                    else alert('Ошибка');
                });
        } else {
            fetch('/admin/api/add_tour.php', { method: 'POST', body: formData })
                .then(res => res.json())
                .then(data => {
                    if (data.success) { hideModal('tourModal'); loadTours(); }
                    else alert('Ошибка');
                });
        }
    });
}

document.getElementById('addTourBtn')?.addEventListener('click', () => {
    document.getElementById('tourId').value = '';
    document.getElementById('tourTitle').value = '';
    document.getElementById('tourLocation').value = '';
    document.getElementById('tourDuration').value = '';
    document.getElementById('tourPrice').value = '';
    document.getElementById('tourDescription').value = '';
    document.getElementById('tourImage').value = '';
    showModal('tourModal');
});
document.getElementById('cancelModal')?.addEventListener('click', () => hideModal('tourModal'));

function showModal(id) {
    document.getElementById(id).style.display = 'block';
    let overlay = document.querySelector('.modal-overlay');
    if (!overlay) {
        overlay = document.createElement('div');
        overlay.className = 'modal-overlay';
        document.body.appendChild(overlay);
    }
    overlay.style.display = 'block';
}
function hideModal(id) {
    document.getElementById(id).style.display = 'none';
    document.querySelector('.modal-overlay').style.display = 'none';
}
document.addEventListener('click', e => {
    if (e.target.classList && e.target.classList.contains('modal-overlay')) {
        document.querySelectorAll('.modal').forEach(m => m.style.display = 'none');
        e.target.style.display = 'none';
    }
});

loadTours();