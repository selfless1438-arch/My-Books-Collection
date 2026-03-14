<?php
include 'db.php';
session_start();
if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true) {
    header("location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | MyBooks</title>
    <link rel="stylesheet" href="login.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>
    <main>
        <div class="img-section">
            <img src="images/image_bg.jpg" alt="la">
        </div>
        <div class="card">
            <div class="card-cont">
                <div class="title">
                    <svg xmlns="http://www.w3.org/2000/svg" height="60px" viewBox="0 -960 960 960" width="60px"
                        fill="#1f1f1f">
                        <path
                            d="M280-400q-33 0-56.5-23.5T200-480q0-33 23.5-56.5T280-560q33 0 56.5 23.5T360-480q0 33-23.5 56.5T280-400Zm0 160q-100 0-170-70T40-480q0-100 70-170t170-70q67 0 121.5 33t86.5 87h335q8 0 15.5 3t13.5 9l80 80q6 6 8.5 13t2.5 15q0 8-2.5 15t-8.5 13L805-325q-5 5-12 8t-14 4q-7 1-14-1t-13-7l-52-39-57 43q-5 4-11 6t-12 2q-6 0-12.5-2t-11.5-6l-61-43h-47q-32 54-86.5 87T280-240Zm0-80q56 0 98.5-34t56.5-86h125l58 41v.5-.5l82-61 71 55 75-75h-.5.5l-40-40v-.5.5H435q-14-52-56.5-86T280-640q-66 0-113 47t-47 113q0 66 47 113t113 47Z" />
                    </svg>
                </div>
                <form action="" method="POST">
                    <div class="input-cont">
                        <label for="email">Email Address</label>
                        <input type="email" name="email" id="email" required>
                    </div>
                    <div class="input-cont">
                        <label for="password">Password</label>
                        <div class="password-cont">
                            <input type="password" name="password" id="password" required>
                            <i class="bi bi-eye" id="showPassIcon"><a href=""></a></i>
                        </div>
                    </div>
                    <p>
                        <a href="">Forget Password</a>
                    </p>
                    <div class="buttons">
                        <button type="button" disabled id="submitBtn">Login</button>
                    </div>
                </form>
            </div>
        </div>
    </main>
    <script>
        const passInput = document.querySelector("#password");
        const showPassIcon = document.querySelector("#showPassIcon");
        showPassIcon.addEventListener("click", () => {
            if (showPassIcon.classList.contains("bi-eye")) {
                showPassIcon.classList.replace("bi-eye", "bi-eye-slash");
                passInput.setAttribute("type", "text");
            } else {
                showPassIcon.classList.replace("bi-eye-slash", "bi-eye")
                passInput.setAttribute("type", "password");
            }
        });
        const submitBtn = $("#submitBtn");
        function checkInputs() {
            if ($("#email").val().trim() === "" || $("#password").val().trim() === "") {
                submitBtn.prop("disabled", true);
                submitBtn.css("background-color", "#fdb525");
            } else {
                submitBtn.prop("disabled", false);
                submitBtn.css("background-color", "#F6A300");
            }
        }

        // Run once when page loads
        checkInputs();

        // Run whenever user types
        $("#email, #password").on("input", checkInputs);

        // Login procedure
        function verifyAcount() {
            const data = {
                email: $("#email").val(),
                password: $("#password").val(),
            };
            $.ajax({
                url: 'check_login.php',
                type: 'POST',
                data: data,
                dataType: 'json',
                success: function (response) {
                    if (response.success) {
                        Swal.fire({
                            title: 'Verified',
                            text: 'Account Verified',
                            icon: 'success',
                            showConfirmButton: false,
                            timer: 2000,
                            timerProgressBar: true
                        }).then(() => {
                            window.location = "index.php";
                        });
                    } else {
                        Swal.fire({
                            title: 'Error',
                            text: 'Account Not Founded',
                            icon: 'error',
                            confirmButtonText: 'Try Again'
                        }).then(() => {
                            location.reload();
                        });
                    }
                }
            });

        }
        submitBtn.on("click", () => {
            verifyAcount();
        });

    </script>
</body>

</html>