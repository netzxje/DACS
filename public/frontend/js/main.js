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

  dropdown.addEventListener("click", function (event) {
    event.stopPropagation();
    if (
      dropdownContent.style.height === "0px" ||
      !dropdownContent.style.height
    ) {
      dropdownContent.style.height = dropdownContent.scrollHeight + "px";
      dropdownContent.style.transition = "height 0.5s ease";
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
});

document.addEventListener("DOMContentLoaded", function () {
  const header = document.querySelector("header");
  let lastScrollTop = 0;
  let headerBotVisible = false;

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

// slider-----------------------------------

let list = document.querySelector(".slider .list");
let item = document.querySelectorAll(".slider .list .item");
let dots = document.querySelectorAll(".slider .dots li");

let active = 0;
let lengthitem = item.length - 1;

// Tự động chuyển slide
let refreshSlider = setInterval(() => {
  nextSlide();
}, 4000);

function nextSlide() {
  if (active + 1 > lengthitem) {
    active = 0;
  } else {
    active = active + 1;
  }
  reloadSlider();
}

function reloadSlider() {
  let itemWidth = item[active].offsetWidth;
  list.style.left = -itemWidth * active + "px";

  let lastActiveDot = document.querySelector(".slider .dots li.active");
  lastActiveDot.classList.remove("active");
  dots[active].classList.add("active");

  clearInterval(refreshSlider);
  refreshSlider = setInterval(() => {
    nextSlide();
  }, 4000);
}

dots.forEach((li, key) => {
  li.addEventListener("click", function () {
    active = key;
    reloadSlider();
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
    diadiem.style.display = diadiem.style.display === "none" ? "block" : "none";
  });
});
