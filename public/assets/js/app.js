const slideContainer = document.getElementById("carousel");
const slides = document.querySelectorAll(".slide-item");
const prevBtn = document.getElementById("prevBtn");
const nextBtn = document.getElementById("nextBtn");

let counter = 0;
const size = slides[0].clientWidth;

// Fungsi geser dengan animasi aktif
function moveSlideWithAnimation() {
    slideContainer.style.transition = "transform 0.5s ease-in-out";
    slideContainer.style.transform = "translateX(" + -size * counter + "px)";
}

function nextSlide() {
    if (counter >= slides.length - 1) return; // Mencegah klik berlebih saat transisi
    counter++;
    moveSlideWithAnimation();
}

function prevSlide() {
    if (counter <= 0) return;
    counter--;
    moveSlideWithAnimation();
}

// Cek posisi SETELAH animasi geser selesai dilakukan
slideContainer.addEventListener("transitionend", () => {
    // Jika slide sampai di gambar kloningan (paling ujung kanan)
    if (slides[counter].id === "firstClone") {
        slideContainer.style.transition = "none"; // MATIKAN ANIMASI
        counter = 0; // Kembalikan counter ke gambar pertama yang asli
        slideContainer.style.transform =
            "translateX(" + -size * counter + "px)";
    }
});

// Auto Slide otomatis tiap 3 detik
let autoSlide = setInterval(nextSlide, 3000);

// Kontrol Manual Tombol
nextBtn.addEventListener("click", () => {
    nextSlide();
    resetTimer();
});
prevBtn.addEventListener("click", () => {
    prevSlide();
    resetTimer();
});

function resetTimer() {
    clearInterval(autoSlide);
    autoSlide = setInterval(nextSlide, 3000);
}

const themeToggleBtn = document.getElementById("theme-toggle");
const currentTheme = localStorage.getItem("theme");

// 1. Cek apakah user sebelumnya sudah mengaktifkan dark mode
if (currentTheme === "dark") {
    document.body.classList.add("dark-theme");
    themeToggleBtn.innerText = "☀️ Light Mode";
}

// 2. Logika ketika tombol toggle diklik
// themeToggleBtn.addEventListener("click", function () {
//     document.body.classList.toggle("dark-theme");

//     let theme = "light";
//     if (document.body.classList.contains("dark-theme")) {
//         theme = "dark";
//         themeToggleBtn.innerText = "☀️ Light Mode";
//     } else {
//         themeToggleBtn.innerText = "🌙 Dark Mode";
//     }

//     // Simpan preferensi di browser agar pas ganti halaman tidak reset
//     localStorage.setItem("theme", theme);
// });
