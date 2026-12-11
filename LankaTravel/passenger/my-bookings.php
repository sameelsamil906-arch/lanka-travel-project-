<?php
require_once __DIR__.'/../config/config.php';
require_once __DIR__.'/../config/database.php';
requireRole('passenger');
$q=db()->prepare("SELECT b.*,t.departure_datetime,t.status trip_status,r.origin,r.destination,v.name vehicle_name,tk.ticket_number FROM bookings b JOIN trips t ON t.id=b.trip_id JOIN routes r ON r.id=b.route_id JOIN vehicles v ON v.id=b.vehicle_id LEFT JOIN tickets tk ON tk.booking_id=b.id WHERE b.user_id=? ORDER BY b.created_at DESC");
$q->execute([currentUserId()]);
$rows=$q->fetchAll();
$pageTitle='My Bookings';
include INCLUDES_PATH.'/header.php';
?>
<section class="container py-5">
    <h2 class="fw-bold mb-4">My Bookings</h2>
    <?php if(!$rows): ?>
        <div class="empty-state mb-4">
            <img src="<?= e(asset('images/vehicles/hill-country-train.jpg')) ?>" alt="A train journey through Sri Lanka" loading="lazy">
            <div>
                <h3 class="h5 fw-bold">Your next journey starts here</h3>
                <p class="text-muted mb-3">Confirmed bookings and tickets will appear here. No bookings have been created yet.</p>
                <a class="btn btn-primary" href="<?=APP_URL?>/index.php#search">Find a trip</a>
            </div>
        </div>
    <?php endif; ?>
    <?php foreach($rows as $b): ?>
        <div class="card border-0 shadow-soft mb-3">
            <div class="card-body d-flex flex-wrap justify-content-between gap-3">
                <div>
                    <span class="badge bg-<?= $b['status']==='confirmed'?'success':($b['status']==='cancelled'?'danger':'secondary') ?>"><?=e(ucfirst($b['status']))?></span>
                    <h5 class="mt-2 mb-1"><?=e($b['origin'])?> → <?=e($b['destination'])?></h5>
                    <div class="text-muted small"><?=e($b['vehicle_name'])?> · <?=e($b['departure_datetime'])?></div>
                    <div class="small mt-2">Reference: <code><?=e($b['booking_reference'])?></code> · <?=formatMoney((float)$b['final_amount'])?></div>
                </div>
                <?php if($b['ticket_number'] && $b['status']==='confirmed'): ?>
                    <div class="d-flex align-items-center"><a class="btn btn-outline-primary" href="<?=APP_URL?>/ticket.php?booking=<?=urlencode($b['booking_reference'])?>">View ticket</a></div>
                <?php endif; ?>
            </div>
        </div>
    <?php endforeach; ?>
</section>
<?php include INCLUDES_PATH.'/footer.php';?>
