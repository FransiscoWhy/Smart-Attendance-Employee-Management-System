<div class="col-auto px-0">
    <div id="sidebar" class="collapse collapse-horizontal show border-end">
        <div id="sidebar-nav"
            class="list-group border-0 rounded-0 d-flex flex-column align-items-center align-items-sm-start  text-white min-vh-100 py-4"
            style="width: 240px;">
            <a href="/" class="pb-3 mb-md-0 me-md-auto text-decoration-none w-100 text-center">
                <img class="d-none d-md-inline" width="200" src="<?php echo e(Vite::asset('resources/images/logo.png')); ?>"
                    alt="logo jurnalku">
            </a>
            <ul class="w-100 nav nav-pills flex-column mb-sm-auto mb-0 align-items-center align-items-sm-start mt-2"
                id="menu">
                <li class="py-2 px-4 w-100 nav-item mb-md-2 mb-1  <?php echo e(request()->is('dashboard')  ? 'bg-primary-subtle' : ''); ?>">
                    <a href="<?php echo e(route('dashboard.home')); ?>" class="d-flex align-items-center nav-link px-0 px-md-2 py-1">
                        <i class="fs-5 bi-grid-1x2-fill"></i> <span class="ms-2">Dashboard</span>
                    </a>
                </li>

                <li
                    class="py-2 px-4 w-100 nav-item mb-md-2 mb-1  <?php echo e(request()->is('dashboard/people') || request()->is('dashboard/people/*') ? 'bg-primary-subtle' : ''); ?>">
                    <a href="<?php echo e(route('dashboard.people')); ?>" class="d-flex align-items-center nav-link px-0 px-md-2 py-1">
                        <i class="fs-5 bi-people-fill"></i> <span class="ms-1 ">People</span></a>
                </li>

                <li
                    class="py-2 px-4 w-100 nav-item mb-md-2 mb-1  <?php echo e(request()->is('dashboard/activity') || request()->is('dashboard/activity/*') ? 'bg-primary-subtle' : ''); ?>">
                    <a href="<?php echo e(route('dashboard.activity')); ?>" class="d-flex align-items-center nav-link px-0 px-md-2 py-1">
                        <i class="fs-5 bi-activity"></i> <span class="ms-1 ">Activity</span> </a>
                </li>

                <li
                    class="py-2 px-4 w-100 nav-item mb-md-2 mb-1  <?php echo e(request()->is('dashboard/report') || request()->is('dashboard/report/*') ? 'bg-primary-subtle' : ''); ?>">
                    <a href="<?php echo e(route('dashboard.report')); ?>" class="d-flex align-items-center nav-link px-0 px-md-2 py-1">
                        <i class="fs-5 bi-bar-chart-line-fill"></i> <span class="ms-1 ">Report</span> </a>
                </li>

                <li
                    class="py-2 px-4 w-100 nav-item mb-md-2 mb-1  <?php echo e(request()->is('dashboard/users') || request()->is('dashboard/users/*') ? 'bg-primary-subtle' : ''); ?>">
                    <a href="<?php echo e(route('dashboard.users')); ?>" class="d-flex align-items-center nav-link px-0 px-md-2 py-1">
                        <i class="fs-4 bi-person-fill"></i> <span class="ms-1 ">User</span> </a>
                </li>

                <li
                    class="py-2 px-4 w-100 nav-item mb-md-2 mb-1  <?php echo e(request()->is('dashboard/settings') || request()->is('dashboard/settings/*') ? 'bg-primary-subtle' : ''); ?>">
                    <a href="<?php echo e(route('dashboard.settings.index')); ?>" class="d-flex align-items-center nav-link px-0 px-md-2 py-1">
                        <i class="fs-5 bi-gear-fill"></i> <span class="ms-1 ">Settings</span> </a>
                </li>
            </ul>
            <div class="px-4 w-100">
            <a href="<?php echo e(route('auth.login')); ?>" class="btn btn-outline-primary w-100"><i class="bi-box-arrow-left"></i>
                    <span class="ms-1 ">Logout</span>
                </a>
            </div>

        </div>
    </div>
</div>
<?php /**PATH C:\Users\Acer1\kuanta-journalku\kuanta-journalku\resources\views/layouts/partials/sidebar.blade.php ENDPATH**/ ?>