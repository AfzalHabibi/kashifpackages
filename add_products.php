<?php
include('models/config.php');

$page_title  =  'Add Product';

?>
<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title><?php echo $page_title; ?></title>
  <!-- Tell the browser to be responsive to screen width -->
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">

  <?php $util->gits_head(); ?>

</head>

<body class="hold-transition skin-blue sidebar-mini">
  <div class="wrapper">

    <?php include('includes/messages.php') ?>
    <?php include('includes/header.php') ?>

    <div class="content-wrapper">
      <section class="content-header">
        <h1>
          Add Product
        </h1>
        <ol class="breadcrumb">
          <li><a href="index.php"><i class="fa fa-dashboard"></i> Home</a></li>
          <li><a href="users.php">Product</a></li>
          <li class="active">Add New Product</li>
        </ol>
      </section>

      <section class="content">
        <div class="box box-default">
          <div class="box-header with-border">
            <h3 class="box-title">Add New Product</h3>

            <div class="box-tools pull-right">
              <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
            </div>

          </div>

          <div class="box-body">
            <div class="row">
              <div class="col-md-12">
                <form method="post" action="process/add_product.php" enctype="multipart/form-data">

                  <!-- Display success or error messages -->
                  <?php
                  if (isset($_SESSION['msg'])) {
                    echo $util->notification($_SESSION['msg']);
                    unset($_SESSION['msg']);
                  }
                  if (isset($_SESSION['msgErr'])) {
                    echo $util->notification($_SESSION['msgErr'], "fail");
                    unset($_SESSION['msgErr']);
                  }
                  ?>

                  <!-- Form Fields -->

                  <div class="form-group col-md-6">
                    <label for="std_phone"><strong>Product Name:</strong> </label>
                    <input type="text" name="productName" class="form-control" placeholder="Product Name"
                      value="<?php echo isset($_SESSION['old']['productName']) ? htmlspecialchars($_SESSION['old']['productName']) : ''; ?>">
                    <?php
                    if (isset($_SESSION['errors']['productName'])) {
                      echo $util->notification($_SESSION['errors']['productName'], "fail");
                    }
                    ?>
                  </div>

                  <div class="form-group col-md-6">
                    <label for="std_address"><strong>Description:</strong> </label>
                    <input type="text" name="description" class="form-control" required size="55" placeholder="Description"
                      value="<?php echo isset($_SESSION['old']['description']) ? htmlspecialchars($_SESSION['old']['description']) : ''; ?>">
                    <?php
                    if (isset($_SESSION['errors']['description'])) {
                      echo $util->notification($_SESSION['errors']['description'], "fail");
                    }
                    ?>
                  </div>

                  <div class="form-group col-md-6">
                    <label for="unitPrice"><strong>Price:</strong> </label>
                    <input type="text" id="unitPrice" name="unitPrice" class="form-control" size="55" placeholder="Unit Price" required
                      value="<?php echo isset($_SESSION['old']['unitPrice']) ? htmlspecialchars($_SESSION['old']['unitPrice']) : ''; ?>">
                  </div>

                  <div class="form-group col-md-6">
                    <label for="saleprice"><strong>Minimum Price:</strong> </label>
                    <input type="text" id="saleprice" name="saleprice" class="form-control" size="55" placeholder="Min Price" required 
                      value="<?php echo isset($_SESSION['old']['saleprice']) ? htmlspecialchars($_SESSION['old']['saleprice']) : ''; ?>">
                  </div>

                  <div class="form-group col-md-6">
                    <label for="contact_start"><strong>Quantity:</strong> </label>
                    <input type="text" name="quantity" class="form-control" size="55" placeholder="Quantity" required
                      value="<?php echo isset($_SESSION['old']['quantity']) ? htmlspecialchars($_SESSION['old']['quantity']) : ''; ?>">
                  </div>

                  <div class="form-group col-md-6">
                    <label for="contact_start"><strong>Brand:</strong> </label>
                    <select name="brandID" class="form-control select2">
                      <option value="" disabled selected>Please Select Brand..</option>
                      <?php
                      $brands = Brand::getBrands();
                      foreach ($brands as $b) { ?>
                        <option value="<?php echo $b->brandID; ?>"
                          <?php echo (isset($_SESSION['old']['brandID']) && $_SESSION['old']['brandID'] == $b->brandID) ? 'selected' : ''; ?>>
                          <?php echo $b->brandName; ?>
                        </option>

                        <?php
                        $brand_sub = Brand::getBrands($b->brandID);
                        if (count($brand_sub) > 0) {
                          echo '<optgroup label="' . $b->brandName . '">';
                        }
                        foreach ($brand_sub as $bs) { ?>
                          <option value="<?php echo $bs->brandID; ?>"
                            <?php echo (isset($_SESSION['old']['brandID']) && $_SESSION['old']['brandID'] == $bs->brandID) ? 'selected' : ''; ?>>
                            <?php echo $bs->brandName; ?>
                          </option>
                      <?php
                        }
                        if (count($brand_sub) > 0) {
                          echo '</optgroup>';
                        }
                      }
                      ?>
                    </select>
                  </div>

                  <div class="box-footer">
                    <button type="submit" class="btn btn-primary">Submit</button>
                  </div>
                </form>


              </div>
            </div>
          </div>
        </div>
      </section>
    </div>

    <?php include('includes/footer.php'); ?>
    <div class="control-sidebar-bg"></div>
  </div>
</body>

</html>