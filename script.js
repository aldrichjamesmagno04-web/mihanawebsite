document.getElementById("volunteerForm").addEventListener("submit", function (e) {

    const birthdate = document.getElementById("birthdate").value;
    const phone = document.getElementById("phone").value;

    // Validate birthdate numeric-only format MM/DD/YYYY
    const birthdatePattern = /^[0-9]{2}\/[0-9]{2}\/[0-9]{4}$/;
    if (!birthdatePattern.test(birthdate)) {
        alert("Birthdate must be numeric and in MM/DD/YYYY format.");
        e.preventDefault();
    }

    // Validate phone number
    const phonePattern = /^09\d{9}$/;
    if (!phonePattern.test(phone)) {
        alert("Please enter a valid phone number (Ex: 09XXXXXXXXX)");
        e.preventDefault();
    }

    // Check checkboxes
    const days = document.querySelectorAll("input[name='days[]']:checked");
    if (days.length === 0) {
        alert("Please select at least one available day.");
        e.preventDefault();
    }
});
