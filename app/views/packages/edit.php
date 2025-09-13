<?php require APPROOT . '/views/inc/header.php'; ?>
    <a href="<?php echo URLROOT; ?>/packages" class="btn btn-light"><i class="fa fa-backward"></i> Back</a>
    <div class="card card-body bg-light mt-5">
        <h2>Edit Package</h2>
        <p>Edit the package details</p>
        <form action="<?php echo URLROOT; ?>/packages/edit/<?php echo $data['id']; ?>" method="post">
            <div class="form-group">
                <label for="name">Name: <sup>*</sup></label>
                <input type="text" name="name" class="form-control form-control-lg <?php echo (!empty($data['name_err'])) ? 'is-invalid' : ''; ?>" value="<?php echo $data['name']; ?>">
                <span class="invalid-feedback"><?php echo $data['name_err']; ?></span>
            </div>
            <div class="form-group">
                <label for="price">Price: <sup>*</sup></label>
                <input type="text" name="price" class="form-control form-control-lg <?php echo (!empty($data['price_err'])) ? 'is-invalid' : ''; ?>" value="<?php echo $data['price']; ?>">
                <span class="invalid-feedback"><?php echo $data['price_err']; ?></span>
            </div>
            <div class="form-group">
                <label for="speed">Speed: <sup>*</sup></label>
                <input type="text" name="speed" class="form-control form-control-lg <?php echo (!empty($data['speed_err'])) ? 'is-invalid' : ''; ?>" value="<?php echo $data['speed']; ?>">
                <span class="invalid-feedback"><?php echo $data['speed_err']; ?></span>
            </div>
            <input type="submit" class="btn btn-success" value="Submit">
        </form>
    </div>
<?php require APPROOT . '/views/inc/footer.php'; ?>
