// Featured Tiffins Data
const featuredTiffins = [
    {
        id: 1,
        name: "Maa Ki Rasoi",
        description: "Home-style vegetarian meals",
        rating: 4.5,
        price: 150,
        type: "Veg",
        location: "South Delhi"
    },
    {
        id: 2,
        name: "Healthy Bites",
        description: "Diet conscious meals",
        rating: 4.7,
        price: 200,
        type: "Diet",
        location: "North Delhi"
    },
    {
        id: 3,
        name: "Pure Veg Paradise",
        description: "100% vegetarian, Jain options",
        rating: 4.8,
        price: 180,
        type: "Jain",
        location: "Central Delhi"
    },
    {
        id: 4,
        name: "Royal Non-Veg",
        description: "Delicious non-vegetarian",
        rating: 4.3,
        price: 250,
        type: "Non-Veg",
        location: "West Delhi"
    }
];

// Load featured tiffins
document.addEventListener('DOMContentLoaded', function() {
    loadFeaturedTiffins();
    updateCartCount();
    
    // Check if user is logged in
    checkLoginStatus();
    
    // Mobile menu toggle
    const hamburger = document.querySelector('.hamburger');
    const navMenu = document.querySelector('.nav-menu');
    
    if (hamburger) {
        hamburger.addEventListener('click', () => {
            hamburger.classList.toggle('active');
            navMenu.classList.toggle('active');
        });
    }
});

function loadFeaturedTiffins() {
    const container = document.getElementById('featuredTiffins');
    if (!container) return;
    
    container.innerHTML = featuredTiffins.map(tiffin => `
        <div class="tiffin-card" data-id="${tiffin.id}">
            <div class="tiffin-image">
                <i class="fas fa-utensils fa-3x"></i>
            </div>
            <div class="tiffin-info">
                <h3>${tiffin.name}</h3>
                <div class="rating">
                    ${getStarRating(tiffin.rating)}
                    <span>(${tiffin.rating})</span>
                </div>
                <p>${tiffin.description}</p>
                <p><i class="fas fa-map-marker-alt"></i> ${tiffin.location}</p>
                <p><strong>Type:</strong> ${tiffin.type}</p>
                <div class="price">₹${tiffin.price}/day</div>
                <button class="order-btn" onclick="viewTiffinDetails(${tiffin.id})">
                    View Details
                </button>
            </div>
        </div>
    `).join('');
}

function getStarRating(rating) {
    let stars = '';
    for (let i = 1; i <= 5; i++) {
        if (i <= Math.floor(rating)) {
            stars += '<i class="fas fa-star"></i>';
        } else if (i === Math.ceil(rating) && !Number.isInteger(rating)) {
            stars += '<i class="fas fa-star-half-alt"></i>';
        } else {
            stars += '<i class="far fa-star"></i>';
        }
    }
    return stars;
}

function viewTiffinDetails(id) {
    window.location.href = `tiffin-detail.html?id=${id}`;
}

function searchLocation() {
    const location = document.getElementById('locationSearch').value;
    if (location) {
        alert(`Searching for tiffin services in: ${location}`);
        // In real implementation, this would filter tiffins by location
    }
}

function scrollToTiffins() {
    const tiffinsSection = document.querySelector('.featured-tiffins');
    if (tiffinsSection) {
        tiffinsSection.scrollIntoView({ behavior: 'smooth' });
    }
}

function updateCartCount() {
    const cart = JSON.parse(localStorage.getItem('cart')) || [];
    const cartCount = document.getElementById('cartCount');
    if (cartCount) {
        cartCount.textContent = cart.length;
    }
}

function checkLoginStatus() {
    // Check if user is logged in (from session/localStorage)
    const user = localStorage.getItem('user');
    const userMenu = document.getElementById('userMenu');
    
    if (user && userMenu) {
        const userData = JSON.parse(user);
        userMenu.innerHTML = `
            <div class="dropdown">
                <a href="#" class="user-profile">
                    <i class="fas fa-user-circle"></i> ${userData.name}
                </a>
                <div class="dropdown-content">
                    <a href="profile.html"><i class="fas fa-user"></i> Profile</a>
                    <a href="orders.html"><i class="fas fa-history"></i> Orders</a>
                    <a href="#" onclick="logout()"><i class="fas fa-sign-out-alt"></i> Logout</a>
                </div>
            </div>
        `;
    }
}

function logout() {
    localStorage.removeItem('user');
    window.location.href = 'index.html';
}