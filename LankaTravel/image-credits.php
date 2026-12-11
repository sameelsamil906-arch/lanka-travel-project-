<?php
require_once __DIR__ . '/config/config.php';

$pageTitle = 'Photo Credits';
$pageDescription = 'Creators, sources and licenses for photos used in the LankaTravel destination and transport guide.';
$credits = [
    'District destinations' => [
        ['file' => 'colombo-gangaramaya-temple.jpg', 'title' => 'Ganesha in the Temple of Gangaramaya..- Colombo (2).jpg', 'author' => 'Pierre André Leclercq', 'license' => 'CC BY-SA 4.0'],
        ['file' => 'gampaha-negombo-lagoon.jpg', 'title' => 'Negombo, Lagoon, 2025-08 CN-03.jpg', 'author' => 'Steffen Schmitz', 'license' => 'CC BY-SA 4.0'],
        ['file' => 'kalutara-richmond-castle.jpg', 'title' => 'Richmond Castle Kalutara.jpg', 'author' => 'Meshaun de Silva', 'license' => 'CC BY-SA 4.0'],
        ['file' => 'kandy-tooth-temple.jpg', 'title' => 'The Temple of Tooth relic in Kandy Sri Lanka 1.jpg', 'author' => 'Rashod Korala', 'license' => 'CC BY-SA 4.0'],
        ['file' => 'matale-dambulla-cave-temple.jpg', 'title' => 'Dambulla Rajamaha Viharaya.- Entrance to Dambulla Cave Temple.jpg', 'author' => 'Pierre André Leclercq', 'license' => 'CC BY 4.0'],
        ['file' => 'nuwara-eliya-horton-plains.jpg', 'title' => 'Horton Plains River.jpg', 'author' => 'A-wiki-guest-user', 'license' => 'CC BY-SA 4.0'],
        ['file' => 'galle-galle-fort.jpg', 'title' => 'Galle.- Le fort Old dutch (2).JPG', 'author' => 'Pierre André Leclercq', 'license' => 'CC BY-SA 4.0'],
        ['file' => 'matara-dondra-lighthouse.jpg', 'title' => 'Devinuwara, Dondra Head Lighthouse, 2025-08 CN-01.jpg', 'author' => 'Steffen Schmitz', 'license' => 'CC BY-SA 4.0'],
        ['file' => 'hambantota-bundala-national-park.jpg', 'title' => 'SL Bundala NP asv2020-01 img11.jpg', 'author' => 'A.Savin', 'license' => 'FAL'],
        ['file' => 'jaffna-jaffna-fort.jpg', 'title' => 'Jaffna Fort (1).jpg', 'author' => 'Rehman Abubakr', 'license' => 'CC BY-SA 4.0'],
        ['file' => 'kilinochchi-iranamadu-tank.jpg', 'title' => 'Iranamadu Tank.jpg', 'author' => 'Thimindu Goonatillake', 'license' => 'CC BY-SA 2.0'],
        ['file' => 'mannar-baobab-tree.jpg', 'title' => 'Baobab Tree in Mannar 2023-05-26-1.jpg', 'author' => 'Alexey Komarov', 'license' => 'CC BY-SA 4.0'],
        ['file' => 'mullaitivu-vadduvahal-bridge.jpg', 'title' => 'Mullaitivu Vadduvahal Brigde.jpg', 'author' => 'Mahimsan', 'license' => 'CC BY-SA 4.0'],
        ['file' => 'vavuniya-railway-station.jpg', 'title' => 'Vavuniya Railway Station - Sri Lanka.jpg', 'author' => 'Rehman Abubakr', 'license' => 'CC BY-SA 4.0'],
        ['file' => 'trincomalee-koneswaram-temple.jpg', 'title' => 'Koneswaram Temple - Trincomalee.jpg', 'author' => 'Ceylon Hunt', 'license' => 'CC BY-SA 4.0'],
        ['file' => 'batticaloa-lighthouse.jpg', 'title' => 'Batticaloa lighthouse.jpg', 'author' => 'Anton Croos', 'license' => 'CC BY-SA 4.0'],
        ['file' => 'ampara-gal-oya-national-park.jpg', 'title' => 'Gal Oya National Park in Sri Lanka during mid monsoon period.jpg', 'author' => 'Mahendra Prasad Peiris', 'license' => 'CC BY-SA 4.0'],
        ['file' => 'kurunegala-yapahuwa-rock-fortress.jpg', 'title' => 'Ancient Kingdome of Yapahuwa, Sri Lanka.jpg', 'author' => 'Mzmmafaz', 'license' => 'CC BY-SA 4.0'],
        ['file' => 'puttalam-kalpitiya-lagoon.jpg', 'title' => 'KalpitiyaPeninsula-January2012-01.JPG', 'author' => 'Rehman Abubakr', 'license' => 'CC BY-SA 4.0'],
        ['file' => 'anuradhapura-ruwanwelisaya.jpg', 'title' => 'Ruwanwelisaya Anuradhapura Sri Lanka 1.jpg', 'author' => 'Philip Nalangan', 'license' => 'CC BY-SA 4.0'],
        ['file' => 'polonnaruwa-vatadage.jpg', 'title' => 'Polonnaruwa Vatadage Sri Lanka.jpg', 'author' => 'Philip Nalangan', 'license' => 'CC BY-SA 4.0'],
        ['file' => 'badulla-nine-arch-bridge.jpg', 'title' => 'Nine arch bridge, Ella, Sri lanka.jpg', 'author' => 'Ishan shanuka', 'license' => 'CC BY-SA 4.0'],
        ['file' => 'monaragala-maligawila-buddha.jpg', 'title' => 'Standing Buddha Statue Maligawila.jpg', 'author' => 'S.G.Seyone', 'license' => 'CC BY-SA 3.0'],
        ['file' => 'ratnapura-bopath-ella.jpg', 'title' => 'Bopath Ella Falls.jpg', 'author' => 'Chathura Deepal Sumanasekara', 'license' => 'CC BY-SA 3.0'],
        ['file' => 'kegalle-pinnawala-elephants.jpg', 'title' => 'Pinnawala, Sri Lanka.jpg', 'author' => 'Eswar1996', 'license' => 'CC BY-SA 4.0'],
    ],
    'Bus and train photos' => [
        ['file' => 'colombo-lotus-tower.jpg', 'title' => 'Blue lotus tower.jpg', 'author' => 'Mohamed Rilwan1210', 'license' => 'CC BY-SA 4.0'],
        ['file' => 'government-bus.jpg', 'title' => 'SLTB inter-city bus (7568869668).jpg', 'author' => 'shankar s. from Dubai, United Arab Emirates', 'license' => 'CC BY 2.0'],
        ['file' => 'private-intercity-bus.jpg', 'title' => 'Trip buses in Sri Lanka.jpg', 'author' => 'Janeesh 22', 'license' => 'CC BY 4.0'],
        ['file' => 'luxury-coach.jpg', 'title' => 'Luxury bus sri lanka.jpg', 'author' => 'Nuwands1', 'license' => 'CC BY-SA 4.0'],
        ['file' => 'image.jpg', 'title' => 'Badulla Colombo train ride.jpg', 'author' => 'Venushka Fonseka', 'license' => 'CC BY-SA 4.0'],
        ['file' => 'sri-lanka-railways-train.jpg', 'title' => 'Badulla Colombo train ride.jpg', 'author' => 'Venushka Fonseka', 'license' => 'CC BY-SA 4.0'],
        ['file' => 'hill-country-train.jpg', 'title' => 'Scenery on Hill Country Train Line - From Ella to Kandy - Sri Lanka - 02 (13944356989).jpg', 'author' => 'Adam Jones from Kelowna, BC, Canada', 'license' => 'CC BY-SA 2.0'],
    ],
];

