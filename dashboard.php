<?php

require_once 'config.php';

if (!isset($_SESSION[SESSION_USER])) {
    header('Location: ' . LoginPage);
    exit;
}

require_once DBFile;
require_once AUTHFile;



?>

<!DOCTYPE html>

<html lang="en">

<head>
    <meta charset="UTF-8">
    <title> Dashboard - Dolphin CRM</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>







<a class="skip-link" href="#main-content">Skip to main content</a>

<?php include HEADER_FILE; ?>

<div class="layout">
    <?php include SIDEBAR_FILE; ?>

    <main class="main-content" id="main-content">
        <div class="page-header">
            <h1>Dashboard</h1>
            <a href="new_contact.php" class="btn-primary">+ Add Contact</a>
        </div>

        <!-- Accessibility (Lecture 9): feedback region for screen readers -->
        <p id="dashboard-message" class="message" role="status" aria-live="polite"></p>

        <!-- Accessibility (Lecture 9): filter group label + toggle state -->
        <div class="filter-tabs" role="group" aria-label="Filter contacts">
            <span class="filter-label" aria-hidden="true">Filter By:</span>
            <button type="button" class="filter-tab active" data-filter="all" aria-pressed="true">All Contacts</button>
            <button type="button" class="filter-tab" data-filter="sales" aria-pressed="false">Sales Leads</button>
            <button type="button" class="filter-tab" data-filter="support" aria-pressed="false">Support</button>
            <button type="button" class="filter-tab" data-filter="mine" aria-pressed="false">Assigned to me</button>
        </div>

        <!-- Accessibility (Lecture 9): announce when table content changes -->
        <p id="contacts-status" class="sr-only" aria-live="polite">Loading contacts...</p>

        <div class="table-wrapper">
            <table class="data-table">
                <!-- Accessibility (Lecture 9): caption for screen readers -->
                <caption class="sr-only">List of contacts</caption>
                <thead>
                    <tr>
                        <th scope="col">Name</th>
                        <th scope="col">Email</th>
                        <th scope="col">Company</th>
                        <th scope="col">Type</th>
                        <th scope="col">View</th>
                    </tr>
                </thead>
                <tbody id="contacts-body">
                    <tr><td colspan="5">Loading contacts...</td></tr>
                </tbody>
            </table>
        </div>
    </main>
</div>



<script>
    var loadContacts = function (filter){
    var xhr = new XMLHttpRequest();
    var url = `api/get_contacts.php?filter=${encodeURIComponent(filter)}`;


    console.log("Loading the contact form: " + url);
    xhr.open('GET', url,true);

    xhr.onload = function(){
         if (xhr.status == 200) {
                var contactsBody = document.getElementById('contacts-body');
                var dashboardMessage = document.getElementById('dashboard-message');
                var contactsStatus = document.getElementById('contacts-status');

              
                contactsBody.innerHTML = xhr.responseText;
                dashboardMessage.textContent = '';
                dashboardMessage.className = 'message';

                
                contactsStatus.textContent = 'Contacts loaded.';

                console.log(`Loaded contacts for filter: ${filter}`);
            } else {
                console.log(`Error loading contacts: ${xhr.status}`);
            }
        };

        xhr.onerror = function () {
            var dashboardMessage = document.getElementById('dashboard-message');
            
            dashboardMessage.textContent = 'Error: Could not load contacts.';
            dashboardMessage.className = 'message error';
        };

        xhr.send();
    };

    var tabs = document.querySelectorAll('.filter-tab');

    for (var i = 0; i < tabs.length; i++) {
        tabs[i].onclick = function () {
            for (var j = 0; j < tabs.length; j++) {
                tabs[j].classList.remove('active');
                tabs[j].setAttribute('aria-pressed', 'false');
            }

            this.classList.add('active');
            this.setAttribute('aria-pressed', 'true');

            var filter = this.getAttribute('data-filter');
            loadContacts(filter);
        };
    }

    loadContacts('all');

</script>



</body>
</html>













