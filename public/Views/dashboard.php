<section class="page-heading dashboard-heading">
    <div>
        <p class="eyebrow">YOUR STUDIO, AT A GLANCE</p>
        <h1>Good work starts with <em>a good fit.</em></h1>
        <p class="muted">A clear view of what's on the cutting table today.</p>
    </div>
    <a class="button button-primary" href="index.php?route=orders&amp;action=new">Create an order <span aria-hidden="true">+</span></a>
</section>
<section class="stat-grid" aria-label="Studio statistics">
    <article class="stat-card stat-card-featured"><span class="stat-label">Total orders</span><strong><?= e($counts['orders']) ?></strong><span class="stat-note">Across your studio</span></article>
    <article class="stat-card"><span class="stat-label">In progress</span><strong><?= e($counts['active_orders']) ?></strong><span class="stat-note">Currently on the table</span></article>
    <article class="stat-card"><span class="stat-label">Customers</span><strong><?= e($counts['customers']) ?></strong><span class="stat-note">Fittings to remember</span></article>
    <article class="stat-card"><span class="stat-label">Tailors</span><strong><?= e($counts['tailors']) ?></strong><span class="stat-note">Skilled hands at work</span></article>
</section>
<section class="panel recent-panel">
    <div class="section-heading">
        <div><p class="eyebrow">THE LATEST</p><h2>Recent orders</h2></div>
        <a class="text-link" href="index.php?route=orders">View all orders <span aria-hidden="true">→</span></a>
    </div>
    <?php if (!$recentOrders): ?>
        <div class="empty-state"><span class="empty-icon" aria-hidden="true">✳</span><h3>Your first order starts here</h3><p>Create a customer, add a tailor, then record the first fitting.</p><a class="text-link" href="index.php?route=orders&amp;action=new">Add an order →</a></div>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Garment</th><th>Customer</th><th>Tailor</th><th>Due</th><th>Status</th></tr></thead>
                <tbody>
                <?php foreach ($recentOrders as $order): ?>
                    <tr>
                        <td class="cell-strong"><?= e($order['garment_type']) ?></td>
                        <td><?= e($order['customer_name']) ?></td>
                        <td><?= e($order['tailor_name']) ?></td>
                        <td><?= e($order['due_date']) ?></td>
                        <td><span class="status status-<?= e($order['status']) ?>"><?= e(str_replace('_', ' ', $order['status'])) ?></span></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
