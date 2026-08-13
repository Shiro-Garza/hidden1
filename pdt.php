<?php require('header.php'); ?>

    <link rel="stylesheet" href="assets/css/pdt.css">

    <title>PDT Photos | Detachment 842</title>

<?php

$photoCategories = [

        "Fall Semester" => [
                [
                        "title" => "Combat Dining In",
                        "link"  => "https://drive.google.com/drive/folders/1fZrOafrkwod9Y5GRs5H9UTLJ75Zy5IGL?usp=sharing",
                        "image" => "assets/images/pdts/cdi.JPG",
                ],
                [
                        "title" => "LRCs",
                        "link"  => "https://drive.google.com/drive/folders/1JQJJsPLpcS8IO-CKk0t_g_KIh18XVeVC?usp=sharing",
                        "image" => "assets/images/pdts/lrcs.JPG",
                ],
                [
                        "title" => "Pass In Review",
                        "link"  => "https://drive.google.com/drive/folders/1_BBR4Z5tDNoOc_unSN20hWQDYSYiCavy?usp=sharing",
                        "image" => "assets/images/pdts/dafpam.JPG",
                ],
                [
                        "title" => "Thunderdash",
                        "link"  => "https://drive.google.com/drive/folders/1qxhwgGoqE2xVhmF6ziqWDNIvDjsL2eRs?usp=sharing",
                        "image" => "assets/images/pdts/thunderdash.jpg",
                ],
        ],

        "Spring Semester" => [
                [
                        "title" => "Awards Banquet",
                        "link"  => "https://drive.google.com/drive/folders/1E67vT5PsZLf5l9GI7WmpJY-PIhnXJz50?usp=sharing",
                        "image" => "assets/images/pdts/awardsbanquet.jpg",
                ],
                [
                        "title" => "Battle of the Bomb",
                        "link"  => "https://drive.google.com/drive/folders/1ETFVZ7OQGvc6awjGqhr160rXIerQuzwh?usp=sharing",
                        "image" => "assets/images/pdts/botb.png",
                ],
                [
                        "title" => "Commissioning Ceremony",
                        "link"  => "https://drive.google.com/drive/folders/1wVy-FuNyS4SEZlqtiNg8MtHbaFxzWLkN?usp=sharing",
                        "image" => "assets/images/pdts/commissioning.JPG",
                ],
                [
                        "title" => "Pacer Forge",
                        "link"  => "https://drive.google.com/drive/folders/1UOqa-v0eYqok-JGIY0r7VgxPNgZKGKKS?usp=sharing",
                        "image" => "assets/images/pdts/pacerforge.png",
                ],
        ],

        "All-Year" => [
                [
                        "title" => "BMT Coin/Grad Parade",
                        "link"  => "https://drive.google.com/drive/folders/1lYlrOLF7g8TfSA5UC4JP7D0CJggijCXV?usp=sharing",
                        "image" => "assets/images/pdts/bmtmanual.JPG",
                ],
                [
                        "title" => "Career Day",
                        "link"  => "https://drive.google.com/drive/folders/13R9U_30Z-Cv0p7kM4nJH8JSL3v5RUFTy?usp=sharing",
                        "image" => "assets/images/pdts/careerday.JPG",
                ],
                [
                        "title" => "NSOP",
                        "link"  => "https://drive.google.com/drive/folders/1xbv4VV_8N_MoNP1N6abG9RkD0sIqXqlq?usp=sharing",
                        "image" => "assets/images/pdts/nsop.jpg",
                ],
        ],

];

$categoryIndex = 0;

?>


    <!-- =========================================================
         INTRODUCTION
    ========================================================= -->

    <section class="photos-introduction">

        <div class="container">

            <div class="section-heading centered">

                <p class="section-label">
                    DETACHMENT 842
                </p>

                <h2>
                    PDT <span>Continuity</span>
                </h2>

                <p>
                    Browse past slides, guides and, templates from previous semesters in order to create your PDT.
                </p>

            </div>

        </div>

    </section>


    <!-- =========================================================
         PHOTO CATEGORIES
    ========================================================= -->

<?php foreach ($photoCategories as $categoryName => $items): ?>

    <section class="photos-category <?php echo ($categoryIndex % 2 === 1) ? 'alt-bg' : ''; ?>">

        <div class="container">

            <div class="section-heading">

                <p class="section-label">
                    <?php echo htmlspecialchars(strtoupper($categoryName)); ?>
                </p>

                <h2>
                    <?php echo htmlspecialchars($categoryName); ?>
                </h2>

            </div>

            <div class="photo-grid">

                <?php foreach ($items as $item): ?>

                    <a
                            class="photo-card"
                            href="<?php echo htmlspecialchars($item['link']); ?>"
                            target="_blank"
                            rel="noopener noreferrer"
                    >

                        <div class="photo-image">
                            <img
                                    src="<?php echo htmlspecialchars($item['image']); ?>"
                                    alt="<?php echo htmlspecialchars($item['title']); ?>"
                            >
                        </div>

                        <div class="photo-overlay">
                            <p class="photo-title">
                                <?php echo htmlspecialchars(strtoupper($item['title'])); ?>
                            </p>
                            <span class="photo-arrow">
                                View More →
                            </span>
                        </div>

                    </a>

                <?php endforeach; ?>

            </div>

        </div>

    </section>

    <?php $categoryIndex++; ?>

<?php endforeach; ?>


<?php require('footer.php'); ?>