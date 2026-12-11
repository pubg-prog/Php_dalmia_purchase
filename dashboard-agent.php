<?php    
   // include_once('header.php'); 
    //include_once('left-sidebar.php'); 	
	$user_id = $_SESSION['user_id'];	
    $query="SELECT * FROM ts_home_setting WHERE id=1"; 
    $r_id = $db->fetchRow($query);
	$project_name     = trim($r_id["project_name"]);
	$project_title     = trim($r_id["project_title"]);
	$footer_content    = trim($r_id["footer_content"]);
	$image     = trim($r_id["image"]);
	//
	
//	print_r($r_id); die;
	 $query_total="select SUM(CASE WHEN coupon_type='sale' THEN total_points END) AS 'TotalSaleCoupon',
	  SUM(CASE WHEN coupon_type='sale' and payment_status='paid' THEN total_points END) AS 'TotalPaidCoupon',
	  SUM(CASE WHEN coupon_type='sale' and payment_status='unpaid' THEN total_points END) AS 'TotalUnpaidCoupon',
      SUM(CASE WHEN coupon_type='sale' and MONTH(coupon_buy_date) = MONTH(CURRENT_DATE()) THEN total_points END) AS 'TotalMonthCoupon',
	  SUM(CASE WHEN coupon_type='sale' and payment_status='paid' and MONTH(coupon_buy_date) = MONTH(CURRENT_DATE()) THEN total_points END) AS 'TotalMonthTransCoupon',
	  SUM(CASE WHEN coupon_type='sale' and payment_status='unpaid' and MONTH(coupon_buy_date) = MONTH(CURRENT_DATE()) THEN total_points END) AS 'TotalMonthUnTransCoupon',
	  SUM(CASE WHEN coupon_type='sale' and DAY(coupon_buy_date) = DAY(CURRENT_DATE()) THEN total_points END) AS 'TotalDayCoupon',
	   SUM(CASE WHEN coupon_type='sale' and payment_status='paid' and DAY(coupon_buy_date) = DAY(CURRENT_DATE()) THEN total_points END) AS 'TotalDayTransCoupon',
	  SUM(CASE WHEN coupon_type='sale' and payment_status='unpaid' and DAY(coupon_buy_date) = DAY(CURRENT_DATE()) THEN total_points END) AS 'TotalDayUnTransCoupon'
	  from ts_coupon_points WHERE coupon_saler_id='".$user_id."'";
	 $arr_data = $db->fetchRow($query_total);
	 $TotalSaleCoupon=$arr_data['TotalSaleCoupon'];	 
	 $TotalPaidCoupon=$arr_data['TotalPaidCoupon'];
	 $TotalUnpaidCoupon=$arr_data['TotalUnpaidCoupon'];
	 $TotalMonthCoupon=$arr_data['TotalMonthCoupon'];
	  $TotalMonthTransCoupon=$arr_data['TotalMonthTransCoupon'];
	  $TotalMonthUnTransCoupon=$arr_data['TotalMonthUnTransCoupon'];
	  $TotalDayCoupon=$arr_data['TotalDayCoupon'];
	  $TotalDayTransCoupon=$arr_data['TotalDayTransCoupon'];
	  $TotalDayUnTransCoupon=$arr_data['TotalDayUnTransCoupon'];
	  
	  
	  $queryCustomer="SELECT * from ts_coupon_points WHERE coupon_saler_id='".$user_id."' and coupon_type='sale'";
      $arr_cust_data = $db->fetchResult($queryCustomer);
	
	?>


			<div class="row">
						
							<div class="col-xs-12">
                            <div class="space-6"></div>
							

									<div class="col-sm-7 infobox-container">
									<div class="widget-header widget-header-flat widget-header-small" style="text-align:left;">
												<h5 class="widget-title">
													<i class="ace-icon fa fa-check"></i>
													Total Buy Money Coupon Points
												</h5>

												
											</div>
										<div class="infobox infobox-pink">
											<div class="infobox-icon">
												<i class="ace-icon fa fa-glass"></i>
											</div>

											<div class="infobox-data">
												<span class="infobox-data-number"><?php echo $TotalSaleCoupon;?></span>
												<div class="infobox-content">Total Money coupons</div>
											</div>

											
										</div>

										<div class="infobox infobox-red">
											<div class="infobox-icon">
												<i class="ace-icon fa fa-shopping-cart"></i>
											</div>

											<div class="infobox-data">
												<span class="infobox-data-number"><?php echo $TotalPaidCoupon;?></span>
												<div class="infobox-content">Total Paid Coupons</div>
											</div>


										</div>

										<div class="infobox infobox-green">
											<div class="infobox-icon">
												<i class="ace-icon fa fa-glass"></i>
											</div>

											<div class="infobox-data">
												<span class="infobox-data-number"><?php echo $TotalUnpaidCoupon;?></span>
												<div class="infobox-content">Total Unpaid Coupons</div>
											</div>
											
										</div>
