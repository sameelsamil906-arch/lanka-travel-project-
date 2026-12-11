<?php
require_once __DIR__ . '/config/config.php';
$pageTitle = 'Help Center';
include INCLUDES_PATH . '/header.php';
?>
<section class="page-hero page-hero--help text-white">
    <div class="container py-5">
        <span class="eyebrow">Travel support</span>
        <h1 class="fw-bold mt-2">Help center</h1>
        <p class="mb-0 opacity-90">Frequently asked questions and support</p>
    </div>
</section>
<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="accordion" id="helpAccordion">
                    <?php
                    $faqs = [
                        ['How do I book a ticket?', 'Search for a bus or train route, select a trip and choose your seats. Your booking is confirmed immediately using the details in your passenger profile, and you can open the QR ticket from My Bookings.'],
                        ['Can I cancel my booking?', 'Cancellation options depend on the trip status. Go to My Bookings or contact support for help. No payment is collected when you book.'],
                        ['How does seat locking work?', 'When you confirm your selected seats, they are booked immediately and appear in My Bookings.'],
                        ['I am a transport owner. How do I list a bus or train?', 'Register as an Owner, submit a bus or train, then create its route and schedule. After Super Admin approval, eligible services can appear in search.'],
                    ];
                    foreach ($faqs as $i => $faq):
                    ?>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button <?= $i > 0 ? 'collapsed' : '' ?>" type="button" data-bs-toggle="collapse" data-bs-target="#faq<?= $i ?>">
                                <?= e($faq[0]) ?>
                            </button>
                        </h2>
                        <div id="faq<?= $i ?>" class="accordion-collapse collapse <?= $i === 0 ? 'show' : '' ?>" data-bs-parent="#helpAccordion">
                            <div class="accordion-body text-muted"><?= e($faq[1]) ?></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <div class="text-center mt-5">
                    <p class="text-muted">Still need help?</p>
                    <a href="<?= APP_URL ?>/contact.php" class="btn btn-primary">Contact Support</a>
                </div>
            </div>
        </div>
    </div>
</section>
<?php include INCLUDES_PATH . '/footer.php'; ?>
