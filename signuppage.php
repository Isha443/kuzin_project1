<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - Food2Save</title>
    <link rel="stylesheet" href="register.css">
    <link rel="stylesheet" href="footer.css">
    <link rel="stylesheet" href="navbar.css">
</head>
<body>

    <?php include 'navbar.php'; ?>

    <script>
    function validateForm() {
        let isValid = true;
        
        // Reset error messages
        const errorSpans = document.querySelectorAll('.error-message');
        errorSpans.forEach(span => span.innerText = "");

        // 1. Validate Name
        const name = document.getElementById("name").value.trim();
        if (name.length < 3 || !/^[a-zA-Z\s'-]+$/.test(name)) {
            document.getElementById("name-error").innerText = "Name must be at least 3 letters.";
            isValid = false;
        }

        // 2. Validate Email
        const email = document.getElementById("email").value.trim();
        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailPattern.test(email)) {
            document.getElementById("email-error").innerText = "Invalid email format.";
            isValid = false;
        }

        // 3. Validate Date of Birth (Must be 13 or older)
        const dobValue = document.getElementById("dob").value;
        if (!dobValue) {
            document.getElementById("dob-error").innerText = "Please select your date of birth.";
            isValid = false;
        } else {
            const dob = new Date(dobValue);
            const today = new Date();
            let age = today.getFullYear() - dob.getFullYear();
            const m = today.getMonth() - dob.getMonth();
            if (m < 0 || (m === 0 && today.getDate() < dob.getDate())) {
                age--;
            }
            if (age < 13) {
                document.getElementById("dob-error").innerText = "You must be at least 13 years old.";
                isValid = false;
            }
        }

        // 4. Validate Address
        const address = document.getElementById("address").value.trim();
        if (address === "") {
            document.getElementById("address-error").innerText = "Address is required for food delivery/pickup.";
            isValid = false;
        }

        // 5. Validate Phone
        const phone = document.getElementById("phone").value.trim();
        if (!/^\d{10}$/.test(phone)) {
            document.getElementById("phone-error").innerText = "Phone must be exactly 10 digits.";
            isValid = false;
        }

        // 6. Validate Password
        const password = document.getElementById("password").value;
        const confirmPassword = document.getElementById("confirmpassword").value;
        if (password.length < 6) {
            document.getElementById("password-error").innerText = "Password must be at least 6 characters.";
            isValid = false;
        } else if (password !== confirmPassword) {
            document.getElementById("password-error").innerText = "Passwords do not match.";
            isValid = false;
        }

        // 7. Validate Role
        const role = document.getElementById("role").value;
        if (role === "") {
            document.getElementById("role-error").innerText = "Please select if you are a Vendor or a User.";
            isValid = false;
        }

        return isValid;
    }
    </script>

    <section class="form-section">
        <div class="hero-left">
           <img src="image.jpg" alt="Sustainability Image">
        </div>

        <div class="form-container">
            <h2>Create Account</h2>
            <p>Join the movement to save food and reduce waste.</p>
            
            <form action="register_user.php" method="POST" onsubmit="return validateForm()">
                
                <div class="form-group">
                    <label for="name">Full Name</label>
                    <input type="text" id="name" name="name" placeholder="Ram Kumar">
                    <span id="name-error" class="error-message"></span>
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" placeholder="ram@example.com">
                    <span id="email-error" class="error-message"></span>
                </div>

                <div class="form-group">
                    <label for="dob">Date of Birth</label>
                    <input type="date" id="dob" name="dob">
                    <span id="dob-error" class="error-message" style="color:red; font-size:0.8rem;"></span>
                </div>

                <div class="form-group">
                    <label>Gender</label>
                    <div style="display:flex; gap: 10px; margin-top:5px;">
                        <label><input type="radio" name="gender" value="male" checked> Male</label>
                        <label><input type="radio" name="gender" value="female"> Female</label>
                        <label><input type="radio" name="gender" value="other"> Other</label>
                        
                    </div>
                </div>

                <div class="form-group">
                    <label for="address">Address</label>
                    <input type="text" id="address" name="address" placeholder="Street, City">
                    <span id="address-error" class="error-message"></span>
                </div>

                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input type="tel" id="phone" name="phone" placeholder="98XXXXXXXX">
                    <span id="phone-error" class="error-message"></span>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Min 6 characters">
                </div>

                <div class="form-group">
                    <label for="confirmpassword">Confirm Password</label>
                    <input type="password" id="confirmpassword" name="confirmpassword" placeholder="Repeat password">
                    <span id="password-error" class="error-message"></span>
                </div>

                <div class="form-group">
                    <label for="role">I am a...</label>
                    <select id="role" name="role">
                        <option value="">Select account type</option>
                        <option value="user">Customer (I want to buy food)</option>
                        <option value="vendor">Vendor (I want to sell food)</option>
                    </select>
                    <span id="role-error" class="error-message"></span>
                </div>

                <button type="submit" class="submit-btn">Register</button>
                <p>Already have an account? <a href="loginpage.php" style="color:#f57c00; text-decoration:none; font-weight:bold;">Login</a></p>
            </form>
        </div>
    </section>

    <?php include 'footer.php'; ?>
</body>
</html>