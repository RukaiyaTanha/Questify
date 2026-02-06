document.addEventListener("DOMContentLoaded", function() {
    const form = document.getElementById('attemptForm');
    const messageDiv = document.getElementById('message');

    form.addEventListener('submit', function(e){
        const answer = document.getElementById('answer').value.trim();
        if(answer === ''){
            e.preventDefault();
            messageDiv.textContent = "Please enter your answer!";
            messageDiv.style.color = "red";
        } else {
            messageDiv.textContent = "Submitting your quest...";
            messageDiv.style.color = "green";
        }
    });
});
