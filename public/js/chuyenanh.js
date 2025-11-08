    document.addEventListener('DOMContentLoaded', function() {
    // 1. Lấy các phần tử (element) cần dùng
    const slider = document.querySelector('.carousel-slider');
    const slides = document.querySelectorAll('.carousel-slide');
    const prevBtn = document.querySelector('.btn-prev');
    const nextBtn = document.querySelector('.btn-next');
        
    const dotsContainer = document.querySelector('.carousel-dots');

    // 2. Biến để theo dõi slide hiện tại
    let currentIndex = 0;
    const slideCount = slides.length;

    // 3. Tạo các dấu chấm (dots)
    for (let i = 0; i < slideCount; i++) {
        const dot = document.createElement('span');
        dot.classList.add('dot');
            
        // Thêm sự kiện click cho từng dot
        dot.addEventListener('click', () => {
            goToSlide(i);
        });
            
            dotsContainer.appendChild(dot);
        }

        // Lấy danh sách các dot vừa tạo
        const dots = document.querySelectorAll('.dot');

        // 4. Hàm chính: Cập nhật giao diện carousel
        function updateCarousel() {
            // * Đây là phép thuật chính *
            // Di chuyển toàn bộ 'slider' sang trái/phải
            // Ví dụ: slide 1 (index 0) -> 0%
            //       slide 2 (index 1) -> -100%
            //       slide 3 (index 2) -> -200%
            slider.style.transform = `translateX(-${currentIndex * 100}%)`;

            // Cập nhật trạng thái 'active' cho dot
            dots.forEach((dot, index) => {
                if (index === currentIndex) {
                    dot.classList.add('active');
                } else {
                    dot.classList.remove('active');
                }
            });
        }

        // 5. Hàm để đi tới 1 slide cụ thể (dùng cho dots)
        function goToSlide(index) {
            currentIndex = index;
            updateCarousel();
        }

        // 6. Gán sự kiện click cho nút Next (Tiếp theo)
        nextBtn.addEventListener('click', () => {
            currentIndex = (currentIndex + 1) % slideCount;
            // Dùng % (modulo) để tự động quay về 0 khi đến cuối
            // 0 -> 1 -> 2 -> (3 % 3 = 0) -> 1 ...
            updateCarousel();
        });

        // 7. Gán sự kiện click cho nút Prev (Trước)
        prevBtn.addEventListener('click', () => {
            currentIndex = (currentIndex - 1 + slideCount) % slideCount;
            // 0 -> (0 - 1 + 3 = 2) -> 1 -> 0 ...
            updateCarousel();
        });

        // 8. Chạy lần đầu tiên để hiển thị slide 0 và dot 0
        updateCarousel();
        
        // 🕒 Tự động chuyển ảnh sau mỗi 4 giây
        setInterval(() => {
        currentIndex = (currentIndex + 1) % slideCount;
            updateCarousel();
        }, 4000);
    });