<?php

require_once 'config.php';

if (!isset($_SESSION[SESSION_USER])) {

     header('Location: ' . LOGIN_PAGE);
    
    exit;
}
require_once DB_FILE;
require_once AUTH_FILE;





$_SESSION['csrf_token'] = bin2hex(random_bytes(32));

$stmt = $pdo->query("SELECT id, firstname, lastname FROM Users ORDER BY firstname");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>





<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Contact - Dolphin CRM</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>


<a class="skip-link" href="#main-content">Skip to main content</a>

<?php include HEADER_FILE; ?>

<div class="layout">
    <?php include SIDEBAR_FILE; ?>

    <main class="main-content" id="main-content">
        <div class="page-header">
            <h1>New Contact</h1>
        </div>

        
        <p id="form-message" class="message" role="alert"></p>

      
        <p class="form-note">All fields are required. Fields marked <span aria-hidden="true">*</span> must be filled in.</p>



        <form id="new-contact-form" class="form-card">
            

            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">

            <div class="form-row">
                <div class="form-group">
                    <label for="title">Title <span class="required" aria-hidden="true">*</span></label>
                    <select id="title" name="title" required>
                        <option value="Mr">Mr</option>
                        <option value="Mrs">Mrs</option>
                        <option value="Ms">Ms</option>
                        <option value="Dr">Dr</option>
                        <option value="Prof">Prof</option>
                    </select>
                </div>
            </div>



            <div class="form-row">
                <div class="form-group">
                    <label for="firstname">First Name <span class="required" aria-hidden="true">*</span></label>
                    <input type="text" id="firstname" name="firstname" required>
                </div>


                <div class="form-group">
                    <label for="lastname">Last Name <span class="required" aria-hidden="true">*</span></label>
                    <input type="text" id="lastname" name="lastname" required>
                </div>
            </div>


            <div class="form-row">
                <div class="form-group">
                    <label for="email">Email <span class="required" aria-hidden="true">*</span></label>
                    <input type="email" id="email" name="email" required>
                </div>


                <div class="form-group">
                    <label for="telephone">Telephone <span class="required" aria-hidden="true">*</span></label>
                    <input type="text" id="telephone" name="telephone" required>
                </div>
            </div>


            <div class="form-row">
                <div class="form-group">
                    <label for="company">Company <span class="required" aria-hidden="true">*</span></label>
                    <input type="text" id="company" name="company" required>
                </div>


                <div class="form-group">
                    <label for="type">Type <span class="required" aria-hidden="true">*</span></label>
                    <select id="type" name="type" required>
                        <option value="Sales Lead">Sales Lead</option>
                        <option value="Support">Support</option>
                    </select>
                </div>
            </div>



            <div class="form-row">
                <div class="form-group">
                    <label for="assigned_to">Assigned To <span class="required" aria-hidden="true">*</span></label>
                    <select id="assigned_to" name="assigned_to" required>
                        <option value="">-- Select User --</option>
                        <?php foreach ($users as $user) { ?>
                            <option value="<?php echo $user['id']; ?>">
                                <?php echo htmlspecialchars($user['firstname'] . ' ' . $user['lastname']); ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>
            </div>


            <button type="submit" class="btn-primary">Save</button>
        </form>
    </main>
</div>



<script>



    var form = document.getElementById('new-contact-form');
    var message = document.getElementById('form-message');

    form.onsubmit = function (event) {
        event.preventDefault();

       
        var formData = new FormData(form);
        var xhr = new XMLHttpRequest();

        console.log("Submitting new contact...");

        xhr.open('POST', 'api/add_contact.php', true);

        xhr.onload = function () {
            var data = JSON.parse(xhr.responseText);

            console.log("Server responded:", data);


            if (data.success == true) {

                message.textContent = data.message;
                message.className = 'message success';
                form.reset();

            } else {
                

                message.textContent = 'Error: ' + data.message;
                message.className = 'message error';
            }
        };



        xhr.onerror = function () {
            message.textContent = 'Error: Something went wrong.';
            message.className = 'message error';
        };

        xhr.send(formData);


    };


</script>

</body>
</html>