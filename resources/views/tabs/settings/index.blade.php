@extends('home.layouts.app')

@section('title', 'Settings | RecruitAI')
@section('page_title', 'Account Settings')
@section('page_description', 'Manage your profile, password, and connected accounts.')

@section('content')

@if(session('success'))
<div class="mb-6 bg-green-50 border-l-4 border-green-500 p-4 rounded-lg shadow-sm">
    <div class="flex items-center">
        <span class="material-symbols-outlined text-green-500 mr-3">check_circle</span>
        <p class="text-green-700 font-medium">{{ session('success') }}</p>
    </div>
</div>
@endif

@if($errors->any())
<div class="mb-6 bg-error/10 border-l-4 border-error p-4 rounded-lg shadow-sm">
    <div class="flex items-center mb-2">
        <span class="material-symbols-outlined text-error mr-3">error</span>
        <p class="text-error font-medium">Please correct the following errors:</p>
    </div>
    <ul class="list-disc list-inside text-sm text-error/80 ml-9">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    
    <!-- Profile Information -->
    <div class="lg:col-span-2 bg-surface border border-outline-variant rounded-2xl shadow-sm overflow-hidden">
        <div class="px-6 py-5 border-b border-outline-variant bg-surface-container-lowest">
            <h3 class="font-headline-md text-on-surface font-bold flex items-center gap-2">
                <span class="material-symbols-outlined text-primary">person</span> Profile Information
            </h3>
            <p class="text-sm text-on-surface-variant mt-1">Update your account's profile information.</p>
        </div>
        <form action="{{ route('settings.profile') }}" method="POST" enctype="multipart/form-data" class="p-6">
            @csrf
            @method('PUT')
            
            <div class="flex items-center gap-6 mb-8">
                <div class="relative group">
                    <img id="profile-preview" src="{{ $user->photo ? asset('storage/'.$user->photo) : 'https://ui-avatars.com/api/?name='.urlencode($user->name).'&background=006193&color=fff' }}" alt="{{ $user->name }}" class="w-20 h-20 rounded-full object-cover border-4 border-surface shadow-sm">
                    <label for="photo-upload" class="absolute bottom-0 right-0 w-7 h-7 bg-primary text-white rounded-full flex items-center justify-center cursor-pointer shadow-md hover:bg-primary-container transition-colors border-2 border-surface" title="Change Photo">
                        <span class="material-symbols-outlined text-[14px]">edit</span>
                    </label>
                    <input id="photo-upload" type="file" name="photo" accept="image/*" class="hidden" onchange="previewProfileImage(event)">
                </div>
                <div>
                    <h4 class="font-bold text-on-surface text-lg">{{ $user->name }}</h4>
                    <p class="text-sm text-on-surface-variant">{{ $user->email ?? 'No email provided' }}</p>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-primary/10 text-primary mt-2">
                        {{ $user->role->name ?? 'User' }}
                    </span>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-on-surface mb-1">Full Name</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full px-4 py-2.5 border border-outline-variant rounded-xl focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all text-sm bg-surface shadow-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-on-surface mb-1">Gender</label>
                    <select name="gender" class="w-full px-4 py-2.5 border border-outline-variant rounded-xl focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all text-sm bg-surface shadow-sm">
                        <option value="male" {{ $user->gender == 'male' ? 'selected' : '' }}>Male</option>
                        <option value="female" {{ $user->gender == 'female' ? 'selected' : '' }}>Female</option>
                        <option value="other" {{ $user->gender == 'other' ? 'selected' : '' }}>Other</option>
                    </select>
                </div>
            </div>
            
            <div class="mt-6 flex justify-end">
                <button type="submit" class="px-5 py-2.5 bg-primary text-white rounded-xl font-medium text-sm hover:bg-primary-container transition-all shadow-sm active:scale-95 flex items-center gap-2">
                    <span class="material-symbols-outlined text-[18px]">save</span> Save Changes
                </button>
            </div>
        </form>
    </div>

    <!-- Right Column (Password & Linked Accounts) -->
    <div class="lg:col-span-1 space-y-6">
        
        <!-- Connected Accounts -->
        <div class="bg-surface border border-outline-variant rounded-2xl shadow-sm overflow-hidden">
            <div class="px-6 py-5 border-b border-outline-variant bg-surface-container-lowest">
                <h3 class="font-headline-md text-on-surface font-bold flex items-center gap-2">
                    <span class="material-symbols-outlined text-[#4285F4]">link</span> Connected Accounts
                </h3>
            </div>
            <div class="p-6 space-y-5">
                
                <!-- Google Account -->
                <div class="flex items-center justify-between p-4 border border-outline-variant rounded-xl {{ $user->google_id ? 'bg-green-50/30 border-green-200' : 'bg-surface-container-lowest' }}">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-white flex items-center justify-center shadow-sm border border-outline-variant">
                            <!-- Simple Google G Logo -->
                            <svg class="w-5 h-5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/><path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/><path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/><path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/></svg>
                        </div>
                        <div>
                            <h4 class="font-bold text-sm text-on-surface">Google</h4>
                            @if($user->google_id)
                                <p class="text-xs text-green-600 font-medium flex items-center gap-1"><span class="material-symbols-outlined text-[14px]">check_circle</span> Connected</p>
                            @else
                                <p class="text-xs text-on-surface-variant">Not connected</p>
                            @endif
                        </div>
                    </div>
                    <div>
                        @if($user->google_id)
                            <form action="{{ route('settings.unbind.google') }}" method="POST">
                                @csrf
                                <button type="submit" onclick="return confirm('Are you sure you want to unlink your Google account?')" class="text-xs font-bold text-error hover:bg-error/10 px-3 py-1.5 rounded-lg transition-colors">Unlink</button>
                            </form>
                        @else
                            <a href="{{ route('auth.google') }}" class="text-xs font-bold text-primary bg-primary/10 hover:bg-primary/20 px-3 py-1.5 rounded-lg transition-colors inline-block">Bind</a>
                        @endif
                    </div>
                </div>

                <!-- Telegram Account -->
                <div class="flex items-center justify-between p-4 border border-outline-variant rounded-xl {{ $user->telegram_id ? 'bg-green-50/30 border-green-200' : 'bg-surface-container-lowest' }}">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-[#0088cc] flex items-center justify-center shadow-sm text-white">
                            <span class="material-symbols-outlined text-[20px]">send</span>
                        </div>
                        <div>
                            <h4 class="font-bold text-sm text-on-surface">Telegram</h4>
                            @if($user->telegram_id)
                                <p class="text-xs text-green-600 font-medium flex items-center gap-1"><span class="material-symbols-outlined text-[14px]">check_circle</span> Connected</p>
                            @else
                                <p class="text-xs text-on-surface-variant">Not connected</p>
                            @endif
                        </div>
                    </div>
                    <div>
                        @if($user->telegram_id)
                            <form action="{{ route('settings.unbind.telegram') }}" method="POST">
                                @csrf
                                <button type="submit" onclick="return confirm('Are you sure you want to unlink your Telegram account?')" class="text-xs font-bold text-error hover:bg-error/10 px-3 py-1.5 rounded-lg transition-colors">Unlink</button>
                            </form>
                        @else
                            <button type="button" onclick="openTelegramBindModal()" class="text-xs font-bold text-primary bg-primary/10 hover:bg-primary/20 px-3 py-1.5 rounded-lg transition-colors">Bind</button>
                        @endif
                    </div>
                </div>

            </div>
        </div>

        <!-- Change Password -->
        <div class="bg-surface border border-outline-variant rounded-2xl shadow-sm overflow-hidden">
            <div class="px-6 py-5 border-b border-outline-variant bg-surface-container-lowest">
                <h3 class="font-headline-md text-on-surface font-bold flex items-center gap-2">
                    <span class="material-symbols-outlined text-warning">lock</span> Change Password
                </h3>
            </div>
            <form action="{{ route('settings.password') }}" method="POST" class="p-6 space-y-4">
                @csrf
                @method('PUT')
                
                <div>
                    <label class="block text-sm font-medium text-on-surface mb-1">Current Password</label>
                    <input type="password" name="current_password" required class="w-full px-4 py-2 border border-outline-variant rounded-xl focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all text-sm bg-surface shadow-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-on-surface mb-1">New Password</label>
                    <input type="password" name="new_password" required minlength="8" class="w-full px-4 py-2 border border-outline-variant rounded-xl focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all text-sm bg-surface shadow-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-on-surface mb-1">Confirm New Password</label>
                    <input type="password" name="new_password_confirmation" required minlength="8" class="w-full px-4 py-2 border border-outline-variant rounded-xl focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all text-sm bg-surface shadow-sm">
                </div>
                
                <div class="pt-2">
                    <button type="submit" class="w-full py-2.5 bg-surface text-on-surface border border-outline-variant rounded-xl font-medium text-sm hover:bg-surface-container-low transition-all shadow-sm active:scale-95">
                        Update Password
                    </button>
                </div>
            </form>
        </div>

    </div>
</div>

<!-- Telegram Bind Modal -->
<div id="modal-backdrop" class="fixed inset-0 bg-inverse-surface/40 backdrop-blur-sm z-[60] hidden opacity-0 transition-opacity duration-300"></div>

<div id="telegram-bind-modal" class="fixed inset-0 z-[70] hidden items-center justify-center p-4 sm:p-0 opacity-0 transition-all duration-300 scale-95 pointer-events-none">
    <div class="bg-surface rounded-2xl shadow-xl border border-outline-variant w-full max-w-sm overflow-hidden pointer-events-auto flex flex-col text-center p-6 relative">
        <button onclick="closeTelegramBindModal()" class="absolute top-4 right-4 text-on-surface-variant hover:bg-surface-container p-1 rounded-lg transition-colors">
            <span class="material-symbols-outlined">close</span>
        </button>
        
        <div class="w-16 h-16 bg-[#0088cc]/10 text-[#0088cc] rounded-full flex items-center justify-center mx-auto mb-4">
            <span class="material-symbols-outlined text-[32px]">send</span>
        </div>
        <h3 class="font-headline-md text-on-surface font-bold mb-2">Bind Telegram</h3>
        <p class="text-sm text-on-surface-variant mb-6">Send the following command to our Telegram Bot to securely link your account.</p>
        
        <!-- Loading State -->
        <div id="bind-loading" class="py-4">
            <div class="animate-spin w-8 h-8 border-4 border-primary border-t-transparent rounded-full mx-auto"></div>
            <p class="text-xs text-on-surface-variant mt-3">Generating secure session...</p>
        </div>

        <!-- Command State -->
        <div id="bind-content" class="hidden">
            <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-4 mb-4 relative group">
                <code id="bind-command" class="text-primary font-mono font-bold text-lg select-all"></code>
                <button onclick="copyBindCommand()" class="absolute top-2 right-2 p-1.5 bg-surface rounded shadow-sm opacity-0 group-hover:opacity-100 transition-opacity text-on-surface-variant hover:text-primary" title="Copy">
                    <span class="material-symbols-outlined text-[16px]">content_copy</span>
                </button>
            </div>
            
            <a href="https://t.me/{{ env('TELEGRAM_BOT_USERNAME', 'YourBotUsername') }}" target="_blank" class="block w-full py-2.5 bg-[#0088cc] text-white rounded-xl font-medium text-sm hover:bg-[#0077b3] transition-all shadow-sm active:scale-95 mb-4">
                Open Telegram App
            </a>
            
            <div class="flex items-center justify-center gap-2 text-primary animate-pulse">
                <span class="material-symbols-outlined text-[18px]">sync</span>
                <span class="text-xs font-bold">Waiting for connection...</span>
            </div>
        </div>
    </div>
</div>

<script>
    let bindPollingInterval = null;

    function previewProfileImage(event) {
        const input = event.target;
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('profile-preview').src = e.target.result;
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    function openTelegramBindModal() {
        const modal = document.getElementById('telegram-bind-modal');
        const backdrop = document.getElementById('modal-backdrop');
        
        backdrop.classList.remove('hidden');
        setTimeout(() => backdrop.classList.remove('opacity-0'), 10);
        
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        setTimeout(() => modal.classList.remove('opacity-0', 'scale-95'), 10);

        // Reset UI
        document.getElementById('bind-loading').classList.remove('hidden');
        document.getElementById('bind-content').classList.add('hidden');

        // Fetch session
        fetch("{{ url('/settings/telegram-bind-session') }}", {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            }
        })
        .then(res => res.json())
        .then(data => {
            const sessionId = data.session_id;
            document.getElementById('bind-command').innerText = `/start bind_${sessionId}`;
            
            document.getElementById('bind-loading').classList.add('hidden');
            document.getElementById('bind-content').classList.remove('hidden');
            
            startBindPolling(sessionId);
        });
    }

    function closeTelegramBindModal() {
        const modal = document.getElementById('telegram-bind-modal');
        const backdrop = document.getElementById('modal-backdrop');
        
        modal.classList.add('opacity-0', 'scale-95');
        backdrop.classList.add('opacity-0');
        
        setTimeout(() => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            backdrop.classList.add('hidden');
        }, 300);

        if (bindPollingInterval) {
            clearInterval(bindPollingInterval);
        }
    }

    function startBindPolling(sessionId) {
        if (bindPollingInterval) clearInterval(bindPollingInterval);
        
        bindPollingInterval = setInterval(() => {
            fetch(`{{ url('/settings/telegram-bind-status') }}/${sessionId}`)
                .then(res => res.json())
                .then(data => {
                    if (data.status === 'success') {
                        clearInterval(bindPollingInterval);
                        window.location.reload(); // Reload to show success message and updated state
                    }
                });
        }, 2000);
    }

    function copyBindCommand() {
        const cmd = document.getElementById('bind-command').innerText;
        navigator.clipboard.writeText(cmd).then(() => {
            // Optional: show a small toast or change icon temporarily
        });
    }
</script>

@endsection
