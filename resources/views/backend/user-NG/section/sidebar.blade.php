

    <ul class="metismenu" id="menu">
        <li class="{{ setSidebar(['user.dashboard']) }}">
            <a href="{{ route('user.dashboard') }}">
                <div class="parent-icon"><i class='bx bx-home'></i></div>
                <div class="menu-title">Dashboard</div>
            </a>
        </li>
        <li class="{{ setSidebar(['user.profile']) }}">
            <a href="{{ route('user.profile') }}">
                <div class="parent-icon"><i class='bx bx-user'></i></div>
                <div class="menu-title">Profile</div>
            </a>
        </li>
        <li class="{{ setSidebar(['user.fukushuu.index']) }}">
            <a href="{{ route('user.fukushuu.index') }}">
                <div class="parent-icon"><i class='bx bx-book-open'></i></div>
                <div class="menu-title">Fukushuu</div>
            </a>
        </li>
        <li>
            <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <div class="parent-icon"><i class='bx bx-power-off'></i></div>
                <div class="menu-title">Logout</div>
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
        </li>
    </ul>


<style>
    /* Sidebar wrapper untuk user */
.sidebar-wrapper {
    width: 260px;
    background-color: #fff;
    border-right: 1px solid #e9ecef;
    height: 100vh;
    position: fixed;
    top: 0;
    left: 0;
    z-index: 999;
    overflow-y: auto;
}

/* Header logo + toggle */
.sidebar-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 15px;
    border-bottom: 1px solid #e9ecef;
}
.sidebar-header .logo-icon {
    width: 36px;
}
.sidebar-header .logo-text {
    font-size: 18px;
    font-weight: 600;
    margin-left: 10px;
    color: #2b2f4c;
}
.sidebar-header .toggle-icon {
    cursor: pointer;
}

/* Menu styling */
.metismenu {
    list-style: none;
    padding-left: 0;
    margin: 0;
}
.metismenu li a {
    display: flex;
    align-items: center;
    padding: 12px 20px;
    font-size: 15px;
    color: #2b2f4c;
    text-decoration: none;
    transition: all 0.3s;
}
.metismenu li a:hover,
.metismenu li.active > a {
    background-color: #e6f0ff;
    color: #0d6efd;
    border-left: 4px solid #0d6efd;
}
.metismenu li a .parent-icon {
    font-size: 18px;
    width: 30px;
    text-align: center;
    margin-right: 10px;
}
.metismenu li a .menu-title {
    flex-grow: 1;
}


.sidebar-wrapper.sidebar-collapsed {
    width: 80px;
}


</style>

<script>
    document.querySelector('.toggle-icon').addEventListener('click', function () {
    document.querySelector('.sidebar-wrapper').classList.toggle('sidebar-collapsed');
});

</script>