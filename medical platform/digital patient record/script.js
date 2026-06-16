document.addEventListener('DOMContentLoaded', () => {
    const navbar = document.getElementById('navbar');

    // Add scroll effect to navbar
    window.addEventListener('scroll', () => {
        if (window.scrollY > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    });

    // Simple Intersection Observer for scroll animations
    const observerOptions = {
        threshold: 0.1,
        rootMargin: "0px 0px -50px 0px"
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);

    // Grab elements that could be animated on scroll
    const animatedElements = document.querySelectorAll('.feature-card, .contact-container, .section-title');
    animatedElements.forEach((el, index) => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(30px)';
        el.style.transition = `all 0.6s ease ${index * 0.1}s`;
        observer.observe(el);
    });

    // Form Handling (Basic JavaScript Interaction)
    const form = document.getElementById('registrationForm');
    const formStatus = document.getElementById('formStatus');

    if (form) {
        form.addEventListener('submit', (e) => {
            e.preventDefault();
            
            // Basic validation check
            const clinicName = document.getElementById('clinicName').value;
            const email = document.getElementById('email').value;
            const district = document.getElementById('district').value;

            if (clinicName && email && district) {
                // Simulate an API call or success state
                formStatus.style.display = 'block';
                formStatus.style.color = '#4ade80'; // Success green
                formStatus.textContent = `Thank you! Registration for ${clinicName} has been received.`;
                
                // Clear the form
                form.reset();

                // Hide message after 5 seconds
                setTimeout(() => {
                    formStatus.style.display = 'none';
                }, 5000);
            } else {
                formStatus.style.display = 'block';
                formStatus.style.color = '#f87171'; // Error red
                formStatus.textContent = 'Please fill out all required fields.';
            }
        });
    }
});
