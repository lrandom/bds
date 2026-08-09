import Alpine from 'alpinejs'
import GLightbox from 'glightbox'
import 'glightbox/dist/css/glightbox.css'

window.Alpine = Alpine
Alpine.start()

// Init GLightbox on page load
document.addEventListener('DOMContentLoaded', () => {
    if (document.querySelector('.glightbox')) {
        GLightbox({ selector: '.glightbox' })
    }
})

// Re-init after Livewire updates
document.addEventListener('livewire:navigated', () => {
    GLightbox({ selector: '.glightbox' })
})
