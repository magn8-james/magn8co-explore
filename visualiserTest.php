<?php
include 'load.php';

$cards = 
[
    [
        'id' => '1',
        'title' => 'Card 1',
		'x' => 50,
		'y' => 150,
        'connections' => 
		[
            ['id' => '2', 'minPercent' => 40, 'maxPercent' => 65],
            ['id' => '3', 'minPercent' => 66, 'maxPercent' => 100],
        ]
    ],
    [
        'id' => '2',
        'title' => 'Card 2',
		'x' => 300,
		'y' => 25,
        'connections' => 
		[
            ['id' => '4', 'minPercent' => 70, 'maxPercent' => 100],
        ]
    ],
    [
        'id' => '3',
        'title' => 'Card 3',
		'x' => 300,
		'y' => 275,
        'connections' => []
	],
    [
        'id' => '4',
        'title' => 'Card 4',
		'x' => 550,
		'y' => 25,
        'connections' => []
	],
];

get_header_top();
?>
<script src="assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
<link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">

<body class="horizontal-nav skin-megna fixed-layout">
<?php
get_header_end();
?>
<div class="preloader">
	<div class="loader">
		<div class="loader__figure"></div>
		<p class="loader__label">VisualiserTest</p>
	</div>
</div>
<div id="main-wrapper">
    <?php
		get_topbar();
		get_leftbar();
    ?>
	<div class="page-wrapper">
		<div class="container-fluid">
			<div class="row page-titles">
				<div class="col-5 align-self-center">
					<h2 class="text-themecolor w600">TEST</h2>
				</div>
				<div class="col-7 align-self-center text-right">
					<div class="d-flex justify-content-end align-items-center">
						<ol class="breadcrumb">
							<li class="breadcrumb-item"><a href="index.php">Home</a></li>
							<li class="breadcrumb-item active">Visualiser Test</li>
						</ol>
					</div>
				</div>
			</div>

			<div class="row" style="height: 75svh;">
				<div class="col-4">
					<div class="card">
						<div class="card-body">
							<h4 class="card-title section_title">Test</h4>
						</div>
					</div>
				</div>
				<div class="col-8">
					<div class="visualiser" id="visualiser">
					    <canvas id="connections"></canvas>
						<?php 
							foreach ($cards as $card)
							{
						?>
								<div class="assessment" id="<?= $card['id'] ?>" data-connections='<?= json_encode($card['connections']) ?>' style="left: <?= $card['x'] ?>px; top: <?= $card['y'] ?>px;">
									<?= $card['title'] ?>
								</div>
						<?php 
							} 
						?>
					</div>
				</div>
			</div>
		</div>
	</div>

	<script>
		$(document).ready(function () 
		{
			const container = $('#visualiser');
			const canvas = $('#connections')[0];
			const ctx = canvas.getContext('2d');
			
			canvas.width = container.width();
			canvas.height = container.height();

			function drawConnections() 
			{
				ctx.clearRect(0, 0, canvas.width, canvas.height);

				$('.assessment').each(function () 
				{
					const card = $(this);
					const connections = JSON.parse(card.attr('data-connections'));
					const cardOffset = card.offset();
					const cardRightCenter = 
					{
						x: cardOffset.left + card.width() - container.offset().left, // Right center
						y: cardOffset.top + card.height() / 2 - container.offset().top
					};

					connections.forEach(conn => 
					{
						const target = $(`#${conn.id}`);
						if (target.length) 
						{
							const targetOffset = target.offset();
							const targetLeftCenter = 
							{
								x: targetOffset.left - container.offset().left, // Left center
								y: targetOffset.top + target.height() / 2 - container.offset().top
							};

							ctx.beginPath();
							ctx.moveTo(cardRightCenter.x, cardRightCenter.y);
							ctx.lineTo(targetLeftCenter.x, targetLeftCenter.y);
							ctx.strokeStyle = '#000';
							ctx.lineWidth = 2;
							ctx.stroke();

							const midX = (cardRightCenter.x + targetLeftCenter.x) / 2;
							const midY = (cardRightCenter.y + targetLeftCenter.y) / 2;
							const dx = targetLeftCenter.x - cardRightCenter.x;
							const dy = targetLeftCenter.y - cardRightCenter.y;
							const dist = Math.sqrt(dx * dx + dy * dy);
							const offset = 20; // Offset distance for text

							const offsetX = -dy / dist * offset;
							const offsetY = dx / dist * offset;

							const text = `${conn.minPercent}-${conn.maxPercent}%`;
							ctx.font = '12px Arial';
							ctx.fillStyle = '#000';
							ctx.fillText(text, midX + offsetX, midY + offsetY);
						}
					});
				});
			}
            
			drawConnections();

			// Make cards draggable
			$('.assessment').draggable({
				containment: '#visualiser',
				drag: drawConnections,
				stop: drawConnections
			});
		});
	</script>

	<style>
		#visualiser 
		{
            position: relative;
			width: 100%;
			height: 100%;
            border: 1px solid #ccc;
            overflow: hidden;
        }

		.assessment 
		{
            position: absolute;
            width: 150px;
            height: 100px;
            background-color: #f9f9f9;
            border: 1px solid #aaa;
            box-shadow: 2px 2px 5px rgba(0,0,0,0.2);
            cursor: grab;
            text-align: center;
            line-height: 100px;
        }

		canvas 
		{
            position: absolute;
            top: 0;
            left: 0;
            pointer-events: none;
        }
	</style>

	<footer class="footer">
        <?php include("inc/footer-text.php"); ?>
	</footer>
</div>
<!-- ============================================================== -->
<!-- All Jquery -->
<!-- ============================================================== -->
<!-- Bootstrap popper Core JavaScript -->
<script src="assets/node_modules/popper/popper.min.js"></script>
<script src="assets/node_modules/bootstrap/dist/js/bootstrap.min.js"></script>
<!-- slimscrollbar scrollbar JavaScript -->
<script src="dist/js/perfect-scrollbar.jquery.min.js"></script>
<!--Wave Effects -->
<script src="dist/js/waves.js"></script>
<!--Menu sidebar -->
<script src="dist/js/sidebarmenu.js"></script>
<!--Custom JavaScript -->
<script src="dist/js/custom.min.js"></script>
</body>
</html>