// ===== Mobile Menu =====
const hamburger = document.querySelector('.hamburger');
const mobileMenu = document.querySelector('.mobile-menu');
const mobileOverlay = document.querySelector('.mobile-overlay');
const mobileClose = document.querySelector('.mobile-menu-close');

if (hamburger) {
    hamburger.addEventListener('click', () => {
        mobileMenu.classList.add('open');
        mobileOverlay.classList.add('open');
        document.body.style.overflow = 'hidden';
    });
}

if (mobileClose) {
    mobileClose.addEventListener('click', closeMobileMenu);
}

if (mobileOverlay) {
    mobileOverlay.addEventListener('click', closeMobileMenu);
}

function closeMobileMenu() {
    mobileMenu.classList.remove('open');
    mobileOverlay.classList.remove('open');
    document.body.style.overflow = '';
}

// ===== Filter Tabs =====
const filterTabs = document.querySelectorAll('.filter-tab');
if (filterTabs.length > 0) {
    filterTabs.forEach(tab => {
        tab.addEventListener('click', function() {
            filterTabs.forEach(t => t.classList.remove('active'));
            this.classList.add('active');
            
            const category = this.dataset.category;
            const cards = document.querySelectorAll('.product-card[data-category]');
            
            cards.forEach(card => {
                if (category === 'semua' || card.dataset.category === category) {
                    card.style.display = '';
                    card.style.animation = 'fadeInUp 0.5s ease-out forwards';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    });
}

// ===== Toast Notification =====
function showToast(message, type = 'success') {
    const existing = document.querySelector('.toast');
    if (existing) existing.remove();

    const toast = document.createElement('div');
    toast.className = `toast ${type}`;
    toast.textContent = message;
    document.body.appendChild(toast);

    requestAnimationFrame(() => {
        toast.classList.add('show');
    });

    setTimeout(() => {
        toast.classList.remove('show');
        setTimeout(() => toast.remove(), 400);
    }, 3000);
}

// ===== Confirm Modal =====
function showConfirm(message, onConfirm) {
    let overlay = document.querySelector('.modal-overlay');
    if (overlay) overlay.remove();

    overlay = document.createElement('div');
    overlay.className = 'modal-overlay';
    overlay.innerHTML = `
        <div class="modal-box">
            <h3>Konfirmasi</h3>
            <p>${message}</p>
            <div class="modal-actions">
                <button class="btn btn-secondary" id="modalCancel">Batal</button>
                <button class="btn btn-danger" id="modalConfirm">Hapus</button>
            </div>
        </div>
    `;
    document.body.appendChild(overlay);

    requestAnimationFrame(() => overlay.classList.add('active'));

    overlay.querySelector('#modalCancel').addEventListener('click', () => {
        overlay.classList.remove('active');
        setTimeout(() => overlay.remove(), 300);
    });

    overlay.querySelector('#modalConfirm').addEventListener('click', () => {
        onConfirm();
        overlay.classList.remove('active');
        setTimeout(() => overlay.remove(), 300);
    });
}

// ===== Scroll Animation =====
const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
};

const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('animate-in');
            observer.unobserve(entry.target);
        }
    });
}, observerOptions);

document.querySelectorAll('.product-card, .contact-info-card, .stat-card, .about-text, .about-image, .about-stats').forEach(el => {
    observer.observe(el);
});

// ===== Navbar Scroll Effect =====
let lastScroll = 0;
window.addEventListener('scroll', () => {
    const navbar = document.querySelector('.navbar');
    if (!navbar) return;
    
    const currentScroll = window.pageYOffset;
    if (currentScroll > 100) {
        navbar.style.padding = '10px 24px';
    } else {
        navbar.style.padding = '16px 24px';
    }
    lastScroll = currentScroll;
});

// ===== Image Preview on Upload =====
const imageInput = document.querySelector('#gambar');
if (imageInput) {
    imageInput.addEventListener('change', function(e) {
        const preview = document.querySelector('#imagePreview');
        if (preview && e.target.files[0]) {
            const reader = new FileReader();
            reader.onload = function(ev) {
                preview.innerHTML = `<img src="${ev.target.result}" alt="Preview" style="width:100%;height:200px;object-fit:cover;border-radius:8px;">`;
            };
            reader.readAsDataURL(e.target.files[0]);
        }
    });
}