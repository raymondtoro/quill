document.addEventListener('DOMContentLoaded', function () {

    /* =====================================================
       MODAL SYSTEM
    ===================================================== */

    function openModal(id) {
        const modal = document.getElementById(id);
        if (!modal) return;
        modal.classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function closeModal(id) {
        const modal = document.getElementById(id);
        if (!modal) return;
        modal.classList.remove('active');
        document.body.style.overflow = '';
    }

    function setupModal(openBtnId, closeBtnId, modalId) {
        const openBtn = document.getElementById(openBtnId);
        const closeBtn = document.getElementById(closeBtnId);
        const modal = document.getElementById(modalId);

        openBtn?.addEventListener('click', () => openModal(modalId));
        closeBtn?.addEventListener('click', () => closeModal(modalId));

        modal?.addEventListener('click', (e) => {
            if (e.target === modal) closeModal(modalId);
        });
    }

    /* =====================================================
       INIT MODALS
    ===================================================== */

    setupModal('openPinjamModal', 'closePinjamModal', 'pinjamModal');
    setupModal('closeSuccessModal', 'closeSuccessModal', 'successModal');
    setupModal('openCollectionModal', 'closeCollectionModal', 'collectionModal');
    setupModal('closeKoleksiSuccessModal', 'closeKoleksiSuccessModal', 'koleksiSuccessModal');


    /* =====================================================
   PINJAM BOOK (AJAX)
===================================================== */

const pinjamForm = document.getElementById('pinjamForm');

pinjamForm?.addEventListener('submit', async function (e) {
    e.preventDefault(); // 🚨 STOP normal form submit

    const url = this.action;
    const formData = new FormData(this);

    try {
        const response = await fetch(url, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': token,
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
            body: formData
        });

        const data = await response.json();

        if (!data.success) {
            alert(data.message || 'Gagal meminjam buku');
            return;
        }

        // ✅ Close pinjam modal
        closeModal('pinjamModal');

        // ✅ Show success modal
        openModal('successModal');

        // Optional auto-refresh after user sees modal
        setTimeout(() => {
            window.location.reload();
        }, 1500);

    } catch (error) {
        console.error('Pinjam error:', error);
        alert('Terjadi kesalahan.');
    }
});

    /* =====================================================
       CSRF TOKEN
    ===================================================== */

    const token = document.querySelector('meta[name="csrf-token"]')?.content;

    if (!token) {
        console.error('CSRF token not found.');
    }


    /* =====================================================
       ADD BOOK TO COLLECTION
    ===================================================== */

    async function handleAddToCollection(form) {

        form.addEventListener('submit', async function (e) {
            e.preventDefault();

            const collectionId = form.dataset.collectionId;
            const bukuId = form.dataset.bukuId;

            if (!collectionId || !bukuId) {
                console.error('Missing dataset values.');
                return;
            }

            try {
                const response = await fetch(`/collections/${collectionId}/add/${bukuId}`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': token,
                        'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        }
                    }
                );

                const data = await response.json();

                if (data.success) {
                closeModal('collectionModal');
                openModal('koleksiSuccessModal');

                // refresh after short delay
                setTimeout(() => {
                    window.location.reload();
                }, 1000);

            } else {
                alert(data.message || 'Gagal menambahkan buku.');
            }

            } catch (error) {
                console.error('Add book error:', error);
            }
        });
    }

    document.querySelectorAll('.add-to-collection-form')
        .forEach(form => handleAddToCollection(form));


   /* =====================================================
   CREATE COLLECTION
===================================================== */

const createCollectionForm = document.getElementById('createCollectionForm');
const existingCollectionsDiv = document.querySelector('.existing-collections');

const toggleBtn = document.getElementById('showCreateInput');
const createForm = document.querySelector('.create-form');

toggleBtn?.addEventListener('click', () => {
    createForm.classList.toggle('hidden');
});

createCollectionForm?.addEventListener('submit', async function (e) {
    e.preventDefault();

    const input = this.querySelector('input[name="title"]');
    const title = input.value.trim();

    if (!title) return;

    try {
        // 1️⃣ Create collection
        const response = await fetch(this.action || "{{ route('user.collections.store') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': token,
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ title })
        });

        const data = await response.json();

        if (!data.success) return;

        const newCollectionId = data.collection.id;
        const bukuId = this.dataset.bukuId;

        // 2️⃣ Attach book to the new collection
        const addResponse = await fetch(
            `/collections/${newCollectionId}/add/${bukuId}`,
            {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': token,
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            }
        );

        const addData = await addResponse.json();

        if (!addData.success) return;

        // 3️⃣ Reset input
        input.value = '';

        // 4️⃣ Add new button dynamically
        const form = document.createElement('form');
        form.className = 'add-to-collection-form';
        form.dataset.collectionId = newCollectionId;
        form.dataset.bukuId = bukuId;

        form.innerHTML = `
            <button type="submit" class="btn-outline full">
                ${data.collection.title}
            </button>
        `;

        existingCollectionsDiv.appendChild(form);
        handleAddToCollection(form);

        // 5️⃣ Show success modal
        closeModal('collectionModal');
        openModal('koleksiSuccessModal');

        // Refresh after 1.2 seconds
        setTimeout(() => {
            window.location.reload();
        }, 1200);

    } catch (error) {
        console.error('Create collection error:', error);
    }
});
    /* =====================================================
       STAR RATING
    ===================================================== */

    document.querySelectorAll('.rate-star').forEach(star => {
        star.addEventListener('click', function () {

            const value = parseInt(this.dataset.value);
            const ratingInput = document.getElementById('rating-value');

            if (ratingInput) ratingInput.value = value;

            document.querySelectorAll('.rate-star').forEach(s => {
                s.classList.toggle(
                    'active',
                    parseInt(s.dataset.value) <= value
                );
            });
        });
    });

});