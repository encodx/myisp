<?php require APPROOT . '/views/inc/header.php'; ?>
    <div class="row mb-3">
        <div class="col-md-6">
            <h1>Zones</h1>
        </div>
        <div class="col-md-6">
            <a href="<?php echo URLROOT; ?>/zones/add" class="btn btn-primary pull-right">
                <i class="fa fa-pencil"></i> Add Zone
            </a>
        </div>
    </div>
    <?php flash('zone_message'); ?>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Name</th>
                <th>Created At</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
    <?php foreach($data['zones'] as $zone) : ?>
        <tr>
            <td><?php echo $zone->name; ?></td>
            <td><?php echo $zone->created_at; ?></td>
            <td>
                <a href="<?php echo URLROOT; ?>/zones/edit/<?php echo $zone->id; ?>" class="btn btn-dark">Edit</a>
                <form class="pull-right" action="<?php echo URLROOT; ?>/zones/delete/<?php echo $zone->id; ?>" method="post">
                    <input type="submit" value="Delete" class="btn btn-danger">
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
        </tbody>
    </table>
<?php require APPROOT . '/views/inc/footer.php'; ?>