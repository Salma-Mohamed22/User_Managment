
@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto p-4 sm:p-6">
    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between mb-6 gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold text-gray-800 dark:text-gray-100 mb-2">User Management</h1>
            <p class="text-gray-600 dark:text-gray-400">Manage your users efficiently</p>
        </div>
        <div class="flex gap-2 flex-wrap">
            <button id="addUserBtn" 
                class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-all duration-300 hover:scale-105 flex items-center gap-2">
                <i class="fas fa-plus"></i>
                Add User
            </button>
            <button id="bulkDeleteBtn" 
                class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg transition-all duration-300 hover:scale-105 flex items-center gap-2">
                <i class="fas fa-trash"></i>
                Bulk Delete
            </button>
        </div>
    </div>

    <!-- Table Section -->
    <div class="bg-white dark:bg-gray-800 shadow-lg rounded-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead class="bg-gray-50 dark:bg-gray-700/50 border-b border-gray-200 dark:border-gray-600">
                    <tr>
                        <th class="px-6 py-4 w-12">
                            <input type="checkbox" id="selectAll" 
                                class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded-lg focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                            Name
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                            Email
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                            Actions
                        </th>
                    </tr>
                </thead>

                <tbody id="usersTableBody" class="divide-y divide-gray-200 dark:divide-gray-700">
                    @foreach ($users as $user)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors duration-200" data-user-id="{{ $user['id'] }}">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <input type="checkbox" 
                                class="userCheckbox w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600"
                                value="{{ $user['id'] }}">
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 bg-blue-100 dark:bg-blue-900 rounded-full flex items-center justify-center">
                                    <span class="text-blue-600 dark:text-blue-300 font-semibold text-sm">
                                        {{ strtoupper(substr($user['name'], 0, 1)) }}
                                    </span>
                                </div>
                                <div>
                                    <div class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ $user['name'] }}</div>
                                    <div class="text-xs text-gray-500 dark:text-gray-400">ID: {{ $user['id'] }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">{{ $user['email'] }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex gap-2">
                                <button class="editBtn px-3 py-1 bg-blue-500 hover:bg-blue-600 text-white text-xs rounded transition-all duration-300 flex items-center gap-1">
                                    <i class="fas fa-edit"></i>
                                    Edit
                                </button>
                                <button class="deleteBtn px-3 py-1 bg-red-500 hover:bg-red-600 text-white text-xs rounded transition-all duration-300 flex items-center gap-1">
                                    <i class="fas fa-trash"></i>
                                    Delete
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add User Modal -->
<div id="addUserModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50 p-4">
    <div class="bg-white dark:bg-gray-800 rounded-xl w-full max-w-md overflow-hidden">
        <div class="flex justify-between items-center py-3 px-5 border-b bg-blue-600 text-white">
            <h3 class="text-lg font-semibold dark:text-gray-100">Add New User</h3>
            <button class="closeModal text-white hover:text-gray-200 transition-colors">
                <i class="fas fa-times text-lg"></i>
            </button>
        </div>
        <form id="userForm" class="p-6 space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Name</label>
                <input type="text" id="userName"
                 class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg 
                            bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 
                            focus:ring-2 focus:ring-blue-500 focus:border-transparent 
                            outline-none" 
                required>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Email</label>
                <input 
                    type="email" 
                    id="userEmail" 
                    class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg 
                            bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 
                            focus:ring-2 focus:ring-blue-500 focus:border-transparent 
                            outline-none" 
                    required>
            </div>
            <div class="flex gap-2 pt-4">
                <button type="submit" class="flex-1 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition">Save User</button>
                <button type="button" class="cancelModal flex-1 px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg transition">Cancel</button>
            </div>
        </form>
    </div>
</div>

<!-- Bulk Delete Modal -->
<div id="bulkDeleteModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50 p-4">
    <div class="bg-white dark:bg-gray-800 rounded-xl w-full max-w-md overflow-hidden">
        <div class="flex justify-between items-center py-3 px-5 border-b bg-red-600 text-white">
            <h3 class="text-lg font-semibold dark:text-gray-100">Confirm Bulk Delete</h3>
            <button class="closeBulkModal text-white hover:text-gray-200 transition-colors">
                <i class="fas fa-times text-lg"></i>
            </button>
        </div>
        <div class="p-6">
            <p id="bulkDeleteMessage" class="text-gray-700 dark:text-gray-300 mb-4">Are you sure you want to delete all selected users?</p>
            <div class="flex gap-2">
                <button id="confirmBulkDelete" class="flex-1 px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg transition">Yes, Delete All</button>
                <button class="cancelBulkModal flex-1 px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg transition">Cancel</button>
            </div>
        </div>
    </div>
</div>

<!-- Edit User Modal -->
<div id="editUserModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50 p-4">
    <div class="bg-white dark:bg-gray-800 rounded-xl w-full max-w-md overflow-hidden">
        <div class="flex justify-between items-center py-3 px-5 border-b bg-blue-600 text-white">
            <h3 class="text-lg font-semibold dark:text-gray-100">Edit User</h3>
            <button class="closeEditModal text-white hover:text-gray-200 transition-colors">
                <i class="fas fa-times text-lg"></i>
            </button>
        </div>
        <form id="editUserForm" class="p-6 space-y-4">
            <input type="hidden" id="editUserId">
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Name</label>
                <input type="text" id="editUserName" 
                  class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg 
                            bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 
                            focus:ring-2 focus:ring-blue-500 focus:border-transparent 
                            outline-none" 
                required>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Email</label>
                <input type="email" id="editUserEmail" 
                  class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg 
                            bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 
                            focus:ring-2 focus:ring-blue-500 focus:border-transparent 
                            outline-none" 
                required>
            </div>
            <div class="flex gap-2 pt-4">
                <button type="submit" class="flex-1 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition">Update User</button>
                <button type="button" class="cancelEditModal flex-1 px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg transition">Cancel</button>
            </div>
        </form>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div id="deleteModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50 p-4">
    <div class="bg-white dark:bg-gray-800 rounded-xl w-full max-w-md overflow-hidden">
        <div class="flex justify-between items-center py-3 px-5 border-b bg-red-600 text-white">
            <h3 class="text-lg font-semibold dark:text-gray-100">Confirm Delete</h3>
            <button class="closeDeleteModal text-white hover:text-gray-200 transition-colors">
                <i class="fas fa-times text-lg"></i>
            </button>
        </div>
        <div class="p-6">
            <p id="deleteMessage" class="text-gray-700 dark:text-gray-300 mb-4">Are you sure you want to delete this user?</p>
            <div class="flex gap-2">
                <button id="confirmDelete" class="flex-1 px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg transition">Yes, Delete</button>
                <button class="cancelDeleteModal flex-1 px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg transition">Cancel</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener("DOMContentLoaded", function() {
    class UserManager {
        constructor() {
            this.currentEditUserId = null;
            this.currentDeleteUserId = null;
            this.initializeEventListeners();
        }

        initializeEventListeners() {
            // Modal toggle events
            this.setupModalEvents();
            
            // Checkbox events
            this.setupCheckboxEvents();
            
            // Form submissions
            this.setupFormEvents();
            
            // Action buttons
            this.setupActionButtons();
        }

        setupModalEvents() {
            // Add User Modal
            document.getElementById('addUserBtn').addEventListener('click', () => {
                this.toggleModal('addUserModal', true);
                document.getElementById('userName').focus();
            });
            
            document.querySelectorAll('.closeModal, .cancelModal').forEach(btn => {
                btn.addEventListener('click', () => this.toggleModal('addUserModal', false));
            });

            // Bulk Delete Modal
            document.getElementById('bulkDeleteBtn').addEventListener('click', () => this.handleBulkDeleteClick());
            document.querySelectorAll('.closeBulkModal, .cancelBulkModal').forEach(btn => {
                btn.addEventListener('click', () => this.toggleModal('bulkDeleteModal', false));
            });

            // Edit User Modal
            document.querySelectorAll('.closeEditModal, .cancelEditModal').forEach(btn => {
                btn.addEventListener('click', () => this.toggleModal('editUserModal', false));
            });

            // Delete Confirmation Modal
            document.querySelectorAll('.closeDeleteModal, .cancelDeleteModal').forEach(btn => {
                btn.addEventListener('click', () => this.toggleModal('deleteModal', false));
            });

            // Close modals on outside click
            document.querySelectorAll('[id$="Modal"]').forEach(modal => {
                modal.addEventListener('click', (e) => {
                    if (e.target === modal) {
                        this.toggleModal(modal.id, false);
                    }
                });
            });

            // Close modals on Escape key
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') {
                    this.closeAllModals();
                }
            });
        }

        setupCheckboxEvents() {
            // Select All functionality
            document.getElementById('selectAll').addEventListener('change', (e) => {
                const checkboxes = document.querySelectorAll('.userCheckbox');
                checkboxes.forEach(checkbox => {
                    checkbox.checked = e.target.checked;
                });
            });

            // Individual checkbox functionality
            document.getElementById('usersTableBody').addEventListener('change', (e) => {
                if (e.target.classList.contains('userCheckbox')) {
                    this.updateSelectAllCheckbox();
                }
            });
        }

        setupFormEvents() {
            // Add User Form
            document.getElementById('userForm').addEventListener('submit', (e) => this.handleAddUser(e));
            
            // Edit User Form
            document.getElementById('editUserForm').addEventListener('submit', (e) => this.handleEditUser(e));
            
            // Bulk Delete Confirmation
            document.getElementById('confirmBulkDelete').addEventListener('click', () => this.handleBulkDelete());
            
            // Single Delete Confirmation
            document.getElementById('confirmDelete').addEventListener('click', () => this.handleSingleDelete());

            // Prevent form submission on Enter key in modals
            document.querySelectorAll('form').forEach(form => {
                form.addEventListener('keydown', (e) => {
                    if (e.key === 'Enter') {
                        e.preventDefault();
                        form.dispatchEvent(new Event('submit', { cancelable: true }));
                    }
                });
            });
        }

        setupActionButtons() {
            // Delegate events for dynamic content
            document.getElementById('usersTableBody').addEventListener('click', (e) => {
                if (e.target.classList.contains('editBtn') || e.target.closest('.editBtn')) {
                    this.handleEditClick(e);
                }
                if (e.target.classList.contains('deleteBtn') || e.target.closest('.deleteBtn')) {
                    this.handleDeleteClick(e);
                }
            });
        }

        toggleModal(modalId, show) {
            const modal = document.getElementById(modalId);
            if (show) {
                modal.classList.remove('hidden');
                document.body.style.overflow = 'hidden'; // Prevent background scroll
            } else {
                modal.classList.add('hidden');
                document.body.style.overflow = ''; // Restore scroll
                this.resetForms();
            }
        }

        closeAllModals() {
            document.querySelectorAll('[id$="Modal"]').forEach(modal => {
                modal.classList.add('hidden');
            });
            document.body.style.overflow = ''; // Restore scroll
            this.resetForms();
        }

        handleBulkDeleteClick() {
            const selectedUsers = this.getSelectedUsers();
            
            if (selectedUsers.length === 0) {
                alert('Please select at least one user to delete.');
                return;
            }

            document.getElementById('bulkDeleteMessage').textContent = 
                `Are you sure you want to delete ${selectedUsers.length} selected user(s)?`;
            
            this.toggleModal('bulkDeleteModal', true);
        }

        handleBulkDelete() {
            const selectedUsers = this.getSelectedUsers();
            
            selectedUsers.forEach(userId => {
                const row = document.querySelector(`tr[data-user-id="${userId}"]`);
                if (row) row.remove();
            });

            this.toggleModal('bulkDeleteModal', false);
            this.updateSelectAllCheckbox();
            
            alert(`Successfully deleted ${selectedUsers.length} user(s)`);
        }

        handleEditClick(e) {
            const row = e.target.closest('tr');
            const userId = row.dataset.userId;
            
            // جلب البيانات من الجدول
            const userNameElement = row.querySelector('td:nth-child(2) .text-sm.font-medium');
            const userEmailElement = row.querySelector('td:nth-child(3)');
            
            if (!userNameElement || !userEmailElement) {
                console.error('Could not find user data elements');
                return;
            }

            const userName = userNameElement.textContent.trim();
            const userEmail = userEmailElement.textContent.trim();

            document.getElementById('editUserId').value = userId;
            document.getElementById('editUserName').value = userName;
            document.getElementById('editUserEmail').value = userEmail;

            this.toggleModal('editUserModal', true);
            
            // Focus on first input after modal opens
            setTimeout(() => {
                document.getElementById('editUserName').focus();
            }, 100);
        }

        handleDeleteClick(e) {
            const row = e.target.closest('tr');
            const userId = row.dataset.userId;
            const userNameElement = row.querySelector('td:nth-child(2) .text-sm.font-medium');
            
            if (!userNameElement) {
                console.error('Could not find user name element');
                return;
            }

            const userName = userNameElement.textContent.trim();

            this.currentDeleteUserId = userId;
            document.getElementById('deleteMessage').textContent = 
                `Are you sure you want to delete user "${userName}"?`;
            
            this.toggleModal('deleteModal', true);
        }

        handleAddUser(e) {
            e.preventDefault();
            
            const name = document.getElementById('userName').value.trim();
            const email = document.getElementById('userEmail').value.trim();

            if (!name || !email) {
                alert('Please fill in all required fields.');
                return;
            }

            this.addUserToTable({ name, email });
            this.toggleModal('addUserModal', false);
        }

        handleEditUser(e) {
            e.preventDefault();
            
            const userId = document.getElementById('editUserId').value;
            const name = document.getElementById('editUserName').value.trim();
            const email = document.getElementById('editUserEmail').value.trim();

            if (!name || !email) {
                alert('Please fill in all required fields.');
                return;
            }

            this.updateUserInTable(userId, { name, email });
            this.toggleModal('editUserModal', false);
        }

        handleSingleDelete() {
            if (this.currentDeleteUserId) {
                const row = document.querySelector(`tr[data-user-id="${this.currentDeleteUserId}"]`);
                if (row) {
                    const userName = row.querySelector('td:nth-child(2) .text-sm.font-medium').textContent.trim();
                    row.remove();
                    alert(`User "${userName}" deleted successfully!`);
                }
                this.toggleModal('deleteModal', false);
                this.currentDeleteUserId = null;
            }
        }

        addUserToTable(userData) {
            const newId = Date.now().toString();
            const newRow = document.createElement('tr');
            newRow.className = 'hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors duration-200';
            newRow.dataset.userId = newId;
            newRow.innerHTML = `
                <td class="px-6 py-4 whitespace-nowrap">
                    <input type="checkbox" 
                        class="userCheckbox w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600"
                        value="${newId}">
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 bg-blue-100 dark:bg-blue-900 rounded-full flex items-center justify-center">
                            <span class="text-blue-600 dark:text-blue-300 font-semibold text-sm">
                                ${userData.name.charAt(0).toUpperCase()}
                            </span>
                        </div>
                        <div>
                            <div class="text-sm font-medium text-gray-900 dark:text-gray-100">${userData.name}</div>
                            <div class="text-xs text-gray-500 dark:text-gray-400">ID: ${newId}</div>
                        </div>
                    </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">${userData.email}</td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <div class="flex gap-2">
                        <button class="editBtn px-3 py-1 bg-blue-500 hover:bg-blue-600 text-white text-xs rounded transition-all duration-300 flex items-center gap-1">
                            <i class="fas fa-edit"></i>
                            Edit
                        </button>
                        <button class="deleteBtn px-3 py-1 bg-red-500 hover:bg-red-600 text-white text-xs rounded transition-all duration-300 flex items-center gap-1">
                            <i class="fas fa-trash"></i>
                            Delete
                        </button>
                    </div>
                </td>
            `;
            document.getElementById('usersTableBody').appendChild(newRow);
        }

        updateUserInTable(userId, userData) {
            const row = document.querySelector(`tr[data-user-id="${userId}"]`);
            if (row) {
                const nameElement = row.querySelector('td:nth-child(2) .text-sm.font-medium');
                const emailElement = row.querySelector('td:nth-child(3)');
                const avatarElement = row.querySelector('td:nth-child(2) .rounded-full span');
                
                if (nameElement) nameElement.textContent = userData.name;
                if (emailElement) emailElement.textContent = userData.email;
                if (avatarElement) avatarElement.textContent = userData.name.charAt(0).toUpperCase();
            }
        }

        getSelectedUsers() {
            const checkboxes = document.querySelectorAll('.userCheckbox:checked');
            return Array.from(checkboxes).map(cb => cb.value);
        }

        updateSelectAllCheckbox() {
            const checkboxes = document.querySelectorAll('.userCheckbox');
            const selectAll = document.getElementById('selectAll');
            const allChecked = Array.from(checkboxes).every(cb => cb.checked);
            selectAll.checked = allChecked;
        }

        resetForms() {
            document.getElementById('userForm').reset();
            document.getElementById('editUserForm').reset();
            this.currentEditUserId = null;
            this.currentDeleteUserId = null;
        }
    }

    // Initialize the User Manager
    new UserManager();
});
</script>
@endpush