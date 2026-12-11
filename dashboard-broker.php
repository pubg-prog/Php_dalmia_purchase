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
	  $query_total="select SUM(CASE WHEN coupon_type='buy' THEN coupon_points END) AS 'TotalBuyCoupon',
	  SUM(CASE WHEN coupon_type='buy' and payment_status='paid' THEN coupon_points END) AS 'TotalPaidCoupon',
	  SUM(CASE WHEN coupon_type='buy' and payment_status='unpaid' THEN coupon_points END) AS 'TotalUnpaidCoupon',
      SUM(CASE WHEN coupon_type='sale' THEN coupon_points END) AS 'TotalSaleCoupon',
	  SUM(CASE WHEN coupon_type='sale' and payment_status='paid' THEN coupon_points END) AS 'TotalTransCoupon',
	  SUM(CASE WHEN coupon_type='sale' and payment_status='unpaid' THEN coupon_points END) AS 'TotalUnTransCoupon',
	  SUM(CASE WHEN coupon_type='buy' and payment_status='paid' THEN coupon_amount END) AS 'TotalBuyCouponAmt',
	  SUM(CASE WHEN coupon_type='sale' and payment_status='paid' THEN coupon_amount END) AS 'TotalSaleCouponAmt',
	  SUM(CASE WHEN coupon_type='buy' and payment_status='paid' and payment_type='online' THEN coupon_amount END) AS 'TotalDabitCouponAmt',
	  SUM(CASE WHEN coupon_type='sale' and payment_status='paid' and payment_type='online' THEN coupon_amount END) AS 'TotalCreditCouponAmt',
	  SUM(CASE WHEN coupon_type='buy' and MONTH(coupon_buy_date) = MONTH(CURRENT_DATE()) THEN total_points END) AS 'TotalMonthCoupon',
	  SUM(CASE WHEN coupon_type='buy' and payment_status='paid' and MONTH(coupon_buy_date) = MONTH(CURRENT_DATE()) THEN total_points END) AS 'TotalMonthTransCoupon',
	  SUM(CASE WHEN coupon_type='buy' and payment_status='unpaid' and MONTH(coupon_buy_date) = MONTH(CURRENT_DATE()) THEN total_points END) AS 'TotalMonthUnTransCoupon'
	  from ts_coupon_points WHERE coupon_buyer_id='".$user_id."'";
	 $arr_data = $db->fetchRow($query_total);
	 $TotalBuyCoupon=$arr_data['TotalBuyCoupon'];	 
	 $TotalPaidCoupon=$arr_data['TotalPaidCoupon'];
	 $TotalUnpaidCoupon=$arr_data['TotalUnpaidCoupon'];
	  $TotalSaleCoupon=$arr_data['TotalSaleCoupon'];
	  $TotalTransCoupon=$arr_data['TotalTransCoupon'];
	  $TotalUnTransCoupon=$arr_data['TotalUnTransCoupon'];
	  $TotalCoupons=$arr_data['TotalMonthCoupon'];
	  $TotalPaidCoupons=$arr_data['TotalMonthTransCoupon'];
	  $TotalUnPaidCoupons=$arr_data['TotalMonthUnTransCoupon'];
	  $TotalBuyCouponAmt=$arr_data['TotalBuyCouponAmt'];
	  $TotalSaleCouponAmt=$arr_data['TotalSaleCouponAmt'];
	  $TotalDabitCouponAmt=$arr_data['TotalDabitCouponAmt'];
	  $TotalCreditCouponAmt=$arr_data['TotalCreditCouponAmt'];
	  
	  $queryCustomer="SELECT * FROM ts_employee WHERE emp_no='".$user_id."'"; 
      $arr_cust_data = $db->fetchResult($queryCustomer);	
	 //print_r($arr_data);
	/*select sum(if(coupon_type ='buy')) as `total_open_coupon`,
	sum(if(question_106='Home' ,1,0)) as `question_106`,
	sum(if(question_484='Yes',1,0)) as `question_484`,
	sum(if(question_314='More than 48 hours' ,1,0)) as `question_314`,
	sum(if(question_315='Yes' ,1,0)) as `question_315`, FROM form_data_1
	*/
	?>


			<div class="row">
						
							<div class="col-xs-12">
                            <div class="space-6"></div>
							

									<div class="col-sm-7 infobox-container">
									<div class="widget-header widget-header-flat widget-header-small" style="text-align:left;">
												<h5 class="widget-title">
													<i class="ace-icon fa fa-check"></i>
													Total Buy Money Coupons Paid/Unpaid
												</h5>

												
											</div>
										<div class="infobox infobox-pink">
											<div class="infobox-icon">
												<i class="ace-icon fa fa-glass"></i>
											</div>

											<div class="infobox-data">
												<span class="infobox-data-number"><?php echo $TotalBuyCoupon;?> -Total</span>
												<div class="infobox-content">Money Coupons Buy</div>
											</div>

											
										</div>

										<div class="infobox infobox-green">
											<div class="infobox-icon">
												<i class="ace-icon fa fa-shopping-cart"></i>
											</div>

											<div class="infobox-data">
												<span class="infobox-data-number"><?php echo $TotalPaidCoupon;?> -Total</span>
												<div class="infobox-content">Paid Money Coupons </div>
											</div>


										</div>

										<div class="infobox infobox-red">
											<div class="infobox-icon">
												<i class="ace-icon fa fa-glass"></i>
											</div>

											<div class="infobox-data">
												<span class="infobox-data-number"><?php echo $TotalUnpaidCoupon;?></span>
												<div class="infobox-content">Unpaid Coupons</div>
											</div>
											
										</div>
