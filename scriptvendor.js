// Assuming you have a product with a specific expiration time (in seconds)
const expirationTimeInSeconds = 2 * 60 * 60; // 2 hours in seconds

function startExpirationTimer() {
    const timerElement = document.getElementById('product-1-timer');
    let timeLeft = expirationTimeInSeconds;

    const interval = setInterval(() => {
        const hours = Math.floor(timeLeft / 3600);
        const minutes = Math.floor((timeLeft % 3600) / 60);
        const seconds = timeLeft % 60;

        timerElement.textContent = `Expiration Timer: ${hours}h ${minutes}m ${seconds}s`;

        if (timeLeft <= 0) {
            clearInterval(interval);
            timerElement.textContent = 'Product Expired';
        }

        timeLeft--;
    }, 1000);
}

// Start the timer when the page loads
startExpirationTimer();
