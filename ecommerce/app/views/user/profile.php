<div class="profile-container">
    <h2>My Profile</h2>
    
    <div class="profile-grid">
        <div class="profile-info">
            <h3>Account Information</h3>
            <p><strong>Name:</strong> <?php echo htmlspecialchars($user['full_name'] ?? 'N/A'); ?></p>
            <p><strong>Username:</strong> <?php echo htmlspecialchars($user['username'] ?? 'N/A'); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email'] ?? 'N/A'); ?></p>
            <p><strong>Phone:</strong> <?php echo htmlspecialchars($user['phone'] ?? 'N/A'); ?></p>
            <p><strong>Member Since:</strong> <?php echo isset($user['created_at']) ? date('d M Y', strtotime($user['created_at'])) : 'N/A'; ?></p>
        </div>
        
        <div class="order-history">
            <h3>Order History</h3>
            <?php if(!empty($orders)): ?>
                <table class="orders-table">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Date</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Payment</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($orders as $order): ?>
                        <tr>
                            <td>#<?php echo $order['order_id'] ?? 'N/A'; ?></td>
                            <td><?php echo isset($order['order_date']) ? date('d M Y', strtotime($order['order_date'])) : 'N/A'; ?></td>
                            <td><?php echo CURRENCY; ?> <?php echo isset($order['total_amount']) ? number_format($order['total_amount']) : '0'; ?></td>
                            <td><span class="status-badge"><?php echo $order['order_status'] ?? 'Pending'; ?></span></td>
                            <td><?php echo $order['payment_method'] ?? 'N/A'; ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p class="no-orders">You haven't placed any orders yet.</p>
                <a href="<?php echo BASE_URL; ?>product" class="btn-primary">Start Shopping</a>
            <?php endif; ?>
        </div>
    </div>
</div>
