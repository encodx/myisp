<?php require APPROOT . '/views/inc/header.php'; ?>
    <div class="row mb-3">
        <div class="col-md-6">
            <h1>Packages</h1>
        </div>
        <div class="col-md-6">
            <a href="<?php echo URLROOT; ?>/packages/add" class="btn btn-primary pull-right">
                <i class="fa fa-pencil"></i> Add Package
            </a>
        </div>
    </div>
    <?php flash('package_message'); ?>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Name</th>
                <th>Price</th>
                <th>Speed</th>
                <th>Created At</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
    <?php foreach($data['packages'] as $package) : ?>
        <tr>
            <td><?php echo $package->name; ?></td>
            <td><?php echo $package->price; ?></td>
            <td><?php echo $package->speed; ?></td>
            <td><?php echo $package->created_at; ?></td>
            <td>
                <a href="<?php echo URLROOT; ?>/packages/edit/<?php echo $package->id; ?>" class="btn btn-dark">Edit</a>
                <form class="pull-right" action="<?php echo URLROOT; ?>/packages/delete/<?php echo $package->id; ?>" method="post">
                    <input type="submit" value="Delete" class="btn btn-danger">
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
        </tbody>
    </table>
<?php require APPROOT . '/views/inc/footer.php'; ?>