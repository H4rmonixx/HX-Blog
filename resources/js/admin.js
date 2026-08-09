import Alpine from 'alpinejs';
import { createIcons, icons } from 'lucide';

// Alerts system
document.addEventListener('alpine:init', () => {
    Alpine.data('alertSystem', () => ({
        alerts: [],
        maxAlerts: 6,
        
        add(type, message, duration = 5000) {
            const id = Date.now() + Math.random();
            const alert = {
                id,
                type,
                message,
                duration,
                visible: true
            };
            
            this.alerts.unshift(alert);
            
            if (this.alerts.length > this.maxAlerts) {
                this.alerts.pop();
            }
            
            if (duration > 0) {
                setTimeout(() => {
                    this.remove(id);
                }, duration);
            }

            setTimeout(() => {
                window.createIcons({ icons });
            }, 0);
            
            return id;
        },
        
        remove(id) {
            this.alerts = this.alerts.filter(alert => alert.id !== id);
        },
        
        clear() {
            this.alerts = [];
        },
        
        init() {
            window.alerts = {
                success: (message, duration) => this.add('success', message, duration),
                error: (message, duration) => this.add('error', message, duration),
                warning: (message, duration) => this.add('warning', message, duration),
                info: (message, duration) => this.add('info', message, duration),
                remove: (id) => this.remove(id),
                clear: () => this.clear()
            };
        }
    }));
});

window.showAlert = (type, message, duration = 5000) => {
    if (window.alerts) {
        switch(type) {
            case 'success':
                window.alerts.success(message, duration);
                break;
            case 'error':
                window.alerts.error(message, duration);
                break;
            case 'warning':
                window.alerts.warning(message, duration);
                break;
            case 'info':
                window.alerts.info(message, duration);
                break;
            default:
                window.alerts.info(message, duration);
        }
    } else {
        console.warn('Alerts not initalized');
    }
};

window.Alpine = Alpine;
Alpine.start();

/* LUCIDE ICONS */
window.createIcons = createIcons;
window.icons = icons;
createIcons({ icons });