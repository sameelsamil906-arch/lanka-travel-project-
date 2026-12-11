<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
requireRole('driver');
$q=db()->prepare("SELECT t.id,t.trip_date,t.departure_datetime,t.status,r.origin,r.destination,v.name vehicle_name FROM trips t JOIN drivers d ON d.id=t.driver_id JOIN routes r ON r.id=t.route_id JOIN vehicles v ON v.id=t.vehicle_id WHERE d.user_id=? AND v.category_id IN (1,2) AND r.category_id=v.category_id AND t.trip_date>=CURDATE() AND t.status IN ('scheduled','boarding','in_transit','delayed') ORDER BY t.departure_datetime LIMIT 20");
$q->execute([currentUserId()]);
$trips=$q->fetchAll();
$pageTitle='Trip Controls';
include INCLUDES_PATH.'/header.php';
?>
<section class="container py-5">
    <h2>Trip Controls</h2>
    <p class="text-muted">Start or finish an assigned trip.</p>
    <?php if(!$trips): ?>
        <div class="empty-state">
            <img src="<?= e(asset('images/vehicles/hill-country-train.jpg')) ?>" alt="Sri Lankan train journey" loading="lazy">
            <div>
                <h3 class="h5 fw-bold">No upcoming trips to manage</h3>
                <p class="text-muted mb-3">Trip controls become available after an owner or administrator assigns a scheduled service to your driver account.</p>
                <a href="<?= APP_URL ?>/driver/assigned-trips.php" class="btn btn-primary">View assigned trips</a>
            </div>
        </div>
    <?php endif; ?>
    <?php foreach($trips as $trip): ?>
        <div class="card border-0 shadow-soft mb-3">
            <div class="card-body">
                <div class="d-flex flex-wrap justify-content-between gap-2">
                    <div>
                        <h5><?=e($trip['vehicle_name'])?> · <?=e($trip['origin'])?> → <?=e($trip['destination'])?></h5>
                        <p class="text-muted mb-0"><?=e($trip['departure_datetime'])?> · <?=e($trip['status'])?></p>
                    </div>
                    <div class="d-flex gap-2 align-items-center">
                        <button class="btn btn-success" onclick="startTrip(<?= (int)$trip['id']?>)">Start trip</button>
                        <button class="btn btn-outline-danger" onclick="finishTrip(<?= (int)$trip['id']?>)">Finish trip</button>
                    </div>
                </div>
                <div class="small text-muted mt-2" id="trip-<?= (int)$trip['id']?>"></div>
            </div>
        </div>
    <?php endforeach; ?>
</section>
<script>
const token=<?=json_encode(generateCsrfToken())?>;
async function updateTrip(id,action){
    const status=document.getElementById('trip-'+id);
    try{
        const response=await fetch('<?=APP_URL?>/api/trips/status.php',{method:'POST',headers:{'Content-Type':'application/json','X-CSRF-Token':token},body:JSON.stringify({trip_id:id,action})});
        const result=await response.json();
        if(!response.ok||!result.success)throw new Error(result.message||'Trip update failed');
        status.textContent=action==='start'?'Trip started.':'Trip completed.';
    }catch(error){status.textContent=error.message}
}
function startTrip(id){updateTrip(id,'start')}
function finishTrip(id){if(confirm('Finish this trip?'))updateTrip(id,'finish')}
</script>
<?php include INCLUDES_PATH.'/footer.php';?>
