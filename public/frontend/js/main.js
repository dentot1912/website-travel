const menuSelect = document.querySelectorAll('.menu');

function menuActive(){
    menuSelect.forEach(l => l.classList.remove('active'))
    this.classList.add('active');
}

menuSelect.forEach(l => l.addEventListener('click', menuActive));

// IMAGE
const titles = [
    "Singapore",
    "Hongkong",
    "Bandung",
    "Bali"
];

const images = [
    "frontend/assets/singapore.jpg",
    "frontend/assets/hongkong.jpg",
    "frontend/assets/bandung.png",
    "frontend/assets/bali.jpg"
];

const price = [
    "Mulai dari IDR 1,800,000*",
    "Mulai dari IDR 1,300,000*",
    "Mulai dari IDR 2,200,000*",
    "Mulai dari IDR 2,840,600*",
];

let index = 0;
let timer;

function generateRandom() {
    const titleElement = document.getElementById("randomTitle");
    const imageElement = document.getElementById("randomImage");
    const priceElement = document.getElementById("randomPrice");

    // Check if elements exist to avoid errors
    if (!titleElement || !imageElement) {
        console.error("Elements not found!");
        return;
    }

    // Remove "show" class to fade out
    imageElement.classList.remove("show");

    setTimeout(() => {
        titleElement.textContent = titles[index];
        priceElement.textContent = price[index];

        imageElement.style.backgroundImage = `linear-gradient(
            rgba(0, 0, 0, 0.5),
            rgba(0, 0, 0, 0.5)
        ), url('${images[index]}')`; // Correctly access the array using [index]

        // Add "show" class to fade in
        imageElement.classList.add("show");
    
        // Update the index and loop back to 0 when reaching the end
        index = (index + 1) % titles.length;
    }, 800);
}

function startRandomTimer() {
    clearTimeout(timer);

    timer = setTimeout(() => {
    generateRandom();
    startRandomTimer();
    }, 30000);
}

// Initializex
generateRandom();
startRandomTimer();

// SEARCH
// Ambil elemen input dan dropdown
const dariInput = document.getElementById("dari");
const keInput = document.getElementById("ke");
const dropdownDari = document.getElementById("dropdown-dari");
const dropdownKe = document.getElementById("dropdown-ke");

// Variabel untuk menyimpan pilihan
let selectedFrom = null;
let selectedTo = null;

// Fungsi untuk mengambil bandara dari API
async function fetchAirports(searchText) {
    const response = await fetch(`/api/airports?search=${searchText}`);
    const data = await response.json();
    return data;
}

// Fungsi untuk memperbarui dropdown
async function updateDropdown(input, dropdown, searchText, excludeOption) {
  // Ambil data bandara dari API
  const airports = await fetchAirports(searchText);
  
  // Filter data yang sesuai
  const filteredAirports = airports.filter(
    airport => airport.iata_code !== excludeOption
  );
  
  dropdown.innerHTML = ""; // Hapus hasil sebelumnya
    if (filteredAirports.length > 0 && searchText.trim() !== "") {
        filteredAirports.forEach(airport => {
            const li = document.createElement("li");
            li.innerHTML = `
                <div class="downDesc">
                    <span>${airport.city} (${airport.iata_code})</span>
                    <p>${airport.name}, ${airport.country}</p>
                </div>
                <span class="code" name="code">${airport.iata_code}</span>
            `;
            li.addEventListener("click", () => {
                input.value = `${airport.city}`;
                dropdown.classList.remove("hidden"); // Sembunyikan dropdown

                // Simpan pilihan ke variabel
                if (input === dariInput) {
                    selectedFrom = airport.iata_code;
                } else if (input === keInput) {
                    selectedTo = airport.iata_code;
                }

                // Perbarui dropdown lainnya
                updateDropdown(
                    input === dariInput ? keInput : dariInput,
                    input === dariInput ? dropdownKe : dropdownDari,
                    (input === dariInput ? keInput : dariInput).value,
                    input === dariInput ? airport.code : selectedFrom
                );
            });
            dropdown.appendChild(li);
        });
        dropdown.classList.add("hidden");
    } else {
        dropdown.classList.remove("hidden");
    }
}
// Pencarian Bandaran
dariInput.addEventListener("focus", () => {
  updateDropdown(dariInput, dropdownDari, "a", selectedTo);
});
keInput.addEventListener("focus", () => {
  updateDropdown(keInput, dropdownKe, "a", selectedFrom);
});
dariInput.addEventListener("input", () => updateDropdown(dariInput, dropdownDari, dariInput.value, selectedTo));
keInput.addEventListener("input", () => updateDropdown(keInput, dropdownKe, keInput.value, selectedFrom));

  // Sembunyikan dropdown ketika mengklik di luar
  document.addEventListener("click", (e) => {
    if (!dariInput.contains(e.target) && !dropdownDari.contains(e.target)) {
      dropdownDari.classList.remove("hidden");
    }
    if (!keInput.contains(e.target) && !dropdownKe.contains(e.target)) {
      dropdownKe.classList.remove("hidden");
    }
  });

// JavaScript to change the navbar background on scroll
const navbar = document.querySelector('.navbar');
const changeLogo = document.querySelectorAll('.imageLogo');

window.addEventListener('scroll', () => {
  if (window.scrollY > 50) { // Change "50" to your desired scroll threshold
    navbar.classList.add('scrolled');
    changeLogo.forEach(i => i.src = "frontend/assets/logo2.svg");
  } else {
    navbar.classList.remove('scrolled');
    changeLogo.forEach(i => i.src = "frontend/assets/logo.svg");
  }
});

// JavaScript untuk tombol To Top
const toTopBtn = document.querySelector('.toTopBtn');
const header = document.querySelector('header');
const headerHeight = header.offsetHeight;

window.addEventListener('scroll', () => {
  if (window.scrollY > headerHeight) {
    toTopBtn.classList.add('show'); // Tampilkan tombol
  } else {
    toTopBtn.classList.remove('show'); // Sembunyikan tombol
  }
});