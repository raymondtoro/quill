const createModal = document.getElementById('createModal');
const editModal   = document.getElementById('editModal');
const deleteModal = document.getElementById('deleteModal');

function closeModal() {
    createModal.style.display = 'none';
    editModal.style.display = 'none';
    deleteModal.style.display = 'none';
    document.body.style.overflow = '';
}

function openCreateModal() {
    closeModal();
    createModal.style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

function openEditModal(id, nama) {
    closeModal();
    document.getElementById('editNama').value = nama;
    document.getElementById('editForm').action = BASE_CATEGORY_URL + '/' + id;
    editModal.style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

function openDeleteModal(id) {
    closeModal();
    document.getElementById('deleteForm').action = BASE_CATEGORY_URL + '/' + id;
    deleteModal.style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('button.edit').forEach(btn => {
        btn.addEventListener('click', () => openEditModal(btn.dataset.id, btn.dataset.nama));
    });

    document.querySelectorAll('button.delete').forEach(btn => {
        btn.addEventListener('click', () => openDeleteModal(btn.dataset.id));
    });

    // Click outside to close
    document.querySelectorAll('.modal').forEach(modal => {
        modal.addEventListener('click', e => {
            if (e.target === modal) closeModal();
        });
    });
});
// ===== Live Search =====
document.addEventListener('DOMContentLoaded', () => {
    const searchInput = document.querySelector('.search-box input');
    const tableRows = document.querySelectorAll('table tbody tr');

    searchInput.addEventListener('input', () => {
        const query = searchInput.value.toLowerCase();

        tableRows.forEach(row => {
            const kategoriName = row.querySelector('td:first-child').textContent.toLowerCase();
            if (kategoriName.includes(query)) {
                row.style.display = ''; // show row
            } else {
                row.style.display = 'none'; // hide row
            }
        });
    });
});
