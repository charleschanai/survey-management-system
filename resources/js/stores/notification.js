import { defineStore } from 'pinia';

export const useNotificationStore = defineStore('notification', {
    state: () => ({
        show: false,
        message: '',
        type: 'info',
        timer: null,
    }),
    actions: {
        showMessage(message, type = 'info') {
            this.message = message;
            this.type = type;
            this.show = true;
            if (this.timer) clearTimeout(this.timer);
            this.timer = setTimeout(() => {
                this.show = false;
            }, 4000);
        },
        success(message) {
            this.showMessage(message, 'success');
        },
        error(message) {
            this.showMessage(message, 'error');
        },
        info(message) {
            this.showMessage(message, 'info');
        },
        hide() {
            this.show = false;
            if (this.timer) clearTimeout(this.timer);
        },
    },
});
