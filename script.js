$(document).ready(function() {
    // Handle form submission
    $('#registrationForm').on('submit', function(e) {
        e.preventDefault();
        
        // Disable submit button to prevent multiple submissions
        $('#submitBtn').prop('disabled', true).text('Submitting...');
        
        // Basic client-side validation
        if (!validateForm()) {
            $('#submitBtn').prop('disabled', false).text('Submit Registration');
            return false;
        }
        
        // Get form data
        var formData = $(this).serialize();
        
        // Submit form via AJAX
        $.ajax({
            url: 'process.php',
            type: 'POST',
            data: formData,
            dataType: 'html',
            success: function(response) {
                // Hide the form
                $('.form-wrapper').slideUp(300);
                
                // Show the result
                $('#result').html(response).slideDown(400);
                
                // Scroll to result
                $('html, body').animate({
                    scrollTop: $('#result').offset().top - 20
                }, 500);
            },
            error: function() {
                alert('An error occurred while submitting the form. Please try again.');
                $('#submitBtn').prop('disabled', false).text('Submit Registration');
            }
        });
    });
    
    // Form validation function
    function validateForm() {
        var isValid = true;
        
        // Remove previous error styles
        $('.form-group input, .form-group select, .form-group textarea').removeClass('error');
        $('.error-message').remove();
        
        // Validate required fields
        $('#registrationForm input[required], #registrationForm select[required], #registrationForm textarea[required]').each(function() {
            if ($(this).val().trim() === '') {
                $(this).addClass('error');
                isValid = false;
            }
        });
        
        // Validate email format
        var email = $('#email').val();
        var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (email && !emailRegex.test(email)) {
            $('#email').addClass('error');
            isValid = false;
        }
        
        // Validate phone (basic validation)
        var phone = $('#phone').val();
        if (phone && !/^[\d\s\-\+\(\)]+$/.test(phone)) {
            $('#phone').addClass('error');
            isValid = false;
        }
        
        if (!isValid) {
            showError('Please fill in all required fields correctly.');
        }
        
        return isValid;
    }
    
    // Show error message
    function showError(message) {
        var errorHtml = '<div class="error-message">' + message + '</div>';
        $('#registrationForm').prepend(errorHtml);
        
        // Remove error message after 5 seconds
        setTimeout(function() {
            $('.error-message').fadeOut(function() {
                $(this).remove();
            });
        }, 5000);
    }
    
    // Add error styling to CSS dynamically
    if (!$('#dynamic-error-style').length) {
        $('<style id="dynamic-error-style">')
            .prop('type', 'text/css')
            .html('.error { border-color: #dc3545 !important; box-shadow: 0 0 0 3px rgba(220, 53, 69, 0.1) !important; }')
            .appendTo('head');
    }
    
    // Print functionality
    window.printRegistration = function() {
        window.print();
    };
});

