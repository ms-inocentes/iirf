<!DOCTYPE html><html class="light" lang="en" style=""><head>
<meta charset="utf-8">
<meta content="width=device-width, initial-scale=1.0" name="viewport">
<title>Individual Inventory Record (IIR-101) | Institutional Records System</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@400;500;600;700&amp;display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet">
<style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .form-section-spine {
            border-left: 4px solid #af101a;
        }
        input:focus, select:focus, textarea:focus {
            outline: none !important;
            border-color: #fec330 !important;
            box-shadow: 0 0 0 2px rgba(254, 195, 48, 0.2);
        }
        .section-anchor {
            scroll-margin-top: 100px;
        }
    </style>
<script id="tailwind-config">
        tailwind.config = {
          darkMode: "class",
          theme: {
            extend: {
              "colors": {
                      "primary-fixed-dim": "#ffb3ac",
                      "inverse-primary": "#ffb3ac",
                      "surface-tint": "#ba1a20",
                      "surface-bright": "#f3faff",
                      "on-background": "#071e27",
                      "on-surface": "#071e27",
                      "primary-fixed": "#ffdad6",
                      "outline-variant": "#e4beba",
                      "on-error-container": "#93000a",
                      "on-tertiary-fixed": "#001f2a",
                      "on-tertiary-container": "#e9f7ff",
                      "on-primary-fixed-variant": "#930010",
                      "on-primary": "#ffffff",
                      "primary": "#af101a",
                      "tertiary-fixed": "#bee9ff",
                      "surface": "#f3faff",
                      "secondary": "#795900",
                      "secondary-fixed-dim": "#f8bd2a",
                      "primary-container": "#d32f2f",
                      "on-error": "#ffffff",
                      "surface-container": "#dbf1fe",
                      "surface-dim": "#c7dde9",
                      "on-secondary-fixed": "#261a00",
                      "secondary-container": "#fec330",
                      "error": "#ba1a1a",
                      "background": "#f3faff",
                      "tertiary": "#005f7b",
                      "on-tertiary-fixed-variant": "#004d65",
                      "surface-container-highest": "#cfe6f2",
                      "on-primary-container": "#fff2f0",
                      "on-secondary": "#ffffff",
                      "inverse-surface": "#1e333c",
                      "on-secondary-container": "#6f5100",
                      "outline": "#8f6f6c",
                      "on-surface-variant": "#5b403d",
                      "surface-container-lowest": "#ffffff",
                      "on-tertiary": "#ffffff",
                      "surface-container-high": "#d5ecf8",
                      "secondary-fixed": "#ffdfa0",
                      "on-primary-fixed": "#410003",
                      "tertiary-container": "#00799c",
                      "tertiary-fixed-dim": "#7bd1f8",
                      "on-secondary-fixed-variant": "#5c4300",
                      "inverse-on-surface": "#dff4ff",
                      "surface-variant": "#cfe6f2",
                      "surface-container-low": "#e6f6ff",
                      "error-container": "#ffdad6"
              },
              "borderRadius": {
                      "DEFAULT": "0.125rem",
                      "lg": "0.25rem",
                      "xl": "0.5rem",
                      "full": "0.75rem"
              },
              "spacing": {
                      "section-gap": "64px",
                      "margin-desktop": "32px",
                      "input-gap": "20px",
                      "container-max": "800px",
                      "unit": "6px",
                      "margin-mobile": "16px",
                      "gutter": "24px"
              },
              "fontFamily": {
                      "label-md": ["Public Sans"],
                      "headline-lg-mobile": ["Public Sans"],
                      "headline-xl": ["Public Sans"],
                      "body-md": ["Public Sans"],
                      "body-lg": ["Public Sans"],
                      "label-bold": ["Public Sans"],
                      "headline-md": ["Public Sans"],
                      "headline-lg": ["Public Sans"]
              },
              "fontSize": {
                      "label-md": ["12px", {"lineHeight": "16px", "fontWeight": "500"}],
                      "headline-lg-mobile": ["20px", {"lineHeight": "28px", "fontWeight": "600"}],
                      "headline-xl": ["32px", {"lineHeight": "40px", "letterSpacing": "-0.02em", "fontWeight": "700"}],
                      "body-md": ["14px", {"lineHeight": "20px", "fontWeight": "400"}],
                      "body-lg": ["16px", {"lineHeight": "24px", "fontWeight": "400"}],
                      "label-bold": ["12px", {"lineHeight": "16px", "fontWeight": "700"}],
                      "headline-md": ["20px", {"lineHeight": "28px", "fontWeight": "600"}],
                      "headline-lg": ["24px", {"lineHeight": "32px", "fontWeight": "600"}]
              }
            },
          },
        }
    </script>
