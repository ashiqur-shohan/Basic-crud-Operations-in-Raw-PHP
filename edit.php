<?php
require('db.php'); // existing DB connection file

$id = $_GET['id'] ?? null;
if ($id === null) {
    // Redirect if no ID is provided
    header('location: ./listing.php');
    exit();
}

// Fetch specific user info by id from database
// prepare the select statement
$selectSQL = 'SELECT * FROM user WHERE id = :id';
$stmt = $pdo->prepare($selectSQL); 
$params = ['id' => $id];
// execute the statement
$stmt->execute($params);
// fetch the user data
$user = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$user) {
    // Redirect if user not found
    header('location: ./listing.php');
    exit();
}
// convert comma-separated interests back to array
$interests = !empty($user['interest']) ? explode(',', $user['interest']) : [];

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] === "POST" && ($_POST['_method'] ?? '') === 'PUT') {
    // Retrieve User Inputed data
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

    // Prepare SQL Update Statement
    $update_sql = 'UPDATE user 
               SET first_name = :first_name, 
                   last_name = :last_name, 
                   email = :email, 
                   password = :password, 
                   gender = :gender, 
                   interest = :interest, 
                   country = :country, 
                   bio = :bio
               WHERE id = :id';
    $stmt = $pdo->prepare($update_sql);

    // Bind parameters
    $params = [
        'first_name' => $first_name,
        'last_name' => $last_name,
        'email' => $email,
        'password' => $password,
        'gender' => $gender,
        'interest' => $interest_str,
        'country' => $country,
        'bio' => $bio,
        'id' => $id
    ];

    // Preparing sql update statement
    $stmt->execute($params);

    // Redirect after successful submission
    header('Location: ./listing.php ');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Information List</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

  <body class="bg-[#f5eee0]">
    <div class="max-w-3xl mx-auto mt-10 p-8 bg-white shadow-xl rounded-2xl border border-gray-200 space-y-6">
    <h1 class="text-3xl font-semibold text-gray-800 text-center">Edit User Information</h1>
    <form method="POST">
        <input type="hidden" name="_method" value="PUT">
        <input type="hidden" name="id" value = "<?= $user["id"] ?>">
        <!-- Name -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="first_name" class="block text-gray-700 font-medium mb-2">First Name</label>
                <input type="text" id="first_name" name="first_name"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none" value="<?= $user["first_name"]?>"/>
            </div>
            <div>
                <label for="last_name" class="block text-gray-700 font-medium mb-2">Last Name</label>
                <input type="text" id="last_name" name="last_name"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none" value="<?= $user["last_name"] ?>"/>
            </div>
        </div>

        <!-- Email & Password -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="email" class="block text-gray-700 font-medium mb-2">Email</label>
                <input type="email" id="email" name="email"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none" value="<?= $user["email"] ?>"/>
            </div>
            <div>
                <label for="password" class="block text-gray-700 font-medium mb-2">Password</label>
                <input type="password" id="password" name="password"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none" value="<?= $user["password"] ?>"/>
            </div>
        </div>

        <!-- Gender -->
        <div>
            <p class="block text-gray-700 font-medium mb-2">Gender</p>
            <div class="flex gap-6">
                <label class="flex items-center gap-2 text-gray-700">
                    <input type="radio" name="gender" value="Male" <?= ($user['gender'] === 'Male') ? 'checked' : '' ?> class="text-blue-600 focus:ring-blue-500">
                    Male
                </label>
                <label class="flex items-center gap-2 text-gray-700">
                    <input type="radio" name="gender" value="Female" <?= ($user['gender'] === 'Female') ? 'checked' : '' ?> class="text-blue-600 focus:ring-blue-500">
                    Female
                </label>
                <label class="flex items-center gap-2 text-gray-700">
                    <input type="radio" name="gender" value="Other" <?= ($user['gender'] === 'Other') ? 'checked' : '' ?> class="text-blue-600 focus:ring-blue-500">
                    Other
                </label>
            </div>
        </div>

        <!-- Interest -->
        <div>
            <label class="block text-gray-700 font-medium mb-2">Interests</label>
            <div class="flex flex-wrap gap-4">
                <label class="flex items-center gap-2 text-gray-700">
                    <input type="checkbox" name="interest[]" value="Music" <?= in_array("Music", $interests) ? 'checked' : '' ?> class="text-blue-600 focus:ring-blue-500">
                    Music
                </label>
                <label class="flex items-center gap-2 text-gray-700">
                    <input type="checkbox" name="interest[]" value="Travel" <?= in_array("Travel", $interests) ? 'checked' : '' ?> class="text-blue-600 focus:ring-blue-500">
                    Travel
                </label>
                <label class="flex items-center gap-2 text-gray-700">
                    <input type="checkbox" name="interest[]" value="Sports" <?= in_array("Sports", $interests) ? 'checked' : '' ?> class="text-blue-600 focus:ring-blue-500">
                    Sports
                </label>
            </div>
        </div>

        <!-- Country -->
        <div class="">
            <label for="country" class="block text-gray-700 font-medium mb-2">Country</label>
            <select id="country" name="country"
                class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none bg-white">
                <option value="">Select Your Country</option>
                <option value="Bangladesh" <?= ($user["country"] === 'Bangladesh') ? 'selected' : '' ?> > Bangladesh</option>
                <option value="United Kingdom" <?= ($user["country"] === 'United Kingdom') ? 'selected' : '' ?> >United Kingdom</option>
                <option value="Canada" <?= ($user["country"] === 'Canada') ? 'selected' : '' ?>>Canada</option>
                <option value="Australia" <?= ($user["country"] === 'Australia') ? 'selected' : '' ?>>Australia</option>
            </select>
        </div>

        <!-- Bio -->
        <div>
            <label for="bio" class="block text-gray-700 font-medium mb-2">Bio</label>
            <textarea id="bio" name="bio" rows="4"
                class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none resize-none"
                placeholder="Write a short bio..."><?= $user["bio"] ?>"</textarea>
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