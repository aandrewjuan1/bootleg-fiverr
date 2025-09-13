<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-900">Client Dashboard</h1>
    <p class="text-gray-600">Manage your offers and browse proposals</p>
</div>

<div class="grid md:grid-cols-2 gap-8">
    <!-- My Offers -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-xl font-semibold text-gray-800 mb-4">My Offers</h2>
        <?php
        $my_offers = $offer->getByClientId($_SESSION['user_id']);
        if (!empty($my_offers)):
        ?>
            <div class="space-y-4">
                <?php foreach ($my_offers as $offer_item): ?>
                    <div class="border border-gray-200 rounded-lg p-4">
                        <h3 class="font-semibold text-gray-800"><?php echo htmlspecialchars($offer_item['proposal_title']); ?></h3>
                        <p class="text-gray-600 text-sm mt-1"><?php echo htmlspecialchars($offer_item['message']); ?></p>
                        <div class="flex justify-between items-center mt-2">
                            <span class="text-green-600 font-semibold">$<?php echo number_format($offer_item['budget'], 2); ?></span>
                            <span class="px-2 py-1 rounded-full text-xs <?php
                                echo $offer_item['status'] === 'pending' ? 'bg-yellow-100 text-yellow-800' :
                                    ($offer_item['status'] === 'accepted' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800');
                            ?>">
                                <?php echo ucfirst($offer_item['status']); ?>
                            </span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="text-gray-500">You haven't submitted any offers yet.</p>
        <?php endif; ?>
    </div>

    <!-- Browse Proposals -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-xl font-semibold text-gray-800 mb-4">Browse Proposals</h2>
        <?php
        $all_proposals = $proposal->getAll();
        if (!empty($all_proposals)):
        ?>
            <div class="space-y-4 max-h-96 overflow-y-auto">
                <?php foreach ($all_proposals as $proposal_item): ?>
                    <div class="border border-gray-200 rounded-lg p-4">
                        <h3 class="font-semibold text-gray-800"><?php echo htmlspecialchars($proposal_item['title']); ?></h3>
                        <p class="text-gray-600 text-sm mt-1"><?php echo htmlspecialchars(substr($proposal_item['description'], 0, 80)) . '...'; ?></p>
                        <div class="flex justify-between items-center mt-2">
                            <span class="text-green-600 font-semibold">$<?php echo number_format($proposal_item['price'], 2); ?></span>
                            <a href="index.php?page=submit-offer&proposal_id=<?php echo $proposal_item['id']; ?>"
                               class="bg-green-500 text-white px-3 py-1 rounded text-sm hover:bg-green-600">
                                Submit Offer
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="text-gray-500">No proposals available.</p>
        <?php endif; ?>
    </div>
</div>

<div class="mt-8">
    <a href="index.php?page=proposals" class="bg-blue-500 text-white px-6 py-3 rounded-lg hover:bg-blue-600">
        View All Proposals
    </a>
</div>
