<div class="sidebar">
    <div class="sidebar-logo">
        <a href="index.html">
            <img src="{{ asset('template/images/logo/logo-eims.png') }}" alt="Protend logo">
        </a>
        <div class="sidebar-close" id="sidebar-close">
            <i class='icon bx bx-caret-left'></i>
        </div>

    </div>
    <!-- SIDEBAR MENU -->
    <div class="simlebar-sc" data-simplebar style="auto-scroll: true; height: 100%;">
        <ul class="sidebar-menu tf">
            <li>
                <a href="/v2/Dashboard" class="sidebar-menu-dropdown">
                    <i class='bx bxs-dashboard'></i>
                    <span>Dashboard</span>
                    <!-- <div class="dropdown-icon"><i class='bx bx-chevron-down'></i></div> -->
                </a>
            </li>
            <li class="sidebar-submenu">
                <a href="/v2/AllProject" class="sidebar-menu-dropdown">
                    <i class='bx bxs-bar-chart-square'></i>
                    <span>Project</span>
                    <div class="dropdown-icon">
                        <i class='bx bx-chevron-down'></i>
                    </div>
                </a>
                <ul class="sidebar-menu sidebar-menu-dropdown-content">
                    <li>
                        <a href="/v2/AllProject">
                            List All Project
                        </a>
                    </li>
                    <li>
                        <a href="HomeMonthlyReport">
                            Add Project
                        </a>
                    </li>
                    <li>
                        <a href="/Report/AllProject">
                            Report Project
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
            <li class="sidebar-submenu">
                <a href="userprofile" class="sidebar-menu-dropdown">
                    <i class='bx bxl-trello'></i>
                    <span>Board Proposal</span>
                </a>
            </li>
            <li>
                <a href="data-client" class="sidebar-menu-dropdown">
                    <i class='bx bxs-group'></i>
                    <span>Daftar Client</span>
                    <!-- <div class="dropdown-icon"><i class='bx bx-chevron-down'></i></div> -->
                </a>
            </li>
            <!-- Link PROMS BEFORE -->
            <!-- <li>
                <a href="https://engineering.senafinance.com/index.php?r=site/login" class="sidebar-menu-dropdown">
                    <i class='bx bxs-dashboard'></i>
                    <span>PROMS</span>
                </a>
            </li>
            <li>
                <a href="board.html">
                    <i class='bx bxs-component'></i>
                    <span>Knowledge Management</span>
                </a>
            </li> -->
            <li>
                <a href="#" class="sidebar-menu-dropdown">
                    <i class='bx bx-chalkboard'></i>
                    <span>Knowledge Management</span>
                </a>
            </li>
            <li>
                <!-- href="https://solusienergy.sharepoint.com/sites/SENA.Net" -->
                <!-- <a href="" class="sidebar-menu-dropdown">
                    <i class='bx bxs-dashboard'></i>
                    <span>Board Porposal</span>
                    <div class="dropdown-icon"><i class='bx bx-chevron-down'></i></div>
                </a> -->
            </li>
            <li class="sidebar-submenu">
                <a href="userprofile" class="sidebar-menu-dropdown">
                    <i class='bx bxs-user'></i>
                    <span>Project Manager</span>
                </a>
            </li>
            <li class="sidebar-submenu">
                <a href="userprofile" class="sidebar-menu-dropdown">
                    <i class='bx bx-timer'></i>
                    <span>Personel Time Estimate</span>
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