<div class="widget-header widget-header-flat widget-header-small" style="text-align:left;">
												<h5 class="widget-title">
													<i class="ace-icon fa fa-check"></i>
													Total Sale Money Coupons Transfered/Untransfered
												</h5>

												
											</div>
										<div class="infobox infobox-blue">
											<div class="infobox-icon">
												<i class="ace-icon fa fa-glass"></i>
											</div>

											<div class="infobox-data">
												<span class="infobox-data-number"><?php echo $TotalSaleCoupon;?> -Total</span>
												<div class="infobox-content">Money Coupons Sale</div>
											</div>

											
										</div>

										<div class="infobox infobox-orange">
											<div class="infobox-icon">
												<i class="ace-icon fa fa-shopping-cart"></i>
											</div>

											<div class="infobox-data">
												<span class="infobox-data-number"><?php echo $TotalTransCoupon;?> -Total</span>
												<div class="infobox-content">Coupons Transfered</div>
											</div>


										</div>

										<div class="infobox infobox-brown">
											<div class="infobox-icon">
												<i class="ace-icon fa fa-glass"></i>
											</div>

											<div class="infobox-data">
												<span class="infobox-data-number"><?php echo $TotalUnTransCoupon;?></span>
												<div class="infobox-content">Coupons Untransfered</div>
											</div>
											
										</div>
<div class="widget-header widget-header-flat widget-header-small" style="text-align:left;">
												<h5 class="widget-title">
													<i class="ace-icon fa fa-check"></i>
													Current Months Total Buy Money Coupons
												</h5>

												
											</div>
										<div class="infobox infobox-green">
											<div class="infobox-icon">
												<i class="ace-icon fa fa-glass"></i>
											</div>

											<div class="infobox-data">
												<span class="infobox-data-number"><?php echo $TotalCoupons;?> -Total</span>
												<div class="infobox-content">Money Coupons Buy</div>
											</div>

											
										</div>

										<div class="infobox infobox-purple">
											<div class="infobox-icon">
												<i class="ace-icon fa fa-shopping-cart"></i>
											</div>

											<div class="infobox-data">
												<span class="infobox-data-number"><?php echo $TotalPaidCoupons;?> -Total</span>
												<div class="infobox-content">Money Coupons</div>
											</div>


										</div>

										<div class="infobox infobox-grey">
											<div class="infobox-icon">
												<i class="ace-icon fa fa-glass"></i>
											</div>

											<div class="infobox-data">
												<span class="infobox-data-number"><?php echo $TotalUnPaidCoupons;?></span>
												<div class="infobox-content">Money Coupons</div>
											</div>
											
										</div>
										<div class="space-18"></div>
