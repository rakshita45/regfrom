<?php
include 'includes/header.php';
?>

<main>
    <h1>Online Registration Form</h1>

    <form id="registrationForm" action="upload_handler.php" method="post" enctype="multipart/form-data">
        <fieldset class="personal-info">
            <legend>Personal Information</legend>
            <div class="field">
                <label for="first_name">1. First Name:</label>
                <input type="text" id="first_name" name="first_name" required>
            </div>

            <div class="field">
                <label for="last_name">2. Last Name:</label>
                <input type="text" id="last_name" name="last_name" required>
            </div>

            <div class="field">
                <label for="username">3. Username:</label>
                <input type="text" id="username" name="username" required>
            </div>

            <div class="field">
                <label for="password">4. Password:</label>
                <input type="password" id="password" name="password" required>
            </div>

            <div class="field">
                <label for="confirm_password">5. Confirm Password:</label>
                <input type="password" id="confirm_password" name="confirm_password" required>
            </div>

            <div class="field">
                <label>6. Gender:</label>
                <div>
                    <input type="radio" name="gender" value="Male"> Male
                    <input type="radio" name="gender" value="Female"> Female
                    <input type="radio" name="gender" value="Other"> Other
                </div>
            </div>

            <div class="field">
                <label for="dob">7. Date of Birth:</label>
                <input type="date" id="dob" name="dob" required>
            </div>

            <div class="field">
                <label for="nationality">8. Nationality:</label>
                <select id="nationality" name="nationality">
                    <option value="">Select</option>
                    <option value="USA">USA</option>
                    <option value="UK">UK</option>
                    <option value="India">India</option>
                </select>
            </div>

            <div class="field">
                <label for="bio">9. Bio / About You:</label>
                <textarea id="bio" name="bio"></textarea>
            </div>
        </fieldset>

        <fieldset class="contact-details">
            <legend>Contact Details</legend>
            <div class="field">
                <label for="email">1. Email:</label>
                <input type="email" id="email" name="email" required>
            </div>

            <div class="field">
                <label for="confirm_email">2. Confirm Email:</label>
                <input type="email" id="confirm_email" name="confirm_email" required>
            </div>

            <div class="field">
                <label for="phone">3. Phone Number:</label>
                <input type="tel" id="phone" name="phone">
            </div>

            <div class="field">
                <label for="alt_phone">4. Alternate Phone:</label>
                <input type="tel" id="alt_phone" name="alt_phone">
            </div>

            <div class="field">
                <label for="website">5. Website / Portfolio:</label>
                <input type="url" id="website" name="website">
            </div>

            <div class="field">
                <label for="address1">6. Address Line 1:</label>
                <input type="text" id="address1" name="address1">
            </div>

            <div class="field">
                <label for="city">7. City:</label>
                <input type="text" id="city" name="city">
            </div>

            <div class="field">
                <label for="state">8. State / Province:</label>
                <select id="state" name="state">
                    <option value="">Select</option>
                    <option value="California">California</option>
                    <option value="New York">New York</option>
                    <option value="Texas">Texas</option>
                    <option value="Florida">Florida</option>
                    <option value="Other">Other</option>
                </select>
            </div>
        </fieldset>

        <fieldset class="preferences">
            <legend>Preferences & Additional Info</legend>
            <div class="field">
                <label>1. Preferred Contact Method:</label>
                <div>
                    <input type="radio" name="contact_method" value="Email"> Email
                    <input type="radio" name="contact_method" value="Phone"> Phone
                </div>
            </div>

            <div class="field">
                <label for="color_theme">2. Profile Color Theme:</label>
                <input type="color" id="color_theme" name="color_theme">
            </div>

            <div class="field">
                <label for="meeting_time">3. Preferred Meeting Time:</label>
                <input type="time" id="meeting_time" name="meeting_time">
            </div>

            <div class="field">
                <label for="availability_date">4. Availability Date:</label>
                <input type="datetime-local" id="availability_date" name="availability_date">
            </div>

            <div class="field">
                <label for="skill_level">5. Skill Level:</label>
                <input type="range" id="skill_level" name="skill_level" min="1" max="10">
            </div>

            <div class="field">
                <label for="document_file">6. Upload Document:</label>
                <input type="file" id="document_file" name="document_file" accept=".pdf,.doc,.docx">
            </div>
        </fieldset>

        <div class="form-buttons">
            <button type="submit" name="submit">Register</button>
        </div>
    </form>
</main>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="script.js"></script>

<?php include 'includes/footer.php'; ?>
