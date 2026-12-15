// header-----------------------------------
document.addEventListener("DOMContentLoaded", function () {
    const searchInput = document.getElementById("searchInput");
    if (!searchInput) return;

    const placeholderText = "Bạn cần tìm gì?";
    let currentIndex = 0;

    function typePlaceholder() {
        if (currentIndex < placeholderText.length) {
            searchInput.setAttribute(
                "placeholder",
                placeholderText.substring(0, currentIndex + 1)
            );
            currentIndex++;
            setTimeout(typePlaceholder, 100);
        } else {
            setTimeout(() => {
                currentIndex = 0;
                searchInput.setAttribute("placeholder", "");
                setTimeout(typePlaceholder, 500);
            }, 2000);
        }
    }

    typePlaceholder();
});

document.addEventListener("DOMContentLoaded", function () {
    const dropdown = document.querySelector(".dropbtn");
    const dropdownContent = document.querySelector(".dropdown-content");
    const icon = document.querySelector(".fa-solid.fa-chevron-up");
    const header = document.querySelector("header");
    let lastScrollTop = 0;

    // Xử lý dropdown
    dropdown.addEventListener("click", function (event) {
        event.stopPropagation();
        if (
            dropdownContent.style.height === "0px" ||
            !dropdownContent.style.height
        ) {
            dropdownContent.style.height = dropdownContent.scrollHeight + "px";
            icon.style.transform = "rotate(180deg)";
        } else {
            dropdownContent.style.height = "0";
            icon.style.transform = "rotate(0deg)";
        }
    });

    // Đóng dropdown khi click bên ngoài
    document.addEventListener("click", function (event) {
        if (
            !dropdown.contains(event.target) &&
            !dropdownContent.contains(event.target)
        ) {
            dropdownContent.style.height = "0";
            icon.style.transform = "rotate(0deg)";
        }
    });

    // Đóng dropdown khi scroll
    window.addEventListener("scroll", function () {
        dropdownContent.style.height = "0";
        icon.style.transform = "rotate(0deg)";
    });

    // Ẩn và hiện header khi cuộn
    window.addEventListener("scroll", function () {
        const scrollTop = document.documentElement.scrollTop;

        if (scrollTop > lastScrollTop) {
            header.style.top = "-150px";
        } else {
            header.style.top = "0";
        }
        lastScrollTop = scrollTop;
        header.style.transition = "top 0.75s";
    });
});
//header-Mobile------------------------------
document.addEventListener("DOMContentLoaded", function () {
    const headerMobile = document.querySelector(".headermobile");
    let lastScrollTop = 0;

    window.addEventListener("scroll", function () {
        const scrollTop = document.documentElement.scrollTop;

        if (scrollTop > lastScrollTop) {
            headerMobile.style.top = "-50px";
        } else {
            headerMobile.style.top = "0";
        }

        lastScrollTop = scrollTop;

        headerMobile.style.transition = "top 0.5s";
    });
});
//
const openmenu = document.getElementById("openmenu");
const menu = document.querySelector(".headermobile .menu");
const closemenu = document.getElementById("closemenu");
const headerMobile = document.querySelector(".headermobile ul");
const body = document.body;
openmenu.addEventListener("click", function () {
    menu.style.width = "70%";
    menu.style.transition = "width 0.3s ease";
    body.style.background = "rgba(128, 128, 128, 0.235)";
    headerMobile.style.display = "none";
});
closemenu.addEventListener("click", function () {
    menu.style.width = "0";
    body.style.background = "white";
    menu.style.transition = "width 0.3s ease";
    headerMobile.style.display = "flex";
});

//
const banmuondidau = document.querySelector(".menu .menubot .banmuondidau");
const diadiem = document.querySelectorAll(".menu .menubot .banmuondidau div");
banmuondidau.addEventListener("click", function () {
    banmuondidau.style.height = "max-content";
    diadiem.forEach((diadiem) => {
        diadiem.style.display =
            diadiem.style.display === "none" ? "block" : "none";
    });
});

//search
$(document).ready(function () {
    let debounceTimer;

    $("#search").on("input", function () {
        const keyword = $(this).val(); // Lấy giá trị tìm kiếm

        // Hủy bỏ timeout cũ nếu người dùng đang gõ
        clearTimeout(debounceTimer);

        // Đặt lại timeout mới để gửi yêu cầu sau 300ms (hoặc thời gian bạn muốn)
        debounceTimer = setTimeout(function () {
            // AJAX gửi yêu cầu đến server
            $.ajax({
                url: "/search-tour", // Route xử lý tìm kiếm
                type: "GET",
                data: { keyword: keyword }, // Gửi từ khóa tìm kiếm
                success: function (response) {
                    // Làm mới nội dung bảng
                    const tableBody = $("#tour-table-body");
                    tableBody.empty(); // Xóa toàn bộ dữ liệu cũ

                    // Kiểm tra kết quả trả về
                    if (response.length > 0) {
                        response.forEach((tour) => {
                            const row = `
                                <tr>
                                    <td>${tour.tourID}</td>
                                    <td>${tour.name}</td>
                                    <td><img src="${tour.image_url}" alt=""></td>
                                    <td>${tour.categoryID}</td>
                                    <td>${tour.rate}</td>
                                    <td>${tour.review_count}</td>
                                    <td>${tour.booked_count}</td>
                                    <td>${tour.price}</td>
                                    <td>${tour.type1}</td>
                                    <td>${tour.type2}</td>
                                    <td>
                                        <button class="edit">Sửa</button>
                                        <button class="delete">Xóa</button>
                                    </td>
                                </tr>
                            `;
                            tableBody.append(row); // Thêm hàng mới vào bảng
                        });
                    } else {
                        tableBody.append(
                            '<tr><td colspan="11">Không tìm thấy kết quả</td></tr>'
                        );
                    }
                },
                error: function (xhr, status, error) {
                    console.error("Error:", error);
                },
            });
        }, 300); // 300ms là khoảng thời gian đợi giữa các lần gõ của người dùng
    });
});

//delete
function deleteTour(tourId) {
    if (confirm("Bạn có chắc chắn muốn xóa tài khoản này không?")) {
        document.getElementById("delete-form-" + tourId).submit();

        const row = event.target.closest("tr");
        row.remove();
    }
}
