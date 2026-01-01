<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <!--<meta http-equiv="X-UA-Compatible" content="IE=edge">-->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php require('include/links.php'); ?>
    <title><?php echo $settings_r['site_title']; ?> [CONFIRM BOOKINGS]</title>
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
ini_set('display_errors', 1);
error_reporting(E_ALL);
         /*
            check roomid from url present or not
            shutdon active or not    
            check if user login or not
        */
        if (!isset($_GET['id']) || $settings_r['shutdown']=='true') {
            redirect('rooms.php');
        }
        else if(!(isset($_SESSION['login']) && $_SESSION['login']==true)){
            redirect('rooms.php');
        }

        // filter and get room data

        $data = filteration($_GET);
        $room_res = select("SELECT * FROM `rooms` WHERE `id`=? AND `status`=? AND `removed`=?", [$data['id'], 1, 0], 'iii');

        if (mysqli_num_rows($room_res) == 0) {
            redirect('rooms.php');
        }

        $room_data = mysqli_fetch_assoc($room_res);

        $_SESSION['room'] = [
            "id" => $room_data['id'],
            "name" => $room_data['name'],
            "price" => $room_data['price'],
            "payment" => null,
            "available" => false,
        ];

        $user_res = select("SELECT * FROM `user_cred` WHERE `id`=? LIMIT 1",[$_SESSION['uId']],"i");
        $user_data = mysqli_fetch_assoc($user_res);
    ?>

    <div class="container-fluid">
        <div class="row">
            <div class="col-12 my-5 mb-4 px-4">
                <h2 class="fw-bold">Confirm Booking</h2>
                <div>
                    <a href="index.php" class="text-secondary text-decoration-none"> HOME </a>
                    <span class="text-secondary"> > </span>
                    <a href="rooms.php" class="text-secondary text-decoration-none"> ROOMS </a>
                    <span class="text-secondary"> > </span>
                    <a href="#" class="text-secondary text-decoration-none"> Confirm </a>
                </div>
            </div>

            <div class="col-lg-7 col-md-12 px-4 rounded">
                <?php
                
                     //get image thumbnail
                    $room_thumb = ROOMS_IMAGE_PATH."thumbnail.jpg";
                    $thumb_q = mysqli_query($con,"SELECT * FROM `room_images` 
                    WHERE `room_id`='$room_data[id]' AND `thumb`='1'");
                    if(mysqli_num_rows($thumb_q)>0){
                        $thumb_res = mysqli_fetch_assoc($thumb_q);
                        $room_thumb = ROOMS_IMAGE_PATH.$thumb_res['image'];
                    }

                    echo<<<DATA
                        <div class="">
                            <img src="$room_thumb" class="img-fluid rounded mb-3" alt="...">
                            <h5>$room_data[name]</h5>
                            <h6 class="mb-4"> ₹ $room_data[price] per night</h6>
                        </div>
                    DATA;
                ?>
            </div>

            <div class="col-lg-5 col-md-12 px-4">
                <div class="card mb-4 border-0 shadow-sm rounded-3 p-1">
                    <div class="card-body">
                        <?php
                            if (isset($_SESSION['booking_error'])) {
                                echo '<div class="alert alert-danger">' . $_SESSION['booking_error'] . '</div>';
                                unset($_SESSION['booking_error']); // clear it after showing
                            }
                        ?>

                        <form action="book_room.php" method="POST" id="booking_form">
                            <h6 class="mb-3">BOOKING DETAILS</h6>
                            <div class="row">
                                <div class="col-md-6 mb-1">
                                    <label class="form-label">Name</label>
                                    <input name="name" type="text" value="<?php echo $user_data['name']; ?>" class="form-control shadow-none" required>
                                </div>
                                <div class="col-md-6 mb-1">
                                    <label class="form-label">Phone Number</label>
                                    <input name="phonenum" type="number" value="<?php echo $user_data['phonenum']; ?>" class="form-control shadow-none" required>
                                </div>
                                <div class="col-md-12 mb-2">
                                    <label class="form-label">Address</label>
                                    <textarea name="address" class="form-control" rows="2" required><?php echo $user_data['address']; ?></textarea>
                                </div>
                                <div class="col-md-6 mb-4">
                                    <label class="form-label">Check-in</label>
                                    <input name="checkin" id="checkin" onchange="check_availability()" type="date" class="form-control shadow-none" required>
                                </div>
                                <div class="col-md-6 mb-4">
                                    <label class="form-label">Check-out</label>
                                    <input name="checkout" id="checkout" onchange="check_availability()" type="date" class="form-control shadow-none" required>
                                </div>
                                <div class="col-12">
                                    <div class="spinner-border text-info mb-3 d-none" id="info_loader" role="status">
                                        <span class="visually-hidden">Loading...</span>
                                    </div>
                                    <h6 class="mb-3 text-danger" id="pay_info">Please enter check in and check out dates!</h6>
                                    <button name="pay_now" class="btn w-100 text-white custom-bg shadow-none mb-1" disabled>Pay Now</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- js script also included in footer -->
    <?php require('include/footer.php'); ?>
    <!--<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>-->

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const today = new Date().toISOString().split('T')[0];

            const checkin = document.getElementById('checkin');
            const checkout = document.getElementById('checkout');

            checkin.setAttribute('min', today);
            checkout.setAttribute('min', today);

            checkin.addEventListener('change', function () {
                if (checkin.value) {
                    const checkinDate = new Date(checkin.value);
                    checkinDate.setDate(checkinDate.getDate() + 1);
                    const minCheckout = checkinDate.toISOString().split('T')[0];
                    checkout.setAttribute('min', minCheckout);

                    if (checkout.value && checkout.value < minCheckout) {
                        checkout.value = '';
                    }

                    if (checkout.value) {
                        check_availability();
                    }
                }
            });

            checkout.addEventListener('change', function () {
                if (checkin.value && checkout.value) {
                    check_availability();
                }
            });
        });

        let booking_form = document.getElementById('booking_form');
        let info_loader = document.getElementById('info_loader');
        let pay_info = document.getElementById('pay_info');
        let pay_btn = booking_form.elements['pay_now'];

        function check_availability() {
            let checkin_val = booking_form.elements['checkin'].value;
            let checkout_val = booking_form.elements['checkout'].value;

            pay_btn.setAttribute('disabled', true);
            pay_info.classList.replace('text-success', 'text-danger');
            pay_info.innerText = '';
            pay_info.classList.remove('d-none');
            info_loader.classList.remove('d-none');

            if (checkin_val !== '' && checkout_val !== '') {
                let data = new FormData();
                data.append('check_availability', '');
                data.append('check_in', checkin_val);
                data.append('check_out', checkout_val);

                // Delay AJAX to allow loader to appear
                setTimeout(() => {
                    let xhr = new XMLHttpRequest();
                    xhr.open("POST", "ajax/confirm_booking.php", true);

                    xhr.onload = function () {
                        info_loader.classList.add('d-none');

                        let res = JSON.parse(this.responseText);
                        console.log(res); // View the actual JSON returned
                        if (res.status === 'check_in_out_equal') {
                            pay_info.innerText = 'You cannot check-out on the same day.';
                        } else if (res.status === 'check_in_past') {
                            pay_info.innerText = 'Check-in date cannot be in the past.';
                        } else if (res.status === 'check_out_before') {
                            pay_info.innerText = 'Check-out must be after check-in.';
                        } else if (res.status === 'available') {
                            pay_info.classList.replace('text-danger', 'text-success');
                            pay_info.innerHTML = `Number of days: ${res.days}<br>Total Amount: ₹${res.total}`;
                            pay_btn.removeAttribute('disabled');
                        } else if (res.status === 'unavailable') {
                            pay_info.innerText = 'Room unavailable for selected dates.';
                        } else {
                            pay_info.innerText = 'Unexpected response. Please try again.';
                        }
                    };

                    xhr.send(data);
                }, 150); // Delay lets the spinner show
            } else {
                info_loader.classList.add('d-none');
                pay_info.innerText = 'Please enter check-in and check-out dates!';
            }
        }
    </script>
    <script>
    document.addEventListener("DOMContentLoaded", function () {
        const form = document.getElementById("booking_form");

        form.addEventListener("submit", function (e) {
            e.preventDefault(); // Prevent normal form submission
            confirmBooking();
        });
    });

    function confirmBooking() {
        const form = document.getElementById("booking_form");
        const formData = new FormData(form);
        let msgBox = document.getElementById("bookingMsg");

        // If message box doesn't exist, create and insert it
        if (!msgBox) {
            msgBox = document.createElement("div");
            msgBox.id = "bookingMsg";
            msgBox.className = "alert d-none mt-3";
            form.appendChild(msgBox);
        }

        const xhr = new XMLHttpRequest();
        xhr.open("POST", "book_room.php", true);

        xhr.onload = function () {
            let response;
            try {
                response = JSON.parse(this.responseText);
            } catch (e) {
                msgBox.className = "alert alert-danger mt-3";
                msgBox.innerText = "Unexpected error. Please try again.";
                msgBox.classList.remove("d-none");
                return;
            }

            if (response.status === "success") {
                window.location.href = response.redirect;
            } else if (response.status === "room_unavailable") {
                msgBox.className = "alert alert-warning mt-3";
                msgBox.innerText = "Room unavailable now. Please try again later.";
                msgBox.classList.remove("d-none");
            } else if (response.status === "room_not_found") {
                msgBox.className = "alert alert-danger mt-3";
                msgBox.innerText = "Room not found or has been removed.";
                msgBox.classList.remove("d-none");
            } else {
                msgBox.className = "alert alert-danger mt-3";
                msgBox.innerText = "Something went wrong. Please try again.";
                msgBox.classList.remove("d-none");
            }
        };

        xhr.send(formData);
    }
    </script>
</body>
</html>
