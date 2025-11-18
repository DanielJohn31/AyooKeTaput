const hamburger = document.getElementById('hamburger');
const sidebar = document.querySelector('.sidebar');
const mainContent = document.querySelector('.main-content');

hamburger.addEventListener('click', () => {
    sidebar.classList.toggle('active');
    mainContent.classList.toggle('shifted');
    mainContent.classList.toggle('overlay');
});

// Klik di luar sidebar -> sidebar tertutup
document.addEventListener('click', (e) => {
    if (!sidebar.contains(e.target) && !hamburger.contains(e.target)) {
        sidebar.classList.remove('active');
        mainContent.classList.remove('shifted');
        mainContent.classList.remove('overlay');
    }
});