<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-900">Freelancer Dashboard</h1>
    <p class="text-gray-600">Manage your proposals and view offers</p>
</div>

<div class="grid md:grid-cols-2 gap-8">
    <!-- My Proposals -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-xl font-semibold text-gray-800 mb-4">My Proposals</h2>
        <?php
        $my_proposals = $proposal->getByFreelancerId($_SESSION['user_id']);
        if (!empty($my_proposals)):
        ?>
            <div class="space-y-4">
                <?php foreach ($my_proposals as $proposal_item): ?>
                    <div class="border border-gray-200 rounded-lg p-4">
                        <h3 class="font-semibold text-gray-800"><?php echo htmlspecialchars($proposal_item['title']); ?></h3>
                        <p class="text-gray-600 text-sm mt-1"><?php echo htmlspecialchars(substr($proposal_item['description'], 0, 80)) . '...'; ?></p>
                        <div class="flex justify-between items-center mt-2">
                            <span class="text-green-600 font-semibold">$<?php echo number_format($proposal_item['price'], 2); ?></span>
                            <span class="px-2 py-1 rounded-full text-xs <?php echo $proposal_item['status'] === 'active' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800'; ?>">
                                <?php echo ucfirst($proposal_item['status']); ?>
                            </span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="text-gray-500">You haven't created any proposals yet.</p>
        <?php endif; ?>
    </div>

    <!-- Received Offers -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-xl font-semibold text-gray-800 mb-4">Received Offers</h2>
        <?php
        $received_offers = [];
        if (!empty($my_proposals)) {
            foreach ($my_proposals as $proposal_item) {
                $offers = $offer->getByProposalId($proposal_item['id']);
                $received_offers = array_merge($received_offers, $offers);
            }
        }

        if (!empty($received_offers)):
        ?>
            <div class="space-y-4">
                <?php foreach ($received_offers as $offer_item): ?>
                    <div class="border border-gray-200 rounded-lg p-4">
                        <h3 class="font-semibold text-gray-800">From: <?php echo htmlspecialchars($offer_item['first_name'] . ' ' . $offer_item['last_name']); ?></h3>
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
            <p class="text-gray-500">No offers received yet.</p>
        <?php endif; ?>
    </div>
</div>
