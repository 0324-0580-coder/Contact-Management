// Load contacts on page load
document.addEventListener('DOMContentLoaded', function() {
    loadContacts();
    
    // Add Contact Form
    const addForm = document.getElementById('addContactForm');
    if (addForm) {
        addForm.addEventListener('submit', function(e) {
            e.preventDefault();
            addContact();
        });
    }

    // Search functionality
    const searchBtn = document.getElementById('searchBtn');
    if (searchBtn) {
        searchBtn.addEventListener('click', searchContacts);
    }

    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
        searchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                searchContacts();
            }
        });
    }
});

// Load all contacts
function loadContacts() {
    fetch('includes/api.php?action=getAll')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                displayContacts(data.data);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showAlert('Error loading contacts', 'danger');
        });
}

// Display contacts in table
function displayContacts(contacts) {
    const tbody = document.getElementById('contactsTableBody');
    tbody.innerHTML = '';

    if (contacts.length === 0) {
        tbody.innerHTML = '<tr><td colspan="5" class="text-center text-muted py-4"><i class="fas fa-inbox"></i> No contacts found</td></tr>';
        return;
    }

    contacts.forEach(contact => {
        const row = document.createElement('tr');
        row.innerHTML = `
            <td><strong>${contact.name}</strong></td>
            <td>${contact.email}</td>
            <td>${contact.phone || '-'}</td>
            <td>${contact.address || '-'}</td>
            <td>
                <div class="actions">
                    <button class="btn btn-sm btn-warning" onclick="editContact(${contact.id})" title="Edit">
                        <i class="fas fa-edit"></i> Edit
                    </button>
                    <button class="btn btn-sm btn-danger" onclick="deleteContact(${contact.id})" title="Delete">
                        <i class="fas fa-trash"></i> Delete
                    </button>
                </div>
            </td>
        `;
        tbody.appendChild(row);
    });
}

// Add new contact
function addContact() {
    const name = document.getElementById('name').value.trim();
    const email = document.getElementById('email').value.trim();
    const phone = document.getElementById('phone').value.trim();
    const address = document.getElementById('address').value.trim();

    if (!name || !email) {
        showAlert('Please fill in all required fields (Name and Email)', 'warning');
        return;
    }

    const formData = new FormData();
    formData.append('name', name);
    formData.append('email', email);
    formData.append('phone', phone);
    formData.append('address', address);

    fetch('includes/api.php?action=add', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showAlert('✓ Contact added successfully!', 'success');
            document.getElementById('addContactForm').reset();
            loadContacts();
        } else {
            showAlert('Error: ' + data.message, 'danger');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showAlert('Error adding contact', 'danger');
    });
}

// Search contacts
function searchContacts() {
    const keyword = document.getElementById('searchInput').value.trim();

    if (!keyword) {
        loadContacts();
        return;
    }

    fetch(`includes/api.php?action=search&keyword=${encodeURIComponent(keyword)}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                displayContacts(data.data);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showAlert('Error searching contacts', 'danger');
        });
}

// Edit contact
function editContact(id) {
    fetch(`includes/api.php?action=getById&id=${id}`)
        .then(response => response.json())
        .then(data => {
            if (data.success && data.data) {
                const contact = data.data;
                
                document.getElementById('editId').value = contact.id;
                document.getElementById('editName').value = contact.name;
                document.getElementById('editEmail').value = contact.email;
                document.getElementById('editPhone').value = contact.phone || '';
                document.getElementById('editAddress').value = contact.address || '';
                
                const modal = new bootstrap.Modal(document.getElementById('editModal'));
                modal.show();
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showAlert('Error loading contact', 'danger');
        });
}

// Save edited contact
function saveContact() {
    const id = document.getElementById('editId').value;
    const name = document.getElementById('editName').value.trim();
    const email = document.getElementById('editEmail').value.trim();
    const phone = document.getElementById('editPhone').value.trim();
    const address = document.getElementById('editAddress').value.trim();

    if (!name || !email) {
        showAlert('Please fill in all required fields (Name and Email)', 'warning');
        return;
    }

    const formData = new FormData();
    formData.append('id', id);
    formData.append('name', name);
    formData.append('email', email);
    formData.append('phone', phone);
    formData.append('address', address);

    fetch('includes/api.php?action=update', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showAlert('✓ Contact updated successfully!', 'success');
            bootstrap.Modal.getInstance(document.getElementById('editModal')).hide();
            loadContacts();
        } else {
            showAlert('Error: ' + data.message, 'danger');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showAlert('Error updating contact', 'danger');
    });
}

// Delete contact
function deleteContact(id) {
    if (confirm('Are you sure you want to delete this contact? This action cannot be undone.')) {
        fetch(`includes/api.php?action=delete&id=${id}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showAlert('✓ Contact deleted successfully!', 'success');
                    loadContacts();
                } else {
                    showAlert('Error: ' + data.message, 'danger');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showAlert('Error deleting contact', 'danger');
            });
    }
}

// Show alert message
function showAlert(message, type) {
    const alertContainer = document.getElementById('alertContainer');
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
    alertDiv.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    alertContainer.appendChild(alertDiv);

    // Auto-remove after 4 seconds
    setTimeout(() => {
        alertDiv.remove();
    }, 4000);
}