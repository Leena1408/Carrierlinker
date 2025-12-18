<div class="navbar navbar-inverse set-radius-zero">
    <div class="container">
        <div class="navbar-header">
            <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse">
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
            </button>
            <a class="navbar-brand" href="dashboard.php"> <!-- Added href for navigation -->
                <img src="../IMG/logo.jpg" alt="Logo" class="logo" />
            </a>

        </div>
        
        <div class="right-div">
            <a href="logout.php" class="btn btn-danger pull-right">LOG ME OUT</a>
        </div>
    </div>
</div>
<!-- LOGO HEADER END -->

<section class="menu-section">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="navbar-collapse collapse">
                    <ul id="menu-top" class="nav navbar-nav navbar-right">
                        <li><a href="dashboard.php" class="menu-top-active">DASHBOARD</a></li>
                        
                        <li class="dropdown-submenu">
                            <a href="#" class="dropdown-toggle" id="ddlmenuItem" data-toggle="dropdown" style="color:green; font-weight:bold;">Job Details <i class="fa fa-angle-down"></i></a>
                            <ul class="dropdown-menu" role="menu" aria-labelledby="ddlmenuItem">
                                <li role="presentation"><a role="menuitem" tabindex="-1" href="createjob.php">Creat Job</a></li>
                                <li role="presentation"><a role="menuitem" tabindex="-1" href="viewJobs.php">View Job</a></li>
                                <li role="presentation"><a role="menuitem" tabindex="-1" href="applyjob.php">Applyed User</a></li>
                                
                            </ul>
                        </li>



                        <li class="dropdown-submenu">
                            <a href="#" class="dropdown-toggle" id="ddlmenuItem" data-toggle="dropdown" style="color:green; font-weight:bold;">Categories<i class="fa fa-angle-down"></i></a>
                            <ul class="dropdown-menu" role="menu" aria-labelledby="ddlmenuItem">
                                <li role="presentation"><a role="menuitem" tabindex="-1" href="manageCategories.php">Categories</a></li>
                                <li role="presentation"><a role="menuitem" tabindex="-1" href="joblist.php">Job List</a></li>
                                <li role="presentation"><a role="menuitem" tabindex="-1" href="Companylist.php">View Company</a></li>

                                

                            </ul>
                        </li>

 
                        <li class="dropdown-submenu">
                            <a href="#" class="dropdown-toggle" id="ddlmenuItem" data-toggle="dropdown" style="color:green; font-weight:bold;">Check Data <i class="fa fa-angle-down"></i></a>
                            <ul class="dropdown-menu" role="menu" aria-labelledby="ddlmenuItem">
                                <li role="presentation"><a role="menuitem" tabindex="-1" href="usersdata.php">Users</a></li>
                                <li role="presentation"><a role="menuitem" tabindex="-1" href="usersdata1.php">ApproveUsers</a></li>
                                <li role="presentation"><a role="menuitem" tabindex="-1" href="selecteduser.php">Selected User</a></li>
                                <li role="presentation"><a role="menuitem" tabindex="-1" href="rejecteduser.php">Rejected User</a></li>
                                
                                <li role="presentation"><a role="menuitem" tabindex="-1" href="managehr.php">Hr details</a></li>
                            </ul>
                        </li>


                        
                        <li><a href="dashboard1.php" class="menu-top">Viewport</a></li>

                        <li class="dropdown-submenu">
                            <a href="#" class="dropdown-toggle" id="ddlmenuItem2" data-toggle="dropdown"> Account <i class="fa fa-angle-down"></i></a>
                            <ul class="dropdown-menu" role="menu" aria-labelledby="ddlmenuItem2">
                                <li role="presentation"><a role="menuitem" tabindex="-1" href="my-profile.php">My Profile</a></li>
                                <!-- <li role="presentation"><a role="menuitem" tabindex="-1" href="change-password.php">Change Password</a></li> -->
                            </ul>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .logo {
    width: 100%; /* Set width to 100% of its container */
    max-width: 150px; /* Set a maximum width */
    height: auto; /* Maintain aspect ratio */
    margin-left: auto; /* Centering adjustments */
    margin-right: auto;
    display: block; /* Ensure it's treated as a block element */
}

/* Media query for smaller screens */
@media (max-width: 768px) {
    .logo {
        max-width: 120px; /* Adjust max width for smaller screens */
    }
}

@media (max-width: 576px) {
    .logo {
        max-width: 100px; /* Further adjust for extra small screens */
    }
}



    .dropdown-submenu {
        position: relative;
    }

    .dropdown-menu {
        display: none; /* Hide dropdowns by default */
        position: absolute; /* Position dropdowns absolutely */
        z-index: 1000; /* Ensure dropdown is on top */
    }

    .dropdown-submenu > .dropdown-menu {
        top: 100%; /* Position directly below the parent */
        left: 0; /* Align to the left */
    }

    /* Show submenu on click */
    .dropdown-submenu:hover > .dropdown-menu {
        display: block; /* Show on hover */
    }
</style>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        // Toggle dropdown on click
        $('.dropdown-toggle').on('click', function(e) {
            e.preventDefault(); // Prevent default action
            var $dropdownMenu = $(this).next('.dropdown-menu');

            // Hide other dropdowns
            $('.dropdown-menu').not($dropdownMenu).slideUp();

            // Toggle current dropdown
            $dropdownMenu.slideToggle();
        });

        // Close dropdowns when clicking outside
        $(document).on('click', function(e) {
            if (!$(e.target).closest('.dropdown-toggle').length) {
                $('.dropdown-menu').slideUp();
            }
        });
    });
</script>
