<?php require APPROOT . '/views/inc/header.php'; ?>
    <a href="<?php echo URLROOT; ?>/billing" class="btn btn-light"><i class="fa fa-backward"></i> Back</a>
    <div class="card card-body bg-light mt-5">
        <h2>Edit Bill</h2>
        <p>Edit the bill details</p>
        <form action="<?php echo URLROOT; ?>/billing/edit/<?php echo $data['id']; ?>" method="post">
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
                <label for="billing_month">Billing Month: <sup>*</sup></label>
                <input type="text" name="billing_month" class="form-control form-control-lg <?php echo (!empty($data['billing_month_err'])) ? 'is-invalid' : ''; ?>" value="<?php echo $data['billing_month']; ?>">
                <span class="invalid-feedback"><?php echo $data['billing_month_err']; ?></span>
            </div>
            <div class="form-group">
                <label for="billing_year">Billing Year: <sup>*</sup></label>
                <input type="text" name="billing_year" class="form-control form-control-lg <?php echo (!empty($data['billing_year_err'])) ? 'is-invalid' : ''; ?>" value="<?php echo $data['billing_year']; ?>">
                <span class="invalid-feedback"><?php echo $data['billing_year_err']; ?></span>
            </div>
            <div class="form-group">
                <label for="amount">Amount: <sup>*</sup></label>
                <input type="text" name="amount" class="form-control form-control-lg <?php echo (!empty($data['amount_err'])) ? 'is-invalid' : ''; ?>" value="<?php echo $data['amount']; ?>">
                <span class="invalid-feedback"><?php echo $data['amount_err']; ?></span>
            </div>
            <div class="form-group">
                <label for="due_date">Due Date: <sup>*</sup></label>
                <input type="date" name="due_date" class="form-control form-control-lg <?php echo (!empty($data['due_date_err'])) ? 'is-invalid' : ''; ?>" value="<?php echo $data['due_date']; ?>">
                <span class="invalid-feedback"><?php echo $data['due_date_err']; ?></span>
            </div>
            <div class="form-group">
                <label for="status">Status: <sup>*</sup></label>
                <select name="status" class="form-control form-control-lg <?php echo (!empty($data['status_err'])) ? 'is-invalid' : ''; ?>">
                    <option value="Unpaid" <?php echo ($data['status'] == 'Unpaid') ? 'selected' : ''; ?>>Unpaid</option>
                    <option value="Paid" <?php echo ($data['status'] == 'Paid') ? 'selected' : ''; ?>>Paid</option>
                </select>
                <span class="invalid-feedback"><?php echo $data['status_err']; ?></span>
            </div>
            <input type="submit" class="btn btn-success" value="Submit">
        </form>
    </div>
<?php require APPROOT . '/views/inc/footer.php'; ?>