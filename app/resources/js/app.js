import GLightbox from 'glightbox'
import 'glightbox/dist/css/glightbox.css'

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