</head>
<body class="bg-background text-on-surface font-body-md selection:bg-secondary-container selection:text-on-secondary-container" data-mode="connect">

<?php
// Display a success or error banner if redirected back from save_record.php
$flash_success = isset($_GET['success']) && $_GET['success'] === '1';
$flash_error   = isset($_GET['error']) ? $_GET['error'] : null;
?>

<!-- TopAppBar Shared Component -->
<header class="bg-surface dark:bg-inverse-surface border-b border-outline-variant dark:border-outline flex justify-between items-center px-margin-desktop w-full h-16 z-50 fixed top-0">
<div class="flex items-center gap-4">
<h1 class="font-headline-lg text-headline-lg text-primary dark:text-inverse-primary font-bold leading-tight">Individual Inventory Record Form</h1>
</div>
</header>
<!-- SideNavBar Shared Component (Condensed) -->
<nav class="hidden lg:flex flex-col fixed left-0 top-16 bottom-0 z-40 bg-surface-container-low dark:bg-inverse-surface border-r border-outline-variant dark:border-outline h-full w-20 hover:w-64 transition-all duration-300 group overflow-hidden">
<div class="p-4 border-b border-outline-variant flex justify-center group-hover:justify-start">
<div class="w-12 h-12 bg-primary rounded flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-white" style="font-variation-settings: &quot;FILL&quot; 1;">account_balance</span>
</div>
<div class="ml-3 hidden group-hover:block whitespace-nowrap overflow-hidden">
<p class="font-headline-md text-primary font-bold">Registrar</p>
<p class="text-[10px] uppercase tracking-wider text-on-surface-variant font-bold">Official Records</p>
</div>
</div>
<div class="flex-1 py-4">
<a class="flex items-center gap-4 px-6 py-4 text-on-surface-variant hover:text-on-surface hover:bg-surface-container transition-colors font-label-bold" href="index.php">
<span class="material-symbols-outlined">dashboard</span>
<span class="hidden group-hover:inline">Dashboard</span>
</a>
<a class="flex items-center gap-4 px-6 py-4 text-primary bg-surface-container-high font-label-bold border-r-4 border-primary" href="form.php">
<span class="material-symbols-outlined">description</span>
<span class="hidden group-hover:inline">IIR-101 Form</span>
</a>
</div>
</nav>
<!-- Main Content Canvas - Centralized Column -->
<main class="lg:pl-20 pt-16 min-h-screen transition-all duration-300">
<div class="max-w-[800px] mx-auto px-margin-mobile md:px-0 py-12">
<!-- Page Header Focused -->
<div class="mb-12 text-center">
<div class="inline-flex items-center gap-2 px-4 py-1 border border-primary text-primary font-bold text-xs uppercase tracking-widest rounded-full mb-4 bg-transparent">
                    Form IIR-101
                </div>
<h2 class="font-headline-xl text-headline-xl text-on-background mb-4">Individual Inventory Record</h2>
<p class="text-body-lg text-on-surface-variant mx-auto max-w-xl">Comprehensive data collection for student development and institutional assessment. Please provide accurate information to complete your profile.</p>

<?php if ($flash_success): ?>
<div class="mt-6 p-4 bg-green-50 border border-green-300 text-green-800 rounded font-bold">
    Record submitted successfully. Thank you.
</div>
<?php endif; ?>
<?php if ($flash_error): ?>
<div class="mt-6 p-4 bg-red-50 border border-red-300 text-red-800 rounded font-bold">
    There was a problem saving your record: <?php echo htmlspecialchars($flash_error); ?>
</div>
<?php endif; ?>

</div>

<!-- Focused Form Modules -->
<form class="space-y-section-gap" action="save_record.php" method="POST">

