<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <!--<meta http-equiv="X-UA-Compatible" content="IE=edge">-->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php require('include/links.php'); ?>
    <title><?php echo $settings_r['site_title']; ?> [ROOM - Details]</title>
    <style>
        /* added as screen flickered bcoz of swiper carausel */
        html,
        body {
            overflow-x: hidden !important;
        }
        /* added as screen flickered bcoz of swiper carausel */
    </style>
</head>

<body class="bg-light">

    <?php require('include/header.php'); ?>

    <?php
        if (!isset($_GET['id'])) {
            redirect('rooms.php');
        }

        $data = filteration($_GET);
        $room_res = select("SELECT * FROM `rooms` WHERE `id`=? AND `status`=? AND `removed`=?", [$data['id'], 1, 0], 'iii');

        if (mysqli_num_rows($room_res) == 0) {
            redirect('rooms.php');
        }

        $room_data = mysqli_fetch_assoc($room_res);
    ?>

    <div class="container-fluid">
        <div class="row">
            <div class="col-12 my-5 mb-4 px-4">
                <h2 class="fw-bold"><?php echo $room_data['name']; ?></h2>
                <div>
                    <a href="index.php" class="text-secondary text-decoration-none"> HOME </a>
                    <span class="text-secondary"> > </span>
                    <a href="rooms.php" class="text-secondary text-decoration-none"> ROOMS </a>
                </div>
            </div>

            <div class="col-lg-7 col-md-12 px-4 rounded">
                <div id="roomCarousel" class="carousel slide" data-bs-ride="true">
                    <div class="room-carousel">
                        <div class="carousel-inner">
                            <?php
                                // get room images (thumbnail 1st display)
                                $room_img = ROOMS_IMAGE_PATH . "thumbnail.jpg";
                                $img_q = mysqli_query($con, "SELECT * FROM `room_images` WHERE `room_id`='{$room_data['id']}'");

                                if (mysqli_num_rows($img_q) > 0) {
                                    $active_class = 'active';
                                    while ($img_res = mysqli_fetch_assoc($img_q)) {
                                        echo "
                                            <div class='carousel-item $active_class'>
                                                <img src='" . ROOMS_IMAGE_PATH . $img_res['image'] . "' class='carousel-img d-block w-100 rounded'>
                                            </div>
                                        ";
                                        $active_class = '';
                                    }
                                } else {
                                    echo "<div class='carousel-item active'>
                                            <img src='$room_img' class='d-block w-100 rounded'>
                                          </div>";
                                }
                            ?>
                        </div>
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#roomCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#roomCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>
            </div>

            <div class="col-lg-5 col-md-12 px-4">
                <div class="card mb-4 border-0 shadow-sm rounded-3 p-1">
                    <div class="card-body">
                        <?php
                            echo <<<PRICE
                                <h4> ₹ {$room_data['price']} per night</h4>
                            PRICE;

                            $rating_q = "SELECT AVG(rating) AS `avg_rating` FROM `rate_review` WHERE `room_id`='$room_data[id]' ORDER BY `sr_no` DESC LIMIT 20";

                            $rating_res = mysqli_query($con, $rating_q);
                            $rating_fetch = mysqli_fetch_assoc($rating_res);
                            $rating_data = "";

                            if($rating_fetch['avg_rating']!=NULL)
                            {
                                
                                for($i=0; $i< floor($rating_fetch['avg_rating']); $i++){
                                $rating_data .="<i class='bi bi-star-fill text-warning'></i> ";
                                }
                            }

                            echo <<<RATING
                                <div class="mb-3">
                                    $rating_data
                                </div>
                            RATING;

                            // Features
                            $fea_q = mysqli_query($con, "SELECT f.name FROM `features` f
                                INNER JOIN `room_features` rfea ON f.id = rfea.features_id
                                WHERE rfea.room_id = '{$room_data['id']}'");

                            $features_data = "";
                            while ($fea_row = mysqli_fetch_assoc($fea_q)) {
                                $features_data .= "<span class='badge rounded-pill bg-light text-dark text-wrap lh-base me-1 mb-1'> {$fea_row['name']} </span>";
                            }

                            echo <<<FEATURES
                                <div class="mb-3">
                                    <h6 class="mb-1">Features</h6>
                                    $features_data
                                </div>
                            FEATURES;

                            // Facilities
                            $fac_q = mysqli_query($con, "SELECT f.name FROM `facilities` f
                                INNER JOIN `room_facilities` rfac ON f.id = rfac.facilities_id
                                WHERE rfac.room_id = '{$room_data['id']}'");

                            $facilities_data = "";
                            while ($fac_row = mysqli_fetch_assoc($fac_q)) {
                                $facilities_data .= "<span class='badge rounded-pill bg-light text-dark text-wrap lh-base me-1 mb-1'> {$fac_row['name']} </span>";
                            }

                            echo <<<FACILITIES
                                <div class="mb-3">
                                    <h6 class="mb-1">Facilities</h6>
                                    $facilities_data
                                </div>
                            FACILITIES;

                            echo <<<GUESTS
                                <div class="guests mb-3">
                                    <h6 class="mb-1">Guests</h6>
                                    <span class="badge rounded-pill bg-light text-dark text-wrap lh-base">
                                        {$room_data['adult']} Adults
                                    </span>
                                    <span class="badge rounded-pill bg-light text-dark text-wrap lh-base">
                                        {$room_data['children']} Children
                                    </span>
                                </div>
                            GUESTS;

                            echo <<<AREA
                                <div class="mb-3">
                                    <h6 class="mb-1">Area</h6>
                                    <span class="badge rounded-pill bg-light text-dark text-wrap lh-base">
                                        {$room_data['area']} sq. ft.
                                    </span>
                                </div>
                            AREA;

                            $book_btn="";

                            if(!$settings_r['shutdown']){
                                $login = 0;
                                if(isset($_SESSION['login']) && $_SESSION['login']==true){
                                    $login =1;
                                }
                                $book_btn = "<button onclick='checkLoginToBook($login,$room_data[id])' class='btn text-white w-100 custom-bg shadow-none mb-1'>Book Now</button>";
                            }

                            echo $book_btn;

                        ?>
                    </div>
                </div>
            </div>

            <div class="col-12 px-4 mt-4">
                <div class="mb-6">
                    <h5 class="h-font fw-bold">Description</h5>
                    <p>
                        <?php echo $room_data['description']; ?>
                    </p>
                </div>
                <div>
                    <h5 class="mb-3 h-font fw-bold">Reviews and Ratings</h5>
                    <?php
                        $review_q = "SELECT rr.*,uc.name AS uname, uc.profile, r.name AS rname FROM `rate_review` rr INNER JOIN `user_cred` uc ON rr.user_id = uc.id INNER JOIN `rooms` r  on rr.room_id = r.id WHERE rr.room_id=$room_data[id] ORDER BY `sr_no` DESC LIMIT 5";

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
                                    <div class="bg-white p-3 mb-4">
                                        <div class="d-flex align-items-center mb-3">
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
            </div>
        </div>
    </div>

    <!-- js script also included in footer -->
    <?php require('include/footer.php'); ?>
    <!--<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>-->
</body>

</html>
