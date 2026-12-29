<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <main class="container">
        <h1>Student Registration Form</h1>
        <p class="intro">Enter your details and submit the form.</p>
        <form action="result.php" method="POST" id="regForm">
            <label for="name">Full Name</label><input type="text" id="name" name="name" required maxlength="60">
            <label for="email">Email</label><input type="email" id="email" name="email" required>
            <label for="phone">Phone Number</label><input type="tel" id="phone" name="phone" pattern="[0-9]{10}"
                placeholder="10 digit number" required>
            <label for="dob">Date of Birth</label><input type="date" id="dob" name="dob" required>
            <label for="course">Course</label><select id="course" name="course" required>
                <option value="">Select course</option>
                <option>B.E. Computer Science</option>
                <option>B.E. Information Science</option>
                <option>BCA</option>
                <option>BSc Computer Science</option>
            </select>
            <label>Gender</label>
            <div class="choices"><label><input type="radio" name="gender" value="Male" required>
                    Male</label><label><input type="radio" name="gender" value="Female"> Female</label><label><input
                        type="radio" name="gender" value="Other"> Other</label></div>
            <label for="address">Address</label><textarea id="address" name="address" rows="3" required></textarea>
            <label class="check"><input type="checkbox" name="agree" value="Yes" required> I confirm that the details
                are correct.</label>
            <button type="submit">Submit Registration</button>
        </form>
    </main>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="js/script.js"></script>
</body>

</html>