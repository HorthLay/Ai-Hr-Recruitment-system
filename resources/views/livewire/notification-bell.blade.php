<div class="relative" x-data="{ open: false }" wire:poll.10s="loadNotifications">
    <button @click="open = !open" @click.outside="open = false" id="notification-btn"
        class="p-2 text-on-surface-variant hover:bg-surface-container-high rounded-full transition-colors relative focus:outline-none">
        <span class="material-symbols-outlined">notifications</span>
        
        <!-- Unread Badge -->
        @if($unreadCount > 0)
        <span class="absolute top-1 right-1 bg-red-500 text-white text-[10px] font-bold px-1.5 py-0.5 rounded-full">
            {{ $unreadCount > 99 ? '99+' : $unreadCount }}
        </span>
        @endif
    </button>

    <!-- Dropdown Menu -->
    <div x-show="open" 
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-75"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-95"
         class="absolute right-0 mt-2 w-80 bg-surface border border-outline-variant rounded-xl shadow-lg overflow-hidden z-50 origin-top-right" 
         style="display: none;">
        
        <div class="px-4 py-3 border-b border-outline-variant bg-surface-container flex justify-between items-center">
            <h3 class="font-headline-sm text-on-surface text-sm">Notifications</h3>
            @if(count($notifications) > 0 && $unreadCount > 0)
                <button wire:click="markAllAsRead" class="text-xs text-primary cursor-pointer hover:underline focus:outline-none">Mark all as read</button>
            @endif
        </div>
        
        <div class="max-h-80 overflow-y-auto custom-scrollbar" id="notification-list">
            @if(count($notifications) > 0)
                @foreach($notifications as $notification)
                    <div wire:click="markAsRead('{{ $notification['id'] }}')" 
                         class="notification-item p-4 border-b border-outline-variant hover:bg-surface-container-low transition-colors cursor-pointer {{ is_null($notification['read_at']) ? 'bg-primary/5' : '' }}">
                        <div class="flex items-start gap-3">
                            <div class="mt-1">
                                <span class="material-symbols-outlined text-primary text-sm {{ is_null($notification['read_at']) ? 'filled' : '' }}">notifications_active</span>
                            </div>
                            <div class="flex-1">
                                <p class="text-sm text-on-surface font-body-md leading-snug {{ is_null($notification['read_at']) ? 'font-semibold' : '' }}">
                                    {{ $notification['message'] }}
                                </p>
                                <span class="text-xs text-on-surface-variant mt-1 block">{{ $notification['created_at'] }}</span>
                            </div>
                            @if(is_null($notification['read_at']))
                                <div class="w-2 h-2 rounded-full bg-primary mt-1.5 notification-dot"></div>
                            @endif
                        </div>
                    </div>
                @endforeach
            @else
                <div class="p-6 text-center text-on-surface-variant text-sm font-body-md">
                    No notifications yet.
                </div>
            @endif
        </div>
        
        <div class="px-4 py-2 border-t border-outline-variant bg-surface-container text-center">
            <a href="#" class="text-xs text-primary hover:underline font-medium">View all notifications</a>
        </div>
    </div>
</div>
