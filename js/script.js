/**
 * COLLEGE INTERNSHIP MANAGEMENT SYSTEM - Client-side JS Utilities
 */

document.addEventListener('DOMContentLoaded', function () {

    // 1. Sidebar Toggle Mobile
    const toggleBtn = document.getElementById('sidebarToggle');
    const sidebar = document.querySelector('.sidebar');
    if (toggleBtn && sidebar) {
        toggleBtn.addEventListener('click', function () {
            sidebar.classList.toggle('show');
        });
    }

    // 2. Demo Credentials Autofill Helper
    const demoButtons = document.querySelectorAll('.fill-demo');
    if (demoButtons.length > 0) {
        demoButtons.forEach(btn => {
            btn.addEventListener('click', function (e) {
                e.preventDefault();
                const email = this.getAttribute('data-email');
                const password = this.getAttribute('data-password');
                const role = this.getAttribute('data-role');

                const emailField = document.getElementById('email');
                const passField = document.getElementById('password');
                const roleField = document.getElementById('role');

                if (emailField) emailField.value = email;
                if (passField) passField.value = password;
                if (roleField) roleField.value = role;
            });
        });
    }

    // 3. Client-side Form Validation
    const forms = document.querySelectorAll('form.needs-validation');
    forms.forEach(form => {
        form.addEventListener('submit', function (e) {
            let isValid = true;
            let errorMsg = '';

            // GPA Validation
            const gpaInput = form.querySelector('input[name="gpa"]');
            if (gpaInput && gpaInput.value !== '') {
                const gpaVal = parseFloat(gpaInput.value);
                if (isNaN(gpaVal) || gpaVal < 0.0 || gpaVal > 4.0) {
                    isValid = false;
                    errorMsg += 'GPA must be a number between 0.00 and 4.00.\n';
                }
            }

            // Phone Validation
            const phoneInput = form.querySelector('input[name="phone"], input[name="contact_phone"]');
            if (phoneInput && phoneInput.value !== '') {
                const phoneRegex = /^[0-9+\-\s]{10,15}$/;
                if (!phoneRegex.test(phoneInput.value)) {
                    isValid = false;
                    errorMsg += 'Phone number must contain between 10 and 15 digits.\n';
                }
            }

            // Internship Dates Validation
            const startDateInput = form.querySelector('input[name="start_date"]');
            const endDateInput = form.querySelector('input[name="end_date"]');
            const deadlineInput = form.querySelector('input[name="application_deadline"]');

            if (startDateInput && endDateInput && startDateInput.value && endDateInput.value) {
                const start = new Date(startDateInput.value);
                const end = new Date(endDateInput.value);
                if (start >= end) {
                    isValid = false;
                    errorMsg += 'Start date must be strictly before end date.\n';
                }
            }

            if (startDateInput && deadlineInput && startDateInput.value && deadlineInput.value) {
                const start = new Date(startDateInput.value);
                const deadline = new Date(deadlineInput.value);
                if (deadline > start) {
                    isValid = false;
                    errorMsg += 'Application deadline cannot be after the internship start date.\n';
                }
            }

            // Resume File Validation
            const resumeInput = form.querySelector('input[type="file"][name="resume"]');
            if (resumeInput && resumeInput.files.length > 0) {
                const file = resumeInput.files[0];
                const fileSizeMB = file.size / (1024 * 1024);
                const fileExt = file.name.split('.').pop().toLowerCase();

                if (fileExt !== 'pdf') {
                    isValid = false;
                    errorMsg += 'Resume must be a PDF document (.pdf).\n';
                }

                if (fileSizeMB > 5) {
                    isValid = false;
                    errorMsg += 'Resume file size cannot exceed 5 MB.\n';
                }
            }

            if (!isValid) {
                e.preventDefault();
                alert('Form Validation Error:\n' + errorMsg);
            }
        });
    });

    // 4. Interactive Rating Stars Handler
    const ratingStarContainers = document.querySelectorAll('.rating-input-group');
    ratingStarContainers.forEach(container => {
        const stars = container.querySelectorAll('.fa-star');
        const hiddenInput = container.querySelector('input[type="hidden"]');

        stars.forEach((star, idx) => {
            star.addEventListener('click', function () {
                const rating = idx + 1;
                if (hiddenInput) hiddenInput.value = rating;
                
                stars.forEach((s, i) => {
                    if (i < rating) {
                        s.classList.add('active');
                        s.classList.remove('far');
                        s.classList.add('fas');
                    } else {
                        s.classList.remove('active');
                        s.classList.remove('fas');
                        s.classList.add('far');
                    }
                });
            });
        });
    });

    // 5. Client Table Quick Search
    const searchInput = document.getElementById('tableSearch');
    if (searchInput) {
        searchInput.addEventListener('keyup', function () {
            const filter = this.value.toLowerCase();
            const tableRows = document.querySelectorAll('.table tbody tr');

            tableRows.forEach(row => {
                const text = row.textContent.toLowerCase();
                if (text.indexOf(filter) > -1) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    }
});
