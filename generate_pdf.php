<?php 
    require('admin/include/essentials.php') ;
    require('admin/include/db_config.php') ;
    require('admin/include/mpdf/vendor/autoload.php') ;
    session_start();  // Move session_start to top so $_SESSION works below

    if(!(isset($_SESSION['login']) && $_SESSION['login']==true)){
        redirect('index.php');
    }

    if(isset($_GET['gen_pdf']) && isset($_GET['id'])){
        $frm_data = filteration($_GET);
        $book_id = (int)$frm_data['id'];

        $sql = "SELECT bd.*, bd.price AS bd_price, b.*
        FROM booking_details bd
        JOIN bookings b ON bd.booking_id = b.book_id
        WHERE  b.booking_status IN ('booked', 'cancelled')
          AND b.book_id = $book_id";

        $res = mysqli_query($con,$sql);

        $total_rows = mysqli_num_rows($res);

        if($total_rows==0){
            header('location: index.php');
            exit;
        }

        $row = mysqli_fetch_assoc($res);

        $checkin = htmlspecialchars($row['checkin'], ENT_QUOTES, 'UTF-8');
        $checkout = htmlspecialchars($row['checkout'], ENT_QUOTES, 'UTF-8');

        $date = date("h:ia | d-m-Y",strtotime($row['datetime']));
        $checkin = date("d-m-Y",strtotime($checkin));
        $checkout = date("d-m-Y",strtotime($checkout));

       /* $table_data = "
        <h2>BOOKING RECEIPT</h2>
        <table>
        <tr>
            <td>Order ID: $row[order_id]</td>
            <td>Booking Date: $date</td>
        </tr>
        <tr>
            <td colspan='2'>Status: $row[booking_status]</td>
        </tr>
        <tr>
            <td>Name: $row[user_name]</td>
            <td>Phone Number: $row[phoneno]</td>
        </tr>
        <tr>
            <td colspan='2'>Address: $row[address]</td>
        </tr>
        <tr>
            <td>Room: $row[room_name]</td>
            <td>Check-in: $checkin</td>
        </tr>
        <tr>
            <td>Cost: ₹ $row[price]</td>
            <td>Total Pay: ₹ $row[total_pay]</td>
        </tr>
        </table>
        ";*/

        $table_data = "
        <style>
            .invoice-box {
                max-width: 800px;
                margin: auto;
                padding: 30px;
                border: 1px solid #eee;
                font-size: 16px;
                line-height: 24px;
                font-family: 'Helvetica Neue', 'Helvetica', Helvetica, Arial, sans-serif;
                color: #555;
            }

            .invoice-box h2 {
                text-align: center;
                margin-bottom: 30px;
            }

            .invoice-box table {
                width: 100%;
                line-height: inherit;
                text-align: left;
                border-collapse: collapse;
            }

            .invoice-box table td {
                padding: 8px;
                vertical-align: top;
            }

            .invoice-box table tr.top td {
                padding-bottom: 20px;
            }

            .invoice-box table tr.information td {
                padding-bottom: 10px;
            }

            .invoice-box table tr.heading td {
                background: #eee;
                border-bottom: 1px solid #ddd;
                font-weight: bold;
            }

            .invoice-box table tr.total td {
                border-top: 2px solid #eee;
                font-weight: bold;
            }

            .invoice-box td[colspan='2'] {
                padding-top: 10px;
            }
        </style>

        <div class='invoice-box'>
            <h2>BOOKING RECEIPT</h2>
            <table>
                <tr class='top'>
                    <td>Order ID: $row[order_id]</td>
                    <td>Booking Date: $date</td>
                </tr>

                <tr>
                    <td colspan='2'>Status: <strong>$row[booking_status]</strong></td>
                </tr>

                <tr class='information'>
                    <td>Name: $row[user_name]</td>
                    <td>Phone: $row[phoneno]</td>
                </tr>

                <tr class='information'>
                    <td colspan='2'>Address: $row[address]</td>
                </tr>

                <tr class='heading'>
                    <td>Room</td>
                    <td>Room No.</td>
                </tr>
                <tr>
                    <td>$row[room_name]</td>
                    <td>$row[room_no]</td>
                </tr>

                <tr class='heading'>
                    <td>Check-in</td>
                    <td>Check-out</td>
                </tr>
                <tr>
                    <td>$checkin</td>
                    <td>$checkout</td>
                </tr>

                <tr class='heading'>
                    <td>Cost per night</td>
                    <td>Total Paid</td>
                </tr>
                <tr class='total'>
                    <td>₹ $row[bd_price]</td>
                    <td>₹ $row[total_pay]</td>
                </tr>
            </table>
        </div>
        ";
        // Create an instance of the class:
        $mpdf = new \Mpdf\Mpdf();

        // Write some HTML code:
        $mpdf->WriteHTML($table_data);

        // Output a PDF file directly to the browser
        $mpdf->Output($row['order_id'].'.pdf','D');

    }
    else{
        header('location: index.php');
    }


?>