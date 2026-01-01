<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
<!--<meta http-equiv=""X-UA-Compatible content="IE-edge ">-->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php require('include/links.php') ;?>
    <title><?php echo $settings_r['site_title']; ?> [ROOMS]</title>
    <style>
        /* added as screen flickered bcoz of swiper carausel */    
    html, body {
    overflow-x: hidden !important;
    }/* added as screen flickered bcoz of swiper carausel */   
    </style>
</head>
<body class="bg-light">

    <?php require('include/header.php'); 
    $checkin_default="";
    $checkout_default="";
    $adult_default="";
    $children_default="";

    if(isset($_GET['check_availibility']))
    {
        $frm_data = filteration($_GET);
        $checkin_default = $frm_data['checkin'];
        $checkout_default = $frm_data['checkout'];
        $adult_default = $frm_data['adult'];
        $children_default = $frm_data['children'];
    }
    
    ?>

    <div class="my-5 px-4">
        <h2 class="mt-4 pt-3 mb-3 text-center fw-bold h-font">OUR ROOMS</h2>
        <div class="h-line bg-dark"></div>
        <!-- <p class="text-center mt-2">
            Lorem ipsum dolor sit amet consectetur adipisicing elit <br>
            Illum suscipit laudantium doloribus qui corporis sequi <br>
            tenetur eum beatae, dignissimos quia?
        </p> -->
    </div>

    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-3 col-md-12 mb-lg-0 mb-4 ps-4">
                <nav class="navbar navbar-expand-lg navbar-light bg-white rounded shadow">
                    <div class="container-fluid flex-lg-column align-items-stretch">
                        <h4 class="navbar-brand mt-2">Filters</h4>
                        <button class="navbar-toggler shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#filterDropdown" aria-controls="filterDropdown" aria-expanded="false" aria-label="Toggle navigation">
                            <span class="navbar-toggler-icon"></span>
                        </button>
                        <div class="collapse navbar-collapse flex-column mt-2 align-items-stretch" id="filterDropdown">
                            <div class="border bg-light p-2 rounded mb-3">
                                <h5 class="mb-3" style="font-size: 18px;">
                                    <span>Check Avalibility</span>
                                </h5>
                                <label for="" class="form-label" >Check in</label>
                                <input type="date" class="form-control shadow-none mb-2" id="checkin" value="<?php echo $checkin_default;?>" onchange="chk_avail_filter()">
                                <label for="" class="form-label" >Check out</label>
                                <input type="date" class="form-control shadow-none" id="checkout" value="<?php echo $checkout_default;?>" onchange="chk_avail_filter()">
                                <button id="chk_avail_btn" class="btn btn-sm text-secondary d-none mt-2 fw-bold" onclick="chk_avail_clear()">RESET</button>
                            </div>
                            
                            <div class="border bg-light p-2 rounded mb-3">
                                <h5 class="mb-3" style="font-size: 18px;">FACILITIES</h5>
                                <?php
                                    $facilities_q = selectAll('facilities');
                                    while($row = mysqli_fetch_assoc($facilities_q))
                                    {
                                        echo<<<facilities
                                            <div class="mb-2">
                                            <input type="checkbox" onclick="fetch_rooms()" name="facilities" value="$row[id]" class="form-check-input shadow-none me-1" id="$row[id]">
                                            <label class="form-check-label" for="$row[id]">$row[name]</label>
                                            </div>
                                        facilities;
                                    }
                                ?>
                                <button id="facilities_btn" class="btn btn-sm text-secondary d-none mt-2 fw-bold" onclick="facilities_clear()">RESET</button>
                            </div>
                            <div class="border bg-light p-2 rounded mb-3">
                                <h5 class="mb-3" style="font-size: 18px;">GUESTS</h5>
                                <div class="d-flex">
                                    <div class="me-3">
                                        <label class="form-label">Adults</label>
                                        <input type="number" value="<?php echo $adult_default;?>" class="form-control shadow-none">
                                    </div>
                                    <div>
                                        <label class="form-label">Children</label>
                                        <input type="number" value="<?php echo $children_default;?>" class="form-control shadow-none">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </nav>
            </div>

            <div class="col-lg-9 col-md-12 px-4" id="rooms-data">
                
            </div>

        </div>
    </div>

    <script>

        let rooms_data = document.getElementById('rooms-data');

        let checkin = document.getElementById('checkin');
        let checkout = document.getElementById('checkout');
        let chk_avail_btn = document.getElementById('chk_avail_btn');
        let facilities_btn = document.getElementById('facilities_btn');

        function fetch_rooms()
        {
            let chk_avail = JSON.stringify({
                checkin: checkin.value,
                checkout: checkout.value
            });

            let guests = JSON.stringify({
               // checkin: checkin.value,
               // checkout: checkout.value
            });

            let facilities_list = {"facilities":[]};
            let get_facilities = document.querySelectorAll('[name="facilities"]:checked');
            if(get_facilities.length>0)
            {
                get_facilities.forEach((facility)=>{
                    facilities_list.facilities.push(facility.value);
                });
                facilities_btn.classList.remove('d-none');
            }
            else{
                facilities_btn.classList.add('d-none');
            }
            facilities_list = JSON.stringify(facilities_list);
            

            let xhr = new XMLHttpRequest();
            xhr.open("GET", "ajax/rooms.php?fetch_rooms=1&chk_avail="+chk_avail+"&facilities_list="+facilities_list, true);

            xhr.onprogress = function(){
                rooms_data.innerHTML = `<div class="spinner-border text-info mb-3 d-block mx-auto " id="Loader" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>`;
            }

            xhr.onload = function(){
                rooms_data.innerHTML = this.responseText;
            }
            xhr.send();
        }

        function chk_avail_filter() {
            if(checkin.value!='' && checkout.value!=''){
                fetch_rooms();
                chk_avail_btn.classList.remove('d-none');
            }
        }

        function chk_avail_clear() {
            checkin.value='';
            checkout.value='';
            chk_avail_btn.classList.add('d-none');
            fetch_rooms();
        }
        
        function facilities_clear() {
            let get_facilities = document.querySelectorAll('[name="facilities"]:checked');
            get_facilities.forEach((facility)=>{
                facility.checked=false;
            });
            facilities_btn.classList.add('d-none');
            fetch_rooms();
        }

        window.onload = function(){
            fetch_rooms();
        }
        
</script>

    <!-- js script also included in footer-->
     <?php require('include/footer.php'); ?>

    <!--<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>-->

</body>
</html>

