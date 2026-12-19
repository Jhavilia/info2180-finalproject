<?php

require_once '../config.php';

if (!isset($_SESSION[SESSION_USER])) {
    echo 'User not logged in.';
    exit;
}
require_once '../' . DB_FILE;




if (isset($_GET['filter'])) {
    $filter = $_GET['filter'];

}else{
    $filter = 'all';
}



if ($filter != 'sales' && $filter != 'support' && $filter != 'mine') {
    $filter = 'all';
}

if ($filter == 'sales') {
    $sql = "SELECT id, title, firstname, lastname, email, company, type FROM Contacts WHERE type = 'Sales Lead' ORDER BY created_at DESC";
    $stmt = $pdo->query($sql);


} else if ($filter == 'support') {
    $sql = "SELECT id, title, firstname, lastname, email, company, type FROM Contacts WHERE type = 'Support' ORDER BY created_at DESC";
    $stmt = $pdo->query($sql);


} else if ($filter == 'mine') {
    
    $sql = "SELECT id, title, firstname, lastname, email, company, type FROM Contacts WHERE assigned_to = ? ORDER BY created_at DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$_SESSION[SESSION_USER]]);


} else {
    $sql = "SELECT id, title, firstname, lastname, email, company, type FROM Contacts ORDER BY created_at DESC";
    $stmt = $pdo->query($sql);
}




$contacts = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (count($contacts) == 0) {
    echo '<tr><td colspan="5">No contacts found.</td></tr>';
    exit;
}




foreach ($contacts as $contact) {
    $fullName = $contact['title'] . ' ' . $contact['firstname'] . ' ' . $contact['lastname'];

    if ($contact['type'] == 'Sales Lead') {
        $badge = 'badge sales-lead';
    } else {
        $badge = 'badge support';
    }

    
    $viewLabel = 'View contact ' . $fullName;

    
    echo '<tr>';
    echo '<td>' . htmlspecialchars($fullName) . '</td>';
    echo '<td>' . htmlspecialchars($contact['email']) . '</td>';
    echo '<td>' . htmlspecialchars($contact['company']) . '</td>';
    echo '<td><span class="' . $badge . '">' . htmlspecialchars($contact['type']) . '</span></td>';
    echo '<td><a class="view-link" href="' . CONTACT_PAGE . '?id=' . $contact['id'] . '" aria-label="' . htmlspecialchars($viewLabel) . '">View</a></td>';
    echo '</tr>';
}