// Function to handle the image slider
let currentSlide = 0;
const slides = document.querySelectorAll('.hero-slide');
const totalSlides = slides.length;

function moveToNextSlide() {
    currentSlide = (currentSlide + 1) % totalSlides; // Loop back to first slide
    updateSliderPosition();
}

function updateSliderPosition() {
    const offset = -100 * currentSlide;
    const slider = document.getElementById('hero-slider');
    slider.style.transform = `translateX(${offset}%)`;
}

// Set an interval to automatically move the slide every 5 seconds
setInterval(moveToNextSlide, 5000);

// Fetch products from the database and display them
async function loadMenuItems() {
    const response = await fetch('server/fetch_products.php');
    const products = await response.json();
    const foodItemsContainer = document.getElementById('food-items');

    products.forEach(product => {
        const foodItem = document.createElement('div');
        foodItem.classList.add('food-item');

        foodItem.innerHTML = `
            <img src="images/${product.image}" alt="${product.name}">
            <h3>${product.name}</h3>
            <p>$${product.price}</p>
            <button class="add-to-cart-btn">Add to Cart</button>
        `;

        foodItemsContainer.appendChild(foodItem);
    });
}

loadMenuItems();
