<?php
/* =====================================================================
 * view/donor.php
 * VIEW LAYER - OUTPUT ONLY
 * ---------------------------------------------------------------------
 * This file only PRINTS the variables that the Controller prepared:
 * $errors $success $old $donors $total $searched
 * $searchGroup $searchDistrict $allowedGroups
 * No MySQL function is called here.
 * The browser always opens controller/donor.php, so every form and link
 * points to "donor.php" (the Controller), never to this file.
 * ===================================================================== */
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>BloodBridge - Donor Portal</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
        }

        fieldset {
            margin-bottom: 25px;
            padding: 15px;
        }

        legend {
            font-weight: bold;
        }

        label {
            display: inline-block;
            width: 170px;
            margin: 6px 0;
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        th,
        td {
            border: 1px solid #999;
            padding: 8px;
            text-align: left;
        }

        th {
            background: #f2f2f2;
        }

        .success {
            color: green;
            font-weight: bold;
        }

        .error {
            color: red;
        }
    </style>
</head>

<body>
    <h2>BloodBridge - Blood Donor Portal</h2>
    <!-- ---------- success / error messages ---------- -->
    <?php if ($success !== ""): ?>
        <p class="success"><?php echo htmlspecialchars($success); ?></p>
    <?php endif; ?>
    <?php if (count($errors) > 0): ?>
        <ul class="error">
            <?php foreach ($errors as $error): ?>
                <li><?php echo htmlspecialchars($error); ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
    <!-- ---------- 1. Donor Registration form (POST) ---------- -->
    <fieldset>
        <legend>Donor Registration</legend>
        <form action="donor.php" method="post">
            <label for="full_name">Full Name</label>
            <input type="text" id="full_name" name="full_name"
                value="<?php echo htmlspecialchars($old['full_name']); ?>"><br>
            <label for="mobile">Mobile</label>
            <input type="text" id="mobile" name="mobile" maxlength="11"
                value="<?php echo htmlspecialchars($old['mobile']); ?>"><br>
            <label for="blood_group">Blood Group</label>
            <select id="blood_group" name="blood_group">
                <option value="">-- Select --</option>
                <?php foreach ($allowedGroups as $bg): ?>
                    <option value="<?php echo htmlspecialchars($bg); ?>" <?php if ($old['blood_group'] === $bg)
                           echo 'selected'; ?>>
                        <?php echo htmlspecialchars($bg); ?>
                    </option>
                <?php endforeach; ?>
            </select><br>
            <label for="district">District</label>
            <input type="text" id="district" name="district"
                value="<?php echo htmlspecialchars($old['district']); ?>"><br>
            <label for="last_date">Last Donation Date</label>
            <input type="date" id="last_date" name="last_donation_date" value="<?php
            echo htmlspecialchars($old['last_donation_date']); ?>">
            <br><br>
            <button type="submit">Register</button>
        </form>
    </fieldset>
    <!-- ---------- 2. Search Donor form (GET) ---------- -->
    <fieldset>
        <legend>Search Donor</legend>
        <form action="donor.php" method="get">
            <label for="search_group">Blood Group</label>
            <select id="search_group" name="blood_group">
                <option value="">-- Select --</option>
                <?php foreach ($allowedGroups as $bg): ?>
                    <option value="<?php echo htmlspecialchars($bg); ?>" <?php if ($searchGroup === $bg)
                           echo 'selected'; ?>>
                        <?php echo htmlspecialchars($bg); ?>
                    </option>
                <?php endforeach; ?>
            </select><br>
            <label for="search_district">District</label>
            <input type="text" id="search_district" name="district"
                value="<?php echo htmlspecialchars($searchDistrict); ?>">
            <br><br>
            <button type="submit">Search</button>
        </form>
    </fieldset>
    <!-- ---------- 3. Search result ---------- -->
    <?php if ($searched): ?>
        <p><strong>Total available
                <?php echo htmlspecialchars($searchGroup); ?>
                donors:
                <?php echo $total; ?>
            </strong></p>
        <?php if (count($donors) === 0): ?>
            <p>No donor found.</p>
        <?php else: ?>
            <table>
                <tr>
                    <th>SL</th>
                    <th>Full Name</th>
                    <th>Mobile</th>
                    <th>Blood Group</th>
                    <th>District</th>
                    <th>Days Since Last Donation</th>
                    <th>Action</th>
                </tr>
                <?php $sl = 1; ?>
                <?php foreach ($donors as $donor): ?>
                    <?php
                    /* how many days ago did this donor give blood? */
                    $last = strtotime($donor['last_donation_date']);
                    $days = floor((strtotime(date('Y-m-d')) - $last) / 86400);
                    /* the link carries the current search back, so the list is
                    still on screen after the redirect */
                    $link = 'donor.php?action=unavailable'
                        . '&id=' . (int) $donor['donor_id']
                        . '&blood_group=' . urlencode($searchGroup)
                        . '&district=' . urlencode($searchDistrict);
                    ?>
                    <tr>
                        <td>
                            <?php echo $sl++; ?>
                        </td>
                        <td>
                            <?php echo htmlspecialchars($donor['full_name']); ?>
                        </td>
                        <td>
                            <?php echo htmlspecialchars($donor['mobile']); ?>
                        </td>
                        <td>
                            <?php echo htmlspecialchars($donor['blood_group']); ?>
                        </td>
                        <td>
                            <?php echo htmlspecialchars($donor['district']); ?>
                        </td>
                        <td>
                            <?php echo $days; ?>
                        </td>
                        <td><a href="<?php echo htmlspecialchars($link); ?>">
                                Mark Unavailable</a></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php endif; ?>
    <?php endif; ?>
</body>

</html>