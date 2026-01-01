<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
<!--<meta http-equiv=""X-UA-Compatible content="IE-edge ">-->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php require('include/links.php') ;?>
    <title><?php echo $settings_r['site_title']; ?> [Facilities]</title>
    <style>
        /* added as screen flickered bcoz of swiper carausel */    
    html, body {
    overflow-x: hidden !important;
    }/* added as screen flickered bcoz of swiper carausel */   

    .pop:hover{
        border-top-color: var(--teal) !important;
        transform: scale(1.03);
        transition:all 0.3s;
    }

    </style>
</head>
<body class="bg-light">

    <?php require('include/header.php');  ?>

    <div class="my-5 px-4">
        <h2 class="mt-4 pt-3 mb-3 text-center fw-bold h-font">OUR FACILITIES</h2>
        <div class="h-line bg-dark"></div>
        <p class="text-center mt-2">
            Lorem ipsum dolor sit amet consectetur adipisicing elit <br>
            Illum suscipit laudantium doloribus qui corporis sequi <br>
            tenetur eum beatae, dignissimos quia?
        </p>
    </div>
    <div class="container">
        <div class="row">
            <?php
                $res = selectAll('facilities');
                $path = FACILITIES_IMAGE_PATH ;

                while( $row = mysqli_fetch_assoc($res))
                {
                    echo<<<data
                        <div class="col-lg-4 col-md-6 mb-4 px-3">
                            <div class="bg-white rounded shadow p-3 border-top border-3 border-dark pop ">
                                <div class="d-flex alighn-items-center">
                                    <img src="{$path}{$row['icon']}" alt="" class="img-fluid me-3" style="width: 100px; height: 100px;">
                                    <h5 class="m-0 ms-3">{$row['name']}</h5>
                                </div>
                                <p>
                                    {$row['description']}
                                </p>
                            </div>
                        </div>
                    data;
                }
            
            ?>
            
        </div>
    </div>


    <!-- js script also included in footer-->
     <?php require('include/footer.php'); ?>

    <!--<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>-->

</body>
</html>

