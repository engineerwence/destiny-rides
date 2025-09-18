function fetchSeats() {
  const formData = new FormData(document.querySelector('form'));

  fetch('/destiny/component/seat.php', {
    method: 'POST',
    body: formData
  })
  .then(res => res.text())
  .then(data => {
    document.getElementById('seatPreview').innerHTML = data;
  });
}

['departure', 'destination', 'travel_date'].forEach(id => {
  document.getElementById(id).addEventListener('change', fetchSeats);
});
