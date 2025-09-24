// Navbar functionality
class Navbar {
    constructor() {
        this.themeToggle = document.getElementById('themeToggle');
        this.languageToggle = document.getElementById('languageToggle');
        this.mobileMenuButton = document.getElementById('mobileMenuButton');
        this.mobileMenu = document.getElementById('mobileMenu');
        this.htmlElement = document.documentElement;
        this.bodyElement = document.body;
        this.isMenuOpen = false;
        
        this.init();
    }
    
    init() {
        this.loadThemePreference();
        this.setupEventListeners();
    }
    
    // Theme functionality
    loadThemePreference() {
        const currentTheme = localStorage.getItem('theme') || 'light';
        if (currentTheme === 'dark') {
            this.htmlElement.classList.add('dark');
        }
    }
    
    toggleTheme() {
        this.htmlElement.classList.toggle('dark');
        
        // Save the theme preference
        if (this.htmlElement.classList.contains('dark')) {
            localStorage.setItem('theme', 'dark');
        } else {
            localStorage.setItem('theme', 'light');
        }
    }
    
    // Language functionality
    toggleLanguage() {
        const langAr = document.querySelector('.lang-ar');
        const langEn = document.querySelector('.lang-en');
        
        langAr.classList.toggle('hidden');
        langEn.classList.toggle('hidden');
        
        // Toggle between RTL and LTR
        if (this.bodyElement.getAttribute('dir') === 'rtl') {
            this.bodyElement.setAttribute('dir', 'ltr');
            this.htmlElement.setAttribute('lang', 'en');
            this.updateTextContent('en');
        } else {
            this.bodyElement.setAttribute('dir', 'rtl');
            this.htmlElement.setAttribute('lang', 'ar');
            this.updateTextContent('ar');
        }
        
        // Save language preference
        localStorage.setItem('language', this.bodyElement.getAttribute('dir'));
    }
    
    updateTextContent(lang) {
        // This would typically be handled by Laravel localization
        // For demonstration, we'll update some text content
        const elementsToUpdate = document.querySelectorAll('[data-lang]');
        
        elementsToUpdate.forEach(element => {
            const key = element.getAttribute('data-lang');
            if (lang === 'ar') {
                element.textContent = this.getArabicText(key);
            } else {
                element.textContent = this.getEnglishText(key);
            }
        });
    }
    
    getArabicText(key) {
        const texts = {
            'welcome': 'مرحباً بك في نظام إدارة المستخدمين',
            'features': 'الميزات الرئيسية',
            // Add more key-value pairs as needed
        };
        return texts[key] || key;
    }
    
    getEnglishText(key) {
        const texts = {
            'welcome': 'Welcome to User Management System',
            'features': 'Main Features',
            // Add more key-value pairs as needed
        };
        return texts[key] || key;
    }
    
    // Mobile menu functionality
    toggleMobileMenu() {
        if (this.isMenuOpen) {
            this.mobileMenu.classList.remove('slide-in');
            this.mobileMenu.classList.add('slide-out');
        } else {
            this.mobileMenu.classList.remove('slide-out');
            this.mobileMenu.classList.add('slide-in');
        }
        this.isMenuOpen = !this.isMenuOpen;
    }
    
    setupEventListeners() {
        // Theme toggle
        if (this.themeToggle) {
            this.themeToggle.addEventListener('click', () => this.toggleTheme());
        }
        
        // Language toggle
        if (this.languageToggle) {
            this.languageToggle.addEventListener('click', () => this.toggleLanguage());
        }
        
        // Mobile menu toggle
        if (this.mobileMenuButton) {
            this.mobileMenuButton.addEventListener('click', () => this.toggleMobileMenu());
        }
        
        // Close mobile menu when clicking outside
        document.addEventListener('click', (event) => {
            if (this.isMenuOpen && 
                !this.mobileMenu.contains(event.target) && 
                !this.mobileMenuButton.contains(event.target)) {
                this.toggleMobileMenu();
            }
        });
    }
}

// Initialize navbar when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    new Navbar();
});

// Export for use in other modules if needed
export default Navbar;