<div class="widget-header widget-header-flat widget-header-small" style="text-align:left;">
												<h5 class="widget-title">
													<i class="ace-icon fa fa-check"></i>
													Current Months Total Buy Money Coupons
												</h5>

												
											</div>
										<div class="infobox infobox-blue">
											<div class="infobox-icon">
												<i class="ace-icon fa fa-glass"></i>
											</div>

											<div class="infobox-data">
												<span class="infobox-data-number"><?php echo $TotalMonthCoupon;?></span>
												<div class="infobox-content">Total Buy Coupons</div>
											</div>

											
										</div>

										<div class="infobox infobox-orange">
											<div class="infobox-icon">
												<i class="ace-icon fa fa-shopping-cart"></i>
											</div>

											<div class="infobox-data">
												<span class="infobox-data-number"><?php echo $TotalMonthTransCoupon;?></span>
												<div class="infobox-content">Total Paid Coupons</div>
											</div>


										</div>

										<div class="infobox infobox-grey">
											<div class="infobox-icon">
												<i class="ace-icon fa fa-users"></i>
											</div>

											<div class="infobox-data">
												<span class="infobox-data-number"><?php echo $TotalMonthUnTransCoupon;?></span>
												<div class="infobox-content">Total Unpaid Coupons</div>
											</div>
											
										</div>
<div class="widget-header widget-header-flat widget-header-small" style="text-align:left;">
												<h5 class="widget-title">
													<i class="ace-icon fa fa-check"></i>
													Today Total Buy Money Coupons
												</h5>

												
											</div>
										<div class="infobox infobox-green">
											<div class="infobox-icon">
												<i class="ace-icon fa fa-glass"></i>
											</div>

											<div class="infobox-data">
												<span class="infobox-data-number"><?php echo $TotalDayCoupon;?></span>
												<div class="infobox-content">Total Buy Coupons</div>
											</div>

											
										</div>

										<div class="infobox infobox-purple">
											<div class="infobox-icon">
												<i class="ace-icon fa fa-shopping-cart"></i>
											</div>

											<div class="infobox-data">
												<span class="infobox-data-number"><?php echo $TotalDayTransCoupon;?></span>
												<div class="infobox-content">Total Paid Coupons</div>
											</div>


										</div>

										<div class="infobox infobox-brown">
											<div class="infobox-icon">
												<i class="ace-icon fa fa-users"></i>
											</div>

											<div class="infobox-data">
												<span class="infobox-data-number"><?php echo $TotalDayUnTransCoupon;?></span>
												<div class="infobox-content">Total Unpaid Coupons</div>
											</div>
											
										</div>
										<div class="space-18"></div>

										

										

										
										
										
										
										
										
									</div>

									<div class="vspace-12-sm"></div>

									<div class="col-sm-5">
										<div class="widget-box">
											<div class="widget-header widget-header-flat widget-header-small">
												<h5 class="widget-title">
													<i class="ace-icon fa fa-signal"></i>
													Payment Stats
												</h5>

												
											</div>

											<div class="widget-body">
												<div class="widget-main">
													<div id="piechart-placeholder"></div>

													<div class="hr hr8 hr-double"></div>
