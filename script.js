
const hamburger = document.getElementById('hamburger');
const navMenu = document.getElementById('navMenu');

hamburger.addEventListener('click', () => {
    hamburger.classList.toggle('active');
    navMenu.classList.toggle('active');
});


document.querySelectorAll('.nav-menu a').forEach(link => {
    link.addEventListener('click', () => {
        hamburger.classList.remove('active');
        navMenu.classList.remove('active');
    });
});


const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
};

const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('animate-in');
        }
    });
}, observerOptions);

document.querySelectorAll('.announcement-card, .event-card, .link-card').forEach(card => {
    observer.observe(card);
});


const newsletterForm = document.querySelector('.newsletter-form');
if (newsletterForm) {
    newsletterForm.addEventListener('submit', (e) => {
        e.preventDefault();
        const emailInput = newsletterForm.querySelector('input[type="email"]');
        if (emailInput.value && isValidEmail(emailInput.value)) {
            alert('Thank you for subscribing to our newsletter!');
            emailInput.value = '';
        } else {
            alert('Please enter a valid email address.');
        }
    });
}

function isValidEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}


function updateCountdown() {
    const eventDate = new Date('2023-09-25');
    const now = new Date();
    const diff = eventDate - now;
    
    if (diff > 0) {
        const days = Math.floor(diff / (1000 * 60 * 60 * 24));
        const hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        
        const countdownElement = document.getElementById('event-countdown');
        if (countdownElement) {
            countdownElement.textContent = `${days} days and ${hours} hours remaining`;
        }
    }
}


updateCountdown();
setInterval(updateCountdown, 3600000); 


const tabButtons = document.querySelectorAll('.tab-btn');
if (tabButtons.length > 0) {
    tabButtons.forEach(button => {
        button.addEventListener('click', () => {
            
            tabButtons.forEach(btn => btn.classList.remove('active'));
            
            button.classList.add('active');
            
            const filterValue = button.getAttribute('data-tab');
            filterEvents(filterValue);
        });
    });
}

function filterEvents(status) {
    const eventCards = document.querySelectorAll('.event-card.detailed');
    
    eventCards.forEach(card => {
        const cardStatus = card.getAttribute('data-status');
        
        if (status === 'all' || cardStatus === status) {
            card.style.display = 'flex';
        } else {
            card.style.display = 'none';
        }
    });
}

const galleryFilterButtons = document.querySelectorAll('.gallery-filter .filter-btn');
if (galleryFilterButtons.length > 0) {
    galleryFilterButtons.forEach(button => {
        button.addEventListener('click', () => {
            
            galleryFilterButtons.forEach(btn => btn.classList.remove('active'));
            
            
            button.classList.add('active');
            
            
            const filterValue = button.getAttribute('data-filter');
            filterGalleryItems(filterValue);
        });
    });
}

function filterGalleryItems(category) {
    const galleryItems = document.querySelectorAll('.gallery-item');
    
    galleryItems.forEach(item => {
        const itemCategory = item.getAttribute('data-category');
        
        if (category === 'all' || itemCategory === category) {
            item.style.display = 'block';
        } else {
            item.style.display = 'none';
        }
    });
}


const eventItems = document.querySelectorAll('.event-item');
if (eventItems.length > 0) {
    eventItems.forEach(item => {
        item.addEventListener('click', () => {
            
            eventItems.forEach(i => i.classList.remove('selected'));
            
            
            item.classList.add('selected');
        });
    });
}


const contactForm = document.getElementById('contactForm');
if (contactForm) {
    contactForm.addEventListener('submit', (e) => {
        e.preventDefault();
        
        let isValid = true;
        const nameInput = contactForm.querySelector('#name');
        const emailInput = contactForm.querySelector('#email');
        const subjectInput = contactForm.querySelector('#subject');
        const messageInput = contactForm.querySelector('#message');
        
        
        if (!nameInput.value.trim()) {
            showError(nameInput, 'Please enter your name');
            isValid = false;
        } else {
            clearError(nameInput);
        }
        
        if (!emailInput.value.trim() || !isValidEmail(emailInput.value)) {
            showError(emailInput, 'Please enter a valid email address');
            isValid = false;
        } else {
            clearError(emailInput);
        }
        
        if (!subjectInput.value.trim()) {
            showError(subjectInput, 'Please enter a subject');
            isValid = false;
        } else {
            clearError(subjectInput);
        }
        
        if (!messageInput.value.trim()) {
            showError(messageInput, 'Please enter your message');
            isValid = false;
        } else {
            clearError(messageInput);
        }
        
        if (isValid) {
            
            alert('Thank you for your message! We will get back to you soon.');
            contactForm.reset();
        }
    });
}

