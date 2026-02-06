// Simple client-side validation
document.addEventListener('DOMContentLoaded', () => {
    const form = document.querySelector('form');
    form.addEventListener('submit', e => {
        const username = form.username.value.trim();
        const email = form.email.value.trim();
        if(!username || !email){
            e.preventDefault();
            alert("Username and Email cannot be empty!");
        }
    });
});
