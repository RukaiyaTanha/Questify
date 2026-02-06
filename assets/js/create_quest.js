// Example: basic validation or enhancement
document.addEventListener('DOMContentLoaded', () => {
    const form = document.querySelector('.create-quest-form');
    form.addEventListener('submit', (e) => {
        const title = document.getElementById('title').value.trim();
        const desc = document.getElementById('description').value.trim();
        if(title === '' || desc === ''){
            e.preventDefault();
            alert("Please fill in all fields!");
        }
    });
});
