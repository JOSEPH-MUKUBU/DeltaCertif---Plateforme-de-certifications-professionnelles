import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static targets = ['timer', 'question', 'form']
    static values = {
        duration: Number,
        examId: Number
    }

    connect() {
        this.timeRemaining = this.durationValue * 60; // Convertir en secondes
        this.startTimer();
    }

    disconnect() {
        if (this.timerInterval) {
            clearInterval(this.timerInterval);
        }
    }

    startTimer() {
        this.updateTimerDisplay();

        this.timerInterval = setInterval(() => {
            this.timeRemaining--;
            this.updateTimerDisplay();

            if (this.timeRemaining <= 0) {
                this.submitExam();
            }

            // Avertissement à 5 minutes
            if (this.timeRemaining === 300) {
                this.showWarning('Plus que 5 minutes !');
            }
        }, 1000);
    }

    updateTimerDisplay() {
        const minutes = Math.floor(this.timeRemaining / 60);
        const seconds = this.timeRemaining % 60;

        const display = `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
        this.timerTarget.textContent = display;

        // Changer la couleur si moins de 5 minutes
        if (this.timeRemaining < 300) {
            this.timerTarget.classList.add('text-red-600');
        }
    }

    submitExam() {
        if (this.timerInterval) {
            clearInterval(this.timerInterval);
        }

        if (confirm('Êtes-vous sûr de vouloir soumettre votre examen ?')) {
            this.formTarget.submit();
        }
    }

    showWarning(message) {
        const warning = document.createElement('div');
        warning.className = 'fixed top-4 right-4 px-6 py-3 rounded-lg shadow-lg bg-orange-500 text-white animate-fadeIn z-50';
        warning.textContent = message;

        document.body.appendChild(warning);

        setTimeout(() => {
            warning.classList.add('opacity-0');
            setTimeout(() => warning.remove(), 300);
        }, 3000);
    }
}
