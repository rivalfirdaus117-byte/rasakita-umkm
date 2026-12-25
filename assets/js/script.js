// Mengambil elemen pencarian
const searchInput = document.getElementById("searchInput");

// Mengambil semua tombol kategori
const categoryButtons = document.querySelectorAll(".category-btn");

// Mengambil semua kartu makanan
const menuCards = document.querySelectorAll(".menu-card");

// Mengambil pesan ketika menu tidak ditemukan
const emptyMessage = document.getElementById("emptyMessage");

// Kategori yang sedang dipilih
let selectedCategory = "Semua";

// Fungsi untuk mencari dan menyaring menu
function filterMenu() {

    const keyword = searchInput.value.toLowerCase();

    let visibleCount = 0;

    menuCards.forEach(function(card) {

        const name = card.dataset.name.toLowerCase();
        const category = card.dataset.category;

        const matchName = name.includes(keyword);

        const matchCategory =
            selectedCategory === "Semua" ||
            category === selectedCategory;

        if (matchName && matchCategory) {

            card.style.display = "block";
            visibleCount++;

        } else {

            card.style.display = "none";

        }

    });

    // Tampilkan pesan jika tidak ada hasil
    emptyMessage.hidden = visibleCount !== 0;
}


// Ketika pengguna mengetik
searchInput.addEventListener("input", filterMenu);


// Ketika tombol kategori diklik
categoryButtons.forEach(function(button) {

    button.addEventListener("click", function() {

        selectedCategory = button.dataset.category;

        // Menghapus status aktif dari semua tombol
        categoryButtons.forEach(function(btn) {
            btn.classList.remove("active");
        });

        // Memberikan status aktif pada tombol terpilih
        button.classList.add("active");

        filterMenu();

    });

});