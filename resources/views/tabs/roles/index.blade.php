@extends('home.layouts.app')

@section('title', 'Role Management | RecruitAI')
@section('page_title', 'Role Management')
@section('page_description', 'Define user roles and manage their access to different tabs.')

@section('header_actions')
<button onclick="openModal('create-role-modal')" class="px-4 py-2 bg-primary text-white rounded-lg font-label-md text-label-md font-bold hover:bg-primary-container active:scale-95 transition-all shadow-sm flex items-center gap-2">
    <span class="material-symbols-outlined text-[18px]">add</span>
    <span>Add Role</span>
</button>
@endsection

@section('content')
<!-- Search Bar -->
<div class="mb-6 flex flex-col md:flex-row gap-4 items-center justify-between">
    <div class="relative w-full md:w-96">
        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-[20px]">search</span>
        <input type="text" id="searchInput" placeholder="Search roles by name..." class="w-full pl-10 pr-4 py-2.5 bg-surface border border-outline-variant rounded-xl text-sm focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all shadow-sm">
    </div>
</div>

@if($errors->has('delete'))
<div class="mb-6 bg-error/10 border-l-4 border-error p-4 rounded-lg shadow-sm">
    <div class="flex items-center">
        <span class="material-symbols-outlined text-error mr-3">error</span>
        <p class="text-error font-medium">{{ $errors->first('delete') }}</p>
    </div>
</div>
@endif

