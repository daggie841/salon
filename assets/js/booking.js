const dateInput = document.getElementById("bookingDate");
const hourSelect = document.getElementById("hourSelect");
const form = document.getElementById("bookingForm");
const responseMsg = document.getElementById("responseMsg");

function generateHours(bookedHours = []) {
    hourSelect.innerHTML = '<option value="">Select Time</option>';

    for (let i = 9; i <= 18; i++) {
        const option = document.createElement("option");
        option.value = i;
        option.textContent = `${i}:00`;

        if (bookedHours.includes(i.toString())) {
            option.disabled = true;
            option.textContent += " (Booked)";
        }

        hourSelect.appendChild(option);
    }
}

dateInput.addEventListener("change", function () {
    fetch(`api/get_available_times.php?date=${this.value}`)
        .then(res => res.json())
        .then(data => generateHours(data));
});

form.addEventListener("submit", function (e) {
    e.preventDefault();

    fetch("api/books_service.php", {
        method: "POST",
        body: new FormData(form)
    })
    .then(res => res.json())
    .then(data => {
        if (data.error) {
            responseMsg.textContent = data.error;
            responseMsg.className = "text-red-500 text-center mt-4";
        } else {
            responseMsg.textContent = data.success;
            responseMsg.className = "text-green-500 text-center mt-4";
            form.reset();
        }
    });
});