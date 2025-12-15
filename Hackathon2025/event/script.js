const container = document.querySelector('.container');
const signinBtn = document.querySelector('.signin-btn');
const loginBtn = document.querySelector('.login-btn');

signinBtn.addEventListener('click', () => {
    container.classList.add('active');
});

loginBtn.addEventListener('click', () => {
    container.classList.remove('active');
});

        function navigate() {
            const userType = document.getElementById('userType').value;
            if (userType === 'student') {
                window.location.href = 'studentPage.html'; // Replace with the actual student page URL
            } else if (userType === 'organizer') {
                window.location.href = 'organizerPage.html'; // Replace with the actual organizer page URL
            } else {
                alert('Please select a user type!');
            }
        }