<!-- 1. STUDENT PROFILE -->
<section class="section-anchor bg-white border border-outline-variant p-10 shadow-sm rounded-lg" id="student-profile">
<div class="form-section-spine pl-6 mb-8">
<h3 class="font-headline-lg text-headline-lg text-primary uppercase tracking-tight">1. Student Profile</h3>
<p class="text-body-md text-on-surface-variant">Core identification and personal details.</p>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 gap-input-gap">
<div class="flex flex-col gap-unit">
<label class="font-label-bold text-label-bold text-on-surface">Student ID</label>
<input class="border border-outline-variant p-3 text-body-md bg-white rounded" name="StudentID" maxlength="8" placeholder="2024XXXX" type="text" required>
</div>
<div class="flex flex-col gap-unit">
<label class="font-label-bold text-label-bold text-on-surface">Date of Entry</label>
<input class="border border-outline-variant p-3 text-body-md bg-white rounded" name="EntryDate" type="date">
</div>
<div class="md:col-span-2 flex flex-col gap-unit">
<label class="font-label-bold text-label-bold text-on-surface">Full Name (Last, First, Middle)</label>
<input class="border border-outline-variant p-3 text-body-md bg-white rounded" name="Name" maxlength="30" placeholder="e.g., Dela Cruz, Juan Santos" type="text" required>
</div>
<div class="flex flex-col gap-unit">
<label class="font-label-bold text-label-bold text-on-surface">Gender</label>
<select class="border border-outline-variant p-3 text-body-md bg-white rounded" name="Gender" required>
<option value="">Select Gender</option>
<option value="M">Male</option>
<option value="F">Female</option>
<option value="O">Other / Prefer not to say</option>
</select>
</div>
<div class="flex flex-col gap-unit">
<label class="font-label-bold text-label-bold text-on-surface">Age</label>
<input class="border border-outline-variant p-3 text-body-md bg-white rounded" name="Age" min="17" type="number" required>
</div>
<div class="flex flex-col gap-unit">
<label class="font-label-bold text-label-bold text-on-surface">Civil Status</label>
<select class="border border-outline-variant p-3 text-body-md bg-white rounded" name="CivilStatus">
<option value="S">Single</option>
<option value="M">Married</option>
<option value="SE">Separated</option>
<option value="W">Widowed</option>
</select>
</div>
<div class="flex flex-col gap-unit">
<label class="font-label-bold text-label-bold text-on-surface">Course</label>
<input class="border border-outline-variant p-3 text-body-md bg-white rounded" name="Course" maxlength="10" type="text" required>
</div>
<div class="grid grid-cols-2 gap-input-gap">
<div class="flex flex-col gap-unit">
<label class="font-label-bold text-label-bold text-on-surface">Year</label>
<select class="border border-outline-variant p-3 text-body-md bg-white rounded" name="Year" required>
<option value="1">1</option>
<option value="2">2</option>
<option value="3">3</option>
<option value="4">4</option>
<option value="5">5</option>
</select>
</div>
<div class="flex flex-col gap-unit">
<label class="font-label-bold text-label-bold text-on-surface">Section</label>
<input class="border border-outline-variant p-3 text-body-md bg-white rounded" name="Section" maxlength="2" type="text" required>
</div>
</div>
<div class="flex flex-col gap-unit">
<label class="font-label-bold text-label-bold text-on-surface">Religion</label>
<input class="border border-outline-variant p-3 text-body-md bg-white rounded" name="Religion" maxlength="50" type="text">
</div>
<div class="flex flex-col gap-unit">
<label class="font-label-bold text-label-bold text-on-surface">Birthdate</label>
<input class="border border-outline-variant p-3 text-body-md bg-white rounded" name="Birthdate" type="date">
</div>
<div class="flex flex-col gap-unit">
<label class="font-label-bold text-label-bold text-on-surface">Birthplace</label>
<input class="border border-outline-variant p-3 text-body-md bg-white rounded" name="Birthplace" maxlength="20" type="text">
</div>
<div class="grid grid-cols-2 gap-input-gap">
<div class="flex flex-col gap-unit">
<label class="font-label-bold text-label-bold text-on-surface">Height (m)</label>
<input class="border border-outline-variant p-3 text-body-md bg-white rounded" name="Height_m" placeholder="e.g., 175 (in cm/whole units)" type="number">
</div>
<div class="flex flex-col gap-unit">
<label class="font-label-bold text-label-bold text-on-surface">Weight (kg)</label>
<input class="border border-outline-variant p-3 text-body-md bg-white rounded" name="Weight_kg" placeholder="65" type="number">
</div>
</div>
<div class="md:col-span-2 space-y-6 pt-4">
<div class="flex flex-col gap-unit">
<label class="font-label-bold text-label-bold text-on-surface">City Address</label>
<textarea class="border border-outline-variant p-3 text-body-md bg-white rounded" name="CityAddress" rows="3" maxlength="30"></textarea>
</div>
<div class="flex flex-col gap-unit">
<label class="font-label-bold text-label-bold text-on-surface">Provincial Address</label>
<textarea class="border border-outline-variant p-3 text-body-md bg-white rounded" name="ProvincialAddress" rows="3" maxlength="30"></textarea>
</div>
</div>
<div class="flex flex-col gap-unit">
<label class="font-label-bold text-label-bold text-on-surface">Email Address</label>
<input class="border border-outline-variant p-3 text-body-md bg-white rounded" name="EmailAddress" maxlength="50" type="email" required>
</div>
<div class="flex flex-col gap-unit">
<label class="font-label-bold text-label-bold text-on-surface">Mobile Number</label>
<input class="border border-outline-variant p-3 text-body-md bg-white rounded" name="MobileNum" maxlength="11" type="tel" required>
</div>
<div class="flex flex-col gap-unit">
<label class="font-label-bold text-label-bold text-on-surface">Telephone Number</label>
<input class="border border-outline-variant p-3 text-body-md bg-white rounded" name="TelephoneNum" maxlength="10" type="tel">
</div>
</div>
</section>