<div class="widget-header widget-header-flat widget-header-small" style="text-align:left;">
												<h5 class="widget-title">
													<i class="ace-icon fa fa-check"></i>
													Total Payment Dabit/Credit
												</h5>

												
											</div>
										<div class="infobox infobox-green infobox- infobox-dark">
											<div class="infobox-icon">
												<i class="ace-icon fa fa-briefcase"></i>
											</div>

											<div class="infobox-data">
												<div class="infobox-content"><?php echo $TotalSaleCouponAmt;?></div>
												<div class="infobox-content">Credited Payments</div>
											</div>
										</div>

										<div class="infobox infobox-blue infobox-small infobox-dark">
											<div class="infobox-chart">
												<span class="sparkline" data-values="3,4,2,3,4,4,2,2"></span>
											</div>

											<div class="infobox-data">
												<div class="infobox-content">Online</div>
												<div class="infobox-content"><?php echo $TotalCreditCouponAmt;?></div>
											</div>
										</div>

										<div class="infobox infobox-grey infobox-small infobox-dark">
											<div class="infobox-icon">
												<i class="ace-icon fa fa-download"></i>
											</div>

											<div class="infobox-data">
												<div class="infobox-content">Paytm</div>
												<div class="infobox-content">0000</div>
											</div>
										</div>
										<div class="infobox infobox-red infobox-small infobox-dark">
											<div class="infobox-progress">
												<div class="infobox-icon">
												<i class="ace-icon fa fa-briefcase"></i>
											</div>
											</div>
											<div class="infobox-data">
												<div class="infobox-content">Cash</div>
												<div class="infobox-content">000</div>
											</div>
										</div>
										<div class="infobox infobox-blue infobox- infobox-dark">
											<div class="infobox-icon">
												<i class="ace-icon fa fa-briefcase"></i>
											</div>
											<div class="infobox-data">
												<div class="infobox-content"><?php echo $TotalBuyCouponAmt;?></div>
												<div class="infobox-content">Dabited Payment</div>
											</div>
										</div>
										<div class="infobox infobox-purple infobox-small infobox-dark">
											<div class="infobox-chart">
												<span class="sparkline" data-values="3,4,2,3,4"></span>
											</div>

											<div class="infobox-data">
												<div class="infobox-content">Online</div>
												<div class="infobox-content"><?php echo $TotalDabitCouponAmt;?></div>
											</div>
										</div>
										<div class="infobox infobox-blue infobox-small infobox-dark">
											<div class="infobox-icon">
												<i class="ace-icon fa fa-hdd-o"></i>
											</div>
	
											<div class="infobox-data">
												<div class="infobox-content">Paytm</div>
												<div class="infobox-content">000</div>
											</div>
										</div>
										<div class="infobox infobox-grey infobox-small infobox-dark">
											<div class="infobox-chart">
												<span class="sparkline" data-values="3,4,2,3,4,4,2,2"></span>
											</div>

											<div class="infobox-data">
												<div class="infobox-content">Cash</div>
												<div class="infobox-content">000</div>
											</div>
										</div>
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
													Top Ten Buyers
												</h5>												
											</div>
													<div class="clearfix">
													<table class="table table-bordered table-striped">
														<thead class="thin-border-bottom">
															<tr>
																<th>
																	<h4 class="bigger pull-center">User Name</h4>
																</th>

																<th>
																	<h4 class="bigger pull-center"> Money Coupons</h4>
																</th>

																<th class="hidden-480">
																	<h4 class="bigger pull-center">Coupon Status</h4>
																</th>
															</tr>
														</thead>

														<tbody>
														<?php
									    foreach($arr_cust_data as $value)
											       {
													   
													  
													   ?>
															<tr>
															<?php
															 $query_cust_list="SELECT 
															SUM(CASE WHEN coupon_type='sale' and payment_status='paid' THEN total_points END) AS 'TotalCustCoupon1'
														 FROM ts_coupon_points WHERE coupon_buyer_id='".$user_id."' and coupon_saler_id='".$value['id']."'";
															 $arr_cust_coupons = $db->fetchRow($query_cust_list);
	                                                        $TotalCustCoupon=$arr_cust_coupons['TotalCustCoupon1'];
															 ?>
																<td><?php echo $value['user_name'];?></td>
																<td>
																
																	<span class="label label-warning arrowed arrowed-right"><?php echo $TotalCustCoupon;?></span>
																</td>

																<td class="hidden-480">
																<?php 
															if($value['emp_status']==1)
															{
																echo "<span class='label label-success arrowed-in arrowed-in-right'>Active</span>";
																
															}
															else 
															{
																echo "<span class='label label-danger arrowed'>InActive</span>";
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
														</div>

														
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
				{ label: "Dabited Payment",  data: <?php echo $TotalBuyCouponAmt;?>, color: "#68BC31"},
				{ label: "Credited Payment",  data: <?php echo $TotalSaleCouponAmt;?>, color: "#2091CF"},
				{ label: "Buy Paid Coupons",  data: <?php echo $TotalPaidCoupon;?>, color: "#AF4E96"},
				{ label: "Sale Coupons  ",  data: <?php echo $TotalTransCoupon;?>, color: "#EA4EB1"}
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