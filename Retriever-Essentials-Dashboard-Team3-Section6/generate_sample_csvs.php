<?php
// Run with: php generate_sample_csvs.php
// Writes sample CSVs to ./sample-csvs/

mt_srand(447); // fixed seed = identical files every run

$COUNTS = ['events' => 150, 'services' => 30, 'students' => 300];

// Allowed class years. These must match what your app accepts (including capitalization).
$CLASSES = ['freshman', 'sophomore', 'junior', 'senior'];

$dir = __DIR__ . '/sample-csvs';
if (!is_dir($dir)) {
    mkdir($dir, 0777, true);
}

function pick(array $a) { return $a[mt_rand(0, count($a) - 1)]; }
function chance(int $pct): bool { return mt_rand(1, 100) <= $pct; }
function money(float $v): string { return number_format($v, 2, '.', ''); }
function slug(string $s): string {
    return trim(preg_replace('/[^a-z0-9]+/', '.', strtolower($s)), '.');
}
function writeCsv(string $path, array $header, array $rows): void {
    $f = fopen($path, 'w');
    fputcsv($f, $header, ',', '"', '\\', "\n");
    foreach ($rows as $r) {
        fputcsv($f, $r, ',', '"', '\\', "\n");
    }
    fclose($f);
    echo str_pad(basename($path), 20) . count($rows) . " rows\n";
}

$first = ['Alex','Maya','Jordan','Priya','Marcus','Sofia','Liam','Aisha','Noah','Mei','Carlos','Emma','Omar','Hannah','Diego','Zoe','Ethan','Fatima','Lucas','Nina','Kevin','Amara','Tyler','Rosa','Ben','Leila','Owen','Grace','Samir','Chloe','Isaac','Tara','Miguel','Ella','Jamal','Ivy','Andre','Lena','Victor','Joy'];
$last  = ['Rivera','Chen','Johnson','Shah','Webb','Patel','Nguyen','Okafor','Kim','Garcia','Lee','Martinez','Brown','Singh','Lopez','Davis','Wilson','Ahmed','Taylor','Cohen','Moore','Reyes','Clark','Tran','Young','Hall','Diaz','Scott','Khan','Adams','Baker','Cruz','Evans','Foster','Gupta','Hughes','Ito','Jackson','Kaur','Lewis'];

// ---- Student orgs (40) ----
$orgNames = ['Chess Club','Robotics Club','Film Society','Debate Team','Hiking Club','Photography Club','Ski & Snowboard Club','Cooking Club','Anime Society','Dance Team','Entrepreneurship Club','Volunteer Corps','Astronomy Club','Gaming Guild','Poetry Slam','Model UN','Ultimate Frisbee','Yoga Collective','Cybersecurity Club','Finance Association','Pre-Med Society','Women in Engineering','Black Student Union','Latinx Student Association','Asian American Student Association','Society of Physics Students','Environmental Action','Habitat for Humanity','Rock Climbing Club','Jazz Ensemble','Theater Troupe','Esports Club','Math Circle','Pre-Law Society','Data Science Club','Fencing Club','Board Game Society','Campus Radio','Mock Trial','Sustainability Network'];
$depts = ['Student Life','Engineering','Arts & Sciences','Business','Athletics','Health Sciences','Information Technology'];
$orgRows = [];
foreach ($orgNames as $i => $name) {
    $budget = mt_rand(500, 20000);
    $spent  = mt_rand(0, $budget);
    $hasBudget = !chance(10); // ~10% have no budget data
    $orgRows[] = [
        sprintf('ORG-%03d', $i + 1),
        $name,
        slug($name) . '@example.com',
        chance(15) ? '' : mt_rand(10, 200),
        pick($depts),
        $hasBudget ? money($budget) : '',
        $hasBudget ? money($budget - $spent) : '',
        $hasBudget ? money($spent) : '',
    ];
}
writeCsv("$dir/student_orgs.csv", ['OrgID','name','email','attendance','department','budget','remaining_budget','spent'], $orgRows);

// ---- Events ----
$kinds = ['Workshop','Info Session','Social Night','Tournament','Guest Speaker','Fundraiser','Meet & Greet','Showcase','Volunteer Day','Competition','Panel Discussion','Movie Night','Study Session','Open House'];
$descs = ['Open to all students','Free food provided','Bring a friend, new members welcome','Registration required, limited spots','Light refreshments, snacks, and drinks','Come early for the best seats',''];
$places = ['University Center Ballroom','Commons Lawn','Engineering Building','Library Room 204','Student Union Atrium','Fine Arts Theater','Recreation Center Gym','Science Hall 110','Dining Hall Patio','Auditorium B'];
$start = strtotime('2026-09-01');
$end   = strtotime('2027-04-30');
$eventRows = [];
for ($i = 1; $i <= $COUNTS['events']; $i++) {
    $kind = pick($kinds);
    $hasOrg = !chance(10);
    $orgIdx = mt_rand(0, count($orgNames) - 1);
    $name = $hasOrg ? "{$orgNames[$orgIdx]}: $kind" : "Campus-wide $kind";
    $date = date('Y-m-d', mt_rand($start, $end)) . sprintf(' %02d:%02d:00', mt_rand(11, 20), pick([0, 30]));
    $eventRows[] = [
        $name,
        sprintf('EVT-%04d', $i),
        pick($descs),
        $date,
        pick($places),
        chance(10) ? '' : mt_rand(15, 500),
        $hasOrg ? sprintf('ORG-%03d', $orgIdx + 1) : '',
    ];
}
writeCsv("$dir/events.csv", ['name','event_id','description','event_date','location','attendance','studentOrg'], $eventRows);

