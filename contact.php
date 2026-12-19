<?php
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ' . LOGIN_PAGE);
    exit;
}

if (isset($_GET['id'])) {
    $contactId = intval($_GET['id']);
} else {
    $contactId = 0;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contact Details - Dolphin CRM</title>
    <link rel="stylesheet" href="assets/style.css">
    <link rel="stylesheet" href="assets/contact.css">
</head>
<body>

<?php include HEADER_FILE; ?>

<div class="layout">
    <?php include SIDEBAR_FILE; ?>

    <main class="main-content" id="main-content">
        <p>Loading contact...</p>
    </main>
</div>

<script>
    var contactId = <?php echo $contactId; ?>;

    // Show a success or error message
    function showMessage(text, isError) {
        var message = document.getElementById('contact-message');
        message.textContent = text;

        if (isError) {
            message.className = 'message error';
        } else {
            message.className = 'message success';
        }
    }

    // Load the contact details
    var xhr = new XMLHttpRequest();
    xhr.open('GET', 'api/contact_details.php?id=' + contactId, true);
    xhr.onload = function () {
        document.getElementById('main-content').innerHTML = xhr.responseText;

        if (document.getElementById('assign-btn')) {
            setUpButtons();
        }
    };
    xhr.send();

    function setUpButtons() {

        // Assign to me
        document.getElementById('assign-btn').onclick = function () {
            var request = new XMLHttpRequest();
            request.open('POST', 'api/assign_contact.php', true);
            request.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

            request.onload = function () {
                var data = JSON.parse(request.responseText);

                if (data.success) {
                    document.getElementById('assigned-to').innerHTML = data.assigned_name;
                    document.getElementById('updated-at').textContent = data.updated_at;
                    showMessage(data.message, false);
                } else {
                    showMessage(data.message, true);
                }
            };

            request.send('id=' + contactId);
        };

        // Switch between Sales Lead and Support
        document.getElementById('switch-btn').onclick = function () {
            var button = this;
            var request = new XMLHttpRequest();
            request.open('POST', 'api/switch_type.php', true);
            request.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

            request.onload = function () {
                var data = JSON.parse(request.responseText);

                if (data.success) {
                    if (data.type == 'Sales Lead') {
                        button.textContent = 'Switch to Support';
                    } else {
                        button.textContent = 'Switch to Sales Lead';
                    }
                    document.getElementById('updated-at').textContent = data.updated_at;
                    showMessage(data.message, false);
                } else {
                    showMessage(data.message, true);
                }
            };

            request.send('id=' + contactId);
        };

        // Add a note
        document.getElementById('note-form').onsubmit = function (event) {
            event.preventDefault();

            var textarea = document.getElementById('note-comment');
            var request = new XMLHttpRequest();
            request.open('POST', 'api/add_note.php', true);
            request.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

            request.onload = function () {
                var data = JSON.parse(request.responseText);

                if (data.success) {
                    var newNote = '<div class="note">';
                    newNote += '<h4>' + data.author + '</h4>';
                    newNote += '<p>' + data.comment + '</p>';
                    newNote += '<span class="note-date">' + data.date + '</span>';
                    newNote += '</div>';

                    document.getElementById('notes-list').innerHTML += newNote;
                    document.getElementById('updated-at').textContent = data.updated_at;
                    textarea.value = '';
                    showMessage(data.message, false);
                } else {
                    showMessage(data.message, true);
                }
            };

            request.send('contact_id=' + contactId + '&comment=' + encodeURIComponent(textarea.value));
        };
    }
</script>

</body>
</html>