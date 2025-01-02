<?php
		include('models/config.php');

		

		$payment = new payment();

		

		

		

		

		

		$page_title	=	'Dashboard';

		

?>

<!DOCTYPE html>

<html>

<head>

  <meta charset="utf-8">

  <meta http-equiv="X-UA-Compatible" content="IE=edge">

  <title><?php echo $page_title;?></title>

  <!-- Tell the browser to be responsive to screen width -->

  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">

  

  <?php $util->gits_head();?>



  <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->

  <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->

  <!--[if lt IE 9]>

  <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>

  <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>

  <![endif]-->

</head>

<body class="hold-transition skin-blue sidebar-mini">

<div class="wrapper">



  <?php include('includes/messages.php')?>

  <!-- Left side column. contains the logo and sidebar -->

  

<?php include('includes/header.php')?>

  <!-- Content Wrapper. Contains page content -->

  

  

  <div class="content-wrapper">

    <!-- Content Header (Page header) -->

    <section class="content-header">

      <h1>

      Dashboard

        <small>Kashif Packages</small>

      </h1>

    </section>



    <!-- Main content -->

    <section class="content">

      <!-- show Sales and Purchase cards -->
      <div class="row">
        <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-aqua">
            <div class="inner">
              <h3>
                <?php
                  $total_sales = $payment->get_total_sales();
                  echo number_format($total_sales, 2);
                ?>
              </h3>
              <p>Total Sales</p>
              <h4>
                <?php
                  $total_sales_credits = $payment->get_total_sales_credits();
                  echo "Credits: " . number_format($total_sales_credits, 2);
                ?>
              </h4>
              <h4>
                <?php
                  $total_sales_balance = $payment->get_total_sales_balance();
                  echo "Balance: " . number_format($total_sales_balance, 2);
                ?>
              </h4>
            </div>
            <div class="icon">
              <i class="ion ion-bag"></i>
            </div>
            <a href="customers_ladger.php" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
          </div>
        </div>
        <!-- ./col -->
        <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-green">
            <div class="inner">
              <h3>
                <?php
                  $total_purchases = $payment->get_total_purchases();
                  echo number_format($total_purchases, 2);
                ?>
              </h3>
              <p>Total Purchases</p>
              <h4>
                <?php
                  $total_purchases_credits = $payment->get_total_purchases_credits();
                  echo "Credits: " . number_format($total_purchases_credits, 2);
                ?>
              </h4>
              <h4>
                <?php
                  $total_purchases_balance = $payment->get_total_purchases_balance();
                  echo "Balance: " . number_format($total_purchases_balance, 2);
                ?>
              </h4>
            </div>
            <div class="icon">
              <i class="ion ion-stats-bars"></i>
            </div>
            <a href="customers_ladger_purchase.php" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
          </div>
        </div>
        <!-- ./col -->
         <!-- show one col for sales - purchases -->
        <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-yellow">
            <div class="inner">
              <h3>
                <?php
                  $total_sales = $payment->get_total_sales();
                  $total_purchases = $payment->get_total_purchases();
                  $total = $total_sales - $total_purchases;
                  echo number_format($total, 2);
                ?>
              </h3>
              <p>Sales - Purchase</p>
              <h4>
                <?php
                  $total_sales_credits = $payment->get_total_sales_credits();
                  $total_purchases_credits = $payment->get_total_purchases_credits();
                  $total_credits = $total_sales_credits - $total_purchases_credits;
                  echo "S Credits - P Credits: " . number_format($total_credits, 2);
                ?>
              </h4>
              <h4>
                <?php
                  $total_sales_balance = $payment->get_total_sales_balance();
                  $total_purchases_balance = $payment->get_total_purchases_balance();
                  $total_balance = $total_sales_balance - $total_purchases_balance;
                  echo "S Balance - P Balance: " . number_format($total_balance, 2);
                ?>
              </h4>
            </div>
            <div class="icon">
              <i class="ion ion-stats-bars"></i>
            </div>
            <a href="" class="small-box-footer">Balance<i class="fa fa-arrow-circle-right"></i></a>
          </div>
      </div>
      <!-- end show Sales and Purchase cards -->

      <div class="row">

        <div class="col-md-6">

          <!-- AREA CHART -->

          <div class="box box-primary">

            <div class="box-header with-border">

              <h3 class="box-title">Expenses</h3>



              <div class="box-tools pull-right">

                <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i>

                </button>

                   

              </div>

            </div>

            <div class="box-body">

              <div class="chart">

                <canvas id="expense" style="height:250px"></canvas>

              </div>

            </div>

            <!-- /.box-body -->

          </div>

          <!-- /.box -->



          <!-- DONUT CHART -->

          

          <!-- /.box -->



        </div>

        

        

        <div class="col-md-6">

          <!-- AREA CHART -->

          <div class="box box-primary">

            <div class="box-header with-border">

              <h3 class="box-title">Income </h3>



              <div class="box-tools pull-right">

                <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i>

                </button>

                   

              </div>

            </div>

            <div class="box-body">

              <div class="chart">

                <canvas id="income" style="height:250px"></canvas>

              </div>

            </div>

            <!-- /.box-body -->

          </div>

          <!-- /.box -->



          <!-- DONUT CHART -->

          

          <!-- /.box -->



        </div>

        

        

        

        <div class="col-md-6">

          <!-- AREA CHART -->

          <div class="box box-primary">

            <div class="box-header with-border">

              <h3 class="box-title">Expenses/ Income </h3>



              <div class="box-tools pull-right">

                <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i>

                </button>

                   

              </div>

            </div>

            <div class="box-body">

              <div class="chart">

                <canvas id="income_expense" style="height:250px"></canvas>

              </div>

            </div>

            <!-- /.box-body -->

          </div>

          <!-- /.box -->



          <!-- DONUT CHART -->

          

          <!-- /.box -->



        </div>

        

        

        

        

        <!-- /.col (LEFT) -->

        <div class="col-md-6">

          <!-- LINE CHART -->

          

          <!-- /.box -->



          <!-- BAR CHART -->

          <div class="box box-success">

            <div class="box-header with-border">

              <h3 class="box-title">Expense / Income </h3>



              <div class="box-tools pull-right">

                <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i>

                </button>

                   

              </div>

            </div>

            <div class="box-body">

              <div class="chart">

                <canvas id="barChart" style="height:230px"></canvas>

              </div>

            </div>

            <!-- /.box-body -->

          </div>

          <!-- /.box -->



        </div>

        

        

        

        

        

        

       

        

        

        

        <!-- /.col (RIGHT) -->

      </div>

      <!-- /.row -->



    </section>

    <!-- /.content -->

  </div>

  

  

  <script>

  $(function () {

    /* ChartJS

     * -------

     * Here we will create a few charts using ChartJS

     */



    //--------------

    //- AREA CHART -

    //--------------



    // Get context with jQuery - using jQuery's .get() method.

    var areaChartCanvas = $("#expense").get(0).getContext("2d");

	

    // This will get the first returned node in the jQuery collection.

    var areaChart = new Chart(areaChartCanvas);



    var areaChartData = {

      labels: [ <?php for ($i = 0; $i <=  11; $i++) {

    echo  date(' "M Y", ', strtotime( date( 'Y-m-01' )." -$i months"));}?>],

      datasets: [

        

        {

          label: "Expense",

          fillColor: "#e6713c",

          strokeColor: "#e6713c",

          pointColor: "#3b8bba",

          pointStrokeColor: "rgba(60,141,188,1)",

          pointHighlightFill: "#fff",

          pointHighlightStroke: "rgba(60,141,188,1)",

		  

          data: [<?php for ($i = 0; $i <=  11; $i++) {

     $month	=	  date('m', strtotime( date( 'Y-m-01' )." -$i months"));

	 $year	=	  date('Y', strtotime( date( 'Y-m-01' )." -$i months"));

		 echo $payment->get_payment_by_month($month,$year,1),',';

		 }

	?>]

        }

      ]

    };



    var areaChartOptions = {

      //Boolean - If we should show the scale at all

      showScale: true,

      //Boolean - Whether grid lines are shown across the chart

      scaleShowGridLines: false,

      //String - Colour of the grid lines

      scaleGridLineColor: "rgba(0,0,0,.05)",

      //Number - Width of the grid lines

      scaleGridLineWidth: 1,

      //Boolean - Whether to show horizontal lines (except X axis)

      scaleShowHorizontalLines: true,

      //Boolean - Whether to show vertical lines (except Y axis)

      scaleShowVerticalLines: true,

      //Boolean - Whether the line is curved between points

      bezierCurve: true,

      //Number - Tension of the bezier curve between points

      bezierCurveTension: 0.3,

      //Boolean - Whether to show a dot for each point

      pointDot: false,

      //Number - Radius of each point dot in pixels

      pointDotRadius: 4,

      //Number - Pixel width of point dot stroke

      pointDotStrokeWidth: 1,

      //Number - amount extra to add to the radius to cater for hit detection outside the drawn point

      pointHitDetectionRadius: 20,

      //Boolean - Whether to show a stroke for datasets

      datasetStroke: true,

      //Number - Pixel width of dataset stroke

      datasetStrokeWidth: 2,

      //Boolean - Whether to fill the dataset with a color

      datasetFill: true,

      //String - A legend template

     
      //Boolean - whether to maintain the starting aspect ratio or not when responsive, if set to false, will take up entire container

      maintainAspectRatio: true,

      //Boolean - whether to make the chart responsive to window resizing

      responsive: true

    };



    //Create the line chart

    areaChart.Line(areaChartData, areaChartOptions);

	

	

	

	

	

	

	

	

	

    // Get context with jQuery - using jQuery's .get() method.

    var areaChartCanvas = $("#income").get(0).getContext("2d");

	

    // This will get the first returned node in the jQuery collection.

    var areaChart = new Chart(areaChartCanvas);



    var areaChartData = {

      labels: [<?php for ($i = 0; $i <=  11; $i++) {

    echo  date(' "M Y", ', strtotime( date( 'Y-m-01' )." -$i months"));}?>],

      datasets: [

        {

          label: "Income",

          fillColor: "#86bf69",

          strokeColor: "#86bf69",

          pointColor: "#86bf69",

          pointStrokeColor: "#c1c7d1",

          pointHighlightFill: "#fff",

          pointHighlightStroke: "rgba(220,220,220,1)",

          data: [<?php for ($i = 0; $i <=  11; $i++) {

     $month	=	  date('m', strtotime( date( 'Y-m-01' )." -$i months"));

	 $year	=	  date('Y', strtotime( date( 'Y-m-01' )." -$i months"));

		 echo $payment->get_payment_by_month($month,$year,0),',';

		 }

	?>]

        },

        

      ]

    };



    var areaChartOptions = {

      //Boolean - If we should show the scale at all

      showScale: true,

      //Boolean - Whether grid lines are shown across the chart

      scaleShowGridLines: false,

      //String - Colour of the grid lines

      scaleGridLineColor: "rgba(0,0,0,.05)",

      //Number - Width of the grid lines

      scaleGridLineWidth: 1,

      //Boolean - Whether to show horizontal lines (except X axis)

      scaleShowHorizontalLines: true,

      //Boolean - Whether to show vertical lines (except Y axis)

      scaleShowVerticalLines: true,

      //Boolean - Whether the line is curved between points

      bezierCurve: true,

      //Number - Tension of the bezier curve between points

      bezierCurveTension: 0.3,

      //Boolean - Whether to show a dot for each point

      pointDot: false,

      //Number - Radius of each point dot in pixels

      pointDotRadius: 4,

      //Number - Pixel width of point dot stroke

      pointDotStrokeWidth: 1,

      //Number - amount extra to add to the radius to cater for hit detection outside the drawn point

      pointHitDetectionRadius: 20,

      //Boolean - Whether to show a stroke for datasets

      datasetStroke: true,

      //Number - Pixel width of dataset stroke

      datasetStrokeWidth: 2,

      //Boolean - Whether to fill the dataset with a color

      datasetFill: true,

      //String - A legend template

      

      //Boolean - whether to maintain the starting aspect ratio or not when responsive, if set to false, will take up entire container

      maintainAspectRatio: true,

      //Boolean - whether to make the chart responsive to window resizing

      responsive: true

    };



    //Create the line chart

    areaChart.Line(areaChartData, areaChartOptions);

	

	

	

	

	

	

	

	

    // Get context with jQuery - using jQuery's .get() method.

    var areaChartCanvas = $("#income_expense").get(0).getContext("2d");

	

    // This will get the first returned node in the jQuery collection.

    var areaChart = new Chart(areaChartCanvas);



    var areaChartData = {

      labels: [<?php for ($i = 0; $i <=  11; $i++) {

    echo  date(' "M Y", ', strtotime( date( 'Y-m-01' )." -$i months"));}?>],

      datasets: [

        {

          label: "Expense",

          fillColor: "#e6713c",

          strokeColor: "#e6713c",

          pointColor: "#e6713c",

          pointStrokeColor: "rgba(60,141,188,1)",

          pointHighlightFill: "#fff",

          pointHighlightStroke: "rgba(60,141,188,1)",

          data: [<?php for ($i = 0; $i <=  11; $i++) {

     $month	=	  date('m', strtotime( date( 'Y-m-01' )." -$i months"));

	 $year	=	  date('Y', strtotime( date( 'Y-m-01' )." -$i months"));

		 echo $payment->get_payment_by_month($month,$year,1),',';

		 }

	?>]

        },

        {

          label: "Income",

          fillColor: "rgba(134, 191, 105, 0.62)",

          strokeColor: "rgba(134, 191, 105, 0.62)",

          pointColor: "rgba(134, 191, 105, 0.62)",

          pointStrokeColor: "#c1c7d1",

          pointHighlightFill: "#fff",

          pointHighlightStroke: "rgba(220,220,220,1)",

          data: [<?php for ($i = 0; $i <=  11; $i++) {

     $month	=	  date('m', strtotime( date( 'Y-m-01' )." -$i months"));

	 $year	=	  date('Y', strtotime( date( 'Y-m-01' )." -$i months"));

		 echo $payment->get_payment_by_month($month,$year,0),',';

		 }

	?>]

        }

      ]

    };



    var areaChartOptions = {

      //Boolean - If we should show the scale at all

      showScale: true,

      //Boolean - Whether grid lines are shown across the chart

      scaleShowGridLines: false,

      //String - Colour of the grid lines

      scaleGridLineColor: "rgba(0,0,0,.05)",

      //Number - Width of the grid lines

      scaleGridLineWidth: 1,

      //Boolean - Whether to show horizontal lines (except X axis)

      scaleShowHorizontalLines: true,

      //Boolean - Whether to show vertical lines (except Y axis)

      scaleShowVerticalLines: true,

      //Boolean - Whether the line is curved between points

      bezierCurve: true,

      //Number - Tension of the bezier curve between points

      bezierCurveTension: 0.3,

      //Boolean - Whether to show a dot for each point

      pointDot: false,

      //Number - Radius of each point dot in pixels

      pointDotRadius: 4,

      //Number - Pixel width of point dot stroke

      pointDotStrokeWidth: 1,

      //Number - amount extra to add to the radius to cater for hit detection outside the drawn point

      pointHitDetectionRadius: 20,

      //Boolean - Whether to show a stroke for datasets

      datasetStroke: true,

      //Number - Pixel width of dataset stroke

      datasetStrokeWidth: 2,

      //Boolean - Whether to fill the dataset with a color

      datasetFill: true,

      //String - A legend template

      

      //Boolean - whether to maintain the starting aspect ratio or not when responsive, if set to false, will take up entire container

      maintainAspectRatio: true,

      //Boolean - whether to make the chart responsive to window resizing

      responsive: true

    };



    //Create the line chart

    areaChart.Line(areaChartData, areaChartOptions);



    



    

    //-------------

    //- BAR CHART -

    //-------------

    var barChartCanvas = $("#barChart").get(0).getContext("2d");

    var barChart = new Chart(barChartCanvas);

	

    var barChartData = areaChartData;

    barChartData.datasets[1].fillColor = "#00a65a";

    barChartData.datasets[1].strokeColor = "#00a65a";

    barChartData.datasets[1].pointColor = "#00a65a";

    var barChartOptions = {

      //Boolean - Whether the scale should start at zero, or an order of magnitude down from the lowest value

      scaleBeginAtZero: true,

      //Boolean - Whether grid lines are shown across the chart

      scaleShowGridLines: true,

      //String - Colour of the grid lines

      scaleGridLineColor: "rgba(0,0,0,.05)",

      //Number - Width of the grid lines

      scaleGridLineWidth: 1,

      //Boolean - Whether to show horizontal lines (except X axis)

      scaleShowHorizontalLines: true,

      //Boolean - Whether to show vertical lines (except Y axis)

      scaleShowVerticalLines: true,

      //Boolean - If there is a stroke on each bar

      barShowStroke: true,

      //Number - Pixel width of the bar stroke

      barStrokeWidth: 2,

      //Number - Spacing between each of the X value sets

      barValueSpacing: 5,

      //Number - Spacing between data sets within X values

      barDatasetSpacing: 1,

      //String - A legend template

      

      //Boolean - whether to make the chart responsive

      responsive: true,

      maintainAspectRatio: true

    };



    barChartOptions.datasetFill = false;

    barChart.Bar(barChartData, barChartOptions);

  });

