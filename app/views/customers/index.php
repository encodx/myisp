<?php require APPROOT . '/views/inc/header.php'; ?>
    <div class="row mb-3">
        <div class="col-md-6">
            <h1>Customers</h1>
        </div>
        <div class="col-md-6">
            <a href="<?php echo URLROOT; ?>/customers/add" class="btn btn-primary pull-right">
                <i class="fa fa-pencil"></i> Add Customer
            </a>
        </div>
    </div>
    <?php flash('customer_message'); ?>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Sub Zone</th>
                <th>Package</th>
                <th>Created At</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
    <?php foreach($data['customers'] as $customer) : ?>
        <tr>
            <td><?php echo $customer->name; ?></td>
            <td><?php echo $customer->email; ?></td>
            <td><?php echo $customer->phone; ?></td>
            <td><?php echo $customer->zone_name . ' - ' . $customer->sub_zone_name; ?></td>
            <td><?php echo $customer->package_name; ?></td>
            <td><?php echo $customer->created_at; ?></td>
            <td>
                <a href="<?php echo URLROOT; ?>/customers/edit/<?php echo $customer->id; ?>" class="btn btn-dark">Edit</a>
                <form class="pull-right" action="<?php echo URLROOT; ?>/customers/delete/<?php echo $customer->id; ?>" method="post">
                    <input type="submit" value="Delete" class="btn btn-danger">
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
        </tbody>
    </table>
<?php require APPROOT . '/views/inc/footer.php'; ?>