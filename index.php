<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Premium Address Book</title>
    
    <!-- Google Fonts: Outfit and Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Decorative Glowing Blobs -->
    <div class="bg-blob bg-blob-1"></div>
    <div class="bg-blob bg-blob-2"></div>

    <div class="container">
        <header>
            <h1><i class="fas fa-address-book"></i> Interactive Address Book</h1>
            <p>Store, search, and manage your contacts instantly</p>
        </header>

        <!-- Search and Add Contact Actions -->
        <div class="control-bar">
            <div class="search-box">
                <input type="text" id="searchInput" class="search-input" placeholder="Search contacts by name, house, address, place or number..." autocomplete="off">
                <i class="fas fa-search"></i>
            </div>
            <button id="openAddModalBtn" class="btn btn-primary">
                <i class="fas fa-user-plus"></i> Add Contact
            </button>
        </div>

        <!-- Contacts Table -->
        <div class="table-container">
            <table class="contacts-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>House Name</th>
                        <th>Address</th>
                        <th>Place</th>
                        <th>Phone Number</th>
                        <th style="width: 120px;">Actions</th>
                    </tr>
                </thead>
                <tbody id="contactsTableBody">
                    <!-- Dynamic rendering in app.js -->
                </tbody>
            </table>
        </div>
    </div>

    <!-- Contact Form Modal -->
    <div id="contactModal" class="modal-overlay">
        <div class="modal-container">
            <div class="modal-header">
                <h2 id="modalTitle">Add New Contact</h2>
                <button id="closeModalBtn" class="modal-close"><i class="fas fa-times"></i></button>
            </div>
            <form id="contactForm" autocomplete="off">
                <div class="form-group">
                    <label for="name">Full Name <span style="color: var(--danger);">*</span></label>
                    <input type="text" id="name" name="name" class="form-control" placeholder="John Doe" required>
                </div>
                <div class="form-group">
                    <label for="house_name">House Name</label>
                    <input type="text" id="house_name" name="house_name" class="form-control" placeholder="Oak Cottage">
                </div>
                <div class="form-group">
                    <label for="address">Address</label>
                    <textarea id="address" name="address" class="form-control" placeholder="123 Main Street"></textarea>
                </div>
                <div class="form-group">
                    <label for="place">Place</label>
                    <input type="text" id="place" name="place" class="form-control" placeholder="New York">
                </div>
                <div class="form-group">
                    <label for="phone_number">Phone Number</label>
                    <input type="tel" id="phone_number" name="phone_number" class="form-control" placeholder="+1 (555) 000-0000">
                </div>
                <div class="modal-actions">
                    <button type="button" class="btn btn-secondary" onclick="document.getElementById('closeModalBtn').click()">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="submitBtn">
                        <i class="fas fa-save"></i> <span id="saveBtnText">Save Contact</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Toast Container for Notifications -->
    <div id="toastContainer" class="toast-container"></div>

    <!-- Application Script -->
    <script src="app.js"></script>
</body>
</html>