function showError(input, message) {
    const formGroup = input.closest('.form-group');
    let errorElement = formGroup.querySelector('.error-message');
    
    if (!errorElement) {
        errorElement = document.createElement('div');
        errorElement.className = 'error-message';
        formGroup.appendChild(errorElement);
    }
    
    errorElement.textContent = message;
    input.style.borderColor = '#f44336';
}

function clearError(input) {
    const formGroup = input.closest('.form-group');
    const errorElement = formGroup.querySelector('.error-message');
    
    if (errorElement) {
        errorElement.remove();
    }
    
    input.style.borderColor = '#ddd';
}

const ratingInputs = document.querySelectorAll('.rating-input input');
if (ratingInputs.length > 0) {
    ratingInputs.forEach(input => {
        input.addEventListener('change', () => {
            const ratingValue = input.value;
            console.log('Selected rating:', ratingValue);
            
        });
    });
}


const dashboardCards = document.querySelectorAll('.dashboard-card');
if (dashboardCards.length > 0) {
    dashboardCards.forEach(card => {
        card.addEventListener('click', (e) => {

            if (e.target.tagName === 'A' || e.target.tagName === 'BUTTON') {
                return;
            }
            
            
            console.log('Dashboard card clicked:', card.classList[1]);
        });
    });
}


document.addEventListener('DOMContentLoaded', function() {
    
    const savedTheme = localStorage.getItem('selectedTheme');
    if (savedTheme) {
        applyTheme(savedTheme);
    }
    
    
    const savedProfile = localStorage.getItem('profileData');
    if (savedProfile) {
        const profileData = JSON.parse(savedProfile);
        updateDashboardWelcome(profileData.name);
    }
});


function applyTheme(theme) {
    document.body.classList.remove('light-theme', 'dark-theme', 'hacker-theme');
    document.body.classList.add(theme + '-theme');
    
    
    if (theme === 'light') {
        document.documentElement.style.setProperty('--primary-color', '#6c63ff');
        document.documentElement.style.setProperty('--secondary-color', '#f5f5f5');
        document.documentElement.style.setProperty('--text-color', '#333');
        document.documentElement.style.setProperty('--light-text', '#777');
        document.documentElement.style.setProperty('--background', '#fff');
        document.documentElement.style.setProperty('--card-bg', '#fff');
    } else if (theme === 'dark') {
        document.documentElement.style.setProperty('--primary-color', '#8c84ff');
        document.documentElement.style.setProperty('--secondary-color', '#2a2a2a');
        document.documentElement.style.setProperty('--text-color', '#f0f0f0');
        document.documentElement.style.setProperty('--light-text', '#aaa');
        document.documentElement.style.setProperty('--background', '#1a1a1a');
        document.documentElement.style.setProperty('--card-bg', '#2a2a2a');
    } else if (theme === 'hacker') {
        document.documentElement.style.setProperty('--primary-color', '#00ff00');
        document.documentElement.style.setProperty('--secondary-color', '#001100');
        document.documentElement.style.setProperty('--text-color', '#00ff00');
        document.documentElement.style.setProperty('--light-text', '#00aa00');
        document.documentElement.style.setProperty('--background', '#000');
        document.documentElement.style.setProperty('--card-bg', '#001a00');
    }
}


function updateDashboardWelcome(name) {
    const welcomeElement = document.querySelector('.user-details h1');
    if (welcomeElement) {
        welcomeElement.textContent = `Welcome back, ${name}!`;
    }
}

