<?php
// Session validation
session_start();
if (!isset($_SESSION['authenticated'])) {
    header('Location: login.php');
    exit;
}

// Get current user info
$current_user = $_SESSION['user'];

// Include database connection
include '../backend/db.php';

// Get list of warehouses
$warehouses = array();
if ($result = $mysqli->query("SELECT * FROM warehouses")) {
    while ($row = $result->fetch_assoc()) {
        $warehouses[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Warehouses</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>
    <header class="bg-gray-700 text-white p-4">
        <nav class="flex justify-between">
            <a href="index.php" class="text-blue-500 hover:text-blue-700">Back to Index</a>
            <span>Welcome, <?php echo $current_user; ?></span>
            <a href="logout.php" class="text-blue-500 hover:text-blue-700">Logout</a>
        </nav>
    </header>
    <main class="p-4">
        <h1 class="text-2xl font-bold mb-4">Warehouses</h1>
        <div class="flex justify-between mb-4">
            <button class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='create_warehouses.php'">Add New Item</button>
            <input type="search" id="search" class="py-2 pl-10 text-sm text-gray-700" placeholder="Search...">
        </div>
        <table id="warehouses-table" class="w-full table-auto border border-gray-200">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-4 py-2">ID</th>
                    <th class="px-4 py-2">Name</th>
                    <th class="px-4 py-2">Address</th>
                    <th class="px-4 py-2">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($warehouses as $warehouse) { ?>
                <tr>
                    <td class="px-4 py-2"><?php echo $warehouse['id']; ?></td>
                    <td class="px-4 py-2"><?php echo $warehouse['name']; ?></td>
                    <td class="px-4 py-2"><?php echo $warehouse['address']; ?></td>
                    <td class="px-4 py-2">
                        <a href="edit_warehouses.php?id=<?php echo $warehouse['id']; ?>" class="text-blue-500 hover:text-blue-700">Edit</a>
                        <button class="text-red-500 hover:text-red-700" onclick="deleteWarehouse(<?php echo $warehouse['id']; ?>)">Delete</button>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </main>

    <script>
        // Fetch warehouses data from backend
        async function fetchWarehouses() {
            const response = await fetch('../backend/warehouses.php');
            const data = await response.json();
            return data;
        }

        // Delete warehouse
        async function deleteWarehouse(id) {
            const response = await fetch('../backend/warehouses.php', {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ id: id })
            });
            const data = await response.json();
            if (data.success) {
                location.reload();
            } else {
                alert('Error deleting warehouse');
            }
        }

        // Search function
        const searchInput = document.getElementById('search');
        searchInput.addEventListener('input', () => {
            const searchValue = searchInput.value.toLowerCase();
            const tableRows = document.querySelectorAll('#warehouses-table tbody tr');
            tableRows.forEach(row => {
                const rowText = row.textContent.toLowerCase();
                if (rowText.includes(searchValue)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    </script>
</body>
</html>