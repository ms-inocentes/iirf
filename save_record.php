<?php
// save_record.php
// Handles the IIR-101 form submission and writes it across all 6 related tables.

require_once 'db_connect.php';

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

// Small helper: returns trimmed POST value or null if empty, so blank optional
// fields get stored as NULL instead of an empty string.
function val($key, $default = null) {
    if (!isset($_POST[$key]) || $_POST[$key] === '') {
        return $default;
    }
    return trim($_POST[$key]);
}

// Checkboxes don't send anything when unchecked, so default explicitly to 'No'.
function checkbox_val($key) {
    return isset($_POST[$key]) ? 'Yes' : 'No';
}

$conn->begin_transaction();

try {
    // ---------------------------------------------------------
    // 1. STUDENT (main record)
    // ---------------------------------------------------------
    $StudentID         = val('StudentID');
    if (!$StudentID) {
        throw new Exception("Student ID is required.");
    }

    $EntryDate            = val('EntryDate');
    $Name                  = val('Name');
    $Gender                 = val('Gender');
    $Age                     = val('Age');
    $CivilStatus              = val('CivilStatus');
    $Course                    = val('Course');
    $Year                        = val('Year');
    $Section                      = val('Section');
    $Religion                      = val('Religion');
    $Birthdate                      = val('Birthdate');
    $Birthplace                      = val('Birthplace');
    $Height_m                         = val('Height_m');
    $Weight_kg                         = val('Weight_kg');
    $CityAddress                        = val('CityAddress');
    $ProvincialAddress                   = val('ProvincialAddress');
    $EmailAddress                         = val('EmailAddress');
    $MobileNum                             = val('MobileNum');
    $TelephoneNum                           = val('TelephoneNum');
    $HSGenAve                                = val('HSGenAve');
    $FinancesSchool                           = val('FinancesSchool');
    $EC_Name                                   = val('EC_Name');
    $EC_Address                                 = val('EC_Address');
    $EC_Relationship                             = val('EC_Relationship');
    $EC_ContactNum                                = val('EC_ContactNum');
    $NatureOfSchooling                             = val('NatureOfSchooling');
    $Parents_MaritalRS                              = val('Parents_MaritalRS');
    $NoOfSiblings                                    = val('NoOfSiblings');
    $OrdinalPosition                                  = val('OrdinalPosition');
    $NoOfSiblingsEmployed                              = val('NoOfSiblingsEmployed');
    $SiblingsSupportFam                                 = val('SiblingsSupportFam', 'No');
    $SiblingsSupportStudies                              = val('SiblingsSupportStudies', 'No');
    $SiblingsSupportOwnFam                                = val('SiblingsSupportOwnFam', 'No');
    $WeeklyAllowance                                       = val('WeeklyAllowance');
    $TotalMonthlyIncome                                     = val('TotalMonthlyIncome');
    $QuietPlaceToStudy                                       = val('QuietPlaceToStudy', 'No');
    $ShareRoom                                                = val('ShareRoom', 'No');
    $ShareRoomWith                                             = val('ShareRoomWith');
    $ResidenceWhileStudying                                     = val('ResidenceWhileStudying');

    // Checkboxes: unchecked boxes send nothing, so use checkbox_val()
    $VisionProb     = checkbox_val('VisionProb');
    $HearingProb    = checkbox_val('HearingProb');
    $SpeechProb     = checkbox_val('SpeechProb');
    $GenHealthProb  = checkbox_val('GenHealthProb');

    $sql = "INSERT INTO student (
                StudentID, Date, Name, Gender, Age, CivilStatus, Course, Year, Section,
                Religion, Birthdate, Birthplace, Height_m, Weight_kg, CityAddress,
                ProvincialAddress, EmailAddress, MobileNum, TelephoneNum, HSGenAve,
                FinancesSchool, EC_Name, EC_Address, EC_Relationship, EC_ContactNum,
                NatureOfSchooling, Parents_MaritalRS, NoOfSiblings, OrdinalPosition,
                NoOfSiblingsEmployed, SiblingsSupportFam, SiblingsSupportStudies,
                SiblingsSupportOwnFam, WeeklyAllowance, TotalMonthlyIncome,
                QuietPlaceToStudy, ShareRoom, ShareRoomWith, ResidenceWhileStudying,
                VisionProb, HearingProb, SpeechProb, GenHealthProb
            ) VALUES (
                ?, ?, ?, ?, ?, ?, ?, ?, ?,
                ?, ?, ?, ?, ?, ?,
                ?, ?, ?, ?, ?,
                ?, ?, ?, ?, ?,
                ?, ?, ?, ?,
                ?, ?, ?,
                ?, ?, ?,
                ?, ?, ?, ?,
                ?, ?, ?, ?
            )";

    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        throw new Exception("Prepare failed (student): " . $conn->error);
    }

    $stmt->bind_param(
        str_repeat("s", 43),
        $StudentID, $EntryDate, $Name, $Gender, $Age, $CivilStatus, $Course, $Year, $Section,
        $Religion, $Birthdate, $Birthplace, $Height_m, $Weight_kg, $CityAddress,
        $ProvincialAddress, $EmailAddress, $MobileNum, $TelephoneNum, $HSGenAve,
        $FinancesSchool, $EC_Name, $EC_Address, $EC_Relationship, $EC_ContactNum,
        $NatureOfSchooling, $Parents_MaritalRS, $NoOfSiblings, $OrdinalPosition,
        $NoOfSiblingsEmployed, $SiblingsSupportFam, $SiblingsSupportStudies,
        $SiblingsSupportOwnFam, $WeeklyAllowance, $TotalMonthlyIncome,
        $QuietPlaceToStudy, $ShareRoom, $ShareRoomWith, $ResidenceWhileStudying,
        $VisionProb, $HearingProb, $SpeechProb, $GenHealthProb
    );

    if (!$stmt->execute()) {
        // Most common cause here: StudentID already exists (PK violation)
        throw new Exception("Could not save student record: " . $stmt->error);
    }
    $stmt->close();

    // ---------------------------------------------------------
    // 2. EDU_BACKGROUND (Elementary + High School rows)
    // ---------------------------------------------------------
    $edu_levels   = $_POST['edu_level'] ?? [];
    $edu_schools  = $_POST['edu_school'] ?? [];
    $edu_address  = $_POST['edu_address'] ?? [];
    $edu_years    = $_POST['edu_year'] ?? [];
    $edu_sectors  = $_POST['edu_sector'] ?? [];

    $eduStmt = $conn->prepare(
        "INSERT INTO edu_background (StudentID, Level, School_Graduated, School_Address, Sector, YearGraduated)
         VALUES (?, ?, ?, ?, ?, ?)"
    );

    for ($i = 0; $i < count($edu_levels); $i++) {
        $school = trim($edu_schools[$i] ?? '');
        // Skip rows the user left completely blank
        if ($school === '') {
            continue;
        }
        $level   = $edu_levels[$i];
        $address = trim($edu_address[$i] ?? '') ?: null;
        $year    = trim($edu_years[$i] ?? '') ?: null;
        $sector  = $edu_sectors[$i] ?? null;

        $eduStmt->bind_param("ssssss", $StudentID, $level, $school, $address, $sector, $year);
        if (!$eduStmt->execute()) {
            throw new Exception("Could not save education record: " . $eduStmt->error);
        }
    }
    $eduStmt->close();

    // ---------------------------------------------------------
    // 3. PARENTS (Father + Mother rows)
    // ---------------------------------------------------------
    $p_relationship = $_POST['parent_relationship'] ?? [];
    $p_name         = $_POST['parent_name'] ?? [];
    $p_age          = $_POST['parent_age'] ?? [];
    $p_status       = $_POST['parent_status'] ?? [];
    $p_occupation   = $_POST['parent_occupation'] ?? [];
    $p_education    = $_POST['parent_education'] ?? [];

    $parentStmt = $conn->prepare(
        "INSERT INTO parents (StudentID, Parents_Name, Relationship, Parents_Age, Parents_EducAttainment, Parents_Occupation, Parents_VitalStatus)
         VALUES (?, ?, ?, ?, ?, ?, ?)"
    );

    for ($i = 0; $i < count($p_relationship); $i++) {
        $pname = trim($p_name[$i] ?? '');
        // Skip if the name field was left blank (e.g. they only filled in one parent)
        if ($pname === '') {
            continue;
        }
        $relationship = $p_relationship[$i];
        $age          = trim($p_age[$i] ?? '') ?: null;
        $status       = $p_status[$i] ?? null;
        $occupation   = trim($p_occupation[$i] ?? '') ?: null;
        $education    = trim($p_education[$i] ?? '') ?: null;

        $parentStmt->bind_param("sssssss", $StudentID, $pname, $relationship, $age, $education, $occupation, $status);
        if (!$parentStmt->execute()) {
            throw new Exception("Could not save parent record: " . $parentStmt->error);
        }
    }
    $parentStmt->close();

    // ---------------------------------------------------------
    // 4. MED_CONSULTATIONS (dynamic rows — a student can have
    //    multiple consultations over time)
    // ---------------------------------------------------------
    $consult_types    = $_POST['consult_type'] ?? [];
    $consult_purposes = $_POST['consult_purpose'] ?? [];
    $consult_dates    = $_POST['consult_date'] ?? [];

    $medStmt = $conn->prepare(
        "INSERT INTO med_consultations (StudentID, PrevConsult, ConsultDate, ConsultPurpose)
         VALUES (?, ?, ?, ?)"
    );

    for ($i = 0; $i < count($consult_types); $i++) {
        $ctype    = trim($consult_types[$i] ?? '');
        $cpurpose = trim($consult_purposes[$i] ?? '');
        $cdate    = trim($consult_dates[$i] ?? '');

        // Skip rows the user left completely blank
        if ($ctype === '' && $cpurpose === '' && $cdate === '') {
            continue;
        }

        $ctype    = $ctype !== '' ? $ctype : null;
        $cpurpose = $cpurpose !== '' ? $cpurpose : null;
        $cdate    = $cdate !== '' ? $cdate : null;

        $medStmt->bind_param("ssss", $StudentID, $ctype, $cdate, $cpurpose);
        if (!$medStmt->execute()) {
            throw new Exception("Could not save medical consultation record: " . $medStmt->error);
        }
    }
    $medStmt->close();

    // ---------------------------------------------------------
    // 5. TEST_RESULTS (dynamic rows) + TESTS lookup table
    // ---------------------------------------------------------
    $test_names      = $_POST['test_name'] ?? [];
    $test_descs      = $_POST['test_desc'] ?? [];
    $test_dates      = $_POST['test_date'] ?? [];
    $test_raw        = $_POST['test_raw'] ?? [];
    $test_percentile = $_POST['test_percentile'] ?? [];

    // Ensure the test exists in the lookup table first (FK requirement),
    // then insert the result row.
    $testLookupStmt = $conn->prepare(
        "INSERT INTO tests (TestName, TestDesc) VALUES (?, ?)
         ON DUPLICATE KEY UPDATE TestDesc = COALESCE(VALUES(TestDesc), TestDesc)"
    );
    $testResultStmt = $conn->prepare(
        "INSERT INTO test_results (StudentID, TestName, TestDate, RawScore, PercentileRank)
         VALUES (?, ?, ?, ?, ?)"
    );

    for ($i = 0; $i < count($test_names); $i++) {
        $tname = trim($test_names[$i] ?? '');
        if ($tname === '') {
            continue;
        }
        $tdesc = trim($test_descs[$i] ?? '') ?: null;
        $tdate = trim($test_dates[$i] ?? '') ?: null;
        $traw  = trim($test_raw[$i] ?? '') ?: null;
        $tperc = trim($test_percentile[$i] ?? '') ?: null;

        $testLookupStmt->bind_param("ss", $tname, $tdesc);
        $testLookupStmt->execute();

        $testResultStmt->bind_param("sssss", $StudentID, $tname, $tdate, $traw, $tperc);
        if (!$testResultStmt->execute()) {
            throw new Exception("Could not save test result: " . $testResultStmt->error);
        }
    }
    $testLookupStmt->close();
    $testResultStmt->close();

    // ---------------------------------------------------------
    // All good — commit everything together
    // ---------------------------------------------------------
    $conn->commit();
    header('Location: index.php?success=1');
    exit;

} catch (Exception $e) {
    $conn->rollback();
    header('Location: index.php?error=' . urlencode($e->getMessage()));
    exit;
} finally {
    $conn->close();
}
