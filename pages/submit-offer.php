<?php
if (!isset($_GET['proposal_id'])) {
    header('Location: index.php?page=client-dashboard');
    exit();
}

$proposal_id = $_GET['proposal_id'];
$proposal_details = $proposal->getById($proposal_id);

if (!$proposal_details) {
    header('Location: index.php?page=client-dashboard');
    exit();
}
?>

<div class="max-w-2xl mx-auto">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Submit Offer</h1>
        <p class="text-gray-600">Submit your offer for this proposal</p>
    </div>

    <!-- Proposal Details -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <h2 class="text-2xl font-semibold text-gray-800 mb-4"><?php echo htmlspecialchars($proposal_details['title']); ?></h2>
        <p class="text-gray-600 mb-4"><?php echo htmlspecialchars($proposal_details['description']); ?></p>
        <div class="flex justify-between items-center">
            <span class="text-2xl font-bold text-green-600">$<?php echo number_format($proposal_details['price'], 2); ?></span>
            <span class="text-gray-500"><?php echo $proposal_details['delivery_time']; ?> days delivery</span>
        </div>
        <p class="text-sm text-gray-500 mt-2">By: <?php echo htmlspecialchars($proposal_details['first_name'] . ' ' . $proposal_details['last_name']); ?></p>
    </div>

    <!-- Offer Form -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h3 class="text-xl font-semibold text-gray-800 mb-4">Your Offer</h3>

        <form method="POST" action="index.php?action=submit-offer">
            <input type="hidden" name="proposal_id" value="<?php echo $proposal_id; ?>">

            <div class="mb-4">
                <label for="message" class="block text-gray-700 text-sm font-bold mb-2">Message</label>
                <textarea id="message" name="message" rows="4" required
                          class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                          placeholder="Describe your project requirements..."></textarea>
            </div>

            <div class="grid md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label for="budget" class="block text-gray-700 text-sm font-bold mb-2">Your Budget</label>
                    <input type="number" id="budget" name="budget" step="0.01" min="0" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                           placeholder="Enter your budget">
                </div>

                <div>
                    <label for="delivery_time" class="block text-gray-700 text-sm font-bold mb-2">Expected Delivery (days)</label>
                    <input type="number" id="delivery_time" name="delivery_time" min="1" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                           placeholder="Enter expected delivery time">
                </div>
            </div>

            <div class="flex space-x-4">
                <button type="submit"
                        class="bg-green-500 text-white py-2 px-6 rounded-md hover:bg-green-600 focus:outline-none focus:ring-2 focus:ring-green-500">
                    Submit Offer
                </button>
                <a href="index.php?page=client-dashboard"
                   class="bg-gray-500 text-white py-2 px-6 rounded-md hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-gray-500">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
