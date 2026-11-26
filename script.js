
// Districts of Nepal according to province
const districts = {
    Koshi: [
        "Bhojpur", "Dhankuta", "Ilam", "Jhapa", "Khotang",
        "Morang", "Okhaldhunga", "Panchthar", "Sankhuwasabha",
        "Solukhumbu", "Sunsari", "Taplejung", "Terhathum",
        "Udayapur"
    ],

    Madhesh: [
        "Bara", "Dhanusha", "Mahottari", "Parsa", "Rautahat",
        "Saptari", "Sarlahi", "Siraha"
    ],

    Bagmati: [
        "Bhaktapur", "Chitwan", "Dhading", "Dolakha",
        "Kathmandu", "Kavrepalanchok", "Lalitpur",
        "Makwanpur", "Nuwakot", "Ramechhap", "Rasuwa",
        "Sindhuli", "Sindhupalchok"
    ],

    Gandaki: [
        "Baglung", "Gorkha", "Kaski", "Lamjung", "Manang",
        "Mustang", "Myagdi", "Nawalpur", "Parbat",
        "Syangja", "Tanahun"
    ],

    Lumbini: [
        "Arghakhanchi", "Banke", "Bardiya", "Dang",
        "Gulmi", "Kapilvastu", "Parasi", "Palpa",
        "Pyuthan", "Rolpa", "Rukum East", "Rupandehi"
    ],

    Karnali: [
        "Dailekh", "Dolpa", "Humla", "Jajarkot",
        "Jumla", "Kalikot", "Mugu", "Rukum West",
        "Salyan", "Surkhet"
    ],

    Sudurpashchim: [
        "Achham", "Baitadi", "Bajhang", "Bajura",
        "Dadeldhura", "Darchula", "Doti", "Kailali",
        "Kanchanpur"
    ]
};

// Get form elements
const provinceSelect = document.getElementById("province");
const districtSelect = document.getElementById("district");
const registerForm = document.getElementById("registerForm");

// Function to load districts
function loadDistricts(selectedDistrict = "") {
    if (!provinceSelect || !districtSelect) return;

    const selectedProvince = provinceSelect.value;

    districtSelect.innerHTML =
        '<option value="">Select District</option>';

    if (districts[selectedProvince]) {
        districts[selectedProvince].forEach(function (district) {
            const option = document.createElement("option");

            option.value = district;
            option.textContent = district;

            if (district === selectedDistrict) {
                option.selected = true;
            }

            districtSelect.appendChild(option);
        });
    }
}

// Change districts when province changes
if (provinceSelect && districtSelect) {
    provinceSelect.addEventListener("change", function () {
        loadDistricts();
    });

    // Load saved district on update profile page
    loadDistricts(districtSelect.dataset.selected || "");
}

// Validate registration form
if (registerForm) {
    registerForm.addEventListener("submit", function (event) {
        const password = document.getElementById("password").value;
        const confirmPassword =
            document.getElementById("confirm_password").value;

        if (password.length < 8) {
            event.preventDefault();
            alert("Password must contain at least 8 characters.");
            return;
        }

        if (password !== confirmPassword) {
            event.preventDefault();
            alert("Password and confirm password do not match.");
            return;
        }

        if (!provinceSelect.value || !districtSelect.value) {
            event.preventDefault();
            alert("Please select your province and district.");
        }
    });
}