<!-- 2. EDUCATIONAL BACKGROUND -->
<section class="section-anchor bg-white border border-outline-variant p-10 shadow-sm rounded-lg" id="educational-background">
<div class="form-section-spine pl-6 mb-8">
<h3 class="font-headline-lg text-headline-lg text-primary uppercase tracking-tight">2. Educational Background</h3>
<p class="text-body-md text-on-surface-variant">Previous academic performance and institutions.</p>
</div>
<div class="space-y-6">
<div class="overflow-hidden border border-outline-variant rounded">
<table class="w-full text-left border-collapse">
<thead>
<tr class="bg-surface-container-low border-b border-outline-variant">
<th class="p-4 font-label-bold text-label-bold">Level</th>
<th class="p-4 font-label-bold text-label-bold">School Graduated</th>
<th class="p-4 font-label-bold text-label-bold">School Address</th>
<th class="p-4 font-label-bold text-label-bold">Year Graduated</th>
<th class="p-4 font-label-bold text-label-bold">Sector</th>
</tr>
</thead>
<tbody class="text-body-md">
<tr class="border-b border-outline-variant hover:bg-surface-container-low/50">
<td class="p-4 font-bold bg-surface-container-low/20">
    Elementary
    <input type="hidden" name="edu_level[]" value="E">
</td>
<td class="p-2"><input class="w-full border-none bg-transparent focus:ring-0 p-2" name="edu_school[]" type="text"></td>
<td class="p-2"><input class="w-full border-none bg-transparent focus:ring-0 p-2" name="edu_address[]" type="text"></td>
<td class="p-2"><input class="w-full border-none bg-transparent focus:ring-0 p-2" name="edu_year[]" type="number"></td>
<td class="p-2">
<select class="w-full border-none bg-transparent focus:ring-0 p-2" name="edu_sector[]">
<option value="Public">Public</option>
<option value="Private">Private</option>
</select>
</td>
</tr>
<tr class="border-b border-outline-variant bg-surface-container-lowest hover:bg-surface-container-low/50">
<td class="p-4 font-bold bg-surface-container-low/20">
    High School
    <input type="hidden" name="edu_level[]" value="HS">
</td>
<td class="p-2"><input class="w-full border-none bg-transparent focus:ring-0 p-2" name="edu_school[]" type="text"></td>
<td class="p-2"><input class="w-full border-none bg-transparent focus:ring-0 p-2" name="edu_address[]" type="text"></td>
<td class="p-2"><input class="w-full border-none bg-transparent focus:ring-0 p-2" name="edu_year[]" type="number"></td>
<td class="p-2">
<select class="w-full border-none bg-transparent focus:ring-0 p-2" name="edu_sector[]">
<option value="Public">Public</option>
<option value="Private">Private</option>
</select>
</td>
</tr>
</tbody>
</table>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 gap-input-gap mt-6">
<div class="flex flex-col gap-unit">
<label class="font-label-bold text-label-bold text-on-surface">High School Gen. Average</label>
<input class="border border-outline-variant p-3 text-body-md bg-white rounded" name="HSGenAve" step="0.01" min="0" max="100" placeholder="e.g., 88.50" type="number">
</div>
<div class="flex flex-col gap-unit">
<label class="font-label-bold text-label-bold text-on-surface">Nature of Schooling</label>
<select class="border border-outline-variant p-3 text-body-md bg-white rounded" name="NatureOfSchooling">
<option value="C">Continuous</option>
<option value="I">Interrupted</option>
</select>
</div>
</div>
</div>
</section>

<!-- 3. FAMILY & FINANCIAL BACKGROUND -->
<section class="section-anchor bg-white border border-outline-variant p-10 shadow-sm rounded-lg space-y-10" id="family-background">
<div class="form-section-spine pl-6 mb-8">
<h3 class="font-headline-lg text-headline-lg text-primary uppercase tracking-tight">3. Family &amp; Financial Background</h3>
<p class="text-body-md text-on-surface-variant">Socio-economic status and home environment.</p>
</div>

