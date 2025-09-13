<?php require APPROOT . '/views/inc/header.php'; ?>
    <a href="<?php echo URLROOT; ?>/tickets" class="btn btn-light"><i class="fa fa-backward"></i> Back</a>
    <div class="card card-body bg-light mt-5">
        <h2>Edit Ticket</h2>
        <p>Edit the ticket details</p>
        <form action="<?php echo URLROOT; ?>/tickets/edit/<?php echo $data['id']; ?>" method="post">
            <div class="form-group">
                <label for="customer_id">Customer: <sup>*</sup></label>
                <select name="customer_id" class="form-control form-control-lg <?php echo (!empty($data['customer_id_err'])) ? 'is-invalid' : ''; ?>">
                    <option value="">Select Customer</option>
                    <?php foreach($data['customers'] as $customer) : ?>
                        <option value="<?php echo $customer->id; ?>" <?php echo ($data['customer_id'] == $customer->id) ? 'selected' : ''; ?>><?php echo $customer->name; ?></option>
                    <?php endforeach; ?>
                </select>
                <span class="invalid-feedback"><?php echo $data['customer_id_err']; ?></span>
            </div>
            <div class="form-group">
                <label for="subject">Subject: <sup>*</sup></label>
                <input type="text" name="subject" class="form-control form-control-lg <?php echo (!empty($data['subject_err'])) ? 'is-invalid' : ''; ?>" value="<?php echo $data['subject']; ?>">
                <span class="invalid-feedback"><?php echo $data['subject_err']; ?></span>
            </div>
            <div class="form-group">
                <label for="message">Message: <sup>*</sup></label>
                <textarea name="message" class="form-control form-control-lg <?php echo (!empty($data['message_err'])) ? 'is-invalid' : ''; ?>"><?php echo $data['message']; ?></textarea>
                <span class="invalid-feedback"><?php echo $data['message_err']; ?></span>
            </div>
            <div class="form-group">
                <label for="status">Status: <sup>*</sup></label>
                <select name="status" class="form-control form-control-lg <?php echo (!empty($data['status_err'])) ? 'is-invalid' : ''; ?>">
                    <option value="Open" <?php echo ($data['status'] == 'Open') ? 'selected' : ''; ?>>Open</option>
                    <option value="In Progress" <?php echo ($data['status'] == 'In Progress') ? 'selected' : ''; ?>>In Progress</option>
                    <option value="Closed" <?php echo ($data['status'] == 'Closed') ? 'selected' : ''; ?>>Closed</option>
                </select>
                <span class="invalid-feedback"><?php echo $data['status_err']; ?></span>
            </div>
            <input type="submit" class="btn btn-success" value="Submit">
        </form>
    </div>
<?php require APPROOT . '/views/inc/footer.php'; ?>