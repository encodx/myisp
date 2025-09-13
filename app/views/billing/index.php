<?php require APPROOT . '/views/inc/header.php'; ?>
<div class="row mb-3">
    <div class="col-md-6">
        <h1>Billing</h1>
    </div>
    <div class="col-md-6">
        <a href="<?php echo URLROOT; ?>/billing/add" class="btn btn-primary pull-right">
            <i class="fa fa-pencil"></i> Add Bill
        </a>
    </div>
</div>
<?php flash('billing_message'); ?>
<table class="table table-striped">
    <thead>
        <tr>
            <th>Customer</th>
            <th>Month/Year</th>
            <th>Amount</th>
            <th>Status</th>
            <th>Due Date</th>
            <th></th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($data['bills'] as $bill) : ?>
            <tr>
                <td><?php echo $bill->customer_name; ?></td>
                <td><?php echo $bill->billing_month . '/' . $bill->billing_year; ?></td>
                <td><?php echo $bill->amount; ?></td>
                <td>
                    <?php if($bill->status == 'Paid') : ?>
                        <span class="badge badge-success">Paid</span>
                    <?php else : ?>
                        <span class="badge badge-danger">Unpaid</span>
                    <?php endif; ?>
                </td>
                <td><?php echo $bill->due_date; ?></td>
                <td>
                    <?php if($bill->status == 'Unpaid') : ?>
                        <form class="pull-left mr-2" action="<?php echo URLROOT; ?>/billing/markaspaid/<?php echo $bill->id; ?>" method="post">
                            <input type="submit" value="Mark as Paid" class="btn btn-success btn-sm">
                        </form>
                    <?php endif; ?>
                    <a href="<?php echo URLROOT; ?>/billing/edit/<?php echo $bill->id; ?>" class="btn btn-dark btn-sm">Edit</a>
                    <form class="pull-right" action="<?php echo URLROOT; ?>/billing/delete/<?php echo $bill->id; ?>" method="post">
                        <input type="submit" value="Delete" class="btn btn-danger btn-sm">
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php require APPROOT . '/views/inc/footer.php'; ?>