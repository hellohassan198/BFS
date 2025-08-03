
<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}
?>

<?php include 'db.php'; ?>

    <!DOCTYPE html>
    <html>
    <head>
    <title>BFS Tracking Generator</title>
    <link rel="stylesheet" href="stylecss/styleindex.css">
    </head>
    <body>

    <div class="top-bar">
    <h1 class="logo">📦 BFS Dashboard</h1>
    <a href="logout.php" style="text-decoration: none;">
        <button class="logout-btn">Logout</button>
    </a>
    </div>

    <div class="main">
    <!-- Form Section -->
    <div class="form-section">
        <h2>BFS Tracking Generator</h2>
        <form onsubmit="event.preventDefault(); generateBFS();">
        <label>Courier:</label>
        <select id="courierSelect" required>
            <option value="">-- Select Courier --</option>
            <option value="DHL">DHL</option>
            <option value="FedEx">FedEx</option>
            <option value="UPS">UPS</option>
            <option value="APX">APX</option>
        </select>

        <label>Shipper:</label>
        <input type="text" id="shipper">

        <label>Consignee:</label>
        <input type="text" id="consignee">

        <label>Destination:</label>
        <input type="text" id="destination">

        <button type="submit">Generate BFS</button>

        <div class="highlight" style="display: flex; align-items: center; gap: 10px; margin-top: 10px;">
            <span id="bfsDisplay"></span>
            <button type="button" id="copyBtn" onclick="copyBFS()" style="padding: 6px 12px; font-size: 13px; background-color: #28a745; color: white; border: none; border-radius: 4px; cursor: pointer; display: none;">
            Copy
            </button>
        </div>
        </form>
    </div>

    <!-- Records Section -->
    <div class="records-section">
        <div class="search-bar">
        <label for="searchInput"><strong>Search by BFS No:</strong></label>
        <input type="text" id="searchInput" placeholder="Enter BFS No" onkeyup="filterTable()">
        </div>

        <h3>Tracking Records</h3>
        <div class="table-wrapper">
        <table id="trackingTable">
            <thead>
            <tr>
                <th>BFS No</th>
                <th>Courier</th>
                <th>Tracking No</th>
                <th>Shipper</th>
                <th>Consignee</th>
                <th>Destination</th>
                <th>Date/Time</th>
                <th>Details</th>
            </tr>
            </thead>
            <tbody id="trackingBody"></tbody>
        </table>
        </div>
    </div>
    </div>

    <script>
    // On Page Load
    window.onload = function() {
    loadTrackingRecords();
    };

    // Load existing records from database
    function loadTrackingRecords() {
    fetch('fetch_tracking.php')
    .then(response => response.json())
    .then(records => {
        const table = document.getElementById("trackingBody");
        table.innerHTML = "";

        records.forEach(record => {
        const row = table.insertRow(0);

        row.innerHTML = `
  <td>${record.bfs_no}</td>
  <td contenteditable="false">${record.courier}</td>
  <td class="tracking-cell">
    <input type="text" value="${record.tracking_no || ''}" id="trackingInput-${record.bfs_no}" class="editable-input" disabled>
  </td>
  <td contenteditable="false">${record.shipper}</td>
  <td contenteditable="false">${record.consignee}</td>
  <td contenteditable="false">${record.destination}</td>
  <td>${record.datetime}</td>
  <td>
   ${["APX", "UPS", "DHL", "FedEx"].includes(record.courier) ? `<button onclick="openDetailsPage('${record.bfs_no}', '${record.courier}')">Details</button><br>` : ""}

       <button onclick="editRow(this)" class="save-btn">Edit</button>
    <button onclick="deleteRow(this)" class="delete-btn">Delete</button>
 
  </td>
`;
row.setAttribute("data-bfs", record.bfs_no);

        });



    })
    .catch(error => {
        console.error('Error loading tracking records:', error);
    });
    }

    // Generate new BFS
    function generateBFS() {
    const courier = document.getElementById("courierSelect").value;
    const shipper = document.getElementById("shipper").value;
    const consignee = document.getElementById("consignee").value;
    const destination = document.getElementById("destination").value;
    const datetime = new Date().toLocaleString();

    if (!courier || !shipper || !consignee || !destination) {
        alert("Please fill all fields");
        return;
    }

    const bfsNumber = "BFS" + Math.floor(Math.random() * 90000 + 10000);

    // Save to database
    fetch('save_bfs.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ bfs_no: bfsNumber, courier: courier, shipper: shipper, consignee: consignee, destination: destination, datetime: datetime })
    })
    .then(response => response.text())
    .then(data => {
        console.log(data);
        loadTrackingRecords(); // reload all records after adding
        document.getElementById("bfsDisplay").innerText = "Generated BFS: " + bfsNumber;
        document.getElementById("copyBtn").style.display = "inline-block";

        // Reset form
        document.getElementById("courierSelect").value = "";
        document.getElementById("shipper").value = "";
        document.getElementById("consignee").value = "";
        document.getElementById("destination").value = "";
    })
    .catch(error => {
        console.error('Error:', error);
    });
    }

    // Save tracking number
    function saveTracking(bfsNo) {
    const input = document.getElementById(`trackingInput-${bfsNo}`);
    const value = input.value.trim();
    if (value === "") {
        alert("Please enter a Tracking Number.");
        return;
    }

    fetch('save_tracking.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ bfs_no: bfsNo, tracking_no: value })
    })
    .then(response => response.text())
    .then(data => {
        alert(data);
        input.disabled = true;
    })
    .catch(error => {
        console.error('Error:', error);
    });
    }

    // Corrected Delete Function (Database + Frontend Both)
    function deleteRow(button) {
    const row = button.closest("tr");
    const bfsNo = row.getAttribute('data-bfs'); // BFS number nikalna row se

    if (confirm("Are you sure you want to delete this entry?")) {
        fetch('delete_tracking.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ bfs_no: bfsNo })
        })
        .then(response => response.text())
        .then(data => {
        alert(data);
        loadTrackingRecords(); // Table refresh kar do taake updated records aaye
        })
        .catch(error => console.error('Error deleting record:', error));
    }
    }


    // Open Details Page
    function openDetailsPage(bfsNo, courier) {
    courier = courier.toUpperCase();
    if (courier === "APX") {
        window.location.href = `details.php?bfs=${encodeURIComponent(bfsNo)}`;
    } else if (courier === "UPS") {
        window.location.href = `details_ups.php?bfs=${encodeURIComponent(bfsNo)}`;
    } else if (courier === "DHL") {
        window.location.href = `details_dhl.php?bfs=${encodeURIComponent(bfsNo)}`;
    } else if (courier === "FEDEX") {
        window.location.href = `details_fedex.php?bfs=${encodeURIComponent(bfsNo)}`;
    } else {
        alert("Details page not available for this courier.");
    }
}


    // Filter Search
    function filterTable() {
    const input = document.getElementById("searchInput").value.toUpperCase();
    const table = document.getElementById("trackingBody");
    const rows = table.getElementsByTagName("tr");

    for (let i = 0; i < rows.length; i++) {
        const bfsCell = rows[i].getElementsByTagName("td")[0];
        if (bfsCell) {
        const bfsValue = bfsCell.textContent || bfsCell.innerText;
        rows[i].style.display = bfsValue.toUpperCase().includes(input) ? "" : "none";
        }
    }
    }


