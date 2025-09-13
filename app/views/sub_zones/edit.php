<?php require APPROOT . '/views/inc/header.php'; ?>
    <a href="<?php echo URLROOT; ?>/sub_zones" class="btn btn-light"><i class="fa fa-backward"></i> Back</a>
    <div class="card card-body bg-light mt-5">
        <h2>Edit Sub Zone</h2>
        <p>Edit the sub zone details</p>
        <form action="<?php echo URLROOT; ?>/sub_zones/edit/<?php echo $data['id']; ?>" method="post">
            <div class="form-group">
                <label for="zone_id">Zone: <sup>*</sup></label>
                <select name="zone_id" class="form-control form-control-lg <?php echo (!empty($data['zone_id_err'])) ? 'is-invalid' : ''; ?>">
                    <option value="">Select Zone</option>
                    <?php foreach($data['zones'] as $zone) : ?>
                        <option value="<?php echo $zone->id; ?>" <?php echo ($data['zone_id'] == $zone->id) ? 'selected' : ''; ?>><?php echo $zone->name; ?></option>
                    <?php endforeach; ?>
                </select>
                <span class="invalid-feedback"><?php echo $data['zone_id_err']; ?></span>
            </div>
            <div class="form-group">
                <label for="name">Sub Zone Name: <sup>*</sup></label>
                <input type="text" name="name" class="form-control form-control-lg <?php echo (!empty($data['name_err'])) ? 'is-invalid' : ''; ?>" value="<?php echo $data['name']; ?>">
                <span class="invalid-feedback"><?php echo $data['name_err']; ?></span>
            </div>
            <input type="submit" class="btn btn-success" value="Submit">
        </form>
    </div>
<?php require APPROOT . '/views/inc/footer.php'; ?>