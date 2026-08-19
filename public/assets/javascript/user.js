document.addEventListener('DOMContentLoaded', () => {
    const modals = document.querySelectorAll('.user-modal');

    const closeModal = (modal) => {
        modal.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    };

    document.querySelectorAll('[data-modal-open]').forEach((button) => {
        button.addEventListener('click', () => {
            const modal = document.getElementById(button.dataset.modalOpen);
            if (!modal) return;

            if (modal.id === 'edit-user-modal') {
                document.getElementById('edit-user-id').value = button.dataset.userId || '';
                document.getElementById('edit-user-name').value = button.dataset.userName || '';
                document.getElementById('edit-user-email').value = button.dataset.userEmail || '';
                document.getElementById('edit-user-start-date').value = button.dataset.userStartDate || '';
                document.getElementById('edit-user-salary').value = button.dataset.userSalary || '';
                const adminValue = button.dataset.userAdmin === '1' ? '1' : '0';
                const adminSelect = document.getElementById('edit-user-admin');
                adminSelect.value = adminValue;
                adminSelect.selectedIndex = adminValue === '1' ? 1 : 0;
            }

            if (modal.id === 'delete-user-modal') {
                document.getElementById('delete-user-id').value = button.dataset.userId || '';
                document.getElementById('delete-user-name').textContent = button.dataset.userName || 'este usuário';
            }

            modal.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
        });
    });

    document.querySelectorAll('[data-modal-close]').forEach((button) => {
        button.addEventListener('click', () => closeModal(button.closest('.user-modal')));
    });

    document.addEventListener('keydown', (event) => {
        if (event.key !== 'Escape') return;
        modals.forEach((modal) => {
            if (!modal.classList.contains('hidden')) closeModal(modal);
        });
    });

    const validation = document.getElementById('user-validation');
    const modalWithError = validation?.dataset.modal;

    if (modalWithError) {
        const modal = document.getElementById(modalWithError);

        if (modal) {
            modal.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
        }
    }
});
