<?php
// Session check
session_start();
if (!isset($_SESSION['authenticated'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نظام إدارة مخازن تجارية</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="h-screen bg-gray-700 text-gray-200">
    <div class="container mx-auto p-4 pt-6 md:p-6 lg:p-12 xl:p-24">
        <div class="flex justify-between">
            <h1 class="text-3xl font-bold">نظام إدارة مخازن تجارية</h1>
            <button class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded" onclick="logout()">تسجيل الخروج</button>
        </div>
        <div class="mt-12">
            <h2 class="text-2xl font-bold">مرحباً!</h2>
            <p class="text-lg">مرحباً بك في نظام إدارة مخازن تجارية. يمكنك إدارة مخازنك ومتجرك بسهولة من خلال هذه الصفحة.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mt-12">
            <div class="bg-white rounded-lg shadow-md p-4 glassmorphism">
                <h3 class="text-lg font-bold">إجمالي المنتجات</h3>
                <p id="total-products" class="text-3xl font-bold">0</p>
            </div>
            <div class="bg-white rounded-lg shadow-md p-4 glassmorphism">
                <h3 class="text-lg font-bold">إجمالي الموردين</h3>
                <p id="total-suppliers" class="text-3xl font-bold">0</p>
            </div>
            <div class="bg-white rounded-lg shadow-md p-4 glassmorphism">
                <h3 class="text-lg font-bold">إجمالي المخازن</h3>
                <p id="total-warehouses" class="text-3xl font-bold">0</p>
            </div>
            <div class="bg-white rounded-lg shadow-md p-4 glassmorphism">
                <h3 class="text-lg font-bold">إجمالي الطلبات</h3>
                <p id="total-orders" class="text-3xl font-bold">0</p>
            </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mt-12">
            <div class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded" onclick="window.location.href='products.php'">
                إدارة المنتجات
            </div>
            <div class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded" onclick="window.location.href='suppliers.php'">
                إدارة الموردين
            </div>
            <div class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded" onclick="window.location.href='warehouses.php'">
                إدارة المخازن
            </div>
        </div>
    </div>

    <script>
        // Fetch stats dynamically via Javascript API calls from the backend files
        fetch('api/stats.php')
            .then(response => response.json())
            .then(data => {
                document.getElementById('total-products').innerHTML = data.totalProducts;
                document.getElementById('total-suppliers').innerHTML = data.totalSuppliers;
                document.getElementById('total-warehouses').innerHTML = data.totalWarehouses;
                document.getElementById('total-orders').innerHTML = data.totalOrders;
            });

        // Logout function
        function logout() {
            fetch('api/logout.php')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        window.location.href = 'login.php';
                    }
                });
        }
    </script>

    <style>
        .glassmorphism {
            background: rgba(255, 255, 255, 0.1);
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
            backdrop-filter: blur(10px);
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
    </style>
</body>
</html>