<div class="space-y-6">
<h4 class="font-label-bold text-primary uppercase border-b border-outline-variant pb-2">Financial Support</h4>
<div class="grid grid-cols-1 md:grid-cols-3 gap-input-gap">
<div class="flex flex-col gap-unit">
<label class="font-label-bold text-label-bold text-on-surface">Finances Schooling</label>
<select class="border border-outline-variant p-3 text-body-md rounded" name="FinancesSchool">
<option value="P">Parents</option>
<option value="Sp">Spouse</option>
<option value="B">Brother/Sister</option>
<option value="S">Self</option>
<option value="Sch">Scholarship</option>
<option value="R">Relative</option>
<option value="WS">Working Student</option>
</select>
</div>
<div class="flex flex-col gap-unit">
<label class="font-label-bold text-label-bold text-on-surface">Weekly Allowance</label>
<input class="border border-outline-variant p-3 text-body-md rounded" name="WeeklyAllowance" step="0.01" type="number">
</div>
<div class="flex flex-col gap-unit">
<label class="font-label-bold text-label-bold text-on-surface">Total Monthly Income</label>
<input class="border border-outline-variant p-3 text-body-md rounded" name="TotalMonthlyIncome" step="0.01" type="number">
</div>
</div>
</div>

<div class="space-y-8">
<h4 class="font-label-bold text-primary uppercase border-b border-outline-variant pb-2">Parental Information</h4>
<div class="space-y-6">
<!-- Father -->
<div class="p-6 border border-outline-variant bg-surface-container-low/10 rounded space-y-4">
<p class="font-label-bold text-primary">Father's Details</p>
<input type="hidden" name="parent_relationship[]" value="Father">
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
<input class="border border-outline-variant p-3 text-body-md rounded col-span-1 md:col-span-2" name="parent_name[]" placeholder="Full Name" type="text">
<input class="border border-outline-variant p-3 text-body-md rounded" name="parent_age[]" placeholder="Age" type="number">
<select class="border border-outline-variant p-3 text-body-md rounded" name="parent_status[]">
<option value="Living">Living</option>
<option value="Deceased">Deceased</option>
</select>
<input class="border border-outline-variant p-3 text-body-md rounded" name="parent_occupation[]" placeholder="Occupation" type="text">
<input class="border border-outline-variant p-3 text-body-md rounded" name="parent_education[]" placeholder="Educ. Attainment" type="text">
</div>
</div>
<!-- Mother -->
<div class="p-6 border border-outline-variant bg-surface-container-low/10 rounded space-y-4">
<p class="font-label-bold text-primary">Mother's Details</p>
<input type="hidden" name="parent_relationship[]" value="Mother">
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
<input class="border border-outline-variant p-3 text-body-md rounded col-span-1 md:col-span-2" name="parent_name[]" placeholder="Full Name" type="text">
<input class="border border-outline-variant p-3 text-body-md rounded" name="parent_age[]" placeholder="Age" type="number">
<select class="border border-outline-variant p-3 text-body-md rounded" name="parent_status[]">
<option value="Living">Living</option>
<option value="Deceased">Deceased</option>
</select>
<input class="border border-outline-variant p-3 text-body-md rounded" name="parent_occupation[]" placeholder="Occupation" type="text">
<input class="border border-outline-variant p-3 text-body-md rounded" name="parent_education[]" placeholder="Educ. Attainment" type="text">
</div>
</div>
</div>

<div class="flex flex-col gap-unit mt-6">
<label class="font-label-bold text-label-bold text-on-surface">Parents' Marital Relationship Status</label>
<select class="border border-outline-variant p-3 text-body-md rounded" name="Parents_MaritalRS">
<option value="MS">Married, living together (MS)</option>
<option value="NL">Married, not living together (NL)</option>
<option value="SP">Separated (SP)</option>
<option value="MSE">Married, spouse deceased (MSE)</option>
<option value="O">Other (O)</option>
</select>
</div>
</div>

