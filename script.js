const form = document.getElementById('userForm');
const message = document.getElementById('message');

form.addEventListener('submit', function(event) {
    const fullname = document.getElementById('fullname').value.trim();
    const email = document.getElementById('email').value.trim();
    const phone = document.getElementById('phone').value.trim();

    if (fullname === '' || email === '' || phone === '') {
        event.preventDefault();
        message.innerText = 'All fields are required';
        return;
    }

    const emailPattern = /^[^ ]+@[^ ]+\.[a-z]{2,3}$/;

    if (!email.match(emailPattern)) {
        event.preventDefault();
        message.innerText = 'Enter valid email';
        return;
    }

    if (phone.length < 10) {
        event.preventDefault();
        message.innerText = 'Phone number must be at least 10 digits';
        return;
    }

    message.innerText = '';
});