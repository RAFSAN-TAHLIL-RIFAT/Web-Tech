<?php
/* =====================================================================
 * controller/donor.php
 * CONTROLLER LAYER
 * ---------------------------------------------------------------------
 * Receives the request, validates it, calls the Model functions and
 * finally hands the ready-made data to the View.
 * There is NO HTML and NO mysqli_* call anywhere in this file.
 * ===================================================================== */
require_once __DIR__ . '/../model/db.php'; // gives us $conn
require_once __DIR__ . '/../model/DonorModel.php'; // the four functions
/* ---------- variables that the View is going to print ---------- */
$errors = array(); // every validation message
$success = ""; // success message
$donors = array(); // rows returned by the search
$total = 0; // total available donors of the searched group
$searched = false; // did the user really press Search?
$searchGroup = ""; // keeps the search form sticky
$searchDistrict = "";
/* values typed by the user, so the form can be refilled after an error */
$old = array(
    'full_name' => '',
    'mobile' => '',
    'blood_group' => '',
    'district' => '',
    'last_donation_date' => ''
);
/* the only blood groups the portal accepts */
$allowedGroups = array('A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-');
/* =====================================================================
 * 1. "Mark Unavailable" link -> update, then REDIRECT
 * ===================================================================== */
if (
    isset($_GET['action']) && $_GET['action'] === 'unavailable'
    && isset($_GET['id'])
) {
    markUnavailable($conn, (int) $_GET['id']);
    /* Redirect back to the same page without action=... in the URL.
    Without this redirect, pressing F5 would run the same UPDATE
    again (the classic "double submit" problem). */
    $back = 'donor.php';
    if (isset($_GET['blood_group']) && isset($_GET['district'])) {
        $back .= '?blood_group=' . urlencode($_GET['blood_group'])
            . '&district=' . urlencode($_GET['district']);
    }
    header("Location: " . $back);
    exit(); // nothing must run after a redirect
}
/* =====================================================================
 * 2. Donor Registration form (POST)
 * ===================================================================== */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    /* ---- collect and clean every input ---- */
    $name = trim($_POST['full_name']);
    $mobile = trim($_POST['mobile']);
    $group = trim($_POST['blood_group']);
    $district = trim($_POST['district']);
    $lastDate = trim($_POST['last_donation_date']);
    /* remember them for the sticky form */
    $old = array(
        'full_name' => $name,
        'mobile' => $mobile,
        'blood_group' => $group,
        'district' => $district,
        'last_donation_date' => $lastDate
    );
    /* ---- rule 1: nothing may be empty ---- */
    if (
        $name === '' || $mobile === '' || $group === '' ||
        $district === '' || $lastDate === ''
    ) {
        $errors[] = "All fields are required.";
    }
    /* ---- rule 2: exactly 11 digits AND starting with 01 ---- */
    if ($mobile !== '' && !preg_match('/^01[0-9]{9}$/', $mobile)) {
        $errors[] = "Mobile must be exactly 11 digits and start with 01.";
    }
    /* ---- rule 3: the blood group must be one of the eight ---- */
    if ($group !== '' && !in_array($group, $allowedGroups)) {
        $errors[] = "Please select a valid blood group.";
    }
    /* ---- rule 4 + 5: date checks ---- */
    if ($lastDate !== '') {
        $today = strtotime(date('Y-m-d')); // today at 00:00
        $donatedOn = strtotime($lastDate);
        if ($donatedOn === false) {
            $errors[] = "Please give a valid last donation date.";
        } elseif ($donatedOn > $today) {
            $errors[] = "Last donation date cannot be a future date.";
        } else {
            /* hospital rule: the gap must be at least 90 days.
            86400 = 60 * 60 * 24 seconds in one day. */
            $daysGap = floor(($today - $donatedOn) / 86400);
            if ($daysGap < 90) {
                $errors[] = "You are not eligible to donate yet.";
            }
        }
    }
    /* ---- save only when every rule passed ---- */
    if (count($errors) === 0) {
        if (saveDonor($conn, $name, $mobile, $group, $district, $lastDate)) {
            $success = "Donor registered successfully. Thank you!";
            /* empty the form again after a successful save */
            $old = array(
                'full_name' => '',
                'mobile' => '',
                'blood_group' => '',
                'district' => '',
                'last_donation_date' => ''
            );
        } else {
            $errors[] = "Sorry, the donor could not be saved. Try again.";
        }
    }
}
/* =====================================================================
 * 3. Search Donor form (GET)
 * ===================================================================== */
if (isset($_GET['blood_group']) && isset($_GET['district'])) {
    $searchGroup = trim($_GET['blood_group']);
    $searchDistrict = trim($_GET['district']);
    if ($searchGroup !== '' && $searchDistrict !== '') {
        $searched = true;
        $donors = searchDonors($conn, $searchGroup, $searchDistrict);
        $total = countDonorsByGroup($conn, $searchGroup);
    }
}
/* =====================================================================
 * 4. Hand everything over to the View
 * ===================================================================== */
include __DIR__ . '/../view/donor.php';
?>