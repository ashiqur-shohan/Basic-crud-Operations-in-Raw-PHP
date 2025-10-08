<?php
require('db.php');
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
    // Retrive User Inputed data
    $first_name = trim(htmlspecialchars($_POST['first_name'] ?? ''));
    $last_name = trim(htmlspecialchars($_POST['last_name'] ?? ''));
    $email = htmlspecialchars($_POST['email'] ?? '');
    $password = htmlspecialchars($_POST['password'] ?? '');
    // enum data field.
    $gender = $_POST['gender'] ?? null;
    $interest = $_POST['interest'] ?? [];
    $interest_str = implode(',', $interest); // store as comma-separated string
    $country = $_POST['country'] ?? null;
    $country = ($country === '') ? null : $country;
    $bio = htmlspecialchars($_POST['bio'] ?? '');

    // Prepare SQL Statement
    $create_sql = 'INSERT INTO user (first_name, last_name, email, password, gender, interest, country, bio) VALUES (:first_name, :last_name, :email, :password, :gender, :interest, :country, :bio)';
    $stmt = $pdo->prepare($create_sql);

    // Bind parameters
    $params = [
        'first_name' => $first_name,
        'last_name' => $last_name,
        'email' => $email,
        'password' => $password,
        'gender' => $gender,
        'interest' => $interest_str,
        'country' => $country,
        'bio' => $bio
    ];

    // Preparing sql create statement
    $stmt-> execute($params);

    // Redirect after successful submission
    header('Location: ./index.php ');
    exit();

}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- <link rel="stylesheet" href="style.css"> -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <title>User Information</title>
</head>

<body class="bg-[#f5eee0]">

  <div>   
    <div class="flex justify-end ">
      <button class=" mt-6 mr-6 border-2 border-primary text-primary hover:bg-primary hover:text-primary-foreground font-bold uppercase cursor-pointer rounded-md  p-2" type="submit"> View All User </button>
    </div>
    <form method="POST"
        class="max-w-3xl mx-auto mt-10 p-8 bg-white shadow-xl rounded-2xl border border-gray-200 space-y-6">
        <h1 class="text-3xl font-semibold text-gray-800 text-center">User Information Form</h1>

        <!-- Name -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="first_name" class="block text-gray-700 font-medium mb-2">First Name</label>
                <input type="text" id="first_name" name="first_name"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none" />
            </div>
            <div>
                <label for="last_name" class="block text-gray-700 font-medium mb-2">Last Name</label>
                <input type="text" id="last_name" name="last_name"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none" />
            </div>
        </div>

        <!-- Email & Password -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="email" class="block text-gray-700 font-medium mb-2">Email</label>
                <input type="email" id="email" name="email"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none" />
            </div>
            <div>
                <label for="password" class="block text-gray-700 font-medium mb-2">Password</label>
                <input type="password" id="password" name="password"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none" />
            </div>
        </div>

        <!-- Gender -->
        <div>
            <label class="block text-gray-700 font-medium mb-2">Gender</label>
            <div class="flex gap-6">
                <label class="flex items-center gap-2 text-gray-700">
                    <input type="radio" name="gender" value="Male" class="text-blue-600 focus:ring-blue-500">
                    Male
                </label>
                <label class="flex items-center gap-2 text-gray-700">
                    <input type="radio" name="gender" value="Female" class="text-blue-600 focus:ring-blue-500">
                    Female
                </label>
                <label class="flex items-center gap-2 text-gray-700">
                    <input type="radio" name="gender" value="Other" class="text-blue-600 focus:ring-blue-500">
                    Other
                </label>
            </div>
        </div>

        <!-- Interest -->
        <div>
            <label class="block text-gray-700 font-medium mb-2">Interests</label>
            <div class="flex flex-wrap gap-4">
                <label class="flex items-center gap-2 text-gray-700">
                    <input type="checkbox" name="interest[]" value="Music" class="text-blue-600 focus:ring-blue-500">
                    Music
                </label>
                <label class="flex items-center gap-2 text-gray-700">
                    <input type="checkbox" name="interest[]" value="Travel" class="text-blue-600 focus:ring-blue-500">
                    Travel
                </label>
                <label class="flex items-center gap-2 text-gray-700">
                    <input type="checkbox" name="interest[]" value="Sports" class="text-blue-600 focus:ring-blue-500">
                    Sports
                </label>
            </div>
        </div>

        <!-- Country -->
        <div>
            <label for="country" class="block text-gray-700 font-medium mb-2">Country</label>
            <select id="country" name="country"
                class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none bg-white">
                <option value="">Select Your Country</option>
                <option value="Bangladesh">Bangladesh</option>
                <option value="United Kingdom">United Kingdom</option>
                <option value="Canada">Canada</option>
                <option value="Australia">Australia</option>
            </select>
        </div>

        <!-- Bio -->
        <div>
            <label for="bio" class="block text-gray-700 font-medium mb-2">Bio</label>
            <textarea id="bio" name="bio" rows="4"
                class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none resize-none"
                placeholder="Write a short bio..."></textarea>
        </div>

        <!-- Submit -->
        <div class="text-center">
            <button type="submit" name="submit"
                class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-2 rounded-lg transition duration-200 shadow-md hover:shadow-lg cursor-pointer">
                Submit
            </button>
        </div>
    </form>
  </div> 
</body>

</html>