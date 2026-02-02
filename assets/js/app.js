document.addEventListener("DOMContentLoaded", () => {
    const doctor = document.getElementById("doctor");
    const date = document.getElementById("date");
    const time = document.getElementById("time");
    const status = document.getElementById("slotStatus");

    if (doctor && date && time) {
        [doctor, date, time].forEach(el => {
            el.addEventListener("change", () => {
                fetch(`../ajax/check_slots.php?doctor_id=${doctor.value}&appointment_date=${date.value}&appointment_time=${time.value}`)
                    .then(r => r.text())
                    .then(t => {
                        status.innerText =
                            t === "AVAILABLE" ? "Slot Available" :
                            t === "NOT_AVAILABLE" ? "Slot Already Booked" : "";
                    });
            });
        });
    }
});
