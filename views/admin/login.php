<?php
$ASSETS_URL = '/scm/public/'; 
?>

<!DOCTYPE html>
<html lang="en">
    <head> <!--chứa thông tin về trang web (không hiển thị trực tiếp)-->
    <meta charset="UTF-8">
    <title>Admin Login</title>
    <link rel="stylesheet" href="<?php echo $ASSETS_URL ?>css/TT.css">
    </head>
    <body> 
        <div class= "container"> 
            <div class = "form-box"> 
                 <!-- Ảnh logo hoặc hình tự chọn -->
                 <img src="<?php echo $ASSETS_URL ?>img/logo1.jpg" alt="Logo" class="logo">
                
                <h2>Login</h2> <!--Tiêu đề của form đăng nhập-->

                <form action="/scm/public/index.php?page=login"method="post"> <!--form gửi dữ liệu đăng nhập đến Store.html bằng phương thức POST-->
                    <div class=" input-group">
                        <label for="admin_name">Username:</label>
                        <input type="text" id="admin_name" name="admin_name" required> <!-- Tên người dùng -->
                    </div>
                    <div class="input-group">
                        <label for="password">Password:</label>
                        <input type="password" id="password" name="password" required> <!-- Mật khẩu -->
                    </div>
                    <button type="submit" class="btn">Login</button> <!-- Nút đăng nhập -->

                    <p id="login-error-message" style="color: red; text-align: center; margin-top: 10px;">
                        <?php 
                        // Biến $msg này được truyền từ AdminController::login()
                        if (isset($msg) && !empty($msg)) {
                            echo htmlspecialchars($msg);
                        }
                        ?>
                    </p>

                    <div class="remember-me">
                        <label for="remember-me">
                        <input type="checkbox" id="remember-me" name="remember-me"> Remember Me
                        </label>
                    </div>
                </form>
            </div>
        </div>
    <!-- <script>
    // Chạy script sau khi toàn bộ trang đã tải xong
    window.onload = function() {
        // Lấy các tham số từ URL (phần đằng sau dấu ?)
        const urlParams = new URLSearchParams(window.location.search);

        // Lấy giá trị của tham số 'error'
        const error = urlParams.get('error');

        // Tìm đến thẻ <p> mà chúng ta đã tạo
        const errorMessageElement = document.getElementById('login-error-message');

        // Nếu có tham số 'error' tồn tại
        if (error) {
            if (error === 'wrong_password') {
                errorMessageElement.textContent = 'Sai mật khẩu, vui lòng thử lại.';
            } else if (error === 'user_not_found') {
                errorMessageElement.textContent = 'Tài khoản không tồn tại.';
            }
        }
    };
    </script> -->
    
    </body>

</html>