<div class="space-y-6">
<h4 class="font-label-bold text-primary uppercase border-b border-outline-variant pb-2">Siblings &amp; Environment</h4>
<div class="grid grid-cols-1 md:grid-cols-3 gap-input-gap">
<div class="flex flex-col gap-unit">
<label class="font-label-bold text-label-bold text-on-surface">No. of Siblings</label>
<input class="border border-outline-variant p-3 text-body-md rounded" name="NoOfSiblings" type="number">
</div>
<div class="flex flex-col gap-unit">
<label class="font-label-bold text-label-bold text-on-surface">Ordinal Position</label>
<input class="border border-outline-variant p-3 text-body-md rounded" name="OrdinalPosition" placeholder="e.g., 1st" maxlength="4" type="text">
</div>
<div class="flex flex-col gap-unit">
<label class="font-label-bold text-label-bold text-on-surface">Siblings Employed</label>
<input class="border border-outline-variant p-3 text-body-md rounded" name="NoOfSiblingsEmployed" type="number">
</div>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-input-gap">
<div class="flex flex-col gap-unit">
<label class="font-label-bold text-label-bold text-on-surface">Siblings Support Family?</label>
<select class="border border-outline-variant p-3 text-body-md rounded" name="SiblingsSupportFam">
<option value="No">No</option>
<option value="Yes">Yes</option>
</select>
</div>
<div class="flex flex-col gap-unit">
<label class="font-label-bold text-label-bold text-on-surface">Siblings Support Studies?</label>
<select class="border border-outline-variant p-3 text-body-md rounded" name="SiblingsSupportStudies">
<option value="No">No</option>
<option value="Yes">Yes</option>
</select>
</div>
<div class="flex flex-col gap-unit">
<label class="font-label-bold text-label-bold text-on-surface">Siblings Support Own Family?</label>
<select class="border border-outline-variant p-3 text-body-md rounded" name="SiblingsSupportOwnFam">
<option value="No">No</option>
<option value="Yes">Yes</option>
</select>
</div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-input-gap">
<div class="flex flex-col gap-unit">
<label class="font-label-bold text-label-bold text-on-surface">Residence While Studying</label>
<select class="border border-outline-variant p-3 text-body-md rounded" name="ResidenceWhileStudying">
<option>Home</option>
<option>Dormitory</option>
<option>Boarding House</option>
<option>Relatives</option>
</select>
</div>
<div class="flex flex-col gap-unit">
<label class="font-label-bold text-label-bold text-on-surface">Do you have a quiet place to study?</label>
<select class="border border-outline-variant p-3 text-body-md rounded" name="QuietPlaceToStudy">
<option value="Yes">Yes</option>
<option value="No">No</option>
</select>
</div>
<div class="flex flex-col gap-unit">
<label class="font-label-bold text-label-bold text-on-surface">Do you share a room?</label>
<select class="border border-outline-variant p-3 text-body-md rounded" name="ShareRoom">
<option value="No">No</option>
<option value="Yes">Yes</option>
</select>
</div>
<div class="flex flex-col gap-unit">
<label class="font-label-bold text-label-bold text-on-surface">If yes, share room with whom?</label>
<input class="border border-outline-variant p-3 text-body-md rounded" name="ShareRoomWith" maxlength="10" type="text">
</div>
</div>
</div>
</section>

<!-- 4. EMERGENCY CONTACT -->
<section class="section-anchor bg-white border border-outline-variant p-10 shadow-sm rounded-lg" id="emergency-contact">
<div class="form-section-spine pl-6 mb-8">
<h3 class="font-headline-lg text-headline-lg text-primary uppercase tracking-tight">4. Emergency Contact</h3>
<p class="text-body-md text-on-surface-variant">Person to notify in case of institutional emergency.</p>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 gap-input-gap">
<div class="flex flex-col gap-unit">
<label class="font-label-bold text-label-bold text-on-surface">Contact Name</label>
<input class="border border-outline-variant p-3 text-body-md bg-white rounded" name="EC_Name" maxlength="30" type="text" required>
</div>
<div class="flex flex-col gap-unit">
<label class="font-label-bold text-label-bold text-on-surface">Relationship</label>
<input class="border border-outline-variant p-3 text-body-md bg-white rounded" name="EC_Relationship" maxlength="15" type="text">
</div>
<div class="md:col-span-2 flex flex-col gap-unit">
<label class="font-label-bold text-label-bold text-on-surface">Complete Address</label>
<textarea class="border border-outline-variant p-3 text-body-md bg-white rounded" name="EC_Address" maxlength="50" rows="2"></textarea>
</div>
<div class="flex flex-col gap-unit">
<label class="font-label-bold text-label-bold text-on-surface">Contact Number</label>
<input class="border border-outline-variant p-3 text-body-md bg-white rounded" name="EC_ContactNum" maxlength="11" type="tel" required>
</div>
</div>
</section>