// ---- Offices (20) ----
$officeNames = ['Student Affairs','Financial Aid','Career Center','Registrar','Admissions','Housing & Residential Life','Campus Dining','Counseling Center','Disability Services','International Student Services','Library Services','IT Help Desk','Health Services','Campus Recreation','Veterans Services','Academic Advising','Tutoring & Learning Center','Student Conduct','Campus Safety','Orientation & First-Year Programs'];
$officeRows = [];
foreach ($officeNames as $i => $name) {
    $budget = mt_rand(50000, 2000000);
    $spent  = mt_rand(0, $budget);
    $hasBudget = !chance(10);
    $officeRows[] = [
        sprintf('OFF-%03d', $i + 1),
        $name,
        slug($name) . '@example.com',
        pick($first) . ' ' . pick($last),
        $hasBudget ? money($budget) : '',
        $hasBudget ? money($budget - $spent) : '',
        $hasBudget ? money($spent) : '',
    ];
}
writeCsv("$dir/offices.csv", ['office_id','name','email','office_head','budget','remaining_budget','spent'], $officeRows);

// ---- Services (category must be a Service::CATEGORIES key) ----
$svc = [
    ['Food Pantry','food'],['Meal Swipe Share','food'],['Emergency Snack Shelf','food'],['Community Fridge','food'],
    ['Hygiene Closet','hygiene'],['Menstrual Product Program','hygiene'],['Laundry Vouchers','hygiene'],['Toiletry Kits','hygiene'],
    ['Professional Clothing Closet','clothing'],['Winter Coat Drive','clothing'],['Free Thrift Shop','clothing'],['Graduation Regalia Loans','clothing'],
    ['Textbook Lending Library','school_supplies'],['Calculator Loan Program','school_supplies'],['Free Notebook & Pen Stations','school_supplies'],['Lab Supply Fund','school_supplies'],
    ['Emergency Grants','financial'],['Gas Card Program','financial'],['Rent Assistance Fund','financial'],['Textbook Stipends','financial'],['Transit Pass Subsidy','financial'],
    ['Laptop Loan Program','other'],['Bike Repair Station','other'],['Legal Aid Clinic','other'],['Wi-Fi Hotspot Loans','other'],['Late-Night Ride Service','other'],
    ['Childcare Support','other'],['Language Exchange','other'],['Peer Mentoring','other'],['Accessibility Accommodations','other'],
];
$notes = ['','Open weekdays','Walk-ins welcome, appointments preferred','Funded by student fees','Expanded hours during finals','Partnership with local nonprofit'];
$svcRows = [];
for ($i = 1; $i <= min($COUNTS['services'], count($svc)); $i++) {
    [$n, $c] = $svc[$i - 1];
    $svcRows[] = [
        sprintf('SVC-%03d', $i),
        $n,
        $c,
        mt_rand(20, 1500),
        money(mt_rand(2000, 150000) + mt_rand(0, 99) / 100),
        pick($notes),
        '2026-08-24', // start_date: period the numbers cover
        '2026-12-18', // end_date
    ];
}
writeCsv("$dir/services.csv", ['service_id','name','category','students_served','operating_cost','notes','start_date','end_date'], $svcRows);

// ---- Students (with org memberships) ----
$ethn = ['Hispanic or Latino','Not Hispanic or Latino','Not Hispanic or Latino',''];
$race = ['White','Asian','Black or African American','Two or More Races','American Indian or Alaska Native','Native Hawaiian or Pacific Islander',''];
$majors = ['Computer Science','Biology','Psychology','Mechanical Engineering','Business Administration','Nursing','Mathematics','English','Chemistry','Economics','Political Science','Information Systems','Physics','Sociology','Art',''];
$studentRows = [];
for ($i = 1; $i <= $COUNTS['students']; $i++) {
    $fn = pick($first);
    $ln = pick($last);

    // 0-4 distinct orgs per student (about 15% belong to none)
    $memberships = [];
    $n = chance(15) ? 0 : mt_rand(1, 4);
    while (count($memberships) < $n) {
        $memberships[sprintf('ORG-%03d', mt_rand(1, count($orgNames)))] = true;
    }

    $studentRows[] = [
        sprintf('STU-%05d', $i),
        "$fn $ln",
        strtolower("$fn.$ln") . $i . '@example.com',
        pick($ethn),
        pick($race),
        chance(5) ? '' : mt_rand(17, 35),
        pick($majors),
        chance(5) ? '' : (chance(20) ? 1 : 0),
        chance(30) ? 1 : 0,
        chance(10) ? 1 : 0,
        pick($CLASSES),
        implode(',', array_keys($memberships)),
    ];
}
writeCsv("$dir/students.csv", ['studentID','name','email','ethnicity','race','age','major','transfer_status','first_gen','international','student_class','organizations'], $studentRows);

echo "\nDone. Files are in sample-csvs/\n";