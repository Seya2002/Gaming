
    document.getElementById('signupForm').addEventListener('submit', function(event) {
        event.preventDefault();

        let formData = new FormData(this);

        fetch('register.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            document.getElementById('error-message').textContent = data.message;
            if (data.status === "success") {
                window.location.href = "login.php";
            }
        })
        .catch(error => console.error('Error:', error));
    });

    document.getElementById('loginForm').addEventListener('submit', function(event) {
        event.preventDefault();

        let formData = new FormData(this);

        fetch('login.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            document.getElementById('error-message').textContent = data.message;
            if (data.status === "success") {
                window.location.href = "dashboard.html";
            }
        })
        .catch(error => console.error('Error:', error));
    });

