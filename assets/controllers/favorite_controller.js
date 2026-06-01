import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static values = {
        certificationId: Number,
        favoriteUrl: String,
        checkUrl: String,
        csrfToken: String
    }

    connect() {
        this.checkFavoriteStatus();
    }

    async checkFavoriteStatus() {
        try {
            const response = await fetch(this.checkUrlValue);
            const data = await response.json();

            this.updateButton(data.isFavorite);
        } catch (error) {
            console.error('Erreur lors de la vérification du favori:', error);
        }
    }

    async toggle(event) {
        event.preventDefault();

        try {
            const response = await fetch(this.favoriteUrlValue, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-Token': this.csrfTokenValue
                }
            });

            const data = await response.json();

            if (data.success) {
                this.updateButton(data.action === 'added');
                this.showNotification(data.message);
            }
        } catch (error) {
            console.error('Erreur lors du toggle favori:', error);
            this.showNotification('Une erreur est survenue', 'error');
        }
    }

    updateButton(isFavorite) {
        const button = this.element;

        if (isFavorite) {
            button.innerHTML = 'Retirer des favoris';
            button.classList.remove('btn-secondary');
            button.classList.add('btn-accent');
        } else {
            button.innerHTML = 'Ajouter aux favoris';
            button.classList.remove('btn-accent');
            button.classList.add('btn-secondary');
        }
    }

    showNotification(message, type = 'success') {
        // Créer une notification toast
        const toast = document.createElement('div');
        toast.className = `fixed top-4 right-4 px-6 py-3 rounded-lg shadow-lg text-white animate-fadeIn z-50 ${type === 'success' ? 'bg-green-500' : 'bg-red-500'
            }`;
        toast.textContent = message;

        document.body.appendChild(toast);

        setTimeout(() => {
            toast.classList.add('opacity-0');
            setTimeout(() => toast.remove(), 300);
        }, 3000);
    }
}
