// Set the earliest selectable date to today on date fields.
document.addEventListener("DOMContentLoaded", () => {
  const today = new Date();
  const localToday = new Date(today.getTime() - today.getTimezoneOffset() * 60000)
    .toISOString().slice(0, 10);

  ["checkin", "booking-checkin"].forEach(id => {
    const input = document.getElementById(id);
    if (input) input.min = localToday;
  });

  const checkin = document.getElementById("checkin");
  const checkout = document.getElementById("checkout");
  if (checkin && checkout) {
    checkin.addEventListener("change", () => {
      checkout.min = checkin.value;
      if (checkout.value && checkout.value <= checkin.value) checkout.value = "";
    });
  }

  const bookingIn = document.getElementById("booking-checkin");
  const bookingOut = document.getElementById("booking-checkout");
  if (bookingIn && bookingOut) {
    bookingIn.addEventListener("change", () => {
      bookingOut.min = bookingIn.value;
      if (bookingOut.value && bookingOut.value <= bookingIn.value) bookingOut.value = "";
    });
  }
});
