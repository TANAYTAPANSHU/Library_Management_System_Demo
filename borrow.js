document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('borrowForm').addEventListener('submit', function(e) {
        // Get the form fields
        var fullName =
        document.getElementById('fullName').value.trim();
        var email = document.getElementById('email').value.trim();
        var bookId = document.getElementById('bookId').value.trim();
        var borrowDate = document.getElementById('borrowDate').value.trim();
        // Validation checks
        if (!fullName || !email || !bookId || !borrowDate) {
            alert('All fields are required.');
            e.preventDefault();
            return;
        }
        // Email format check
        var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailPattern.test(email)) {
            alert('Please enter a valid email address.');
            e.preventDefault();
            return;
        }
        // Book ID number check
        if (isNaN(bookId)) {
            alert('Book ID must be a number.');
            e.preventDefault();
            return;
        }
    });
});