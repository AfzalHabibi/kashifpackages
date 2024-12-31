  <?php
  include('models/config.php');

  $page_title = 'Categories';

  if (isset($_GET['brandID']) && $_GET['action'] === 'delete') {
    try {
        $brand = new Brand();
        $brand->delete_brand($_GET['brandID']);  // This will also delete the image
        $message = 'Category and its image have been deleted successfully.';
        $notification = $util->notification($message);
    } catch (Exception $ex) {
        $message = $ex->getMessage();
        $notification = $util->notification($message, "error");
    }
  }

  $title = isset($_GET['title']) ? $_GET['title'] : '';
  ?>
  <!DOCTYPE html>
  <html>
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title><?php echo $page_title; ?></title>
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <?php $util->gits_head(); ?>
    <script type="text/javascript">
      function confirm_delete(id) {
          if (confirm("Are you sure to delete this category?")) {
              location.href = "brands.php?action=delete&brandID=" + id;
          } else {
              return false;
          }
      }
    </script>
  </head>
  <body>
  <div class="wrapper">
    <?php include('includes/header.php'); ?>
    <div class="content-wrapper">
      <section class="content-header">
        <h1>Category <small>List of Categories</small></h1>
        <ol class="breadcrumb">
          <li><a href="index.php"><i class="fa fa-dashboard"></i> Home</a></li>
          <li class="active">Categories</li>
        </ol>
      </section>
      <section class="content">
    <div class="box">
        <div class="box-header with-border">
            <h3 class="box-title">Category</h3>
        </div>
        <div class="box-body">
            <form method="get" action="">
                <div class="form-group col-md-4">

                    <input type="text" name="title" placeholder="Search Category" value="<?php echo htmlspecialchars($title); ?>" class="form-control"/>
                </div>
                <div class="col-md-2">
                    <input type="submit" value="Search" class="btn btn-primary mt-4">
                </div>
            </form>
              <div class="col-md-2" style="float: inline-end;">
                <a href="add_brand.php" class="btn btn-block btn-primary">Add Category</a>
              </div>
            <span class="clearfix"></span>
            <?php echo !empty($notification) ? $notification : ''; ?>

            <?php
            try {
                $brands = Brand::getBrands(['title' => $title]);

                if (empty($brands)) {
                    // Show message if no categories found
                    echo "<div class='text-center' style='padding:3rem 0; font-size:2.5rem;'><strong>There is No Category</strong></div>";
                } else {
                    // Show table only if there are categories
                    ?>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Category ID</th>
                                <th>Name</th>
                                <th>Image</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            foreach ($brands as $b) {
                                echo "
                                <tr>
                                    <td>{$b->brandID}</td>
                                    <td>{$b->brandName}</td>
                                    <td><img src='upload/brand_imgs/{$b->brandImage}' width='80'></td>
                                    <td>
                                        <a href='javascript:;' onclick=\"showAjaxModal('modals/edit_brand.php?brandID={$b->brandID}');\">Edit <i class='entypo-user'></i></a> |
                                        <a href='javascript:;' onclick=\"confirm_delete({$b->brandID});\">Delete <i class='fa fa-fw fa-trash'></i></a>
                                    </td>
                                </tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                    <?php
                }
            } catch (Exception $ex) {
                echo "<div class='text-center text-danger'>Error: {$ex->getMessage()}</div>";
            }
            ?>
        </div>
    </div>
</section>

    </div>
    <?php include('includes/footer.php'); ?>
    <?php include('includes/modal.php'); ?>
  </div>
  </body>
  </html>
