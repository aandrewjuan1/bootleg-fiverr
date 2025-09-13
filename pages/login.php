<div class="max-w-md mx-auto bg-white rounded-lg shadow-md p-8">
    <h2 class="text-2xl font-bold text-gray-900 mb-6 text-center">Login</h2>

    <form method="POST" action="index.php?action=login">
        <div class="mb-4">
            <label for="username" class="block text-gray-700 text-sm font-bold mb-2">Username</label>
            <input type="text" id="username" name="username" required
                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                   placeholder="Enter your username">
        </div>

        <div class="mb-6">
            <label for="password" class="block text-gray-700 text-sm font-bold mb-2">Password</label>
            <input type="password" id="password" name="password" required
                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                   placeholder="Enter your password">
        </div>

        <button type="submit"
                class="w-full bg-green-500 text-white py-2 px-4 rounded-md hover:bg-green-600 focus:outline-none focus:ring-2 focus:ring-green-500">
            Login
        </button>
    </form>

    <div class="mt-6 text-center">
        <p class="text-gray-600">Demo Accounts:</p>
        <div class="mt-2 space-y-1 text-sm">
            <p><strong>Client:</strong> john_client / password</p>
            <p><strong>Freelancer:</strong> jane_freelancer / password</p>
        </div>
    </div>
</div>
