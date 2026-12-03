<?php
// Admin CRUD sidebar — included from header.php when role is admin
$navFile = basename($_SERVER['SCRIPT_NAME'] ?? '');
$hasEdit = isset($_GET['edit']);

$navGroups = [
    [
        'title' => 'Overview',
        'items' => [
            ['href' => 'admindashboard.php', 'label' => 'Dashboard', 'match' => ['admindashboard.php']],
        ],
    ],
    [
        'title' => 'Staff accounts',
        'items' => [
            ['href' => 'manageusers.php', 'label' => 'All staff', 'match' => ['manageusers.php'], 'when' => 'list'],
            ['href' => 'manageusers.php', 'label' => 'Edit staff', 'match' => ['manageusers.php'], 'when' => 'edit'],
        ],
    ],
    [
        'title' => 'Lecturers',
        'items' => [
            ['href' => 'hrdashboard.php', 'label' => 'All lecturers', 'match' => ['hrdashboard.php']],
            ['href' => 'insertlecturer.php', 'label' => 'Create lecturer', 'match' => ['insertlecturer.php']],
            ['href' => 'updatelecturer.php', 'label' => 'Edit lecturer', 'match' => ['updatelecturer.php']],
        ],
    ],
    [
        'title' => 'Students',
        'items' => [
            ['href' => 'registerdashboard.php', 'label' => 'All students', 'match' => ['registerdashboard.php']],
            ['href' => 'insertstudent.php', 'label' => 'Create student', 'match' => ['insertstudent.php']],
            ['href' => 'updatestudent.php', 'label' => 'Edit student', 'match' => ['updatestudent.php']],
        ],
    ],
    [
        'title' => 'Modules',
        'items' => [
            ['href' => 'hoddashboard.php', 'label' => 'All modules', 'match' => ['hoddashboard.php']],
            ['href' => 'assignmodule.php', 'label' => 'Create module', 'match' => ['assignmodule.php']],
            ['href' => 'updatemodule.php', 'label' => 'Edit module', 'match' => ['updatemodule.php']],
        ],
    ],
    [
        'title' => 'Marks',
        'items' => [
            ['href' => 'viewallmarks.php', 'label' => 'All marks', 'match' => ['viewallmarks.php']],
            ['href' => 'lecturerdashboard.php', 'label' => 'By lecturer', 'match' => ['lecturerdashboard.php', 'viewmarks.php', 'insertmarks.php', 'updatemarks.php']],
        ],
    ],
];

function aside_is_active(array $item, string $navFile, bool $hasEdit): bool {
    if (!in_array($navFile, $item['match'], true)) {
        return false;
    }
    $when = $item['when'] ?? '';
    if ($when === 'edit') {
        return $hasEdit || in_array($navFile, ['updatelecturer.php', 'updatestudent.php', 'updatemodule.php', 'updatemarks.php'], true);
    }
    if ($when === 'list') {
        return $navFile === 'manageusers.php' && !$hasEdit;
    }
    // default: active when file matches; for manageusers default is list
    if ($navFile === 'manageusers.php' && $when === '' && ($item['label'] ?? '') === 'All staff') {
        return !$hasEdit;
    }
    return true;
}
?>
<aside class="admin-aside" aria-label="Admin CRUD navigation">
    <div class="aside-heading">Admin · CRUD</div>

    <?php foreach ($navGroups as $group): ?>
        <div class="aside-group">
            <div class="aside-title"><?= htmlspecialchars($group['title']) ?></div>
            <nav class="aside-nav">
                <?php foreach ($group['items'] as $item): ?>
                    <?php $active = aside_is_active($item, $navFile, $hasEdit); ?>
                    <a class="aside-link<?= $active ? ' is-active' : '' ?>"
                       href="<?= htmlspecialchars($item['href']) ?>">
                        <?= htmlspecialchars($item['label']) ?>
                    </a>
                <?php endforeach; ?>
            </nav>
        </div>
    <?php endforeach; ?>
</aside>
