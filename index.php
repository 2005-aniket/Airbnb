<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <!--<meta http-equiv=""X-UA-Compatible content="IE-edge ">-->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <?php require('include/links.php') ;?>
    <title><?php echo $settings_r['site_title']; ?> [HOME]</title>
    <style>
        /* added as screen flickered bcoz of swiper carausel */    
    html, body {
    overflow-x: hidden !important;
    }/* added as screen flickered bcoz of swiper carausel */   

    /*.swiper-container {
    width: 100%;
    height: 400px;
    overflow: hidden;
    }

    .swiper-slide {
    width: 100%;
    height: 100%;
    flex-shrink: 0;
    }

    .swiper-slide img {
    object-fit: cover;
    width: 100%;
    height: 100%;
    display: block;
    }/* added as screen flickered bcoz of swiper carausel */    

    .availalibity-form{
        margin-top: -50px;
        z-index: 2;
        position: relative;
    }

    @media screen and (max-width:575px){
        .availalibity-form{
        margin-top: 25px;
        padding: 0 30px;
    }
    }

    </style>
</head>
<body class="bg-light">

    <?php require('include/header.php');  ?>

     <!-- carausel -->
    <div class="container-fluid px-lg-3 mt-3">
        <div class="swiper swiper-container w-100">
            <div class="swiper-wrapper">
                <?php
                    $res = selectAll('carousel');
                    
                    if(!$res || mysqli_num_rows($res) == 0){
                        echo "No images found.";
                        exit;
                    }
                    while($row = mysqli_fetch_assoc($res))
                    {
                        $path = CAROUSEL_IMAGE_PATH;
                        
                        echo <<<data
                            <div class="swiper-slide">
                                <img src="{$path}{$row['image']}" alt="carouselimg" class="carousel-img w-100 d-block">
                            </div>
                        data;
                    }
                
                ?>
            </div>
            <!--<div class="autoplay-progress" slot="container-end">
                <svg viewBox="0 0 48 48">
                </svg>
                <svg viewBox="0 0 1 1"></svg>
                <span></span>
            </div>-->
        </div>
    </div>

    <!-- check book availalibity form -->
    <div class="container availalibity-form">
        <div class="row">
            <div class="col-lg-12 bg-white p-4 shadow rounded ">
                <h5 class="mb-4">Check Booking Availalibity</h5>
                <form action="rooms.php">
                    <div class="row align-items-end ">
                        <div class="col-lg-3 mb-2">
                            <label class="form-label" style="font-weight:500;">Check in</label>
                            <input type="date" class="form-control shadow-none" name="checkin" required>
                        </div>
                        <div class="col-lg-3 mb-2">
                            <label class="form-label" style="font-weight:500;">Check out</label>
                            <input type="date" class="form-control shadow-none" name="checkout" required>
                        </div>
                        <div class="col-lg-3 mb-2">
                            <label for="" class="form-label" style="font-weight:500;">Adults</label>
                            <select class="form-select shadow-none" name="adult" >
                                <?php
                                    $guests_q = mysqli_query($con, "SELECT MAX(adult) AS 'max_adult', MAX(children) AS 'max_children' FROM `rooms` WHERE `status`='1' AND `removed`='0'");
                                    $guests_res = mysqli_fetch_assoc($guests_q);
                                    for($i=1; $i<=$guests_res['max_adult']; $i++){
                                    echo"<option value='$i'>$i</option>";
                                    }
                                ?>
                            </select>
                        </div>
                        <div class="col-lg-2 mb-2">
                            <label for="" class="form-label" style="font-weight:500;">Kids</label>
                            <select class="form-select shadow-none" name="children" >
                                <?php
                                    for($i=1; $i<=$guests_res['max_children']; $i++){
                                    echo"<option value='$i'>$i</option>";
                                    }
                                ?>
                            </select>
                        </div>
                        <input type="hidden" name="check_availibility">
                        <div class="col-lg-1 mb-2 d-flex align-items-end mb-lg-3 mt-2 ">
                            <button type="submit" class="btn text-white shadow-none custom-bg">Submit</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!--ROOMS-->
    <h2 class="mt-4 pt-3 mb-3 text-center fw-bold h-font">OUR ROOMS</h2>
    <div class="container">
        <div class="row">
            <?php

                $room_res = select("SELECT * FROM `rooms` WHERE `status`=? AND `removed`=? ORDER BY `id` DESC LIMIT 3",[1,0],'ii');

                while($room_data = mysqli_fetch_assoc($room_res)){
                    //get features of rooms

                    $fea_q = mysqli_query($con,"SELECT f.name FROM `features` f
                    INNER JOIN `room_features` rfea ON f.id = rfea.features_id
                    WHERE rfea.room_id = '$room_data[id]'");

                    $features_data = "";
                    while($fea_row = mysqli_fetch_assoc($fea_q))
                    {
                        $features_data .= "<span class='badge rounded-pill bg-light text-dark text-wrap lh-base me-1 mb-1'>
                            $fea_row[name]
                            </span>";
                    }

                    //get facilities of rooms

                    $fac_q = mysqli_query($con,"SELECT f.name FROM `facilities` f
                    INNER JOIN `room_facilities` rfac ON f.id = rfac.facilities_id
                    WHERE rfac.room_id = '$room_data[id]'");

                    $facilities_data = "";
                    while($fac_row = mysqli_fetch_assoc($fac_q))
                    {
                        $facilities_data .= "<span class='badge rounded-pill bg-light text-dark text-wrap lh-base me-1 mb-1'>
                            $fac_row[name]
                            </span>";
                    }
                    
                    //get image thumbnail
                    $room_thumb = ROOMS_IMAGE_PATH."thumbnail.jpg";
                    $thumb_q = mysqli_query($con,"SELECT * FROM `room_images` 
                    WHERE `room_id`='$room_data[id]' AND `thumb`='1'");

                    if(mysqli_num_rows($thumb_q)>0){
                        $thumb_res = mysqli_fetch_assoc($thumb_q);
                        $room_thumb = ROOMS_IMAGE_PATH.$thumb_res['image'];
                    }

                    $book_btn="";

                    if(!$settings_r['shutdown']){
                        $login = 0;
                        if(isset($_SESSION['login']) && $_SESSION['login']==true){
                            $login =1;
                        }
                        $book_btn = "<button onclick='checkLoginToBook($login,$room_data[id])' class='btn btn-sm text-white custom-bg shadow-none'>Book Now</button>";
                    }

                    $rating_q = "SELECT AVG(rating) AS `avg_rating` FROM `rate_review` WHERE `room_id`='$room_data[id]' ORDER BY `sr_no` DESC LIMIT 20";

                    $rating_res = mysqli_query($con, $rating_q);
                    $rating_fetch = mysqli_fetch_assoc($rating_res);
                    $rating_data = "";

                    if($rating_fetch['avg_rating']!=NULL)
                    {
                        $rating_data = "<div class='rating mb-4'>
                        <h6 class='mb-1'>Rating</h6>
                        <span class='badge rounded-pill bg-light'>
                        ";
                        for($i=0; $i< floor($rating_fetch['avg_rating']); $i++){
                        $rating_data .="<i class='bi bi-star-fill text-warning'></i> ";
                        }
                        $rating_data .="</span>
                        </div>
                        ";
                    }

                    //print room card
                    echo<<<data
                        <div class="col-lg-4 col-md-6 my-3">
                            <div class="card border-0 shadow" style="max-width:350px; margin: auto;">
                                <img src="$room_thumb" class="card-img-top" height="200px" width="100%"alt="room img...">
                                <div class="card-body">
                                    <h5>$room_data[name]</h5>
                                    <h6> ₹ $room_data[price] per night</h6>
                                    <div class="features mb-3">
                                        <h6 class="mb-2">Features</h6>
                                        $features_data
                                    </div>
                                    <div class="facilities mb-3">
                                        <h6 class="mb-2">Facilities</h6>
                                        $facilities_data
                                    </div>
                                    <div class="guests mb-3">
                                        <h6 class="mb-2">Guests</h6>
                                        <span class="badge rounded-pill bg-light text-dark text-wrap lh-base">
                                        $room_data[adult] Adults
                                        </span>
                                        <span class="badge rounded-pill bg-light text-dark text-wrap lh-base">
                                        $room_data[children] Children
                                        </span>
                                    </div>
                                    <div class="ratings mb-3">
                                            $rating_data
                                    </div>
                                    <div class="d-flex justify-content-evenly mb-2">
                                        $book_btn
                                        <a href="room_details.php?id=$room_data[id]" class="btn btn-sm btn-outline-dark shadow-none">More Details</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    data;
                }
            
            ?>
                        
            <div class="col-lg-12 text-center mt-4">
                <a href="rooms.php" class="btn btn-sm btn-outline-dark rounded-0 fw-bold shadow-none h-font"> More Rooms >> </a>
            </div>
        </div>
    </div>

     <!--Facilities-->
    <h2 class="mt-4 pt-3 mb-3 text-center fw-bold h-font">OUR FACILITIES</h2>
    <div class="container">
        <div class="row justify-content-evenly px-lg-0 px-md-0 px-4">
            <?php
                $res = mysqli_query($con,"SELECT * FROM `facilities` ORDER BY `id` DESC LIMIT 5");
                $path = FACILITIES_IMAGE_PATH ;

                while( $row = mysqli_fetch_assoc($res))
                {
                    echo<<<data
                        <div class="col-lg-2 col-md-2 text-center bg-white rounded shadow py-3 my-3" style="max-width: 200px; margin: auto;">
                            <img src="{$path}{$row['icon']}" alt="{$row['name']}" width="60px">
                            <h5 class="mt-3">{$row['name']}</h5>
                        </div>  
                    data;
                }
            ?>
            <div class="col-lg-12 text-center mt-4">
                <a href="facilities.php" class="btn btn-sm btn-outline-dark rounded-0 fw-bold shadow-none h-font">More Facilities >> </a>
            </div>
        </div>
    </div>

    <!--Testimonials-->
    <h2 class="mt-4 pt-3 mb-3 text-center fw-bold h-font">TESTIMONIALS</h2>
    <div class="container mt-4">
        <!-- Swiper -->
        <div class="swiper swiper-testimonals">
            <div class="swiper-wrapper mb-3">
                <?php
                    $review_q = "SELECT rr.*,uc.name AS uname, uc.profile, r.name AS rname FROM `rate_review` rr INNER JOIN `user_cred` uc ON rr.user_id = uc.id INNER JOIN `rooms` r  on rr.room_id = r.id ORDER BY `sr_no` DESC LIMIT 5";

                            $review_res = mysqli_query($con, $review_q);
                            $img_path = USERS_IMAGE_PATH;
                            
                            if(mysqli_num_rows($review_res)==0){
                                echo "No reviews yet";
                            }
                            else{
                                while($row = mysqli_fetch_assoc($review_res)){
                                    $stars = "<i class='bi bi-star-fill text-warning'></i> ";
                                    for($i = 1; $i<$row['rating']; $i++){
                                        $stars .= " <i class='bi bi-star-fill text-warning'></i>";
                                    }

                                    echo<<<DATA
                                        <div class="swiper-slide bg-white p-3">
                                            <div class="profile d-flex align-items-center mb-2">
                                                <img src="$img_path$row[profile]" alt="" width="30px" >
                                                <h6 class="m-0 ms-2">$row[uname]</h6>
                                            </div>
                                            <p>
                                                $row[review]
                                            </p>
                                            <div class="ratings">
                                                $stars
                                            </div>
                                        </div>
                                    DATA;
                                }
                            }
                
                ?>
            </div>
            <div class="swiper-pagination mb-3"></div>
        </div>
        <div class="col-lg-12 text-center mt-3">
            <a href="about.php" class="btn btn-sm btn-outline-dark rounded-0 fw-bold shadow-none h-font ">Know More >> </a>
        </div>
    </div>

    <!--Contact Us-->
<!--HEADER HAS PHP to be included -->

    <h2 class="mt-4 pt-3 mb-3 text-center fw-bold h-font">CONTACT US</h2>
    <div class="container">
        <div class="row ">
            <div class="col-lg-8 col-md-8 p-2 mb-lg-0 mb-3 bg-white rounded">
                <iframe class="w-100 rounded" height="350" src="<?php echo $contact_r['iframe'];?>" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
            <div class="col-lg-4 col-md-4  ">
                <div class="bg-white p-2 rounded mb-3">
                    <h5>Call us</h5>
                    <a href="tel: +<?php echo $contact_r['pn1'];?> " class="d-inline-block mb-2 text-decoration-none text-dark">
                        <i class="bi bi-telephone-fill"></i> +<?php echo $contact_r['pn1'];?> 
                    </a>
                    <br>
                    <?php 
                        if ($contact_r['pn2'] != '') 
                        {
                            $pn2 = $contact_r['pn2'];
                            echo <<<data
                                <a href="tel:+$pn2" class="d-inline-block text-decoration-none text-dark">
                                    <i class="bi bi-telephone-fill"></i> +$pn2
                                </a>
                            data;
                        }
                    ?>
                </div>
                <div class="bg-white p-2 rounded mb-3">
                    <h5>Follow us</h5>
                    <?php 
                        if (!empty($contact_r['tw'])) 
                        {
                            $tw_url = htmlspecialchars($contact_r['tw'], ENT_QUOTES, 'UTF-8');
                            echo <<<data
                                <a href="$tw_url" class="d-inline-block mb-2">
                                    <span class="badge bg-light text-dark fs-6 p-2">
                                        <i class="bi bi-twitter"></i> Twitter
                                    </span> 
                                </a>
                            data;
                        }
                    ?>
                    <br>
                    <a href="<?php echo $contact_r['fb'];?> " class="d-inline-block mb-2">
                        <span class="badge bg-light text-dark fs-6 p-2">
                            <i class="bi bi-facebook"></i> Facebook
                        </span> 
                    </a>
                    <br>
                    <a href="<?php echo $contact_r['insta'];?> " class="d-inline-block ">
                        <span class="badge bg-light text-dark fs-6 p-2">
                            <i class="bi bi-instagram"></i> Instagram
                        </span> 
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Password reset Modal and code -->
    <div class="modal fade" id="recoveryModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog">
                <div class="modal-content">
                    <form id="recovery-form">
                        <div class="modal-header">
                            <h5 class="modal-title d-flex align-items-center ">
                            <i class="bi bi-person-bounding-box fs-3 me-2"></i>Set up New Password
                            </h5>
                        </div>
                        <div class="modal-body">
                            <div class="mb-4">
                                <label class="form-label">New Password </label>
                                <input type="password" class="form-control shadow-none" name="pass" required>
                                <input type="hidden" name="email">
                                <input type="hidden" name="token">
                            </div>
                            <!--<hr class="color-white"/>-->
                            <div class="mb-2 text-end ">
                                <button type="button" class="btn me-2 shadow-none p-1" data-bs-toggle="modal" data-bs-dismiss="modal">
                                    Cancel
                                </button>
                                <button type="submit" class="btn btn-dark shadow-none h-font">
                                    Submit
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
        </div>
    </div>

    <!-- js script also included in footer-->
    <?php require('include/footer.php'); ?>

    <?php
        if(isset($_GET['account_recov']))
        {
            $data = filteration($_GET);
            $t_date = date("Y-m-d");

            $query = select("SELECT * FROM `user_cred` WHERE `email`=? AND `token`=? AND `token_expire`=? LIMIT 1",[$data['email'],$data['token'],$t_date],"sss");
            if(mysqli_num_rows($query)==1){
                echo<<<ShowModal
                    <script>
                    var myModal = document.getElementById('recoveryModal');

                    myModal.querySelector("input[name='email']").value = '$data[email]';
                    myModal.querySelector("input[name='token']").value = '$data[token]';

                    var modal = bootstrap.Modal.getOrCreateInstance(myModal);
                    modal.show();
                    </script>
                ShowModal;
            }
            else{
                showAlert('error',"Invalid or Expired Link !");
            }
        }
    ?>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <script>
        var swiper = new Swiper(".swiper-container", {
        spaceBetween: 30,
        centeredSlides: true,
        loop: true,
        autoplay: {
            delay: 3500,
            disableOnInteraction: false
        },
        on: {
            autoplayTimeLeft(s, time, progress) {
            //progressCircle.style.setProperty("--progress", 1 - progress);
            //progressContent.textContent = `${Math.ceil(time / 1000)}s`;
            }
        }
        });

        var swiper = new Swiper(".swiper-testimonals", {
        effect: "coverflow",
        grabCursor: true,
        centeredSlides: true,
        loop: true,
        slidesPerView: "auto",
        slidesPerView: 3,
        coverflowEffect: {
            rotate: 50,
            stretch: 0,
            depth: 100,
            modifier: 1,
            slideShadows: false,
        },
        pagination: {
            el: ".swiper-pagination",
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

        //recover account
        let recovery_form = document.getElementById('recovery-form');

        recovery_form.addEventListener('submit', (e) => {
            e.preventDefault();

            let data = new FormData();
            data.append('email', recovery_form.elements['email'].value);
            data.append('token', recovery_form.elements['token'].value);
            data.append('pass', recovery_form.elements['pass'].value);
            data.append('recover_user', '');

            var myModal = document.getElementById('recoveryModal');
            var modal = bootstrap.Modal.getInstance(myModal);
            modal.hide();

            let xhr = new XMLHttpRequest();
            xhr.open("POST", "ajax/login_register.php", true);

            xhr.onload = function () {
                if (this.responseText === 'failed')
                    showAlert('error', "reset fail!");
                else {
                    showAlert('success', "Reset done!");
                    recovery_form_form.reset();
                }
            }

            xhr.send(data);
        });
    </script>

    
</body>
</html>