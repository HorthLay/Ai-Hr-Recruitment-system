import Echo from 'laravel-echo';

import Pusher from 'pusher-js';
window.Pusher = Pusher;

window.Echo = new Echo({
    broadcaster: 'reverb',
    key: import.meta.env.VITE_REVERB_APP_KEY,
    wsHost: import.meta.env.VITE_REVERB_HOST,
    wsPort: import.meta.env.VITE_REVERB_PORT ?? 80,
    wssPort: import.meta.env.VITE_REVERB_PORT ?? 443,
    forceTLS: (import.meta.env.VITE_REVERB_SCHEME ?? 'https') === 'https',
    enabledTransports: ['ws', 'wss'],
});

const userId = document.querySelector('meta[name="user-id"]')?.getAttribute('content');

if (userId) {
    window.Echo.private(`App.Models.User.${userId}`)
        .listen('AdminAlertEvent', (notification) => {
            // Play Sound
            const audio = document.getElementById('notification-sound');
            if (audio) {
                audio.play().catch(error => console.log('Audio play failed:', error));
            }

            // Show Toast
            const container = document.getElementById('toast-container');
            if (container) {
                const toast = document.createElement('div');
                toast.className = 'bg-surface-container-high border border-primary/20 text-on-surface px-4 py-3 rounded-lg shadow-lg flex items-center gap-3 transform transition-all duration-300 translate-x-full opacity-0';
                toast.innerHTML = `
                    <span class="material-symbols-outlined text-primary">notifications_active</span>
                    <span class="font-body-md">${notification.message}</span>
                    <button class="ml-4 text-on-surface-variant hover:text-on-surface" onclick="this.parentElement.remove()">
                        <span class="material-symbols-outlined text-sm">close</span>
                    </button>
                `;
                container.appendChild(toast);
                
                // Animate in
                requestAnimationFrame(() => {
                    toast.classList.remove('translate-x-full', 'opacity-0');
                });
                
                // Auto remove after 5 seconds
                setTimeout(() => {
                    toast.classList.add('translate-x-full', 'opacity-0');
                    setTimeout(() => toast.remove(), 300);
                }, 5000);
            }

            // Update Badge
            const badge = document.getElementById('notification-badge');
            if (badge) {
                let currentCount = parseInt(badge.innerText.replace('+', '')) || 0;
                currentCount++;
                badge.innerText = currentCount > 99 ? '99+' : currentCount;
                badge.classList.remove('hidden');
            }

            // Update Dropdown List
            const list = document.getElementById('notification-list');
            const emptyState = document.getElementById('empty-notifications');
            if (emptyState) emptyState.remove();

            if (list) {
                const item = document.createElement('div');
                item.className = 'notification-item p-4 border-b border-outline-variant bg-primary/5 hover:bg-surface-container-low transition-colors cursor-pointer';
                item.setAttribute('data-id', notification.id);
                item.setAttribute('data-read', 'false');
                item.innerHTML = `
                    <div class="flex items-start gap-3">
                        <div class="mt-1">
                            <span class="material-symbols-outlined text-primary text-sm filled">notifications_active</span>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm text-on-surface font-body-md leading-snug font-semibold">
                                ${notification.message}
                            </p>
                            <span class="text-xs text-on-surface-variant mt-1 block">Just now</span>
                        </div>
                        <div class="w-2 h-2 rounded-full bg-primary mt-1.5 notification-dot"></div>
                    </div>
                `;
                list.prepend(item);
                
                // Add click listener for new item
                item.addEventListener('click', function() {
                    const id = this.getAttribute('data-id');
                    const isRead = this.getAttribute('data-read') === 'true';
                    const msgText = this.querySelector('p').innerText;
                    const timeText = this.querySelector('span.text-xs').innerText;
                    
                    if (window.openNotificationModal) {
                        window.openNotificationModal(msgText, timeText);
                    }
                    
                    if (!isRead) {
                        fetch(`/notifications/${id}/mark-as-read`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                            }
                        }).then(res => res.json()).then(data => {
                            if (data.success) {
                                this.setAttribute('data-read', 'true');
                                this.classList.remove('bg-primary/5');
                                
                                const icon = this.querySelector('.material-symbols-outlined');
                                if (icon) icon.classList.remove('filled');
                                
                                const text = this.querySelector('p');
                                if (text) text.classList.remove('font-semibold');
                                
                                const dot = this.querySelector('.notification-dot');
                                if (dot) dot.remove();

                                if (badge) {
                                    let count = parseInt(badge.innerText.replace('+', ''));
                                    if (count > 0) {
                                        count--;
                                        if (count === 0) {
                                            badge.classList.add('hidden');
                                        } else {
                                            badge.innerText = count;
                                        }
                                    }
                                }
                            }
                        });
                    }
                });
            }
        });
}