// Edit and Save the full row
// Edit and Save the full row
function editRow(button) {
  const row = button.closest("tr");
  const cells = row.querySelectorAll("td");

  if (button.innerText === "Edit") {
    // Courier, Shipper, Consignee, Destination editable
    for (let i = 1; i <= 5; i++) {
      if (i === 2) {
        // For Tracking No input field
        const trackingInput = row.querySelector(`#trackingInput-${cells[0].innerText.trim()}`);
        if (trackingInput) trackingInput.disabled = false;
      } else {
        cells[i].setAttribute("contenteditable", "true");
      }
    }
    button.innerText = "Save";
    button.classList.remove('save-btn');
    button.classList.add('edit-btn');
  } else {
    // Save edited data
    const bfs_no = cells[0].innerText.trim();
    const courier = cells[1].innerText.trim();
    const trackingInput = row.querySelector(`#trackingInput-${bfs_no}`);
    const tracking_no = trackingInput ? trackingInput.value.trim() : '';
    const shipper = cells[3].innerText.trim();
    const consignee = cells[4].innerText.trim();
    const destination = cells[5].innerText.trim();
    const datetime = cells[6].innerText.trim();

    fetch('update_full_tracking.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ bfs_no, courier, tracking_no, shipper, consignee, destination, datetime })
    })
    .then(response => response.text())
    .then(data => {
      alert(data);
      loadTrackingRecords(); // Refresh table after saving
    })
    .catch(error => {
      console.error('Error updating record:', error);
    });
  }
}


    // Copy BFS
    function copyBFS() {
    const bfsText = document.getElementById("bfsDisplay").innerText.replace("Generated BFS: ", "").trim();
    navigator.clipboard.writeText(bfsText)
    .then(() => alert("Copied: " + bfsText))
    .catch(err => alert("Failed to copy: " + err));
    }
    </script>

    </body>
    </html>
