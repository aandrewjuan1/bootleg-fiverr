<div class="text-center py-12">
    <h1 class="text-4xl font-bold text-gray-900 mb-4">Welcome to Fiverr Clone</h1>
    <p class="text-xl text-gray-600 mb-8">Find talented freelancers or offer your services</p>

    <div class="grid md:grid-cols-2 gap-8 max-w-4xl mx-auto">
        <div class="bg-white p-8 rounded-lg shadow-md">
            <h2 class="text-2xl font-semibold text-gray-800 mb-4">I'm a Client</h2>
            <p class="text-gray-600 mb-6">Looking for talented freelancers to help with your projects?</p>
            <a href="index.php?page=proposals" class="bg-green-500 text-white px-6 py-3 rounded-lg hover:bg-green-600 inline-block">
                Browse Proposals
            </a>
        </div>

        <div class="bg-white p-8 rounded-lg shadow-md">
            <h2 class="text-2xl font-semibold text-gray-800 mb-4">I'm a Freelancer</h2>
            <p class="text-gray-600 mb-6">Ready to offer your skills and services to clients?</p>
            <a href="index.php?page=login" class="bg-blue-500 text-white px-6 py-3 rounded-lg hover:bg-blue-600 inline-block">
                Get Started
            </a>
        </div>
    </div>
</div>

<?php
// Show recent proposals
$recent_proposals = $proposal->getAll();
if (!empty($recent_proposals)): ?>
    <div class="mt-12">
        <h2 class="text-3xl font-bold text-gray-900 mb-8 text-center">Recent Proposals</h2>
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach (array_slice($recent_proposals, 0, 6) as $proposal_item): ?>
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h3 class="text-xl font-semibold text-gray-800 mb-2"><?php echo htmlspecialchars($proposal_item['title']); ?></h3>
                    <p class="text-gray-600 mb-4"><?php echo htmlspecialchars(substr($proposal_item['description'], 0, 100)) . '...'; ?></p>
                    <div class="flex justify-between items-center mb-4">
                        <span class="text-2xl font-bold text-green-600">$<?php echo number_format($proposal_item['price'], 2); ?></span>
                        <span class="text-gray-500"><?php echo $proposal_item['delivery_time']; ?> days</span>
                    </div>
                    <p class="text-sm text-gray-500 mb-4">By: <?php echo htmlspecialchars($proposal_item['first_name'] . ' ' . $proposal_item['last_name']); ?></p>
                    <?php if ($is_logged_in && $_SESSION['role'] === 'client'): ?>
                        <a href="index.php?page=submit-offer&proposal_id=<?php echo $proposal_item['id']; ?>"
                           class="w-full bg-green-500 text-white py-2 px-4 rounded hover:bg-green-600 text-center block">
                            Submit Offer
                        </a>
                    <?php else: ?>
                        <a href="index.php?page=login"
                           class="w-full bg-gray-500 text-white py-2 px-4 rounded hover:bg-gray-600 text-center block">
                            Login to Submit Offer
                        </a>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
<?php endif; ?>
