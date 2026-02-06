// Example: simple alert when clicking "View & Attempt"
document.addEventListener('DOMContentLoaded', () => {
    const links = document.querySelectorAll('.quest-card a');
    links.forEach(link => {
        link.addEventListener('click', () => {
            console.log('Redirecting to quest details...');
        });
    });
});
