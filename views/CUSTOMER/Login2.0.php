<?php
$ASSETS_URL = '/scm/public/'; 
?>
<!DOCTYPE html>
<html lang="en">
    <head> <!--chứa thông tin về trang web (không hiển thị trực tiếp)-->
    <meta charset="UTF-8">
    <title>Login Page</title>
    <link rel="stylesheet" href="<?php echo $ASSETS_URL ?>STYLES/TT.css">
    </head>
    <body> 
        <div class= "container"> <!-- tạo một khung chứa nội dung trang web -->
            <div class = "form-box"> <!--hộp (box) chứa form đăng nhập.-->
                 <!-- Ảnh logo hoặc hình tự chọn -->
                <img src="<?php echo $ASSETS_URL ?>img/customer.png" alt="Logo" class="logo"><!--alt="Logo là văn bản thay thế nếu ảnh không hiển thị.-->
                
                <h2>Login</h2> <!--Tiêu đề của form đăng nhập-->

                <form action="/scm/views/CUSTOMER/index.php?page=login"method="post"> <!--form gửi dữ liệu đăng nhập đến Store.html bằng phương thức POST-->
                    <div class=" input-group">
                        <label for="username">Username:</label>
                        <input type="text" id="username" name="username" required> <!-- Tên người dùng -->
                    </div>
                    <div class="input-group">
                        <label for="password">Password:</label>
                        <input type="password" id="password" name="password" required> <!-- Mật khẩu -->
                    </div>
                    <button type="submit" class="btn">Login</button> <!-- Nút đăng nhập -->

                    <p id="login-error-message" style="color: red; text-align: center; margin-top: 10px;">

                        <?php 
                        // In thông báo lỗi (nếu có) do controller truyền sang
                        if (isset($msg_error) && !empty($msg_error)) {
                            echo htmlspecialchars($msg_error);
                        }
                        ?>

                    </p>

                    <div class="remember-me">
                        <label for="remember-me">
                        <input type="checkbox" id="remember-me" name="remember-me"> Remember Me
                        </label>
                    </div>

                    <p class="register-link">Don't have an account? <a href="Register2.0.php">Register here</a>
                    </p> <!-- Liên kết đến trang đăng ký -->
                </form>
            </div>
        </div>
    <script>
    // Chạy script sau khi toàn bộ trang đã tải xong
    window.onload = function() {
        // Lấy các tham số từ URL (phần đằng sau dấu ?)
        const urlParams = new URLSearchParams(window.location.search);

        // Lấy giá trị của tham số 'success' (từ trang đăng ký)
        const success = urlParams.get('success');
        
        // Lấy giá trị của tham số 'error' (từ URL, nếu có)
        const error = urlParams.get('error');

        // Tìm đến thẻ <p> mà chúng ta đã tạo
        // (LƯU Ý: Bạn có 2 thẻ <p> với cùng ID, tôi sẽ sửa ở dưới)
        const errorMessageElement = document.getElementById('login-error-message');

        // Lấy nội dung lỗi do PHP đã in ra (nếu có)
        const phpError = errorMessageElement.textContent.trim();

        // ƯU TIÊN 1: Nếu PHP đã in lỗi, không làm gì thêm.
        if (phpError) {
            return; 
        }

        // ƯU TIÊN 2: Nếu có ?success=1 (và không có lỗi PHP)
        if (success === '1') {s
            errorMessageElement.style.color = 'green';
            errorMessageElement.textContent = 'Đăng ký thành công! Vui lòng đăng nhập.';
        } 
        // ƯU TIÊN 3: Nếu có ?error=... (và không có lỗi PHP)
        else if (error) {
            if (error === 'wrong_password') {
                errorMessageElement.textContent = 'Sai mật khẩu, vui lòng thử lại.';
            } else if (error === 'user_not_found') {
                errorMessageElement.textContent = 'Tài khoản không tồn tại.';
            }
        }
    };
    </script>
    
    </body>

</html>