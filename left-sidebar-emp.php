<?php 
  $page_name = basename($_SERVER['PHP_SELF']);
  $user_id = $_SESSION['user_id'];
  $user_name  = $_SESSION['user_name'];
  
 
  ?>
  

<div id="sidebar" class="sidebar responsive ace-save-state">
				<script type="text/javascript">
					try{ace.settings.loadState('sidebar')}catch(e){}
				</script>

				<div class="sidebar-shortcuts" id="sidebar-shortcuts">
					<div class="sidebar-shortcuts-large" id="sidebar-shortcuts-large">
						
					</div>

					<div class="sidebar-shortcuts-mini" id="sidebar-shortcuts-mini">
						<span class="btn btn-success"></span>

						<span class="btn btn-info"></span>

						<span class="btn btn-warning"></span>

						<span class="btn btn-danger"></span>
					</div>
				</div><!-- /.sidebar-shortcuts -->

				<ul class="nav nav-list">
					<li  <?php if($page_name=="dashboard-emp.php"){?>class="active" <?php } ?>>
						<a href="dashboard-emp.php">
							<i class="menu-icon fa fa-tachometer"></i>
							<span class="menu-text"> Dashboard </span>
						</a>

						<b class="arrow"></b>
					</li>
                   
					
                     <li <?php if($page_name=="edit-profile-emp.php"){?>class="active" <?php } ?>>
						<a href="edit-profile-emp.php">
							<i class="menu-icon fa fa-pencil-square-o"></i>
							<span class="menu-text"> View Profile </span>
						</a>

						<b class="arrow"></b>
					</li>
					
				
				<li <?php if($page_name=="access_card_emp_list.php" || $page_name=="access_card_emp_add.php"){?>class="active open" <?php } ?>>
						<a href="#" class="dropdown-toggle">
							<i class="menu-icon fa fa-list"></i>
							<span class="menu-text"> Access Card Emp </span>

							<b class="arrow fa fa-angle-down"></b>
						</a>

						<b class="arrow"></b>

						<ul class="submenu">
							<li <?php if($page_name=="access_card_emp_list.php"){?>class="active" <?php } ?>>
								<a href="access_card_emp_list.php">
									<i class="menu-icon fa fa-caret-right"></i>
									Access Card List
								</a>

								<b class="arrow"></b>
							</li>

							<li <?php if($page_name=="access_card_emp_add.php"){?>class="active" <?php } ?>>
								<a href="access_card_emp_add.php">
									<i class="menu-icon fa fa-caret-right"></i>
									 Access Card Add
								</a>

								<b class="arrow"></b>
							</li>
						</ul>
					</li>
					<li <?php if($page_name=="mctfc_emp_list.php" || $page_name=="mctfc_emp_add.php"){?>class="active open" <?php } ?>>
						<a href="#" class="dropdown-toggle">
							<i class="menu-icon fa fa-list"></i>
							<span class="menu-text"> MCTFC Employee </span>

							<b class="arrow fa fa-angle-down"></b>
						</a>

						<b class="arrow"></b>

						<ul class="submenu">
							<li <?php if($page_name=="mctfc_emp_list.php"){?>class="active" <?php } ?>>
								<a href="mctfc_emp_list.php">
									<i class="menu-icon fa fa-caret-right"></i>
									MCTFC Employee List
								</a>

								<b class="arrow"></b>
							</li>

							<li <?php if($page_name=="mctfc_emp_add.php"){?>class="active" <?php } ?>>
								<a href="mctfc_emp_add.php">
									<i class="menu-icon fa fa-caret-right"></i>
									 MCTFC Employee Add
								</a>

								<b class="arrow"></b>
							</li>
						</ul>
					</li>
					
				</ul><!-- /.nav-list -->

				<div class="sidebar-toggle sidebar-collapse" id="sidebar-collapse">
					<i id="sidebar-toggle-icon" class="ace-icon fa fa-angle-double-left ace-save-state" data-icon1="ace-icon fa fa-angle-double-left" data-icon2="ace-icon fa fa-angle-double-right"></i>
				</div>
			</div>
