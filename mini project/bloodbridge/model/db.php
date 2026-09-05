<?php
/* =====================================================================
 * model/db.php
 * MODEL LAYER - CONNECTION PART
 * ---------------------------------------------------------------------
 * Opens ONE MySQL connection using the procedural mysqli_* functions
 * and stores it in $conn, so that every other file of the project can
 * reuse the same connection through require_once.
 * This file prints nothing when the connection succeeds.
 * ===================================================================== */
/* ---- Local MySQL server settings (XAMPP / WAMP defaults) ---- */
$host = "localhost";
$user = "root";
$password = ""; // default XAMPP password is empty
$database = "bloodbridge_db";
/* mysqli_connect() returns a connection link, or false when it fails */
$conn = mysqli_connect($host, $user, $password, $database);
/* Stop the whole application immediately if MySQL is unreachable,
 otherwise every query below would fail with a confusing error. */
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
/* utf8mb4 lets us store any Unicode text (Bangla names, symbols) safely */
mysqli_set_charset($conn, "utf8mb4");
?>