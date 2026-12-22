<?php // start of PHP code
require 'config.php'; // load the connection and escape functions
if (!in_array($_SERVER['REMOTE_ADDR'], ['127.0.0.1', '::1'], true)) { http_response_code(403); exit('Admin only.'); } // member data: this computer only
$rows = db_connect()->query('SELECT m.full_name, m.email, m.phone, p.name AS plan, m.message, m.created_at FROM members m JOIN plans p ON p.id = m.plan_id ORDER BY m.id DESC'); // newest first, with plan name
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml" lang="en" xml:lang="en"> <!-- XHTML root -->
<head><meta charset="UTF-8" /><title>Members | IronPulse</title><link rel="stylesheet" href="style.css" /></head> <!-- settings, title, design -->
<body> <!-- visible page -->
  <section><div class="container table-wrap"><h2>Sign-up requests</h2> <!-- heading -->
    <table> <!-- members table -->
      <tr><th>Name</th><th>Email</th><th>Phone</th><th>Plan</th><th>Message</th><th>Date</th></tr> <!-- column titles -->
      <?php foreach ($rows as $row): ?> <!-- one row per member -->
        <tr><?php foreach ($row as $cell): ?><td><?= e((string) $cell) ?></td><?php endforeach; ?></tr> <!-- escaped cells -->
      <?php endforeach; ?> <!-- end of rows -->
    </table> <!-- end of table -->
  </div></section> <!-- close layout -->
</body> <!-- end of page -->
</html> <!-- end of document -->
