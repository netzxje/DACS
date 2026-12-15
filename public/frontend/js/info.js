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

    document.addEventListener("click", function (event) {
        if (
            !dropdown.contains(event.target) &&
            !dropdownContent.contains(event.target)
        ) {
            dropdownContent.style.height = "0";
            icon.style.transform = "rotate(0deg)";
        }
    });

    window.addEventListener("scroll", function () {
        dropdownContent.style.height = "0";
        icon.style.transform = "rotate(0deg)";
    });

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
    //         $(document).ready(function () {
    //             $(".UpdateUser").submit(function (e) {
    //                 e.preventDefault();

    //                 var $ho = $(".ho").val();
    //                 var $ten = $(".ten").val();
    //                 var $username = $(".username").val();
    //                 var $email = $(".email").val();
    //                 var $sdt = $(".sdt").val();

    //                 $.ajax({
    //                     url: '/update-user', // Gửi đến route POST
    //                     type: "post",
    //                     dataType: "json",
    //                     data: {
    //                         ho: $ho,
    //                         ten: $ten,
    //                         username: $username,
    //                         email: $email,
    //                         sdt: $sdt,
    //                         _token: csrfToken
    //                     },
    //                     success: function (response) {
    //                         if (response.status === "success") {
    //                             // Chuyển hướng đến route GET
    //                             window.location.href = '/info_user';
    //                         } else {
    //                             $("#result").text(response.message).css('color', 'red');
    //                         }
    //                     },
    //                     error: function (xhr) {
    //                         $("#result").text('Lỗi: ' + xhr.responseText).css('color', 'red');
    //                     },
    //                 });
    //             });
    //         });
});
document.addEventListener("DOMContentLoaded", function () {
    const links = document.querySelectorAll('a[href="#"]');

    links.forEach((link) => {
        link.addEventListener("click", function (event) {
            event.preventDefault();

            document.querySelectorAll(".panel-collapse").forEach((panel) => {
                panel.classList.remove("in");
            });

            const targetId = this.closest(".account-title").dataset.target;
            const targetPanel = document.querySelector(targetId);
            if (targetPanel) {
                targetPanel.classList.add("in");
            }
        });
    });
});
