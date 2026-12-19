<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id'])) {
    echo '<p class="message error">You are not logged in.</p>';
    exit;
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
} else {
    $id = 0;
}

// Get the contact, plus the names of who it's assigned to and who created it
$stmt = $pdo->prepare("SELECT Contacts.*,
        CONCAT(assigned.firstname, ' ', assigned.lastname) AS assigned_name,
        CONCAT(creator.firstname, ' ', creator.lastname) AS creator_name
    FROM Contacts
    LEFT JOIN Users AS assigned ON Contacts.assigned_to = assigned.id
    LEFT JOIN Users AS creator ON Contacts.created_by = creator.id
    WHERE Contacts.id = ?");
$stmt->execute([$id]);
$contact = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$contact) {
    echo '<p class="message error">Contact not found.</p>';
    exit;
}

// Get the contact's notes and who wrote them
$stmt = $pdo->prepare("SELECT Notes.comment, Notes.created_at,
        CONCAT(Users.firstname, ' ', Users.lastname) AS author
    FROM Notes
    LEFT JOIN Users ON Notes.created_by = Users.id
    WHERE Notes.contact_id = ?
    ORDER BY Notes.created_at");
$stmt->execute([$id]);
$notes = $stmt->fetchAll(PDO::FETCH_ASSOC);

if ($contact['type'] == 'Sales Lead') {
    $switchText = 'Switch to Support';
} else {
    $switchText = 'Switch to Sales Lead';
}
?>

<div class="contact-header">
    <div>
        <h1><?php echo htmlspecialchars($contact['title'] . ' ' . $contact['firstname'] . ' ' . $contact['lastname']); ?></h1>
        <p class="meta">Created on <?php echo date('F j, Y', strtotime($contact['created_at'])); ?> by <?php echo htmlspecialchars($contact['creator_name']); ?></p>
        <p class="meta">Updated on <span id="updated-at"><?php echo date('F j, Y', strtotime($contact['updated_at'])); ?></span></p>
    </div>

    <div class="contact-actions">
        <button id="assign-btn" class="btn-assign">Assign to me</button>
        <button id="switch-btn" class="btn-switch"><?php echo $switchText; ?></button>
    </div>
</div>

<p id="contact-message" class="message"></p>

<div class="contact-info">
    <div>
        <p class="label">Email</p>
        <p><?php echo htmlspecialchars($contact['email']); ?></p>
    </div>
    <div>
        <p class="label">Telephone</p>
        <p><?php echo htmlspecialchars($contact['telephone']); ?></p>
    </div>
    <div>
        <p class="label">Company</p>
        <p><?php echo htmlspecialchars($contact['company']); ?></p>
    </div>
    <div>
        <p class="label">Assigned To</p>
        <p id="assigned-to"><?php echo htmlspecialchars($contact['assigned_name']); ?></p>
    </div>
</div>

<div class="notes-card">
    <h2 class="notes-header">Notes</h2>

    <div id="notes-list">
        <?php foreach ($notes as $note) { ?>
            <div class="note">
                <h4><?php echo htmlspecialchars($note['author']); ?></h4>
                <p><?php echo htmlspecialchars($note['comment']); ?></p>
                <span class="note-date"><?php echo date('F j, Y \a\t ga', strtotime($note['created_at'])); ?></span>
            </div>
        <?php } ?>
    </div>

    <form id="note-form" class="note-form">
        <label for="note-comment">Add a note about <?php echo htmlspecialchars($contact['firstname']); ?></label>
        <textarea id="note-comment"></textarea>
        <div class="note-form-footer">
            <button type="submit" class="btn-primary">Add Note</button>
        </div>
    </form>
</div>