</script>

  

  <!-- /.content-wrapper -->

  <?php include('includes/footer.php');?>



  <!-- Control Sidebar -->

  <aside class="control-sidebar control-sidebar-dark">

    <!-- Create the tabs -->

    <ul class="nav nav-tabs nav-justified control-sidebar-tabs">

      <li><a href="#control-sidebar-home-tab" data-toggle="tab"><i class="fa fa-home"></i></a></li>

      <li><a href="#control-sidebar-settings-tab" data-toggle="tab"><i class="fa fa-gears"></i></a></li>

    </ul>

    <!-- Tab panes -->

    <div class="tab-content">

      <!-- Home tab content -->

      <div class="tab-pane" id="control-sidebar-home-tab">

        <h3 class="control-sidebar-heading">Recent Activity</h3>

        <ul class="control-sidebar-menu">

          <li>

            <a href="javascript:void(0)">

              <i class="menu-icon fa fa-birthday-cake bg-red"></i>



              <div class="menu-info">

                <h4 class="control-sidebar-subheading">Langdon's Birthday</h4>



                <p>Will be 23 on April 24th</p>

              </div>

            </a>

          </li>

          <li>

            <a href="javascript:void(0)">

              <i class="menu-icon fa fa-user bg-yellow"></i>



              <div class="menu-info">

                <h4 class="control-sidebar-subheading">Frodo Updated His Profile</h4>



                <p>New phone +1(800)555-1234</p>

              </div>

            </a>

          </li>

          <li>

            <a href="javascript:void(0)">

              <i class="menu-icon fa fa-envelope-o bg-light-blue"></i>



              <div class="menu-info">

                <h4 class="control-sidebar-subheading">Nora Joined Mailing List</h4>



                <p>nora@example.com</p>

              </div>

            </a>

          </li>

          <li>

            <a href="javascript:void(0)">

              <i class="menu-icon fa fa-file-code-o bg-green"></i>



              <div class="menu-info">

                <h4 class="control-sidebar-subheading">Cron Job 254 Executed</h4>



                <p>Execution time 5 seconds</p>

              </div>

            </a>

          </li>

        </ul>

        <!-- /.control-sidebar-menu -->



        <h3 class="control-sidebar-heading">Tasks Progress</h3>

        <ul class="control-sidebar-menu">

          <li>

            <a href="javascript:void(0)">

              <h4 class="control-sidebar-subheading">

                Custom Template Design

                <span class="label label-danger pull-right">70%</span>

              </h4>



              <div class="progress progress-xxs">

                <div class="progress-bar progress-bar-danger" style="width: 70%"></div>

              </div>

            </a>

          </li>

          <li>

            <a href="javascript:void(0)">

              <h4 class="control-sidebar-subheading">

                Update Resume

                <span class="label label-success pull-right">95%</span>

              </h4>



              <div class="progress progress-xxs">

                <div class="progress-bar progress-bar-success" style="width: 95%"></div>

              </div>

            </a>

          </li>

          <li>

            <a href="javascript:void(0)">

              <h4 class="control-sidebar-subheading">

                Laravel Integration

                <span class="label label-warning pull-right">50%</span>

              </h4>



              <div class="progress progress-xxs">

                <div class="progress-bar progress-bar-warning" style="width: 50%"></div>

              </div>

            </a>

          </li>

          <li>

            <a href="javascript:void(0)">

              <h4 class="control-sidebar-subheading">

                Back End Framework

                <span class="label label-primary pull-right">68%</span>

              </h4>



              <div class="progress progress-xxs">

                <div class="progress-bar progress-bar-primary" style="width: 68%"></div>

              </div>

            </a>

          </li>

        </ul>

        <!-- /.control-sidebar-menu -->



      </div>

      <!-- /.tab-pane -->

      <!-- Stats tab content -->

      <div class="tab-pane" id="control-sidebar-stats-tab">Stats Tab Content</div>

      <!-- /.tab-pane -->

      <!-- Settings tab content -->

      <div class="tab-pane" id="control-sidebar-settings-tab">

        <form method="post">

          <h3 class="control-sidebar-heading">General Settings</h3>



          <div class="form-group">

            <label class="control-sidebar-subheading">

              Report panel usage

              <input type="checkbox" class="pull-right" checked>

            </label>



            <p>

              Some information about this general settings option

            </p>

          </div>

          <!-- /.form-group -->



          <div class="form-group">

            <label class="control-sidebar-subheading">

              Allow mail redirect

              <input type="checkbox" class="pull-right" checked>

            </label>



            <p>

              Other sets of options are available

            </p>

          </div>

          <!-- /.form-group -->



          <div class="form-group">

            <label class="control-sidebar-subheading">

              Expose author name in posts

              <input type="checkbox" class="pull-right" checked>

            </label>



            <p>

              Allow the user to show his name in blog posts

            </p>

          </div>

          <!-- /.form-group -->



          <h3 class="control-sidebar-heading">Chat Settings</h3>



          <div class="form-group">

            <label class="control-sidebar-subheading">

              Show me as online

              <input type="checkbox" class="pull-right" checked>

            </label>

          </div>

          <!-- /.form-group -->



          <div class="form-group">

            <label class="control-sidebar-subheading">

              Turn off notifications

              <input type="checkbox" class="pull-right">

            </label>

          </div>

          <!-- /.form-group -->



          <div class="form-group">

            <label class="control-sidebar-subheading">

              Delete chat history

              <a href="javascript:void(0)" class="text-red pull-right"><i class="fa fa-trash-o"></i></a>

            </label>

          </div>

          <!-- /.form-group -->

        </form>

      </div>

      <!-- /.tab-pane -->

    </div>

  </aside>

  <!-- /.control-sidebar -->

  <!-- Add the sidebar's background. This div must be placed

       immediately after the control sidebar -->

  <div class="control-sidebar-bg"></div>

</div>

<!-- ./wrapper -->



</body>

</html>

