<?php
require 'config.php';
head('Academics','Explore approved academic programmes and study pathways at Kampala University Jinja Campus.');

$categories = [
    'degree' => [
        'title' => 'Degree programmes',
        'description' => 'Click to view degree programmes.',
        'programmes' => [
            'Bachelor of Science in Computer Science',
            'Bachelor of Information Technology',
            'Bachelor of Software Engineering',
            'Bachelor of Science in Environmental Science and Technology',
            'Bachelor of Science in Agriculture',
            'Bachelor of Science in Statistics or Data Science',
            'Bachelor of Business Administration',
            'Bachelor of Human Resource Management',
            'Bachelor of Accounting and Finance',
            'Bachelor of Procurement and Logistics Management',
            'Bachelor of Economics',
            'Bachelor of Entrepreneurship and Small Business Management',
            'Bachelor of Leisure, Tourism and Hotel Management',
            'Bachelor of Islamic Banking',
            'Bachelor of Industrial Fine Art',
            'Bachelor of Interior and Landscape Design',
            'Bachelor of Fashion Industrial Design'
        ]
    ],
    'diploma' => [
        'title' => 'Diploma programmes',
        'description' => 'Click to view diploma programmes.',
        'programmes' => [
            'Diploma in Computer Science',
            'Diploma in Information Technology',
            'Diploma in Software Development',
            'Diploma in Computer Engineering',
            'Diploma in Electrical Engineering',
            'Diploma in Civil Engineering',
            'Diploma in Agriculture',
            'Diploma in Environmental Science',
            'Diploma in Science Laboratory Technology',
            'Diploma in Business Administration',
            'Diploma in Accounting and Finance',
            'Diploma in Human Resource Management',
            'Diploma in Procurement and Logistics Management',
            'Diploma in Marketing',
            'Diploma in Banking and Finance',
            'Diploma in Entrepreneurship and Small Business Management',
            'Diploma in Hotel and Tourism Management',
            'Diploma in Secretarial Studies and Office Management',
            'Diploma in Fashion and Design',
            'Diploma in Interior Design',
            'Diploma in Industrial Art and Design'
        ]
    ],
    'certificate' => [
        'title' => 'Certificate programmes',
        'description' => 'Click to view certificate programmes.',
        'programmes' => [
            'Certificate in Computer Applications',
            'Certificate in Information Technology',
            'Certificate in Computer Repair and Maintenance',
            'Certificate in Web Design and Development',
            'Certificate in Electrical Installation',
            'Certificate in Agriculture',
            'Certificate in Science Laboratory Technology',
            'Certificate in Business Administration',
            'Certificate in Accounting and Finance',
            'Certificate in Human Resource Management',
            'Certificate in Procurement and Logistics Management',
            'Certificate in Marketing and Sales',
            'Certificate in Entrepreneurship and Small Business Management',
            'Certificate in Hotel and Tourism Management',
            'Certificate in Secretarial Studies',
            'Certificate in Tailoring and Fashion Design',
            'Certificate in Interior Decoration',
            'Certificate in Art and Design'
        ]
    ]
];
$otherProgrammes = [];

try {
    $published = db()->query('SELECT title,award FROM programmes WHERE published=1 ORDER BY title')->fetchAll();
} catch (Throwable $e) {
    error_log('Unable to load published programmes: '.$e->getMessage());
    $published = [];
}

foreach ($published as $programme) {
    $title = trim((string)$programme['title']);
    $classification = strtolower((string)$programme['award'].' '.$title);
    if (strpos($classification, 'degree') !== false || strpos($classification, 'bachelor') !== false) {
        $category = 'degree';
    } elseif (strpos($classification, 'diploma') !== false) {
        $category = 'diploma';
    } elseif (strpos($classification, 'certificate') !== false || strpos($classification, 'short course') !== false) {
        $category = 'certificate';
    } else {
        $category = null;
    }

    if ($category === null) {
        $otherProgrammes[] = $title;
        continue;
    }

    $existing = array_map('strtolower', $categories[$category]['programmes']);
    if (!in_array(strtolower($title), $existing, true)) {
        $categories[$category]['programmes'][] = $title;
    }
}

