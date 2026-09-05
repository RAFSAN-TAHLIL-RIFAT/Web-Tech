<?php
/* =====================================================================
 * model/DonorModel.php
 * MODEL LAYER - FUNCTIONALITIES
 * ---------------------------------------------------------------------
 * Four plain procedural functions (no class).
 * Rules followed in every function:
 * - $conn is always the first parameter
 * - every query runs as a prepared statement
 * - nothing is printed here; each function only RETURNS a value
 * ===================================================================== */
/* ---------------------------------------------------------------------
 * 1. saveDonor() - INSERT one new donor.
 * A new donor is always available, so is_available is fixed to 1.
 * Returns true on success, false on failure.
 * ------------------------------------------------------------------ */
function saveDonor($conn, $name, $mobile, $group, $district, $lastDate)
{
    $sql = "INSERT INTO donors
 (full_name, mobile, blood_group,
 district, last_donation_date, is_available)
 VALUES (?, ?, ?, ?, ?, 1)";
    $stmt = mysqli_prepare($conn, $sql); // compile the query first
    if (!$stmt) {
        return false; // query could not be prepared
    }
    /* "sssss" = five string values, in the same order as the ? marks.
    Binding (instead of pasting values into the SQL) is what stops
    SQL injection. */
    mysqli_stmt_bind_param(
        $stmt,
        "sssss",
        $name,
        $mobile,
        $group,
        $district,
        $lastDate
    );
    $ok = mysqli_stmt_execute($stmt); // true / false
    mysqli_stmt_close($stmt); // free the statement
    return $ok;
}
/* ---------------------------------------------------------------------
 * 2. searchDonors() - all AVAILABLE donors of one blood group in one
 * district, oldest donation first (they are the safest to call).
 * Returns an ARRAY, so the View never touches the database.
 * ------------------------------------------------------------------ */
function searchDonors($conn, $group, $district)
{
    $donors = array(); // stays empty when nothing matches
    $sql = "SELECT donor_id, full_name, mobile,
 blood_group, district, last_donation_date
 FROM donors
 WHERE blood_group = ? AND district = ? AND is_available = 1
 ORDER BY last_donation_date ASC";
    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) {
        return $donors;
    }
    mysqli_stmt_bind_param($stmt, "ss", $group, $district);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt); // statement -> result set
    /* Copy every row into the array one by one */
    while ($row = mysqli_fetch_assoc($result)) {
        $donors[] = $row;
    }
    mysqli_stmt_close($stmt);
    return $donors;
}
/* ---------------------------------------------------------------------
 * 3. countDonorsByGroup() - how many available donors of this blood
 * group exist in the whole country. Returns an integer.
 * ------------------------------------------------------------------ */
function countDonorsByGroup($conn, $group)
{
    $sql = "SELECT COUNT(*) AS total
 FROM donors
 WHERE blood_group = ? AND is_available = 1";
    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) {
        return 0;
    }
    mysqli_stmt_bind_param($stmt, "s", $group);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result); // COUNT(*) gives one row
    mysqli_stmt_close($stmt);
    return (int) $row['total']; // cast before returning
}
/* ---------------------------------------------------------------------
 * 4. markUnavailable() - the donor has just given blood, so hide him
 * from further searches. Returns true on success, false on failure.
 * ------------------------------------------------------------------ */
function markUnavailable($conn, $donorId)
{
    $sql = "UPDATE donors SET is_available = 0 WHERE donor_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) {
        return false;
    }
    mysqli_stmt_bind_param($stmt, "i", $donorId); // "i" = integer
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $ok;
}
?>