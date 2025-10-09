<?php
require('db.php'); // existing DB connection file

// Fetch all users from database
$sql = "SELECT * FROM user ORDER BY id DESC";
//query function prepares and executes internally in one call
//Not safe for user input, but here it's fine as there is no user input
$stmt = $pdo->query($sql);
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Information List</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="bg-gray-100 min-h-screen py-10">

    <div class="max-w-6xl mx-auto bg-white shadow-xl rounded-lg p-8">
        <h1 class="text-3xl font-semibold text-center text-gray-800 mb-6">
            All User Information
        </h1>

        <?php if (count($users) === 0): ?>
            <p class="text-center text-gray-500">No users found.</p>
        <?php else: ?>
            <div class="overflow-x-auto">
                <table class="min-w-full border border-gray-300 divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">First
                                Name</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Last
                                Name</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Email
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">
                                Password</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">
                                Gender</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">
                                Interests</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">
                                Country</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Bio
                            </th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-600 uppercase tracking-wider">
                                Action</th>
                        </tr>
                    </thead>

                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php foreach ($users as $user): ?>
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-gray-800">
                                    <?php echo htmlspecialchars($user['first_name'] ?? ''); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-gray-800">
                                    <?php echo htmlspecialchars($user['last_name'] ?? ''); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-gray-800">
                                    <?php echo htmlspecialchars($user['email'] ?? ''); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-gray-600">
                                    <?php echo htmlspecialchars($user['password'] ?? ''); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-gray-800">
                                    <?php echo htmlspecialchars($user['gender'] ?? ''); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-gray-800">
                                    <?php echo htmlspecialchars($user['interest'] ?? ''); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-gray-800">
                                    <?php echo htmlspecialchars($user['country'] ?? ''); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-gray-700">
                                    <?php echo htmlspecialchars($user['bio'] ?? ''); ?>
                                </td>

                                <td class="px-6 py-4 whitespace-nowrap text-center flex gap-2">
                                    <a href="edit.php?id=<?php echo $user["id"]; ?>"
                                        class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-md text-sm font-medium">
                                        Edit
                                    </a>
                                    <form action="delete.php" method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this user?');">
                                        <input type="hidden" name="_method" value="DELETE">
                                        <input type="hidden" name="id" value="<?php echo $user['id']; ?>">
                                        <button
                                            class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-md text-sm font-medium"
                                            type="submit" name="submit">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

</body>

</html>