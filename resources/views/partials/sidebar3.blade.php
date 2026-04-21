<div class="sidebar">
    <div class="sidebar-logo" style="margin-top: 28px; margin-bottom: 25px">
        <a href="index.html">
            <img src="{{ asset('template/images/logo/logo-PGN.png') }}" alt="Protend logo" style="width: 250px; height:min-content">
        </a>
        <div class="sidebar-close" id="sidebar-close">
            <i class='icon bx bx-caret-left'></i>
        </div>

    </div>
    <!-- SIDEBAR MENU -->
    <div class="simlebar-sc mt-5" data-simplebar>
        <ul class="sidebar-menu tf">
            <li>
                <a href="/PGN/Dashboard" class="sidebar-menu-dropdown">
                    <i class='bx bxs-dashboard'></i>
                    <span>Dashboard</span>
                    <!-- <div class="dropdown-icon"><i class='bx bx-chevron-down'></i></div> -->
                </a>
            </li>
            <li class="sidebar-submenu">
                <a href="#" class="sidebar-menu-dropdown">
                    <i class='bx bxs-bar-chart-square'></i>
                    <span>Project Management</span>
                    <div class="dropdown-icon">
                        <i class='bx bx-chevron-down'></i>
                    </div>
                </a>
                <ul class="sidebar-menu sidebar-menu-dropdown-content">
                    <li>
                        <a href="/PGN/Project-index">
                            List All Project
                        </a>
                    </li>
                    <li>
                        <a href="HomeMonthlyReport">
                            Add Project
                        </a>
                    </li>
                    <!-- <li>
                        <a href="newproject">
                            Proposal
                        </a>
                    </li>
                    <li>
                        <a href="project">
                            Project
                        </a>
                    </li> -->
                    <!-- <li>
                        <a href="detailrepot">
                            Client
                        </a>
                    </li> -->
                </ul>
            </li>
            <li>
                <a href="#" class="sidebar-menu-dropdown">
                    <i class='bx bx-chalkboard'></i>
                    <span>Project Charter</span>
                </a>
            </li>
            <li>
                <a href="#" class="sidebar-menu-dropdown">
                    <i class='bx bx-dollar'></i>
                    <span>Cost Report</span>
                </a>
            </li>
            <li>
                <a href="data-client" class="sidebar-menu-dropdown">
                    <i class='bx bxs-group'></i>
                    <span>Daftar Client</span>
                </a>
            </li>
            <li class="sidebar-submenu">
                <a href="#" class="sidebar-menu-dropdown">
                    <i class='bx bx-cog'></i>
                    <span>Setings</span>
                    <div class="dropdown-icon"><i class='bx bx-chevron-down'></i></div>
                </a>
                <ul class="sidebar-menu sidebar-menu-dropdown-content">
                    <li>
                        <a href="data-client">
                            Decipiline
                        </a>
                    </li>
                    <li>
                        <a href="data-client">
                            Employee
                        </a>
                    </li>
                    <li>
                        <a href="data-client">
                            Roles
                        </a>
                    </li>
                </ul>
            </li>
            <li>
                <a class="darkmode-toggle" id="darkmode-toggle" onclick="switchTheme()">
                    <div>
                        <i class='bx bx-cog mr-10'></i>
                        <span>Lightmode</span>
                    </div>

                    <span class="darkmode-switch"></span>
                </a>
            </li>
        </ul>
    </div>

    <!-- END SIDEBAR MENU -->
</div>