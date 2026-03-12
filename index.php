<?php
require_once 'include/connection.php';
$stmt = $pdo->prepare("
    SELECT * FROM sliders 
    WHERE status = 1 AND is_delete = 0
    ORDER BY id ASC
");

$stmt->execute();
$rows = $stmt->fetchAll();

$tabs = [];
foreach($rows as $row){
    $tabs[$row['tab_title']][] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>DelphianLogic</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background:#153d57;
font-family:Arial;
color:white;
}

.section{
padding:70px 0;
}

.tab-box{
background:#f3f3f3;
color:#333;
padding:18px;
margin-bottom:15px;
display:flex;
justify-content:space-between;
align-items:center;
cursor:pointer;
border-radius:6px;
}

.tab-box span{
font-weight:600;
}

.mobile-slider{
display:none;
margin-bottom:20px;
}

.slider-box{
display:none;
}

.slider-box.active{
display:block;
}

.slider-box img{
width:100%;
border-radius:6px;
}

.learn-btn{
color:white;
font-weight:600;
text-decoration:none;
}

.learn-btn img{
width:15px;
margin-left:6px;
}

@media(max-width:991px){

.desktop-slider{
display:none;
}

}
.carousel-caption{top:0px;color:#333;}
</style>

</head>

<body>

<section class="section">
	<div class="container">
		<div class="text-center mb-5">
			<h2>DelphianLogic in Action</h2>
			<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit.</p>
		</div>

		<div class="row">
			<div class="col-lg-4">
				<?php 
				$i=0;
				foreach($tabs as $tab=>$sliders):
				$i++;
				?>

				<div class="tab-box" data-tab="tab<?=$i?>">
					<span><?=$tab?></span>
				</div>


				<div class="mobile-slider" id="mobile-tab<?=$i?>">
					<div id="mobileCarousel<?=$i?>" class="carousel slide">
						<div class="carousel-inner">
						<?php 
						$j=0;
						foreach($sliders as $slider):
						$j++;
						?>

						<div class="carousel-item <?=$j==1?'active':''?>">
							<img src="uploads/<?=$slider['slider_image']?>" class="d-block w-100">
							<div class="text-center mt-3">
								<h4><?=$slider['title']?></h4>
								<p><?=$slider['description']?></p>
								<a href="<?=$slider['link_url']?>" class="learn-btn">
									<?=$slider['link_text']?> 
									<img src="files/images/arrow-right.svg">
								</a>
							</div>
						</div>

						<?php endforeach; ?>
						</div>
					</div>
				</div>
			<?php endforeach; ?>
		</div>

		<!-- RIGHT SIDE SLIDER (DESKTOP) -->
		<div class="col-lg-8 desktop-slider">
			<?php 
			$i=0;
			foreach($tabs as $tab=>$sliders):
			$i++;
			?>
			<div class="slider-box <?=$i==1?'active':''?>" id="tab<?=$i?>">
				<div id="desktopCarousel<?=$i?>" class="carousel slide">
					<div class="carousel-inner">
					<?php 
					$j=0;
					foreach($sliders as $slider):
					$j++;
					?>

					<div class="carousel-item <?=$j==1?'active':''?>">
						<img src="uploads/<?=$slider['slider_image']?>" class="d-block w-100">
						<div class="carousel-caption">

							<h3><?=$slider['title']?></h3>

							<p><?=$slider['description']?></p>

							<a href="<?=$slider['link_url']?>" class="learn-btn">
								<?=$slider['link_text']?> 
								<img src="files/images/arrow-right.svg">
							</a>

						</div>

					</div>

					<?php endforeach; ?>
					</div>
				</div>
			</div>

		<?php endforeach; ?>

		</div>

		</div>

</div>

</section>



<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>


<script>

$('.tab-box').click(function(){

let tab = $(this).data('tab');

if($(window).width() > 991){

$('.slider-box').removeClass('active');
$('#'+tab).addClass('active');

}else{

let mobileSlider = $('#mobile-'+tab);

$('.mobile-slider').not(mobileSlider).slideUp();
mobileSlider.slideToggle();

}

});

</script>

</body>
</html>