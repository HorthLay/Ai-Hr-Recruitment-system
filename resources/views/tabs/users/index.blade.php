@extends('home.layouts.app')

@section('title', 'User Management | RecruitAI')
@section('page_title', 'User Management')
@section('page_description', 'Manage system access, roles, and user details.')

@section('header_actions')
<button onclick="openModal('create-user-modal')" class="px-4 py-2 bg-primary text-white rounded-lg font-label-md text-label-md font-bold hover:bg-primary-container active:scale-95 transition-all shadow-sm flex items-center gap-2">
    <span class="material-symbols-outlined text-[18px]">add</span>
    <span>Add User</span>
</button>
@endsection

@section('content')
<!-- Search and Filter Bar -->
<div class="mb-6 flex flex-col md:flex-row gap-4 items-center justify-between">
    <div class="relative w-full md:w-96">
        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-[20px]">search</span>
        <input type="text" id="searchInput" placeholder="Search users by name or email..." class="w-full pl-10 pr-4 py-2.5 bg-surface border border-outline-variant rounded-xl text-sm focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all shadow-sm">
    </div>
</div>

<!-- Users Table -->
<div class="bg-surface border border-outline-variant rounded-2xl shadow-sm overflow-hidden">
    <div class="overflow-x-auto custom-scrollbar">
        <table class="w-full text-left text-sm" id="usersTable">
            <thead class="bg-surface-container-lowest border-b border-outline-variant text-on-surface-variant font-medium">
                <tr>
                    <th class="px-6 py-4">User</th>
                    <th class="px-6 py-4">Role</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4">Joined</th>
                    <th class="px-6 py-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant/50">
                @forelse($users as $user)
                <tr class="hover:bg-surface-container-lowest/50 transition-colors user-row">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <img src="{{ $user->photo ? asset('storage/'.$user->photo) : 'https://ui-avatars.com/api/?name='.urlencode($user->name).'&background=006193&color=fff' }}" alt="{{ $user->name }}" class="w-10 h-10 rounded-full object-cover border border-outline-variant shadow-sm">
                            <div>
                                <div class="font-bold text-on-surface user-name">{{ $user->name }}</div>
                                <div class="text-xs text-on-surface-variant user-email">{{ $user->email ?? 'No email' }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-surface-container-high text-on-surface">
                            {{ $user->role->name ?? 'None' }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        @if($user->active)
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-50 text-green-700 border border-green-200 shadow-sm">
                                <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span> Active
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-50 text-gray-700 border border-gray-200 shadow-sm">
                                <span class="w-1.5 h-1.5 rounded-full bg-gray-500"></span> Inactive
                            </span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-on-surface-variant text-xs">
                        {{ $user->created_at->format('M d, Y') }}
                    </td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <button onclick="openViewModal({{ $user->toJson() }}, '{{ $user->role->name ?? 'None' }}')" class="p-1.5 text-on-surface-variant hover:text-secondary hover:bg-secondary/10 rounded-lg transition-colors tooltip-trigger" title="View">
                                <span class="material-symbols-outlined text-[20px]">visibility</span>
                            </button>
                            <button onclick="openEditModal({{ $user->toJson() }})" class="p-1.5 text-on-surface-variant hover:text-primary hover:bg-primary/10 rounded-lg transition-colors tooltip-trigger" title="Edit">
                                <span class="material-symbols-outlined text-[20px]">edit</span>
                            </button>
                            <button onclick="openDeleteModal({{ $user->id }}, '{{ htmlspecialchars($user->name) }}')" class="p-1.5 text-on-surface-variant hover:text-error hover:bg-error/10 rounded-lg transition-colors tooltip-trigger" title="Delete">
                                <span class="material-symbols-outlined text-[20px]">delete</span>
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center text-on-surface-variant">
                        <span class="material-symbols-outlined text-4xl mb-3 text-outline">group_off</span>
                        <p>No users found in the system.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modals -->

<!-- Backdrop -->
<div id="modal-backdrop" class="fixed inset-0 bg-inverse-surface/40 backdrop-blur-sm z-[60] hidden opacity-0 transition-opacity duration-300"></div>

<!-- View Modal -->
<div id="view-user-modal" class="fixed inset-0 z-[70] hidden items-center justify-center p-4 sm:p-0 opacity-0 transition-all duration-300 scale-95 pointer-events-none">
    <div class="bg-surface rounded-2xl shadow-xl border border-outline-variant w-full max-w-lg overflow-hidden pointer-events-auto flex flex-col max-h-[90vh]">
        <div class="px-6 py-4 border-b border-outline-variant flex justify-between items-center bg-surface-container-lowest">
            <h3 class="font-headline-md text-on-surface font-bold">User Details</h3>
            <button onclick="closeModal('view-user-modal')" class="text-on-surface-variant hover:bg-surface-container p-1 rounded-lg transition-colors">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>
        <div class="p-6 overflow-y-auto custom-scrollbar flex-1">
            <div class="flex flex-col items-center mb-6">
                <img id="view-photo" src="" alt="Profile photo" class="w-24 h-24 rounded-full object-cover border-4 border-surface-container-low shadow-sm mb-4">
                <h2 id="view-name" class="font-headline-md text-on-surface font-bold"></h2>
                <span id="view-role" class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-surface-container-high text-on-surface mt-2"></span>
            </div>
            
            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-bold text-on-surface-variant uppercase tracking-wider mb-1">Email</label>
                    <div id="view-email" class="text-sm text-on-surface font-medium"></div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-on-surface-variant uppercase tracking-wider mb-1">Phone</label>
                        <div id="view-phone" class="text-sm text-on-surface font-medium"></div>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-on-surface-variant uppercase tracking-wider mb-1">Gender</label>
                        <div id="view-gender" class="text-sm text-on-surface font-medium capitalize"></div>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-on-surface-variant uppercase tracking-wider mb-1">Date of Birth</label>
                        <div id="view-dob" class="text-sm text-on-surface font-medium"></div>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-on-surface-variant uppercase tracking-wider mb-1">Account Status</label>
                        <div id="view-status" class="text-sm text-on-surface font-medium"></div>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-on-surface-variant uppercase tracking-wider mb-1">Joined</label>
                    <div id="view-joined" class="text-sm text-on-surface font-medium"></div>
                </div>
            </div>
        </div>
        <div class="px-6 py-4 border-t border-outline-variant bg-surface-container-lowest flex justify-end gap-3 mt-auto">
            <button type="button" onclick="closeModal('view-user-modal')" class="px-4 py-2 bg-primary text-white rounded-lg font-medium text-sm hover:bg-primary-container transition-colors shadow-sm">Close</button>
        </div>
    </div>
</div>

<!-- Create Modal -->
<div id="create-user-modal" class="fixed inset-0 z-[70] hidden items-center justify-center p-4 sm:p-0 opacity-0 transition-all duration-300 scale-95 pointer-events-none">
    <div class="bg-surface rounded-2xl shadow-xl border border-outline-variant w-full max-w-lg overflow-hidden pointer-events-auto flex flex-col max-h-[90vh]">
        <div class="px-6 py-4 border-b border-outline-variant flex justify-between items-center bg-surface-container-lowest">
            <h3 class="font-headline-md text-on-surface font-bold">Add New User</h3>
            <button onclick="closeModal('create-user-modal')" class="text-on-surface-variant hover:bg-surface-container p-1 rounded-lg transition-colors">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>
        
        <form action="{{ route('users.store') }}" method="POST" enctype="multipart/form-data" class="flex flex-col flex-1 overflow-hidden">
            @csrf
            <div class="p-6 overflow-y-auto custom-scrollbar space-y-5 flex-1">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <!-- Photo -->
                    <div class="col-span-1 sm:col-span-2">
                        <label class="block text-sm font-medium text-on-surface mb-1">Profile Photo</label>
                        <input type="file" name="photo" accept="image/*" class="w-full px-3 py-2 border border-outline-variant rounded-lg focus:ring-1 focus:ring-primary focus:border-primary outline-none transition-all text-sm bg-surface">
                    </div>

                    <!-- Name -->
                    <div class="col-span-1 sm:col-span-2">
                        <label class="block text-sm font-medium text-on-surface mb-1">Full Name <span class="text-error">*</span></label>
                        <input type="text" name="name" required class="w-full px-3 py-2 border border-outline-variant rounded-lg focus:ring-1 focus:ring-primary focus:border-primary outline-none transition-all text-sm bg-surface">
                    </div>
                    
                    <!-- Email -->
                    <div class="col-span-1 sm:col-span-2">
                        <label class="block text-sm font-medium text-on-surface mb-1">Email</label>
                        <input type="email" name="email" class="w-full px-3 py-2 border border-outline-variant rounded-lg focus:ring-1 focus:ring-primary focus:border-primary outline-none transition-all text-sm bg-surface">
                    </div>

                    <!-- Password -->
                    <div class="col-span-1 sm:col-span-2">
                        <label class="block text-sm font-medium text-on-surface mb-1">Password <span class="text-error">*</span></label>
                        <input type="password" name="password" required minlength="8" class="w-full px-3 py-2 border border-outline-variant rounded-lg focus:ring-1 focus:ring-primary focus:border-primary outline-none transition-all text-sm bg-surface">
                        <p class="text-[10px] text-on-surface-variant mt-1">Minimum 8 characters</p>
                    </div>

                    <!-- Role -->
                    <div class="col-span-1">
                        <label class="block text-sm font-medium text-on-surface mb-1">Role <span class="text-error">*</span></label>
                        <select name="role_id" required class="w-full px-3 py-2 border border-outline-variant rounded-lg focus:ring-1 focus:ring-primary focus:border-primary outline-none transition-all text-sm bg-surface">
                            <option value="" disabled selected>Select role</option>
                            @foreach($roles as $role)
                                <option value="{{ $role->id }}">{{ $role->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Gender -->
                    <div class="col-span-1">
                        <label class="block text-sm font-medium text-on-surface mb-1">Gender <span class="text-error">*</span></label>
                        <select name="gender" required class="w-full px-3 py-2 border border-outline-variant rounded-lg focus:ring-1 focus:ring-primary focus:border-primary outline-none transition-all text-sm bg-surface">
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                            <option value="other">Other</option>
                        </select>
                    </div>

                    <!-- Phone -->
                    <div class="col-span-1">
                        <label class="block text-sm font-medium text-on-surface mb-1">Phone</label>
                        <input type="text" name="phone" class="w-full px-3 py-2 border border-outline-variant rounded-lg focus:ring-1 focus:ring-primary focus:border-primary outline-none transition-all text-sm bg-surface">
                    </div>
                    
                    <!-- Date of Birth -->
                    <div class="col-span-1">
                        <label class="block text-sm font-medium text-on-surface mb-1">Date of Birth</label>
                        <input type="date" name="date_of_birth" class="w-full px-3 py-2 border border-outline-variant rounded-lg focus:ring-1 focus:ring-primary focus:border-primary outline-none transition-all text-sm bg-surface">
                    </div>

                    <!-- Status -->
                    <div class="col-span-1 sm:col-span-2 flex items-center gap-3 mt-2">
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="active" value="1" checked class="sr-only peer">
                            <div class="w-11 h-6 bg-surface-container-highest peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary"></div>
                            <span class="ml-3 text-sm font-medium text-on-surface">Active Account</span>
                        </label>
                    </div>
                </div>
            </div>
            <div class="px-6 py-4 border-t border-outline-variant bg-surface-container-lowest flex justify-end gap-3 mt-auto">
                <button type="button" onclick="closeModal('create-user-modal')" class="px-4 py-2 bg-surface text-on-surface border border-outline-variant rounded-lg font-medium text-sm hover:bg-surface-container-low transition-colors">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-primary text-white rounded-lg font-medium text-sm hover:bg-primary-container transition-colors shadow-sm">Create User</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Modal -->
<div id="edit-user-modal" class="fixed inset-0 z-[70] hidden items-center justify-center p-4 sm:p-0 opacity-0 transition-all duration-300 scale-95 pointer-events-none">
    <div class="bg-surface rounded-2xl shadow-xl border border-outline-variant w-full max-w-lg overflow-hidden pointer-events-auto flex flex-col max-h-[90vh]">
        <div class="px-6 py-4 border-b border-outline-variant flex justify-between items-center bg-surface-container-lowest">
            <h3 class="font-headline-md text-on-surface font-bold">Edit User</h3>
            <button onclick="closeModal('edit-user-modal')" class="text-on-surface-variant hover:bg-surface-container p-1 rounded-lg transition-colors">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>
        
        <form id="edit-form" method="POST" enctype="multipart/form-data" class="flex flex-col flex-1 overflow-hidden">
            @csrf
            @method('PUT')
            <div class="p-6 overflow-y-auto custom-scrollbar space-y-5 flex-1">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <!-- Photo -->
                    <div class="col-span-1 sm:col-span-2">
                        <label class="block text-sm font-medium text-on-surface mb-1">Profile Photo (Leave blank to keep current)</label>
                        <input type="file" name="photo" accept="image/*" class="w-full px-3 py-2 border border-outline-variant rounded-lg focus:ring-1 focus:ring-primary focus:border-primary outline-none transition-all text-sm bg-surface">
                    </div>

                    <!-- Name -->
                    <div class="col-span-1 sm:col-span-2">
                        <label class="block text-sm font-medium text-on-surface mb-1">Full Name <span class="text-error">*</span></label>
                        <input type="text" name="name" id="edit-name" required class="w-full px-3 py-2 border border-outline-variant rounded-lg focus:ring-1 focus:ring-primary focus:border-primary outline-none transition-all text-sm bg-surface">
                    </div>
                    
                    <!-- Email -->
                    <div class="col-span-1 sm:col-span-2">
                        <label class="block text-sm font-medium text-on-surface mb-1">Email</label>
                        <input type="email" name="email" id="edit-email" class="w-full px-3 py-2 border border-outline-variant rounded-lg focus:ring-1 focus:ring-primary focus:border-primary outline-none transition-all text-sm bg-surface">
                    </div>

                    <!-- Password -->
                    <div class="col-span-1 sm:col-span-2">
                        <label class="block text-sm font-medium text-on-surface mb-1">Password (Leave blank to keep current)</label>
                        <input type="password" name="password" minlength="8" class="w-full px-3 py-2 border border-outline-variant rounded-lg focus:ring-1 focus:ring-primary focus:border-primary outline-none transition-all text-sm bg-surface">
                    </div>

                    <!-- Role -->
                    <div class="col-span-1">
                        <label class="block text-sm font-medium text-on-surface mb-1">Role <span class="text-error">*</span></label>
                        <select name="role_id" id="edit-role" required class="w-full px-3 py-2 border border-outline-variant rounded-lg focus:ring-1 focus:ring-primary focus:border-primary outline-none transition-all text-sm bg-surface">
                            @foreach($roles as $role)
                                <option value="{{ $role->id }}">{{ $role->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Gender -->
                    <div class="col-span-1">
                        <label class="block text-sm font-medium text-on-surface mb-1">Gender <span class="text-error">*</span></label>
                        <select name="gender" id="edit-gender" required class="w-full px-3 py-2 border border-outline-variant rounded-lg focus:ring-1 focus:ring-primary focus:border-primary outline-none transition-all text-sm bg-surface">
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                            <option value="other">Other</option>
                        </select>
                    </div>

                    <!-- Phone -->
                    <div class="col-span-1">
                        <label class="block text-sm font-medium text-on-surface mb-1">Phone</label>
                        <input type="text" name="phone" id="edit-phone" class="w-full px-3 py-2 border border-outline-variant rounded-lg focus:ring-1 focus:ring-primary focus:border-primary outline-none transition-all text-sm bg-surface">
                    </div>
                    
                    <!-- Date of Birth -->
                    <div class="col-span-1">
                        <label class="block text-sm font-medium text-on-surface mb-1">Date of Birth</label>
                        <input type="date" name="date_of_birth" id="edit-dob" class="w-full px-3 py-2 border border-outline-variant rounded-lg focus:ring-1 focus:ring-primary focus:border-primary outline-none transition-all text-sm bg-surface">
                    </div>

                    <!-- Status -->
                    <div class="col-span-1 sm:col-span-2 flex items-center gap-3 mt-2">
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="active" id="edit-active" value="1" class="sr-only peer">
                            <div class="w-11 h-6 bg-surface-container-highest peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary"></div>
                            <span class="ml-3 text-sm font-medium text-on-surface">Active Account</span>
                        </label>
                    </div>
                </div>
            </div>
            <div class="px-6 py-4 border-t border-outline-variant bg-surface-container-lowest flex justify-end gap-3 mt-auto">
                <button type="button" onclick="closeModal('edit-user-modal')" class="px-4 py-2 bg-surface text-on-surface border border-outline-variant rounded-lg font-medium text-sm hover:bg-surface-container-low transition-colors">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-primary text-white rounded-lg font-medium text-sm hover:bg-primary-container transition-colors shadow-sm">Save Changes</button>
            </div>
        </form>
    </div>
</div>

<!-- Delete Modal -->
<div id="delete-user-modal" class="fixed inset-0 z-[70] hidden items-center justify-center p-4 sm:p-0 opacity-0 transition-all duration-300 scale-95 pointer-events-none">
    <div class="bg-surface rounded-2xl shadow-xl border border-outline-variant w-full max-w-sm overflow-hidden pointer-events-auto">
        <div class="p-6 text-center">
            <div class="w-16 h-16 bg-error/10 text-error rounded-full flex items-center justify-center mx-auto mb-4">
                <span class="material-symbols-outlined text-[32px]">warning</span>
            </div>
            <h3 class="font-headline-md text-on-surface font-bold mb-2">Delete User</h3>
            <p class="text-sm text-on-surface-variant mb-6">Are you sure you want to delete <strong id="delete-user-name" class="text-on-surface"></strong>? This action cannot be undone.</p>
            
            <form id="delete-form" method="POST" class="flex gap-3 justify-center">
                @csrf
                @method('DELETE')
                <button type="button" onclick="closeModal('delete-user-modal')" class="flex-1 px-4 py-2 bg-surface text-on-surface border border-outline-variant rounded-lg font-medium text-sm hover:bg-surface-container-low transition-colors">Cancel</button>
                <button type="submit" class="flex-1 px-4 py-2 bg-error text-white rounded-lg font-medium text-sm hover:bg-[#a01616] transition-colors shadow-sm">Delete</button>
            </form>
        </div>
    </div>
</div>

<script>
    // --- Real-time Search ---
    const searchInput = document.getElementById('searchInput');
    const userRows = document.querySelectorAll('.user-row');

    if(searchInput) {
        searchInput.addEventListener('keyup', function(e) {
            const term = e.target.value.toLowerCase();
            
            userRows.forEach(row => {
                const name = row.querySelector('.user-name').textContent.toLowerCase();
                const email = row.querySelector('.user-email').textContent.toLowerCase();
                
                if (name.includes(term) || email.includes(term)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    }

    // --- Modal Logic ---
    const backdrop = document.getElementById('modal-backdrop');

    function openModal(id) {
        const modal = document.getElementById(id);
        
        // Show backdrop
        backdrop.classList.remove('hidden');
        // Small delay to allow display:block to apply before changing opacity
        setTimeout(() => {
            backdrop.classList.remove('opacity-0');
        }, 10);
        
        // Show modal
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        setTimeout(() => {
            modal.classList.remove('opacity-0', 'scale-95');
        }, 10);
    }

    function closeModal(id) {
        const modal = document.getElementById(id);
        
        // Hide modal (animate out)
        modal.classList.add('opacity-0', 'scale-95');
        
        // Hide backdrop
        backdrop.classList.add('opacity-0');
        
        setTimeout(() => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            backdrop.classList.add('hidden');
        }, 300); // Matches duration-300
    }

    // --- Edit / Delete Triggers ---
    function openEditModal(user) {
        // Pre-fill form
        document.getElementById('edit-name').value = user.name;
        document.getElementById('edit-email').value = user.email || '';
        document.getElementById('edit-role').value = user.role_id;
        document.getElementById('edit-gender').value = user.gender;
        document.getElementById('edit-phone').value = user.phone || '';
        
        if (user.date_of_birth) {
            // Only take the YYYY-MM-DD part if it's a full timestamp
            document.getElementById('edit-dob').value = user.date_of_birth.split('T')[0];
        } else {
            document.getElementById('edit-dob').value = '';
        }

        document.getElementById('edit-active').checked = user.active;

        // Set form action
        const form = document.getElementById('edit-form');
        form.action = `/users/${user.id}`;
        
        openModal('edit-user-modal');
    }

    function openDeleteModal(userId, userName) {
        document.getElementById('delete-user-name').textContent = userName;
        
        // Set form action
        const form = document.getElementById('delete-form');
        form.action = `/users/${userId}`;
        
        openModal('delete-user-modal');
    }

    function openViewModal(user, roleName) {
        // Setup photo
        const photoUrl = user.photo ? `/storage/${user.photo}` : `https://ui-avatars.com/api/?name=${encodeURIComponent(user.name)}&background=006193&color=fff`;
        document.getElementById('view-photo').src = photoUrl;
        
        document.getElementById('view-name').textContent = user.name;
        document.getElementById('view-role').textContent = roleName;
        document.getElementById('view-email').textContent = user.email || 'Not provided';
        document.getElementById('view-phone').textContent = user.phone || 'Not provided';
        document.getElementById('view-gender').textContent = user.gender;
        
        if (user.date_of_birth) {
            document.getElementById('view-dob').textContent = user.date_of_birth.split('T')[0];
        } else {
            document.getElementById('view-dob').textContent = 'Not provided';
        }
        
        const statusText = user.active ? 'Active' : 'Inactive';
        document.getElementById('view-status').innerHTML = `<span class="${user.active ? 'text-green-600' : 'text-gray-500'}">${statusText}</span>`;
        
        const joinedDate = new Date(user.created_at).toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' });
        document.getElementById('view-joined').textContent = joinedDate;
        
        openModal('view-user-modal');
    }

    // Close modals on clicking backdrop
    if(backdrop) {
        backdrop.addEventListener('click', () => {
            ['view-user-modal', 'create-user-modal', 'edit-user-modal', 'delete-user-modal'].forEach(id => {
                if (!document.getElementById(id).classList.contains('hidden')) {
                    closeModal(id);
                }
            });
        });
    }
</script>

@endsection
