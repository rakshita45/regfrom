// script.js
$(document).ready(function(){
    // Form submission validation
    $('#registrationForm').submit(function(e){
        let isValid = true;

        // Validate required fields
        $('input[required], select[required], textarea[required]').each(function(){
            if ($(this).val().trim() === '') {
                alert(`Please fill in the ${$(this).prev().text() || $(this).attr('name')} field.`);
                isValid = false;
                return false;
            }
        });

        // Password confirmation validation
        let password = $('input[name="password"]').val();
        let confirmPassword = $('input[name="confirm_password"]').val();
        if (password !== confirmPassword) {
            alert("Passwords do not match!");
            isValid = false;
        }

        // Email confirmation validation
        let email = $('input[name="email"]').val();
        let confirmEmail = $('input[name="confirm_email"]').val();
        if (email !== confirmEmail) {
            alert("Emails do not match!");
            isValid = false;
        }

        if (!isValid) {
            e.preventDefault();
        }
    });
});