<!-- Roles Table -->
<div class="bg-surface border border-outline-variant rounded-2xl shadow-sm overflow-hidden">
    <div class="overflow-x-auto custom-scrollbar">
        <table class="w-full text-left text-sm" id="rolesTable">
            <thead class="bg-surface-container-lowest border-b border-outline-variant text-on-surface-variant font-medium">
                <tr>
                    <th class="px-6 py-4 w-1/4">Role Name</th>
                    <th class="px-6 py-4 w-1/3">Description</th>
                    <th class="px-6 py-4 text-center">Users Assigned</th>
                    <th class="px-6 py-4">Accessible Tabs</th>
                    <th class="px-6 py-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant/50">
                @forelse($roles as $role)
                <tr class="hover:bg-surface-container-lowest/50 transition-colors role-row">
                    <td class="px-6 py-4">
                        <div class="font-bold text-on-surface role-name">{{ $role->name }}</div>
                        <div class="text-xs text-on-surface-variant mt-0.5"><code>{{ $role->slug }}</code></div>
                    </td>
                    <td class="px-6 py-4 text-on-surface-variant text-sm">
                        {{ $role->description ?? 'No description' }}
                    </td>
                    <td class="px-6 py-4 text-center">
                        <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-secondary-container text-on-secondary-container font-bold text-xs shadow-sm">
                            {{ $role->users_count }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex flex-wrap gap-1">
                            @if($role->tabs->count() > 0)
                                @foreach($role->tabs->take(3) as $tab)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-medium bg-surface-container-high text-on-surface border border-outline-variant/50">
                                        {{ $tab->name }}
                                    </span>
                                @endforeach
                                @if($role->tabs->count() > 3)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-medium bg-surface-container text-on-surface-variant border border-outline-variant/50 tooltip-trigger" title="{{ $role->tabs->skip(3)->pluck('name')->join(', ') }}">
                                        +{{ $role->tabs->count() - 3 }} more
                                    </span>
                                @endif
                            @else
                                <span class="text-xs text-on-surface-variant italic">No access</span>
                            @endif
                        </div>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <button onclick="openEditModal({{ $role->toJson() }}, {{ $role->tabs->pluck('id')->toJson() }})" class="p-1.5 text-on-surface-variant hover:text-primary hover:bg-primary/10 rounded-lg transition-colors tooltip-trigger" title="Edit Role">
                                <span class="material-symbols-outlined text-[20px]">edit</span>
                            </button>
                            <button onclick="openDeleteModal({{ $role->id }}, '{{ htmlspecialchars($role->name) }}', {{ $role->users_count }})" class="p-1.5 text-on-surface-variant hover:text-error hover:bg-error/10 rounded-lg transition-colors tooltip-trigger" title="Delete Role">
                                <span class="material-symbols-outlined text-[20px]">delete</span>
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center text-on-surface-variant">
                        <span class="material-symbols-outlined text-4xl mb-3 text-outline">admin_panel_settings</span>
                        <p>No roles found in the system.</p>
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

<!-- Create Modal -->
<div id="create-role-modal" class="fixed inset-0 z-[70] hidden items-center justify-center p-4 sm:p-0 opacity-0 transition-all duration-300 scale-95 pointer-events-none">
    <div class="bg-surface rounded-2xl shadow-xl border border-outline-variant w-full max-w-2xl overflow-hidden pointer-events-auto flex flex-col max-h-[90vh]">
        <div class="px-6 py-4 border-b border-outline-variant flex justify-between items-center bg-surface-container-lowest">
            <h3 class="font-headline-md text-on-surface font-bold">Create New Role</h3>
            <button onclick="closeModal('create-role-modal')" class="text-on-surface-variant hover:bg-surface-container p-1 rounded-lg transition-colors">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>
        
        <form action="{{ route('roles.store') }}" method="POST" class="flex flex-col flex-1 overflow-hidden">
            @csrf
            <div class="p-6 overflow-y-auto custom-scrollbar flex-1">
                <div class="grid grid-cols-1 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-on-surface mb-1">Role Name <span class="text-error">*</span></label>
                        <input type="text" name="name" required class="w-full px-3 py-2 border border-outline-variant rounded-lg focus:ring-1 focus:ring-primary focus:border-primary outline-none transition-all text-sm bg-surface" placeholder="e.g. Hiring Manager">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-on-surface mb-1">Description</label>
                        <textarea name="description" rows="2" class="w-full px-3 py-2 border border-outline-variant rounded-lg focus:ring-1 focus:ring-primary focus:border-primary outline-none transition-all text-sm bg-surface custom-scrollbar" placeholder="Briefly describe what this role can do..."></textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-on-surface mb-3 border-b border-outline-variant/50 pb-2">Tabs Access Permissions</label>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            @foreach($tabs as $tab)
                            <label class="flex items-center justify-between p-3 border border-outline-variant rounded-xl cursor-pointer hover:bg-surface-container-low transition-colors has-[:checked]:border-primary has-[:checked]:bg-primary/5 group">
                                <div class="flex items-center gap-3">
                                    <span class="material-symbols-outlined text-on-surface-variant group-has-[:checked]:text-primary text-[20px] transition-colors">tab</span>
                                    <span class="text-sm font-medium text-on-surface group-has-[:checked]:text-primary transition-colors">{{ $tab->name }}</span>
                                </div>
                                <div class="relative inline-flex items-center">
                                    <input type="checkbox" name="tabs[]" value="{{ $tab->id }}" class="sr-only peer">
                                    <div class="w-9 h-5 bg-surface-container-highest peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-primary"></div>
                                </div>
                            </label>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
            <div class="px-6 py-4 border-t border-outline-variant bg-surface-container-lowest flex justify-end gap-3 mt-auto">
                <button type="button" onclick="closeModal('create-role-modal')" class="px-4 py-2 bg-surface text-on-surface border border-outline-variant rounded-lg font-medium text-sm hover:bg-surface-container-low transition-colors">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-primary text-white rounded-lg font-medium text-sm hover:bg-primary-container transition-colors shadow-sm">Create Role</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Modal -->
<div id="edit-role-modal" class="fixed inset-0 z-[70] hidden items-center justify-center p-4 sm:p-0 opacity-0 transition-all duration-300 scale-95 pointer-events-none">
    <div class="bg-surface rounded-2xl shadow-xl border border-outline-variant w-full max-w-2xl overflow-hidden pointer-events-auto flex flex-col max-h-[90vh]">
        <div class="px-6 py-4 border-b border-outline-variant flex justify-between items-center bg-surface-container-lowest">
            <h3 class="font-headline-md text-on-surface font-bold">Edit Role</h3>
            <button onclick="closeModal('edit-role-modal')" class="text-on-surface-variant hover:bg-surface-container p-1 rounded-lg transition-colors">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>
        
        <form id="edit-form" method="POST" class="flex flex-col flex-1 overflow-hidden">
            @csrf
            @method('PUT')
            <div class="p-6 overflow-y-auto custom-scrollbar flex-1">
                <div class="grid grid-cols-1 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-on-surface mb-1">Role Name <span class="text-error">*</span></label>
                        <input type="text" name="name" id="edit-name" required class="w-full px-3 py-2 border border-outline-variant rounded-lg focus:ring-1 focus:ring-primary focus:border-primary outline-none transition-all text-sm bg-surface">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-on-surface mb-1">Description</label>
                        <textarea name="description" id="edit-desc" rows="2" class="w-full px-3 py-2 border border-outline-variant rounded-lg focus:ring-1 focus:ring-primary focus:border-primary outline-none transition-all text-sm bg-surface custom-scrollbar"></textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-on-surface mb-3 border-b border-outline-variant/50 pb-2">Tabs Access Permissions</label>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            @foreach($tabs as $tab)
                            <label class="flex items-center justify-between p-3 border border-outline-variant rounded-xl cursor-pointer hover:bg-surface-container-low transition-colors has-[:checked]:border-primary has-[:checked]:bg-primary/5 group">
                                <div class="flex items-center gap-3">
                                    <span class="material-symbols-outlined text-on-surface-variant group-has-[:checked]:text-primary text-[20px] transition-colors">tab</span>
                                    <span class="text-sm font-medium text-on-surface group-has-[:checked]:text-primary transition-colors">{{ $tab->name }}</span>
                                </div>
                                <div class="relative inline-flex items-center">
                                    <input type="checkbox" name="tabs[]" value="{{ $tab->id }}" id="edit-tab-{{ $tab->id }}" class="sr-only peer edit-tab-checkbox">
                                    <div class="w-9 h-5 bg-surface-container-highest peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-primary"></div>
                                </div>
                            </label>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
            <div class="px-6 py-4 border-t border-outline-variant bg-surface-container-lowest flex justify-end gap-3 mt-auto">
                <button type="button" onclick="closeModal('edit-role-modal')" class="px-4 py-2 bg-surface text-on-surface border border-outline-variant rounded-lg font-medium text-sm hover:bg-surface-container-low transition-colors">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-primary text-white rounded-lg font-medium text-sm hover:bg-primary-container transition-colors shadow-sm">Save Changes</button>
            </div>
        </form>
    </div>
</div>

<!-- Delete Modal -->
<div id="delete-role-modal" class="fixed inset-0 z-[70] hidden items-center justify-center p-4 sm:p-0 opacity-0 transition-all duration-300 scale-95 pointer-events-none">
    <div class="bg-surface rounded-2xl shadow-xl border border-outline-variant w-full max-w-sm overflow-hidden pointer-events-auto">
        <div class="p-6 text-center">
            <div class="w-16 h-16 bg-error/10 text-error rounded-full flex items-center justify-center mx-auto mb-4">
                <span class="material-symbols-outlined text-[32px]">warning</span>
            </div>
            <h3 class="font-headline-md text-on-surface font-bold mb-2">Delete Role</h3>
            
            <div id="delete-warning-text" class="text-sm text-on-surface-variant mb-6">
                Are you sure you want to delete the role <strong id="delete-role-name" class="text-on-surface"></strong>?
            </div>
            
            <div id="delete-error-banner" class="hidden mb-6 bg-error/10 border border-error/20 p-3 rounded-lg text-sm text-error font-medium">
                Cannot delete this role because <span id="delete-user-count"></span> users are still assigned to it. You must reassign those users first.
            </div>
            
            <form id="delete-form" method="POST" class="flex gap-3 justify-center">
                @csrf
                @method('DELETE')
                <button type="button" onclick="closeModal('delete-role-modal')" class="flex-1 px-4 py-2 bg-surface text-on-surface border border-outline-variant rounded-lg font-medium text-sm hover:bg-surface-container-low transition-colors">Cancel</button>
                <button type="submit" id="delete-submit-btn" class="flex-1 px-4 py-2 bg-error text-white rounded-lg font-medium text-sm hover:bg-[#a01616] transition-colors shadow-sm">Delete</button>
            </form>
        </div>
    </div>
</div>

<script>
    // --- Real-time Search ---
    const searchInput = document.getElementById('searchInput');
    const roleRows = document.querySelectorAll('.role-row');

    if(searchInput) {
        searchInput.addEventListener('keyup', function(e) {
            const term = e.target.value.toLowerCase();
            
            roleRows.forEach(row => {
                const name = row.querySelector('.role-name').textContent.toLowerCase();
                if (name.includes(term)) {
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
        
        // Hide modal
        modal.classList.add('opacity-0', 'scale-95');
        
        // Hide backdrop
        backdrop.classList.add('opacity-0');
        
        setTimeout(() => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            backdrop.classList.add('hidden');
        }, 300);
    }

    // --- Edit / Delete Triggers ---
    function openEditModal(role, assignedTabIds) {
        document.getElementById('edit-name').value = role.name;
        document.getElementById('edit-desc').value = role.description || '';
        
        // Uncheck all first
        document.querySelectorAll('.edit-tab-checkbox').forEach(cb => cb.checked = false);
        
        // Check the assigned ones
        assignedTabIds.forEach(id => {
            const cb = document.getElementById(`edit-tab-${id}`);
            if (cb) cb.checked = true;
        });

        // Set form action
        const form = document.getElementById('edit-form');
        form.action = `/roles/${role.id}`;
        
        openModal('edit-role-modal');
    }

    function openDeleteModal(roleId, roleName, usersCount) {
        document.getElementById('delete-role-name').textContent = roleName;
        const submitBtn = document.getElementById('delete-submit-btn');
        const errorBanner = document.getElementById('delete-error-banner');
        
        if (usersCount > 0) {
            // Disable delete if users are assigned
            document.getElementById('delete-user-count').textContent = usersCount;
            errorBanner.classList.remove('hidden');
            submitBtn.disabled = true;
            submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
            submitBtn.classList.remove('hover:bg-[#a01616]');
        } else {
            // Enable delete
            errorBanner.classList.add('hidden');
            submitBtn.disabled = false;
            submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
            submitBtn.classList.add('hover:bg-[#a01616]');
        }
        
        // Set form action
        const form = document.getElementById('delete-form');
        form.action = `/roles/${roleId}`;
        
        openModal('delete-role-modal');
    }

    // Close modals on clicking backdrop
    if(backdrop) {
        backdrop.addEventListener('click', () => {
            ['create-role-modal', 'edit-role-modal', 'delete-role-modal'].forEach(id => {
                if (!document.getElementById(id).classList.contains('hidden')) {
                    closeModal(id);
                }
            });
        });
    }
</script>

@endsection
