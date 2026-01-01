<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <!--<meta http-equiv="X-UA-Compatible" content="IE=edge">-->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php require('include/links.php'); ?>
    <title><?php echo $settings_r['site_title']; ?> [BOOKINGS]</title>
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

    <?php require('include/header.php'); 
        if(!(isset($_SESSION['login']) && $_SESSION['login']==true)){
            redirect('index.php');
        }
    ?>

    <div class="container-fluid px-5">
        <div class="row">
            <div class="col-12 my-5 px-4">
                <h2 class="fw-bold">BOOKINGS</h2>
                <div>
                    <a href="index.php" class="text-secondary text-decoration-none"> HOME </a>
                    <span class="text-secondary"> > </span>
                    <a href="#" class="text-secondary text-decoration-none"> BOOKINGS </a>
                </div>
            </div>

            <?php
                $sql = "SELECT bd.*, bd.price AS bd_price, b.*
                    FROM booking_details bd
                    JOIN bookings b ON bd.booking_id = b.book_id
                    WHERE (b.user_id=?)
                    AND b.booking_status IN (?, ?)
                    ORDER BY b.datetime DESC";

                $res = select($sql, [
                    $_SESSION['uId'],
                    "booked",
                    "cancelled"
                ], 'iss');

                if(mysqli_num_rows($res) == 0){
                    echo "<div class='col-12 px-4'>
                            <h5 class='text-center fw-bold text-muted'>No bookings made yet.</h5>
                        </div>";
                }


                while($data = mysqli_fetch_assoc($res))
                {
                    // Sanitize
                    $booking_id = (int)$data['booking_id'];
                    $room_name = htmlspecialchars($data['room_name'], ENT_QUOTES, 'UTF-8');
                    $price = htmlspecialchars($data['price'], ENT_QUOTES, 'UTF-8');
                    $total = htmlspecialchars($data['total_pay'], ENT_QUOTES, 'UTF-8');
                    $checkin = htmlspecialchars($data['checkin'], ENT_QUOTES, 'UTF-8');
                    $checkout = htmlspecialchars($data['checkout'], ENT_QUOTES, 'UTF-8');

                    $date = date("d-m-Y",strtotime($data['datetime']));
                    $checkin = date("d-m-Y",strtotime($checkin));
                    $checkout = date("d-m-Y",strtotime($checkout));
                    $status_bg="";
                    $btn ="";
                    
                    if($data['booking_status']=='booked')
                    {
                        $status_bg = 'bg-success';
                        if($data['arrival']==1){
                            $btn="<a href='generate_pdf.php&gen_pdf&id=$data[booking_id]' class='btn btn-dark btn-sm shadow-none'>
                                    Download PDF
                                </a>";
                                if($data['rate_review']==0){
                                    $btn.=" <button type='button' onclick='review_room($data[booking_id],$data[room_id])' class='btn btn-dark btn-sm shadow-none' data-bs-toggle='modal' data-bs-target='#reviewModal'>
                                    Rate & Review
                                </button>";
                                }
                        }
                        else{
                            $btn="<a href='generate_pdf.php?gen_pdf=1&id=$data[booking_id]' class='btn btn-dark btn-sm shadow-none'>
                                    Download PDF
                                </a>
                                <button type='button' onclick='cancel_booking($data[booking_id])' class='btn btn-danger btn-sm shadow-none'>
                                    Cancel
                                </button>";
                        }
                    }
                    if($data['booking_status']=='cancelled')
                    {   
                        $status_bg = 'bg-danger';
                        $btn="<span class='badge rounded-pill bg-info text-dark'>For refund contact help desk directly</span><br>
                        <a href='generate_pdf.php?gen_pdf=1&id=$data[booking_id]' class='btn btn-dark btn-sm shadow-none mt-2'>
                            Download PDF
                        </a>";
                    }

                echo <<<BOOKINGS
                    <div class='col-md-4 px-4 mb-4'>
                        <div class='bg-white p-3 rounded shadow-sm'>
                            <h5 class='fw-bold'>{$room_name}</h5>
                            <p> ₹ {$data['bd_price']} per night</p>
                            <p>
                                <b>Check in: </b> $checkin <br>
                                <b>Check out: </b> $checkout
                            </p>
                            <p>
                                <b>Amount: </b> ₹ {$total} <br>
                                <b>Order ID: </b> {$data['order_id']} <br>
                                <b>Date: </b> {$date}
                            </p>
                            <p>
                                <span class='badge $status_bg'>{$data['booking_status']}</span>
                            </p>
                            <p>
                                $btn
                            </p>
                        </div>
                    </div>
                BOOKINGS;
                }

            ?>

        </div>
    </div>

    <!-- review rate Modal -->
    <div class="modal fade" id="reviewModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog">
                <div class="modal-content">
                    <form id="review-form">
                        <div class="modal-header">
                            <h5 class="modal-title d-flex align-items-center ">
                            <i class="bi bi-chat-square-heart-fill fs-3 me-2"></i> Rate & Review
                            </h5>
                            <button type="reset" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label">Rating</label>
                                <select name="rating" class="form-select shadow-none">
                                <option value="5">Excellent</option>
                                <option value="4">Good</option>
                                <option value="3">Ok</option>
                                <option value="2">Bad</option>
                                <option value="1">Poor</option>
                                </select>
                            </div>
                            <div class="mb-4">
                                <label class="form-label">Review</label>
                                <textarea rows="" class="form-control shadow-none" name="review" required></textarea>
                            </div>
                            <input type="hidden" name="booking_id">
                            <input type="hidden" name="room_id">
                            <!--<hr class="color-white"/>-->
                            <div class="text-end me-2">
                                <button type="submit" class="btn btn-dark btn-sm shadow-none h-font">
                                    SUBMIT
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
        </div>
    </div>

    <?php
        if(isset($_GET['cancel_status'])){
            showAlert('success','Cancellation Successful!');
        }
        else if(isset($_GET['review_status'])){
            showAlert('success', 'Thank you for rating & review!');
        }
    ?>

    <!-- js script also included in footer -->
    <?php require('include/footer.php'); ?>
    <!--<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>-->
    
    <script>
        function cancel_booking(id)
        {
            if(confirm('Are you sure to cancel the booking?'))
            {
                let xhr = new XMLHttpRequest();
                xhr.open("POST", "ajax/cancel_bookings.php", true);
                xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

                xhr.onload = function(){
                    if(this.responseText == 1){
                        window.location.href = "bookings.php?cancel_status=true";
                    } else {
                        showAlert('error','Cancellation Failed!');
                    }
                };

                xhr.send('cancel_booking&id=' + id);
            }
        }

        let review_form = document.getElementById('review-form');

        function review_room(bid,rid) {
            review_form.elements['booking_id'].value = bid;
            review_form.elements['room_id'].value = rid;
        }

        review_form.addEventListener('submit', function(e){
            e.preventDefault();

            let data = new FormData();
            data.append('review_form', '');
            data.append('rating', review_form.elements['rating'].value);
            data.append('review', review_form.elements['review'].value);
            data.append('booking_id', review_form.elements['booking_id'].value);
            data.append('room_id', review_form.elements['room_id'].value);

            let xhr = new XMLHttpRequest();
            xhr.open("POST", "ajax/review_room.php", true);

            xhr.onload = function(){
                if(this.responseText == 1){
                    window.location.href = 'bookings.php?review_status=true';
                }
                else{
                    var myModal = document.getElementById('reviewModal');
                    var modal = bootstrap.Modal.getInstance(myModal);
                    modal.hide();
                    showAlert('error', "Rating & Review Failed!");
                }
            };

            xhr.send(data);
        });

</script>



</body>

</html>