$facultyKeywords = [
    'arts' => ['fine art', 'industrial art', 'interior', 'landscape', 'fashion', 'tailoring', 'decoration', 'art and design'],
    'business' => ['business', 'human resource', 'accounting', 'procurement', 'economics', 'entrepreneurship', 'tourism', 'hotel', 'banking', 'finance', 'marketing', 'secretarial', 'office management'],
    'science' => ['computer', 'information technology', 'software', 'science', 'agriculture', 'environmental', 'statistics', 'data science', 'engineering', 'electrical installation', 'web design', 'repair and maintenance']
];
$facultyGroups = [
    'science' => ['title' => 'Faculty of Science and Technology', 'programmes' => ['degree' => [], 'diploma' => [], 'certificate' => [], 'other' => []]],
    'business' => ['title' => 'Faculty of Business and Management', 'programmes' => ['degree' => [], 'diploma' => [], 'certificate' => [], 'other' => []]],
    'arts' => ['title' => 'Faculty of Arts and Social Sciences', 'programmes' => ['degree' => [], 'diploma' => [], 'certificate' => [], 'other' => []]],
    'other' => ['title' => 'Other published programmes', 'programmes' => ['degree' => [], 'diploma' => [], 'certificate' => [], 'other' => []]]
];
$courseLevels = $categories;
if ($otherProgrammes) {
    $courseLevels['other'] = ['programmes' => $otherProgrammes];
}

foreach ($courseLevels as $level => $courseGroup) {
    foreach ($courseGroup['programmes'] as $courseTitle) {
        $courseText = strtolower($courseTitle);
        $facultyKey = 'other';
        foreach ($facultyKeywords as $key => $keywords) {
            foreach ($keywords as $keyword) {
                if (strpos($courseText, $keyword) !== false) {
                    $facultyKey = $key;
                    break 2;
                }
            }
        }
        $facultyGroups[$facultyKey]['programmes'][$level][] = $courseTitle;
    }
}
$facultyLevelLabels = [
    'degree' => 'Degree programmes',
    'diploma' => 'Diploma programmes',
    'certificate' => 'Certificate programmes',
    'other' => 'Other published programmes'
];
$admissionLevels = [
    'degree' => 'Undergraduate',
    'diploma' => 'Diploma',
    'certificate' => 'Certificate'
];
?>
<section class="subhero sliding-hero">
    <div class="sliding-hero-track" aria-hidden="true">
        <img src="lib2.jpeg" alt="">
        <img src="lib1.jpeg" alt="">
        <img src="lib.jpeg" alt="">
        <img src="lib2.jpeg" alt="">
        <img src="lib1.jpeg" alt="">
        <img src="lib.jpeg" alt="">
    </div>
    <div class="wrap">
        <label>LEARN WITH PURPOSE</label>
        <h1>Academic <i>programmes</i></h1>
        <p>Explore study pathways and programme requirements.</p>
    </div>
</section>
<section class="section content">
    <h2>Faculties, schools and departments</h2>
    <p>Choose a faculty to view its degree, diploma and certificate programmes.</p>
    <div class="cards faculty-directory">
        <?php foreach ($facultyGroups as $facultyKey => $faculty):
            $courseCount = array_sum(array_map('count', $faculty['programmes']));
            if ($courseCount === 0) continue;
        ?>
            <details class="faculty-card">
                <summary>
                    <h3><?=e($faculty['title'])?></h3>
                    <span class="faculty-toggle">View <?=$courseCount?> courses</span>
                </summary>
                <div class="faculty-course-groups">
                    <?php foreach ($faculty['programmes'] as $level => $courseTitles):
                        if (!$courseTitles) continue;
                    ?>
                        <div class="faculty-course-group">
                            <h4><?=e($facultyLevelLabels[$level])?></h4>
                            <ul>
                                <?php foreach ($courseTitles as $courseTitle): ?>
                                    <?php
                                    $admissionUrl = BASE.'/admissions.php?programme='.rawurlencode($courseTitle);
                                    if (isset($admissionLevels[$level])) {
                                        $admissionUrl .= '&level='.rawurlencode($admissionLevels[$level]);
                                    }
                                    ?>
                                    <li><a href="<?=e($admissionUrl)?>"><?=e($courseTitle)?></a></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endforeach; ?>
                </div>
            </details>
        <?php endforeach; ?>
    </div>
</section>
<?php foot(); ?>
