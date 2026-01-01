<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
<!--<meta http-equiv=""X-UA-Compatible content="IE-edge ">-->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php require('include/links.php') ;?>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <title><?php echo $settings_r['site_title']; ?> [About]</title>
    <style>
        /* added as screen flickered bcoz of swiper carausel */    
    html, body {
    overflow-x: hidden !important;
    }/* added as screen flickered bcoz of swiper carausel */   

    .box:hover{
        border-top-color: var(--teal) !important;
        transform: scale(1.03);
        transition:all 0.3s;
    }

    .member-img {
        width: 100%;
        max-width: 300px;
        aspect-ratio: 3/5;
        height: auto;
        object-fit: cover;
        border-radius: 8px;
    }

    </style>
</head>
<body class="bg-light">

    <?php require('include/header.php');  ?>

    <div class="my-5 px-4">
        <h2 class="mt-4 pt-3 mb-3 text-center fw-bold h-font">ABOUT US</h2>
        <div class="h-line bg-dark"></div>
        <p class="text-center mt-2">
            Lorem ipsum dolor sit amet consectetur adipisicing elit <br>
            Illum suscipit laudantium doloribus qui corporis sequi <br>
            tenetur eum beatae, dignissimos quia?
        </p>
    </div>
    <div class="container">
        <div class="row align-items-center justify-contents-between">
            <div class="col-lg-6 col-md-5 mb-4 order-lg-1 order-md-1 order-2">
                <h3 class="mb-2">Lorem ipsum dolor sit.</h3>
                <p>
                    Lorem ipsum dolor sit amet consectetur adipisicing elit. 
                    Beatae mollitia, ratione nam pariatur ut illo deserunt.
                    Lorem ipsum dolor sit amet consectetur adipisicing elit. 
                    Beatae mollitia, ratione nam pariatur ut illo deserunt.
                </p>
            </div>
            <div class="col-lg-5 col-md-5 mb-3 order-lg-2 order-md-2 order-1">
                <img src="images/about/about.jpg" alt="" class="w-100">
            </div>
        </div>
    </div>

    <div class="container mt-5">
        <div class="row">
            <div class="col-lg-3  col-md-6 mb-4 px-3">
                <div class="bg-white rounded shadow p-4 border-top border-3 text-center  box ">
                    <img src="images/about/hotel.svg" alt="" width="70px">
                    <h4 class="mt-2">100+ ROOMS </h4>
                </div>
            </div>
            <div class="col-lg-3  col-md-6 mb-3 px-3">
                <div class="bg-white rounded shadow p-4 border-top border-3 text-center  box ">
                    <img src="images/about/customers.svg" alt="" width="70px">
                    <h4 class="mt-2">300+ CUSTOMERS </h4>
                </div>
            </div>
            <div class="col-lg-3  col-md-6 mb-3 px-3">
                <div class="bg-white rounded shadow p-4 border-top border-3 text-center  box ">
                    <img src="images/about/rating.svg" alt="" width="70px">
                    <h4 class="mt-2">150+ REVIEWS </h4>
                </div>
            </div>
            <div class="col-lg-3  col-md-6 mb-3 px-3">
                <div class="bg-white rounded shadow p-4 border-top border-3 text-center  box ">
                    <img src="images/about/staff.svg" alt="" width="70px">
                    <h4 class="mt-2">200+ STAFF </h4>
                </div>
            </div>
        </div>
    </div>

    <h3 class="my-5 fw-bold h-font text-center"> MANAGEMENT TEAM </h3>

    <div class="container px-4">
        <div class="swiper mySwiper">
            <div class="swiper-wrapper mb-4">
                <?php
                    $about_r = selectAll('team_details');
                    $path = ABOUT_IMAGE_PATH;

                    while($row = mysqli_fetch_assoc($about_r))
                    {
                        echo<<<data
                            <div class="swiper-slide bg-white text-center overflow-hidden rounded">
                                <img src="$path$row[picture]" alt="" class="member-img w-100">
                                <h5 class="mt-2">$row[name]</h5>
                            </div>
                        data;
                    }
                ?>
            </div>
            <div class="swiper-pagination"></div>
        </div>
    </div>


    <!-- js script also included in footer-->
     <?php require('include/footer.php'); ?>

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <script>
        var swiper = new Swiper(".mySwiper", {
            spaceBetween: 40,
            loop:true,
            pagination: {
                el: ".swiper-pagination",
                dynamicBullets: true,
            },
            breakpoints: {
                640: {
                slidesPerView: 1,
                spaceBetween: 20,
                },
                768: {
                slidesPerView: 2,
                spaceBetween: 40,
                },
                1024: {
                slidesPerView: 3,
                spaceBetween: 50,
                },
            },
        });
    </script>

</body>
</html>