<div class="widget-header widget-header-flat widget-header-small" style="text-align:left;">
												<h5 class="widget-title">
													<i class="ace-icon fa fa-check"></i>
													Last Six Month Money Coupons
												</h5>

												
											</div>
													<div class="clearfix">														

														<table class="table table-bordered table-striped">
														<thead class="thin-border-bottom">
															<tr>
																<th>
																	<i class="ace-icon fa fa-caret-right blue"></i>Coupon No
																</th>

																<th>
																	<i class="ace-icon fa fa-caret-right blue"></i>Money Coupons
																</th>

																<th class="hidden-480">
																	<i class="ace-icon fa fa-caret-right blue"></i>Coupon Status
																</th>
															</tr>
														</thead>

														<tbody>
														<?php
									    foreach($arr_cust_data as $value)
											       {
													   
													  
													   ?>
															<tr>
																<td><?php echo $value['coupon_no'];?></td>

																<td>
																
																	<span class="label label-warning arrowed arrowed-right"><?php echo $value['coupon_points'];?></span>
																</td>

																<td class="hidden-480">
																<?php 
															if($value['coupon_status']=='open')
															{
																echo "<span class='label label-success arrowed-in arrowed-in-right'>Open</span>";
																
															}
															else if ($value['coupon_status']=='closed')
															{
																echo "<span class='label label-danger arrowed'>Closed</span>";
															}
															else if ($value['coupon_status']=='pending')
															{
																echo "<span class='label label-info arrowed-right arrowed-in'>Pending</span>";
															}
															?>
																	
																</td>
															</tr>
<?php
												   }
												   ?>
															

															
															

															
														</tbody>
													</table>
														
													</div>
												</div><!-- /.widget-main -->
											</div><!-- /.widget-body -->
										</div><!-- /.widget-box -->
									</div><!-- /.col -->
								
								
								<!-- PAGE CONTENT BEGINS -->								
								
							</div><!-- /.col -->
						</div><!-- /.row -->
			 <script src="assets/js/jquery-2.1.4.min.js"></script>
			<?php
             include_once('footer.php'); 
            ?>
	<script type="text/javascript">
			jQuery(function($) {
				$('.easy-pie-chart.percentage').each(function(){
					var $box = $(this).closest('.infobox');
					var barColor = $(this).data('color') || (!$box.hasClass('infobox-dark') ? $box.css('color') : 'rgba(255,255,255,0.95)');
					var trackColor = barColor == 'rgba(255,255,255,0.95)' ? 'rgba(255,255,255,0.25)' : '#E2E2E2';
					var size = parseInt($(this).data('size')) || 50;
					$(this).easyPieChart({
						barColor: barColor,
						trackColor: trackColor,
						scaleColor: false,
						lineCap: 'butt',
						lineWidth: parseInt(size/10),
						animate: ace.vars['old_ie'] ? false : 1000,
						size: size
					});
				})
			
				$('.sparkline').each(function(){
					var $box = $(this).closest('.infobox');
					var barColor = !$box.hasClass('infobox-dark') ? $box.css('color') : '#FFF';
					$(this).sparkline('html',
									 {
										tagValuesAttribute:'data-values',
										type: 'bar',
										barColor: barColor ,
										chartRangeMin:$(this).data('min') || 0
									 });
				});
			
			
			  //flot chart resize plugin, somehow manipulates default browser resize event to optimize it!
			  //but sometimes it brings up errors with normal resize event handlers
			  $.resize.throttleWindow = false;
			
			  var placeholder = $('#piechart-placeholder').css({'width':'90%' , 'min-height':'150px'});
			  var data = [
				{ label: "Total Coupons",  data: <?php echo $TotalSaleCoupon;?>, color: "#A1BC31"},
				{ label: "Paid Coupons",  data: <?php echo $TotalPaidCoupon;?>, color: "#2091CF"},
				{ label: "Unpaid Coupons",  data: <?php echo $TotalUnpaidCoupon;?>, color: "#AF4E96"}
			  ]
			  function drawPieChart(placeholder, data, position) {
			 	  $.plot(placeholder, data, {
					series: {
						pie: {
							show: true,
							tilt:0.8,
							highlight: {
								opacity: 0.25
							},
							stroke: {
								color: '#fff',
								width: 2
							},
							startAngle: 2
						}
					},
					legend: {
						show: true,
						position: position || "ne", 
						labelBoxBorderColor: null,
						margin:[-30,15]
					}
					,
					grid: {
						hoverable: true,
						clickable: true
					}
				 })
			 }
			 drawPieChart(placeholder, data);
			
			 /**
			 we saved the drawing function and the data to redraw with different position later when switching to RTL mode dynamically
			 so that's not needed actually.
			 */
			 placeholder.data('chart', data);
			 placeholder.data('draw', drawPieChart);
			
			
			  //pie chart tooltip example
			  var $tooltip = $("<div class='tooltip top in'><div class='tooltip-inner'></div></div>").hide().appendTo('body');
			  var previousPoint = null;
			
			  placeholder.on('plothover', function (event, pos, item) {
				if(item) {
					if (previousPoint != item.seriesIndex) {
						previousPoint = item.seriesIndex;
						var tip = item.series['label'] + " : " + item.series['percent']+'%';
						$tooltip.show().children(0).text(tip);
					}
					$tooltip.css({top:pos.pageY + 10, left:pos.pageX + 10});
				} else {
					$tooltip.hide();
					previousPoint = null;
				}
				
			 });
			
				/////////////////////////////////////
				$(document).one('ajaxloadstart.page', function(e) {
					$tooltip.remove();
				});
			
			
			
			
				var d1 = [];
				for (var i = 0; i < Math.PI * 2; i += 0.5) {
					d1.push([i, Math.sin(i)]);
				}
			
				var d2 = [];
				for (var i = 0; i < Math.PI * 2; i += 0.5) {
					d2.push([i, Math.cos(i)]);
				}
			
				var d3 = [];
				for (var i = 0; i < Math.PI * 2; i += 0.2) {
					d3.push([i, Math.tan(i)]);
				}
				
			
				var sales_charts = $('#sales-charts').css({'width':'100%' , 'height':'220px'});
				$.plot("#sales-charts", [
					{ label: "Domains", data: d1 },
					{ label: "Hosting", data: d2 },
					{ label: "Services", data: d3 }
				], {
					hoverable: true,
					shadowSize: 0,
					series: {
						lines: { show: true },
						points: { show: true }
					},
					xaxis: {
						tickLength: 0
					},
					yaxis: {
						ticks: 10,
						min: -2,
						max: 2,
						tickDecimals: 3
					},
					grid: {
						backgroundColor: { colors: [ "#fff", "#fff" ] },
						borderWidth: 1,
						borderColor:'#555'
					}
				});
			
			
				$('#recent-box [data-rel="tooltip"]').tooltip({placement: tooltip_placement});
				function tooltip_placement(context, source) {
					var $source = $(source);
					var $parent = $source.closest('.tab-content')
					var off1 = $parent.offset();
					var w1 = $parent.width();
			
					var off2 = $source.offset();
					//var w2 = $source.width();
			
					if( parseInt(off2.left) < parseInt(off1.left) + parseInt(w1 / 2) ) return 'right';
					return 'left';
				}
			
			
				$('.dialogs,.comments').ace_scroll({
					size: 300
			    });
				
				
				//Android's default browser somehow is confused when tapping on label which will lead to dragging the task
				//so disable dragging when clicking on label
				var agent = navigator.userAgent.toLowerCase();
				if(ace.vars['touch'] && ace.vars['android']) {
				  $('#tasks').on('touchstart', function(e){
					var li = $(e.target).closest('#tasks li');
					if(li.length == 0)return;
					var label = li.find('label.inline').get(0);
					if(label == e.target || $.contains(label, e.target)) e.stopImmediatePropagation() ;
				  });
				}
			
				$('#tasks').sortable({
					opacity:0.8,
					revert:true,
					forceHelperSize:true,
					placeholder: 'draggable-placeholder',
					forcePlaceholderSize:true,
					tolerance:'pointer',
					stop: function( event, ui ) {
						//just for Chrome!!!! so that dropdowns on items don't appear below other items after being moved
						$(ui.item).css('z-index', 'auto');
					}
					}
				);
				$('#tasks').disableSelection();
				$('#tasks input:checkbox').removeAttr('checked').on('click', function(){
					if(this.checked) $(this).closest('li').addClass('selected');
					else $(this).closest('li').removeClass('selected');
				});
			
			
				//show the dropdowns on top or bottom depending on window height and menu position
				$('#task-tab .dropdown-hover').on('mouseenter', function(e) {
					var offset = $(this).offset();
			
					var $w = $(window)
					if (offset.top > $w.scrollTop() + $w.innerHeight() - 100) 
						$(this).addClass('dropup');
					else $(this).removeClass('dropup');
				});
			
			})
		</script>