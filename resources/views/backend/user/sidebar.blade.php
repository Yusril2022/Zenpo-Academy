<div class="sidebar-wrapper" data-simplebar="true">
    <div class="sidebar-header">
        <div>
            <img src="{{asset('backend/assets/images/zenpo.png')}}" class="logo-icon" alt="logo icon">
        </div>
        <div>
            <h4 class="logo-text">Student</h4> <!-- Changed from "Instructor" to "Student" -->
        </div>
        <div class="toggle-icon ms-auto"><i class='bx bx-arrow-back'></i>
        </div>
    </div>
    <!--navigation-->
    <ul class="metismenu" id="menu">
        <li>
            <a href="{{ route('user.dashboard') }}"> <!-- Changed from "instructor.dashboard" to "user.dashboard" -->
                <div class="parent-icon"><i class='bx bx-category'></i>
                </div>
                <div class="menu-title">Dashboard</div>
            </a>
        </li>

        <li class="{{ setSidebar(['user.fukushuu*']) }}">
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon"><i class="bx bx-book-open"></i></div>
                <div class="menu-title">Fukushuu</div>
            </a>
            <ul>
                <li class="{{ setSidebar(['user.fukushuu.index']) }}">
                    <a href="{{ route('user.fukushuu.index') }}"><i class='bx bx-radio-circle'></i>All Fukushuu</a>
                </li>
            </ul>
        </li>

        <!-- Remove Coupon Management Section as it's for Instructor -->
    </ul>
    <!--end navigation-->
</div>
