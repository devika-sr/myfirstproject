// Frontend Logic for Address Book App

document.addEventListener('DOMContentLoaded', () => {
    // DOM Elements
    const contactsTableBody = document.getElementById('contactsTableBody');
    const searchInput = document.getElementById('searchInput');
    const openAddModalBtn = document.getElementById('openAddModalBtn');
    const contactModal = document.getElementById('contactModal');
    const closeModalBtn = document.getElementById('closeModalBtn');
    const contactForm = document.getElementById('contactForm');
    const modalTitle = document.getElementById('modalTitle');
    const saveBtnText = document.getElementById('saveBtnText');
    const toastContainer = document.getElementById('toastContainer');

    // State
    let contacts = [];
    let searchTimeout = null;

    // Load contacts on startup
    fetchContacts();

    // Event Listeners
    searchInput.addEventListener('input', (e) => {
        // Debounce search input to avoid hitting database on every keystroke
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            fetchContacts(e.target.value.trim());
        }, 300);
    });

    openAddModalBtn.addEventListener('click', () => {
        openModal('create');
    });

    closeModalBtn.addEventListener('click', () => {
        closeModal();
    });

    // Close modal if clicking outside container
    contactModal.addEventListener('click', (e) => {
        if (e.target === contactModal) {
            closeModal();
        }
    });

    contactForm.addEventListener('submit', handleFormSubmit);

    // Fetch contacts from backend
    async function fetchContacts(searchQuery = '') {
        renderLoading();
        try {
            const url = `api.php?action=list&search=${encodeURIComponent(searchQuery)}`;
            const response = await fetch(url);
            const result = await response.json();

            if (result.success) {
                contacts = result.data;
                renderContacts();
            } else {
                showToast(result.message, 'danger');
                renderEmptyState('error', result.message);
            }
        } catch (error) {
            showToast('Unable to connect to the server', 'danger');
            renderEmptyState('error', 'Server connection failure.');
        }
    }

    // Render loading spinner
    function renderLoading() {
        contactsTableBody.innerHTML = `
            <tr>
                <td colspan="6" class="list-loading-indicator">
                    <div class="loader"></div>
                </td>
            </tr>
        `;
    }

    // Render contacts to table
    function renderContacts() {
        if (contacts.length === 0) {
            renderEmptyState('empty', 'No contacts found');
            return;
        }

        contactsTableBody.innerHTML = '';
        contacts.forEach(contact => {
            const tr = document.createElement('tr');
            
            // Get first letter of name for visual avatar
            const initials = contact.name.trim().charAt(0).toUpperCase();

            // Safe HTML escaping helper inside template literal
            const esc = (str) => {
                if (!str) return '';
                return str
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#039;');
            };

            tr.innerHTML = `
                <td>
                    <div class="contact-name-cell">
                        <div class="contact-avatar">${initials}</div>
                        <div>
                            <div class="contact-name-main">${esc(contact.name)}</div>
                        </div>
                    </div>
                </td>
                <td>${esc(contact.house_name) || '<span style="color: var(--text-secondary); font-style: italic;">N/A</span>'}</td>
                <td>${esc(contact.address) || '<span style="color: var(--text-secondary); font-style: italic;">N/A</span>'}</td>
                <td>${esc(contact.place) || '<span style="color: var(--text-secondary); font-style: italic;">N/A</span>'}</td>
                <td>
                    ${contact.phone_number ? `
                        <span class="phone-badge">
                            <i class="fas fa-phone-alt"></i> ${esc(contact.phone_number)}
                        </span>
                    ` : '<span style="color: var(--text-secondary); font-style: italic;">N/A</span>'}
                </td>
                <td>
                    <div style="display: flex; gap: 0.5rem;">
                        <button class="btn btn-icon btn-edit edit-btn" data-id="${contact.id}" title="Edit Contact">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="btn btn-icon btn-delete delete-btn" data-id="${contact.id}" title="Delete Contact">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </div>
                </td>
            `;

            // Attach event listeners to edit and delete buttons
            tr.querySelector('.edit-btn').addEventListener('click', () => openModal('update', contact));
            tr.querySelector('.delete-btn').addEventListener('click', () => confirmDelete(contact));

            contactsTableBody.appendChild(tr);
        });
    }

    // Render empty state
    function renderEmptyState(type, message) {
        let icon = 'fa-search';
        if (type === 'error') icon = 'fa-exclamation-triangle';
        else if (type === 'empty' && searchInput.value.trim() === '') icon = 'fa-address-book';

        contactsTableBody.innerHTML = `
            <tr>
                <td colspan="6">
                    <div class="empty-state">
                        <i class="fas ${icon}"></i>
                        <h3>${message}</h3>
                        ${type === 'empty' && searchInput.value.trim() === '' ? '<p>Get started by clicking the "Add Contact" button.</p>' : ''}
                    </div>
                </td>
            </tr>
        `;
    }

    // Open Add / Edit Modal
    function openModal(mode, contact = null) {
        contactForm.reset();
        
        // Remove contact ID input if exists
        const existingIdInput = document.getElementById('contactIdInput');
        if (existingIdInput) {
            existingIdInput.remove();
        }

        if (mode === 'create') {
            modalTitle.innerText = 'Add New Contact';
            saveBtnText.innerText = 'Save Contact';
            contactForm.dataset.mode = 'create';
        } else if (mode === 'update' && contact) {
            modalTitle.innerText = 'Edit Contact';
            saveBtnText.innerText = 'Update Changes';
            contactForm.dataset.mode = 'update';

            // Add hidden ID field
            const idInput = document.createElement('input');
            idInput.type = 'hidden';
            idInput.name = 'id';
            idInput.id = 'contactIdInput';
            idInput.value = contact.id;
            contactForm.appendChild(idInput);

            // Populate form
            document.getElementById('name').value = contact.name;
            document.getElementById('house_name').value = contact.house_name || '';
            document.getElementById('address').value = contact.address || '';
            document.getElementById('place').value = contact.place || '';
            document.getElementById('phone_number').value = contact.phone_number || '';
        }

        contactModal.classList.add('active');
        document.getElementById('name').focus();
    }

    // Close Modal
    function closeModal() {
        contactModal.classList.remove('active');
        contactForm.reset();
    }

    // Submit form handler
    async function handleFormSubmit(e) {
        e.preventDefault();
        
        const mode = contactForm.dataset.mode;
        const formData = new FormData(contactForm);
        
        // Append correct action for API
        formData.append('action', mode);

        // Client side simple validation
        const nameVal = formData.get('name').trim();
        if (nameVal === '') {
            showToast('Name is required!', 'warning');
            return;
        }

        try {
            const response = await fetch('api.php', {
                method: 'POST',
                body: formData
            });
            const result = await response.json();

            if (result.success) {
                showToast(result.message, 'success');
                closeModal();
                // Refresh list matching current search input
                fetchContacts(searchInput.value.trim());
            } else {
                showToast(result.message, 'danger');
            }
        } catch (error) {
            showToast('Server error during operation', 'danger');
        }
    }

    // Trigger delete action
    async function confirmDelete(contact) {
        const confirmMsg = `Are you sure you want to delete "${contact.name}"?`;
        if (confirm(confirmMsg)) {
            try {
                const formData = new FormData();
                formData.append('action', 'delete');
                formData.append('id', contact.id);

                const response = await fetch('api.php', {
                    method: 'POST',
                    body: formData
                });
                const result = await response.json();

                if (result.success) {
                    showToast(result.message, 'success');
                    fetchContacts(searchInput.value.trim());
                } else {
                    showToast(result.message, 'danger');
                }
            } catch (error) {
                showToast('Server error during deletion', 'danger');
            }
        }
    }

    // Display beautiful notification toasts
    function showToast(message, type = 'success') {
        const toast = document.createElement('div');
        toast.className = `toast toast-${type}`;
        
        let icon = 'fa-check-circle';
        if (type === 'danger') icon = 'fa-times-circle';
        if (type === 'warning') icon = 'fa-exclamation-circle';

        toast.innerHTML = `
            <i class="fas ${icon}"></i>
            <span>${message}</span>
            <span class="toast-close">&times;</span>
        `;

        toast.querySelector('.toast-close').addEventListener('click', () => {
            toast.remove();
        });

        toastContainer.appendChild(toast);

        // Automatically remove toast after 4 seconds
        setTimeout(() => {
            toast.style.animation = 'slideOut 0.3s forwards ease-in';
            toast.addEventListener('animationend', () => {
                toast.remove();
            });
        }, 4000);
    }
});
