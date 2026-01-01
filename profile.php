<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <!--<meta http-equiv="X-UA-Compatible" content="IE=edge">-->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php require('include/links.php'); ?>
    <title><?php echo $settings_r['site_title']; ?> [PROFILE]</title>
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

    <?php 
    require('include/header.php'); 
        
    if(!(isset($_SESSION['login']) && $_SESSION['login']==true)){
        redirect('index.php');
    }

    $u_exist = select("SELECT * FROM `user_cred` WHERE `id`=? LIMIT 1",[$_SESSION['uId']],'s');
    if(mysqli_num_rows($u_exist)==0){
        redirect('index.php');
    }
    $u_fetch = mysqli_fetch_assoc($u_exist);

    ?>

    <div class="container-fluid px-5">
        <div class="row">
            <div class="col-12 my-5 px-4">
                <h2 class="fw-bold">PROFILE</h2>
                <div>
                    <a href="index.php" class="text-secondary text-decoration-none"> HOME </a>
                    <span class="text-secondary"> > </span>
                    <a href="#" class="text-secondary text-decoration-none"> PROFILE </a>
                </div>
            </div>
            <div class="col-12 mb-5 px-5">
                <div class="bg-white p-3 p-md-4 rounded shadow-sm">
                    <form id="info-form">
                        <h5 class="mb-3 fw-bold">Basic Information</h5>
                        <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Name</label>
                                    <input name="name" type="text" class="form-control" value="<?php echo $u_fetch['name'];?>" required>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Phone Number</label>
                                    <input name="phonenum" type="number" class="form-control" value="<?php echo $u_fetch['phonenum'];?>" required>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Date of Birth</label>
                                    <input name="dob" type="date" class="form-control" value="<?php echo $u_fetch['dob'];?>" required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Pincode</label>
                                    <input name="pincode" type="number" class="form-control" value="<?php echo $u_fetch['pincode'];?>"  required>
                                </div>
                                <div class="col-md-8 mb-3">
                                    <label class="form-label">Address</label>
                                    <textarea name="address" class="form-control" id="" rows="1" required><?php echo $u_fetch['address'];?></textarea>
                                </div>
                            </div>
                            <button type="submit" class="btn text-white custom-bg shadow-none">Save Changes</button>
                        </div>
                        
                    </form>
                </div>
            </div>
            <div class="row mb-5 px-4">
                <!-- Profile Picture Form  -->
                <div class="col-md-4">
                    <div class="bg-white p-3 p-md-4 rounded shadow-sm">
                        <form id="profile-form">
                            <h5 class="mb-3 fw-bold">Profile Picture</h5>
                            <img src="<?php echo USERS_IMAGE_PATH.$u_fetch['profile'] ;?>" alt="Profile Picture" style="max-width: 100%; height: auto; display: block; object-fit: contain;">

                            <label class="form-label mt-3 fw-bold">New Picture</label>
                            <input name="profile" type="file" accept=".jpg, .jpeg, .png, .webp" class="form-control">
                            <button type="submit" class="btn text-white custom-bg shadow-none mt-3">Save Changes</button>                       
                        </form>
                    </div>
                </div>

                <!-- Password Change Form (col-md-8) -->
                <div class="col-md-8">
                    <div class="bg-white p-3 p-md-4 rounded shadow-sm">
                        <form id="password-form">
                            <h5 class="mb-3 fw-bold">Change Password</h5>
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Current Password</label>
                                    <input name="current_pass" type="password" class="form-control" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">New Password</label>
                                    <input name="new_pass" type="password" class="form-control" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Confirm New Password</label>
                                    <input name="confirm_pass" type="password" class="form-control" required>
                                </div>
                            </div>

                            <button type="submit" class="btn text-white custom-bg shadow-none">Change Password</button>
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
        let info_form = document.getElementById('info-form');
        info_form.addEventListener('submit', function(e){
            e.preventDefault();
            let data = new FormData();
            data.append('info_form','');
            data.append('name', info_form.elements['name'].value);
            data.append('phonenum', info_form.elements['phonenum'].value);
            data.append('address', info_form.elements['address'].value);
            data.append('pincode', info_form.elements['pincode'].value);
            data.append('dob', info_form.elements['dob'].value);

            let xhr = new XMLHttpRequest();
                xhr.open("POST", "ajax/profile.php", true);

                xhr.onload = function(){
                    if (this.responseText === 'phone_already'){
                        showAlert('error', "Phone number already registered!");
                    }
                    else if (this.responseText.trim() === '0'){
                        showAlert('error', "No changes made!");
                    }
                    else {
                        showAlert('success','Changes Saved!');
                        setTimeout(() => {
                            location.reload();
                        }, 1500); // 1.5 seconds delay so user can see success message
                    }
                };

                xhr.send(data);
        });

        let profile_form = document.getElementById('profile-form');
        profile_form.addEventListener('submit', function(e){
            e.preventDefault();

            let fileInput = profile_form.elements['profile'];
            if (fileInput.files.length === 0) {
                showAlert('error', "No image selected!");
                return;
            }

            let data = new FormData();
            data.append('profile_form','');
            data.append('profile', fileInput.files[0]);

            let xhr = new XMLHttpRequest();
                xhr.open("POST", "ajax/profile.php", true);

                xhr.onload = function(){
                    if (this.responseText === 'inv_img')
                        showAlert('error', "Only JPG, WEBP & PNG images allowed!");
                    else if (this.responseText === 'upd_failed')
                        showAlert('error', "Image upload failed!");
                    else if (this.responseText.trim() === '0'){
                        showAlert('error', "Updation failed!");
                    }
                    else {
                        showAlert('success','Changes Saved!');
                        setTimeout(() => {
                            location.reload();
                        }, 1500); // 1.5 seconds delay so user can see success message
                    }
                };

                xhr.send(data);
        });

       /* let password_form = document.getElementById('password-form');
        password_form.addEventListener('submit', function(e){
            e.preventDefault();

            let data = new FormData();
            data.append('password_form', '');
            data.append('current_pass', password_form.elements['current_pass'].value);
            data.append('new_pass', password_form.elements['new_pass'].value);
            data.append('confirm_pass', password_form.elements['confirm_pass'].value);

            let xhr = new XMLHttpRequest();
            xhr.open("POST", "ajax/profile.php", true);

            xhr.onload = function(){
                if (this.responseText === 'mismatch') {
                    showAlert('error', "New passwords do not match!");
                }
                else if (this.responseText === 'wrong_current') {
                    showAlert('error', "Current password is incorrect!");
                }
                else if (this.responseText.trim() === '1') {
                    showAlert('success', "Password changed successfully!");
                    password_form.reset();
                }
                else {
                    showAlert('error', "Something went wrong!");
                }
            };

            xhr.send(data);
        });*/
        // Password Form
        document.getElementById('password-form').addEventListener('submit', function(e){
            e.preventDefault();

            let currentPass = this.elements['current_pass'].value.trim();
            let newPass = this.elements['new_pass'].value.trim();
            let confirmPass = this.elements['confirm_pass'].value.trim();

            const passwordRegex = /^(?=.*[A-Za-z])(?=.*\d)(?=.*[@_])[A-Za-z\d@_]{8,}$/;

            if (!passwordRegex.test(newPass)) {
                showAlert('error', "Password must be at least 8 characters and include a letter, number, and @ or _");
                return;
            }

            if (newPass !== confirmPass) {
                showAlert('error', "New passwords do not match!");
                return;
            }

            let data = new FormData();
            data.append('password_form', '');
            data.append('current_pass', currentPass);
            data.append('new_pass', newPass);
            data.append('confirm_pass', confirmPass);

            let xhr = new XMLHttpRequest();
            xhr.open("POST", "ajax/profile.php", true);

            xhr.onload = function(){
                if (this.responseText === 'mismatch') {
                    showAlert('error', "New passwords do not match!");
                }
                else if (this.responseText === 'wrong_current') {
                    showAlert('error', "Current password is incorrect!");
                }
                else if (this.responseText.trim() === '1') {
                    showAlert('success', "Password changed successfully!");
                    document.getElementById('password-form').reset();
                }
                else {
                    showAlert('error', "Something went wrong!");
                }
            };

            xhr.send(data);
        });


    </script>



</body>

</html>
