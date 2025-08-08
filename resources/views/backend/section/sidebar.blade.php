<div class="sidebar-wrapper" data-simplebar="true">
    <div class="sidebar-header">
        <div>
            <img src="{{asset('backend/assets/images/zenpo.png')}}" class="logo-icon" alt="logo icon">
        </div>
        <div>
            <h4 class="logo-text">Admin</h4>
        </div>
        <div class="toggle-icon ms-auto"><i class='bx bx-arrow-back'></i>
        </div>
    </div>
    <!--navigation-->
    <ul class="metismenu" id="menu">
        <li class="{{ setSidebar(['admin.dashboard']) }}">
            <a href="{{route('admin.dashboard')}}">
                <div class="parent-icon"><i class='bx bx-category'></i>
                </div>
                <div class="menu-title">Dashboard</div>
            </a>

        </li>


        <li class="{{ setSidebar(['admin.instructor.index', 'admin.instructor.active']) }}">
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon"><i class="bx bx-user-voice"></i>
                </div>
                <div class="menu-title">Manage Instructor</div>
            </a>
            <ul>
                <li class="{{ setSidebar(['admin.instructor.index']) }}">
                    <a href="{{route('admin.instructor.index')}}"><i class='bx bx-radio-circle'></i>All Instructor</a>
                </li>
                <li class="{{ setSidebar(['admin.instructor.active']) }}">
                    <a href="{{route('admin.instructor.active')}}"><i class='bx bx-radio-circle'></i>Active Instructor</a>
                </li>

            </ul>
        </li>

        <li class="{{ setSidebar(['admin.user.index', 'admin.user.active']) }}">
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon"><i class="bx bx-user"></i></div>
                <div class="menu-title">Manage Student</div>
            </a>
            <ul>
                <li class="{{ setSidebar(['admin.user.index']) }}">
                    <a href="{{ route('admin.user.index') }}"><i class='bx bx-radio-circle'></i>All Student</a>
                </li>
                <li class="{{ setSidebar(['admin.user.active']) }}">
                    <a href="{{ route('admin.user.active') }}"><i class='bx bx-radio-circle'></i>Active Student</a>
                </li>
            </ul>
        </li>


        <li class="{{ setSidebar(['admin.fukushuu.index', 'admin.fukushuu.create']) }}">
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon"><i class="bx bx-book-open"></i></div>
                <div class="menu-title">Manage Fukushuu</div>
            </a>
            <ul>
                <li class="{{ setSidebar(['admin.fukushuu.index']) }}">
                    <a href="{{ route('admin.fukushuu.index') }}"><i class='bx bx-radio-circle'></i>All Fukushuu</a>
                </li>
                <li class="{{ setSidebar(['admin.fukushuu.create']) }}">
                    <a href="{{ route('admin.fukushuu.create') }}"><i class='bx bx-radio-circle'></i>Add Fukushuu</a>
                </li>
            </ul>
        </li>

    </ul>
    <!--end navigation-->
</div>