<!-- 5. MEDICAL/HEALTH -->
<section class="section-anchor bg-white border border-outline-variant p-10 shadow-sm rounded-lg" id="medical-health">
<div class="form-section-spine pl-6 mb-8">
<h3 class="font-headline-lg text-headline-lg text-primary uppercase tracking-tight">5. Medical &amp; Health</h3>
<p class="text-body-md text-on-surface-variant">Physical health history and special needs.</p>
</div>
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-10">
<label class="p-5 border border-outline-variant flex items-center justify-between cursor-pointer hover:bg-surface-container-low transition-colors rounded">
<span class="font-label-bold">Vision Problem</span>
<input class="w-6 h-6 text-primary border-outline-variant focus:ring-primary rounded-full" name="VisionProb" type="checkbox" value="Yes">
</label>
<label class="p-5 border border-outline-variant flex items-center justify-between cursor-pointer hover:bg-surface-container-low transition-colors rounded">
<span class="font-label-bold">Hearing Problem</span>
<input class="w-6 h-6 text-primary border-outline-variant focus:ring-primary rounded-full" name="HearingProb" type="checkbox" value="Yes">
</label>
<label class="p-5 border border-outline-variant flex items-center justify-between cursor-pointer hover:bg-surface-container-low transition-colors rounded">
<span class="font-label-bold">Speech Problem</span>
<input class="w-6 h-6 text-primary border-outline-variant focus:ring-primary rounded-full" name="SpeechProb" type="checkbox" value="Yes">
</label>
<label class="p-5 border border-outline-variant flex items-center justify-between cursor-pointer hover:bg-surface-container-low transition-colors rounded">
<span class="font-label-bold">General Health Problem</span>
<input class="w-6 h-6 text-primary border-outline-variant focus:ring-primary rounded-full" name="GenHealthProb" type="checkbox" value="Yes">
</label>
</div>

<div class="space-y-6" id="consult-rows-container">
<h4 class="font-label-bold text-primary uppercase border-b border-outline-variant pb-2">Consultation History</h4>
<div class="grid grid-cols-1 md:grid-cols-4 gap-3 font-label-bold text-[10px] text-on-surface-variant uppercase px-2">
<div class="">Consultation Type</div>
<div class="">Purpose</div>
<div class="">Date</div>
</div>
<div class="consult-row grid grid-cols-1 md:grid-cols-4 gap-3 items-center bg-surface-container-low/20 p-4 border border-outline-variant/30 rounded">
<div>
<select class="w-full border border-outline-variant bg-white p-3 text-body-md rounded" name="consult_type[]">
<option value="">None / Not applicable</option>
<option value="PC">Psychological Counselor</option>
<option value="PT">Psychiatrist</option>
<option value="C">Counselor</option>
</select>
</div>
<div>
<input class="w-full border border-outline-variant bg-white p-3 text-body-md rounded" name="consult_purpose[]" maxlength="20" type="text">
</div>
<div><input class="w-full border border-outline-variant bg-white p-3 text-body-md rounded" name="consult_date[]" type="date"></div>
</div>
</div>
<button class="flex items-center gap-2 text-primary font-bold text-body-md py-3 px-4 border-2 border-primary/20 hover:bg-primary/5 rounded transition-colors w-full justify-center mt-4" type="button" id="add-consult-row-btn">
<span class="material-symbols-outlined">add_circle</span>
                    Add Another Consultation
                </button>
</section>

<!-- 6. TEST RESULTS -->
<section class="section-anchor bg-white border border-outline-variant p-10 shadow-sm rounded-lg" id="test-results">
<div class="form-section-spine pl-6 mb-8">
<h3 class="font-headline-lg text-headline-lg text-primary uppercase tracking-tight">6. Standardized Test Results</h3>
<p class="text-body-md text-on-surface-variant">Records of admission and aptitude exams.</p>
</div>
<div class="space-y-6" id="test-rows-container">
<div class="grid grid-cols-1 md:grid-cols-6 gap-3 font-label-bold text-[10px] text-on-surface-variant uppercase px-2">
<div class="">Test Name</div>
<div class="">Test Description</div>
<div class="">Date Taken</div>
<div class="">Raw Score</div>
<div class="">Percentile</div>
</div>
<div class="test-row grid grid-cols-1 md:grid-cols-6 gap-3 items-center bg-surface-container-low/20 p-4 border border-outline-variant/30 rounded">
<div>
<input class="w-full border border-outline-variant bg-white p-3 text-body-md font-bold rounded" name="test_name[]" placeholder="e.g., MAT" maxlength="10" type="text">
</div>
<div>
<input class="w-full border border-outline-variant bg-white p-3 text-body-md rounded" name="test_desc[]" placeholder="e.g., Mental Ability Test" maxlength="50" type="text">
</div>
<div><input class="w-full border border-outline-variant bg-white p-3 text-body-md rounded" name="test_date[]" type="date"></div>
<div><input class="w-full border border-outline-variant bg-white p-3 text-body-md rounded" name="test_raw[]" placeholder="00" max="100" type="number"></div>
<div><input class="w-full border border-outline-variant bg-white p-3 text-body-md font-bold text-primary rounded" name="test_percentile[]" placeholder="00" max="100" type="number"></div>
</div>
</div>
<button class="flex items-center gap-2 text-primary font-bold text-body-md py-3 px-4 border-2 border-primary/20 hover:bg-primary/5 rounded transition-colors w-full justify-center mt-4" type="button" id="add-test-row-btn">
<span class="material-symbols-outlined">add_circle</span>
                    Add Another Test Row
                </button>
