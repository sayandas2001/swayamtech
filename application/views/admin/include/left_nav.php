<div class="sidebar-menu">
	<div class="sidebar-header">
		<div class="logo">
			<a href="<?php echo admin_url(); ?>dashboard"><img src="<?php echo assets_url(); ?>user/img/imgs.jpeg" alt="logo"></a>
		</div>
	</div>
	<div class="main-menu">
		<div class="menu-inner">
			<nav>
				<ul class="metismenu" id="menu">
					<?php $nav_controller_name=$this->router->fetch_class(); ?>
					
					<li <?php if($nav_controller_name=="dashboard"){ ?>class="active"<?php } ?>>
						<a href="<?php echo admin_url(); ?>dashboard"><i class="ti-dashboard"></i> <span>dashboard</span></a>
					</li>
					
					<li <?php if($nav_controller_name=="banner"){ ?>class="active"<?php } ?>>
						<a href="<?php echo admin_url(); ?>Banner"><i class="ti-receipt"></i> <span>Banner</span></a>
					</li>
					<li <?php if($nav_controller_name=="about"){ ?>class="active"<?php } ?>>
						<a href="<?php echo admin_url(); ?>About"><i class="ti-receipt"></i> <span>Home About</span></a>
					</li>
					<li <?php if($nav_controller_name=="achievement"){ ?>class="active"<?php } ?>>
						<a href="<?= admin_url(); ?>achievement"><i class="ti-receipt"></i> <span>Clients & Projects</span></a>
					</li>
					<li <?php if($nav_controller_name=="service"){ ?>class="active"<?php } ?>>
						<a href="<?php echo admin_url(); ?>Service"><i class="ti-receipt"></i> <span>Service</span></a>
					</li>
					<li <?php if($nav_controller_name=="contact"){ ?>class="active"<?php } ?>>
						<a href="<?php echo admin_url(); ?>Contact"><i class="ti-receipt"></i> <span>Contact</span></a>
					</li>
					<li <?php if($nav_controller_name=="follow_us"){ ?>class="active"<?php } ?>>
						<a href="<?php echo admin_url(); ?>follow_us"><i class="ti-receipt"></i> <span>Social Media</span></a>
					</li>
				</ul>
			</nav>
		</div>
	</div>
</div>
