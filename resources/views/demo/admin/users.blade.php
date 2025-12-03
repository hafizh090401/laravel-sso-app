@extends('layouts.app')

@section('title', 'Admin - Users - SSO Demo')

@section('content')
<div class="max-w-6xl mx-auto">
    <!-- Header -->
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-3xl font-bold text-slate-800">User Management</h1>
            <p class="text-slate-500 mt-1">Manage all registered users</p>
        </div>
        <a href="/demo/dashboard" class="flex items-center text-slate-500 hover:text-primary-600 transition-colors">
            <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Back to Dashboard
        </a>
    </div>

    <!-- Access Denied -->
    <div id="access-denied" class="hidden">
        <div class="bg-white rounded-2xl shadow-xl shadow-slate-200/50 p-12 text-center">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-red-100 mb-4">
                <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
            </div>
            <h3 class="text-xl font-bold text-slate-800 mb-2">Access Denied</h3>
            <p class="text-slate-500 mb-6">You need admin privileges to access this page.</p>
            <a href="/demo/dashboard" class="btn-primary text-white px-6 py-3 rounded-xl font-medium inline-block">
                Go to Dashboard
            </a>
        </div>
    </div>

    <!-- Admin Content -->
    <div id="admin-content" class="hidden">
        <!-- Stats & Search -->
        <div class="bg-white rounded-2xl shadow-xl shadow-slate-200/50 p-6 mb-6">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <!-- Stats -->
                <div class="flex items-center space-x-6">
                    <div class="flex items-center space-x-3">
                        <div class="w-12 h-12 rounded-xl gradient-bg flex items-center justify-center">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-2xl font-bold text-slate-800" id="total-users">0</p>
                            <p class="text-sm text-slate-500">Total Users</p>
                        </div>
                    </div>
                </div>

                <!-- Search -->
                <div class="flex-1 max-w-md">
                    <div class="relative">
                        <input type="text" id="search-input"
                            class="w-full px-4 py-3 pl-11 border border-slate-200 rounded-xl focus:outline-none input-focus transition-all text-slate-800 placeholder-slate-400"
                            placeholder="Search users...">
                        <svg class="absolute left-4 top-3.5 h-5 w-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Users Table -->
        <div class="bg-white rounded-2xl shadow-xl shadow-slate-200/50 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-100">
                            <th class="px-6 py-4 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">User</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Username</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Provider</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Role</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Joined</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="users-table-body" class="divide-y divide-slate-100">
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center">
                                <svg class="animate-spin h-8 w-8 text-primary-500 mx-auto mb-3" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                <p class="text-slate-500">Loading users...</p>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="bg-slate-50 px-6 py-4 flex flex-col sm:flex-row items-center justify-between gap-4 border-t border-slate-100">
                <div class="text-sm text-slate-500" id="pagination-info">
                    Showing 0 of 0 users
                </div>
                <div class="flex items-center space-x-2" id="pagination-buttons">
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Edit User Modal -->
<div id="edit-modal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg mx-4 max-h-[90vh] overflow-y-auto">
        <!-- Modal Header -->
        <div class="flex items-center justify-between p-6 border-b border-slate-100">
            <h3 class="text-xl font-bold text-slate-800">Edit User</h3>
            <button onclick="closeEditModal()" class="text-slate-400 hover:text-slate-600 transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <!-- Modal Body -->
        <form id="edit-form" class="p-6 space-y-4">
            <input type="hidden" id="edit-user-id">

            <div id="edit-error" class="hidden bg-red-50 border border-red-200 text-red-600 px-4 py-3 rounded-xl text-sm"></div>

            <div>
                <label for="edit-name" class="block text-sm font-medium text-slate-700 mb-2">Full Name</label>
                <input type="text" id="edit-name" name="name" required
                    class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:outline-none input-focus transition-all text-slate-800">
            </div>

            <div>
                <label for="edit-email" class="block text-sm font-medium text-slate-700 mb-2">Email</label>
                <input type="email" id="edit-email" name="email" required
                    class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:outline-none input-focus transition-all text-slate-800">
            </div>

            <div>
                <label for="edit-username" class="block text-sm font-medium text-slate-700 mb-2">Username</label>
                <input type="text" id="edit-username" name="username" required pattern="[a-zA-Z0-9_-]+"
                    class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:outline-none input-focus transition-all text-slate-800">
            </div>

            <div>
                <label for="edit-password" class="block text-sm font-medium text-slate-700 mb-2">
                    New Password <span class="text-slate-400 font-normal">(leave empty to keep current)</span>
                </label>
                <input type="password" id="edit-password" name="password" minlength="8"
                    class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:outline-none input-focus transition-all text-slate-800"
                    placeholder="Enter new password...">
            </div>

            <div>
                <label for="edit-avatar" class="block text-sm font-medium text-slate-700 mb-2">Avatar URL</label>
                <input type="url" id="edit-avatar" name="avatar"
                    class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:outline-none input-focus transition-all text-slate-800"
                    placeholder="https://example.com/avatar.jpg">
            </div>

            <div class="flex items-center">
                <input type="checkbox" id="edit-is-admin" name="is_admin"
                    class="w-5 h-5 text-primary-600 border-slate-300 rounded focus:ring-primary-500">
                <label for="edit-is-admin" class="ml-3 text-sm font-medium text-slate-700">Administrator</label>
            </div>

            <!-- Modal Footer -->
            <div class="flex items-center justify-end space-x-3 pt-4 border-t border-slate-100">
                <button type="button" onclick="closeEditModal()"
                    class="px-4 py-2 border border-slate-200 text-slate-600 rounded-xl hover:bg-slate-50 transition-colors font-medium">
                    Cancel
                </button>
                <button type="submit" id="edit-submit-btn"
                    class="btn-primary text-white px-4 py-2 rounded-xl font-medium">
                    Save Changes
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div id="delete-modal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md mx-4">
        <div class="p-6 text-center">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-red-100 mb-4">
                <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                </svg>
            </div>
            <h3 class="text-xl font-bold text-slate-800 mb-2">Delete User</h3>
            <p class="text-slate-500 mb-6">Are you sure you want to delete <strong id="delete-user-name"></strong>? This action cannot be undone.</p>
            <input type="hidden" id="delete-user-id">
            <div class="flex items-center justify-center space-x-3">
                <button onclick="closeDeleteModal()"
                    class="px-4 py-2 border border-slate-200 text-slate-600 rounded-xl hover:bg-slate-50 transition-colors font-medium">
                    Cancel
                </button>
                <button onclick="confirmDelete()" id="delete-confirm-btn"
                    class="px-4 py-2 bg-red-600 text-white rounded-xl hover:bg-red-700 transition-colors font-medium">
                    Delete User
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    let currentPage = 1;
    let searchTimeout = null;

    // Check access
    async function checkAccess() {
        const token = TokenManager.get();
        const user = TokenManager.getUser();

        if (!token) {
            window.location.href = '/demo/login';
            return;
        }

        if (!user || !user.is_admin) {
            document.getElementById('access-denied').classList.remove('hidden');
            return;
        }

        document.getElementById('admin-content').classList.remove('hidden');
        loadUsers();
    }

    // Load users
    async function loadUsers(page = 1, search = '') {
        try {
            let url = `/admin/users?page=${page}&per_page=10`;
            if (search) {
                url += `&search=${encodeURIComponent(search)}`;
            }

            const data = await apiRequest(url);
            renderUsers(data.data);
            renderPagination(data);
            document.getElementById('total-users').textContent = data.total;

        } catch (error) {
            if (error.status === 401) {
                TokenManager.remove();
                TokenManager.removeUser();
                window.location.href = '/demo/login';
            } else if (error.status === 403) {
                document.getElementById('admin-content').classList.add('hidden');
                document.getElementById('access-denied').classList.remove('hidden');
            } else {
                showToast('Failed to load users', 'error');
            }
        }
    }

    // Render users
    function renderUsers(users) {
        const tbody = document.getElementById('users-table-body');
        const currentUserId = TokenManager.getUser()?.id;

        if (users.length === 0) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="6" class="px-6 py-12 text-center">
                        <svg class="w-12 h-12 text-slate-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                        <p class="text-slate-500">No users found</p>
                    </td>
                </tr>
            `;
            return;
        }

        tbody.innerHTML = users.map(user => `
            <tr class="hover:bg-slate-50 transition-colors">
                <td class="px-6 py-4">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 h-10 w-10">
                            ${user.avatar
                                ? `<img class="h-10 w-10 rounded-xl object-cover" src="${user.avatar}" alt="" referrerpolicy="no-referrer">`
                                : `<div class="h-10 w-10 rounded-xl gradient-bg flex items-center justify-center text-white font-medium">${user.name.charAt(0).toUpperCase()}</div>`
                            }
                        </div>
                        <div class="ml-4">
                            <div class="text-sm font-medium text-slate-800">${user.name}</div>
                            <div class="text-sm text-slate-500">${user.email}</div>
                        </div>
                    </div>
                </td>
                <td class="px-6 py-4">
                    <span class="text-sm text-slate-600">@${user.username}</span>
                </td>
                <td class="px-6 py-4">
                    <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-medium ${
                        user.provider === 'google' ? 'bg-red-50 text-red-700' :
                        user.provider === 'facebook' ? 'bg-blue-50 text-blue-700' :
                        'bg-slate-100 text-slate-600'
                    }">
                        ${user.provider === 'google' ? '<svg class="w-3 h-3 mr-1" viewBox="0 0 24 24"><path fill="currentColor" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/></svg>' : ''}
                        ${user.provider === 'facebook' ? '<svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>' : ''}
                        ${!user.provider ? '<svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>' : ''}
                        ${user.provider || 'Email'}
                    </span>
                </td>
                <td class="px-6 py-4">
                    ${user.is_admin
                        ? '<span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-medium bg-purple-100 text-purple-700"><svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>Admin</span>'
                        : '<span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-medium bg-emerald-50 text-emerald-700"><svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>User</span>'
                    }
                </td>
                <td class="px-6 py-4">
                    <span class="text-sm text-slate-500">${new Date(user.created_at).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' })}</span>
                </td>
                <td class="px-6 py-4">
                    <div class="flex items-center space-x-2">
                        <button onclick="openEditModal(${user.id})"
                            class="p-2 text-slate-400 hover:text-primary-600 hover:bg-primary-50 rounded-lg transition-colors"
                            title="Edit user">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                        </button>
                        ${user.id !== currentUserId ? `
                            <button onclick="openDeleteModal(${user.id}, '${user.name.replace(/'/g, "\\'")}')"
                                class="p-2 text-slate-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors"
                                title="Delete user">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                            </button>
                        ` : `
                            <span class="p-2 text-slate-200" title="Cannot delete yourself">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                            </span>
                        `}
                    </div>
                </td>
            </tr>
        `).join('');
    }

    // Render pagination
    function renderPagination(data) {
        const info = document.getElementById('pagination-info');
        const buttons = document.getElementById('pagination-buttons');

        const from = data.from || 0;
        const to = data.to || 0;
        const total = data.total || 0;

        info.textContent = `Showing ${from}-${to} of ${total} users`;

        let buttonsHtml = '';

        if (data.current_page > 1) {
            buttonsHtml += `
                <button onclick="goToPage(${data.current_page - 1})"
                    class="px-3 py-2 border border-slate-200 rounded-lg hover:bg-slate-50 text-sm text-slate-600 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </button>
            `;
        }

        for (let i = 1; i <= data.last_page; i++) {
            if (i === data.current_page) {
                buttonsHtml += `
                    <button class="px-3 py-2 btn-primary text-white rounded-lg text-sm font-medium">${i}</button>
                `;
            } else if (i === 1 || i === data.last_page || Math.abs(i - data.current_page) <= 1) {
                buttonsHtml += `
                    <button onclick="goToPage(${i})"
                        class="px-3 py-2 border border-slate-200 rounded-lg hover:bg-slate-50 text-sm text-slate-600 transition-colors">
                        ${i}
                    </button>
                `;
            } else if (Math.abs(i - data.current_page) === 2) {
                buttonsHtml += `<span class="px-2 text-slate-400">...</span>`;
            }
        }

        if (data.current_page < data.last_page) {
            buttonsHtml += `
                <button onclick="goToPage(${data.current_page + 1})"
                    class="px-3 py-2 border border-slate-200 rounded-lg hover:bg-slate-50 text-sm text-slate-600 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </button>
            `;
        }

        buttons.innerHTML = buttonsHtml;
        currentPage = data.current_page;
    }

    // Go to page
    function goToPage(page) {
        const search = document.getElementById('search-input').value;
        loadUsers(page, search);
    }

    // Open edit modal
    async function openEditModal(userId) {
        try {
            const data = await apiRequest(`/admin/users/${userId}`);
            const user = data.user;

            document.getElementById('edit-user-id').value = user.id;
            document.getElementById('edit-name').value = user.name;
            document.getElementById('edit-email').value = user.email;
            document.getElementById('edit-username').value = user.username;
            document.getElementById('edit-password').value = '';
            document.getElementById('edit-avatar').value = user.avatar || '';
            document.getElementById('edit-is-admin').checked = user.is_admin;
            document.getElementById('edit-error').classList.add('hidden');

            document.getElementById('edit-modal').classList.remove('hidden');
            document.getElementById('edit-modal').classList.add('flex');
        } catch (error) {
            showToast('Failed to load user data', 'error');
        }
    }

    // Close edit modal
    function closeEditModal() {
        document.getElementById('edit-modal').classList.add('hidden');
        document.getElementById('edit-modal').classList.remove('flex');
    }

    // Handle edit form submit
    document.getElementById('edit-form').addEventListener('submit', async (e) => {
        e.preventDefault();
        const btn = document.getElementById('edit-submit-btn');
        const errorDiv = document.getElementById('edit-error');

        btn.disabled = true;
        btn.innerHTML = '<svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white inline" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Saving...';
        errorDiv.classList.add('hidden');

        const userId = document.getElementById('edit-user-id').value;
        const body = {
            name: document.getElementById('edit-name').value,
            email: document.getElementById('edit-email').value,
            username: document.getElementById('edit-username').value,
            is_admin: document.getElementById('edit-is-admin').checked,
        };

        const password = document.getElementById('edit-password').value;
        if (password) {
            body.password = password;
        }

        const avatar = document.getElementById('edit-avatar').value;
        if (avatar) {
            body.avatar = avatar;
        } else {
            body.avatar = null;
        }

        try {
            await apiRequest(`/admin/users/${userId}`, {
                method: 'PUT',
                body: JSON.stringify(body)
            });

            closeEditModal();
            showToast('User updated successfully!');
            loadUsers(currentPage, document.getElementById('search-input').value);

            // Update current user if editing self
            const currentUser = TokenManager.getUser();
            if (currentUser && currentUser.id == userId) {
                const updatedData = await apiRequest('/users/profile');
                TokenManager.setUser(updatedData.user || updatedData);
                updateNavigation();
            }

        } catch (error) {
            if (error.errors) {
                errorDiv.innerHTML = Object.values(error.errors).flat().join('<br>');
            } else {
                errorDiv.textContent = error.error || error.message || 'Update failed';
            }
            errorDiv.classList.remove('hidden');
        }

        btn.disabled = false;
        btn.textContent = 'Save Changes';
    });

    // Open delete modal
    function openDeleteModal(userId, userName) {
        document.getElementById('delete-user-id').value = userId;
        document.getElementById('delete-user-name').textContent = userName;
        document.getElementById('delete-modal').classList.remove('hidden');
        document.getElementById('delete-modal').classList.add('flex');
    }

    // Close delete modal
    function closeDeleteModal() {
        document.getElementById('delete-modal').classList.add('hidden');
        document.getElementById('delete-modal').classList.remove('flex');
    }

    // Confirm delete
    async function confirmDelete() {
        const btn = document.getElementById('delete-confirm-btn');
        const userId = document.getElementById('delete-user-id').value;

        btn.disabled = true;
        btn.innerHTML = '<svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white inline" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Deleting...';

        try {
            await apiRequest(`/admin/users/${userId}`, {
                method: 'DELETE'
            });

            closeDeleteModal();
            showToast('User deleted successfully!');
            loadUsers(currentPage, document.getElementById('search-input').value);

        } catch (error) {
            showToast(error.error || 'Failed to delete user', 'error');
        }

        btn.disabled = false;
        btn.textContent = 'Delete User';
    }

    // Search handler
    document.getElementById('search-input').addEventListener('input', (e) => {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            loadUsers(1, e.target.value);
        }, 300);
    });

    // Close modals on escape key
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeEditModal();
            closeDeleteModal();
        }
    });

    // Close modals on backdrop click
    document.getElementById('edit-modal').addEventListener('click', (e) => {
        if (e.target === document.getElementById('edit-modal')) {
            closeEditModal();
        }
    });
    document.getElementById('delete-modal').addEventListener('click', (e) => {
        if (e.target === document.getElementById('delete-modal')) {
            closeDeleteModal();
        }
    });

    // Initialize
    document.addEventListener('DOMContentLoaded', checkAccess);
</script>
@endsection
