import './bootstrap';
import { createApp } from 'vue';
import gsap from 'gsap';

const app = createApp({});

// Global GSAP Exposure
window.gsap = gsap;

// Import Components
import TodoistDeck from './components/TodoistDeck.vue';

app.component('todoist-deck', TodoistDeck);

app.mount('#app');

/* 
// Disabled per user feedback: GSAP causing faded/greyish entrance feeling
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
*/
