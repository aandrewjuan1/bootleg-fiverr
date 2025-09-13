<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-900">All Proposals</h1>
    <p class="text-gray-600">Browse all available freelancer proposals</p>
</div>

<?php
$all_proposals = $proposal->getAll();
if (!empty($all_proposals)):
?>
    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php foreach ($all_proposals as $proposal_item): ?>
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-xl font-semibold text-gray-800 mb-2"><?php echo htmlspecialchars($proposal_item['title']); ?></h3>
                <p class="text-gray-600 mb-4"><?php echo htmlspecialchars($proposal_item['description']); ?></p>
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
<?php else: ?>
    <div class="text-center py-12">
        <p class="text-gray-500 text-xl">No proposals available at the moment.</p>
    </div>
<?php endif; ?>
