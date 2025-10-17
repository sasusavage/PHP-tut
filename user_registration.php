
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Registration</title>
</head>
<body>
    <fieldset>
        <form action="form_processor.php" method="POST">
        <form action="user_registration.php" method="POST">
            <label for="firstname">First Name:</label><br>
            <input type="text" id="firstname" name="firstname" required><br><br>

            <label for="lastname">Last Name:</label><br>
            <input type="text" id="lastname" name="lastname" required><br><br>

            <label for="dob">Date of Birth:</label><br>
            <input type="date" id="dob" name="dob" required><br><br>

            <label for="region">Region:</label><br>
            <select id="region" name="region" required>
                <option value="">Choose....</option>
                <option value="Ashanti">Ashanti</option>
                <option value="Central">Central</option>
                <option value="Eastern">Eastern</option>
                <option value="Western">Western</option>
            </select><br><br>

            <label for="hometown">Hometown:</label><br>
            <input type="text" id="hometown" name="hometown" required><br><br>

            <input type="submit" value="Register">
        </form>
    </fieldset>
</body>
</html>
