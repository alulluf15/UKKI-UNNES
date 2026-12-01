@include('layouts.header')

<?php
if (!function_exists('getDeptImage')) {
    function getDeptImage($slug, $type = 'cover') {
        $extensions = ['png', 'jpg', 'jpeg', 'webp', 'svg'];
        $candidates = [];
        if ($type === 'cover') {
            $candidates[] = "assets/img/departemen/{$slug}";
            $candidates[] = "assets/img/departemen/{$slug}-cover";
        }

        foreach ($candidates as $base) {
            foreach ($extensions as $ext) {
                $rel = "{$base}.{$ext}";
                if (file_exists(public_path($rel))) {
                    return "/{$rel}";
                }
            }
        }
        return null;
    }
}

$deptList = $departments ?? (new \App\Http\Controllers\HomeController())->getDepartmentsData();
$phDepartment = collect($deptList)->firstWhere('slug', 'ph');
$otherDepartments = array_values(array_filter(
    $deptList,
    static fn (array $department): bool => $department['slug'] !== 'ph',
));
$phRoles = [
    ['key' => 'masul', 'title' => "Mas'ul"],
    ['key' => 'wamasul', 'title' => "Wamas'ul"],
    ['key' => 'korwat', 'title' => 'Korwat'],
    ['key' => 'sekum', 'title' => 'Sekum'],
    ['key' => 'bendum', 'title' => 'Bendum'],
];
?>

<div class="pgh">
    <div class="wrap">
        <div style="display:flex;align-items:center;gap:8px;font-size:12.5px;color:rgba(255,255,255,0.75);margin-bottom:8px;">
            <a href="/beranda" style="color:inherit;">Beranda</a>
            <span>›</span>
            <span>Tentang Kami</span>
            <span>›</span>
            <span style="color:#f6d65a;">Departemen & Biro</span>
        </div>
        <h1>Departemen & Biro</h1>
        <p>Sinergi dalam satu irama gerakan.</p>
    </div>
</div>

<section class="s">
    <div class="wrap">
        <?php if ($phDepartment): ?>
            <div class="dept-section-title-wrap">
                <h2>Pengurus Harian (PH)</h2>
                <p>Kenali jajaran Mas'ul, Wamas'ul, Korwat, Sekum, dan Bendum.</p>
            </div>

            <div class="dept-grid dept-ph-grid">
                <?php foreach ($phRoles as $role): ?>
                    <?php
                        $roleData = $phDepartment['structure'][$role['key']] ?? [];
                        $coverImages = $roleData['cover_images'] ?? [];
                        if ($coverImages === [] && !empty($roleData['photo'])) {
                            $coverImages = [$roleData['photo']];
                        } elseif ($coverImages === [] && !empty($roleData['cover'])) {
                            $coverImages = [$roleData['cover']];
                        }
                    ?>
                    @include('pages.partials.departemen-card', [
                        'title' => $role['title'],
                        'href' => '/departemen/ph#' . $role['key'],
                        'images' => $coverImages,
                        'shortName' => $role['title'],
                    ])
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <div class="dept-section-title-wrap">
            <h2>Departemen & Biro</h2>
            <p>Bidang-bidang yang bergerak bersama dalam satu irama dakwah.</p>
        </div>

        <div class="dept-grid" id="deptGrid">
            <?php foreach ($otherDepartments as $dept): ?>
                <?php
                    $coverImages = $dept['cover_images'] ?? [];
                    if ($coverImages === []) {
                        $fallbackImage = getDeptImage($dept['slug']);
                        if ($fallbackImage) {
                            $coverImages = [$fallbackImage];
                        }
                    }
                ?>
                @include('pages.partials.departemen-card', [
                    'title' => $dept['name'],
                    'href' => '/departemen/' . $dept['slug'],
                    'images' => $coverImages,
                    'shortName' => $dept['short_name'],
                ])
            <?php endforeach; ?>
        </div>
    </div>
</section>

@include('layouts.footer')