</section>

<!-- Form Actions -->
<div class="flex flex-col md:flex-row gap-6 pt-12">
<button class="flex-1 bg-primary text-white py-5 px-8 font-bold hover:bg-primary-container shadow-xl transition-all active:scale-95 flex items-center justify-center gap-3 rounded" type="submit">
<span class="material-symbols-outlined" style="font-variation-settings: &quot;FILL&quot; 1;">check_circle</span>
                        Submit Official Record
                    </button>
</div>
</form>

<!-- Quick Help / Contact Info Centralized -->
<div class="mt-16 pt-8 border-t border-outline-variant text-center">
<p class="text-body-md text-on-surface-variant italic mb-2">Need assistance with this form?</p>
<div class="flex justify-center gap-6 text-primary font-bold">
<a class="hover:underline flex items-center gap-2" href="#"><span class="material-symbols-outlined text-sm">mail</span> Email Support</a>
<a class="hover:underline flex items-center gap-2" href="#"><span class="material-symbols-outlined text-sm">call</span> Call Office</a>
</div>
</div>
</div>
<footer class="bg-surface-container-highest mt-24 py-16 px-margin-desktop text-on-surface-variant border-t border-outline-variant">
<div class="max-w-[800px] mx-auto flex flex-col md:flex-row justify-between items-center gap-10 text-center md:text-left">
<div class="max-w-xs">
<div class="flex items-center justify-center md:justify-start gap-2 mb-4">
<div class="w-8 h-8 bg-primary rounded flex items-center justify-center">
<span class="material-symbols-outlined text-white text-sm" style="font-variation-settings: &quot;FILL&quot; 1;">account_balance</span>
</div>
<span class="font-headline-md font-bold text-primary uppercase text-sm tracking-widest">IRS Official</span>
</div>
<p class="text-body-md">Controlled Document IIR-101. Unauthorized reproduction is strictly prohibited by University Registrar protocols.</p>
</div>
<div class="flex gap-12">
<div class="space-y-3">
<p class="font-label-bold text-on-surface">Policies</p>
<a class="block text-sm hover:text-primary transition-colors" href="#">Data Privacy</a>
<a class="block text-sm hover:text-primary transition-colors" href="#">Terms of Use</a>
</div>
<div class="space-y-3">
<p class="font-label-bold text-on-surface">Navigation</p>
<a class="block text-sm hover:text-primary transition-colors" href="#">Dashboard</a>
<a class="block text-sm hover:text-primary transition-colors" href="#">Support</a>
</div>
</div>
</div>
<div class="max-w-[800px] mx-auto mt-16 pt-8 border-t border-outline-variant/30 flex flex-col md:flex-row justify-between items-center gap-4 text-[10px] font-bold uppercase tracking-widest opacity-70">
<span class="">© 2024 Institutional Records System</span>
<span class="text-primary flex items-center gap-1"><span class="material-symbols-outlined text-xs">verified_user</span> Authenticated Session</span>
</div>
</footer>
</main>
<script>
        // Highlighting active section based on scroll
        const sections = document.querySelectorAll('.section-anchor');

        window.addEventListener('scroll', () => {
            let current = 0;
            sections.forEach((section, index) => {
                const sectionTop = section.offsetTop;
                if (pageYOffset >= (sectionTop - 300)) {
                    current = index;
                }
            });

            const dots = document.querySelectorAll('.max-w-\\[800px\\] .w-8.h-1');
            dots.forEach((dot, index) => {
                if(index <= current) {
                    dot.classList.add('bg-primary');
                    dot.classList.remove('bg-surface-container');
                } else {
                    dot.classList.remove('bg-primary');
                    dot.classList.add('bg-surface-container');
                }
            });
        });

        // Add some smooth scrolling
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });

        // Dynamically add another test result row
        document.getElementById('add-test-row-btn').addEventListener('click', function() {
            const container = document.getElementById('test-rows-container');
            const firstRow = container.querySelector('.test-row');
            const newRow = firstRow.cloneNode(true);
            // Clear values in the cloned row
            newRow.querySelectorAll('input').forEach(input => input.value = '');
            container.appendChild(newRow);
        });

        // Dynamically add another medical consultation row
        document.getElementById('add-consult-row-btn').addEventListener('click', function() {
            const container = document.getElementById('consult-rows-container');
            const firstRow = container.querySelector('.consult-row');
            const newRow = firstRow.cloneNode(true);
            // Clear values in the cloned row
            newRow.querySelectorAll('input').forEach(input => input.value = '');
            newRow.querySelectorAll('select').forEach(select => select.value = '');
            container.appendChild(newRow);
        });
    </script>

</body></html>
