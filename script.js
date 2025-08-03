const trackBtn = document.getElementById('trackingBtn');
const trackInput = document.getElementById('trackingInput');
const trackingModal = document.getElementById('trackingModal');
const resultsContainer = document.getElementById('trackingResults');
const closeModal = document.getElementById('closeModal');

trackBtn.addEventListener('click', () => {
    const customTrackingNumber = trackInput.value.trim();

    if (customTrackingNumber.length > 0) {
        fetch('track.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `customTrackingNumber=${encodeURIComponent(customTrackingNumber)}`,
        })
        .then(response => response.text())
        .then(data => {
            if (data) {
                resultsContainer.innerHTML = data; // Display results in the trackingResults div
                trackingModal.style.display = 'block'; // Show the modal
            } else {
                alert('No tracking information found.');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Failed to retrieve tracking information.');
        });
    } else {
        alert("Please enter a tracking number.");
    }
});

// Close the modal when the user clicks on <span> (x)
closeModal.addEventListener('click', () => {
    trackingModal.style.display = 'none'; // Hide the modal
});

// Close the modal when the user clicks anywhere outside of the modal
window.addEventListener('click', (event) => {
    if (event.target == trackingModal) {
        trackingModal.style.display = 'none'; // Hide the modal
    }
});
