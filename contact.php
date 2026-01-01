<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
<!--<meta http-equiv=""X-UA-Compatible content="IE-edge ">-->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php require('include/links.php') ;?>
    <title><?php echo $settings_r['site_title']; ?> [Contact]</title>
    <style>
        /* added as screen flickered bcoz of swiper carausel */    
    html, body {
    overflow-x: hidden !important;
    }/* added as screen flickered bcoz of swiper carausel */   
    </style>
</head>
<body class="bg-light">

    <?php require('include/header.php');  ?>

    <div class="my-5 px-4">
        <h2 class="mt-4 pt-3 mb-3 text-center fw-bold h-font">CONTACT US</h2>
        <div class="h-line bg-dark"></div>
        <p class="text-center mt-2">
            Lorem ipsum dolor sit amet consectetur adipisicing elit <br>
            Illum suscipit laudantium doloribus qui corporis sequi <br>
            tenetur eum beatae, dignissimos quia?
        </p>
    </div>

    <?php
        $contact_q = "SELECT * FROM `contact_details` WHERE `sr_no`=?";
        $values = [1];
        $contact_r = mysqli_fetch_assoc(select($contact_q,$values,'i'));
       // print_r($contact_r);
    ?>

    <div class="container">
        <div class="row">
            <div class="col-lg-6 col-md-6 mb-4 px-3">
                <div class="bg-white rounded shadow p-3 ">
                    <iframe class="w-100 rounded mb-4" height="350" src="<?php echo $contact_r['iframe'];?>" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                        <h5>Address</h5>
                        <a href="<?php echo $contact_r['gmap'];?>" target="_blank" class="d-inline-block text-dark mb-2 text-decoration-none">
                            <i class="bi bi-geo-alt-fill"></i><?php echo $contact_r['address'];?>
                        </a>
                        <h5 class="mt-3">call us</h5>
                        <a href="tel: +<?php echo $contact_r['pn1'];?>" class="d-inline-block mb-2 text-decoration-none text-dark">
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
                        <h5 class="mt-3">Email us</h5>
                        <a href="mailto: <?php echo $contact_r['email'];?> " class="d-inline-block text-decoration-none text-dark">
                            <i class="bi bi-envelope-fill"></i> <?php echo $contact_r['email'];?> 
                        </a>
                        <div class="bg-white p-2 rounded mb-3 mt-3">
                            <h5>Follow us</h5>

                            <?php 
                                if (!empty($contact_r['tw'])) 
                                {
                                    $tw_url = htmlspecialchars($contact_r['tw'], ENT_QUOTES, 'UTF-8');
                                    echo <<<data
                                        <a href="$tw_url" class="d-inline-block mb-2 text-dark fs-5 me-2">
                                            <i class="bi bi-twitter me-1"></i> 
                                        </a>
                                    data;
                                }
                            ?>

                            <a href="<?php echo $contact_r['fb'];?> " class="d-inline-block mb-2 text-dark fs-5 me-2">
                                <i class="bi bi-facebook me-1"></i> 
                            </a>
                            <a href="<?php echo $contact_r['insta'];?> " class="d-inline-block text-dark fs-5 me-2 ">
                                <i class="bi bi-instagram me-1"></i> 
                            </a>
                            
                        </div>
                    </div>
            </div>
            <div class="col-lg-6 col-md-6 px-3">
                <div class="bg-white rounded shadow p-3 ">
                    <form method="POST" action="">
                        <h5>Send a message</h5>
                        <div class="mt-3">
                            <label for="inputName1" class="form-label" style="font-weight:500;">Name</label>
                            <input type="text" name="name" class="form-control" id="inputName1" required>
                        </div>
                        <div class="mt-3">
                            <label for="inputEmail1" class="form-label" style="font-weight:500;">Email address</label>
                            <input type="email" name="email" class="form-control" id="inputEmail1" required>
                        </div>
                        <div class="mt-3">
                            <label for="inputSubject1" class="form-label" style="font-weight:500;">Subject</label>
                            <input type="text" name="subject" class="form-control" id="inputSubject1" required>
                        </div>
                        <div class="mt-3">
                                <label for="msg" class="form-label" style="font-weight:500;">Message</label>
                                <textarea class="form-control" name="message" id="msg" rows="5" style="resize:none;" required></textarea>
                        </div>
                        <button type="submit" name="send" class="btn text-white custom-bg mt-3 ">
                            Send
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>


    <!-- js script also included in footer-->
     <?php 
        if(isset($_POST['send']))
        {
            $frm_data = filteration($_POST);

            $q = "INSERT INTO `user_queries`(`name`, `email`, `subject`, `message`) VALUES (?,?,?,?)";
            $values = [$frm_data['name'],$frm_data['email'],$frm_data['subject'],$frm_data['message']] ;

            $res = insert($q,$values,'ssss');
            if($res==1)
            {
                showAlert('success','Mail sent!');
            }
            else 
                showAlert('error','Server Down! Try again later');
        }
     ?>

     <?php require('include/footer.php'); ?>

</body>
</html>

