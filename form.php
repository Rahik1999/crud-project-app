<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Information Form</title>
    <style>
        .input-field{
            height:30px;
            width:80px;
        }
        .input-field:hover{
            color: green;
            background-color:blue;
        }
    </style>
</head>
<body>

    <h2>User Information Form</h2>

    <form action="insert.php" method="POST" autocomplete="on">

        <!-- Name -->
        <label for="name">Full Name:</label><br>
        <input
            type="text"
            id="name"
            class="input-field"
            name="name"
            placeholder="Enter your full name"
            minlength="3"
            maxlength="100"
            required
            autofocus>

        <br><br>

        <!-- Phone -->
        <label for="phone">Phone Number:</label><br>
        <input
            type="tel"
            id="phone"
            name="phone"
            placeholder="01XXXXXXXXX"
            pattern="[0-9]{11}"
            maxlength="11"
             class="input-field"
            required>
        <br><br>

        <!-- Email -->
        <label for="email">Email Address:</label><br>
        <input
            type="email"
            id="email"
            name="email"
            placeholder="example@gmail.com"
             class="input-field"
            required>
        <br><br>

        <!-- Address -->
        <label for="address">Address:</label><br>
        <textarea
            id="address"
            name="address"
            rows="4"
            cols="30"
            class="input-field"
            placeholder="Enter your address"
            required></textarea>
        <br><br>

        <!-- Buttons -->
        <input type="submit" value="Save">
        <input type="reset" value="Clear">

    </form>

</body>
</html>