<div class="sidenav-menu">

                <!-- Brand Logo -->                 
                <a href="index.html" class="logo">
                    <span class="logo-light">
                        <span class="logo-lg"><img src="{{asset('backend/assets/images/logo.png')}}" alt="logo"></span>
                        <span class="logo-sm"><img src="{{asset('backend/assets/images/logo-sm.png')}}" alt="small logo"></span>
                    </span>

                    <span class="logo-dark">
                        <span class="logo-lg"><img src="{{asset('backend/assets/images/logo-dark.png')}}" alt="dark logo"></span>
                        <span class="logo-sm"><img src="{{asset('backend/assets/images/logo-sm.png')}}" alt="small logo"></span>
                    </span>
                </a>

                <!-- Sidebar Hover Menu Toggle Button -->
                <button class="button-sm-hover">
                    <i class="ri-circle-line align-middle"></i>
                </button>

                <!-- Full Sidebar Menu Close Button -->
                <button class="button-close-fullsidebar">
                    <i class="ti ti-x align-middle"></i>
                </button>

                <div data-simplebar>

                    <!--- Sidenav Menu -->
                    <ul class="side-nav">
                        <li class="side-nav-title">
                            Menu
                        </li>

                        <li class="side-nav-item">
                            <a href="index.html" class="side-nav-link">
                                <span class="menu-icon"><i class="ti ti-dashboard"></i></span>
                                <span class="menu-text"> Dashboard </span>
                                <span class="badge bg-danger rounded-pill">9+</span>
                            </a>
                        </li>

                        <li class="side-nav-item">
                            <a href="{{route('generate.main')}}" class="side-nav-link">
                                <span class="menu-icon"><i class="ti ti-message"></i></span>
                                <span class="menu-text"> Generate Content </span>
                            </a>
                        </li>

                        <li class="side-nav-item">
                            <a href="apps-calendar.html" class="side-nav-link">
                                <span class="menu-icon"><i class="ti ti-calendar"></i></span>
                                <span class="menu-text"> Calendar </span>
                            </a>
                        </li>

                        <li class="side-nav-item">
                            <a href="apps-email.html" class="side-nav-link">
                                <span class="menu-icon"><i class="ti ti-mailbox"></i></span>
                                <span class="menu-text"> Email </span>
                            </a>
                        </li>

                        <li class="side-nav-item">
                            <a data-bs-toggle="collapse" href="#sidebarInvoice" aria-expanded="false" aria-controls="sidebarInvoice" class="side-nav-link">
                                <span class="menu-icon"><i class="ti ti-invoice"></i></span>
                                <span class="menu-text"> Invoice</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <div class="collapse" id="sidebarInvoice">
                                <ul class="sub-menu">
                                    <li class="side-nav-item">
                                        <a href="apps-invoices.html" class="side-nav-link">
                                            <span class="menu-text">Invoices</span>
                                        </a>
                                    </li>
                                    <li class="side-nav-item">
                                        <a href="apps-invoice-details.html" class="side-nav-link">
                                            <span class="menu-text">View Invoice</span>
                                        </a>
                                    </li>
                                    <li class="side-nav-item">
                                        <a href="apps-invoice-create.html" class="side-nav-link">
                                            <span class="menu-text">Create Invoice</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>

                        

                        <li class="side-nav-item">
                            <a data-bs-toggle="collapse" href="#sidebarPagesAuth" aria-expanded="false" aria-controls="sidebarPagesAuth" class="side-nav-link">
                                <span class="menu-icon"><i class="ti ti-user-shield"></i></span>
                                <span class="menu-text"> Authentication </span>
                                <span class="menu-arrow"></span>
                            </a>
                            <div class="collapse" id="sidebarPagesAuth">
                                <ul class="sub-menu">
                                    <li class="side-nav-item">
                                        <a href="auth-login.html" class="side-nav-link">
                                            <span class="menu-text">Login</span>
                                        </a>
                                    </li>
                                    <li class="side-nav-item">
                                        <a href="auth-register.html" class="side-nav-link">
                                            <span class="menu-text">Register</span>
                                        </a>
                                    </li>
                                    <li class="side-nav-item">
                                        <a href="auth-logout.html" class="side-nav-link">
                                            <span class="menu-text">Logout</span>
                                        </a>
                                    </li>
                                    <li class="side-nav-item">
                                        <a href="auth-recoverpw.html" class="side-nav-link">
                                            <span class="menu-text">Recover Password</span>
                                        </a>
                                    </li>
                                    <li class="side-nav-item">
                                        <a href="auth-createpw.html" class="side-nav-link">
                                            <span class="menu-text">Create Password</span>
                                        </a>
                                    </li>
                                    <li class="side-nav-item">
                                        <a href="auth-lock-screen.html" class="side-nav-link">
                                            <span class="menu-text">Lock Screen</span>
                                        </a>
                                    </li>
                                    <li class="side-nav-item">
                                        <a href="auth-confirm-mail.html" class="side-nav-link">
                                            <span class="menu-text">Confirm Mail</span>
                                        </a>
                                    </li>
                                    <li class="side-nav-item">
                                        <a href="auth-login-pin.html" class="side-nav-link">
                                            <span class="menu-text">Login with PIN</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>

                        <li class="side-nav-item">
                            <a data-bs-toggle="collapse" href="#sidebarPagesError" aria-expanded="false" aria-controls="sidebarPagesError" class="side-nav-link">
                                <span class="menu-icon"><i class="ti ti-exclamation-circle"></i></span>
                                <span class="menu-text"> Error Pages </span>
                                <span class="menu-arrow"></span>
                            </a>
                            <div class="collapse" id="sidebarPagesError">
                                <ul class="sub-menu">
                                    <li class="side-nav-item">
                                        <a href="error-401.html" class="side-nav-link">
                                            <span class="menu-text">401 Unauthorized</span>
                                        </a>
                                    </li>
                                    <li class="side-nav-item">
                                        <a href="error-400.html" class="side-nav-link">
                                            <span class="menu-text">400 Bad Request</span>
                                        </a>
                                    </li>
                                    <li class="side-nav-item">
                                        <a href="error-403.html" class="side-nav-link">
                                            <span class="menu-text">403 Forbidden</span>
                                        </a>
                                    </li>
                                    <li class="side-nav-item">
                                        <a href="error-404.html" class="side-nav-link">
                                            <span class="menu-text">404 Not Found</span>
                                        </a>
                                    </li>
                                    <li class="side-nav-item">
                                        <a href="error-500.html" class="side-nav-link">
                                            <span class="menu-text">500 Internal Server</span>
                                        </a>
                                    </li>
                                    <li class="side-nav-item">
                                        <a href="error-service-unavailable.html" class="side-nav-link">
                                            <span class="menu-text">Service Unavailable</span>
                                        </a>
                                    </li>
                                    <li class="side-nav-item">
                                        <a href="error-404-alt.html" class="side-nav-link">
                                            <span class="menu-text">Error 404 Alt</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>

                        
                    </ul>

                    <!-- Help Box -->
                    <div class="help-box text-center">
                        <h5 class="fw-semibold fs-16">Unlimited Access</h5>
                        <p class="mb-3 text-muted">Upgrade to plan to get access to unlimited reports</p>
                        <a href="javascript: void(0);" class="btn btn-danger btn-sm">Upgrade</a>
                    </div>

                    <div class="clearfix"></div>
                </div>
            </div>