$licenseUrls = [
    'CC BY 2.0' => 'https://creativecommons.org/licenses/by/2.0/',
    'CC BY 4.0' => 'https://creativecommons.org/licenses/by/4.0/',
    'CC BY-SA 2.0' => 'https://creativecommons.org/licenses/by-sa/2.0/',
    'CC BY-SA 3.0' => 'https://creativecommons.org/licenses/by-sa/3.0/',
    'CC BY-SA 4.0' => 'https://creativecommons.org/licenses/by-sa/4.0/',
    'FAL' => 'https://artlibre.org/licence/lal/en/',
];

include INCLUDES_PATH . '/header.php';
?>
<section class="page-hero page-hero--destinations text-white">
    <div class="container py-5">
        <span class="eyebrow">Open image licenses</span>
        <h1 class="display-5 fw-bold mt-2">Photo credits</h1>
        <p class="lead mb-0">Creators and license details for the local destination and transport photos.</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <p class="text-muted mb-4">Images are resized local copies of the Commons files. Please follow each license and include the creator, source and license when reusing an image.</p>
        <?php foreach ($credits as $group => $items): ?>
            <section class="mb-5">
                <h2 class="h3 fw-bold mb-3"><?= e($group) ?></h2>
                <div class="table-responsive">
                    <table class="table table-striped align-middle">
                        <thead>
                            <tr>
                                <th scope="col">Local image</th>
                                <th scope="col">Creator and source</th>
                                <th scope="col">License</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($items as $credit): ?>
                                <?php $sourceUrl = 'https://commons.wikimedia.org/wiki/File:' . rawurlencode($credit['title']); ?>
                                <tr>
                                    <td><code><?= e($credit['file']) ?></code></td>
                                    <td>
                                        <?= e($credit['author']) ?><br>
                                        <a href="<?= e($sourceUrl) ?>" target="_blank" rel="noopener noreferrer"><?= e($credit['title']) ?></a>
                                    </td>
                                    <td><a href="<?= e($licenseUrls[$credit['license']]) ?>" target="_blank" rel="noopener noreferrer"><?= e($credit['license']) ?></a></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        <?php endforeach; ?>
    </div>
</section>
<?php include INCLUDES_PATH . '/footer.php'; ?>
