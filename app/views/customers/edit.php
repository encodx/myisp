<?php require APPROOT . '/views/inc/header.php'; ?>
    <a href="<?php echo URLROOT; ?>/customers" class="btn btn-light"><i class="fa fa-backward"></i> Back</a>
    <div class="card card-body bg-light mt-5">
        <h2>Edit Customer</h2>
        <p>Edit the customer details</p>
        <form action="<?php echo URLROOT; ?>/customers/edit/<?php echo $data['id']; ?>" method="post">
            <div class="form-group">
                <label for="name">Name: <sup>*</sup></label>
                <input type="text" name="name" class="form-control form-control-lg <?php echo (!empty($data['name_err'])) ? 'is-invalid' : ''; ?>" value="<?php echo $data['name']; ?>">
                <span class="invalid-feedback"><?php echo $data['name_err']; ?></span>
            </div>
            <div class="form-group">
                <label for="email">Email: <sup>*</sup></label>
                <input type="email" name="email" class="form-control form-control-lg <?php echo (!empty($data['email_err'])) ? 'is-invalid' : ''; ?>" value="<?php echo $data['email']; ?>">
                <span class="invalid-feedback"><?php echo $data['email_err']; ?></span>
            </div>
            <div class="form-group">
                <label for="phone">Phone: <sup>*</sup></label>
                <input type="text" name="phone" class="form-control form-control-lg <?php echo (!empty($data['phone_err'])) ? 'is-invalid' : ''; ?>" value="<?php echo $data['phone']; ?>">
                <span class="invalid-feedback"><?php echo $data['phone_err']; ?></span>
            </div>
            <div class="form-group">
                <label for="address">Address: <sup>*</sup></label>
                <textarea name="address" class="form-control form-control-lg <?php echo (!empty($data['address_err'])) ? 'is-invalid' : ''; ?>"><?php echo $data['address']; ?></textarea>
                <span class="invalid-feedback"><?php echo $data['address_err']; ?></span>
            </div>
            <div class="form-group">
                <label for="sub_zone_id">Sub Zone: <sup>*</sup></label>
                <select name="sub_zone_id" class="form-control form-control-lg <?php echo (!empty($data['sub_zone_id_err'])) ? 'is-invalid' : ''; ?>">
                    <option value="">Select Sub Zone</option>
                    <?php foreach($data['sub_zones'] as $subZone) : ?>
                        <option value="<?php echo $subZone->id; ?>" <?php echo ($data['sub_zone_id'] == $subZone->id) ? 'selected' : ''; ?>><?php echo $subZone->zone_name . ' - ' . $subZone->name; ?></option>
                    <?php endforeach; ?>
                </select>
                <span class="invalid-feedback"><?php echo $data['sub_zone_id_err']; ?></span>
            </div>
            <div class="form-group">
                <label for="package_id">Package: <sup>*</sup></label>
                <select name="package_id" class="form-control form-control-lg <?php echo (!empty($data['package_id_err'])) ? 'is-invalid' : ''; ?>">
                    <option value="">Select Package</option>
                    <?php foreach($data['packages'] as $package) : ?>
                        <option value="<?php echo $package->id; ?>" <?php echo ($data['package_id'] == $package->id) ? 'selected' : ''; ?>><?php echo $package->name; ?></option>
                    <?php endforeach; ?>
                </select>
                <span class="invalid-feedback"><?php echo $data['package_id_err']; ?></span>
            </div>
            <input type="submit" class="btn btn-success" value="Submit">
        </form>
    </div>
<?php require APPROOT . '/views/inc/footer.php'; ?>