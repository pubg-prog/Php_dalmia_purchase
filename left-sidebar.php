<?php 
  $page_name = basename($_SERVER['PHP_SELF']);
  $user_id = $_SESSION['user_id'];
  
  ?>
  

<div id="sidebar" class="sidebar responsive ace-save-state">
				<script type="text/javascript">
					try{ace.settings.loadState('sidebar')}catch(e){}
				</script>

				<div class="sidebar-shortcuts" id="sidebar-shortcuts">
					<div class="sidebar-shortcuts-large" id="sidebar-shortcuts-large">
						<h4 style="color:#FFF;">User As:<?php echo $user_type;?></h4>
					</div>

					<div class="sidebar-shortcuts-mini" id="sidebar-shortcuts-mini">
						<span class="btn btn-success"></span>

						<span class="btn btn-info"></span>

						<span class="btn btn-warning"></span>

						<span class="btn btn-danger"></span>
					</div>
				</div><!-- /.sidebar-shortcuts -->

				<ul class="nav nav-list">
				
					<li  <?php if($page_name=="dashboard.php"){?>class="active" <?php } ?>>
						<a href="dashboard.php">
							<i class="menu-icon fa fa-home"></i>
							<span class="menu-text"> Dashboard </span>
						</a>

						<b class="arrow"></b>
					</li>
					<?php if($user_type=="Admin" || $user_type=="Broker"){?>
					<li <?php if($page_name=="emp_list.php" || $page_name=="emp_add.php"){?>class="active open" <?php } ?>>
						<a href="#" class="dropdown-toggle">
							<i class="menu-icon fa fa-list"></i>
							<span class="menu-text"> All User </span>

							<b class="arrow fa fa-angle-down"></b>
						</a>

						<b class="arrow"></b>

						<ul class="submenu">
							<li <?php if($page_name=="emp_list.php"){?>class="active" <?php } ?>>
								<a href="emp_list.php">
									<i class="menu-icon fa fa-caret-right"></i>
									All User List
								</a>

								<b class="arrow"></b>
							</li>

							<li <?php if($page_name=="emp_add.php"){?>class="active" <?php } ?>>
								<a href="emp_add.php">
									<i class="menu-icon fa fa-caret-right"></i>
									 Create New User
								</a>

								<b class="arrow"></b>
							</li>
						</ul>
					</li>
					<li <?php if($page_name=="buy-dbp-points.php" || $page_name=="dbp-wallet-points.php" || $page_name=="sale-dbp-points.php"){?>class="active open" <?php } ?>>
						<a href="#" class="dropdown-toggle">
							<i class="menu-icon fa fa-list"></i>
							<span class="menu-text"> All DBP Points </span>

							<b class="arrow fa fa-angle-down"></b>
						</a>

						<b class="arrow"></b>

						<ul class="submenu">
							<li <?php if($page_name=="dbp-wallet-points.php"){?>class="active" <?php } ?>>
								<a href="dbp-wallet-points.php">
									<i class="menu-icon fa fa-caret-right"></i>
									Your DBP Wallet Points
								</a>

								<b class="arrow"></b>
							</li>

							<li <?php if($page_name=="buy-dbp-points.php"){?>class="active" <?php } ?>>
								<a href="buy-dbp-points.php">
									<i class="menu-icon fa fa-caret-right"></i>
									 Buy DBP Points
								</a>

								<b class="arrow"></b>
							</li>
							<li <?php if($page_name=="sale-dbp-points.php"){?>class="active" <?php } ?>>
								<a href="sale-dbp-points.php">
									<i class="menu-icon fa fa-caret-right"></i>
									 Sale DBP Points
								</a>

								<b class="arrow"></b>
							</li>
						</ul>
					</li>
					 <li class="">
						<a href="">
							<i class="menu-icon fa fa-list-alt"></i>
							<span class="menu-text"> Profile </span>
						</a>

						<b class="arrow"></b>
					</li>
					<!-- Added on 5 Oct 21 -->
					<li <?php if($page_name=="dss-uva-list.php"){?>class="active" <?php } ?>>
								<a href="dss-uva-list.php">
									<i class="menu-icon fa fa-list-alt"></i>
									 <span class="menu-text">DSS Points</span>
								</a>

						<b class="arrow"></b>
					</li>
					<!-- Added on 5 Oct 21 End -->
					<?php 
					}
					else{
					?>
					 <li <?php if($page_name=="buy-dbp-points.php"){?>class="active" <?php } ?>>
						<a href="dbp-wallet-points.php">
							<i class="menu-icon fa fa-list-alt"></i>
							<span class="menu-text">DBP Wallet Points </span>
						</a>

						
					</li>
					<li <?php if($page_name=="sale-dbp-points.php"){?>class="active" <?php } ?>>
								<a href="sale-dbp-points.php">
									<i class="menu-icon fa fa-list-alt"></i>
									 <span class="menu-text">Buy DBP Points</span>
								</a>

								<b class="arrow"></b>
							</li>
					 <li <?php if($page_name=="#"){?>class="active" <?php } ?>>
						<a href="">
							<i class="menu-icon fa fa-list-alt"></i>
							<span class="menu-text"> Profile </span>
						</a>

						<b class="arrow"></b>
					</li>
					<!-- Added on 5 Oct 21 -->
					<li <?php if($page_name=="dss-uva-list.php"){?>class="active" <?php } ?>>
								<a href="dss-uva-list.php">
									<i class="menu-icon fa fa-list-alt"></i>
									 <span class="menu-text">DSS Points</span>
								</a>

						<b class="arrow"></b>
					</li>
					<!-- Added on 5 Oct 21 End -->
                   <?php
					}
?>					
				</ul><!-- /.nav-list -->

				<div class="sidebar-toggle sidebar-collapse" id="sidebar-collapse">
					<i id="sidebar-toggle-icon" class="ace-icon fa fa-angle-double-left ace-save-state" data-icon1="ace-icon fa fa-angle-double-left" data-icon2="ace-icon fa fa-angle-double-right"></i>
				</div>
			</div>
