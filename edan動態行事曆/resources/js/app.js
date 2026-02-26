import './bootstrap';
import { createApp } from 'vue';
import gsap from 'gsap';

const app = createApp({});

// Global GSAP Exposure
window.gsap = gsap;

// Import Components here later
// ...

app.mount('#app');

// Page Entrance Animations
document.addEventListener('DOMContentLoaded', () => {
    gsap.from('.luxury-card', {
        duration: 1.2,
        y: 60,
        opacity: 0,
        stagger: 0.15,
        ease: 'expo.out',
        delay: 0.2
    });

    gsap.from('header', {
        duration: 1,
        y: -30,
        opacity: 0,
        ease: 'power3.out'
    });
});
